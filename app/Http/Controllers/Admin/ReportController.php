<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\Subdistrict;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function normalizeType(?string $type): string
    {
        $type = strtolower(trim((string) $type));
        if ($type === 'patients') return 'patient';
        if ($type === 'regions') return 'regional';
        if ($type === 'users') return 'user';
        if (in_array($type, ['screening', 'patient', 'regional', 'user'], true)) {
            return $type;
        }
        return 'screening';
    }

    private function sanitizeDate(?string $raw, string $default): string
    {
        if ($raw === null) {
            return $default;
        }
        $trimmed = trim($raw);
        if ($trimmed === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
            return $default;
        }
        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $trimmed);
            return ($parsed && $parsed->format('Y-m-d') === $trimmed) ? $trimmed : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Build scoped screening report query shared across index, print, and CSV export.
     */
    private function buildScreeningReportQuery(
        User $user,
        string $startDate,
        string $endDate,
        $puskesmasId = null,
        $riskLevel = null,
        $screeningResult = null,
        $statusFilter = null
    ): Builder {
        $query = Screening::accessibleBy($user)
            ->with(['puskesmas', 'subdistrict', 'user', 'closeContact', 'patient.user', 'reviewer'])
            ->whereRaw('DATE(COALESCE(screened_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate]);

        if ($puskesmasId) {
            $query->where('puskesmas_id', $puskesmasId);
        }

        if ($riskLevel) {
            $lowerRisk = strtolower(trim((string) $riskLevel));
            if ($lowerRisk === 'tinggi' || $lowerRisk === 'risiko tinggi') {
                $query->whereIn('risk_level', ['Risiko Tinggi', 'tinggi']);
            } elseif ($lowerRisk === 'sedang' || $lowerRisk === 'risiko sedang') {
                $query->whereIn('risk_level', ['Risiko Sedang', 'sedang']);
            } elseif ($lowerRisk === 'rendah' || $lowerRisk === 'risiko rendah') {
                $query->whereIn('risk_level', ['Risiko Rendah', 'rendah']);
            } else {
                $query->where('risk_level', $riskLevel);
            }
        }

        if ($screeningResult === 'legacy') {
            $query->whereNull('screening_result');
        } elseif ($screeningResult === 'Terduga TB' || $screeningResult === 'Bukan Terduga TB') {
            $query->where('screening_result', $screeningResult);
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        return $query;
    }

    private function buildRegionalSummaryQuery(User $user): Builder
    {
        return Puskesmas::accessibleBy($user)
            ->with(['subdistrict.district'])
            ->withCount([
                'patients' => fn ($q) => $q->accessibleBy($user),
                'screenings' => fn ($q) => $q->accessibleBy($user),
                'screenings as terduga_tb_count' => fn ($q) => $q->accessibleBy($user)->where('screening_result', 'Terduga TB'),
                'screenings as bukan_terduga_tb_count' => fn ($q) => $q->accessibleBy($user)->where('screening_result', 'Bukan Terduga TB'),
                'screenings as high_risk_count' => fn ($q) => $q->accessibleBy($user)->whereIn('risk_level', ['Risiko Tinggi', 'tinggi']),
                'screenings as medium_risk_count' => fn ($q) => $q->accessibleBy($user)->whereIn('risk_level', ['Risiko Sedang', 'sedang']),
                'screenings as low_risk_count' => fn ($q) => $q->accessibleBy($user)->whereIn('risk_level', ['Risiko Rendah', 'rendah']),
            ])
            ->orderBy('name');
    }

    public function index(Request $request)
    {
        $user            = auth()->user();
        $type            = $this->normalizeType($request->query('type', 'screening'));
        $startDate       = $this->sanitizeDate($request->query('start_date'), Carbon::now()->subMonths(1)->format('Y-m-d'));
        $endDate         = $this->sanitizeDate($request->query('end_date'), Carbon::now()->format('Y-m-d'));
        $puskesmasId     = $request->query('puskesmas_id');
        $riskLevel       = $request->query('risk_level');
        $screeningResult = $request->query('screening_result');
        $statusFilter    = $request->query('status');

        $puskesmasList = Puskesmas::accessibleBy($user)->orderBy('name')->get();
        $subdistricts  = Subdistrict::accessibleBy($user)->orderBy('name')->get();

        $data = null;
        $regionalSummary = null;
        $screeningSummary = null;

        if ($type === 'screening') {
            $data = $this->buildScreeningReportQuery(
                $user,
                $startDate,
                $endDate,
                $puskesmasId,
                $riskLevel,
                $screeningResult,
                $statusFilter
            )->orderByDesc('id')->get();

            $screeningSummary = [
                'total'            => $data->count(),
                'terduga_tb'       => $data->filter->isTerdugaTb()->count(),
                'bukan_terduga_tb' => $data->filter->isBukanTerdugaTb()->count(),
                'legacy'           => $data->filter->isLegacyRecord()->count(),
                'action_needed'    => $data->where('status', 'Perlu Tindak Lanjut')->count(),
                'monitoring'       => $data->where('status', 'Dalam Pemantauan')->count(),
                'completed'        => $data->where('status', 'Selesai')->count(),
            ];
        } elseif ($type === 'patient') {
            $query = Patient::accessibleBy($user)->with(['puskesmas', 'subdistrict', 'user', 'activeTreatment'])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            if ($puskesmasId) {
                $query->where('puskesmas_id', $puskesmasId);
            }
            $data = $query->orderByDesc('created_at')->get();
        } elseif ($type === 'regional') {
            $regionalSummary = $this->buildRegionalSummaryQuery($user)->get();
        } else {
            if ($user->user_type_id !== 1) {
                abort(403, 'Akses ke laporan pengguna hanya diperuntukkan bagi Administrator.');
            }
            $data = User::with(['role', 'patient', 'officer'])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->orderByDesc('created_at')
                ->get();
        }

        return view('admin.reports.index', compact(
            'type',
            'startDate',
            'endDate',
            'puskesmasId',
            'riskLevel',
            'screeningResult',
            'statusFilter',
            'puskesmasList',
            'subdistricts',
            'data',
            'regionalSummary',
            'screeningSummary'
        ))->with([
            'title'        => 'Laporan Komprehensif TB Care',
            'pageTitle'    => 'Pusat Laporan & Ekspor Data TB Care',
            'pageSubtitle' => 'Cetak laporan resmi skrining, register pasien, sebaran wilayah, dan statistik periode.'
        ]);
    }

    public function print(Request $request)
    {
        $user            = auth()->user();
        $type            = $this->normalizeType($request->query('type', 'screening'));
        $startDate       = $this->sanitizeDate($request->query('start_date'), Carbon::now()->subMonths(1)->format('Y-m-d'));
        $endDate         = $this->sanitizeDate($request->query('end_date'), Carbon::now()->format('Y-m-d'));
        $puskesmasId     = $request->query('puskesmas_id');
        $riskLevel       = $request->query('risk_level');
        $screeningResult = $request->query('screening_result');
        $statusFilter    = $request->query('status');

        $pkmSelected = $puskesmasId ? Puskesmas::find($puskesmasId) : null;

        $items = null;
        $regionalSummary = null;
        $screeningSummary = null;

        if ($type === 'screening') {
            $items = $this->buildScreeningReportQuery(
                $user,
                $startDate,
                $endDate,
                $puskesmasId,
                $riskLevel,
                $screeningResult,
                $statusFilter
            )->orderBy('id', 'asc')->get();

            $screeningSummary = [
                'total'            => $items->count(),
                'terduga_tb'       => $items->filter->isTerdugaTb()->count(),
                'bukan_terduga_tb' => $items->filter->isBukanTerdugaTb()->count(),
                'legacy'           => $items->filter->isLegacyRecord()->count(),
            ];
        } elseif ($type === 'patient') {
            $query = Patient::accessibleBy($user)->with(['puskesmas', 'subdistrict', 'village', 'user', 'activeTreatment'])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            if ($puskesmasId) {
                $query->where('puskesmas_id', $puskesmasId);
            }
            $items = $query->orderBy('created_at', 'asc')->get();
        } elseif ($type === 'regional') {
            $regionalSummary = $this->buildRegionalSummaryQuery($user)->get();
        } else {
            if ($user->user_type_id !== 1) {
                abort(403, 'Akses ke cetak laporan pengguna hanya diperuntukkan bagi Administrator.');
            }
            $items = User::with(['role', 'patient', 'officer'])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->orderBy('created_at', 'asc')
                ->get();
        }

        ActivityLog::log('Cetak Laporan', 'Laporan', "Mencetak laporan {$type} periode {$startDate} s.d {$endDate}.");

        return view('admin.reports.print', compact(
            'type',
            'startDate',
            'endDate',
            'pkmSelected',
            'riskLevel',
            'screeningResult',
            'statusFilter',
            'items',
            'regionalSummary',
            'screeningSummary'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user            = auth()->user();
        $type            = $this->normalizeType($request->query('type', 'screening'));
        $startDate       = $this->sanitizeDate($request->query('start_date'), Carbon::now()->subMonths(1)->format('Y-m-d'));
        $endDate         = $this->sanitizeDate($request->query('end_date'), Carbon::now()->format('Y-m-d'));
        $puskesmasId     = $request->query('puskesmas_id');
        $riskLevel       = $request->query('risk_level');
        $screeningResult = $request->query('screening_result');
        $statusFilter    = $request->query('status');

        if ($type === 'user' && $user->user_type_id !== 1) {
            abort(403, 'Akses ekspor data pengguna hanya diperuntukkan bagi Administrator.');
        }

        $fileName = "Laporan_{$type}_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $callback = function () use ($user, $type, $startDate, $endDate, $puskesmasId, $riskLevel, $screeningResult, $statusFilter) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            if ($type === 'screening') {
                fputcsv($file, [
                    'No',
                    'Kode Skrining',
                    'Subjek / Kontak Serumah',
                    'Hubungan Kontak',
                    'Pasien Indeks',
                    'NIK',
                    'Jenis Kelamin',
                    'Usia',
                    'Puskesmas',
                    'Kecamatan',
                    'Hasil Skrining',
                    'Aturan Evaluasi',
                    'Kategori Risiko',
                    'Jumlah Faktor Risiko',
                    'Jumlah Gejala',
                    'Status Tindak Lanjut',
                    'Tanggal Skrining',
                ]);

                $query = $this->buildScreeningReportQuery(
                    $user,
                    $startDate,
                    $endDate,
                    $puskesmasId,
                    $riskLevel,
                    $screeningResult,
                    $statusFilter
                );

                $idx = 1;
                foreach ($query->orderBy('id', 'asc')->cursor() as $row) {
                    $subjectAge = $row->displaySubjectAge();
                    $isLegacy = $row->isLegacyRecord();
                    $symptomTotal = $isLegacy
                        ? $row->symptoms_count
                        : (($row->has_main_symptom ? 1 : 0) + ($row->additional_symptoms_count ?? 0));

                    fputcsv($file, [
                        $idx++,
                        $row->code,
                        $row->person_name ?? optional($row->user)->name ?? 'Peserta',
                        optional($row->closeContact)->relationship ?? '-',
                        $row->patient ? (optional($row->patient->user)->name ?? $row->patient->name ?? ('Pasien #' . $row->patient->id)) : '-',
                        $row->nik ?? optional($row->user)->nik ?? '-',
                        in_array($row->gender, ['L', 'male'], true) ? 'Laki-laki' : 'Perempuan',
                        !is_null($subjectAge) ? ($subjectAge . ' Thn') : '-',
                        $row->puskesmas->name ?? '-',
                        $row->subdistrict->name ?? '-',
                        $row->effectiveResultLabel() ?? 'Rekam Lama (Legacy)',
                        $isLegacy ? '-' : ($row->matched_rule ?? '-'),
                        $row->risk_level,
                        $isLegacy ? '-' : ($row->risk_factors_count ?? 0),
                        $symptomTotal,
                        $row->status,
                        $row->screened_at ? $row->screened_at->format('Y-m-d') : ($row->created_at ? $row->created_at->format('Y-m-d') : '-'),
                    ]);
                }
            } elseif ($type === 'patient') {
                fputcsv($file, ['No', 'No Registrasi TB', 'Nama Pasien', 'NIK', 'JK', 'Usia', 'No HP', 'Puskesmas', 'Desa/Kel', 'Status Pengobatan', 'Tanggal Terdaftar']);
                $query = Patient::accessibleBy($user)->with(['puskesmas', 'subdistrict', 'village', 'user', 'activeTreatment'])
                    ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                if ($puskesmasId) {
                    $query->where('puskesmas_id', $puskesmasId);
                }

                $idx = 1;
                foreach ($query->orderBy('created_at', 'asc')->cursor() as $row) {
                    $u = $row->user;
                    fputcsv($file, [
                        $idx++,
                        $row->patient_number ?? ('TB-' . $row->id),
                        optional($u)->name ?? $row->name ?? 'Pasien',
                        $row->nik ?? '-',
                        optional($u)->gender == 'P' ? 'P' : 'L',
                        optional($u)->date_of_birth ? Carbon::parse($u->date_of_birth)->age . ' Thn' : '-',
                        optional($u)->phone ?? '-',
                        $row->puskesmas->name ?? '-',
                        $row->village->name ?? ($row->subdistrict->name ?? '-'),
                        $row->activeTreatment->treatment_status ?? 'Tidak Dalam Pengobatan',
                        $row->created_at->format('Y-m-d'),
                    ]);
                }
            } elseif ($type === 'regional') {
                fputcsv($file, ['No', 'Nama Puskesmas', 'Kecamatan', 'Kabupaten/Kota', 'Total Pasien', 'Total Skrining', 'Terduga TB', 'Bukan Terduga TB', 'Risiko Tinggi', 'Risiko Sedang', 'Risiko Rendah']);
                $pkmData = $this->buildRegionalSummaryQuery($user)->get();

                $idx = 1;
                foreach ($pkmData as $pkm) {
                    fputcsv($file, [
                        $idx++,
                        $pkm->name,
                        $pkm->subdistrict->name ?? '-',
                        $pkm->subdistrict->district->name ?? '-',
                        $pkm->patients_count,
                        $pkm->screenings_count,
                        $pkm->terduga_tb_count,
                        $pkm->bukan_terduga_tb_count,
                        $pkm->high_risk_count,
                        $pkm->medium_risk_count,
                        $pkm->low_risk_count,
                    ]);
                }
            }

            fclose($file);
        };

        ActivityLog::log('Ekspor CSV', 'Laporan', "Mengekspor data {$type} ke format CSV/Excel.");

        return response()->stream($callback, 200, $headers);
    }
}

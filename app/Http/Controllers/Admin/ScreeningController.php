<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CloseContact;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\Subdistrict;
use App\Services\Screening\ScreeningEvaluationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScreeningController extends Controller
{
    private function sanitizeDate(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim($value);
        if ($trimmed === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
            return null;
        }
        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $trimmed);
            return ($parsed && $parsed->format('Y-m-d') === $trimmed) ? $trimmed : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        $resultFilter = $request->query('result', $request->query('screening_result'));
        $riskFilter = $request->query('risk');
        $statusFilter = $request->query('status');
        $ageCategoryFilter = $request->query('age_category');
        $patientFilter = $request->query('patient_id');
        $contactFilter = $request->query('close_contact_id');
        $puskesmasFilter = $request->query('puskesmas_id');
        $subdistrictFilter = $request->query('subdistrict_id');
        $genderFilter = $request->query('gender');
        $dateStart = $this->sanitizeDate($request->query('date_start'));
        $dateEnd = $this->sanitizeDate($request->query('date_end'));
        $keyword = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $baseQuery = Screening::accessibleBy($user);

        $stats = [
            'total'            => (clone $baseQuery)->count(),
            'terduga_tb'       => (clone $baseQuery)->where('screening_result', 'Terduga TB')->count(),
            'bukan_terduga_tb' => (clone $baseQuery)->where('screening_result', 'Bukan Terduga TB')->count(),
            'legacy'           => (clone $baseQuery)->whereNull('screening_result')->count(),
            'action_needed'    => (clone $baseQuery)->where('status', 'Perlu Tindak Lanjut')->count(),
            'monitoring'       => (clone $baseQuery)->where('status', 'Dalam Pemantauan')->count(),
            'completed'        => (clone $baseQuery)->where('status', 'Selesai')->count(),
        ];

        $query = Screening::accessibleBy($user)->with([
            'puskesmas',
            'subdistrict',
            'village',
            'category',
            'patient.user',
            'closeContact',
            'reviewer',
        ]);

        if ($resultFilter === 'legacy') {
            $query->whereNull('screening_result');
        } elseif ($resultFilter === 'Terduga TB' || $resultFilter === 'Bukan Terduga TB') {
            $query->where('screening_result', $resultFilter);
        }

        if ($riskFilter) {
            $query->where('risk_level', $riskFilter);
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        if ($ageCategoryFilter === '<15') {
            $query->where(function ($q) {
                $q->whereIn('age_category', ['<15', 'AGE_UNDER_15', 'UNDER_15'])
                  ->orWhere(function ($sub) {
                      $sub->whereNull('age_category')
                          ->whereRaw('COALESCE(age_at_screening, age) < 15');
                  });
            });
        } elseif ($ageCategoryFilter === '>=15') {
            $query->where(function ($q) {
                $q->whereIn('age_category', ['>=15', 'AGE_15_PLUS', '15_PLUS'])
                  ->orWhere(function ($sub) {
                      $sub->whereNull('age_category')
                          ->whereRaw('COALESCE(age_at_screening, age) >= 15');
                  });
            });
        }

        if ($patientFilter) {
            $query->where('patient_id', $patientFilter);
        }

        if ($contactFilter) {
            $query->where('close_contact_id', $contactFilter);
        }

        if ($puskesmasFilter) {
            $query->where('puskesmas_id', $puskesmasFilter);
        }

        if ($subdistrictFilter) {
            $query->where('subdistrict_id', $subdistrictFilter);
        }

        if ($genderFilter) {
            $query->where('gender', $genderFilter);
        }

        if ($dateStart) {
            $query->whereRaw('DATE(COALESCE(screened_at, created_at)) >= ?', [$dateStart]);
        }

        if ($dateEnd) {
            $query->whereRaw('DATE(COALESCE(screened_at, created_at)) <= ?', [$dateEnd]);
        }

        if ($keyword !== '') {
            $escapedKeyword = addcslashes($keyword, '\\%_');
            $query->where(function ($q) use ($escapedKeyword) {
                $q->where('code', 'like', "%{$escapedKeyword}%")
                  ->orWhere('person_name', 'like', "%{$escapedKeyword}%")
                  ->orWhere('nik', 'like', "%{$escapedKeyword}%")
                  ->orWhere('phone', 'like', "%{$escapedKeyword}%")
                  ->orWhereHas('patient.user', function ($pq) use ($escapedKeyword) {
                      $pq->where('name', 'like', "%{$escapedKeyword}%");
                  })
                  ->orWhereHas('closeContact', function ($cq) use ($escapedKeyword) {
                      $cq->where('name', 'like', "%{$escapedKeyword}%")
                         ->orWhere('contact_code', 'like', "%{$escapedKeyword}%");
                  });
            });
        }

        $screenings = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $puskesmasList = Puskesmas::accessibleBy($user)->orderBy('name')->get();
        $subdistricts = Subdistrict::accessibleBy($user)->orderBy('name')->get();
        $patientsList = Patient::accessibleBy($user)->with('user:id,name')->orderByDesc('id')->limit(200)->get();
        $contactsList = CloseContact::accessibleBy($user)->select('id', 'name', 'relationship', 'patient_id')->orderBy('name')->limit(200)->get();

        $pageTitle = 'Semua Skrining TB';
        if ($resultFilter === 'Terduga TB') {
            $pageTitle = 'Skrining TB: Terduga TB';
        } elseif ($resultFilter === 'Bukan Terduga TB') {
            $pageTitle = 'Skrining TB: Bukan Terduga TB';
        } elseif ($resultFilter === 'legacy') {
            $pageTitle = 'Skrining TB: Rekam Historis (Legacy)';
        } elseif ($statusFilter) {
            $pageTitle = 'Skrining TB: ' . $statusFilter;
        } elseif ($riskFilter) {
            $pageTitle = 'Skrining TB: ' . $riskFilter;
        }

        return view('admin.screenings.index', compact(
            'screenings',
            'stats',
            'puskesmasList',
            'subdistricts',
            'patientsList',
            'contactsList',
            'resultFilter',
            'riskFilter',
            'statusFilter',
            'ageCategoryFilter',
            'patientFilter',
            'contactFilter',
            'puskesmasFilter',
            'subdistrictFilter',
            'genderFilter',
            'dateStart',
            'dateEnd',
            'keyword',
            'pageTitle'
        ))->with([
            'title'        => $pageTitle,
            'pageSubtitle' => 'Pemantauan hasil penapisan mandiri anggota kontak serumah dan evaluasi tindak lanjut TB.'
        ]);
    }

    public function actionNeeded(Request $request)
    {
        $request->merge(['status' => 'Perlu Tindak Lanjut']);
        return $this->index($request);
    }

    public function show($id)
    {
        $user = auth()->user();
        if (!$user || $user->isKader() || $user->user_type_id == 2) {
            abort(403, 'Anda tidak memiliki hak akses ke detail skrining ini.');
        }

        $id = decrypt_id($id);
        $screening = Screening::with([
            'user',
            'patient.user',
            'patient.treatments',
            'closeContact',
            'reviewer',
            'puskesmas',
            'subdistrict.district.province',
            'village',
            'category',
            'answers.question',
        ])->findOrFail($id);

        if (!$screening->isAccessibleBy($user)) {
            abort(403, 'Anda tidak memiliki hak akses ke data skrining ini.');
        }

        $isLegacy = $screening->isLegacyRecord();
        $riskFactorsList = [];
        $measurementsData = null;
        $symptomsData = null;

        if (!$isLegacy) {
            $genderIsFemale = strtoupper((string) $screening->gender) === 'P';

            $riskFactorsList = [
                [
                    'code'      => 'RF-01',
                    'label'     => 'Riwayat Kontak TBC',
                    'is_active' => in_array($screening->tb_contact_history, ['tb_so', 'tb_ro'], true),
                    'display'   => $screening->tbContactHistoryLabel(),
                    'detail'    => $screening->tb_contact_history === 'tb_ro'
                        ? 'TB RO'
                        : ($screening->tb_contact_history === 'tb_so' ? 'TB SO' : null),
                ],
                [
                    'code'      => 'RF-02',
                    'label'     => 'Riwayat TBC & Pernah Berobat OAT',
                    'is_active' => (bool) $screening->has_tb_treatment_history,
                    'display'   => $screening->has_tb_treatment_history ? 'Ya' : 'Tidak',
                    'detail'    => $screening->has_tb_treatment_history
                        ? ('Nama Obat OAT: ' . ($screening->tb_oat_medication_name ?: '-'))
                        : null,
                ],
                [
                    'code'      => 'RF-03',
                    'label'     => 'Merokok',
                    'is_active' => (bool) $screening->is_smoker,
                    'display'   => $screening->is_smoker ? 'Ya' : 'Tidak',
                    'detail'    => null,
                ],
                [
                    'code'      => 'RF-04',
                    'label'     => 'Riwayat Diabetes Melitus (DM / Kencing Manis)',
                    'is_active' => (bool) $screening->has_diabetes,
                    'display'   => $screening->has_diabetes ? 'Ya' : 'Tidak',
                    'detail'    => null,
                ],
                [
                    'code'      => 'RF-05',
                    'label'     => 'Lansia (> 60 Tahun)',
                    'is_active' => (bool) $screening->is_elderly,
                    'display'   => $screening->is_elderly ? 'Ya' : 'Tidak',
                    'detail'    => !is_null($screening->displaySubjectAge())
                        ? ('Usia saat skrining: ' . $screening->displaySubjectAge() . ' tahun')
                        : null,
                ],
                [
                    'code'      => 'RF-06',
                    'label'     => 'Ibu Hamil',
                    'is_active' => $genderIsFemale && (bool) $screening->is_pregnant,
                    'display'   => $genderIsFemale
                        ? (is_null($screening->is_pregnant) ? 'Tidak diisi' : ($screening->is_pregnant ? 'Ya' : 'Tidak'))
                        : 'Tidak Berlaku (Laki-laki)',
                    'detail'    => null,
                ],
            ];

            $measurementsData = [
                'weight_kg'                => $screening->weight_kg,
                'height_cm'                => $screening->height_cm,
                'blood_pressure_systolic'  => $screening->blood_pressure_systolic,
                'blood_pressure_diastolic' => $screening->blood_pressure_diastolic,
                'gds_mg_dl'                => $screening->gds_mg_dl,
                'bmi_value'                => $screening->bmi_value,
            ];

            $answersByCode = $screening->answers->whereNotNull('question_code')->keyBy('question_code');
            $additionalItems = [];
            $idx = 1;
            foreach (ScreeningEvaluationService::ADDITIONAL_SYMPTOM_KEYS as $key) {
                $qCode = 'SYM-0' . $idx;
                $ansRow = $answersByCode->get($qCode);
                $isYes = $ansRow ? in_array((string) $ansRow->answer, ['1', 'Ya', 'ya', 'YA'], true) : false;
                $additionalItems[] = [
                    'code'        => $qCode,
                    'key'         => $key,
                    'label'       => ScreeningEvaluationService::ADDITIONAL_SYMPTOM_LABELS[$key],
                    'is_yes'      => $isYes,
                    'is_critical' => $qCode === 'SYM-08',
                ];
                $idx++;
            }

            $symptomsData = [
                'has_main_symptom'    => (bool) $screening->has_main_symptom,
                'additional_items'    => $additionalItems,
                'additional_count'    => $screening->additional_symptoms_count ?? collect($additionalItems)->where('is_yes', true)->count(),
            ];
        }

        $groupedAnswers = $screening->answers->groupBy('group_name');

        return view('admin.screenings.show', compact(
            'screening',
            'groupedAnswers',
            'isLegacy',
            'riskFactorsList',
            'measurementsData',
            'symptomsData'
        ))->with([
            'title'        => 'Detail Skrining: ' . $screening->code,
            'pageTitle'    => 'Hasil Skrining TB: ' . $screening->code,
            'pageSubtitle' => 'Ringkasan hasil skrining TB, rincian faktor risiko, gejala klinis, pengukuran pendukung, dan audit tinjauan.',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || $user->isKader() || $user->user_type_id == 2) {
            abort(403, 'Anda tidak memiliki wewenang memperbarui status skrining.');
        }

        $id = decrypt_id($id);
        $request->validate([
            'status' => 'required|in:Perlu Tindak Lanjut,Dalam Pemantauan,Selesai',
            'notes'  => 'nullable|string|max:1000',
        ]);

        $screening = Screening::findOrFail($id);

        if (!$screening->isAccessibleBy($user)) {
            abort(403, 'Anda tidak memiliki hak akses ke data skrining ini.');
        }

        $oldStatus = $screening->status;

        // Strictly update workflow status, notes, and review audit fields only.
        // Never recalculate or overwrite clinical evaluation fields.
        $screening->status = $request->status;
        $screening->notes = $request->notes;
        $screening->reviewed_by = $user->id;
        $screening->reviewed_at = now();
        $screening->save();

        ActivityLog::log(
            'Update Status Skrining',
            'Skrining TB',
            "Mengubah status skrining {$screening->code} dari {$oldStatus} menjadi {$request->status}."
        );

        return redirect()->back()->with('success', 'Status tindak lanjut dan audit tinjauan skrining berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = auth()->user();
        if (!$user || $user->isKader() || $user->user_type_id == 2) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus data skrining ini.');
        }

        $id = decrypt_id($id);
        $screening = Screening::findOrFail($id);

        if (!$screening->isAccessibleBy($user)) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus data skrining ini.');
        }

        $code = $screening->code;

        DB::transaction(function () use ($screening) {
            $screening->answers()->delete();
            $screening->delete();
        });

        ActivityLog::log('Hapus Skrining TB', 'Skrining TB', "Menghapus data skrining {$code}.");

        return redirect()->route('screenings.index')->with('success', "Data skrining {$code} berhasil dihapus.");
    }
}

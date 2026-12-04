<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screening;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\ClinicalExamination;
use App\Models\PatientTreatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. Risk Distribution (Support both canonical and lowercase values, separate from result & status)
        $riskRendah = Screening::accessibleBy($user)->whereIn('risk_level', ['Risiko Rendah', 'rendah'])->count();
        $riskSedang = Screening::accessibleBy($user)->whereIn('risk_level', ['Risiko Sedang', 'sedang'])->count();
        $riskTinggi = Screening::accessibleBy($user)->whereIn('risk_level', ['Risiko Tinggi', 'tinggi'])->count();
        $totalScreening = Screening::accessibleBy($user)->count();

        // 1b. Formal Screening Result & Workflow Status Counts (exact matches, legacy safe)
        $terdugaTbCount       = Screening::accessibleBy($user)->where('screening_result', 'Terduga TB')->count();
        $bukanTerdugaTbCount  = Screening::accessibleBy($user)->where('screening_result', 'Bukan Terduga TB')->count();
        $legacyScreeningCount = Screening::accessibleBy($user)->whereNull('screening_result')->count();
        $statusActionNeeded   = Screening::accessibleBy($user)->where('status', 'Perlu Tindak Lanjut')->count();
        $statusMonitoring     = Screening::accessibleBy($user)->where('status', 'Dalam Pemantauan')->count();
        $statusCompleted      = Screening::accessibleBy($user)->where('status', 'Selesai')->count();

        // 2. Monthly Trend (last 6 months using COALESCE(screened_at, created_at) to prevent duplicate counting)
        $monthlyTrend = [];
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $monthKey = $monthDate->format('Y-m');
            $monthName = $monthDate->translatedFormat('M Y');
            $months[] = $monthName;

            $count = Screening::accessibleBy($user)
                ->whereRaw("DATE_FORMAT(COALESCE(screened_at, created_at), '%Y-%m') = ?", [$monthKey])
                ->count();

            $monthlyTrend[] = $count;
        }

        // 3. Gender Breakdown (Supports 'L'/'P' and 'male'/'female')
        $screeningMale   = Screening::accessibleBy($user)->whereIn('gender', ['L', 'male'])->count();
        $screeningFemale = Screening::accessibleBy($user)->whereIn('gender', ['P', 'female'])->count();

        // 4. Age Demographics (Phase 3 Elderly threshold strictly > 60)
        $ageExpr = 'COALESCE(age_at_screening, age)';
        $ageAnak       = Screening::accessibleBy($user)->whereRaw("{$ageExpr} < 15")->count();
        $ageRemaja     = Screening::accessibleBy($user)->whereRaw("{$ageExpr} BETWEEN 15 AND 24")->count();
        $ageProduktif  = Screening::accessibleBy($user)->whereRaw("{$ageExpr} BETWEEN 25 AND 60")->count();
        $ageLansia     = Screening::accessibleBy($user)->whereRaw("{$ageExpr} > 60")->count();

        // 4b. Risk Factor Distribution across Structured V2 Screenings (never fabricate legacy data)
        $v2Base = Screening::accessibleBy($user)->whereNotNull('screening_result');
        $rfStats = [
            'v2_total'    => (clone $v2Base)->count(),
            'kontak_tb'   => (clone $v2Base)->whereIn('tb_contact_history', ['tb_so', 'tb_ro'])->count(),
            'riwayat_oat' => (clone $v2Base)->where('has_tb_treatment_history', true)->count(),
            'merokok'     => (clone $v2Base)->where('is_smoker', true)->count(),
            'diabetes'    => (clone $v2Base)->where('has_diabetes', true)->count(),
            'lansia'      => (clone $v2Base)->where('is_elderly', true)->count(),
            'ibu_hamil'   => (clone $v2Base)->where('is_pregnant', true)->count(),
        ];

        // 5. Top 5 Puskesmas by Screenings within user scope
        $topPuskesmas = Puskesmas::accessibleBy($user)
            ->withCount(['screenings' => fn($q) => $q->accessibleBy($user)])
            ->orderByDesc('screenings_count')
            ->limit(5)
            ->get();
        
        $pkmNames = $topPuskesmas->pluck('name')->toArray();
        $pkmCounts = $topPuskesmas->pluck('screenings_count')->toArray();

        // 6. Clinical Examination Results (TCM / BTA)
        $examPositive = ClinicalExamination::accessibleBy($user)->where('result', 'like', '%Positif%')->count();
        $examNegative = ClinicalExamination::accessibleBy($user)->where('result', 'like', '%Negatif%')->count();
        $examWaiting  = ClinicalExamination::accessibleBy($user)->where(function($q) {
            $q->where('result', 'like', '%Menunggu%')
              ->orWhere('status', 'Menunggu Hasil');
        })->count();

        // 7. Treatment Statuses
        $treatmentActive    = PatientTreatment::accessibleBy($user)->whereIn('treatment_status', ['Berjalan', 'Aktif'])->count();
        $treatmentCompleted = PatientTreatment::accessibleBy($user)->where('treatment_status', 'Selesai')->count();
        $treatmentDropped   = PatientTreatment::accessibleBy($user)->whereIn('treatment_status', ['Gagal', 'Putus Obat', 'Meninggal'])->count();

        return view('admin.analytics.index', compact(
            'riskRendah', 'riskSedang', 'riskTinggi', 'totalScreening',
            'terdugaTbCount', 'bukanTerdugaTbCount', 'legacyScreeningCount',
            'statusActionNeeded', 'statusMonitoring', 'statusCompleted',
            'months', 'monthlyTrend',
            'screeningMale', 'screeningFemale',
            'ageAnak', 'ageRemaja', 'ageProduktif', 'ageLansia',
            'rfStats',
            'pkmNames', 'pkmCounts',
            'examPositive', 'examNegative', 'examWaiting',
            'treatmentActive', 'treatmentCompleted', 'treatmentDropped'
        ))->with([
            'title'        => 'Analitik Epidemiologi TB Care',
            'pageTitle'    => 'Pusat Analitik & Tren Epidemiologi TB',
            'pageSubtitle' => 'Visualisasi data analitik skrining, risiko wilayah, profil demografi, dan status diagnostik klinis.'
        ]);
    }
}

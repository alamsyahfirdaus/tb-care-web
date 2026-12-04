<?php

namespace App\Services\Screening;

use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Single Source of Truth for deterministic TB screening evaluation.
 *
 * Implements Phase 3 rules (Rules A, B, C, D), age calculation from DOB in
 * Asia/Jakarta timezone, 6 structured risk factors (RF-01..RF-06),
 * informational BMI calculation, and compatibility mapping for risk_level/status.
 */
class ScreeningEvaluationService
{
    public const RESULT_SUSPECTED = 'Terduga TB';
    public const RESULT_NOT_SUSPECTED = 'Bukan Terduga TB';

    public const RULE_A = 'RULE_A';
    public const RULE_B = 'RULE_B';
    public const RULE_C = 'RULE_C';
    public const RULE_D = 'RULE_D';

    public const ADDITIONAL_SYMPTOM_KEYS = [
        'weight_loss',
        'no_weight_gain',
        'appetite_loss',
        'fever_2_weeks',
        'malaise_2_weeks',
        'night_sweats',
        'shortness_of_breath',
        'hemoptysis',
    ];

    public const ADDITIONAL_SYMPTOM_LABELS = [
        'weight_loss'         => 'BB turun tanpa penyebab jelas',
        'no_weight_gain'      => 'BB tidak naik',
        'appetite_loss'       => 'Nafsu makan turun',
        'fever_2_weeks'       => 'Demam yang tidak diketahui penyebabnya ≥ 2 minggu',
        'malaise_2_weeks'     => 'Badan lemas/lesu ≥ 2 minggu',
        'night_sweats'        => 'Berkeringat di malam hari meskipun tanpa melakukan kegiatan',
        'shortness_of_breath' => 'Sesak napas',
        'hemoptysis'          => 'Kadang dahak bercampur darah',
    ];

    public function timezone(): string
    {
        return (string) config('screening.timezone', 'Asia/Jakarta');
    }

    /**
     * Calculate completed full-year age from DOB relative to screening timestamp.
     *
     * @throws InvalidArgumentException when DOB is invalid, < 1900-01-01, or after screening date.
     */
    public function calculateAgeFromDob(string $dateOfBirth, ?Carbon $screeningNow = null): int
    {
        $tz = $this->timezone();
        $nowWib = ($screeningNow ? $screeningNow->copy() : Carbon::now($tz))->setTimezone($tz);

        try {
            $dobParsed = Carbon::createFromFormat('Y-m-d', trim($dateOfBirth), $tz);
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Format tanggal lahir tidak valid (harus YYYY-MM-DD).');
        }

        if (!$dobParsed || $dobParsed->format('Y-m-d') !== trim($dateOfBirth)) {
            throw new InvalidArgumentException('Tanggal lahir kalender tidak valid.');
        }

        $minDate = Carbon::create(1900, 1, 1, 0, 0, 0, $tz)->startOfDay();
        $dobDay = $dobParsed->copy()->startOfDay();
        $screeningDay = $nowWib->copy()->startOfDay();

        if ($dobDay->lt($minDate)) {
            throw new InvalidArgumentException('Tanggal lahir tidak boleh sebelum tahun 1900.');
        }

        if ($dobDay->gt($screeningDay)) {
            throw new InvalidArgumentException('Tanggal lahir tidak boleh melebihi tanggal skrining.');
        }

        $age = (int) $dobDay->diffInYears($screeningDay, false);
        if ($age < 0) {
            throw new InvalidArgumentException('Tanggal lahir tidak boleh melebihi tanggal skrining.');
        }

        return $age;
    }

    /**
     * Determine whether pregnancy question (RF-06) applies under Phase 3 baseline.
     */
    public function isPregnancyApplicable(string $gender, int $age): bool
    {
        $applicableGender = strtoupper((string) config('screening.pregnancy_applicable_gender', 'P'));
        if (strtoupper($gender) !== $applicableGender) {
            return false;
        }

        $minAge = config('screening.pregnancy_min_age');
        if ($minAge !== null && $age < (int) $minAge) {
            return false;
        }

        return true;
    }

    /**
     * Calculate informational BMI rounded to 1 decimal place (PHP_ROUND_HALF_UP).
     * Returns null when either weight or height is null.
     */
    public function calculateBmi(?float $weightKg, ?float $heightCm): ?float
    {
        if ($weightKg === null || $heightCm === null) {
            return null;
        }

        if ($weightKg <= 0 || $heightCm <= 0) {
            return null;
        }

        $heightMeters = $heightCm / 100.0;
        $bmi = $weightKg / ($heightMeters * $heightMeters);

        return round($bmi, 1, PHP_ROUND_HALF_UP);
    }

    /**
     * Normalize contact history options to canonical enum: tb_so | tb_ro | tidak.
     *
     * @throws InvalidArgumentException
     */
    public function normalizeTbContactHistory($value): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException('Riwayat kontak TB wajib dipilih.');
        }

        $normalized = strtolower(trim($value));
        $normalized = preg_replace('/\s+/', '_', $normalized);

        $map = [
            'tb_so' => 'tb_so',
            'tbso'  => 'tb_so',
            'tb_ro' => 'tb_ro',
            'tbro'  => 'tb_ro',
            'tidak' => 'tidak',
            'no'    => 'tidak',
            'none'  => 'tidak',
        ];

        if (!isset($map[$normalized])) {
            throw new InvalidArgumentException('Pilihan riwayat kontak TB harus tb_so, tb_ro, atau tidak.');
        }

        return $map[$normalized];
    }

    /**
     * Full deterministic screening evaluation following Phase 3 Rules A..D.
     *
     * @param array $input Validated structured payload (risk_factors, measurements, main_symptom, additional_symptoms)
     * @param string $dateOfBirth YYYY-MM-DD from DB close_contact
     * @param string $gender 'L' or 'P' from DB close_contact
     * @param Carbon|null $screeningNow Optional fixed timestamp (primarily for deterministic testing)
     * @return array
     */
    public function evaluate(array $input, string $dateOfBirth, string $gender, ?Carbon $screeningNow = null): array
    {
        $tz = $this->timezone();
        $screenedAt = ($screeningNow ? $screeningNow->copy() : Carbon::now($tz))->setTimezone($tz);
        $age = $this->calculateAgeFromDob($dateOfBirth, $screenedAt);

        $childCutoff = (int) config('screening.child_max_age_exclusive', 15);
        $elderlyMinExclusive = (int) config('screening.elderly_min_age_exclusive', 60);
        $ageCategory = $age < $childCutoff ? '<15' : '>=15';

        // 1. Evaluate 6 Risk Factors (RF-01 .. RF-06)
        $rfInput = $input['risk_factors'] ?? [];
        $tbContact = $this->normalizeTbContactHistory($rfInput['tb_contact_history'] ?? null);
        $rf01 = in_array($tbContact, ['tb_so', 'tb_ro'], true) ? 1 : 0;

        $hasOat = (bool) ($rfInput['has_tb_treatment_history'] ?? false);
        $oatMedicationName = $hasOat ? trim((string) ($rfInput['tb_oat_medication_name'] ?? '')) : null;
        if ($hasOat && mb_strlen((string) $oatMedicationName) < 2) {
            throw new InvalidArgumentException('Nama obat TB/OAT wajib diisi jika pernah berobat OAT.');
        }
        if (!$hasOat) {
            $oatMedicationName = null;
        }
        $rf02 = $hasOat ? 1 : 0;

        $isSmoker = (bool) ($rfInput['is_smoker'] ?? false);
        $rf03 = $isSmoker ? 1 : 0;

        $hasDiabetes = (bool) ($rfInput['has_diabetes'] ?? false);
        $rf04 = $hasDiabetes ? 1 : 0;

        $isElderly = $age > $elderlyMinExclusive; // Literal: 60 => false, 61 => true
        $rf05 = $isElderly ? 1 : 0;

        $normalizedGender = strtoupper($gender) === 'P' ? 'P' : 'L';
        $pregnancyApplicable = $this->isPregnancyApplicable($normalizedGender, $age);
        if ($pregnancyApplicable) {
            if (!array_key_exists('is_pregnant', $rfInput) || $rfInput['is_pregnant'] === null) {
                throw new InvalidArgumentException('Status kehamilan wajib dipilih.');
            }
            $isPregnant = (bool) $rfInput['is_pregnant'];
            $rf06 = $isPregnant ? 1 : 0;
        } else {
            $isPregnant = null; // NULL indicates Not Applicable
            $rf06 = 0;
        }

        $riskFactorsCount = $rf01 + $rf02 + $rf03 + $rf04 + $rf05 + $rf06;

        $activeRiskFactors = [];
        if ($rf01 === 1) {
            $activeRiskFactors[] = 'Riwayat Kontak TB (' . ($tbContact === 'tb_ro' ? 'TB RO' : 'TB SO') . ')';
        }
        if ($rf02 === 1) {
            $activeRiskFactors[] = 'Riwayat TB & OAT' . ($oatMedicationName ? " ({$oatMedicationName})" : '');
        }
        if ($rf03 === 1) {
            $activeRiskFactors[] = 'Merokok';
        }
        if ($rf04 === 1) {
            $activeRiskFactors[] = 'Riwayat DM / Kencing Manis';
        }
        if ($rf05 === 1) {
            $activeRiskFactors[] = "Lansia > {$elderlyMinExclusive} Tahun";
        }
        if ($rf06 === 1) {
            $activeRiskFactors[] = 'Ibu Hamil';
        }

        // 2. Evaluate Symptoms (Main + 8 Individual Additional Symptoms)
        if (!array_key_exists('main_symptom', $input) || $input['main_symptom'] === null) {
            throw new InvalidArgumentException('Pertanyaan gejala utama wajib dijawab.');
        }
        $hasMainSymptom = (bool) $input['main_symptom'];

        $addInput = $input['additional_symptoms'] ?? [];
        $additionalSymptoms = [];
        $additionalSymptomsCount = 0;
        $activeAdditionalSymptoms = [];

        foreach (self::ADDITIONAL_SYMPTOM_KEYS as $key) {
            if (!array_key_exists($key, $addInput) || $addInput[$key] === null) {
                throw new InvalidArgumentException("Gejala tambahan ({$key}) wajib dijawab secara eksplisit.");
            }
            $flag = (bool) $addInput[$key];
            $additionalSymptoms[$key] = $flag;
            if ($flag) {
                $additionalSymptomsCount++;
                $activeAdditionalSymptoms[] = self::ADDITIONAL_SYMPTOM_LABELS[$key];
            }
        }

        $symptomsCount = ($hasMainSymptom ? 1 : 0) + $additionalSymptomsCount;
        $hasCriticalSymptom = $hasMainSymptom || ($additionalSymptoms['hemoptysis'] ?? false);

        // 3. Evaluate Optional Measurements & Informational BMI (NEVER alters rules/RF)
        $measInput = $input['measurements'] ?? [];
        $weightKg = isset($measInput['weight_kg']) && $measInput['weight_kg'] !== '' ? round((float) $measInput['weight_kg'], 2) : null;
        $heightCm = isset($measInput['height_cm']) && $measInput['height_cm'] !== '' ? round((float) $measInput['height_cm'], 2) : null;
        $bpSystolic = isset($measInput['blood_pressure_systolic']) && $measInput['blood_pressure_systolic'] !== '' ? (int) $measInput['blood_pressure_systolic'] : null;
        $bpDiastolic = isset($measInput['blood_pressure_diastolic']) && $measInput['blood_pressure_diastolic'] !== '' ? (int) $measInput['blood_pressure_diastolic'] : null;
        $gdsMgDl = isset($measInput['gds_mg_dl']) && $measInput['gds_mg_dl'] !== '' ? round((float) $measInput['gds_mg_dl'], 2) : null;
        $bmiValue = $this->calculateBmi($weightKg, $heightCm);

        // 4. Formal Rules A -> B -> C -> D (Strictly isolated, configurable only for approved clinical changes)
        $escalateCase910 = (bool) config('screening.escalate_adult_single_symptom_with_high_risk', false);

        if ($age < $childCutoff) {
            if ($hasMainSymptom || $additionalSymptomsCount >= 1) {
                $screeningResult = self::RESULT_SUSPECTED;
                $matchedRule = self::RULE_A;
            } elseif (!$hasMainSymptom && $additionalSymptomsCount === 0 && $riskFactorsCount >= 2) {
                $screeningResult = self::RESULT_SUSPECTED;
                $matchedRule = self::RULE_C;
            } else {
                $screeningResult = self::RESULT_NOT_SUSPECTED;
                $matchedRule = self::RULE_D;
            }
        } else {
            if ($hasMainSymptom && $additionalSymptomsCount >= 1) {
                $screeningResult = self::RESULT_SUSPECTED;
                $matchedRule = self::RULE_B;
            } elseif (!$hasMainSymptom && $additionalSymptomsCount === 0 && $riskFactorsCount >= 2) {
                $screeningResult = self::RESULT_SUSPECTED;
                $matchedRule = self::RULE_C;
            } elseif ($escalateCase910 && $symptomsCount >= 1 && $riskFactorsCount >= 2) {
                // Disabled by default (CV-01 literal Rule D baseline)
                $screeningResult = self::RESULT_SUSPECTED;
                $matchedRule = self::RULE_C;
            } else {
                $screeningResult = self::RESULT_NOT_SUSPECTED;
                $matchedRule = self::RULE_D;
            }
        }

        // 5. Map Compatibility Fields (risk_level, status, tpt_status)
        if ($screeningResult === self::RESULT_SUSPECTED) {
            $riskLevel = 'Risiko Tinggi';
            $workflowStatus = 'Perlu Tindak Lanjut';
            $contactTptStatus = 'Perlu Evaluasi';
        } elseif ($symptomsCount >= 1 || $riskFactorsCount >= 1) {
            $riskLevel = 'Risiko Sedang';
            $workflowStatus = 'Dalam Pemantauan';
            $contactTptStatus = $rf01 === 1 ? 'Perlu Evaluasi' : 'Tidak Perlu';
        } else {
            $riskLevel = 'Risiko Rendah';
            $workflowStatus = 'Selesai';
            $contactTptStatus = 'Tidak Perlu';
        }

        // Informative composite total_score kept backward compatible (never determines rules)
        $totalScore = $riskFactorsCount + $additionalSymptomsCount + ($hasMainSymptom ? 2 : 0);

        $recommendation = $this->buildRecommendation(
            $screeningResult,
            $matchedRule,
            $age,
            $tbContact,
            $symptomsCount,
            $riskFactorsCount,
            $workflowStatus
        );

        return [
            'date_of_birth'             => $dateOfBirth,
            'age'                       => $age,
            'age_at_screening'          => $age,
            'age_category'              => $ageCategory,
            'gender'                    => $normalizedGender,
            'screened_at'               => $screenedAt,
            'screened_at_iso'           => $screenedAt->toIso8601String(),
            'screened_at_formatted'     => $screenedAt->copy()->locale('id')->isoFormat('D MMMM Y'),
            'risk_factors'              => [
                'tb_contact_history'        => $tbContact,
                'has_tb_treatment_history'  => $hasOat,
                'tb_oat_medication_name'    => $oatMedicationName,
                'is_smoker'                 => $isSmoker,
                'has_diabetes'              => $hasDiabetes,
                'is_elderly'                => $isElderly,
                'is_pregnant'               => $isPregnant,
                'pregnancy_applicable'      => $pregnancyApplicable,
                'weights'                   => [
                    'RF-01' => $rf01,
                    'RF-02' => $rf02,
                    'RF-03' => $rf03,
                    'RF-04' => $rf04,
                    'RF-05' => $rf05,
                    'RF-06' => $rf06,
                ],
            ],
            'risk_factors_count'        => $riskFactorsCount,
            'has_main_symptom'          => $hasMainSymptom,
            'additional_symptoms'       => $additionalSymptoms,
            'additional_symptoms_count' => $additionalSymptomsCount,
            'symptoms_count'            => $symptomsCount,
            'has_critical_symptom'      => $hasCriticalSymptom,
            'measurements'              => [
                'weight_kg'                => $weightKg,
                'height_cm'                => $heightCm,
                'blood_pressure_systolic'  => $bpSystolic,
                'blood_pressure_diastolic' => $bpDiastolic,
                'gds_mg_dl'                => $gdsMgDl,
                'bmi_value'                => $bmiValue,
            ],
            'total_score'               => $totalScore,
            'screening_result'          => $screeningResult,
            'matched_rule'              => $matchedRule,
            'risk_level'                => $riskLevel,
            'status'                    => $workflowStatus,
            'contact_tpt_status'        => $contactTptStatus,
            'recommendation'            => $recommendation,
            'evaluation_summary'        => [
                'age_category'               => $ageCategory,
                'is_elderly'                 => $isElderly,
                'pregnancy_applicable'       => $pregnancyApplicable,
                'active_risk_factors'        => $activeRiskFactors,
                'main_symptom'               => $hasMainSymptom,
                'active_additional_symptoms' => $activeAdditionalSymptoms,
            ],
        ];
    }

    public function buildRecommendation(
        string $screeningResult,
        string $matchedRule,
        int $age,
        string $tbContact,
        int $symptomsCount,
        int $riskFactorsCount,
        string $workflowStatus
    ): string {
        if ($screeningResult === self::RESULT_SUSPECTED) {
            if ($tbContact === 'tb_ro') {
                return 'Terduga TB dengan riwayat kontak TB RO. Segera periksakan ke Puskesmas atau fasilitas rujukan TB RO untuk pemeriksaan dahak/klinis lebih lanjut dan gunakan masker di rumah.';
            }
            if ($matchedRule === self::RULE_C) {
                return 'Terduga TB berdasarkan minimal 2 faktor risiko (meski tanpa gejala). Segera konsultasikan ke Puskesmas untuk evaluasi klinis lebih lanjut dan penilaian Terapi Pencegahan TB (TPT).';
            }
            if ($age < 15) {
                return 'Anak (< 15 tahun) memenuhi kriteria Terduga TB. Segera bawa ke Puskesmas untuk pemeriksaan klinis TB anak dan etika pencegahan penularan di rumah.';
            }

            return 'Memenuhi kriteria Terduga TB. Segera kunjungi Puskesmas terdekat untuk pemeriksaan dahak/TCM dan evaluasi petugas kesehatan, serta gunakan masker.';
        }

        if ($workflowStatus === 'Dalam Pemantauan') {
            return 'Hasil skrining Bukan Terduga TB, namun terdapat gejala atau faktor risiko yang perlu dipantau berkala. Jaga ventilasi & PHBS, pantau kondisi dalam 14 hari, dan konsultasikan ke Puskesmas jika gejala bertambah atau untuk evaluasi TPT.';
        }

        return 'Hasil skrining Bukan Terduga TB dan tidak ditemukan faktor risiko maupun gejala TB. Tetap terapkan Perilaku Hidup Bersih dan Sehat (PHBS) dan lakukan skrining ulang bila muncul gejala.';
    }
}

<?php

namespace App\Services\Screening;

use App\Models\ActivityLog;
use App\Models\CloseContact;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\ScreeningAnswer;
use App\Models\ScreeningCategory;
use App\Models\ScreeningQuestion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Handles transactional persistence, idempotency, concurrency-safe code generation,
 * structured answer recording, and unified response transformation for Screenings.
 */
class ScreeningPersistenceService
{
    /**
     * Persist evaluated v2 screening atomically within a database transaction.
     *
     * @throws RuntimeException when idempotency_key conflicts across users or contacts (code 409)
     */
    public function persistV2(
        User $actor,
        CloseContact $contact,
        array $eval,
        ?string $idempotencyKey = null,
        ?string $notes = null
    ): array {
        // 1. Check idempotency early
        if ($idempotencyKey) {
            $existing = Screening::with(['category', 'answers', 'closeContact', 'reviewer'])
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing) {
                if ((int) $existing->user_id !== (int) $actor->id || (int) $existing->close_contact_id !== (int) $contact->id) {
                    throw new RuntimeException('Idempotency key sudah digunakan oleh transaksi lain.', 409);
                }

                return [
                    'screening'         => $existing,
                    'idempotent_replay' => true,
                ];
            }
        }

        $categoryCode = $eval['age_category'] === '<15' ? 'AGE_UNDER_15' : 'AGE_15_PLUS';
        $category = ScreeningCategory::where('code', $categoryCode)->first()
            ?? ScreeningCategory::active()->orderBy('id')->first();

        $patient = $contact->patient;
        $resolvedAddress = $this->resolveAddress($contact, $patient);

        $puskesmasId = optional($patient)->puskesmas_id ?? (Puskesmas::value('id') ?? 1);
        $subdistrictId = optional($patient)->subdistrict_id;
        $villageId = optional($patient)->village_id;
        $districtId = optional(optional($patient)->subdistrict)->district_id;
        $provinceId = optional(optional(optional($patient)->subdistrict)->district)->province_id;

        if ($puskesmasId && (!$subdistrictId || !$districtId || !$provinceId)) {
            $pkmRef = Puskesmas::with('subdistrict.district.province')->find($puskesmasId);
            if ($pkmRef) {
                $subdistrictId = $subdistrictId ?: $pkmRef->subdistrict_id;
                $districtId = $districtId ?: optional($pkmRef->subdistrict)->district_id;
                $provinceId = $provinceId ?: optional(optional($pkmRef->subdistrict)->district)->province_id;
            }
        }

        $maxAttempts = 5;
        $attempt = 0;

        while ($attempt < $maxAttempts) {
            $attempt++;
            try {
                $screening = DB::transaction(function () use (
                    $actor,
                    $contact,
                    $patient,
                    $eval,
                    $category,
                    $resolvedAddress,
                    $puskesmasId,
                    $provinceId,
                    $districtId,
                    $subdistrictId,
                    $villageId,
                    $idempotencyKey,
                    $notes,
                    $attempt
                ) {
                    $code = $this->generateUniqueCodeLocked($eval['screened_at'], $attempt - 1);

                    $rf = $eval['risk_factors'];
                    $meas = $eval['measurements'];

                    $screening = Screening::create([
                        'code'                      => $code,
                        'idempotency_key'           => $idempotencyKey,
                        'user_id'                   => $actor->id,
                        'patient_id'                => $contact->patient_id,
                        'close_contact_id'          => $contact->id,
                        'person_name'               => $contact->name,
                        'nik'                       => $contact->nik,
                        'phone'                     => $contact->phone,
                        'date_of_birth'             => $eval['date_of_birth'],
                        'age'                       => $eval['age'],
                        'age_at_screening'          => $eval['age_at_screening'],
                        'age_category'              => $eval['age_category'],
                        'gender'                    => $eval['gender'],
                        'province_id'               => $provinceId,
                        'district_id'               => $districtId,
                        'subdistrict_id'            => $subdistrictId,
                        'village_id'                => $villageId,
                        'address'                   => $resolvedAddress,
                        'puskesmas_id'              => $puskesmasId,
                        'screening_category_id'     => $category ? $category->id : null,
                        'tb_classification'         => 'TB Paru',
                        'extrapulmonary_organ'      => null,
                        'tb_contact_history'        => $rf['tb_contact_history'],
                        'has_tb_treatment_history'  => $rf['has_tb_treatment_history'],
                        'tb_oat_medication_name'    => $rf['tb_oat_medication_name'],
                        'is_smoker'                 => $rf['is_smoker'],
                        'has_diabetes'              => $rf['has_diabetes'],
                        'is_elderly'                => $rf['is_elderly'],
                        'is_pregnant'               => $rf['is_pregnant'],
                        'weight_kg'                 => $meas['weight_kg'],
                        'height_cm'                 => $meas['height_cm'],
                        'blood_pressure_systolic'   => $meas['blood_pressure_systolic'],
                        'blood_pressure_diastolic'  => $meas['blood_pressure_diastolic'],
                        'gds_mg_dl'                 => $meas['gds_mg_dl'],
                        'bmi_value'                 => $meas['bmi_value'],
                        'has_main_symptom'          => $eval['has_main_symptom'],
                        'additional_symptoms_count' => $eval['additional_symptoms_count'],
                        'risk_factors_count'        => $eval['risk_factors_count'],
                        'screening_result'          => $eval['screening_result'],
                        'matched_rule'              => $eval['matched_rule'],
                        'total_score'               => $eval['total_score'],
                        'symptoms_count'            => $eval['symptoms_count'],
                        'has_critical_symptom'      => $eval['has_critical_symptom'],
                        'risk_level'                => $eval['risk_level'],
                        'recommendation'            => $eval['recommendation'],
                        'status'                    => $eval['status'],
                        'notes'                     => $notes ?: "Skrining Mandiri Anggota Serumah {$contact->name} ({$contact->relationship})",
                        'screened_at'               => $eval['screened_at'],
                    ]);

                    $this->persistStructuredAnswers($screening, $category ? $category->id : null, $eval);

                    // Synchronize household member latest screening status atomically
                    $contact->screening_date = $eval['screened_at']->format('Y-m-d');
                    $contact->screening_result = $eval['screening_result'];
                    $contact->tpt_status = $eval['contact_tpt_status'];
                    $contact->age = $eval['age'];
                    $contact->save();

                    if (class_exists(ActivityLog::class)) {
                        ActivityLog::log(
                            'Submit Skrining TB',
                            'Skrining TB',
                            "Skrining mandiri {$screening->code} untuk anggota serumah {$contact->name}: {$eval['screening_result']} ({$eval['matched_rule']})."
                        );
                    }

                    return $screening;
                });

                $screening->load(['category', 'answers', 'closeContact', 'reviewer']);

                return [
                    'screening'         => $screening,
                    'idempotent_replay' => false,
                ];
            } catch (QueryException $e) {
                if ((string) $e->getCode() === '23000') {
                    // Check whether collision was an idempotent concurrent replay
                    if ($idempotencyKey) {
                        $raceExisting = Screening::with(['category', 'answers', 'closeContact', 'reviewer'])
                            ->where('idempotency_key', $idempotencyKey)
                            ->first();
                        if ($raceExisting) {
                            if ((int) $raceExisting->user_id !== (int) $actor->id
                                || (int) $raceExisting->close_contact_id !== (int) $contact->id) {
                                throw new RuntimeException('Idempotency key sudah digunakan oleh transaksi lain.', 409);
                            }

                            return [
                                'screening'         => $raceExisting,
                                'idempotent_replay' => true,
                            ];
                        }
                    }

                    if ($attempt < $maxAttempts) {
                        continue; // Retry code collision
                    }
                }

                throw $e;
            }
        }

        throw new RuntimeException('Gagal menghasilkan kode skrining unik setelah beberapa percobaan.', 500);
    }

    /**
     * Generate concurrency-safe SCR-YYYYMM-NNNN code inside an active DB transaction.
     */
    public function generateUniqueCodeLocked(Carbon $screenedAtWib, int $offset = 0): string
    {
        $prefix = 'SCR-' . $screenedAtWib->format('Ym') . '-';
        $last = Screening::where('code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        $nextSeq = 1;
        if ($last && preg_match('/SCR-\d+-(\d+)/', (string) $last->code, $m)) {
            $nextSeq = ((int) $m[1]) + 1;
        }
        $nextSeq += $offset;

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    protected function resolveAddress(CloseContact $contact, ?Patient $patient): ?string
    {
        $contactAddr = trim((string) ($contact->address ?? ''));
        if ($contactAddr !== '' && $contactAddr !== '-') {
            return $contactAddr;
        }

        if ($patient) {
            $formatted = trim((string) $patient->formatted_address);
            if ($formatted !== '' && $formatted !== '-') {
                return $formatted;
            }

            $raw = trim((string) ($patient->address ?? ''));
            if ($raw !== '' && $raw !== '-') {
                return $raw;
            }
        }

        return null;
    }

    protected function persistStructuredAnswers(Screening $screening, ?int $categoryId, array $eval): void
    {
        $questionsByCode = collect();
        if ($categoryId) {
            $questionsByCode = ScreeningQuestion::active()
                ->where('screening_category_id', $categoryId)
                ->whereNotNull('question_code')
                ->get()
                ->keyBy('question_code');
        }

        $rows = [];
        $rf = $eval['risk_factors'];
        $w = $rf['weights'];

        $contactLabel = $rf['tb_contact_history'] === 'tb_ro'
            ? 'Ya (TB RO)'
            : ($rf['tb_contact_history'] === 'tb_so' ? 'Ya (TB SO)' : 'Tidak');

        $rows[] = [
            'code'     => 'RF-01',
            'group'    => 'Faktor Risiko',
            'text'     => 'Riwayat kontak TBC (TB SO / TB RO / Tidak)',
            'answer'   => $w['RF-01'] ? '1' : '0',
            'critical' => false,
            'score'    => $w['RF-01'],
            'notes'    => $contactLabel,
        ];

        $rows[] = [
            'code'     => 'RF-02',
            'group'    => 'Faktor Risiko',
            'text'     => 'Riwayat TBC dan pernah berobat OAT',
            'answer'   => $rf['has_tb_treatment_history'] ? '1' : '0',
            'critical' => false,
            'score'    => $w['RF-02'],
            'notes'    => $rf['has_tb_treatment_history']
                ? 'Menjawab Ya - Obat: ' . ($rf['tb_oat_medication_name'] ?? '-')
                : 'Menjawab Tidak',
        ];

        $rows[] = [
            'code'     => 'RF-03',
            'group'    => 'Faktor Risiko',
            'text'     => 'Merokok',
            'answer'   => $rf['is_smoker'] ? '1' : '0',
            'critical' => false,
            'score'    => $w['RF-03'],
            'notes'    => $rf['is_smoker'] ? 'Menjawab Ya' : 'Menjawab Tidak',
        ];

        $rows[] = [
            'code'     => 'RF-04',
            'group'    => 'Faktor Risiko',
            'text'     => 'Riwayat DM / Kencing Manis',
            'answer'   => $rf['has_diabetes'] ? '1' : '0',
            'critical' => false,
            'score'    => $w['RF-04'],
            'notes'    => $rf['has_diabetes'] ? 'Menjawab Ya' : 'Menjawab Tidak',
        ];

        $rows[] = [
            'code'     => 'RF-05',
            'group'    => 'Faktor Risiko',
            'text'     => 'Lansia > 60 Tahun',
            'answer'   => $rf['is_elderly'] ? '1' : '0',
            'critical' => false,
            'score'    => $w['RF-05'],
            'notes'    => ($rf['is_elderly'] ? 'Ya' : 'Tidak') . " (otomatis usia {$eval['age']} th)",
        ];

        if ($rf['pregnancy_applicable']) {
            $rows[] = [
                'code'     => 'RF-06',
                'group'    => 'Faktor Risiko',
                'text'     => 'Ibu Hamil',
                'answer'   => $rf['is_pregnant'] ? '1' : '0',
                'critical' => false,
                'score'    => $w['RF-06'],
                'notes'    => $rf['is_pregnant'] ? 'Menjawab Ya' : 'Menjawab Tidak',
            ];
        }

        // Clinical Measurements (stored only when filled; score always 0)
        $meas = $eval['measurements'];
        $measMap = [
            'MEAS-01' => ['label' => 'Berat Badan (kg)', 'val' => $meas['weight_kg'], 'unit' => 'kg'],
            'MEAS-02' => ['label' => 'Tinggi Badan (cm)', 'val' => $meas['height_cm'], 'unit' => 'cm'],
            'MEAS-03' => ['label' => 'Tekanan Darah Sistolik (mmHg)', 'val' => $meas['blood_pressure_systolic'], 'unit' => 'mmHg'],
            'MEAS-04' => ['label' => 'Tekanan Darah Diastolik (mmHg)', 'val' => $meas['blood_pressure_diastolic'], 'unit' => 'mmHg'],
            'MEAS-05' => ['label' => 'GDS / Gula Darah Sewaktu (mg/dL)', 'val' => $meas['gds_mg_dl'], 'unit' => 'mg/dL'],
        ];
        foreach ($measMap as $code => $meta) {
            if ($meta['val'] !== null) {
                $rows[] = [
                    'code'     => $code,
                    'group'    => 'Pengukuran Klinis',
                    'text'     => $meta['label'],
                    'answer'   => (string) $meta['val'],
                    'critical' => false,
                    'score'    => 0,
                    'notes'    => "{$meta['val']} {$meta['unit']} (opsional)",
                ];
            }
        }

        // Main Symptom
        $rows[] = [
            'code'     => 'SYM-MAIN',
            'group'    => 'Gejala Utama',
            'text'     => 'Batuk terus menerus, berdahak atau tidak berdahak',
            'answer'   => $eval['has_main_symptom'] ? '1' : '0',
            'critical' => true,
            'score'    => $eval['has_main_symptom'] ? 2 : 0,
            'notes'    => $eval['has_main_symptom'] ? 'Menjawab Ya' : 'Menjawab Tidak',
        ];

        // 8 Individual Additional Symptoms
        $symLabels = ScreeningEvaluationService::ADDITIONAL_SYMPTOM_LABELS;
        $symIdx = 1;
        foreach (ScreeningEvaluationService::ADDITIONAL_SYMPTOM_KEYS as $key) {
            $qCode = 'SYM-0' . $symIdx;
            $val = $eval['additional_symptoms'][$key] ?? false;
            $rows[] = [
                'code'     => $qCode,
                'group'    => 'Gejala Tambahan',
                'text'     => $symLabels[$key],
                'answer'   => $val ? '1' : '0',
                'critical' => ($qCode === 'SYM-08'),
                'score'    => $val ? 1 : 0,
                'notes'    => $val ? 'Menjawab Ya' : 'Menjawab Tidak',
            ];
            $symIdx++;
        }

        foreach ($rows as $row) {
            $qModel = $questionsByCode->get($row['code']);
            ScreeningAnswer::create([
                'screening_id'          => $screening->id,
                'screening_question_id' => $qModel ? $qModel->id : null,
                'question_code'         => $row['code'],
                'question_text'         => $qModel ? $qModel->question : $row['text'],
                'group_name'            => $qModel ? $qModel->group : $row['group'],
                'answer'                => $row['answer'],
                'is_critical'           => $qModel ? (bool) $qModel->is_critical : $row['critical'],
                'score'                 => $row['score'],
                'duration_days'         => null,
                'notes'                 => $row['notes'],
            ]);
        }
    }

    /**
     * Format stored screening (handles both v2 structured and legacy records safely).
     */
    public function formatScreeningDetail(Screening $screening): array
    {
        $isLegacy = $screening->isLegacyRecord();
        $ageVal = $screening->age_at_screening ?? $screening->age;
        $ageCategory = $screening->age_category ?? ($ageVal < 15 ? '<15' : '>=15');
        $effectiveResult = $screening->screening_result
            ?? ($screening->has_critical_symptom || $screening->risk_level === 'Risiko Tinggi'
                ? 'Terduga TB'
                : 'Bukan Terduga TB');

        $tz = config('screening.timezone', 'Asia/Jakarta');
        $screenedAtWib = $screening->screened_at
            ? $screening->screened_at->copy()->setTimezone($tz)
            : ($screening->created_at ? $screening->created_at->copy()->setTimezone($tz) : null);

        $activeRiskFactors = [];
        if (!$isLegacy) {
            if (in_array($screening->tb_contact_history, ['tb_so', 'tb_ro'], true)) {
                $activeRiskFactors[] = 'Riwayat Kontak TB (' . ($screening->tb_contact_history === 'tb_ro' ? 'TB RO' : 'TB SO') . ')';
            }
            if ($screening->has_tb_treatment_history) {
                $activeRiskFactors[] = 'Riwayat TB & OAT' . ($screening->tb_oat_medication_name ? " ({$screening->tb_oat_medication_name})" : '');
            }
            if ($screening->is_smoker) {
                $activeRiskFactors[] = 'Merokok';
            }
            if ($screening->has_diabetes) {
                $activeRiskFactors[] = 'Riwayat DM / Kencing Manis';
            }
            if ($screening->is_elderly) {
                $activeRiskFactors[] = 'Lansia > 60 Tahun';
            }
            if ($screening->is_pregnant) {
                $activeRiskFactors[] = 'Ibu Hamil';
            }
        }

        $activeAdditionalSymptoms = [];
        $additionalSymptomsMap = [];
        if (!$isLegacy && $screening->relationLoaded('answers')) {
            $byCode = $screening->answers->whereNotNull('question_code')->keyBy('question_code');
            $symIdx = 1;
            foreach (ScreeningEvaluationService::ADDITIONAL_SYMPTOM_KEYS as $key) {
                $qCode = 'SYM-0' . $symIdx;
                $ansRow = $byCode->get($qCode);
                $flag = $ansRow ? ($ansRow->answer === '1') : false;
                $additionalSymptomsMap[$key] = $flag;
                if ($flag) {
                    $activeAdditionalSymptoms[] = ScreeningEvaluationService::ADDITIONAL_SYMPTOM_LABELS[$key];
                }
                $symIdx++;
            }
        }

        return [
            'id'                        => $screening->id,
            'screening_id'              => $screening->id,
            'code'                      => $screening->code,
            'screening_code'            => $screening->code,
            'is_legacy'                 => $isLegacy,
            'person_name'               => $screening->person_name,
            'nik'                       => $screening->nik,
            'phone'                     => $screening->phone,
            'address'                   => $screening->address,
            'date_of_birth'             => $screening->date_of_birth ? $screening->date_of_birth->format('Y-m-d') : null,
            'age'                       => $ageVal,
            'age_at_screening'          => $ageVal,
            'age_category'              => $ageCategory,
            'gender'                    => $screening->gender,
            'tb_classification'         => $screening->tb_classification ?? 'TB Paru',
            'extrapulmonary_organ'      => $screening->extrapulmonary_organ,
            'close_contact_id'          => $screening->close_contact_id,
            'close_contact'             => $screening->closeContact ? [
                'id'           => $screening->closeContact->id,
                'name'         => $screening->closeContact->name,
                'relationship' => $screening->closeContact->relationship,
                'relation'     => $screening->closeContact->relationship, // backward compatibility key
            ] : null,
            'category_name'             => optional($screening->category)->name,
            'screening_result'          => $screening->screening_result,
            'effective_result'          => $effectiveResult,
            'matched_rule'              => $screening->matched_rule,
            'risk_level'                => $screening->risk_level,
            'status'                    => $screening->status,
            'risk_factors_count'        => $screening->risk_factors_count,
            'has_main_symptom'          => $screening->has_main_symptom,
            'additional_symptoms_count' => $screening->additional_symptoms_count,
            'symptoms_count'            => $screening->symptoms_count,
            'has_critical_symptom'      => (bool) $screening->has_critical_symptom,
            'total_score'               => $screening->total_score,
            'bmi_value'                 => $screening->bmi_value,
            'risk_factors'              => $isLegacy ? null : [
                'tb_contact_history'       => $screening->tb_contact_history,
                'has_tb_treatment_history' => (bool) $screening->has_tb_treatment_history,
                'tb_oat_medication_name'   => $screening->tb_oat_medication_name,
                'is_smoker'                => (bool) $screening->is_smoker,
                'has_diabetes'             => (bool) $screening->has_diabetes,
                'is_elderly'               => (bool) $screening->is_elderly,
                'is_pregnant'              => $screening->is_pregnant,
            ],
            'measurements'              => $isLegacy ? null : [
                'weight_kg'                => $screening->weight_kg,
                'height_cm'                => $screening->height_cm,
                'blood_pressure_systolic'  => $screening->blood_pressure_systolic,
                'blood_pressure_diastolic' => $screening->blood_pressure_diastolic,
                'gds_mg_dl'                => $screening->gds_mg_dl,
                'bmi_value'                => $screening->bmi_value,
            ],
            'symptoms'                  => $isLegacy ? null : [
                'main_symptom'        => (bool) $screening->has_main_symptom,
                'additional_symptoms' => $additionalSymptomsMap,
            ],
            'evaluation_summary'        => $isLegacy ? null : [
                'age_category'               => $ageCategory,
                'is_elderly'                 => (bool) $screening->is_elderly,
                'active_risk_factors'        => $activeRiskFactors,
                'main_symptom'               => (bool) $screening->has_main_symptom,
                'active_additional_symptoms' => $activeAdditionalSymptoms,
            ],
            'recommendation'            => $screening->recommendation,
            'notes'                     => $screening->notes,
            'reviewed_by'               => $screening->reviewed_by,
            'reviewer_name'             => optional($screening->reviewer)->name,
            'reviewed_at'               => $screening->reviewed_at ? $screening->reviewed_at->copy()->setTimezone($tz)->toIso8601String() : null,
            'screened_at'               => $screenedAtWib ? $screenedAtWib->toIso8601String() : null,
            'screened_at_formatted'     => $screenedAtWib ? $screenedAtWib->copy()->locale('id')->isoFormat('D MMMM Y') : null,
            'answers'                   => $screening->answers->map(function ($a) {
                return [
                    'id'            => $a->id,
                    'question_code' => $a->question_code,
                    'question_text' => $a->question_text,
                    'group_name'    => $a->group_name,
                    'answer'        => is_numeric($a->answer) ? (float) $a->answer : $a->answer,
                    'answer_raw'    => $a->answer,
                    'score'         => $a->score,
                    'is_critical'   => (bool) $a->is_critical,
                    'notes'         => $a->notes,
                ];
            })->values(),
        ];
    }
}

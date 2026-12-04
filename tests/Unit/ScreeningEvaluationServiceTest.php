<?php

namespace Tests\Unit;

use App\Services\Screening\ScreeningEvaluationService;
use Carbon\Carbon;
use InvalidArgumentException;
use Tests\TestCase;

class ScreeningEvaluationServiceTest extends TestCase
{
    private ScreeningEvaluationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ScreeningEvaluationService();
    }

    private function baseInput(array $overrides = []): array
    {
        $base = [
            'risk_factors' => [
                'tb_contact_history'       => 'tidak',
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => null,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'measurements' => [
                'weight_kg'                => null,
                'height_cm'                => null,
                'blood_pressure_systolic'  => null,
                'blood_pressure_diastolic' => null,
                'gds_mg_dl'                => null,
            ],
            'main_symptom'        => false,
            'additional_symptoms' => [
                'weight_loss'         => false,
                'no_weight_gain'      => false,
                'appetite_loss'       => false,
                'fever_2_weeks'       => false,
                'malaise_2_weeks'     => false,
                'night_sweats'        => false,
                'shortness_of_breath' => false,
                'hemoptysis'          => false,
            ],
        ];

        return array_replace_recursive($base, $overrides);
    }

    public function test_age_calculation_boundaries_and_leap_year()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');

        // 14 years 11 months 29 days (1 day before 15th birthday)
        $this->assertSame(14, $this->service->calculateAgeFromDob('2011-11-30', $now));
        // Exact 15th birthday
        $this->assertSame(15, $this->service->calculateAgeFromDob('2011-11-29', $now));
        // Exact 60th birthday
        $this->assertSame(60, $this->service->calculateAgeFromDob('1966-11-29', $now));
        // Exact 61st birthday
        $this->assertSame(61, $this->service->calculateAgeFromDob('1965-11-29', $now));

        // Leap year Feb 29 boundary
        $feb28 = Carbon::create(2027, 2, 28, 23, 59, 0, 'Asia/Jakarta');
        $mar01 = Carbon::create(2027, 3, 1, 0, 1, 0, 'Asia/Jakarta');
        $this->assertSame(14, $this->service->calculateAgeFromDob('2012-02-29', $feb28));
        $this->assertSame(15, $this->service->calculateAgeFromDob('2012-02-29', $mar01));
    }

    public function test_future_and_invalid_dates_throw_exception()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');

        $this->expectException(InvalidArgumentException::class);
        $this->service->calculateAgeFromDob('2026-11-30', $now);
    }

    public function test_elderly_threshold_is_strictly_over_60()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');
        $inputWithTbContact = $this->baseInput([
            'risk_factors' => ['tb_contact_history' => 'tb_so'],
        ]);

        // Age 60: NOT elderly -> RF = 1 -> Rule D -> Bukan Terduga TB
        $res60 = $this->service->evaluate($inputWithTbContact, '1966-11-29', 'L', $now);
        $this->assertSame(60, $res60['age']);
        $this->assertFalse($res60['risk_factors']['is_elderly']);
        $this->assertSame(1, $res60['risk_factors_count']);
        $this->assertSame('Bukan Terduga TB', $res60['screening_result']);
        $this->assertSame('RULE_D', $res60['matched_rule']);

        // Age 61: Elderly -> RF = 2 -> Rule C -> Terduga TB
        $res61 = $this->service->evaluate($inputWithTbContact, '1965-11-29', 'L', $now);
        $this->assertSame(61, $res61['age']);
        $this->assertTrue($res61['risk_factors']['is_elderly']);
        $this->assertSame(2, $res61['risk_factors_count']);
        $this->assertSame('Terduga TB', $res61['screening_result']);
        $this->assertSame('RULE_C', $res61['matched_rule']);
    }

    public function test_risk_factor_weights_tb_so_ro_and_gender_pregnancy_lock()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');

        // Male with all 5 RF + spoofed is_pregnant=true -> max RF = 5 and is_pregnant=null
        $maleInput = $this->baseInput([
            'risk_factors' => [
                'tb_contact_history'       => 'TB RO',
                'has_tb_treatment_history' => true,
                'tb_oat_medication_name'   => 'RHZE',
                'is_smoker'                => true,
                'has_diabetes'             => true,
                'is_pregnant'              => true, // ignored for Male
            ],
        ]);
        $maleRes = $this->service->evaluate($maleInput, '1960-01-01', 'L', $now);
        $this->assertNull($maleRes['risk_factors']['is_pregnant']);
        $this->assertSame(5, $maleRes['risk_factors_count']);
        $this->assertSame('tb_ro', $maleRes['risk_factors']['tb_contact_history']);

        // Female with all 6 RF -> RF = 6
        $femaleInput = $this->baseInput([
            'risk_factors' => [
                'tb_contact_history'       => 'TB SO',
                'has_tb_treatment_history' => true,
                'tb_oat_medication_name'   => 'OAT Kategori 1',
                'is_smoker'                => true,
                'has_diabetes'             => true,
                'is_pregnant'              => true,
            ],
        ]);
        $femaleRes = $this->service->evaluate($femaleInput, '1960-01-01', 'P', $now);
        $this->assertTrue($femaleRes['risk_factors']['is_pregnant']);
        $this->assertSame(6, $femaleRes['risk_factors_count']);
    }

    public function test_oat_no_clears_medication_name()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');
        $input = $this->baseInput([
            'risk_factors' => [
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => 'Should Be Cleared',
            ],
        ]);
        $res = $this->service->evaluate($input, '2000-01-01', 'L', $now);
        $this->assertNull($res['risk_factors']['tb_oat_medication_name']);
    }

    public function test_ten_explicit_phase_3_cases_and_bmi_non_influence()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');
        $dobAge10 = '2016-05-10';
        $dobAge20 = '2006-05-10';

        // CASE 1: Age 10, Main=No, Add=1, RF=0 -> Rule A -> Terduga TB
        $c1 = $this->service->evaluate($this->baseInput([
            'additional_symptoms' => ['weight_loss' => true],
        ]), $dobAge10, 'L', $now);
        $this->assertSame('Terduga TB', $c1['screening_result']);
        $this->assertSame('RULE_A', $c1['matched_rule']);

        // CASE 2: Age 10, Main=No, Add=0, RF=2 -> Rule C -> Terduga TB
        $c2 = $this->service->evaluate($this->baseInput([
            'risk_factors' => ['tb_contact_history' => 'tb_so', 'is_smoker' => true],
        ]), $dobAge10, 'L', $now);
        $this->assertSame('Terduga TB', $c2['screening_result']);
        $this->assertSame('RULE_C', $c2['matched_rule']);

        // CASE 3: Age 10, Main=No, Add=0, RF=1 -> Rule D -> Bukan Terduga TB
        $c3 = $this->service->evaluate($this->baseInput([
            'risk_factors' => ['tb_contact_history' => 'tb_so'],
        ]), $dobAge10, 'L', $now);
        $this->assertSame('Bukan Terduga TB', $c3['screening_result']);
        $this->assertSame('RULE_D', $c3['matched_rule']);
        $this->assertSame('Dalam Pemantauan', $c3['status']);
        $this->assertSame('Risiko Sedang', $c3['risk_level']);

        // CASE 4: Age 20, Main=Yes, Add=0, RF=0 -> Rule D -> Bukan Terduga TB
        $c4 = $this->service->evaluate($this->baseInput([
            'main_symptom' => true,
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Bukan Terduga TB', $c4['screening_result']);
        $this->assertSame('RULE_D', $c4['matched_rule']);
        $this->assertSame('Dalam Pemantauan', $c4['status']);

        // CASE 5: Age 20, Main=Yes, Add=1, RF=0 -> Rule B -> Terduga TB
        $c5 = $this->service->evaluate($this->baseInput([
            'main_symptom'        => true,
            'additional_symptoms' => ['shortness_of_breath' => true],
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Terduga TB', $c5['screening_result']);
        $this->assertSame('RULE_B', $c5['matched_rule']);
        $this->assertSame('Perlu Tindak Lanjut', $c5['status']);

        // CASE 6: Age 20, Main=No, Add=1, RF=0 -> Rule D -> Bukan Terduga TB
        $c6 = $this->service->evaluate($this->baseInput([
            'additional_symptoms' => ['fever_2_weeks' => true],
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Bukan Terduga TB', $c6['screening_result']);
        $this->assertSame('RULE_D', $c6['matched_rule']);

        // CASE 7: Age 20, Main=No, Add=0, RF=2 -> Rule C -> Terduga TB
        $c7 = $this->service->evaluate($this->baseInput([
            'risk_factors' => ['tb_contact_history' => 'tb_ro', 'has_diabetes' => true],
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Terduga TB', $c7['screening_result']);
        $this->assertSame('RULE_C', $c7['matched_rule']);

        // CASE 8: Age 20, Main=Yes, Add=1, RF=2 -> Rule B -> Terduga TB
        $c8 = $this->service->evaluate($this->baseInput([
            'risk_factors'        => ['tb_contact_history' => 'tb_so', 'is_smoker' => true],
            'main_symptom'        => true,
            'additional_symptoms' => ['hemoptysis' => true],
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Terduga TB', $c8['screening_result']);
        $this->assertSame('RULE_B', $c8['matched_rule']);

        // CASE 9: Age 20, Main=Yes, Add=0, RF=3 -> Literal Rule D -> Bukan Terduga TB (Dalam Pemantauan)
        $c9 = $this->service->evaluate($this->baseInput([
            'risk_factors' => ['tb_contact_history' => 'tb_so', 'is_smoker' => true, 'has_diabetes' => true],
            'main_symptom' => true,
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Bukan Terduga TB', $c9['screening_result']);
        $this->assertSame('RULE_D', $c9['matched_rule']);
        $this->assertSame('Dalam Pemantauan', $c9['status']);
        $this->assertSame('Risiko Sedang', $c9['risk_level']);

        // CASE 10: Age 20, Main=No, Add=1, RF=3 -> Literal Rule D -> Bukan Terduga TB (Dalam Pemantauan)
        $c10 = $this->service->evaluate($this->baseInput([
            'risk_factors'        => ['tb_contact_history' => 'tb_so', 'is_smoker' => true, 'has_diabetes' => true],
            'additional_symptoms' => ['night_sweats' => true],
        ]), $dobAge20, 'L', $now);
        $this->assertSame('Bukan Terduga TB', $c10['screening_result']);
        $this->assertSame('RULE_D', $c10['matched_rule']);
        $this->assertSame('Dalam Pemantauan', $c10['status']);
        $this->assertSame('Risiko Sedang', $c10['risk_level']);

        // Extreme BMI / GDS with 0 symptoms & 0 RF MUST remain Bukan Terduga TB, Risiko Rendah, Selesai
        $cMeas = $this->service->evaluate($this->baseInput([
            'measurements' => [
                'weight_kg' => 38,
                'height_cm' => 160,
                'gds_mg_dl' => 420,
            ],
        ]), $dobAge20, 'L', $now);
        $this->assertSame(14.8, $cMeas['measurements']['bmi_value']);
        $this->assertSame(0, $cMeas['risk_factors_count']);
        $this->assertSame('Bukan Terduga TB', $cMeas['screening_result']);
        $this->assertSame('Selesai', $cMeas['status']);
        $this->assertSame('Risiko Rendah', $cMeas['risk_level']);
    }

    public function test_all_36_truth_table_partitions_produce_unique_expected_result()
    {
        $now = Carbon::create(2026, 11, 29, 10, 0, 0, 'Asia/Jakarta');
        $dobs = ['<15' => '2016-01-01', '>=15' => '1996-01-01'];
        $addKeys = ScreeningEvaluationService::ADDITIONAL_SYMPTOM_KEYS;

        $count = 0;
        foreach ($dobs as $ageGroup => $dob) {
            foreach ([true, false] as $main) {
                foreach ([0, 1, 2] as $addCount) {
                    foreach ([0, 1, 2] as $rfCount) {
                        $count++;
                        $add = [];
                        foreach ($addKeys as $idx => $key) {
                            $add[$key] = ($idx < $addCount);
                        }

                        $res = $this->service->evaluate([
                            'risk_factors' => [
                                'tb_contact_history'       => $rfCount >= 1 ? 'tb_so' : 'tidak',
                                'has_tb_treatment_history' => false,
                                'tb_oat_medication_name'   => null,
                                'is_smoker'                => $rfCount >= 2,
                                'has_diabetes'             => false,
                                'is_pregnant'              => false,
                            ],
                            'measurements'        => [],
                            'main_symptom'        => $main,
                            'additional_symptoms' => $add,
                        ], $dob, 'L', $now);

                        if ($ageGroup === '<15') {
                            $expected = ($main || $addCount >= 1 || ($rfCount >= 2 && !$main && $addCount === 0))
                                ? 'Terduga TB'
                                : 'Bukan Terduga TB';
                        } else {
                            $expected = (($main && $addCount >= 1) || (!$main && $addCount === 0 && $rfCount >= 2))
                                ? 'Terduga TB'
                                : 'Bukan Terduga TB';
                        }

                        $this->assertSame(
                            $expected,
                            $res['screening_result'],
                            "Mismatch at partition {$ageGroup}, main=" . ($main ? 'Y' : 'N') . ", add={$addCount}, rf={$rfCount}"
                        );
                    }
                }
            }
        }

        $this->assertSame(36, $count);
    }
}

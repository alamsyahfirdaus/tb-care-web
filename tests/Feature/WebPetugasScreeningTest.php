<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\CloseContact;
use App\Models\Officer;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\ScreeningAnswer;
use App\Models\Subdistrict;
use App\Models\User;
use App\Services\Screening\ScreeningEvaluationService;
use App\Services\Screening\ScreeningPersistenceService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class WebPetugasScreeningTest extends TestCase
{
    private array $createdUsers = [];
    private array $createdPatients = [];
    private array $createdContacts = [];
    private array $createdScreenings = [];
    private array $createdPuskesmas = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdUsers)) {
            ActivityLog::whereIn('user_id', $this->createdUsers)->delete();
        }
        if (!empty($this->createdScreenings)) {
            ScreeningAnswer::whereIn('screening_id', $this->createdScreenings)->delete();
            Screening::whereIn('id', $this->createdScreenings)->delete();
        }
        if (!empty($this->createdContacts)) {
            CloseContact::whereIn('id', $this->createdContacts)->delete();
        }
        if (!empty($this->createdPatients)) {
            Patient::whereIn('id', $this->createdPatients)->delete();
        }
        if (!empty($this->createdUsers)) {
            Officer::whereIn('user_id', $this->createdUsers)->delete();
            User::whereIn('id', $this->createdUsers)->delete();
        }
        if (!empty($this->createdPuskesmas)) {
            Puskesmas::whereIn('id', $this->createdPuskesmas)->delete();
        }

        parent::tearDown();
    }

    private function ensureTwoPuskesmas(): array
    {
        $list = Puskesmas::orderBy('id')->limit(2)->get();
        if ($list->count() >= 2) {
            return [$list[0], $list[1]];
        }

        $subdistrictId = optional($list->first())->subdistrict_id ?? Subdistrict::value('id') ?? 1;
        $first = $list->first() ?? Puskesmas::create([
            'name'           => 'Puskesmas Uji A ' . uniqid(),
            'subdistrict_id' => $subdistrictId,
            'address'        => 'Jl. Uji A',
        ]);
        if ($list->isEmpty()) {
            $this->createdPuskesmas[] = $first->id;
        }

        $second = Puskesmas::create([
            'name'           => 'Puskesmas Uji B ' . uniqid(),
            'subdistrict_id' => $subdistrictId,
            'address'        => 'Jl. Uji B',
        ]);
        $this->createdPuskesmas[] = $second->id;

        return [$first, $second];
    }

    private function createOfficerUser(int $userTypeId, ?int $officerTypeId, ?int $puskesmasId): User
    {
        $rand = uniqid();
        $user = User::create([
            'name'         => 'User Uji ' . $rand,
            'username'     => 'web_uji_' . $rand,
            'email'        => "web_uji_{$rand}@tbcare.id",
            'phone'        => '0812' . rand(10000000, 99999999),
            'password'     => bcrypt('password123'),
            'user_type_id' => $userTypeId,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $user->id;

        if ($userTypeId === 3) {
            Officer::create([
                'user_id'         => $user->id,
                'officer_type_id' => $officerTypeId,
                'puskesmas_id'    => $puskesmasId,
                'district_id'     => optional(Puskesmas::with('subdistrict')->find($puskesmasId))->subdistrict->district_id ?? null,
            ]);
        }

        return $user;
    }

    private function createPatientWithContact(int $puskesmasId, array $contactOverrides = []): array
    {
        $rand = uniqid();
        $patientUser = User::create([
            'name'         => 'Pasien Indeks ' . $rand,
            'username'     => 'pat_web_' . $rand,
            'email'        => "pat_web_{$rand}@tbcare.id",
            'phone'        => '0813' . rand(10000000, 99999999),
            'password'     => bcrypt('password123'),
            'user_type_id' => 2,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $patientUser->id;

        $patient = Patient::create([
            'user_id'              => $patientUser->id,
            'nik'                  => '3278' . str_pad((string) rand(100000000000, 999999999999), 12, '0', STR_PAD_LEFT),
            'puskesmas_id'         => $puskesmasId,
            'subdistrict_id'       => Puskesmas::where('id', $puskesmasId)->value('subdistrict_id'),
            'address'              => 'Jl. Kebon Jati No. 5',
            'treatment_start_date' => Carbon::today('Asia/Jakarta')->format('Y-m-d'),
        ]);
        $this->createdPatients[] = $patient->id;

        $contact = CloseContact::create(array_merge([
            'contact_code'     => 'KONT-WEB-' . $rand,
            'patient_id'       => $patient->id,
            'name'             => 'Kontak Serumah ' . $rand,
            'relationship'     => 'Istri',
            'gender'           => 'P',
            'date_of_birth'    => Carbon::now('Asia/Jakarta')->subYears(32)->format('Y-m-d'),
            'age'              => 32,
            'nik'              => null,
            'phone'            => '081500001111',
            'screening_result' => 'Belum Skrining',
            'tpt_status'       => 'Tidak Perlu',
        ], $contactOverrides));
        $this->createdContacts[] = $contact->id;

        return compact('patientUser', 'patient', 'contact');
    }

    private function createV2Screening(
        User $actor,
        CloseContact $contact,
        bool $suspected = true,
        array $payloadOverrides = []
    ): Screening {
        /** @var ScreeningEvaluationService $evaluator */
        $evaluator = app(ScreeningEvaluationService::class);
        /** @var ScreeningPersistenceService $persistence */
        $persistence = app(ScreeningPersistenceService::class);

        $base = [
            'idempotency_key' => 'web-' . Str::uuid(),
            'risk_factors'    => [
                'tb_contact_history'       => 'tb_so',
                'has_tb_treatment_history' => true,
                'tb_oat_medication_name'   => 'RHZE-Phase8Test',
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'measurements'    => [
                'weight_kg'                => 54.0,
                'height_cm'                => 160.0,
                'blood_pressure_systolic'  => 118,
                'blood_pressure_diastolic' => 78,
                'gds_mg_dl'                => 98.0,
            ],
            'main_symptom'        => $suspected,
            'additional_symptoms' => [
                'weight_loss'         => $suspected,
                'no_weight_gain'      => false,
                'appetite_loss'       => false,
                'fever_2_weeks'       => false,
                'malaise_2_weeks'     => false,
                'night_sweats'        => false,
                'shortness_of_breath' => false,
                'hemoptysis'          => false,
            ],
            'notes' => 'Catatan awal pasien',
        ];

        $payload = array_replace_recursive($base, $payloadOverrides);
        if (!$suspected && !isset($payloadOverrides['risk_factors'])) {
            $payload['risk_factors'] = [
                'tb_contact_history'       => 'tidak',
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => null,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ];
        }

        $dobStr = $contact->date_of_birth instanceof Carbon
            ? $contact->date_of_birth->format('Y-m-d')
            : (string) $contact->date_of_birth;
        $eval = $evaluator->evaluate($payload, $dobStr, $contact->gender ?? 'L');

        $res = $persistence->persistV2(
            $actor,
            $contact,
            $eval,
            $payload['idempotency_key'],
            $payload['notes']
        );
        $this->createdScreenings[] = $res['screening']->id;

        return $res['screening'];
    }

    public function test_screening_index_filters_search_badges_and_terminology_accurately()
    {
        [$pkmA, $pkmB] = $this->ensureTwoPuskesmas();
        $pjtbA = $this->createOfficerUser(3, 3, $pkmA->id);

        $envSuspect = $this->createPatientWithContact($pkmA->id, ['name' => 'Ani Suspek Unik', 'relationship' => 'Istri']);
        $envNotSuspect = $this->createPatientWithContact($pkmA->id, ['name' => 'Budi Sehat Unik', 'gender' => 'L', 'relationship' => 'Suami']);
        $envOtherPkm = $this->createPatientWithContact($pkmB->id, ['name' => 'Citra Luar Wilayah']);

        $scrSuspect = $this->createV2Screening($envSuspect['patientUser'], $envSuspect['contact'], true);
        $scrNotSuspect = $this->createV2Screening($envNotSuspect['patientUser'], $envNotSuspect['contact'], false);
        $scrOther = $this->createV2Screening($envOtherPkm['patientUser'], $envOtherPkm['contact'], true);

        // Create a historical legacy record (screening_result = NULL) in Puskesmas A
        $legacyScr = Screening::create([
            'code'                 => 'SCR-LEG-' . uniqid(),
            'user_id'              => $envNotSuspect['patientUser']->id,
            'patient_id'           => $envNotSuspect['patient']->id,
            'person_name'          => 'Deni Legacy Historis',
            'age'                  => 40,
            'gender'               => 'L',
            'puskesmas_id'         => $pkmA->id,
            'subdistrict_id'       => $pkmA->subdistrict_id,
            'total_score'          => 1,
            'risk_level'           => 'Risiko Rendah',
            'status'               => 'Selesai',
            'symptoms_count'       => 0,
            'has_critical_symptom' => false,
            'screening_result'     => null,
            'screened_at'          => Carbon::now('Asia/Jakarta')->subDays(2),
        ]);
        $this->createdScreenings[] = $legacyScr->id;

        // 1. PJTB A sees Puskesmas A records only, NEVER Puskesmas B, and NEVER labels household contact as "Pasien TB"
        $respAll = $this->actingAs($pjtbA)->get(route('screenings.index'));
        $respAll->assertStatus(200);
        $respAll->assertSee($scrSuspect->code);
        $respAll->assertSee($scrNotSuspect->code);
        $respAll->assertSee($legacyScr->code);
        $respAll->assertDontSee($scrOther->code);
        $respAll->assertSee('Kontak Serumah: Istri');
        $respAll->assertSee('Rekam Lama (Legacy)');

        // 2. Exact Terduga TB filter MUST exclude Bukan Terduga TB and Legacy
        $respTerduga = $this->actingAs($pjtbA)->get(route('screenings.index', ['result' => 'Terduga TB']));
        $respTerduga->assertStatus(200);
        $respTerduga->assertSee($scrSuspect->code);
        $respTerduga->assertDontSee($scrNotSuspect->code);
        $respTerduga->assertDontSee($legacyScr->code);

        // 3. Exact Bukan Terduga TB filter MUST exclude Terduga TB
        $respBukan = $this->actingAs($pjtbA)->get(route('screenings.index', ['result' => 'Bukan Terduga TB']));
        $respBukan->assertStatus(200);
        $respBukan->assertSee($scrNotSuspect->code);
        $respBukan->assertDontSee($scrSuspect->code);
        $respBukan->assertDontSee($legacyScr->code);

        // 4. Search keyword by index patient name finds linked screening
        $respSearch = $this->actingAs($pjtbA)->get(route('screenings.index', ['q' => $envSuspect['patientUser']->name]));
        $respSearch->assertStatus(200);
        $respSearch->assertSee($scrSuspect->code);
        $respSearch->assertDontSee($scrNotSuspect->code);

        // 5. Legacy filter
        $respLegacy = $this->actingAs($pjtbA)->get(route('screenings.index', ['result' => 'legacy']));
        $respLegacy->assertStatus(200);
        $respLegacy->assertSee($legacyScr->code);
        $respLegacy->assertDontSee($scrSuspect->code);
    }

    public function test_screening_detail_displays_all_v2_sections_and_safe_legacy_fallback()
    {
        [$pkmA] = $this->ensureTwoPuskesmas();
        $pjtbA = $this->createOfficerUser(3, 3, $pkmA->id);

        $env = $this->createPatientWithContact($pkmA->id, [
            'name'         => 'Siti Detail Kontak',
            'relationship' => 'Anak',
            'gender'       => 'P',
        ]);
        $scrV2 = $this->createV2Screening($env['patientUser'], $env['contact'], true);

        $respDetail = $this->actingAs($pjtbA)->get(route('screenings.show', $scrV2->encrypted_id));
        $respDetail->assertStatus(200);
        $respDetail->assertSee($scrV2->code);
        $respDetail->assertSee('Siti Detail Kontak');
        $respDetail->assertSee('Terduga TB');
        $respDetail->assertSee('RULE_B');
        $respDetail->assertSee('RF-01');
        $respDetail->assertSee('RF-02');
        $respDetail->assertSee('RHZE-Phase8Test');
        $respDetail->assertSee('RF-06');
        $respDetail->assertSee('54 kg');
        $respDetail->assertSee('160 cm');
        $respDetail->assertSee('118/78 mmHg');
        $respDetail->assertSee('98 mg/dL');
        $respDetail->assertSee('21.1 kg/m2');
        $respDetail->assertSee('SYM-MAIN');
        $respDetail->assertSee('SYM-01');
        $respDetail->assertSee('SYM-08');
        $respDetail->assertSee('bukan diagnosis pasti TB');

        // Legacy record must NOT fabricate rule or v2 fields
        $legacyScr = Screening::create([
            'code'                 => 'SCR-LEG-SHOW-' . uniqid(),
            'user_id'              => $env['patientUser']->id,
            'patient_id'           => $env['patient']->id,
            'person_name'          => 'Legacy Tanpa V2',
            'age'                  => 50,
            'gender'               => 'L',
            'puskesmas_id'         => $pkmA->id,
            'subdistrict_id'       => $pkmA->subdistrict_id,
            'total_score'          => 2,
            'risk_level'           => 'Risiko Sedang',
            'status'               => 'Dalam Pemantauan',
            'symptoms_count'       => 1,
            'has_critical_symptom' => false,
            'screening_result'     => null,
        ]);
        $this->createdScreenings[] = $legacyScr->id;

        $respLegacy = $this->actingAs($pjtbA)->get(route('screenings.show', $legacyScr->encrypted_id));
        $respLegacy->assertStatus(200);
        $respLegacy->assertSee('Rekam Skrining Historis (Legacy');
        $respLegacy->assertDontSee('RULE_A');
        $respLegacy->assertDontSee('RULE_B');
        $respLegacy->assertDontSee('Rincian 6 Faktor Risiko');
    }

    public function test_status_update_records_review_audit_without_altering_clinical_fields_and_blocks_idor()
    {
        [$pkmA, $pkmB] = $this->ensureTwoPuskesmas();
        $pjtbA = $this->createOfficerUser(3, 3, $pkmA->id);
        $pjtbB = $this->createOfficerUser(3, 3, $pkmB->id);
        $kader = $this->createOfficerUser(3, 4, $pkmA->id);

        $env = $this->createPatientWithContact($pkmA->id);
        $scr = $this->createV2Screening($env['patientUser'], $env['contact'], true);

        $originalResult = $scr->screening_result;
        $originalRule = $scr->matched_rule;
        $originalRfCount = $scr->risk_factors_count;
        $originalAge = $scr->age_at_screening;
        $originalAddSym = $scr->additional_symptoms_count;

        // Cross-Puskesmas officer gets 403
        $this->actingAs($pjtbB)
            ->patch(route('screenings.update_status', $scr->encrypted_id), ['status' => 'Selesai'])
            ->assertStatus(403);
        $this->actingAs($pjtbB)
            ->get(route('screenings.show', $scr->encrypted_id))
            ->assertStatus(403);

        // Kader & Patient blocked on web route
        $this->actingAs($kader)
            ->patch(route('screenings.update_status', $scr->encrypted_id), ['status' => 'Selesai'])
            ->assertStatus(302);
        $this->actingAs($env['patientUser'])
            ->get(route('screenings.index'))
            ->assertStatus(302);

        // Invalid status rejected
        $this->actingAs($pjtbA)
            ->patch(route('screenings.update_status', $scr->encrypted_id), ['status' => 'DiagnosedTB'])
            ->assertSessionHasErrors('status');

        // Authorized status update records reviewed_by & server reviewed_at without overwriting spoofed inputs or clinical fields
        $respOk = $this->actingAs($pjtbA)->patch(route('screenings.update_status', $scr->encrypted_id), [
            'status'           => 'Dalam Pemantauan',
            'notes'            => 'Sudah dijadwalkan pemeriksaan dahak TCM.',
            'screening_result' => 'Bukan Terduga TB', // spoof attempt must be ignored
            'reviewed_by'      => 999999, // spoof attempt must be ignored
        ]);
        $respOk->assertSessionHas('success');

        $scr->refresh();
        $this->assertSame('Dalam Pemantauan', $scr->status);
        $this->assertSame('Sudah dijadwalkan pemeriksaan dahak TCM.', $scr->notes);
        $this->assertSame((int) $pjtbA->id, (int) $scr->reviewed_by);
        $this->assertNotNull($scr->reviewed_at);

        // Clinical evaluation fields untouched
        $this->assertSame($originalResult, $scr->screening_result);
        $this->assertSame($originalRule, $scr->matched_rule);
        $this->assertSame($originalRfCount, $scr->risk_factors_count);
        $this->assertSame($originalAge, $scr->age_at_screening);
        $this->assertSame($originalAddSym, $scr->additional_symptoms_count);

        // Cross-Puskesmas delete rejected 403 & tampered encrypted ID rejected 404
        $this->actingAs($pjtbB)
            ->delete(route('screenings.destroy', $scr->encrypted_id))
            ->assertStatus(403);
        $this->actingAs($pjtbA)
            ->get(route('screenings.show', 'tampered-invalid-token'))
            ->assertStatus(404);
    }

    public function test_patient_detail_dashboard_analytics_and_reports_handle_v2_and_legacy_accurately()
    {
        [$pkmA] = $this->ensureTwoPuskesmas();
        $pjtbA = $this->createOfficerUser(3, 3, $pkmA->id);

        // Create contacts right at age boundaries (14, 60 vs 61)
        $envChild = $this->createPatientWithContact($pkmA->id, [
            'name'          => 'Anak 14 Tahun',
            'date_of_birth' => Carbon::now('Asia/Jakarta')->subYears(14)->subMonths(2)->format('Y-m-d'),
            'age'           => 14,
        ]);
        $env60 = $this->createPatientWithContact($pkmA->id, [
            'name'          => 'Dewasa 60 Tahun',
            'gender'        => 'L',
            'date_of_birth' => Carbon::now('Asia/Jakarta')->subYears(60)->subMonths(1)->format('Y-m-d'),
            'age'           => 60,
        ]);
        $env61 = $this->createPatientWithContact($pkmA->id, [
            'name'          => 'Lansia 61 Tahun',
            'gender'        => 'L',
            'date_of_birth' => Carbon::now('Asia/Jakarta')->subYears(61)->subMonths(1)->format('Y-m-d'),
            'age'           => 61,
        ]);

        // Child + main symptom -> Terduga TB (RULE_A)
        $scrChild = $this->createV2Screening($envChild['patientUser'], $envChild['contact'], true, [
            'risk_factors' => [
                'tb_contact_history'       => 'tidak',
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => null,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'additional_symptoms' => [
                'weight_loss' => false,
            ],
        ]);
        // Age 60 + 1 risk factor (TB SO, NOT elderly) -> RF=1 -> Rule D -> Bukan Terduga TB
        $scr60 = $this->createV2Screening($env60['patientUser'], $env60['contact'], false, [
            'risk_factors' => [
                'tb_contact_history'       => 'tb_so',
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => null,
                'is_smoker'                => false,
                'has_diabetes'             => false,
            ],
        ]);
        // Age 61 + TB SO -> RF-01 (1) + RF-05 elderly (1) = RF 2 -> RULE_C -> Terduga TB
        $scr61 = $this->createV2Screening($env61['patientUser'], $env61['contact'], false, [
            'risk_factors' => [
                'tb_contact_history'       => 'tb_so',
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => null,
                'is_smoker'                => false,
                'has_diabetes'             => false,
            ],
        ]);
        // Legacy record with screened_at in different month to verify NO duplicate counting across months
        $scrLegacyDiffMonth = Screening::create([
            'code'                 => 'SCR-NODUP-' . uniqid(),
            'user_id'              => $env60['patientUser']->id,
            'patient_id'           => $env60['patient']->id,
            'person_name'          => 'Legacy Bulan Lalu',
            'age'                  => 30,
            'gender'               => 'L',
            'puskesmas_id'         => $pkmA->id,
            'subdistrict_id'       => $pkmA->subdistrict_id,
            'total_score'          => 0,
            'risk_level'           => 'Risiko Rendah',
            'status'               => 'Selesai',
            'symptoms_count'       => 0,
            'has_critical_symptom' => false,
            'screening_result'     => null,
            'screened_at'          => Carbon::now('Asia/Jakarta')->subMonths(2)->startOfMonth()->addDays(5),
        ]);
        $this->createdScreenings[] = $scrLegacyDiffMonth->id;

        // 1. Patient detail tabs show updated badges and contact/screening info
        $respPatShow = $this->actingAs($pjtbA)->get(route('patients.show', $env61['patient']->encrypted_id));
        $respPatShow->assertStatus(200);
        $respPatShow->assertSee($scr61->code);
        $respPatShow->assertSee('Lansia 61 Tahun');
        $respPatShow->assertSee('Terduga TB');

        // 1b. Verify age_category filter & LengthAwarePaginator
        $respAgeUnder15 = $this->actingAs($pjtbA)->get(route('screenings.index', ['age_category' => '<15']));
        $respAgeUnder15->assertStatus(200);
        $respAgeUnder15->assertSee($scrChild->code);
        $respAgeUnder15->assertDontSee($scr61->code);
        $respAgeUnder15->assertViewHas('screenings', fn ($p) => $p instanceof \Illuminate\Pagination\LengthAwarePaginator);

        // 2. Dashboard loads with v2 + legacy breakdown & screening age categories (<15 vs >=15)
        $respDash = $this->actingAs($pjtbA)->get(route('dashboard'));
        $respDash->assertStatus(200);
        $respDash->assertSee('Klasifikasi Hasil &amp; Status Skrining:', false);
        $respDash->assertSee('Terduga TB:');
        $respDash->assertSee('Bukan Terduga TB:');
        $respDash->assertViewHas('ageUnder15Count', fn ($cnt) => (int) $cnt >= 1);
        $respDash->assertViewHas('ageFifteenPlusCount', fn ($cnt) => (int) $cnt >= 2);

        // 3. Analytics follows Phase 3 >60 threshold, avoids cross-month duplicate counting, and calculates RF-01..RF-06 on v2 only
        $respAnalytics = $this->actingAs($pjtbA)->get(route('analytics.index'));
        $respAnalytics->assertStatus(200);
        $respAnalytics->assertSee('Lansia (&gt;60)', false);
        $respAnalytics->assertSee('Dewasa (25-60)');
        $respAnalytics->assertViewHas('ageLansia', function ($lansia) use ($pkmA, $pjtbA) {
            $expectedLansia = Screening::accessibleBy($pjtbA)->whereRaw('COALESCE(age_at_screening, age) > 60')->count();
            return (int) $lansia === (int) $expectedLansia && $lansia >= 1;
        });
        $respAnalytics->assertViewHas('rfStats', function ($rfStats) use ($pjtbA) {
            $expectedV2Total = Screening::accessibleBy($pjtbA)->whereNotNull('screening_result')->count();
            return is_array($rfStats)
                && array_key_exists('v2_total', $rfStats)
                && array_key_exists('kontak_tb', $rfStats)
                && array_key_exists('riwayat_oat', $rfStats)
                && array_key_exists('merokok', $rfStats)
                && array_key_exists('diabetes', $rfStats)
                && array_key_exists('lansia', $rfStats)
                && array_key_exists('ibu_hamil', $rfStats)
                && (int) $rfStats['v2_total'] === (int) $expectedV2Total
                && (int) $rfStats['kontak_tb'] >= 2
                && (int) $rfStats['lansia'] >= 1;
        });

        // 4. Reports filter exact Terduga TB vs Bukan Terduga TB + Print + CSV export
        $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $start = Carbon::now('Asia/Jakarta')->subDays(7)->format('Y-m-d');

        $respRepTerduga = $this->actingAs($pjtbA)->get(route('reports.index', [
            'type'             => 'screening',
            'start_date'       => $start,
            'end_date'         => $today,
            'screening_result' => 'Terduga TB',
        ]));
        $respRepTerduga->assertStatus(200);
        $respRepTerduga->assertSee($scrChild->code);
        $respRepTerduga->assertSee($scr61->code);
        $respRepTerduga->assertDontSee($scr60->code);
        $respRepTerduga->assertDontSee($scrLegacyDiffMonth->code);

        $respPrint = $this->actingAs($pjtbA)->get(route('reports.print', [
            'type'             => 'screening',
            'start_date'       => $start,
            'end_date'         => $today,
            'screening_result' => 'Bukan Terduga TB',
        ]));
        $respPrint->assertStatus(200);
        $respPrint->assertSee($scr60->code);
        $respPrint->assertDontSee($scr61->code);

        $respCsv = $this->actingAs($pjtbA)->get(route('reports.export', [
            'type'       => 'screening',
            'start_date' => $start,
            'end_date'   => $today,
        ]));
        $respCsv->assertStatus(200);
        $csvContent = $respCsv->streamedContent();
        $this->assertStringContainsString('Hasil Skrining', $csvContent);
        $this->assertStringContainsString($scr61->code, $csvContent);
        $this->assertStringContainsString('Terduga TB', $csvContent);
        $this->assertStringContainsString('Bukan Terduga TB', $csvContent);
    }

    public function test_security_hardening_dates_like_wildcards_xss_and_csrf_routes()
    {
        [$pkmA] = $this->ensureTwoPuskesmas();
        $pjtbA = $this->createOfficerUser(3, 3, $pkmA->id);

        // 1. XSS payload in contact/person_name and notes must be escaped in HTML responses
        $envXss = $this->createPatientWithContact($pkmA->id, [
            'name' => '<script>alert("xss")</script>',
        ]);
        $scrXss = $this->createV2Screening($envXss['patientUser'], $envXss['contact'], true, [
            'notes' => '<img src=x onerror=alert(1)>',
        ]);

        // 2. Literal name without '%' or '_' for LIKE wildcard escape verification
        $envSafe = $this->createPatientWithContact($pkmA->id, [
            'name' => 'Kontak Aman Literal99',
        ]);
        $scrSafe = $this->createV2Screening($envSafe['patientUser'], $envSafe['contact'], false);

        $respIdxXss = $this->actingAs($pjtbA)->get(route('screenings.index'));
        $respIdxXss->assertStatus(200);
        $respIdxXss->assertDontSee('<script>alert("xss")</script>', false);
        $respIdxXss->assertSee('&lt;script&gt;', false);

        $respShowXss = $this->actingAs($pjtbA)->get(route('screenings.show', $scrXss->encrypted_id));
        $respShowXss->assertStatus(200);
        $respShowXss->assertDontSee('<script>alert("xss")</script>', false);
        $respShowXss->assertDontSee('<img src=x onerror=alert(1)>', false);
        $respShowXss->assertSee('&lt;img src=x onerror=alert(1)&gt;', false);

        $respContactsXss = $this->actingAs($pjtbA)->get(route('contacts.index'));
        $respContactsXss->assertStatus(200);
        $respContactsXss->assertDontSee('<script>alert("xss")</script>', false);
        $respContactsXss->assertSee('&lt;script&gt;', false);

        // 3. LIKE wildcard characters '%' and '_' must be escaped so they don't match arbitrary rows
        $respWildcardPercent = $this->actingAs($pjtbA)->get(route('screenings.index', ['q' => '%']));
        $respWildcardPercent->assertStatus(200);
        $respWildcardPercent->assertDontSee($scrSafe->code);

        $respWildcardUnderscore = $this->actingAs($pjtbA)->get(route('screenings.index', ['q' => 'Kontak_Aman']));
        $respWildcardUnderscore->assertStatus(200);
        $respWildcardUnderscore->assertDontSee($scrSafe->code);

        $respContactWildcard = $this->actingAs($pjtbA)->get(route('contacts.index', ['q' => 'Kontak_Aman']));
        $respContactWildcard->assertStatus(200);
        $respContactWildcard->assertDontSee('Kontak Aman Literal99');

        $respExactLiteral = $this->actingAs($pjtbA)->get(route('screenings.index', ['q' => 'Aman Literal99']));
        $respExactLiteral->assertStatus(200);
        $respExactLiteral->assertSee($scrSafe->code);

        // 4. Malformed dates in screening & report queries must fall back safely without 500 errors
        $this->actingAs($pjtbA)
            ->get(route('screenings.index', ['date_start' => 'not-a-date', 'date_end' => '2026-99-99']))
            ->assertStatus(200);

        $this->actingAs($pjtbA)
            ->get(route('reports.index', ['type' => 'screening', 'start_date' => 'invalid', 'end_date' => '2026-02-31']))
            ->assertStatus(200);

        $this->actingAs($pjtbA)
            ->get(route('reports.print', ['type' => 'screening', 'start_date' => 'invalid', 'end_date' => '2026-02-31']))
            ->assertStatus(200);

        $this->actingAs($pjtbA)
            ->get(route('reports.export', ['type' => 'screening', 'start_date' => 'invalid', 'end_date' => '2026-02-31']))
            ->assertStatus(200);

        // 5. CSRF & RBAC middleware attached to web state-changing screening routes
        $updateRoute = app('router')->getRoutes()->getByName('screenings.update_status');
        $destroyRoute = app('router')->getRoutes()->getByName('screenings.destroy');
        $this->assertNotNull($updateRoute);
        $this->assertNotNull($destroyRoute);
        $this->assertContains('web', $updateRoute->gatherMiddleware());
        $this->assertContains('auth', $updateRoute->gatherMiddleware());
        $this->assertContains('web.admin', $updateRoute->gatherMiddleware());
        $this->assertContains('web', $destroyRoute->gatherMiddleware());
    }
}

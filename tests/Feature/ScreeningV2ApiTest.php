<?php

namespace Tests\Feature;

use App\Models\CloseContact;
use App\Models\Officer;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\ScreeningAnswer;
use App\Models\User;
use Carbon\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ScreeningV2ApiTest extends TestCase
{
    private array $createdUsers = [];
    private array $createdPatients = [];
    private array $createdContacts = [];
    private array $createdScreenings = [];

    protected function tearDown(): void
    {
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

        parent::tearDown();
    }

    private function createPatientEnv(bool $isActive = true, string $address = 'Jl. Mawar No. 10'): array
    {
        $rand = rand(100000, 999999);
        $user = User::create([
            'name'         => 'Pasien Uji ' . $rand,
            'username'     => 'pasien_v2_' . $rand,
            'email'        => "pasien_v2_{$rand}@tbcare.id",
            'phone'        => '0812' . rand(10000000, 99999999),
            'password'     => bcrypt('password123'),
            'user_type_id' => 2,
            'is_active'    => $isActive,
        ]);
        $this->createdUsers[] = $user->id;

        $puskesmasId = Puskesmas::value('id') ?? 1;
        $patient = Patient::create([
            'user_id'              => $user->id,
            'nik'                  => '3278' . str_pad((string) $rand, 12, '0', STR_PAD_LEFT),
            'puskesmas_id'         => $puskesmasId,
            'address'              => $address,
            'treatment_start_date' => Carbon::today('Asia/Jakarta')->format('Y-m-d'),
        ]);
        $this->createdPatients[] = $patient->id;

        return compact('user', 'patient');
    }

    private function createContact(Patient $patient, array $overrides = []): CloseContact
    {
        $contact = CloseContact::create(array_merge([
            'contact_code'     => 'KONT-V2-' . uniqid(),
            'patient_id'       => $patient->id,
            'name'             => 'Anggota Uji',
            'relationship'     => 'Keluarga Serumah',
            'gender'           => 'P',
            'date_of_birth'    => Carbon::now('Asia/Jakarta')->subYears(28)->format('Y-m-d'),
            'age'              => 28,
            'nik'              => null,
            'screening_result' => 'Belum Skrining',
            'tpt_status'       => 'Tidak Perlu',
        ], $overrides));

        $this->createdContacts[] = $contact->id;
        return $contact;
    }

    private function validV2Payload(int $closeContactId, array $overrides = []): array
    {
        $payload = [
            'close_contact_id' => $closeContactId,
            'idempotency_key'  => 'idem-' . uniqid('', true),
            'risk_factors'     => [
                'tb_contact_history'       => 'tb_so',
                'has_tb_treatment_history' => false,
                'tb_oat_medication_name'   => null,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'measurements' => [
                'weight_kg'                => 58.5,
                'height_cm'                => 165,
                'blood_pressure_systolic'  => 120,
                'blood_pressure_diastolic' => 80,
                'gds_mg_dl'                => 105,
            ],
            'main_symptom'        => true,
            'additional_symptoms' => [
                'weight_loss'         => true,
                'no_weight_gain'      => false,
                'appetite_loss'       => false,
                'fever_2_weeks'       => false,
                'malaise_2_weeks'     => false,
                'night_sweats'        => false,
                'shortness_of_breath' => false,
                'hemoptysis'          => false,
            ],
        ];

        return array_replace_recursive($payload, $overrides);
    }

    public function test_unauthenticated_and_inactive_and_kader_requests_are_blocked()
    {
        $this->getJson('/api/screening/categories')->assertStatus(401);
        $this->postJson('/api/screening/questions', ['category_id' => 1])->assertStatus(401);
        $this->postJson('/api/screening/submit', [])->assertStatus(401);
        $this->getJson('/api/screening/history')->assertStatus(401);
        $this->getJson('/api/screening/detail/1')->assertStatus(401);

        // Inactive user
        $inactive = $this->createPatientEnv(isActive: false);
        Sanctum::actingAs($inactive['user']);
        $this->postJson('/api/screening/submit', [])
            ->assertStatus(403)
            ->assertJsonPath('code', 'ACCOUNT_DEACTIVATED');

        // Kader trying to submit
        $rand = rand(100000, 999999);
        $kaderUser = User::create([
            'name'         => 'Kader Uji ' . $rand,
            'username'     => 'kader_v2_' . $rand,
            'email'        => "kader_v2_{$rand}@tbcare.id",
            'password'     => bcrypt('password123'),
            'user_type_id' => 3,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $kaderUser->id;
        Officer::create([
            'user_id'         => $kaderUser->id,
            'officer_type_id' => 4,
            'puskesmas_id'    => Puskesmas::value('id') ?? 1,
        ]);

        Sanctum::actingAs($kaderUser);
        $this->postJson('/api/screening/submit', [])->assertStatus(403);
    }

    public function test_categories_and_questions_endpoints_return_canonical_non_inverted_metadata()
    {
        $env = $this->createPatientEnv();
        Sanctum::actingAs($env['user']);

        $catRes = $this->getJson('/api/screening/categories')->assertStatus(200);
        $cats = collect($catRes->json('data'));
        $this->assertCount(2, $cats);
        $childCat = $cats->firstWhere('code', 'AGE_UNDER_15');
        $adultCat = $cats->firstWhere('code', 'AGE_15_PLUS');
        $this->assertSame(0, $childCat['min_age']);
        $this->assertSame(14, $childCat['max_age']);
        $this->assertSame(15, $adultCat['min_age']);

        // Child category must NOT contain RF-05 (Lansia > 60)
        $childQRes = $this->postJson('/api/screening/questions', ['category_id' => $childCat['id']])->assertStatus(200);
        $childCodes = collect($childQRes->json('data'))
            ->flatMap(fn ($g) => collect($g['sub_questions'])->pluck('question_code'))
            ->all();
        $this->assertContains('RF-01', $childCodes);
        $this->assertNotContains('RF-05', $childCodes);
        $this->assertContains('SYM-MAIN', $childCodes);
        $this->assertContains('SYM-07', $childCodes);

        // Adult category DOES contain RF-05
        $adultQRes = $this->getJson('/api/screening/questions?category_id=' . $adultCat['id'])->assertStatus(200);
        $adultCodes = collect($adultQRes->json('data'))
            ->flatMap(fn ($g) => collect($g['sub_questions'])->pluck('question_code'))
            ->all();
        $this->assertContains('RF-05', $adultCodes);
        $this->assertContains('SYM-08', $adultCodes);
    }

    public function test_idor_tampering_and_client_calculated_fields_are_blocked_or_ignored()
    {
        $env1 = $this->createPatientEnv();
        $env2 = $this->createPatientEnv();

        // Child contact aged 10 owned by patient 1
        $childDob = Carbon::now('Asia/Jakarta')->subYears(10)->format('Y-m-d');
        $contact1 = $this->createContact($env1['patient'], [
            'gender'        => 'L',
            'date_of_birth' => $childDob,
            'age'           => 35, // deliberately stale DB age
        ]);
        $contact2 = $this->createContact($env2['patient']);

        // IDOR check: Patient 1 cannot screen Patient 2's contact
        Sanctum::actingAs($env1['user']);
        $this->postJson('/api/screening/submit', $this->validV2Payload($contact2->id))
            ->assertStatus(403);

        // Tamper payload: spoof adult age, Bukan Terduga TB, wrong user_id/patient_id, 0 risk factors
        $tamperPayload = $this->validV2Payload($contact1->id, [
            'main_symptom'        => true,
            'additional_symptoms' => ['weight_loss' => false], // child age 10 + main=true -> MUST be Rule A Terduga TB!
        ]);
        $tamperPayload['age'] = 40;
        $tamperPayload['result'] = 'Bukan Terduga TB';
        $tamperPayload['screening_result'] = 'Bukan Terduga TB';
        $tamperPayload['risk_factors_count'] = 0;
        $tamperPayload['status'] = 'Selesai';
        $tamperPayload['user_id'] = $env2['user']->id;
        $tamperPayload['patient_id'] = $env2['patient']->id;
        $tamperPayload['screened_at'] = '2020-01-01 00:00:00';

        $res = $this->postJson('/api/screening/submit', $tamperPayload)->assertStatus(200);
        $screeningId = $res->json('screening_id');
        $this->createdScreenings[] = $screeningId;

        $res->assertJsonPath('screening_result', 'Terduga TB');
        $res->assertJsonPath('matched_rule', 'RULE_A');
        $res->assertJsonPath('age_at_screening', 10);
        $res->assertJsonPath('age_category', '<15');
        $res->assertJsonPath('risk_level', 'Risiko Tinggi');
        $res->assertJsonPath('status', 'Perlu Tindak Lanjut');

        $stored = Screening::findOrFail($screeningId);
        $this->assertSame($env1['user']->id, $stored->user_id);
        $this->assertSame($env1['patient']->id, $stored->patient_id);
        $this->assertSame(10, $stored->age_at_screening);
        $this->assertNull($stored->is_pregnant); // forced null for Male
        $this->assertSame('Jl. Mawar No. 10', $stored->address); // fallback from patient address
        $this->assertSame('Terduga TB', $contact1->fresh()->screening_result);
    }

    public function test_validation_rejects_missing_dob_missing_symptoms_oat_and_bad_measurements()
    {
        $env = $this->createPatientEnv();
        Sanctum::actingAs($env['user']);

        // 1. Contact without DOB on v2 submit -> 422
        $noDobContact = $this->createContact($env['patient'], ['date_of_birth' => null]);
        $this->postJson('/api/screening/submit', $this->validV2Payload($noDobContact->id))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['date_of_birth']);

        $validContact = $this->createContact($env['patient']);

        // 2. Missing one additional symptom -> 422
        $missingSym = $this->validV2Payload($validContact->id);
        unset($missingSym['additional_symptoms']['hemoptysis']);
        $this->postJson('/api/screening/submit', $missingSym)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['additional_symptoms.hemoptysis']);

        // 3. OAT = true without medication name -> 422
        $noOatDrug = $this->validV2Payload($validContact->id, [
            'risk_factors' => [
                'has_tb_treatment_history' => true,
                'tb_oat_medication_name'   => '',
            ],
        ]);
        $this->postJson('/api/screening/submit', $noOatDrug)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['risk_factors.tb_oat_medication_name']);

        // 4. Unpaired BP and invalid diastolic >= systolic and GDS <= 0 -> 422
        $badBp = $this->validV2Payload($validContact->id, [
            'measurements' => [
                'blood_pressure_systolic'  => 110,
                'blood_pressure_diastolic' => 120,
                'gds_mg_dl'                => 0,
            ],
        ]);
        $this->postJson('/api/screening/submit', $badBp)
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'measurements.blood_pressure_diastolic',
                'measurements.gds_mg_dl',
            ]);

        // 5. Female without is_pregnant -> 422
        $noPreg = $this->validV2Payload($validContact->id, [
            'risk_factors' => ['is_pregnant' => null],
        ]);
        $this->postJson('/api/screening/submit', $noPreg)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['risk_factors.is_pregnant']);
    }

    public function test_idempotency_partial_measurements_rescreening_and_history_detail()
    {
        $env = $this->createPatientEnv();
        $contact = $this->createContact($env['patient'], [
            'gender'        => 'P',
            'date_of_birth' => '1990-01-01',
        ]);

        Sanctum::actingAs($env['user']);

        $idemKey = 'idem-unique-' . uniqid('', true);
        // Weight only, all other measurements null, no symptoms, RF=0 -> Bukan Terduga TB / Selesai
        $payload = $this->validV2Payload($contact->id, [
            'idempotency_key' => $idemKey,
            'risk_factors'    => ['tb_contact_history' => 'tidak'],
            'measurements'    => [
                'weight_kg'                => 60,
                'height_cm'                => null,
                'blood_pressure_systolic'  => null,
                'blood_pressure_diastolic' => null,
                'gds_mg_dl'                => null,
            ],
            'main_symptom'        => false,
            'additional_symptoms' => ['weight_loss' => false],
        ]);

        $res1 = $this->postJson('/api/screening/submit', $payload)->assertStatus(200);
        $scr1Id = $res1->json('screening_id');
        $this->createdScreenings[] = $scr1Id;

        $res1->assertJsonPath('idempotent_replay', false);
        $res1->assertJsonPath('screening_result', 'Bukan Terduga TB');
        $res1->assertJsonPath('status', 'Selesai');
        $this->assertNull($res1->json('bmi_value'));

        // Replay with exact same idempotency_key -> NO duplicate row
        $res2 = $this->postJson('/api/screening/submit', $payload)->assertStatus(200);
        $res2->assertJsonPath('idempotent_replay', true);
        $res2->assertJsonPath('screening_id', $scr1Id);
        $this->assertSame(1, Screening::where('close_contact_id', $contact->id)->count());

        // Different user reusing same idempotency_key -> 409 Conflict
        $otherEnv = $this->createPatientEnv();
        Sanctum::actingAs($otherEnv['user']);
        $otherContact = $this->createContact($otherEnv['patient']);
        $this->postJson('/api/screening/submit', $this->validV2Payload($otherContact->id, [
            'idempotency_key' => $idemKey,
        ]))->assertStatus(409);

        // Patient 1 creates second screening (append-only) -> Terduga TB
        Sanctum::actingAs($env['user']);
        $res3 = $this->postJson('/api/screening/submit', $this->validV2Payload($contact->id))->assertStatus(200);
        $scr2Id = $res3->json('screening_id');
        $this->createdScreenings[] = $scr2Id;
        $this->assertNotEquals($scr1Id, $scr2Id);
        $res3->assertJsonPath('screening_result', 'Terduga TB');
        $res3->assertJsonPath('bmi_value', 21.5);

        // History endpoint works with relationship fixed (no SQL error on 'relation')
        $hist = $this->getJson('/api/screening/history?close_contact_id=' . $contact->id)->assertStatus(200);
        $this->assertSame(2, $hist->json('total'));
        $hist->assertJsonPath('data.0.close_contact.relationship', 'Keluarga Serumah');

        // Detail alias endpoint /api/screening/detail/{id} works
        $det = $this->getJson('/api/screening/detail/' . $scr2Id)->assertStatus(200);
        $det->assertJsonPath('data.screening_result', 'Terduga TB');
        $det->assertJsonPath('data.risk_factors.tb_contact_history', 'tb_so');
        $det->assertJsonPath('data.is_legacy', false);
    }
}

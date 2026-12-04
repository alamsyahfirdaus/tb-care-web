<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\CloseContact;
use App\Models\District;
use App\Models\Officer;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\ScreeningAnswer;
use App\Models\ScreeningCategory;
use App\Models\Subdistrict;
use App\Models\User;
use App\Services\Screening\ScreeningEvaluationService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Phase9IntegrationSecurityTest extends TestCase
{
    private array $createdUsers = [];
    private array $createdPatients = [];
    private array $createdContacts = [];
    private array $createdScreenings = [];
    private array $createdCategories = [];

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
            \DB::table('personal_access_tokens')
                ->where('tokenable_type', User::class)
                ->whereIn('tokenable_id', $this->createdUsers)
                ->delete();
            User::whereIn('id', $this->createdUsers)->delete();
        }
        if (!empty($this->createdCategories)) {
            ScreeningCategory::whereIn('id', $this->createdCategories)->delete();
        }

        parent::tearDown();
    }

    private function createPatientAccount(?int $puskesmasId = null): array
    {
        $rand = uniqid();
        $user = User::create([
            'name'         => 'Pasien E2E ' . $rand,
            'username'     => 'e2e_pat_' . $rand,
            'email'        => "e2e_pat_{$rand}@tbcare.id",
            'phone'        => '0812' . rand(10000000, 99999999),
            'password'     => bcrypt('Secret123!'),
            'user_type_id' => 2,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $user->id;

        $pkmId = $puskesmasId ?? (Puskesmas::value('id') ?? 1);
        $subId = Puskesmas::where('id', $pkmId)->value('subdistrict_id');

        $patient = Patient::create([
            'user_id'              => $user->id,
            'nik'                  => '3278' . str_pad((string) rand(100000000000, 999999999999), 12, '0', STR_PAD_LEFT),
            'puskesmas_id'         => $pkmId,
            'subdistrict_id'       => $subId,
            'address'              => 'Jl. Integrasi E2E No. 7',
            'treatment_start_date' => Carbon::today('Asia/Jakarta')->format('Y-m-d'),
        ]);
        $this->createdPatients[] = $patient->id;

        return compact('user', 'patient');
    }

    private function createOfficer(int $officerTypeId, ?int $puskesmasId = null): User
    {
        $rand = uniqid();
        $user = User::create([
            'name'         => 'Petugas E2E ' . $rand,
            'username'     => 'e2e_off_' . $rand,
            'email'        => "e2e_off_{$rand}@tbcare.id",
            'phone'        => '0813' . rand(10000000, 99999999),
            'password'     => bcrypt('Secret123!'),
            'user_type_id' => 3,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $user->id;

        $pkm = $puskesmasId ? Puskesmas::with('subdistrict')->find($puskesmasId) : Puskesmas::with('subdistrict')->first();
        Officer::create([
            'user_id'         => $user->id,
            'officer_type_id' => $officerTypeId,
            'puskesmas_id'    => optional($pkm)->id,
            'district_id'     => optional(optional($pkm)->subdistrict)->district_id ?? District::value('id'),
        ]);

        return $user;
    }

    public function test_end_to_end_login_contact_screening_web_review_report_and_logout_consistency()
    {
        $pkm = Puskesmas::first();
        $env = $this->createPatientAccount($pkm ? $pkm->id : null);
        $pjtb = $this->createOfficer(3, $env['patient']->puskesmas_id);

        // 1. Mobile API Login & Token persistence
        $loginRes = $this->postJson('/api/login', [
            'username' => $env['user']->username,
            'password' => 'Secret123!',
        ])->assertStatus(200);
        $token = $loginRes->json('token');
        $this->assertNotEmpty($token);

        $headers = ['Authorization' => 'Bearer ' . $token];

        $this->withHeaders($headers)->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('user.id', $env['user']->id);

        // Verify exact /api/profile/show contract used by petugas/patient mobile screens
        $this->withHeaders($headers)->getJson('/api/profile/show')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        // 2. Create Household Contact via API (optional NIK + mandatory DOB for v2)
        $dobAdult = Carbon::now('Asia/Jakarta')->subYears(35)->format('Y-m-d');
        $contactRes = $this->withHeaders($headers)->postJson('/api/contacts', [
            'name'          => 'Dewi E2E Kontak',
            'relationship'  => 'Istri',
            'gender'        => 'P',
            'date_of_birth' => $dobAdult,
            'nik'           => null,
            'phone'         => '081999888777',
        ])->assertStatus(201);
        $contactId = $contactRes->json('data.id');
        $this->createdContacts[] = $contactId;

        // 3. Load Categories & Questions
        $catsRes = $this->withHeaders($headers)->getJson('/api/screening/categories')->assertStatus(200);
        $cat15Plus = collect($catsRes->json('data'))->firstWhere('code', 'AGE_15_PLUS');
        $this->assertNotNull($cat15Plus);

        $qRes = $this->withHeaders($headers)
            ->getJson('/api/screening/questions?category_id=' . $cat15Plus['id'])
            ->assertStatus(200);
        $codes = collect($qRes->json('data'))->flatMap(fn ($g) => collect($g['sub_questions'])->pluck('question_code'))->all();
        $this->assertContains('RF-01', $codes);
        $this->assertContains('SYM-MAIN', $codes);
        $this->assertContains('SYM-08', $codes);

        // 4. Submit V2 Screening (Rule B: age 35 + main symptom + 1 additional -> Terduga TB)
        $idemKey = 'e2e-' . Str::uuid();
        $submitRes = $this->withHeaders($headers)->postJson('/api/screening/submit', [
            'close_contact_id' => $contactId,
            'idempotency_key'  => $idemKey,
            'risk_factors'     => [
                'tb_contact_history'       => 'tb_ro',
                'has_tb_treatment_history' => true,
                'tb_oat_medication_name'   => 'RHZE',
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'measurements' => [
                'weight_kg'                => 54.0,
                'height_cm'                => 160.0,
                'blood_pressure_systolic'  => 120,
                'blood_pressure_diastolic' => 80,
                'gds_mg_dl'                => 102.0,
            ],
            'main_symptom'        => true,
            'additional_symptoms' => [
                'weight_loss'         => false,
                'no_weight_gain'      => false,
                'appetite_loss'       => false,
                'fever_2_weeks'       => false,
                'malaise_2_weeks'     => false,
                'night_sweats'        => false,
                'shortness_of_breath' => true,
                'hemoptysis'          => false,
            ],
            'notes' => 'E2E Integration Submit',
        ])->assertStatus(200);

        $screeningId = $submitRes->json('screening_id');
        $screeningCode = $submitRes->json('screening_code');
        $this->createdScreenings[] = $screeningId;

        $submitRes->assertJsonPath('screening_result', 'Terduga TB');
        $submitRes->assertJsonPath('matched_rule', 'RULE_B');
        $submitRes->assertJsonPath('status', 'Perlu Tindak Lanjut');

        // 5. Verify Mobile Detail & History match SSOT exactly
        $detRes = $this->withHeaders($headers)->getJson("/api/screening/detail/{$screeningId}")->assertStatus(200);
        $detRes->assertJsonPath('data.screening_result', 'Terduga TB');
        $detRes->assertJsonPath('data.matched_rule', 'RULE_B');
        $detRes->assertJsonPath('data.close_contact.relationship', 'Istri');

        // 6. Web Petugas reviews & updates status -> verify mobile API sees reviewer sync without clinical alteration
        $screening = Screening::findOrFail($screeningId);
        $this->actingAs($pjtb)->get(route('screenings.index', ['q' => $screeningCode]))
            ->assertStatus(200)
            ->assertSee($screeningCode)
            ->assertSee('Terduga TB');

        $this->actingAs($pjtb)->get(route('screenings.show', $screening->encrypted_id))
            ->assertStatus(200)
            ->assertSee('RHZE')
            ->assertSee('Sesak napas');

        $this->actingAs($pjtb)->patch(route('screenings.update_status', $screening->encrypted_id), [
            'status' => 'Dalam Pemantauan',
            'notes'  => 'Dijadwalkan TCM di Puskesmas',
        ])->assertSessionHas('success');

        // Switch back to Patient Mobile stateless Bearer-token context (clear Officer Web session guard)
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        $this->app['auth']->forgetGuards();

        // Re-fetch via Mobile API: reviewer synced, clinical result untouched!
        $detAfterReview = $this->withHeaders($headers)->getJson("/api/screening/detail/{$screeningId}")->assertStatus(200);
        $detAfterReview->assertJsonPath('data.status', 'Dalam Pemantauan');
        $detAfterReview->assertJsonPath('data.reviewer_name', $pjtb->name);
        $detAfterReview->assertJsonPath('data.screening_result', 'Terduga TB');

        // Reports CSV includes exact screening record (Officer Web session)
        $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $csvRes = $this->actingAs($pjtb)->get(route('reports.export', [
            'type'             => 'screening',
            'start_date'       => $today,
            'end_date'         => $today,
            'screening_result' => 'Terduga TB',
        ]))->assertStatus(200);
        $this->assertStringContainsString($screeningCode, $csvRes->streamedContent());

        // Clear Officer Web session guard before switching back to Patient Mobile Bearer token
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        $this->app['auth']->forgetGuards();

        // 7. Mobile Logout revokes Sanctum token immediately
        $this->withHeaders($headers)->postJson('/api/logout')->assertStatus(200);
        $this->app['auth']->forgetGuards();
        $this->withHeaders($headers)->getJson('/api/me')->assertStatus(401);
    }

    public function test_patient_cannot_spoof_clinical_screening_status_via_contacts_api_and_kader_read_isolation()
    {
        $pkm = Puskesmas::first();
        $env1 = $this->createPatientAccount($pkm ? $pkm->id : null);
        $env2 = $this->createPatientAccount($pkm ? $pkm->id : null);
        $emptyKader = $this->createOfficer(4, $env1['patient']->puskesmas_id);

        // 1. Patient trying to forge screening_result / tpt_status on contact create MUST be ignored
        Sanctum::actingAs($env1['user']);
        $createRes = $this->postJson('/api/contacts', [
            'name'             => 'Kontak Anti Spoof',
            'relationship'     => 'Anak',
            'gender'           => 'L',
            'date_of_birth'    => Carbon::now('Asia/Jakarta')->subYears(10)->format('Y-m-d'),
            'screening_result' => 'Bukan Terduga TB',
            'tpt_status'       => 'Tuntas TPT',
            'screening_date'   => '2026-12-01',
        ])->assertStatus(201);

        $contactId = $createRes->json('data.id');
        $this->createdContacts[] = $contactId;
        $this->assertSame('Belum Skrining', $createRes->json('data.screening_result'));
        $this->assertSame('Tidak Perlu', $createRes->json('data.tpt_status'));
        $this->assertNull($createRes->json('data.screening_date'));

        // Submit genuine screening -> Terduga TB
        $subRes = $this->postJson('/api/screening/submit', [
            'close_contact_id' => $contactId,
            'idempotency_key'  => 'antispoof-' . Str::uuid(),
            'risk_factors'     => [
                'tb_contact_history'       => 'tb_so',
                'has_tb_treatment_history' => false,
                'is_smoker'                => false,
                'has_diabetes'             => false,
            ],
            'main_symptom'        => true,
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
        ])->assertStatus(200);
        $screeningId = $subRes->json('screening_id');
        $this->createdScreenings[] = $screeningId;

        // Patient trying to downgrade Terduga TB via PUT /api/contacts/{id} MUST NOT alter clinical status
        $this->putJson("/api/contacts/{$contactId}", [
            'name'             => 'Kontak Anti Spoof',
            'relationship'     => 'Anak',
            'gender'           => 'L',
            'screening_result' => 'Bukan Terduga TB',
            'tpt_status'       => 'Tidak Perlu',
        ])->assertStatus(200);

        $freshContact = CloseContact::findOrFail($contactId);
        $this->assertSame('Terduga TB', $freshContact->screening_result);
        $this->assertSame('Perlu Evaluasi', $freshContact->tpt_status);

        // 2. Inactive category ID rejected on /api/screening/questions
        $inactiveCat = ScreeningCategory::create([
            'code'      => 'LEGACY_INACTIVE_' . uniqid(),
            'name'      => 'Inactive Cat',
            'min_age'   => 0,
            'max_age'   => 14,
            'is_active' => false,
        ]);
        $this->createdCategories[] = $inactiveCat->id;

        $this->getJson('/api/screening/questions?category_id=' . $inactiveCat->id)
            ->assertStatus(422);

        // 3. Empty-area Kader fail-closed on screening submit, history, & detail
        Sanctum::actingAs($emptyKader);
        $this->postJson('/api/screening/submit', [
            'close_contact_id' => $contactId,
        ])->assertStatus(403);
        $this->getJson("/api/screening/detail/{$screeningId}")->assertStatus(403);
        $kaderHist = $this->getJson('/api/screening/history')->assertStatus(200);
        $this->assertSame(0, $kaderHist->json('total'));

        // Cross-patient isolation check
        Sanctum::actingAs($env2['user']);
        $this->getJson("/api/screening/detail/{$screeningId}")->assertStatus(403);
        $this->putJson("/api/contacts/{$contactId}", [
            'name'         => 'Hijack',
            'relationship' => 'Anak',
            'gender'       => 'L',
        ])->assertStatus(403);
    }

    public function test_boundary_rules_and_dob_cutoff_consistency_via_evaluation_service()
    {
        /** @var ScreeningEvaluationService $evalService */
        $evalService = app(ScreeningEvaluationService::class);
        $now = Carbon::create(2026, 12, 3, 10, 0, 0, 'Asia/Jakarta');

        $cleanSymptoms = [
            'weight_loss'         => false,
            'no_weight_gain'      => false,
            'appetite_loss'       => false,
            'fever_2_weeks'       => false,
            'malaise_2_weeks'     => false,
            'night_sweats'        => false,
            'shortness_of_breath' => false,
            'hemoptysis'          => false,
        ];

        // Adult (>= 15) on exact 15th birthday: formal Rule B requires main_symptom && >=1 additional
        $adultRuleBTrue = $evalService->evaluate([
            'risk_factors' => [
                'tb_contact_history'       => 'tidak',
                'has_tb_treatment_history' => false,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'main_symptom'        => true,
            'additional_symptoms' => array_merge($cleanSymptoms, [
                'weight_loss' => true,
            ]),
        ], '2011-12-03', 'P', $now);

        $this->assertSame(15, $adultRuleBTrue['age']);
        $this->assertSame('>=15', $adultRuleBTrue['age_category']);
        $this->assertSame('Terduga TB', $adultRuleBTrue['screening_result']);
        $this->assertSame('RULE_B', $adultRuleBTrue['matched_rule']);

        // Adult (>= 15) with 2 additional symptoms WITHOUT main symptom & <2 RF -> literal Rule D (Bukan Terduga TB)
        $adultTwoAddNoMain = $evalService->evaluate([
            'risk_factors' => [
                'tb_contact_history'       => 'tidak',
                'has_tb_treatment_history' => false,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'main_symptom'        => false,
            'additional_symptoms' => array_merge($cleanSymptoms, [
                'weight_loss'  => true,
                'night_sweats' => true,
            ]),
        ], '2011-12-03', 'P', $now);

        $this->assertSame(15, $adultTwoAddNoMain['age']);
        $this->assertSame('Bukan Terduga TB', $adultTwoAddNoMain['screening_result']);
        $this->assertSame('RULE_D', $adultTwoAddNoMain['matched_rule']);
        $this->assertSame('Dalam Pemantauan', $adultTwoAddNoMain['status']);

        // Day before 15th birthday (age 14): 1 symptom only -> RULE_A -> Terduga TB
        $childOneSym = $evalService->evaluate([
            'risk_factors' => [
                'tb_contact_history'       => 'tidak',
                'has_tb_treatment_history' => false,
                'is_smoker'                => false,
                'has_diabetes'             => false,
                'is_pregnant'              => false,
            ],
            'main_symptom'        => true,
            'additional_symptoms' => $cleanSymptoms,
        ], '2011-12-04', 'P', $now);

        $this->assertSame(14, $childOneSym['age']);
        $this->assertSame('<15', $childOneSym['age_category']);
        $this->assertSame('Terduga TB', $childOneSym['screening_result']);
        $this->assertSame('RULE_A', $childOneSym['matched_rule']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\CloseContact;
use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\Screening;
use App\Models\ScreeningAnswer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class Phase910HardeningTest extends TestCase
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
            DB::table('personal_access_tokens')
                ->where('tokenable_type', User::class)
                ->whereIn('tokenable_id', $this->createdUsers)
                ->delete();
            User::whereIn('id', $this->createdUsers)->delete();
        }

        config(['sanctum.expiration' => null]);
        parent::tearDown();
    }

    public function test_sanctum_token_expiration_rejects_expired_tokens_with_401()
    {
        $user = User::create([
            'name'         => 'Sanctum TTL Test',
            'username'     => 'ttl_' . uniqid(),
            'email'        => 'ttl_' . uniqid() . '@tbcare.id',
            'phone'        => '0812' . rand(10000000, 99999999),
            'password'     => Hash::make('Secret123!'),
            'user_type_id' => 2,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $user->id;

        config(['sanctum.expiration' => 60]);

        $newToken = $user->createToken('api_token');
        $plainText = $newToken->plainTextToken;
        $headers = ['Authorization' => 'Bearer ' . $plainText];

        // Fresh token succeeds
        $this->withHeaders($headers)->getJson('/api/me')->assertStatus(200);
        $this->app['auth']->forgetGuards();

        // Simulate token aged 61 minutes past 60-minute TTL
        PersonalAccessToken::where('id', $newToken->accessToken->id)
            ->update(['created_at' => Carbon::now()->subMinutes(61)]);

        $this->withHeaders($headers)->getJson('/api/me')->assertStatus(401);
        $this->app['auth']->forgetGuards();
        $this->withHeaders($headers)->getJson('/api/contacts')->assertStatus(401);
        $this->app['auth']->forgetGuards();
        $this->withHeaders($headers)->postJson('/api/screening/submit', [])->assertStatus(401);
    }

    public function test_patient_account_deletion_preserves_anonymized_screening_records_cleanly()
    {
        $pkm = Puskesmas::first();
        $user = User::create([
            'name'         => 'Pasien Anon',
            'username'     => 'anon_' . uniqid(),
            'email'        => 'anon_' . uniqid() . '@tbcare.id',
            'phone'        => '0812' . rand(10000000, 99999999),
            'password'     => Hash::make('Secret123!'),
            'user_type_id' => 2,
            'is_active'    => true,
        ]);
        $this->createdUsers[] = $user->id;

        $patient = Patient::create([
            'user_id'              => $user->id,
            'puskesmas_id'         => $pkm?->id,
            'nik'                  => '3278' . str_pad((string) rand(100000000000, 999999999999), 12, '0', STR_PAD_LEFT),
            'address'              => 'Jl. Anonim No. 5',
            'treatment_start_date' => Carbon::today('Asia/Jakarta')->format('Y-m-d'),
        ]);
        $this->createdPatients[] = $patient->id;

        $contact = CloseContact::create([
            'patient_id'       => $patient->id,
            'contact_code'     => 'KONT-' . date('Ym') . '-' . rand(1000, 9999),
            'name'             => 'Kontak Anonim',
            'relationship'     => 'Anak',
            'gender'           => 'L',
            'date_of_birth'    => '2016-05-01',
            'screening_result' => 'Belum Skrining',
            'tpt_status'       => 'Tidak Perlu',
        ]);
        $this->createdContacts[] = $contact->id;

        $screening = Screening::create([
            'code'             => 'SCR-TEST-' . uniqid(),
            'user_id'          => $user->id,
            'patient_id'       => $patient->id,
            'close_contact_id' => $contact->id,
            'puskesmas_id'     => $pkm?->id,
            'person_name'      => 'Kontak Anonim',
            'age'              => 10,
            'gender'           => 'L',
            'tb_classification'=> 'TB Paru',
            'screening_result' => 'Bukan Terduga TB',
            'matched_rule'     => 'RULE_D',
            'risk_level'       => 'Risiko Rendah',
            'status'           => 'Selesai',
            'screened_at'      => now(),
        ]);
        $this->createdScreenings[] = $screening->id;

        $token = $user->createToken('api_token')->plainTextToken;
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->deleteJson('/api/account')
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
        $this->assertDatabaseMissing('close_contacts', ['id' => $contact->id]);

        // Screening epidemiologi tetap ada tanpa keterkaitan user/patient/contact
        $archived = Screening::findOrFail($screening->id);
        $this->assertNull($archived->user_id);
        $this->assertNull($archived->patient_id);
        $this->assertNull($archived->close_contact_id);
        $this->assertSame($pkm?->id, $archived->puskesmas_id);
    }

    public function test_screenings_query_performance_indexes_exist_in_test_database()
    {
        $dbName = DB::getDatabaseName();
        $indexes = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $dbName)
            ->where('TABLE_NAME', 'screenings')
            ->pluck('INDEX_NAME')
            ->unique()
            ->all();

        $this->assertContains('screenings_pkm_status_screened_idx', $indexes);
        $this->assertContains('screenings_pkm_screened_idx', $indexes);
        $this->assertContains('screenings_status_screened_idx', $indexes);
        $this->assertContains('screenings_created_at_idx', $indexes);
    }
}

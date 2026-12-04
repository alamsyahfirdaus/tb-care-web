<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    /**
     * Test halaman permohonan penghapusan akun web publik dapat diakses tanpa login.
     */
    public function test_web_account_deletion_page_is_publicly_accessible()
    {
        $response = $this->get('/account-deletion');

        $response->assertStatus(200);
        $response->assertViewIs('account-deletion');
        $response->assertSee('Permohonan Penghapusan Akun');
        $response->assertSee('Permenkes No. 24 Tahun 2022');
        $response->assertSee('Kirim Permohonan Hapus Akun');
    }

    /**
     * Test submit formulir web penghapusan akun berhasil.
     */
    public function test_submit_web_account_deletion_request_success()
    {
        $payload = [
            'identifier' => '3278012345678901',
            'reason' => 'Sudah sembuh dan selesai pengobatan TB',
        ];

        $response = $this->post('/account-deletion', $payload);

        $response->assertRedirect('/account-deletion');
        $response->assertSessionHas('success');
    }

    /**
     * Test validasi submit formulir web penghapusan akun gagal jika data tidak lengkap.
     */
    public function test_submit_web_account_deletion_validation_fails()
    {
        $response = $this->post('/account-deletion', []);

        $response->assertSessionHasErrors(['identifier']);
    }

    /**
     * Test API DELETE /api/account mengembalikan 401 jika unauthenticated.
     */
    public function test_api_delete_account_requires_authentication()
    {
        $response = $this->deleteJson('/api/account');

        $response->assertStatus(401);
    }

    /**
     * Test API DELETE /api/account berhasil menghapus user pasien dan relasinya.
     */
    public function test_api_delete_account_deletes_patient_user_and_revokes_tokens()
    {
        $puskesmas = Puskesmas::first() ?? Puskesmas::create([
            'name' => 'Puskesmas Test',
            'address' => 'Jl. Test No. 1',
        ]);

        $user = User::create([
            'name' => 'Test Deletion User',
            'username' => 'testdelete_' . uniqid(),
            'email' => 'testdelete_' . uniqid() . '@example.com',
            'phone' => '0812' . rand(10000000, 99999999),
            'password' => Hash::make('password123'),
            'user_type_id' => 2, // Pasien
            'is_active' => true,
        ]);

        $patient = Patient::create([
            'user_id' => $user->id,
            'puskesmas_id' => $puskesmas->id,
            'nik' => '3278' . rand(100000000000, 999999999999),
            'address' => 'Jl. Merdeka No. 10',
        ]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->deleteJson('/api/account');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }

    /**
     * Test privacy policy page memuat rujukan ke laman penghapusan akun.
     */
    public function test_privacy_policy_page_links_to_account_deletion()
    {
        $response = $this->get('/privacy-policy');

        $response->assertStatus(200);
        $response->assertSee('Penghapusan Akun');
        $response->assertSee('account-deletion');
    }

    /**
     * Test non-patient institutional roles (Officer/Admin) cannot self-delete via DELETE /api/account.
     */
    public function test_api_delete_account_forbids_officer_and_admin_self_deletion()
    {
        $officerUser = User::create([
            'name'         => 'Petugas Test',
            'username'     => 'petugas_del_' . uniqid(),
            'email'        => 'petugas_del_' . uniqid() . '@example.com',
            'phone'        => '0813' . rand(10000000, 99999999),
            'password'     => Hash::make('password123'),
            'user_type_id' => 3,
            'is_active'    => true,
        ]);

        Sanctum::actingAs($officerUser, ['*']);

        try {
            $response = $this->deleteJson('/api/account');
            $response->assertStatus(403);
            $this->assertDatabaseHas('users', ['id' => $officerUser->id]);
        } finally {
            \DB::table('personal_access_tokens')
                ->where('tokenable_type', User::class)
                ->where('tokenable_id', $officerUser->id)
                ->delete();
            User::where('id', $officerUser->id)->delete();
        }
    }
}

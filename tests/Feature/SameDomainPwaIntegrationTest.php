<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Officer;
use App\Models\Patient;
use App\Models\Province;
use App\Models\Puskesmas;
use App\Models\Subdistrict;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SameDomainPwaIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;
    protected User $patientUser;

    protected function setUp(): void
    {
        parent::setUp();

        $province = Province::first() ?? Province::create(['name' => 'Jawa Barat']);
        $district = District::first() ?? District::create(['name' => 'Kota Tasikmalaya', 'province_id' => $province->id]);
        $subdistrict = Subdistrict::first() ?? Subdistrict::create(['name' => 'Cihideung', 'district_id' => $district->id]);
        $puskesmas = Puskesmas::first() ?? Puskesmas::create(['name' => 'Puskesmas Cihideung', 'subdistrict_id' => $subdistrict->id]);
        $village = Village::first() ?? Village::create(['name' => 'Nugraha', 'subdistrict_id' => $subdistrict->id]);

        $this->adminUser = User::create([
            'name'         => 'Admin PWA Test',
            'username'     => 'admin_pwa_' . uniqid(),
            'email'        => 'admin_pwa_' . uniqid() . '@tbcare.test',
            'password'     => bcrypt('secret123'),
            'user_type_id' => 1,
            'is_active'    => 1,
            'gender'       => 'L',
        ]);

        $this->patientUser = User::create([
            'name'         => 'Pasien PWA Test',
            'username'     => 'pasien_pwa_' . uniqid(),
            'email'        => 'pasien_pwa_' . uniqid() . '@tbcare.test',
            'password'     => bcrypt('secret123'),
            'user_type_id' => 2,
            'is_active'    => 1,
            'gender'       => 'L',
        ]);

        Patient::create([
            'user_id'              => $this->patientUser->id,
            'nik'                  => '3278' . rand(100000000000, 999999999999),
            'puskesmas_id'         => $puskesmas->id,
            'subdistrict_id'       => $subdistrict->id,
            'village_id'           => $village->id,
            'rw'                   => '01',
            'rt'                   => '01',
            'treatment_start_date' => now()->toDateString(),
        ]);
    }

    public function test_flutter_app_routes_serve_index_html_without_affecting_laravel_routes(): void
    {
        $this->assertFileExists(public_path('app/index.html'));

        // 1. Landing page & admin login tetap normal
        $this->get('/')->assertStatus(200)->assertViewIs('portal');
        $this->get('/login')->assertStatus(200);
        $this->get('/api/health')->assertStatus(200);

        // 2. /app/, /app/login, dan /app/dashboard mengembalikan index.html Flutter
        foreach (['/app/', '/app/login', '/app/dashboard'] as $path) {
            $res = $this->get($path);
            $res->assertStatus(200);
            $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));
            $this->assertNull($res->headers->get('Permissions-Policy'), 'Route /app/ tidak boleh mewarisi Permissions-Policy camera=().');
        }

        // 4. Aset statis tidak ada tetap 404 (tidak tertutup fallback HTML)
        $this->get('/app/nonexistent-asset.js')->assertStatus(404);
    }

    public function test_same_domain_api_login_and_mutations_do_not_trigger_csrf_419(): void
    {
        $sameDomainHeaders = [
            'Origin'  => 'https://tbcare.umtas.ac.id',
            'Referer' => 'https://tbcare.umtas.ac.id/app/',
            'Accept'  => 'application/json',
        ];

        // 1. POST /api/login dari same-domain /app/ harus berhasil tanpa CSRF token (bukan 419)
        $loginRes = $this->withHeaders($sameDomainHeaders)->postJson('/api/login', [
            'username' => $this->patientUser->username,
            'password' => 'secret123',
        ]);

        $loginRes->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);

        $token = $loginRes->json('token');
        $this->assertNotEmpty($token);

        // 2. Endpoint terproteksi /api/me memakai Bearer token yang benar
        $meRes = $this->withHeaders(array_merge($sameDomainHeaders, [
            'Authorization' => 'Bearer ' . $token,
        ]))->getJson('/api/me');

        $meRes->assertStatus(200);
        $this->assertEquals($this->patientUser->id, $meRes->json('user.id'));

        // 3. Mutasi POST /api/contacts dengan Origin/Referer same-domain berhasil tanpa 419 CSRF
        $contactRes = $this->withHeaders(array_merge($sameDomainHeaders, [
            'Authorization' => 'Bearer ' . $token,
        ]))->postJson('/api/contacts', [
            'name'          => 'Kontak Uji PWA',
            'relationship'  => 'Keluarga',
            'date_of_birth' => '1995-05-10',
            'gender'        => 'L',
            'phone'         => '081234567890',
        ]);

        $contactRes->assertStatus(201);

        // 4. Logout mencabut token secara bersih tanpa 419
        $logoutRes = $this->withHeaders(array_merge($sameDomainHeaders, [
            'Authorization' => 'Bearer ' . $token,
        ]))->postJson('/api/logout');

        $logoutRes->assertStatus(200);
    }

    public function test_web_admin_session_cookie_does_not_hijack_same_domain_api_bearer_token(): void
    {
        // Pastikan middleware grup 'api' tidak memakai EnsureFrontendRequestsAreStateful
        $apiMiddleware = app(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups()['api'] ?? [];
        $this->assertNotContains(
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            $apiMiddleware
        );

        // Simulasikan login Pasien mendapat Bearer token
        $loginRes = $this->postJson('/api/login', [
            'username' => $this->patientUser->username,
            'password' => 'secret123',
        ]);
        $loginRes->assertStatus(200);
        $patientToken = $loginRes->json('token');

        // Simulasikan Admin login di Laravel Web (/login) pada browser yang sama
        $webLoginRes = $this->post('/login', [
            'username' => $this->adminUser->username,
            'password' => 'secret123',
        ]);
        $webLoginRes->assertRedirect('/dashboard');
        $sessionCookie = $webLoginRes->getCookie(config('session.cookie'));
        $this->assertNotNull($sessionCookie);

        // Simulasikan request HTTP baru (reset state in-memory PHPUnit, namun tetap mengirim cookie sesi Admin)
        \Illuminate\Support\Facades\Auth::forgetGuards();
        session()->flush();

        // Panggilan /api/me dari /app/ dengan Bearer token Pasien + cookie sesi Admin HARUS tetap mengidentifikasi Pasien
        $meRes = $this->withCookies([
            config('session.cookie') => $sessionCookie->getValue(),
        ])->withHeaders([
            'Origin'        => 'https://tbcare.umtas.ac.id',
            'Referer'       => 'https://tbcare.umtas.ac.id/app/',
            'Authorization' => 'Bearer ' . $patientToken,
            'Accept'        => 'application/json',
        ])->getJson('/api/me');

        $meRes->assertStatus(200);
        $this->assertEquals($this->patientUser->id, $meRes->json('user.id'));
        $this->assertEquals(2, (int) $meRes->json('user.user_type_id'));
    }
}

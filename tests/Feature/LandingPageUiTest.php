<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LandingPageUiTest extends TestCase
{
    /**
     * Test Landing Page dapat diakses publik tanpa login dengan status HTTP 200.
     */
    public function test_landing_page_is_publicly_accessible_without_login()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('portal');
    }

    /**
     * Test Landing Page memuat seluruh 10 seksi wajib sesuai panduan master prompt.
     */
    public function test_landing_page_contains_all_ten_sections()
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Section 1: Navbar
        $response->assertSee('TB Care');
        $response->assertSee('Universitas Muhammadiyah Tasikmalaya');
        $response->assertSee('Login Admin &amp; Petugas', false);

        // Section 2: Hero
        $response->assertSee('Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.');
        $response->assertSee('TB Care membantu pasien, keluarga, dan petugas kesehatan dalam mendukung proses pengobatan Tuberkulosis');
        $response->assertSee('Pelajari TB Care');

        // Section 3: About
        $response->assertSee('Mengenal TB Care');
        $response->assertSee('Universitas Muhammadiyah Tasikmalaya');

        // Section 4: Features
        $response->assertSee('Fitur untuk Mendukung Perjalanan Pengobatan');
        $response->assertSee('Monitoring Pengobatan OAT');
        $response->assertSee('Pengingat Minum Obat Tepat Waktu');
        $response->assertSee('Riwayat Pengobatan & Kepatuhan');
        $response->assertSee('Jadwal Kontrol & Kunjungan Faskes');
        $response->assertSee('Pendampingan Petugas & Komunikasi');
        $response->assertSee('Pusat Informasi & Edukasi TB');

        // Section 5: How it Works
        $response->assertSee('Bagaimana TB Care Membantu?');
        $response->assertSee('Akses & Pendaftaran');
        $response->assertSee('Penetapan Regimen');
        $response->assertSee('Konfirmasi Harian');
        $response->assertSee('Evaluasi & Sembuh');

        // Section 6: User Benefits
        $response->assertSee('Dirancang untuk Mendukung Pasien dan Petugas Kesehatan');
        $response->assertSee('Untuk Pasien & Keluarga (PMO)');
        $response->assertSee('Untuk Petugas Kesehatan & Puskesmas');

        // Section 7: Education
        $response->assertSee('Informasi dan Edukasi Tuberkulosis');
        $response->assertSee('Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis');
        $response->assertSee('Pentingnya Menuntaskan Pengobatan OAT Hingga Sembuh');

        // Section 8: FAQ
        $response->assertSee('Pertanyaan yang Sering Diajukan');
        $response->assertSee('Apa itu aplikasi TB Care dan siapa yang mengembangkannya?');
        $response->assertSee('Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan?');

        // Section 9: Final CTA
        $response->assertSee('Mari Dukung Perjalanan Pengobatan TB yang Lebih Terarah.');

        // Section 10: Footer
        $response->assertSee('Universitas Muhammadiyah Tasikmalaya');
        $response->assertSee(route('privacy-policy'));
        $response->assertSee('Kebijakan Privasi');
        $response->assertSee(route('account-deletion'));
    }

    /**
     * Test tautan navigasi dan CTA mengarah ke sistem autentikasi existing.
     */
    public function test_landing_page_ctas_link_to_existing_authentication()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('login'));
        $response->assertSee(route('landing.download_android'));
    }

    /**
     * Test pengguna terotentikasi (Admin) tetap dapat membuka landing page dan melihat tombol Dashboard.
     */
    public function test_authenticated_user_can_access_landing_page_and_sees_dashboard_cta()
    {
        $admin = User::where('user_type_id', 1)->first() ?? User::factory()->make([
            'id' => 1,
            'user_type_id' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('dashboard'));
        $response->assertSee('Buka Dashboard');
    }

    /**
     * Test tombol akses Flutter Web/PWA (/app/) tersedia di Hero dan CTA bawah dengan label CTA final Phase 14.
     */
    public function test_landing_page_exposes_pwa_web_app_cta_in_hero_and_final_cta()
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertEquals(
            2,
            substr_count($html, 'href="/app/"'),
            'Landing page must expose exactly two /app/ CTAs (Hero and Final CTA).'
        );
        $this->assertEquals(
            2,
            substr_count($html, '<span>Buka TB Care Web</span>'),
            'Landing page must expose Buka TB Care Web label in Hero and Final CTA.'
        );
        $response->assertSee('Unduh TB Care Android');
        $response->assertSee('Login Admin &amp; Petugas', false);
        $response->assertSee('Pelajari TB Care');
        $response->assertSee('id="scroll-top"', false);
        $response->assertSee('fas fa-arrow-up', false);
        $response->assertSee('btn-landing-outline-inverse', false);
        $response->assertSee('btn-landing-ghost-inverse', false);

        $css = file_get_contents(public_path('assets/dist/css/landing.css'));
        $this->assertStringContainsString('btn-landing-outline-inverse', $css);
        $this->assertStringContainsString('border: 1px solid #FFFFFF;', $css);
        $this->assertStringContainsString('btn-landing-ghost-inverse', $css);
    }
}

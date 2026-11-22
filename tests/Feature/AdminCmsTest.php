<?php

namespace Tests\Feature;

use App\Models\AppVersion;
use App\Models\LandingArticle;
use App\Models\LandingBenefit;
use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingNavItem;
use App\Models\LandingSetting;
use App\Models\LandingStep;
use App\Models\User;
use App\Services\LandingPageService;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    protected $adminUser;
    protected $patientUser;

    protected function setUp(): void
    {
        parent::setUp();
        LandingPageService::clearCache();

        $this->adminUser = User::create([
            'name'         => 'Admin CMS Test',
            'username'     => 'admin_cms_' . uniqid(),
            'email'        => 'admin_cms_' . uniqid() . '@tbcare.test',
            'password'     => bcrypt('secret123'),
            'user_type_id' => 1,
            'is_active'    => 1,
            'gender'       => 'L',
        ]);

        $this->patientUser = User::create([
            'name'         => 'Patient User Test',
            'username'     => 'patient_' . uniqid(),
            'email'        => 'patient_' . uniqid() . '@tbcare.test',
            'password'     => bcrypt('secret123'),
            'user_type_id' => 2,
            'is_active'    => 1,
            'gender'       => 'P',
        ]);
    }

    protected function tearDown(): void
    {
        if ($this->adminUser) {
            $this->adminUser->delete();
        }
        if ($this->patientUser) {
            $this->patientUser->delete();
        }

        // Restore default settings to ensure test database isolation
        foreach (\App\Services\LandingPageFallback::getSettings() as $key => $val) {
            LandingSetting::set($key, $val);
        }

        LandingPageService::clearCache();
        parent::tearDown();
    }

    /**
     * 1. Guest tidak dapat mengakses CMS dashboard dan dialihkan ke login.
     */
    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/cms');
        $response->assertRedirect('/login');
    }

    /**
     * 2. Non-admin (Pasien & Petugas non-admin) dilarang mengakses CMS dashboard.
     */
    public function test_non_admin_cannot_access_cms()
    {
        // Pasien (user_type_id = 2) ditolak oleh EnsureWebAdminRole dan dialihkan ke login
        $patientResponse = $this->actingAs($this->patientUser)->get('/cms');
        $patientResponse->assertRedirect('/login');

        // Petugas (user_type_id = 3) diizinkan web admin umum tetapi ditolak 403 oleh checkrole:1 pada CMS
        $officerUser = User::create([
            'name'         => 'Petugas Test CMS',
            'username'     => 'petugas_cms_' . uniqid(),
            'email'        => 'petugas_cms_' . uniqid() . '@tbcare.test',
            'password'     => bcrypt('secret123'),
            'user_type_id' => 3,
            'is_active'    => 1,
            'gender'       => 'L',
        ]);

        try {
            $officerResponse = $this->actingAs($officerUser)->get('/cms');
            $officerResponse->assertRedirect(route('dashboard'));
            $officerResponse->assertSessionHas('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');

            // Jika akses via AJAX / JSON, menghasilkan 403 Forbidden
            $ajaxResponse = $this->actingAs($officerUser)->getJson('/cms');
            $ajaxResponse->assertStatus(403);
        } finally {
            $officerUser->delete();
        }
    }

    /**
     * 3. Admin dapat mengakses CMS dashboard dan melihat statistik.
     */
    public function test_admin_can_access_cms_dashboard()
    {
        $response = $this->actingAs($this->adminUser)->get('/cms');

        $response->assertStatus(200);
        $response->assertSeeText('Content Management System');
        $response->assertSeeText('Artikel Edukasi');
        $response->assertSeeText('Fitur Unggulan Aktif');
    }

    /**
     * 4. Admin dapat melihat form dan memperbarui Pengaturan Umum.
     */
    public function test_admin_can_update_general_settings()
    {
        $getResponse = $this->actingAs($this->adminUser)->get('/cms/settings');
        $getResponse->assertStatus(200);
        $getResponse->assertSeeText('Identitas & Kontak');

        $response = $this->actingAs($this->adminUser)->put('/cms/settings', [
            'app_name'          => 'TB Care UMTAS Tested',
            'tagline'           => 'Digital Health Innovation',
            'short_description' => 'Platform digital eliminasi TB',
            'contact_phone'     => '628999999999',
            'contact_email'     => 'test@umtas.ac.id',
            'contact_address'   => 'Jl. Tamansari Tasikmalaya',
            'website_url'       => 'https://tbcare.umtas.ac.id',
            'copyright_text'    => '© 2026 TB Care UMTAS',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('TB Care UMTAS Tested', LandingSetting::get('app_name'));
        $this->assertEquals('Digital Health Innovation', LandingSetting::get('tagline'));
    }

    /**
     * 5. Admin dapat melihat form dan memperbarui Hero Section.
     */
    public function test_admin_can_update_hero_section()
    {
        $getResponse = $this->actingAs($this->adminUser)->get('/cms/hero');
        $getResponse->assertStatus(200);
        $getResponse->assertSeeText('Hero Section');

        $response = $this->actingAs($this->adminUser)->put('/cms/hero', [
            'hero_badge'         => 'Inisiatif Baru 2026',
            'hero_title'         => 'Judul Hero Uji CMS Admin',
            'hero_subtitle'      => 'Subjudul penjelasan uji hero admin',
            'hero_primary_cta'   => 'Mulai Sekarang',
            'hero_secondary_cta' => 'Pelajari',
            'hero_secondary_url' => '#tentang',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('Judul Hero Uji CMS Admin', LandingSetting::get('hero_title'));
        $this->assertEquals('Inisiatif Baru 2026', LandingSetting::get('hero_badge'));
    }

    /**
     * 5B. Admin dapat melihat form dan memperbarui About dan CTA/Footer Section.
     */
    public function test_admin_can_view_and_update_about_and_cta_footer()
    {
        // About
        $getAbout = $this->actingAs($this->adminUser)->get('/cms/about');
        $getAbout->assertStatus(200);
        $getAbout->assertSeeText('Tentang TB Care');

        $putAbout = $this->actingAs($this->adminUser)->put('/cms/about', [
            'about_badge' => 'Tentang Platform',
            'about_title' => 'Mengenal TB Care Digital',
            'about_lead'  => 'Lead paragraf tentang TB Care.',
        ]);
        $putAbout->assertRedirect();
        $putAbout->assertSessionHas('success');
        $this->assertEquals('Mengenal TB Care Digital', LandingSetting::get('about_title'));

        // CTA & Footer
        $getCta = $this->actingAs($this->adminUser)->get('/cms/cta-footer');
        $getCta->assertStatus(200);
        $getCta->assertSeeText('CTA & Unduhan');

        $putCta = $this->actingAs($this->adminUser)->put('/cms/cta-footer', [
            'cta_title'          => 'Mari Bersama Eliminasi TB',
            'cta_desc'           => 'Deskripsi ajakan aksi penutup.',
            'download_headline'  => 'Akses TB Care Melalui Android',
            'download_desc'      => 'Deskripsi unduhan aplikasi mobile.',
            'download_cta_label' => 'Unduh APK Sekarang',
        ]);
        $putCta->assertRedirect();
        $putCta->assertSessionHas('success');
        $this->assertEquals('Mari Bersama Eliminasi TB', LandingSetting::get('cta_title'));
    }

    /**
     * 6. Admin dapat mengelola Fitur Unggulan (CRUD).
     */
    public function test_admin_can_crud_feature()
    {
        // CREATE
        $createResponse = $this->actingAs($this->adminUser)->post('/cms/features', [
            'title'       => 'Fitur Uji CRUD ' . uniqid(),
            'slug'        => 'fitur-uji-crud-' . uniqid(),
            'description' => 'Deskripsi fitur uji oleh admin.',
            'icon'        => 'fas fa-vial',
            'sort_order'  => 55,
            'is_active'   => 1,
        ]);

        $createResponse->assertRedirect(route('cms.features.index'));
        $createResponse->assertSessionHas('success');

        $feature = LandingFeature::where('icon', 'fas fa-vial')->first();
        $this->assertNotNull($feature);

        // UPDATE
        $updateResponse = $this->actingAs($this->adminUser)->put('/cms/features/' . $feature->id, [
            'title'       => 'Fitur Uji Updated',
            'slug'        => $feature->slug,
            'description' => 'Deskripsi diperbarui.',
            'icon'        => 'fas fa-stethoscope',
            'sort_order'  => 56,
            'is_active'   => 0,
        ]);

        $updateResponse->assertRedirect(route('cms.features.index'));
        $feature->refresh();
        $this->assertEquals('Fitur Uji Updated', $feature->title);
        $this->assertFalse($feature->is_active);

        // TOGGLE ACTIVE
        $toggleResponse = $this->actingAs($this->adminUser)->patch('/cms/features/' . $feature->id . '/toggle-active');
        $toggleResponse->assertRedirect();
        $feature->refresh();
        $this->assertTrue($feature->is_active);

        // DELETE
        $deleteResponse = $this->actingAs($this->adminUser)->delete('/cms/features/' . $feature->id);
        $deleteResponse->assertRedirect(route('cms.features.index'));
        $this->assertNull(LandingFeature::find($feature->id));
    }

    /**
     * 7. Admin dapat mengelola Artikel Edukasi dengan sanitasi HTML.
     */
    public function test_admin_can_crud_article_with_html_sanitization()
    {
        $maliciousContent = '<p>Konten aman.</p><script>alert("hack");</script><a href="javascript:alert(1)">Klik</a>';

        // CREATE
        $createResponse = $this->actingAs($this->adminUser)->post('/cms/articles', [
            'title'           => 'Artikel Sanitasi XSS Uji',
            'slug'            => 'artikel-sanitasi-xss-' . uniqid(),
            'category'        => 'Pengujian',
            'excerpt'         => 'Ringkasan artikel pengujian sanitasi.',
            'content'         => $maliciousContent,
            'author_name'     => 'Quality Assurance',
            'sort_order'      => 50,
            'is_published'    => 1,
            'seo_title'       => 'Artikel Uji | TB Care',
            'seo_description' => 'Deskripsi SEO uji',
        ]);

        $createResponse->assertRedirect(route('cms.articles.index'));

        $article = LandingArticle::where('title', 'Artikel Sanitasi XSS Uji')->first();
        $this->assertNotNull($article);

        // Pastikan tag script berbahaya telah dibersihkan
        $this->assertStringNotContainsString('<script>', $article->content);
        $this->assertStringNotContainsString('href="javascript:', $article->content);
        $this->assertStringContainsString('<p>Konten aman.</p>', $article->content);

        // PREVIEW
        $previewResponse = $this->actingAs($this->adminUser)->get('/cms/articles/' . $article->id . '/preview');
        $previewResponse->assertStatus(200);
        $previewResponse->assertSeeText('Artikel Sanitasi XSS Uji');

        // TOGGLE PUBLISH (Tarik jadi draft)
        $toggleResponse = $this->actingAs($this->adminUser)->patch('/cms/articles/' . $article->id . '/toggle-publish');
        $toggleResponse->assertRedirect();
        $article->refresh();
        $this->assertFalse($article->is_published);

        // DELETE
        $deleteResponse = $this->actingAs($this->adminUser)->delete('/cms/articles/' . $article->id);
        $deleteResponse->assertRedirect(route('cms.articles.index'));
        $this->assertNull(LandingArticle::find($article->id));
    }

    /**
     * 8. Admin dapat mengelola Alur Pengobatan / Steps (CRUD).
     */
    public function test_admin_can_crud_step()
    {
        // CREATE
        $createResponse = $this->actingAs($this->adminUser)->post('/cms/steps', [
            'step_number' => 9,
            'title'       => 'Langkah Uji CMS',
            'description' => 'Deskripsi tahapan uji.',
            'icon'        => 'fas fa-vial',
            'sort_order'  => 99,
            'is_active'   => 1,
        ]);

        $createResponse->assertRedirect(route('cms.steps.index'));
        $step = LandingStep::where('title', 'Langkah Uji CMS')->first();
        $this->assertNotNull($step);

        // UPDATE
        $updateResponse = $this->actingAs($this->adminUser)->put('/cms/steps/' . $step->id, [
            'step_number' => 9,
            'title'       => 'Langkah Uji Updated',
            'description' => 'Deskripsi baru.',
            'icon'        => 'fas fa-check',
            'sort_order'  => 100,
            'is_active'   => 0,
        ]);
        $updateResponse->assertRedirect(route('cms.steps.index'));
        $step->refresh();
        $this->assertEquals('Langkah Uji Updated', $step->title);
        $this->assertFalse($step->is_active);

        // DELETE
        $deleteResponse = $this->actingAs($this->adminUser)->delete('/cms/steps/' . $step->id);
        $deleteResponse->assertRedirect(route('cms.steps.index'));
        $this->assertNull(LandingStep::find($step->id));
    }

    /**
     * 9. Admin dapat mengelola Manfaat Pengguna / Benefits (CRUD).
     */
    public function test_admin_can_crud_benefit()
    {
        // CREATE
        $createResponse = $this->actingAs($this->adminUser)->post('/cms/benefits', [
            'category'    => 'pasien',
            'title'       => 'Manfaat Pasien Uji',
            'description' => 'Deskripsi manfaat uji.',
            'icon'        => 'fas fa-heart',
            'sort_order'  => 77,
            'is_active'   => 1,
        ]);

        $createResponse->assertRedirect(route('cms.benefits.index'));
        $benefit = LandingBenefit::where('title', 'Manfaat Pasien Uji')->first();
        $this->assertNotNull($benefit);

        // UPDATE
        $updateResponse = $this->actingAs($this->adminUser)->put('/cms/benefits/' . $benefit->id, [
            'category'    => 'petugas',
            'title'       => 'Manfaat Petugas Updated',
            'description' => 'Deskripsi diperbarui.',
            'icon'        => 'fas fa-user-md',
            'sort_order'  => 78,
            'is_active'   => 1,
        ]);
        $updateResponse->assertRedirect(route('cms.benefits.index'));
        $benefit->refresh();
        $this->assertEquals('petugas', $benefit->category);
        $this->assertEquals('Manfaat Petugas Updated', $benefit->title);

        // DELETE
        $deleteResponse = $this->actingAs($this->adminUser)->delete('/cms/benefits/' . $benefit->id);
        $deleteResponse->assertRedirect(route('cms.benefits.index'));
        $this->assertNull(LandingBenefit::find($benefit->id));
    }

    /**
     * 10. Admin dapat mengelola FAQ (CRUD).
     */
    public function test_admin_can_crud_faq()
    {
        // CREATE
        $createResponse = $this->actingAs($this->adminUser)->post('/cms/faqs', [
            'question'   => 'Pertanyaan Uji CMS?',
            'answer'     => 'Jawaban pertanyaan uji CMS resmi.',
            'sort_order' => 88,
            'is_active'  => 1,
        ]);

        $createResponse->assertRedirect(route('cms.faqs.index'));

        $faq = LandingFaq::where('question', 'Pertanyaan Uji CMS?')->first();
        $this->assertNotNull($faq);

        // UPDATE
        $updateResponse = $this->actingAs($this->adminUser)->put('/cms/faqs/' . $faq->id, [
            'question'   => 'Pertanyaan Uji CMS Diperbarui?',
            'answer'     => 'Jawaban baru.',
            'sort_order' => 89,
            'is_active'  => 0,
        ]);

        $updateResponse->assertRedirect(route('cms.faqs.index'));
        $faq->refresh();
        $this->assertEquals('Pertanyaan Uji CMS Diperbarui?', $faq->question);

        // DELETE
        $deleteResponse = $this->actingAs($this->adminUser)->delete('/cms/faqs/' . $faq->id);
        $deleteResponse->assertRedirect(route('cms.faqs.index'));
        $this->assertNull(LandingFaq::find($faq->id));
    }

    /**
     * 9. Validasi URL navigasi menolak protokol berbahaya (javascript:).
     */
    public function test_nav_item_rejects_unsafe_javascript_url()
    {
        $response = $this->actingAs($this->adminUser)->post('/cms/nav-items', [
            'label'       => 'Menu Bahaya',
            'url'         => 'javascript:alert(document.cookie)',
            'sort_order'  => 10,
            'is_active'   => 1,
        ]);

        $response->assertSessionHasErrors(['url']);
    }

    /**
     * 12. Admin dapat merilis versi Android dengan min_android_version dan memicu invalidasi cache.
     */
    public function test_admin_can_manage_android_releases_with_min_os_and_cache_invalidation()
    {
        $createResponse = $this->actingAs($this->adminUser)->post('/app-versions', [
            'platform'                   => 'android',
            'version_name'               => '2.1.0',
            'version_code'               => 210,
            'min_supported_version_code' => 100,
            'min_android_version'        => 'Android 8.0+ (Oreo)',
            'title'                      => 'TB Care Rilis Uji CMS',
            'release_notes'              => 'Catatan rilis uji CMS.',
            'download_url'               => 'https://tbcare.umtas.ac.id/apk/tbcare-v2.1.0.apk',
            'is_active'                  => 1,
        ]);

        $createResponse->assertRedirect(route('app-versions.index'));
        $createResponse->assertSessionHas('success');

        $version = AppVersion::where('version_name', '2.1.0')->first();
        $this->assertNotNull($version);
        $this->assertEquals('Android 8.0+ (Oreo)', $version->min_android_version);

        // Verifikasi landing page publik langsung membaca rilis terbaru tanpa stale cache
        $landingResponse = $this->get('/');
        $landingResponse->assertSeeText('2.1.0');
        $landingResponse->assertSeeText('Android 8.0+ (Oreo)');

        // Cleanup
        $version->delete();
        LandingPageService::clearCache();
    }
}

<?php

namespace Tests\Feature;

use App\Models\LandingArticle;
use App\Models\LandingSetting;
use App\Models\User;
use App\Services\LandingPageFallback;
use App\Services\LandingPageService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LandingPageSeoPerformanceTest extends TestCase
{
    protected $createdArticleIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdArticleIds)) {
            LandingArticle::whereIn('id', $this->createdArticleIds)->delete();
        }
        LandingArticle::where('title', 'like', 'Artikel Terbit Sitemap%')
            ->orWhere('title', 'like', 'Artikel Draft Sitemap%')
            ->orWhere('title', 'like', 'Panduan Kepatuhan Minum OAT%')
            ->delete();

        // Pulihkan nilai pengaturan dasar agar tidak mengotori isolasi database test lain
        $fallbacks = LandingPageFallback::getSettings();
        foreach (['app_name', 'tagline', 'meta_title', 'meta_description', 'canonical_url', 'google_analytics_id'] as $k) {
            LandingSetting::set($k, $fallbacks[$k] ?? null, 'general');
        }
        LandingPageService::clearCache();

        parent::tearDown();
    }

    private function createAdminUser(): User
    {
        return User::firstOrCreate(
            ['username' => 'superadmin_seo_test'],
            [
                'name'         => 'Super Admin SEO Tester',
                'email'        => 'superadmin_seo@tbcare.id',
                'phone'        => '081299998888',
                'password'     => bcrypt('password123'),
                'user_type_id' => 1,
                'is_active'    => true,
            ]
        );
    }

    public function test_landing_page_has_meta_tags_canonical_and_robots()
    {
        $response = $this->get(route('portal'));
        $response->assertStatus(200);

        // Verifikasi Title, Meta Description, Meta Keywords, Author, dan Robots
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<meta name="keywords"', false);
        $response->assertSee('<meta name="author" content="Universitas Muhammadiyah Tasikmalaya (UMTAS)"', false);
        $response->assertSee('<meta name="robots" content="index, follow"', false);

        // Verifikasi Canonical URL
        $response->assertSee('<link rel="canonical" href="https://tbcare.umtas.ac.id"', false);

        // Verifikasi Open Graph & Twitter
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:description"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('property="og:url"', false);
        $response->assertSee('property="og:site_name"', false);
        $response->assertSee('name="twitter:card" content="summary_large_image"', false);

        // Verifikasi Official Logo TB Care digunakan di navbar
        $response->assertSee('assets/img/tbcare.png', false);
    }

    public function test_landing_page_contains_valid_json_ld_schema()
    {
        $response = $this->get(route('portal'));
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertStringContainsString('<script type="application/ld+json">', $content);

        // Ekstrak blok JSON-LD pertama
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content, $matches);
        $this->assertNotEmpty($matches[1], 'Blok JSON-LD tidak boleh kosong');

        $jsonLd = json_decode(trim($matches[1]), true);
        $this->assertNotNull($jsonLd, 'Format JSON-LD harus valid JSON');
        $this->assertArrayHasKey('@graph', $jsonLd);

        $types = collect($jsonLd['@graph'])->pluck('@type')->all();
        $this->assertContains('MedicalOrganization', $types);
        $this->assertContains('WebSite', $types);
        $this->assertContains('MedicalWebPage', $types);

        // Verifikasi entitas Organization
        $org = collect($jsonLd['@graph'])->firstWhere('@type', 'MedicalOrganization');
        $this->assertNotNull($org);
        $this->assertStringContainsString('Universitas Muhammadiyah Tasikmalaya', $org['name']);
        $this->assertStringContainsString('tbcare.png', $org['logo']['url']);
    }

    public function test_security_headers_are_present()
    {
        $response = $this->get(route('portal'));

        // Header proteksi browser standar produksi
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=()');
    }

    public function test_sitemap_xml_is_valid_and_excludes_draft_articles()
    {
        // Buat 1 artikel published dan 1 artikel draft
        $published = LandingArticle::create([
            'title'        => 'Artikel Terbit Sitemap ' . uniqid(),
            'slug'         => 'artikel-sitemap-terbit-' . uniqid(),
            'category'     => 'Edukasi TB',
            'excerpt'      => 'Ringkasan artikel untuk sitemap',
            'content'      => '<p>Konten artikel lengkap</p>',
            'published_at' => now()->subDay(),
            'is_published' => true,
            'sort_order'   => 1,
        ]);

        $draft = LandingArticle::create([
            'title'        => 'Artikel Draft Sitemap ' . uniqid(),
            'slug'         => 'artikel-sitemap-draft-' . uniqid(),
            'category'     => 'Edukasi TB',
            'excerpt'      => 'Ringkasan draft',
            'content'      => '<p>Konten draft</p>',
            'published_at' => null,
            'is_published' => false,
            'sort_order'   => 2,
        ]);

        LandingPageService::clearCache();

        $response = $this->get(route('sitemap'));
        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $content = $response->getContent();

        // Validasi struktur XML
        $this->assertStringContainsString('<?xml version="1.0" encoding="UTF-8"?>', $content);
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $content);

        // Halaman publik wajib masuk sitemap
        $this->assertStringContainsString('<loc>' . url('/') . '</loc>', $content);
        $this->assertStringContainsString('<loc>' . url('/unduh-android') . '</loc>', $content);
        $this->assertStringContainsString('<loc>' . url('/privacy-policy') . '</loc>', $content);
        $this->assertStringContainsString('<loc>' . url('/account-deletion') . '</loc>', $content);

        // Artikel terbit harus ada di sitemap
        $this->assertStringContainsString('<loc>' . route('landing.article.show', $published->slug) . '</loc>', $content);

        // Artikel draft TIDAK BOLEH ada di sitemap
        $this->assertStringNotContainsString($draft->slug, $content);

        // Admin dan Login route TIDAK BOLEH masuk sitemap
        $this->assertStringNotContainsString(url('/admin'), $content);
        $this->assertStringNotContainsString(url('/cms'), $content);
        $this->assertStringNotContainsString(url('/login'), $content);
    }

    public function test_robots_txt_is_accessible_and_allows_public_crawling()
    {
        $response = $this->get(route('robots'));
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Disallow: /admin/', $content);
        $this->assertStringContainsString('Disallow: /cms/', $content);
        $this->assertStringContainsString('Disallow: /api/', $content);
        $this->assertStringContainsString('Allow: /', $content);
        $this->assertStringContainsString('Allow: /edukasi/', $content);
        $this->assertStringContainsString('Sitemap:', $content);
    }

    public function test_article_detail_has_full_seo_metadata_and_json_ld()
    {
        $article = LandingArticle::create([
            'title'           => 'Panduan Kepatuhan Minum OAT ' . uniqid(),
            'slug'            => 'panduan-oat-' . uniqid(),
            'category'        => 'Pengobatan TB',
            'excerpt'         => 'Panduan praktis agar pengobatan tuntas tanpa putus obat.',
            'content'         => '<p>Isi panduan lengkap pengobatan OAT 6 bulan.</p>',
            'author_name'     => 'dr. Pulmonolog UMTAS',
            'published_at'    => now()->subDays(2),
            'is_published'    => true,
            'seo_title'       => 'Judul Kustom SEO OAT Google',
            'seo_description' => 'Deskripsi kustom SEO untuk cuplikan hasil pencarian Google 150 karakter.',
            'canonical_url'   => 'https://tbcare.umtas.ac.id/edukasi/kustom-canonical',
        ]);

        LandingPageService::clearCache();

        $response = $this->get(route('landing.article.show', $article->slug));
        $response->assertStatus(200);

        // Verifikasi Title tag kustom
        $response->assertSee('<title>Judul Kustom SEO OAT Google</title>', false);

        // Verifikasi Meta Description kustom
        $response->assertSee('content="Deskripsi kustom SEO untuk cuplikan hasil pencarian Google 150 karakter."', false);

        // Verifikasi Canonical Override kustom
        $response->assertSee('<link rel="canonical" href="https://tbcare.umtas.ac.id/edukasi/kustom-canonical">', false);

        // Verifikasi Open Graph
        $response->assertSee('property="og:type" content="article"', false);
        $response->assertSee('property="article:section" content="Pengobatan TB"', false);

        // Verifikasi Schema.org JSON-LD Article
        $content = $response->getContent();
        $this->assertStringContainsString('"headline": "' . $article->title . '"', $content);
        $this->assertStringContainsString('"dr. Pulmonolog UMTAS"', $content);
    }

    public function test_admin_can_update_seo_and_analytics_settings_with_cache_clearing()
    {
        $admin = $this->createAdminUser();

        $resUpdate = $this->actingAs($admin)->from(route('cms.settings'))->put(route('cms.settings.update'), [
            'app_name'            => 'TB Care UMTAS Baru',
            'tagline'             => 'Tagline Digital Baru',
            'short_description'   => 'Deskripsi baru',
            'meta_title'          => 'Judul Baru Google SEO 2026',
            'meta_description'    => 'Deskripsi baru Google SEO 2026 yang teroptimasi.',
            'meta_keywords'       => 'TB, UMTAS, TBC, Sehat',
            'canonical_url'       => 'https://tbcare.umtas.ac.id',
            'google_analytics_id' => 'G-TESTANALYTICS99',
            'website_url'         => 'https://tbcare.umtas.ac.id',
            'contact_phone'       => '62899999999',
        ]);

        $resUpdate->assertRedirect(route('cms.settings'));
        $resUpdate->assertSessionHas('success');

        // Cek setting di database dan cache terinvalidation
        $settings = app(LandingPageService::class)->getSettings();
        $this->assertEquals('Judul Baru Google SEO 2026', $settings['meta_title']);
        $this->assertEquals('G-TESTANALYTICS99', $settings['google_analytics_id']);

        // Verifikasi landing page publik langsung merender meta title dan Google Analytics ID baru
        $resPortal = $this->get(route('portal'));
        $resPortal->assertStatus(200);
        $resPortal->assertSee('<title>Judul Baru Google SEO 2026</title>', false);
        $resPortal->assertSee('G-TESTANALYTICS99', false);
    }

    public function test_primary_color_is_official_brand_blue()
    {
        $cssPath = public_path('assets/dist/css/landing.css');
        $this->assertFileExists($cssPath);

        $css = file_get_contents($cssPath);
        // Verifikasi variabel primary color disetel ke #2955ae
        $this->assertStringContainsString('--primary: #2955ae;', $css);
        $this->assertStringContainsString('--primary-dark: #1e3f85;', $css);
    }

    public function test_analytics_dispatcher_and_safe_data_attributes_present()
    {
        $jsPath = public_path('assets/dist/js/landing.js');
        $this->assertFileExists($jsPath);

        $js = file_get_contents($jsPath);
        $this->assertStringContainsString('window.TBCareAnalytics', $js);
        $this->assertStringContainsString('page_view', $js);
        $this->assertStringContainsString('article_view', $js);

        // Verifikasi elemen HTML publik memiliki data-analytics
        $res = $this->get(route('portal'));
        $res->assertStatus(200);
        $res->assertSee('data-analytics="primary-cta"', false);
        $res->assertSee('data-analytics="android-download"', false);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AppVersion;
use App\Models\LandingArticle;
use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingSetting;
use App\Services\LandingPageService;
use Tests\TestCase;

class LandingPageDynamicContentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        LandingPageService::clearCache();
    }

    /**
     * Test Landing Page menampilkan konten dinamis dari tabel landing_settings.
     */
    public function test_landing_page_renders_with_dynamic_database_content()
    {
        $originalTitle = LandingSetting::get('hero_title');

        LandingSetting::set('hero_title', 'Inovasi Pendampingan Tuberkulosis Terpadu');
        LandingPageService::clearCache();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeText('Inovasi Pendampingan Tuberkulosis Terpadu');

        // Restore
        LandingSetting::set('hero_title', $originalTitle ?? 'Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.');
        LandingPageService::clearCache();
    }

    /**
     * Test fitur yang ditambahkan ke database muncul pada landing page.
     */
    public function test_landing_features_dynamic_rendering()
    {
        $uniqueTitle = 'Fitur Uji Dynamic ' . uniqid();
        $feature = LandingFeature::create([
            'title'       => $uniqueTitle,
            'slug'        => 'fitur-uji-dynamic',
            'description' => 'Deskripsi pengujian fitur dinamis.',
            'icon'        => 'fas fa-vial',
            'is_active'   => true,
            'sort_order'  => 1,
        ]);
        LandingPageService::clearCache();

        try {
            $response = $this->get('/');

            $response->assertStatus(200);
            $response->assertSeeText($uniqueTitle);
            $response->assertSeeText('Deskripsi pengujian fitur dinamis.');
        } finally {
            $feature->delete();
            LandingPageService::clearCache();
        }
    }

    /**
     * Test artikel draft TIDAK BOLEH tampil di landing page publik maupun halaman detail.
     */
    public function test_draft_articles_are_never_exposed_to_public()
    {
        $draftArticle = LandingArticle::create([
            'title'        => 'Materi Uji Rahasia Draft',
            'slug'         => 'materi-uji-rahasia-draft-' . uniqid(),
            'category'     => 'Internal',
            'excerpt'      => 'Ringkasan draft rahasia.',
            'content'      => '<p>Konten yang belum boleh dibaca publik.</p>',
            'is_published' => false,
            'published_at' => null,
        ]);
        LandingPageService::clearCache();

        try {
            // 1. Tidak muncul di beranda publik
            $responseHome = $this->get('/');
            $responseHome->assertDontSeeText('Materi Uji Rahasia Draft');

            // 2. Akses langsung via slug menghasilkan 404 Not Found
            $responseDetail = $this->get('/edukasi/' . $draftArticle->slug);
            $responseDetail->assertStatus(404);
        } finally {
            $draftArticle->delete();
            LandingPageService::clearCache();
        }
    }

    /**
     * Test artikel dengan tanggal rilis masa depan tidak tampil sampai waktunya tiba.
     */
    public function test_future_published_articles_are_hidden_until_date()
    {
        $futureArticle = LandingArticle::create([
            'title'        => 'Materi Jadwal Masa Depan',
            'slug'         => 'materi-jadwal-masa-depan-' . uniqid(),
            'category'     => 'Masa Depan',
            'excerpt'      => 'Akan terbit minggu depan.',
            'content'      => '<p>Konten belum saatnya tampil.</p>',
            'is_published' => true,
            'published_at' => now()->addDays(7),
        ]);
        LandingPageService::clearCache();

        try {
            $responseHome = $this->get('/');
            $responseHome->assertDontSeeText('Materi Jadwal Masa Depan');

            $responseDetail = $this->get('/edukasi/' . $futureArticle->slug);
            $responseDetail->assertStatus(404);
        } finally {
            $futureArticle->delete();
            LandingPageService::clearCache();
        }
    }

    /**
     * Test artikel terbit (published) dapat diakses halaman detailnya secara publik.
     */
    public function test_published_article_detail_page_is_accessible()
    {
        $slug = 'panduan-kepatuhan-obat-' . uniqid();
        $article = LandingArticle::create([
            'title'        => 'Panduan Kepatuhan Minum Obat Tuntas',
            'slug'         => $slug,
            'category'     => 'Kepatuhan',
            'excerpt'      => 'Ringkasan panduan kepatuhan.',
            'content'      => '<p>Ini adalah konten lengkap panduan kepatuhan minum obat.</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
        LandingPageService::clearCache();

        try {
            $response = $this->get('/edukasi/' . $slug);

            $response->assertStatus(200);
            $response->assertSeeText('Panduan Kepatuhan Minum Obat Tuntas');
            $response->assertSeeText('Ini adalah konten lengkap panduan kepatuhan minum obat.');
        } finally {
            $article->delete();
            LandingPageService::clearCache();
        }
    }

    /**
     * Test item FAQ nonaktif tidak ditampilkan ke publik.
     */
    public function test_inactive_faqs_are_excluded_from_public()
    {
        $inactiveQuestion = 'Pertanyaan Nonaktif Uji ' . uniqid();
        $faq = LandingFaq::create([
            'question'   => $inactiveQuestion,
            'answer'     => 'Jawaban pertanyaan nonaktif.',
            'is_active'  => false,
            'sort_order' => 99,
        ]);
        LandingPageService::clearCache();

        try {
            $response = $this->get('/');

            $response->assertStatus(200);
            $response->assertDontSeeText($inactiveQuestion);
        } finally {
            $faq->delete();
            LandingPageService::clearCache();
        }
    }

    /**
     * Test rute unduh Android mengalihkan ke download URL resmi jika release aktif tersedia.
     */
    public function test_android_download_redirect_with_active_release()
    {
        $targetUrl = 'https://tbcare.umtas.ac.id/apk/tbcare-release-v1.0.2.apk';
        $version = AppVersion::create([
            'platform'                   => 'android',
            'version_name'               => '1.0.2',
            'version_code'               => 999,
            'min_supported_version_code' => 1,
            'min_android_version'        => 'Android 7.0+',
            'title'                      => 'TB Care Update 1.0.2',
            'release_notes'              => 'Perbaikan sinkronisasi dan stabilitas.',
            'download_url'               => $targetUrl,
            'is_active'                  => true,
            'published_at'               => now(),
        ]);
        LandingPageService::clearCache();

        // 1. Tombol & metadata tampil di landing page
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSeeText('1.0.2');
        $response->assertSeeText('Perbaikan sinkronisasi dan stabilitas.');

        // 2. Akses /unduh-android mengalihkan ke download URL
        $responseDownload = $this->get('/unduh-android');
        $responseDownload->assertRedirect($targetUrl);

        // Cleanup
        $version->delete();
    }

    /**
     * Test fallback unduhan Android aman ketika rilis belum memiliki file/URL.
     */
    public function test_android_download_fallback_when_no_active_release()
    {
        // Simpan id rilis aktif sebelumnya
        $activeIds = AppVersion::where('platform', 'android')->where('is_active', true)->pluck('id')->toArray();
        AppVersion::where('platform', 'android')->update(['is_active' => false]);
        LandingPageService::clearCache();

        try {
            $response = $this->get('/unduh-android');

            $response->assertRedirect(route('portal'));
            $response->assertSessionHas('download_error');
        } finally {
            // Restore
            if (!empty($activeIds)) {
                AppVersion::whereIn('id', $activeIds)->update(['is_active' => true]);
            }
            LandingPageService::clearCache();
        }
    }

    /**
     * Test endpoint API publik /api/landing/content menghasilkan respons JSON terstruktur.
     */
    public function test_public_landing_content_api_returns_clean_json()
    {
        $response = $this->getJson('/api/landing/content');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'status',
            'data' => [
                'settings',
                'nav_items',
                'features',
                'steps',
                'benefits',
                'articles',
                'faqs',
            ],
        ]);
        $response->assertJson([
            'success' => true,
            'status'  => 'success',
        ]);
    }
}

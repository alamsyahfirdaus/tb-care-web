<?php

namespace App\Services;

use App\Models\AppVersion;
use App\Models\LandingArticle;
use App\Models\LandingBenefit;
use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingNavItem;
use App\Models\LandingSetting;
use App\Models\LandingStep;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class LandingPageService
{
    /**
     * Ambil seluruh data terpadu untuk tampilan Landing Page (dengan caching).
     */
    public function getLandingPageData(): array
    {
        return [
            'settings'      => $this->getSettings(),
            'navItems'      => $this->getNavItems(),
            'features'      => $this->getFeatures(),
            'steps'         => $this->getSteps(),
            'benefits'      => $this->getBenefits(),
            'articles'      => $this->getArticles(),
            'faqs'          => $this->getFaqs(),
            'latestRelease' => $this->getLatestAndroidRelease(),
        ];
    }

    /**
     * Pengaturan umum Landing Page (DB + Fallback)
     */
    public function getSettings(): array
    {
        return Cache::remember('landing_service_settings', 3600, function () {
            $fallbacks = LandingPageFallback::getSettings();
            $dbSettings = LandingSetting::allAsArray();

            return array_merge($fallbacks, array_filter($dbSettings, fn($val) => $val !== null && $val !== ''));
        });
    }

    /**
     * Menu Navigasi Aktif
     */
    public function getNavItems(): Collection
    {
        return Cache::remember('landing_service_nav_items', 3600, function () {
            $items = LandingNavItem::active()->ordered()->get();

            if ($items->isEmpty()) {
                return collect(LandingPageFallback::getNavItems())->map(fn($item, $idx) => (object) [
                    'id'          => $idx + 1,
                    'label'       => $item['label'],
                    'url'         => $item['url'],
                    'is_external' => $item['is_external'] ?? false,
                ]);
            }

            return $items;
        });
    }

    /**
     * Fitur Unggulan Aktif
     */
    public function getFeatures(): Collection
    {
        return Cache::remember('landing_service_features', 3600, function () {
            $features = LandingFeature::active()->ordered()->get();

            if ($features->isEmpty()) {
                return collect(LandingPageFallback::getFeatures())->map(fn($f, $idx) => (object) [
                    'id'          => $idx + 1,
                    'title'       => $f['title'],
                    'slug'        => $f['slug'] ?? '',
                    'description' => $f['description'],
                    'icon'        => $f['icon'] ?? 'fas fa-pills',
                    'image_path'  => null,
                ]);
            }

            return $features;
        });
    }

    /**
     * Alur Kerja (Steps)
     */
    public function getSteps(): Collection
    {
        return Cache::remember('landing_service_steps', 3600, function () {
            $steps = LandingStep::active()->ordered()->get();

            if ($steps->isEmpty()) {
                return collect(LandingPageFallback::getSteps())->map(fn($s, $idx) => (object) [
                    'id'          => $idx + 1,
                    'step_number' => $s['step_number'],
                    'title'       => $s['title'],
                    'description' => $s['description'],
                    'icon'        => null,
                    'image_path'  => null,
                ]);
            }

            return $steps;
        });
    }

    /**
     * Manfaat Pengguna (Tergolong Pasien & Petugas)
     */
    public function getBenefits(): array
    {
        return Cache::remember('landing_service_benefits', 3600, function () {
            $benefits = LandingBenefit::active()->ordered()->get();

            if ($benefits->isEmpty()) {
                $raw = LandingPageFallback::getBenefits();
                return [
                    'pasien'  => collect($raw['pasien'])->map(fn($b, $idx) => (object) $b),
                    'petugas' => collect($raw['petugas'])->map(fn($b, $idx) => (object) $b),
                ];
            }

            return [
                'pasien'  => $benefits->where('category', 'pasien')->values(),
                'petugas' => $benefits->where('category', 'petugas')->values(),
            ];
        });
    }

    /**
     * Artikel Edukasi Publik (Hanya Published)
     */
    public function getArticles(int $limit = 4): Collection
    {
        return Cache::remember("landing_service_articles_{$limit}", 3600, function () use ($limit) {
            $articles = LandingArticle::published()->ordered()->take($limit)->get();

            if ($articles->isEmpty()) {
                return collect(LandingPageFallback::getArticles())->take($limit)->map(fn($a) => (object) [
                    'id'             => $a['id'],
                    'title'          => $a['title'],
                    'slug'           => $a['slug'],
                    'category'       => $a['category'],
                    'excerpt'        => $a['excerpt'],
                    'content'        => $a['content'],
                    'author_name'    => $a['author_name'],
                    'published_at'   => $a['published_at'],
                    'formatted_date' => $a['formatted_date'],
                    'icon'           => $a['icon'] ?? 'fas fa-book-medical',
                    'thumbnail_path' => null,
                ]);
            }

            return $articles;
        });
    }

    /**
     * Cari artikel publik berdasarkan slug
     */
    public function getArticleBySlug(string $slug): ?object
    {
        $article = LandingArticle::published()->where('slug', $slug)->first();

        if ($article) {
            return $article;
        }

        // Cari di fallback jika belum tersimpan di DB
        $fallback = collect(LandingPageFallback::getArticles())->firstWhere('slug', $slug);
        return $fallback ? (object) $fallback : null;
    }

    /**
     * Pertanyaan Umum (FAQ)
     */
    public function getFaqs(): Collection
    {
        return Cache::remember('landing_service_faqs', 3600, function () {
            $faqs = LandingFaq::active()->ordered()->get();

            if ($faqs->isEmpty()) {
                return collect(LandingPageFallback::getFaqs())->map(fn($faq, $idx) => (object) [
                    'id'       => $idx + 1,
                    'question' => $faq['question'],
                    'answer'   => $faq['answer'],
                ]);
            }

            return $faqs;
        });
    }

    /**
     * Ambil rilis APK Android terbaru yang aktif & siap unduh
     */
    public function getLatestAndroidRelease(): ?AppVersion
    {
        return Cache::remember('landing_service_latest_release', 3600, function () {
            return AppVersion::getLatestActive('android');
        });
    }

    /**
     * Format payload JSON publik untuk API
     */
    public function getPublicApiPayload(): array
    {
        $data = $this->getLandingPageData();
        $release = $data['latestRelease'];

        return [
            'success' => true,
            'status'  => 'success',
            'data'    => [
                'settings' => $data['settings'],
                'nav_items' => $data['navItems'],
                'features' => $data['features'],
                'steps' => $data['steps'],
                'benefits' => $data['benefits'],
                'articles' => $data['articles'],
                'faqs' => $data['faqs'],
                'android_release' => $release ? [
                    'version_name'        => $release->version_name,
                    'version_code'        => $release->version_code,
                    'title'               => $release->title,
                    'release_notes'       => $release->release_notes,
                    'file_size'           => $release->file_size,
                    'formatted_file_size' => $release->formatted_file_size,
                    'min_android_version' => $release->min_android_version,
                    'download_url'        => $release->resolved_download_url,
                    'is_available'        => $release->isAvailable(),
                    'release_date'        => $release->formatted_release_date,
                ] : null,
            ],
        ];
    }

    /**
     * Bersihkan seluruh cache Landing Page
     */
    public static function clearCache(): void
    {
        Cache::forget('landing_service_settings');
        Cache::forget('landing_settings_all');
        Cache::forget('landing_service_nav_items');
        Cache::forget('landing_service_features');
        Cache::forget('landing_service_steps');
        Cache::forget('landing_service_benefits');
        Cache::forget('landing_service_articles_4');
        Cache::forget('landing_service_articles_3');
        Cache::forget('landing_service_articles_6');
        Cache::forget('landing_service_articles_10');
        Cache::forget('landing_sitemap_articles');
        Cache::forget('landing_service_faqs');
        Cache::forget('landing_service_latest_release');
    }
}

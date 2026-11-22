<?php

namespace Database\Seeders;

use App\Models\LandingArticle;
use App\Models\LandingBenefit;
use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingNavItem;
use App\Models\LandingSetting;
use App\Models\LandingStep;
use App\Services\LandingPageFallback;
use App\Services\LandingPageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LandingCmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Settings
        $settings = LandingPageFallback::getSettings();
        foreach ($settings as $key => $val) {
            $group = 'general';
            if (str_starts_with($key, 'hero_')) $group = 'hero';
            elseif (str_starts_with($key, 'about_')) $group = 'about';
            elseif (str_starts_with($key, 'cta_')) $group = 'cta';
            elseif (str_starts_with($key, 'download_')) $group = 'download';

            LandingSetting::updateOrInsert(
                ['key' => $key],
                ['value' => $val, 'group' => $group, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // 2. Navigation Items
        $navs = LandingPageFallback::getNavItems();
        foreach ($navs as $idx => $nav) {
            LandingNavItem::updateOrInsert(
                ['label' => $nav['label']],
                [
                    'url'         => $nav['url'],
                    'sort_order'  => ($idx + 1) * 10,
                    'is_active'   => true,
                    'is_external' => $nav['is_external'] ?? false,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }

        // 3. Features
        $features = LandingPageFallback::getFeatures();
        foreach ($features as $idx => $f) {
            LandingFeature::updateOrInsert(
                ['slug' => $f['slug']],
                [
                    'title'       => $f['title'],
                    'description' => $f['description'],
                    'icon'        => $f['icon'],
                    'sort_order'  => ($idx + 1) * 10,
                    'is_active'   => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }

        // 4. Steps (How It Works)
        $steps = LandingPageFallback::getSteps();
        foreach ($steps as $idx => $s) {
            LandingStep::updateOrInsert(
                ['step_number' => $s['step_number']],
                [
                    'title'       => $s['title'],
                    'description' => $s['description'],
                    'sort_order'  => ($idx + 1) * 10,
                    'is_active'   => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }

        // 5. Benefits
        $benefits = LandingPageFallback::getBenefits();
        foreach (['pasien', 'petugas'] as $cat) {
            foreach ($benefits[$cat] as $idx => $b) {
                LandingBenefit::updateOrInsert(
                    ['category' => $cat, 'title' => $b['title']],
                    [
                        'description' => $b['description'],
                        'icon'        => $b['icon'],
                        'sort_order'  => ($idx + 1) * 10,
                        'is_active'   => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]
                );
            }
        }

        // 6. Articles
        $articles = LandingPageFallback::getArticles();
        foreach ($articles as $idx => $a) {
            LandingArticle::updateOrInsert(
                ['slug' => $a['slug']],
                [
                    'title'           => $a['title'],
                    'category'        => $a['category'],
                    'excerpt'         => $a['excerpt'],
                    'content'         => $a['content'],
                    'author_name'     => $a['author_name'],
                    'published_at'    => $a['published_at'],
                    'is_published'    => true,
                    'is_featured'     => $idx === 0,
                    'sort_order'      => ($idx + 1) * 10,
                    'seo_title'       => $a['title'] . ' | TB Care',
                    'seo_description' => Str::limit($a['excerpt'], 155),
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]
            );
        }

        // 7. FAQs
        $faqs = LandingPageFallback::getFaqs();
        foreach ($faqs as $idx => $faq) {
            LandingFaq::updateOrInsert(
                ['question' => $faq['question']],
                [
                    'answer'     => $faq['answer'],
                    'sort_order' => ($idx + 1) * 10,
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        LandingPageService::clearCache();
    }
}

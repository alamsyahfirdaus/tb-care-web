<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageQualityTest extends TestCase
{
    /**
     * 1. Audit SEO: Meta Tags, Open Graph, Twitter Cards, Canonical, & Favicon.
     */
    public function test_landing_page_seo_meta_tags()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Title & Description
        $response->assertSee('<title>', false);
        $response->assertSee('name="description"', false);
        $response->assertSee('name="keywords"', false);
        $response->assertSee('name="robots" content="index, follow"', false);
        $response->assertSee('rel="canonical"', false);

        // Open Graph
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:description"', false);
        $response->assertSee('property="og:type" content="website"', false);
        $response->assertSee('property="og:url"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('property="og:site_name"', false);

        // Twitter Card
        $response->assertSee('name="twitter:card" content="summary_large_image"', false);
        $response->assertSee('name="twitter:title"', false);
        $response->assertSee('name="twitter:description"', false);

        // Favicon
        $response->assertSee('rel="icon"', false);
    }

    /**
     * 2. Audit SEO: Schema.org JSON-LD Structured Data.
     */
    public function test_landing_page_schema_structured_data()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content, $matches);
        $this->assertNotEmpty($matches, 'Schema.org JSON-LD script tag not found');

        $jsonLd = json_decode($matches[1], true);
        $this->assertNotNull($jsonLd, 'Invalid JSON-LD syntax');
        $this->assertArrayHasKey('@graph', $jsonLd);

        $types = array_column($jsonLd['@graph'], '@type');
        $this->assertContains('MedicalOrganization', $types);
        $this->assertContains('WebSite', $types);
        $this->assertContains('MedicalWebPage', $types);
        $this->assertContains('SoftwareApplication', $types);
    }

    /**
     * 3. Audit SEO: Dynamic Sitemap XML & Robots.txt.
     */
    public function test_sitemap_xml_and_robots_txt()
    {
        // Sitemap
        $sitemapResponse = $this->get(route('sitemap'));
        $sitemapResponse->assertStatus(200);
        $this->assertStringContainsString('application/xml', $sitemapResponse->headers->get('Content-Type'));
        $sitemapContent = $sitemapResponse->getContent();
        $this->assertStringContainsString('<urlset', $sitemapContent);
        $this->assertStringContainsString('<loc>', $sitemapContent);
        $this->assertStringContainsString(url('/'), $sitemapContent);
        $this->assertStringContainsString('/unduh-android', $sitemapContent);
        $this->assertStringContainsString('/privacy-policy', $sitemapContent);

        // Robots.txt
        $robotsResponse = $this->get(route('robots'));
        $robotsResponse->assertStatus(200);
        $this->assertStringContainsString('text/plain', $robotsResponse->headers->get('Content-Type'));
        $robotsContent = $robotsResponse->getContent();
        $this->assertStringContainsString('User-agent: *', $robotsContent);
        $this->assertStringContainsString('Disallow: /admin/', $robotsContent);
        $this->assertStringContainsString('Allow: /', $robotsContent);
        $this->assertStringContainsString('Sitemap:', $robotsContent);
    }

    /**
     * 4. Audit Aksesibilitas: Skip-to-Content Link.
     */
    public function test_skip_to_content_link_exists()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertSee('href="#mainContent"', false);
        $response->assertSee('Lewati ke konten utama');
        $response->assertSee('id="mainContent"', false);
    }

    /**
     * 5. Audit Aksesibilitas: Heading Hierarchy (Strict H1 -> H2 -> H3 -> H4).
     */
    public function test_heading_hierarchy_integrity()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        // Exactly ONE H1 tag
        preg_match_all('/<h1\b[^>]*>(.*?)<\/h1>/is', $html, $h1Matches);
        $this->assertCount(1, $h1Matches[0], 'Landing page must have exactly one H1 tag');
        $this->assertStringContainsString('heroHeadline', $h1Matches[0][0]);

        // Section titles must be H2
        preg_match_all('/<h2\b[^>]*>(.*?)<\/h2>/is', $html, $h2Matches);
        $this->assertGreaterThanOrEqual(8, count($h2Matches[0]), 'Landing page must have at least 8 H2 section headers');

        // Subcomponents must be H3
        preg_match_all('/<h3\b[^>]*>(.*?)<\/h3>/is', $html, $h3Matches);
        $this->assertGreaterThanOrEqual(5, count($h3Matches[0]), 'Landing page must have H3 subcomponent headers');

        // Footer columns must be H4
        preg_match_all('/<h4\b[^>]*>(.*?)<\/h4>/is', $html, $h4Matches);
        $this->assertGreaterThanOrEqual(3, count($h4Matches[0]), 'Landing page footer must have H4 column headers');
    }

    /**
     * 6. Audit Aksesibilitas: Image Alt Attributes.
     */
    public function test_all_images_have_alt_attributes()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match_all('/<img\b([^>]*)>/is', $html, $imgMatches);
        $this->assertNotEmpty($imgMatches[0], 'Images should be present on the landing page');

        foreach ($imgMatches[1] as $attributes) {
            $this->assertMatchesRegularExpression('/alt="[^"]*"/i', $attributes, 'Image tag missing alt attribute: ' . $attributes);
        }
    }

    /**
     * 7. Audit Aksesibilitas: ARIA Attributes & Interactive Controls.
     */
    public function test_aria_attributes_and_interactive_controls()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Mobile Nav Toggle
        $response->assertSee('id="mobileToggle"', false);
        $response->assertSee('aria-label="Buka menu navigasi"', false);
        $response->assertSee('aria-expanded="false"', false);
        $response->assertSee('aria-controls="navbarLinks"', false);

        // FAQ Accordion
        $response->assertSee('class="faq-question-btn"', false);
        $response->assertSee('aria-expanded=', false);
        $response->assertSee('aria-controls="faqAns', false);

        // Article Modal Reader
        $response->assertSee('id="articleModal"', false);
        $response->assertSee('role="dialog"', false);
        $response->assertSee('aria-modal="true"', false);
        $response->assertSee('aria-labelledby="modalArticleTitle"', false);
        $response->assertSee('data-close-modal', false);
    }

    /**
     * 8. Audit Integritas Anchor & Tautan Navigasi.
     */
    public function test_internal_anchor_targets_exist()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        $sections = [
            'beranda',
            'tentang',
            'fitur',
            'alur',
            'manfaat',
            'edukasi',
            'download',
            'faq',
        ];

        foreach ($sections as $section) {
            $this->assertStringContainsString('id="' . $section . '"', $html, "Section #{$section} must exist in DOM");
        }
    }

    /**
     * 9. Audit Integritas File Aset Statis Lokal.
     */
    public function test_all_referenced_local_assets_exist_on_filesystem()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match_all('/(?:href|src)="([^"]+)"/i', $html, $matches);
        $urls = array_unique($matches[1]);

        $checkedCount = 0;
        foreach ($urls as $url) {
            // Check only assets located under /assets/
            if (strpos($url, '/assets/') !== false) {
                $parsedPath = parse_url($url, PHP_URL_PATH);
                $cleanPath = preg_replace('#^/+#', '', $parsedPath);
                $filePath = public_path($cleanPath);
                $this->assertFileExists($filePath, "Asset referenced in HTML does not exist: {$filePath}");
                $checkedCount++;
            }
        }

        $this->assertGreaterThan(10, $checkedCount, 'At least 10 local static assets should be checked');
    }
}

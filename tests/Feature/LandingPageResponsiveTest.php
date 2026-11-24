<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageResponsiveTest extends TestCase
{
    /**
     * Test viewport meta tag dikonfigurasi dengan benar untuk responsivitas mobile.
     */
    public function test_viewport_meta_tag_is_configured_for_mobile_responsiveness()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Memastikan tag viewport mobile-first terpasang
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
    }

    /**
     * Test CSS memuat seluruh breakpoint responsif (Desktop, Laptop, Tablet, Smartphone).
     */
    public function test_css_has_all_required_responsive_breakpoints()
    {
        $cssPath = public_path('assets/dist/css/landing.css');
        $this->assertFileExists($cssPath);

        $css = file_get_contents($cssPath);

        // Breakpoint Laptop (max-width: 1199.98px)
        $this->assertStringContainsString('max-width: 1199.98px', $css);

        // Breakpoint Tablet (max-width: 991.98px)
        $this->assertStringContainsString('max-width: 991.98px', $css);

        // Breakpoint Smartphone (max-width: 575.98px)
        $this->assertStringContainsString('max-width: 575.98px', $css);
    }

    /**
     * Test CSS menerapkan aturan anti-horizontal-overflow pada seluruh elemen.
     */
    public function test_css_prevents_horizontal_overflow()
    {
        $cssPath = public_path('assets/dist/css/landing.css');
        $css = file_get_contents($cssPath);

        // Memastikan box-sizing border-box diterapkan global
        $this->assertStringContainsString('box-sizing: border-box;', $css);

        // Memastikan overflow-x terproteksi pada level body
        $this->assertStringContainsString('overflow-x: hidden;', $css);

        // Memastikan gambar fluid dan tidak melebihi lebar wadah
        $this->assertStringContainsString('max-width: 100%;', $css);
        $this->assertStringContainsString('height: auto;', $css);
    }

    /**
     * Test tombol aksi interaktif memenuhi standar minimum touch-target 44px (WCAG 2.5.5).
     */
    public function test_all_interactive_buttons_meet_minimum_touch_target_accessibility()
    {
        $cssPath = public_path('assets/dist/css/landing.css');
        $css = file_get_contents($cssPath);

        // Standar target sentuh tombol minimal 44px
        $this->assertStringContainsString('min-height: 44px;', $css);

        // Mobile toggle target sentuh 44px x 44px
        $this->assertStringContainsString('width: 44px;', $css);
        $this->assertStringContainsString('height: 44px;', $css);
    }

    /**
     * Test aset gambar memiliki atribut width dan height eksplisit untuk mencegah Cumulative Layout Shift (CLS).
     */
    public function test_image_dimensions_are_defined_to_prevent_cumulative_layout_shift()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Logo navbar memiliki width dan height eksplisit
        $response->assertSee('width="42"', false);
        $response->assertSee('height="42"', false);

        // Logo footer memiliki width dan height eksplisit
        $response->assertSee('width="32"', false);
        $response->assertSee('height="32"', false);
    }

    /**
     * Test elemen tombol toggle navigasi mobile memiliki atribut aksesibilitas ARIA.
     */
    public function test_mobile_navigation_toggle_attributes_and_drawer_classes_are_present()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Tombol toggle mobile dengan kontrol ARIA
        $response->assertSee('id="mobileToggle"', false);
        $response->assertSee('aria-label="Buka menu navigasi"', false);
        $response->assertSee('aria-expanded="false"', false);
        $response->assertSee('aria-controls="navbarLinks"', false);
    }

    /**
     * Test seluruh aset statis yang dimuat pada halaman publik dapat diakses dengan status HTTP 200 (Zero 404).
     */
    public function test_all_landing_page_static_assets_exist_on_filesystem()
    {
        $assets = [
            'assets/img/tbcare.png',
            'assets/softland/vendor/bootstrap/css/bootstrap.min.css',
            'assets/softland/vendor/bootstrap-icons/bootstrap-icons.css',
            'assets/softland/vendor/aos/aos.css',
            'assets/softland/vendor/swiper/swiper-bundle.min.css',
            'assets/softland/vendor/glightbox/css/glightbox.min.css',
            'assets/plugins/fontawesome/css/all.min.css',
            'assets/dist/css/landing.css',
            'assets/softland/vendor/bootstrap/js/bootstrap.bundle.min.js',
            'assets/softland/vendor/aos/aos.js',
            'assets/softland/vendor/swiper/swiper-bundle.min.js',
            'assets/softland/vendor/glightbox/js/glightbox.min.js',
            'assets/dist/js/landing.js',
        ];

        foreach ($assets as $asset) {
            $fullPath = public_path($asset);
            $this->assertFileExists($fullPath, "Asset file [{$asset}] harus ada di filesystem public.");
        }
    }
}

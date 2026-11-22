<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingSetting;
use App\Services\LandingPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CmsSettingController extends Controller
{
    /**
     * Form Pengaturan Umum (Identitas & Kontak)
     */
    public function general()
    {
        $settings = LandingSetting::getGroup('general');

        return view('admin.cms.settings.general', compact('settings'))->with([
            'title'        => 'Pengaturan Umum Website',
            'pageTitle'    => 'Pengaturan Identitas & Kontak',
            'pageSubtitle' => 'Kelola nama brand, deskripsi singkat, kontak resmi, alamat, dan informasi hak cipta.',
        ]);
    }

    /**
     * Simpan Pengaturan Umum
     */
    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'app_name'          => 'required|string|max:100',
            'tagline'           => 'nullable|string|max:150',
            'short_description' => 'nullable|string|max:500',
            'contact_phone'     => 'nullable|string|max:30',
            'contact_email'     => 'nullable|email|max:100',
            'contact_address'   => 'nullable|string|max:300',
            'website_url'       => 'nullable|url|max:200',
            'copyright_text'      => 'nullable|string|max:255',
            'meta_title'          => 'nullable|string|max:150',
            'meta_description'    => 'nullable|string|max:300',
            'meta_keywords'       => 'nullable|string|max:300',
            'canonical_url'       => 'nullable|url|max:200',
            'google_analytics_id' => 'nullable|string|max:50',
            'logo_image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'favicon_image'       => 'nullable|file|mimes:ico,png,jpg,webp|max:1024',
            'og_image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'app_name.required'     => 'Nama aplikasi/website wajib diisi.',
            'contact_email.email'   => 'Format alamat email tidak valid.',
            'website_url.url'       => 'Format URL website harus berupa tautan valid (contoh: https://tbcare.umtas.ac.id).',
            'canonical_url.url'     => 'Format Canonical URL harus berupa tautan valid (contoh: https://tbcare.umtas.ac.id).',
            'logo_image.max'        => 'Ukuran file logo maksimal 2 MB.',
            'favicon_image.max'     => 'Ukuran favicon maksimal 1 MB.',
            'og_image.max'          => 'Ukuran foto social sharing (Open Graph) maksimal 2 MB.',
        ]);

        foreach (['app_name', 'tagline', 'short_description', 'contact_phone', 'contact_email', 'contact_address', 'website_url', 'copyright_text', 'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'google_analytics_id'] as $field) {
            LandingSetting::set($field, $validated[$field] ?? null, 'general');
        }

        // Upload Logo
        if ($request->hasFile('logo_image')) {
            $oldLogo = LandingSetting::get('logo_url');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logoPath = $request->file('logo_image')->store('landing_assets', 'public');
            LandingSetting::set('logo_url', $logoPath, 'general');
        }

        // Upload Favicon
        if ($request->hasFile('favicon_image')) {
            $oldFav = LandingSetting::get('favicon_url');
            if ($oldFav && Storage::disk('public')->exists($oldFav)) {
                Storage::disk('public')->delete($oldFav);
            }
            $favPath = $request->file('favicon_image')->store('landing_assets', 'public');
            LandingSetting::set('favicon_url', $favPath, 'general');
        }

        // Upload Default Open Graph / Social Image
        if ($request->hasFile('og_image')) {
            $oldOg = LandingSetting::get('og_image_url');
            if ($oldOg && Storage::disk('public')->exists($oldOg)) {
                Storage::disk('public')->delete($oldOg);
            }
            $ogPath = $request->file('og_image')->store('landing_assets', 'public');
            LandingSetting::set('og_image_url', $ogPath, 'general');
        }

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Pengaturan Umum CMS',
            'CMS Website',
            'Memperbarui identitas dan kontak website TB Care'
        );

        return back()->with('success', 'Pengaturan umum berhasil disimpan dan diterapkan pada Landing Page.');
    }

    /**
     * Form Hero Section
     */
    public function hero()
    {
        $settings = LandingSetting::getGroup('hero');

        return view('admin.cms.settings.hero', compact('settings'))->with([
            'title'        => 'Hero Section Editor',
            'pageTitle'    => 'Kelola Hero Section',
            'pageSubtitle' => 'Sesuaikan judul utama, subjudul, dan tombol Call-To-Action (CTA) beranda.',
        ]);
    }

    /**
     * Simpan Hero Section
     */
    public function updateHero(Request $request)
    {
        $validated = $request->validate([
            'hero_badge'         => 'nullable|string|max:100',
            'hero_title'         => 'required|string|max:200',
            'hero_subtitle'      => 'required|string|max:500',
            'hero_primary_cta'   => 'nullable|string|max:60',
            'hero_primary_url'   => 'nullable|string|max:255',
            'hero_secondary_cta' => 'nullable|string|max:60',
            'hero_secondary_url' => 'nullable|string|max:255',
        ], [
            'hero_title.required'    => 'Judul utama Hero Section wajib diisi.',
            'hero_subtitle.required' => 'Subjudul Hero Section wajib diisi.',
        ]);

        // Cegah skema berbahaya seperti javascript:
        if (!empty($validated['hero_primary_url']) && str_starts_with(strtolower(trim($validated['hero_primary_url'])), 'javascript:')) {
            return back()->withInput()->withErrors(['hero_primary_url' => 'URL tautan tidak boleh menggunakan protokol script.']);
        }
        if (!empty($validated['hero_secondary_url']) && str_starts_with(strtolower(trim($validated['hero_secondary_url'])), 'javascript:')) {
            return back()->withInput()->withErrors(['hero_secondary_url' => 'URL tautan tidak boleh menggunakan protokol script.']);
        }

        foreach (['hero_badge', 'hero_title', 'hero_subtitle', 'hero_primary_cta', 'hero_primary_url', 'hero_secondary_cta', 'hero_secondary_url'] as $key) {
            LandingSetting::set($key, $validated[$key] ?? null, 'hero');
        }

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Hero Section CMS',
            'CMS Website',
            'Memperbarui teks hero headline dan tombol aksi beranda'
        );

        return back()->with('success', 'Hero Section berhasil diperbarui.');
    }

    /**
     * Form About Section
     */
    public function about()
    {
        $settings = LandingSetting::getGroup('about');

        return view('admin.cms.settings.about', compact('settings'))->with([
            'title'        => 'Tentang TB Care Editor',
            'pageTitle'    => 'Kelola Profil & Tentang TB Care',
            'pageSubtitle' => 'Atur narasi pengenalan platform, informasi latar belakang, dan komitmen kesehatan.',
        ]);
    }

    /**
     * Simpan About Section
     */
    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'about_badge'        => 'nullable|string|max:100',
            'about_title'        => 'required|string|max:200',
            'about_lead'         => 'required|string|max:600',
            'about_desc_1'       => 'nullable|string|max:1000',
            'about_desc_2'       => 'nullable|string|max:1000',
            'about_patient_note' => 'nullable|string|max:500',
            'about_officer_note' => 'nullable|string|max:500',
        ], [
            'about_title.required' => 'Judul Tentang Platform wajib diisi.',
            'about_lead.required'  => 'Paragraf pengantar (lead) wajib diisi.',
        ]);

        foreach (['about_badge', 'about_title', 'about_lead', 'about_desc_1', 'about_desc_2', 'about_patient_note', 'about_officer_note'] as $key) {
            LandingSetting::set($key, $validated[$key] ?? null, 'about');
        }

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Section Tentang Platform CMS',
            'CMS Website',
            'Memperbarui narasi profil platform TB Care'
        );

        return back()->with('success', 'Bagian Tentang TB Care berhasil diperbarui.');
    }

    /**
     * Form CTA & Footer Section
     */
    public function ctaFooter()
    {
        $ctaSettings      = LandingSetting::getGroup('cta');
        $downloadSettings = LandingSetting::getGroup('download');
        $settings         = array_merge($ctaSettings, $downloadSettings);

        return view('admin.cms.settings.cta_footer', compact('settings'))->with([
            'title'        => 'CTA & Unduhan Editor',
            'pageTitle'    => 'Kelola CTA & Teks Unduhan',
            'pageSubtitle' => 'Atur teks ajakan bertindak (CTA), headline unduh Android, dan tautan pendukung.',
        ]);
    }

    /**
     * Simpan CTA & Footer Section
     */
    public function updateCtaFooter(Request $request)
    {
        $validated = $request->validate([
            'cta_title'           => 'required|string|max:200',
            'cta_desc'            => 'required|string|max:600',
            'cta_primary_label'   => 'nullable|string|max:60',
            'cta_download_label'  => 'nullable|string|max:60',
            'download_headline'   => 'required|string|max:200',
            'download_desc'       => 'required|string|max:600',
            'download_cta_label'  => 'nullable|string|max:60',
        ]);

        foreach (['cta_title', 'cta_desc', 'cta_primary_label', 'cta_download_label'] as $key) {
            LandingSetting::set($key, $validated[$key] ?? null, 'cta');
        }

        foreach (['download_headline', 'download_desc', 'download_cta_label'] as $key) {
            LandingSetting::set($key, $validated[$key] ?? null, 'download');
        }

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui CTA & Unduhan CMS',
            'CMS Website',
            'Memperbarui teks CTA akhir dan kartu unduhan Android'
        );

        return back()->with('success', 'Pengaturan CTA dan teks unduhan berhasil disimpan.');
    }
}

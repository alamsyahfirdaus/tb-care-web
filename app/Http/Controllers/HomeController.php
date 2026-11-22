<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AppVersion;
use App\Services\LandingPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    /**
     * Beranda Publik (Landing Page) Dinamis
     */
    public function portal(LandingPageService $landingService)
    {
        $data = $landingService->getLandingPageData();
        return view('portal', $data);
    }

    /**
     * Halaman Publik Detail Artikel Edukasi
     */
    public function showArticle(string $slug, LandingPageService $landingService)
    {
        $article = $landingService->getArticleBySlug($slug);

        if (!$article) {
            abort(404, 'Materi edukasi tidak ditemukan atau belum dipublikasikan.');
        }

        $settings = $landingService->getSettings();
        $relatedArticles = $landingService->getArticles(3);

        return view('landing.article_detail', compact('article', 'settings', 'relatedArticles'));
    }

    /**
     * Shortcut Pengalihan Unduhan Aplikasi Android (APK)
     */
    public function downloadAndroid(LandingPageService $landingService)
    {
        $latest = $landingService->getLatestAndroidRelease();

        if ($latest && $latest->isAvailable()) {
            return redirect($latest->resolved_download_url);
        }

        return redirect()->route('portal')->with('download_error', 'File rilis aplikasi Android sedang dalam tahap finalisasi pembaruan rilis. Silakan coba beberapa saat lagi.');
    }

    /**
     * API Publik: Mengambil konten dinamis Landing Page (Headless / Mobile Client)
     */
    public function apiLandingContent(LandingPageService $landingService)
    {
        return response()->json($landingService->getPublicApiPayload());
    }

    public function privacyPolicy()
    {
        return view('privacy-policy');
    }

    public function accountDeletion()
    {
        return view('account-deletion');
    }

    public function submitAccountDeletionRequest(Request $request)
    {
        $validated = $request->validate([
            'identifier' => 'required|string|min:4|max:50',
            'reason'     => 'nullable|string|max:500',
        ], [
            'identifier.required' => 'NIK, Username, atau Nomor Telepon terdaftar wajib diisi.',
            'identifier.min'      => 'Identitas minimal 4 karakter.',
        ]);

        ActivityLog::log(
            'Permohonan Hapus Akun Web',
            'Akun',
            "Pengguna mengajukan permohonan penghapusan akun via portal web untuk identitas: {$validated['identifier']}."
        );

        return redirect()->route('account-deletion')->with('success', 'Permohonan penghapusan akun Anda telah diterima. Tim verifikasi pengelola TB Care UMTAS akan memproses penonaktifan dan penghapusan data pribadi Anda dalam 1-3 hari kerja.');
    }

    /**
     * XML Sitemap Publik untuk Mesin Pencari
     */
    public function sitemap(LandingPageService $landingService)
    {
        $articles = \Illuminate\Support\Facades\Cache::remember('landing_sitemap_articles', 3600, function () {
            return \App\Models\LandingArticle::published()
                ->select(['id', 'slug', 'updated_at', 'published_at'])
                ->orderByDesc('updated_at')
                ->get();
        });

        $publicUrls = [
            [
                'loc'        => url('/'),
                'lastmod'    => now()->startOfDay()->toAtomString(),
                'changefreq' => 'daily',
                'priority'   => '1.0',
            ],
            [
                'loc'        => url('/unduh-android'),
                'lastmod'    => now()->startOfWeek()->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ],
            [
                'loc'        => url('/privacy-policy'),
                'lastmod'    => '2026-11-20T00:00:00+07:00',
                'changefreq' => 'monthly',
                'priority'   => '0.5',
            ],
            [
                'loc'        => url('/account-deletion'),
                'lastmod'    => '2026-11-20T00:00:00+07:00',
                'changefreq' => 'monthly',
                'priority'   => '0.5',
            ],
        ];

        foreach ($articles as $art) {
            $publicUrls[] = [
                'loc'        => route('landing.article.show', $art->slug),
                'lastmod'    => ($art->updated_at ?? $art->published_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.7',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($publicUrls as $item) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $item['lastmod'] . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $item['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $item['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    /**
     * File robots.txt dinamis
     */
    public function robots()
    {
        $path = public_path('robots.txt');
        $content = file_exists($path) ? file_get_contents($path) : "User-agent: *\nDisallow: /admin/\nDisallow: /cms/\nDisallow: /api/\nAllow: /\n\nSitemap: " . url('/sitemap.xml');

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}

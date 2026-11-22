<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AppVersion;
use App\Models\LandingArticle;
use App\Models\LandingBenefit;
use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingNavItem;
use App\Models\LandingSetting;
use App\Models\LandingStep;
use App\Services\LandingPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CmsDashboardController extends Controller
{
    /**
     * Dashboard Ringkasan CMS
     */
    public function index()
    {
        $stats = [
            'total_features'     => LandingFeature::count(),
            'active_features'    => LandingFeature::where('is_active', true)->count(),
            'total_steps'        => LandingStep::count(),
            'active_steps'       => LandingStep::where('is_active', true)->count(),
            'total_benefits'     => LandingBenefit::count(),
            'active_benefits'    => LandingBenefit::where('is_active', true)->count(),
            'total_articles'     => LandingArticle::count(),
            'published_articles' => LandingArticle::where('is_published', true)->count(),
            'draft_articles'     => LandingArticle::where('is_published', false)->count(),
            'total_faqs'         => LandingFaq::count(),
            'active_faqs'        => LandingFaq::where('is_active', true)->count(),
            'total_nav_items'    => LandingNavItem::count(),
            'active_nav_items'   => LandingNavItem::where('is_active', true)->count(),
        ];

        // Rilis Android Terkini
        $latestAndroid = AppVersion::getLatestActive('android');

        // Konten Terakhir Diperbarui
        $latestArticle = LandingArticle::orderByDesc('updated_at')->first();
        $latestFeature = LandingFeature::orderByDesc('updated_at')->first();
        $latestFaq     = LandingFaq::orderByDesc('updated_at')->first();
        $latestSetting = LandingSetting::orderByDesc('updated_at')->first();

        $recentUpdates = collect([
            $latestArticle ? ['type' => 'Artikel Edukasi', 'title' => $latestArticle->title, 'time' => $latestArticle->updated_at] : null,
            $latestFeature ? ['type' => 'Fitur Unggulan', 'title' => $latestFeature->title, 'time' => $latestFeature->updated_at] : null,
            $latestFaq ? ['type' => 'FAQ', 'title' => $latestFaq->question, 'time' => $latestFaq->updated_at] : null,
            $latestSetting ? ['type' => 'Pengaturan Konten', 'title' => $latestSetting->key, 'time' => $latestSetting->updated_at] : null,
        ])->filter()->sortByDesc('time')->values();

        return view('admin.cms.dashboard', compact('stats', 'latestAndroid', 'recentUpdates'))->with([
            'title'        => 'Dashboard CMS Website',
            'pageTitle'    => 'Content Management System (CMS)',
            'pageSubtitle' => 'Kelola seluruh konten dinamis Landing Page TB Care, edukasi kesehatan, dan rilis aplikasi Android.',
        ]);
    }

    /**
     * Bersihkan cache CMS secara manual
     */
    public function clearCache()
    {
        LandingPageService::clearCache();

        ActivityLog::log(
            'Bersihkan Cache CMS',
            'CMS Website',
            'Membersihkan seluruh cache konten Landing Page TB Care secara manual'
        );

        return back()->with('success', 'Cache Landing Page berhasil dibersihkan. Seluruh konten web publik telah disinkronkan ke database terbaru.');
    }
}

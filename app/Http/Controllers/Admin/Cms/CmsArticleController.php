<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingArticle;
use App\Services\LandingPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsArticleController extends Controller
{
    /**
     * Sanitasi konten HTML artikel dari potensi serangan XSS
     */
    protected function sanitizeHtml(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        // Whitelist tag yang diizinkan untuk artikel kesehatan
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><a><img><table><thead><tbody><tr><th><td><hr>';
        $clean = strip_tags($html, $allowedTags);

        // Hapus handler event javascript inline berbahaya
        $clean = preg_replace('/\b(on\w+|javascript:)\s*=/i', 'data-blocked=', $clean);
        $clean = preg_replace('/href\s*=\s*["\']\s*javascript:[^"\']*["\']/i', 'href="#"', $clean);

        return $clean;
    }

    public function index(Request $request)
    {
        $category = $request->query('category');
        $status   = $request->query('status'); // 'published', 'draft'
        $keyword  = $request->query('q');

        $query = LandingArticle::with(['creator', 'updater']);

        if ($category) {
            $query->where('category', $category);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('excerpt', 'like', "%{$keyword}%")
                  ->orWhere('author_name', 'like', "%{$keyword}%");
            });
        }

        $articles = $query->orderBy('sort_order', 'asc')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        // Kategori yang ada untuk opsi dropdown filter
        $categories = LandingArticle::select('category')->distinct()->pluck('category')->filter();

        // Statistik
        $totalAll       = LandingArticle::count();
        $totalPublished = LandingArticle::where('is_published', true)->count();
        $totalDraft     = LandingArticle::where('is_published', false)->count();

        return view('admin.cms.articles.index', compact(
            'articles', 'categories', 'category', 'status', 'keyword',
            'totalAll', 'totalPublished', 'totalDraft'
        ))->with([
            'title'        => 'Kelola Artikel Edukasi',
            'pageTitle'    => 'Pusat Artikel & Edukasi Kesehatan TB',
            'pageSubtitle' => 'Kelola materi literasi, panduan pengobatan, dan artikel kesehatan Tuberkulosis yang dipublikasikan ke masyarakat.',
        ]);
    }

    public function create()
    {
        $article       = new LandingArticle();
        $nextSortOrder = (LandingArticle::max('sort_order') ?? 0) + 10;

        return view('admin.cms.articles.form', compact('article', 'nextSortOrder'))->with([
            'isEdit'       => false,
            'title'        => 'Tulis Artikel Edukasi Baru',
            'pageTitle'    => 'Tulis Artikel Edukasi TB',
            'pageSubtitle' => 'Publikasikan artikel kesehatan atau simpan sebagai draft editorial.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:200',
            'slug'            => 'nullable|string|max:200|unique:landing_articles,slug',
            'category'        => 'required|string|max:80',
            'excerpt'         => 'required|string|max:500',
            'content'         => 'required|string',
            'thumbnail'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'thumbnail_alt'   => 'nullable|string|max:200',
            'author_name'     => 'nullable|string|max:100',
            'published_at'    => 'nullable|date',
            'is_published'    => 'nullable|boolean',
            'is_featured'     => 'nullable|boolean',
            'sort_order'      => 'required|integer|min:0',
            'seo_title'       => 'nullable|string|max:200',
            'seo_description' => 'nullable|string|max:300',
            'canonical_url'   => 'nullable|url|max:255',
        ], [
            'title.required'    => 'Judul artikel wajib diisi.',
            'category.required' => 'Kategori artikel wajib diisi.',
            'excerpt.required'  => 'Ringkasan singkat artikel wajib diisi.',
            'content.required'  => 'Konten utama artikel tidak boleh kosong.',
            'thumbnail.max'     => 'Ukuran foto thumbnail maksimal 3 MB.',
            'slug.unique'       => 'Slug artikel ini sudah digunakan.',
            'canonical_url.url' => 'Format Canonical URL harus berupa tautan URL valid.',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $baseSlug = $slug;
        $counter = 1;
        while (LandingArticle::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('landing_articles', 'public');
        }

        $isPublished = $request->boolean('is_published');
        $publishedAt = $request->filled('published_at') 
            ? $request->input('published_at') 
            : ($isPublished ? now() : null);

        $article = LandingArticle::create([
            'title'           => $validated['title'],
            'slug'            => $slug,
            'category'        => $validated['category'],
            'excerpt'         => $validated['excerpt'],
            'content'         => $this->sanitizeHtml($validated['content']),
            'thumbnail_path'  => $thumbnailPath,
            'thumbnail_alt'   => $validated['thumbnail_alt'] ?? $validated['title'],
            'author_name'     => $validated['author_name'] ?? (Auth::user() ? Auth::user()->name : 'Tim Medis TB Care'),
            'published_at'    => $publishedAt,
            'is_published'    => $isPublished,
            'is_featured'     => $request->boolean('is_featured'),
            'sort_order'      => (int) $validated['sort_order'],
            'seo_title'       => $validated['seo_title'] ?? ($validated['title'] . ' | TB Care'),
            'seo_description' => $validated['seo_description'] ?? $validated['excerpt'],
            'canonical_url'   => $validated['canonical_url'] ?? null,
            'created_by'      => Auth::id(),
            'updated_by'      => Auth::id(),
        ]);

        LandingPageService::clearCache();

        $actionWord = $isPublished ? 'mempublikasikan' : 'menyimpan draft';
        ActivityLog::log(
            'Artikel Edukasi CMS',
            'CMS Website',
            "Admin {$actionWord} artikel: {$article->title}"
        );

        return redirect()->route('cms.articles.index')->with('success', "Artikel '{$article->title}' berhasil disimpan.");
    }

    public function show($id)
    {
        return $this->preview($id);
    }

    public function preview($id)
    {
        $article = LandingArticle::with(['creator', 'updater'])->findOrFail($id);

        return view('admin.cms.articles.preview', compact('article'))->with([
            'title'        => 'Pratinjau Artikel: ' . $article->title,
            'pageTitle'    => 'Pratinjau Artikel Edukasi',
            'pageSubtitle' => 'Tampilan editorial artikel sebelum atau sesudah dipublikasikan ke portal publik.',
        ]);
    }

    public function edit($id)
    {
        $article = LandingArticle::findOrFail($id);

        return view('admin.cms.articles.form', compact('article'))->with([
            'isEdit'       => true,
            'title'        => 'Edit Artikel: ' . $article->title,
            'pageTitle'    => 'Edit Artikel Edukasi',
            'pageSubtitle' => 'Perbarui konten, foto, status publikasi, atau metadata SEO artikel.',
        ]);
    }

    public function update(Request $request, $id)
    {
        $article = LandingArticle::findOrFail($id);

        $validated = $request->validate([
            'title'           => 'required|string|max:200',
            'slug'            => 'nullable|string|max:200|unique:landing_articles,slug,' . $id,
            'category'        => 'required|string|max:80',
            'excerpt'         => 'required|string|max:500',
            'content'         => 'required|string',
            'thumbnail'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'thumbnail_alt'   => 'nullable|string|max:200',
            'author_name'     => 'nullable|string|max:100',
            'published_at'    => 'nullable|date',
            'is_published'    => 'nullable|boolean',
            'is_featured'     => 'nullable|boolean',
            'sort_order'      => 'required|integer|min:0',
            'seo_title'       => 'nullable|string|max:200',
            'seo_description' => 'nullable|string|max:300',
            'canonical_url'   => 'nullable|url|max:255',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $thumbnailPath = $article->thumbnail_path;
        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath && Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('landing_articles', 'public');
        }

        $isPublished = $request->boolean('is_published');
        $publishedAt = $request->filled('published_at')
            ? $request->input('published_at')
            : ($isPublished && empty($article->published_at) ? now() : $article->published_at);

        $article->update([
            'title'           => $validated['title'],
            'slug'            => $slug,
            'category'        => $validated['category'],
            'excerpt'         => $validated['excerpt'],
            'content'         => $this->sanitizeHtml($validated['content']),
            'thumbnail_path'  => $thumbnailPath,
            'thumbnail_alt'   => $validated['thumbnail_alt'] ?? $validated['title'],
            'author_name'     => $validated['author_name'] ?? $article->author_name,
            'published_at'    => $publishedAt,
            'is_published'    => $isPublished,
            'is_featured'     => $request->boolean('is_featured'),
            'sort_order'      => (int) $validated['sort_order'],
            'seo_title'       => $validated['seo_title'] ?? ($validated['title'] . ' | TB Care'),
            'seo_description' => $validated['seo_description'] ?? $validated['excerpt'],
            'canonical_url'   => $validated['canonical_url'] ?? null,
            'updated_by'      => Auth::id(),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Artikel Edukasi CMS',
            'CMS Website',
            "Admin memperbarui artikel: {$article->title}"
        );

        return redirect()->route('cms.articles.index')->with('success', "Artikel '{$article->title}' berhasil diperbarui.");
    }

    public function togglePublish($id)
    {
        $article = LandingArticle::findOrFail($id);
        $article->is_published = !$article->is_published;

        if ($article->is_published && empty($article->published_at)) {
            $article->published_at = now();
        }

        $article->save();

        LandingPageService::clearCache();

        $statusText = $article->is_published ? 'dipublikasikan ke publik' : 'dijadikan draft (disembunyikan dari publik)';

        ActivityLog::log(
            'Ubah Status Publikasi Artikel CMS',
            'CMS Website',
            "Artikel '{$article->title}' {$statusText}."
        );

        return back()->with('success', "Status artikel '{$article->title}' berhasil diubah: {$statusText}.");
    }

    public function destroy($id)
    {
        $article = LandingArticle::findOrFail($id);
        $title   = $article->title;

        if ($article->thumbnail_path && Storage::disk('public')->exists($article->thumbnail_path)) {
            Storage::disk('public')->delete($article->thumbnail_path);
        }

        $article->delete();

        LandingPageService::clearCache();

        ActivityLog::log(
            'Hapus Artikel CMS',
            'CMS Website',
            "Menghapus artikel edukasi: {$title}"
        );

        return redirect()->route('cms.articles.index')->with('success', "Artikel '{$title}' berhasil dihapus.");
    }
}

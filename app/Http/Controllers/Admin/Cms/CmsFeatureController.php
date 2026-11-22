<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingFeature;
use App\Services\LandingPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsFeatureController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('q');
        $query   = LandingFeature::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $features = $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->paginate(15);

        return view('admin.cms.features.index', compact('features', 'keyword'))->with([
            'title'        => 'Kelola Fitur Unggulan',
            'pageTitle'    => 'Fitur Unggulan Platform TB Care',
            'pageSubtitle' => 'Kelola modul fitur aplikasi yang dipamerkan kepada masyarakat dan pengguna di Landing Page.',
        ]);
    }

    public function create()
    {
        $feature = new LandingFeature();
        $nextSortOrder = (LandingFeature::max('sort_order') ?? 0) + 10;

        return view('admin.cms.features.form', compact('feature', 'nextSortOrder'))->with([
            'isEdit'       => false,
            'title'        => 'Tambah Fitur Unggulan',
            'pageTitle'    => 'Tambah Fitur Unggulan Baru',
            'pageSubtitle' => 'Tambahkan kartu fitur baru yang menjelaskan keunggulan sistem TB Care.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'slug'        => 'nullable|string|max:150|unique:landing_features,slug',
            'description' => 'required|string|max:500',
            'icon'        => 'required|string|max:80',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'title.required'       => 'Judul fitur wajib diisi.',
            'description.required' => 'Deskripsi fitur wajib diisi.',
            'icon.required'        => 'Kelas icon FontAwesome wajib diisi (contoh: fas fa-pills).',
            'slug.unique'          => 'Slug fitur ini sudah digunakan oleh fitur lain.',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $feature = LandingFeature::create([
            'title'       => $validated['title'],
            'slug'        => $slug,
            'description' => $validated['description'],
            'icon'        => $validated['icon'],
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Tambah Fitur CMS',
            'CMS Website',
            "Menambahkan fitur unggulan: {$feature->title}"
        );

        return redirect()->route('cms.features.index')->with('success', "Fitur '{$feature->title}' berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $feature = LandingFeature::findOrFail($id);

        return view('admin.cms.features.form', compact('feature'))->with([
            'isEdit'       => true,
            'title'        => 'Edit Fitur: ' . $feature->title,
            'pageTitle'    => 'Edit Fitur Unggulan',
            'pageSubtitle' => 'Perbarui judul, ikon, urutan, atau deskripsi fitur.',
        ]);
    }

    public function update(Request $request, $id)
    {
        $feature = LandingFeature::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'slug'        => 'nullable|string|max:150|unique:landing_features,slug,' . $id,
            'description' => 'required|string|max:500',
            'icon'        => 'required|string|max:80',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'title.required'       => 'Judul fitur wajib diisi.',
            'description.required' => 'Deskripsi fitur wajib diisi.',
            'icon.required'        => 'Kelas icon FontAwesome wajib diisi.',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $feature->update([
            'title'       => $validated['title'],
            'slug'        => $slug,
            'description' => $validated['description'],
            'icon'        => $validated['icon'],
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active'),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Fitur CMS',
            'CMS Website',
            "Memperbarui fitur unggulan: {$feature->title}"
        );

        return redirect()->route('cms.features.index')->with('success', "Fitur '{$feature->title}' berhasil diperbarui.");
    }

    public function toggleActive($id)
    {
        $feature = LandingFeature::findOrFail($id);
        $feature->is_active = !$feature->is_active;
        $feature->save();

        LandingPageService::clearCache();

        $statusText = $feature->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            'Ubah Status Fitur CMS',
            'CMS Website',
            "Fitur '{$feature->title}' {$statusText}."
        );

        return back()->with('success', "Fitur '{$feature->title}' berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $feature = LandingFeature::findOrFail($id);
        $title   = $feature->title;
        $feature->delete();

        LandingPageService::clearCache();

        ActivityLog::log(
            'Hapus Fitur CMS',
            'CMS Website',
            "Menghapus fitur unggulan: {$title}"
        );

        return redirect()->route('cms.features.index')->with('success', "Fitur '{$title}' berhasil dihapus.");
    }
}

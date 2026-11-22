<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingBenefit;
use App\Services\LandingPageService;
use Illuminate\Http\Request;

class CmsBenefitController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $query    = LandingBenefit::query();

        if ($category && in_array($category, ['pasien', 'petugas'])) {
            $query->where('category', $category);
        }

        $benefits = $query->orderBy('category', 'asc')->orderBy('sort_order', 'asc')->paginate(15);

        return view('admin.cms.benefits.index', compact('benefits', 'category'))->with([
            'title'        => 'Kelola Manfaat Pengguna',
            'pageTitle'    => 'Penerima Manfaat Platform TB Care',
            'pageSubtitle' => 'Kelola poin-poin manfaat yang dirasakan pasien/keluarga dan petugas faskes/kader.',
        ]);
    }

    public function create()
    {
        $benefit = new LandingBenefit();
        $nextSortOrder = (LandingBenefit::max('sort_order') ?? 0) + 10;

        return view('admin.cms.benefits.form', compact('benefit', 'nextSortOrder'))->with([
            'isEdit'       => false,
            'title'        => 'Tambah Poin Manfaat',
            'pageTitle'    => 'Tambah Poin Manfaat Pengguna',
            'pageSubtitle' => 'Tambahkan poin keunggulan bagi Pasien atau Petugas Kesehatan.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category'    => 'required|in:pasien,petugas',
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:500',
            'icon'        => 'required|string|max:80',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'category.required'    => 'Kategori target pengguna wajib dipilih.',
            'title.required'       => 'Judul manfaat wajib diisi.',
            'description.required' => 'Deskripsi manfaat wajib diisi.',
            'icon.required'        => 'Ikon FontAwesome wajib diisi.',
        ]);

        $benefit = LandingBenefit::create([
            'category'    => $validated['category'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'icon'        => $validated['icon'],
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Tambah Manfaat CMS',
            'CMS Website',
            "Menambahkan poin manfaat ({$benefit->category}): {$benefit->title}"
        );

        return redirect()->route('cms.benefits.index')->with('success', "Poin manfaat '{$benefit->title}' berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $benefit = LandingBenefit::findOrFail($id);

        return view('admin.cms.benefits.form', compact('benefit'))->with([
            'isEdit'       => true,
            'title'        => 'Edit Manfaat: ' . $benefit->title,
            'pageTitle'    => 'Edit Poin Manfaat Pengguna',
            'pageSubtitle' => 'Perbarui kategori, judul, ikon, atau deskripsi manfaat.',
        ]);
    }

    public function update(Request $request, $id)
    {
        $benefit = LandingBenefit::findOrFail($id);

        $validated = $request->validate([
            'category'    => 'required|in:pasien,petugas',
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:500',
            'icon'        => 'required|string|max:80',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        $benefit->update([
            'category'    => $validated['category'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'icon'        => $validated['icon'],
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active'),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Manfaat CMS',
            'CMS Website',
            "Memperbarui poin manfaat ({$benefit->category}): {$benefit->title}"
        );

        return redirect()->route('cms.benefits.index')->with('success', "Poin manfaat '{$benefit->title}' berhasil diperbarui.");
    }

    public function toggleActive($id)
    {
        $benefit = LandingBenefit::findOrFail($id);
        $benefit->is_active = !$benefit->is_active;
        $benefit->save();

        LandingPageService::clearCache();

        $statusText = $benefit->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            'Ubah Status Manfaat CMS',
            'CMS Website',
            "Poin manfaat '{$benefit->title}' {$statusText}."
        );

        return back()->with('success', "Poin manfaat '{$benefit->title}' berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $benefit = LandingBenefit::findOrFail($id);
        $title   = $benefit->title;
        $benefit->delete();

        LandingPageService::clearCache();

        ActivityLog::log(
            'Hapus Manfaat CMS',
            'CMS Website',
            "Menghapus poin manfaat: {$title}"
        );

        return redirect()->route('cms.benefits.index')->with('success', "Poin manfaat '{$title}' berhasil dihapus.");
    }
}

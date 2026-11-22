<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingNavItem;
use App\Services\LandingPageService;
use Illuminate\Http\Request;

class CmsNavItemController extends Controller
{
    public function index()
    {
        $navItems = LandingNavItem::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        return view('admin.cms.nav_items.index', compact('navItems'))->with([
            'title'        => 'Kelola Menu Navigasi',
            'pageTitle'    => 'Menu Navigasi Landing Page',
            'pageSubtitle' => 'Kelola tautan menu pada header dan mobile drawer Landing Page TB Care.',
        ]);
    }

    public function create()
    {
        $item = new LandingNavItem();
        $nextSortOrder = (LandingNavItem::max('sort_order') ?? 0) + 10;

        return view('admin.cms.nav_items.form', compact('item', 'nextSortOrder'))->with([
            'isEdit'       => false,
            'title'        => 'Tambah Item Menu Navigasi',
            'pageTitle'    => 'Tambah Menu Navigasi Baru',
            'pageSubtitle' => 'Tambahkan tautan section atau tautan eksternal baru.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label'       => 'required|string|max:60',
            'url'         => 'required|string|max:200',
            'is_external' => 'nullable|boolean',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'label.required' => 'Label menu navigasi wajib diisi.',
            'url.required'   => 'URL tujuan wajib diisi (contoh: #beranda atau /unduh-android).',
        ]);

        $url = trim($validated['url']);
        if (str_starts_with(strtolower($url), 'javascript:') || str_starts_with(strtolower($url), 'data:')) {
            return back()->withInput()->withErrors(['url' => 'URL menu tidak boleh menggunakan protokol berbahaya.']);
        }

        $navItem = LandingNavItem::create([
            'label'       => $validated['label'],
            'url'         => $url,
            'is_external' => $request->boolean('is_external'),
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Tambah Menu Navigasi CMS',
            'CMS Website',
            "Menambahkan menu navigasi: {$navItem->label}"
        );

        return redirect()->route('cms.nav_items.index')->with('success', "Menu '{$navItem->label}' berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $item = LandingNavItem::findOrFail($id);

        return view('admin.cms.nav_items.form', compact('item'))->with([
            'isEdit'       => true,
            'title'        => 'Edit Menu: ' . $item->label,
            'pageTitle'    => 'Edit Menu Navigasi',
            'pageSubtitle' => 'Perbarui label, tautan tujuan, atau urutan tampil.',
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = LandingNavItem::findOrFail($id);

        $validated = $request->validate([
            'label'       => 'required|string|max:60',
            'url'         => 'required|string|max:200',
            'is_external' => 'nullable|boolean',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        $url = trim($validated['url']);
        if (str_starts_with(strtolower($url), 'javascript:') || str_starts_with(strtolower($url), 'data:')) {
            return back()->withInput()->withErrors(['url' => 'URL menu tidak boleh menggunakan protokol berbahaya.']);
        }

        $item->update([
            'label'       => $validated['label'],
            'url'         => $url,
            'is_external' => $request->boolean('is_external'),
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active'),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Menu Navigasi CMS',
            'CMS Website',
            "Memperbarui menu navigasi: {$item->label}"
        );

        return redirect()->route('cms.nav_items.index')->with('success', "Menu '{$item->label}' berhasil diperbarui.");
    }

    public function toggleActive($id)
    {
        $item = LandingNavItem::findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        LandingPageService::clearCache();

        $statusText = $item->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            'Ubah Status Menu Navigasi CMS',
            'CMS Website',
            "Menu '{$item->label}' {$statusText}."
        );

        return back()->with('success', "Menu '{$item->label}' berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $item  = LandingNavItem::findOrFail($id);
        $label = $item->label;
        $item->delete();

        LandingPageService::clearCache();

        ActivityLog::log(
            'Hapus Menu Navigasi CMS',
            'CMS Website',
            "Menghapus menu navigasi: {$label}"
        );

        return redirect()->route('cms.nav_items.index')->with('success', "Menu '{$label}' berhasil dihapus.");
    }
}

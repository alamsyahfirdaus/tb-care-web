<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingStep;
use App\Services\LandingPageService;
use Illuminate\Http\Request;

class CmsStepController extends Controller
{
    public function index()
    {
        $steps = LandingStep::orderBy('sort_order', 'asc')->orderBy('step_number', 'asc')->get();

        return view('admin.cms.steps.index', compact('steps'))->with([
            'title'        => 'Kelola Alur Kerja & Langkah',
            'pageTitle'    => 'Alur Perjalanan Pengobatan TB',
            'pageSubtitle' => 'Kelola tahapan interaktif pendampingan minum obat yang ditampilkan di section Bagaiamana TB Care Membantu.',
        ]);
    }

    public function create()
    {
        $step = new LandingStep();
        $nextStepNumber = (LandingStep::max('step_number') ?? 0) + 1;
        $nextSortOrder  = (LandingStep::max('sort_order') ?? 0) + 10;

        return view('admin.cms.steps.form', compact('step', 'nextStepNumber', 'nextSortOrder'))->with([
            'isEdit'       => false,
            'title'        => 'Tambah Langkah Alur Kerja',
            'pageTitle'    => 'Tambah Langkah Pengobatan Baru',
            'pageSubtitle' => 'Tambahkan langkah kerja baru dalam proses monitoring kepatuhan TB Care.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'step_number' => 'required|integer|min:1',
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:500',
            'icon'        => 'required|string|max:80',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'step_number.required' => 'Nomor langkah wajib diisi.',
            'title.required'       => 'Judul langkah wajib diisi.',
            'description.required' => 'Deskripsi langkah wajib diisi.',
            'icon.required'        => 'Ikon FontAwesome wajib diisi.',
        ]);

        $step = LandingStep::create([
            'step_number' => (int) $validated['step_number'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'icon'        => $validated['icon'],
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Tambah Langkah CMS',
            'CMS Website',
            "Menambahkan langkah alur pengobatan: {$step->title}"
        );

        return redirect()->route('cms.steps.index')->with('success', "Langkah '{$step->title}' berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $step = LandingStep::findOrFail($id);

        return view('admin.cms.steps.form', compact('step'))->with([
            'isEdit'       => true,
            'title'        => 'Edit Langkah: ' . $step->title,
            'pageTitle'    => 'Edit Langkah Alur Pengobatan',
            'pageSubtitle' => 'Perbarui nomor, judul, ikon, atau deskripsi langkah.',
        ]);
    }

    public function update(Request $request, $id)
    {
        $step = LandingStep::findOrFail($id);

        $validated = $request->validate([
            'step_number' => 'required|integer|min:1',
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:500',
            'icon'        => 'required|string|max:80',
            'sort_order'  => 'required|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        $step->update([
            'step_number' => (int) $validated['step_number'],
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'icon'        => $validated['icon'],
            'sort_order'  => (int) $validated['sort_order'],
            'is_active'   => $request->boolean('is_active'),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui Langkah CMS',
            'CMS Website',
            "Memperbarui langkah alur pengobatan: {$step->title}"
        );

        return redirect()->route('cms.steps.index')->with('success', "Langkah '{$step->title}' berhasil diperbarui.");
    }

    public function toggleActive($id)
    {
        $step = LandingStep::findOrFail($id);
        $step->is_active = !$step->is_active;
        $step->save();

        LandingPageService::clearCache();

        $statusText = $step->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            'Ubah Status Langkah CMS',
            'CMS Website',
            "Langkah '{$step->title}' {$statusText}."
        );

        return back()->with('success', "Langkah '{$step->title}' berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $step  = LandingStep::findOrFail($id);
        $title = $step->title;
        $step->delete();

        LandingPageService::clearCache();

        ActivityLog::log(
            'Hapus Langkah CMS',
            'CMS Website',
            "Menghapus langkah alur pengobatan: {$title}"
        );

        return redirect()->route('cms.steps.index')->with('success', "Langkah '{$title}' berhasil dihapus.");
    }
}

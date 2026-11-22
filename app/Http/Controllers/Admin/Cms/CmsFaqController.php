<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LandingFaq;
use App\Services\LandingPageService;
use Illuminate\Http\Request;

class CmsFaqController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('q');
        $query   = LandingFaq::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('question', 'like', "%{$keyword}%")
                  ->orWhere('answer', 'like', "%{$keyword}%");
            });
        }

        $faqs = $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->paginate(15);

        return view('admin.cms.faqs.index', compact('faqs', 'keyword'))->with([
            'title'        => 'Kelola FAQ (Tanya Jawab)',
            'pageTitle'    => 'Pertanyaan yang Sering Diajukan (FAQ)',
            'pageSubtitle' => 'Kelola daftar pertanyaan medis dan teknis penggunaan aplikasi beserta jawaban resminya.',
        ]);
    }

    public function create()
    {
        $faq = new LandingFaq();
        $nextSortOrder = (LandingFaq::max('sort_order') ?? 0) + 10;

        return view('admin.cms.faqs.form', compact('faq', 'nextSortOrder'))->with([
            'isEdit'       => false,
            'title'        => 'Tambah Pertanyaan FAQ',
            'pageTitle'    => 'Tambah FAQ Baru',
            'pageSubtitle' => 'Tambahkan pertanyaan dan jawaban edukatif seputar Tuberkulosis.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question'   => 'required|string|max:300',
            'answer'     => 'required|string',
            'sort_order' => 'required|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ], [
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'answer.required'   => 'Jawaban FAQ wajib diisi.',
        ]);

        $faq = LandingFaq::create([
            'question'   => $validated['question'],
            'answer'     => $validated['answer'],
            'sort_order' => (int) $validated['sort_order'],
            'is_active'  => $request->boolean('is_active', true),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Tambah FAQ CMS',
            'CMS Website',
            "Menambahkan FAQ: {$faq->question}"
        );

        return redirect()->route('cms.faqs.index')->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $faq = LandingFaq::findOrFail($id);

        return view('admin.cms.faqs.form', compact('faq'))->with([
            'isEdit'       => true,
            'title'        => 'Edit FAQ: ' . Str::limit($faq->question, 40),
            'pageTitle'    => 'Edit FAQ',
            'pageSubtitle' => 'Perbarui teks pertanyaan, jawaban, atau urutan tampil.',
        ]);
    }

    public function update(Request $request, $id)
    {
        $faq = LandingFaq::findOrFail($id);

        $validated = $request->validate([
            'question'   => 'required|string|max:300',
            'answer'     => 'required|string',
            'sort_order' => 'required|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        $faq->update([
            'question'   => $validated['question'],
            'answer'     => $validated['answer'],
            'sort_order' => (int) $validated['sort_order'],
            'is_active'  => $request->boolean('is_active'),
        ]);

        LandingPageService::clearCache();

        ActivityLog::log(
            'Perbarui FAQ CMS',
            'CMS Website',
            "Memperbarui FAQ: {$faq->question}"
        );

        return redirect()->route('cms.faqs.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function toggleActive($id)
    {
        $faq = LandingFaq::findOrFail($id);
        $faq->is_active = !$faq->is_active;
        $faq->save();

        LandingPageService::clearCache();

        $statusText = $faq->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            'Ubah Status FAQ CMS',
            'CMS Website',
            "FAQ '{$faq->question}' {$statusText}."
        );

        return back()->with('success', "FAQ berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $faq   = LandingFaq::findOrFail($id);
        $qText = $faq->question;
        $faq->delete();

        LandingPageService::clearCache();

        ActivityLog::log(
            'Hapus FAQ CMS',
            'CMS Website',
            "Menghapus FAQ: {$qText}"
        );

        return redirect()->route('cms.faqs.index')->with('success', 'FAQ berhasil dihapus.');
    }
}

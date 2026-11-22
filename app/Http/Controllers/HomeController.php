<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function portal()
    {
        return view('portal');
    }

    public function privacyPolicy()
    {
        return view('privacy-policy');
    }

    public function accountDeletion()
    {
        return view('account-deletion');
    }

    public function submitAccountDeletionRequest(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'identifier' => 'required|string|min:4|max:50',
            'reason'     => 'nullable|string|max:500',
        ], [
            'identifier.required' => 'NIK, Username, atau Nomor Telepon terdaftar wajib diisi.',
            'identifier.min'      => 'Identitas minimal 4 karakter.',
        ]);

        \App\Models\ActivityLog::log(
            'Permohonan Hapus Akun Web',
            'Akun',
            "Pengguna mengajukan permohonan penghapusan akun via portal web untuk identitas: {$validated['identifier']}."
        );

        return redirect()->route('account-deletion')->with('success', 'Permohonan penghapusan akun Anda telah diterima. Tim verifikasi pengelola TB Care UMTAS akan memproses penonaktifan dan penghapusan data pribadi Anda dalam 1-3 hari kerja.');
    }
}

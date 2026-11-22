@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Tentang TB Care</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('cms.about.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card card-outline card-info shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-info-circle text-info mr-2"></i>Narasi Profil & Tentang Platform
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Badge Section</label>
                            <input type="text" name="about_badge" class="form-control"
                                   placeholder="Contoh: Tentang Platform"
                                   value="{{ old('about_badge', $settings['about_badge'] ?? 'Tentang Platform') }}">
                        </div>
                        <div class="col-md-8 form-group">
                            <label class="font-weight-bold">Judul Section <span class="text-danger">*</span></label>
                            <input type="text" name="about_title" class="form-control @error('about_title') is-invalid @enderror"
                                   placeholder="Contoh: Mengenal TB Care"
                                   value="{{ old('about_title', $settings['about_title'] ?? 'Mengenal TB Care') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Paragraf Pengantar (Lead Paragraph) <span class="text-danger">*</span></label>
                        <textarea name="about_lead" class="form-control @error('about_lead') is-invalid @enderror"
                                  rows="3" required>{{ old('about_lead', $settings['about_lead'] ?? '') }}</textarea>
                        <small class="text-muted">Paragraf awal berukuran font lebih besar yang merangkum inisiatif UMTAS.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Paragraf Penjelas 1 (Fokus Pentingnya Menuntaskan OAT)</label>
                        <textarea name="about_desc_1" class="form-control" rows="3">{{ old('about_desc_1', $settings['about_desc_1'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Paragraf Penjelas 2 (Fokus Inovasi Komunikasi & Pengawasan Humanis)</label>
                        <textarea name="about_desc_2" class="form-control" rows="3">{{ old('about_desc_2', $settings['about_desc_2'] ?? '') }}</textarea>
                    </div>

                    <hr class="my-3">
                    <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-clipboard-check mr-1 text-primary"></i> Poin Catatan Peran Pengguna</h5>

                    <div class="form-group">
                        <label class="font-weight-bold">Catatan Peran: Bagi Pasien</label>
                        <textarea name="about_patient_note" class="form-control" rows="2">{{ old('about_patient_note', $settings['about_patient_note'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Catatan Peran: Bagi Petugas Kesehatan & Kader</label>
                        <textarea name="about_officer_note" class="form-control" rows="2">{{ old('about_officer_note', $settings['about_officer_note'] ?? '') }}</textarea>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <button type="submit" class="btn btn-info font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Narasi Tentang Platform
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Kolom Kanan: Penjelasan -->
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-lightbulb text-warning mr-2"></i>Panduan Editorial
                </h3>
            </div>
            <div class="card-body text-sm text-muted">
                <p>
                    Bagian <strong>Tentang TB Care</strong> bertujuan membangun reputasi akademik dan kepercayaan publik bahwa platform ini dikembangkan secara serius oleh civitas akademika Universitas Muhammadiyah Tasikmalaya (UMTAS).
                </p>
                <p class="mb-0">
                    Hindari penggunaan istilah medis yang terlalu rumit dan utamakan bahasa yang mengedukasi serta memberi semangat bagi pasien yang sedang menjalani pengobatan 6 bulan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

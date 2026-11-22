@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">CTA & Unduhan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('cms.cta_footer.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Section 1: Final Call To Action (Sebelum Footer) -->
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-bullhorn text-primary mr-2"></i>Final Call-To-Action (CTA Penutup)
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Ajakan CTA <span class="text-danger">*</span></label>
                        <textarea name="cta_title" class="form-control @error('cta_title') is-invalid @enderror"
                                  rows="2" required>{{ old('cta_title', $settings['cta_title'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Ajakan CTA <span class="text-danger">*</span></label>
                        <textarea name="cta_desc" class="form-control @error('cta_desc') is-invalid @enderror"
                                  rows="3" required>{{ old('cta_desc', $settings['cta_desc'] ?? '') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Label Tombol Masuk Sistem</label>
                            <input type="text" name="cta_primary_label" class="form-control"
                                   value="{{ old('cta_primary_label', $settings['cta_primary_label'] ?? 'Masuk ke TB Care') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Label Tombol Unduh APK</label>
                            <input type="text" name="cta_download_label" class="form-control"
                                   value="{{ old('cta_download_label', $settings['cta_download_label'] ?? 'Unduh Aplikasi Android (APK)') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Headline & Teks Section Unduh Android -->
            <div class="card card-outline card-teal shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fab fa-android text-teal mr-2"></i>Section Khusus Unduh Aplikasi Android
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Headline Bagian Unduhan <span class="text-danger">*</span></label>
                        <input type="text" name="download_headline" class="form-control @error('download_headline') is-invalid @enderror"
                               value="{{ old('download_headline', $settings['download_headline'] ?? 'Akses TB Care Melalui Aplikasi Android') }}" required>
                        <small class="text-muted">Judul utama section unduhan APK di Landing Page.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Bagian Unduhan <span class="text-danger">*</span></label>
                        <textarea name="download_desc" class="form-control @error('download_desc') is-invalid @enderror"
                                  rows="3" required>{{ old('download_desc', $settings['download_desc'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Label Tombol Unduh Utama</label>
                        <input type="text" name="download_cta_label" class="form-control"
                               value="{{ old('download_cta_label', $settings['download_cta_label'] ?? 'Download Aplikasi Android') }}">
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Teks CTA & Unduhan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Kolom Kanan: Info -->
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-mobile-alt text-teal mr-2"></i>Distribusi Berkas APK
                </h3>
            </div>
            <div class="card-body text-sm">
                <p class="text-muted">
                    Halaman ini hanya mengatur <strong>teks presentasi</strong> ajakan unduhan di Landing Page.
                </p>
                <p class="text-muted">
                    Untuk mengunggah berkas binary APK baru, memperbarui nomor versi, atau mengganti tautan rilis aktif, gunakan modul <strong>Manajemen Versi TB Care Mobile</strong>.
                </p>
                <a href="{{ route('app-versions.index') }}" class="btn btn-outline-teal btn-block font-weight-bold">
                    <i class="fab fa-android mr-1"></i> Buka Manajemen Rilis APK
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

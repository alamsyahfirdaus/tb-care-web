@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Identitas & Kontak</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('cms.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Card 1: Identitas Produk & Branding -->
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-id-badge text-primary mr-2"></i>Identitas Produk & Branding
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Nama Aplikasi / Website <span class="text-danger">*</span></label>
                            <input type="text" name="app_name" class="form-control @error('app_name') is-invalid @enderror"
                                   value="{{ old('app_name', $settings['app_name'] ?? 'TB Care') }}" required>
                            <small class="text-muted">Ditampilkan di header, judul halaman, dan meta SEO.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Tagline Singkat</label>
                            <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror"
                                   value="{{ old('tagline', $settings['tagline'] ?? 'Universitas Muhammadiyah Tasikmalaya') }}">
                            <small class="text-muted">Sub-teks kecil yang mendampingi logo brand.</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Singkat Platform</label>
                        <textarea name="short_description" class="form-control" rows="3">{{ old('short_description', $settings['short_description'] ?? '') }}</textarea>
                        <small class="text-muted">Deskripsi ringkas yang muncul pada meta tag Google dan footer website.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">URL Website Resmi</label>
                        <input type="url" name="website_url" class="form-control @error('website_url') is-invalid @enderror"
                               value="{{ old('website_url', $settings['website_url'] ?? 'https://tbcare.umtas.ac.id') }}">
                        <small class="text-muted">URL kanonis sistem.</small>
                    </div>
                </div>
            </div>

            <!-- Card 2: Kontak Resmi & Alamat -->
            <div class="card card-outline card-info shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-address-book text-info mr-2"></i>Kontak Resmi & Alamat
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Nomor WhatsApp Resmi (Tanpa tanda +)</label>
                            <input type="text" name="contact_phone" class="form-control"
                                   placeholder="Contoh: 62893829624"
                                   value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                            <small class="text-muted">Digunakan untuk tombol konsultasi dan bantuan WhatsApp pengunjung.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Email Resmi Pengelola</label>
                            <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror"
                                   placeholder="Contoh: tbcare@umtas.ac.id"
                                   value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Alamat Lengkap Instansi</label>
                        <textarea name="contact_address" class="form-control" rows="2">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Teks Hak Cipta (Copyright)</label>
                        <input type="text" name="copyright_text" class="form-control"
                               value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}">
                        <small class="text-muted">Ditampilkan pada baris paling bawah footer.</small>
                    </div>
                </div>
            </div>

            <!-- Card 3: Optimasi SEO & Analytics -->
            <div class="card card-outline card-secondary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-search text-secondary mr-2"></i>Optimasi Mesin Pencari (SEO) & Analytics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="font-weight-bold mb-0">Meta Title Halaman Utama</label>
                            <small class="text-muted">50–60 karakter disarankan</small>
                        </div>
                        <input type="text" name="meta_title" class="form-control"
                               placeholder="TB Care | Pendamping Pengobatan Tuberkulosis Terintegrasi — UMTAS"
                               value="{{ old('meta_title', $settings['meta_title'] ?? '') }}">
                        <small class="text-muted">Judul spesifik yang dibaca oleh bot Google dan mesin pencari.</small>
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="font-weight-bold mb-0">Meta Description Halaman Utama</label>
                            <small class="text-muted">140–160 karakter disarankan</small>
                        </div>
                        <textarea name="meta_description" class="form-control" rows="3"
                                  placeholder="Deskripsi rangkuman website untuk cuplikan Google...">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control"
                               placeholder="TB Care, Tuberkulosis, TBC, UMTAS, Pengobatan OAT, Kepatuhan Minum Obat"
                               value="{{ old('meta_keywords', $settings['meta_keywords'] ?? '') }}">
                        <small class="text-muted">Pisahkan setiap kata kunci dengan tanda koma.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Canonical URL Resmi</label>
                            <input type="url" name="canonical_url" class="form-control @error('canonical_url') is-invalid @enderror"
                                   placeholder="https://tbcare.umtas.ac.id"
                                   value="{{ old('canonical_url', $settings['canonical_url'] ?? 'https://tbcare.umtas.ac.id') }}">
                            <small class="text-muted">Mencegah duplikasi URL pada indeks mesin pencari.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Google Analytics ID / GTM (Opsional)</label>
                            <input type="text" name="google_analytics_id" class="form-control"
                                   placeholder="Contoh: G-XXXXXXXXXX"
                                   value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}">
                            <small class="text-muted">Hanya mengumpulkan metrik agregat kunjungan tanpa data medis/pasien.</small>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">Gambar Pratinjau Sosial (Open Graph / Twitter Card)</label>
                        <div class="custom-file mb-2">
                            <input type="file" name="og_image" class="custom-file-input @error('og_image') is-invalid @enderror" id="ogImageInput" accept="image/png,image/jpeg,image/webp">
                            <label class="custom-file-label" for="ogImageInput">Pilih foto (Maks 2 MB)</label>
                        </div>
                        @if(!empty($settings['og_image_url']))
                            <div class="d-flex align-items-center mt-2">
                                <span class="text-xs text-muted mr-2">Gambar saat ini:</span>
                                <a href="{{ asset('storage/' . $settings['og_image_url']) }}" target="_blank" class="badge badge-info">
                                    <i class="fas fa-external-link-alt mr-1"></i> Lihat Gambar OG
                                </a>
                            </div>
                        @else
                            <small class="text-muted">Default menggunakan logo resmi TB Care (<code>assets/img/tbcare.png</code>).</small>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Kolom Kanan: Panduan & Pratinjau Teks -->
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-info-circle text-primary mr-2"></i>Informasi & Bantuan
                </h3>
            </div>
            <div class="card-body text-sm">
                <p class="text-muted">
                    Pengaturan pada halaman ini mengontrol informasi dasar platform yang tampil pada <strong>Navbar</strong>, <strong>Footer</strong>, dan <strong>Metadata SEO</strong> Landing Page TB Care.
                </p>
                <div class="callout callout-info py-2">
                    <h6 class="font-weight-bold mb-1">Nomor WhatsApp</h6>
                    <p class="text-xs mb-0">Format nomor internasional diawali dengan kode negara tanpa simbol +, contoh: <code>6281234567890</code>.</p>
                </div>
                <div class="callout callout-success py-2">
                    <h6 class="font-weight-bold mb-1">Sinkronisasi Instan</h6>
                    <p class="text-xs mb-0">Setelah disimpan, cache sistem langsung diperbarui otomatis sehingga pengunjung web langsung melihat perubahan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

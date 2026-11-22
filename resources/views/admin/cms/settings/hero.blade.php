@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Hero Section</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-7">
        <form action="{{ route('cms.hero.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-bullhorn text-success mr-2"></i>Teks & Konten Hero Section
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Badge Teks Atas (Badge Pill)</label>
                        <input type="text" name="hero_badge" id="heroBadgeInput" class="form-control"
                               placeholder="Contoh: Inisiatif Kesehatan Digital — UMTAS Tasikmalaya"
                               value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}">
                        <small class="text-muted">Label kecil berbentuk pil di atas judul utama.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Judul Utama (Hero Headline) <span class="text-danger">*</span></label>
                        <textarea name="hero_title" id="heroTitleInput" class="form-control @error('hero_title') is-invalid @enderror"
                                  rows="2" required>{{ old('hero_title', $settings['hero_title'] ?? '') }}</textarea>
                        <small class="text-muted">Gunakan kalimat lugas, kredibel, dan berfokus pada manfaat pemantauan pengobatan TB.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Subjudul Penjelas (Hero Subtitle) <span class="text-danger">*</span></label>
                        <textarea name="hero_subtitle" id="heroSubtitleInput" class="form-control @error('hero_subtitle') is-invalid @enderror"
                                  rows="3" required>{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                        <small class="text-muted">Penjelasan singkat 2-3 baris mengenai peran TB Care.</small>
                    </div>

                    <hr class="my-3">
                    <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-mouse-pointer mr-1 text-primary"></i> Tombol Aksi (Call To Action)</h5>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Label Tombol Utama</label>
                            <input type="text" name="hero_primary_cta" class="form-control"
                                   placeholder="Contoh: Masuk ke TB Care"
                                   value="{{ old('hero_primary_cta', $settings['hero_primary_cta'] ?? 'Masuk ke TB Care') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Tautan Tombol Utama (Opsional)</label>
                            <input type="text" name="hero_primary_url" class="form-control"
                                   placeholder="Kosongkan untuk otomatis ke rute /login"
                                   value="{{ old('hero_primary_url', $settings['hero_primary_url'] ?? '') }}">
                            <small class="text-muted">Jika dikosongkan, tombol otomatis mengarah ke halaman login sistem.</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Label Tombol Sekunder</label>
                            <input type="text" name="hero_secondary_cta" class="form-control"
                                   placeholder="Contoh: Pelajari TB Care"
                                   value="{{ old('hero_secondary_cta', $settings['hero_secondary_cta'] ?? 'Pelajari TB Care') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Tautan Tombol Sekunder</label>
                            <input type="text" name="hero_secondary_url" class="form-control"
                                   placeholder="Contoh: #tentang"
                                   value="{{ old('hero_secondary_url', $settings['hero_secondary_url'] ?? '#tentang') }}">
                            <small class="text-muted">Gunakan anchor ID (contoh: <code>#tentang</code>) untuk scroll halus.</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-right">
                    <button type="submit" class="btn btn-success font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan Hero
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Kolom Kanan: Live Visual Preview Card -->
    <div class="col-lg-5">
        <div class="card shadow-sm sticky-top" style="top: 80px;">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-desktop mr-2 text-primary"></i>Pratinjau Visual Hero
                </h3>
                <span class="badge badge-info">Realtime Preview</span>
            </div>
            <div class="card-body p-4" style="background: linear-gradient(180deg, #f0f7fc 0%, #ffffff 100%); border-radius: 0 0 0.5rem 0.5rem;">
                <!-- Badge Pill -->
                <div class="mb-3">
                    <span class="badge badge-pill badge-primary px-3 py-2 text-xs font-weight-bold" id="previewBadge">
                        {{ $settings['hero_badge'] ?? 'Inisiatif Kesehatan Digital — UMTAS Tasikmalaya' }}
                    </span>
                </div>
                <!-- Headline -->
                <h3 class="font-weight-bold text-dark mb-3" style="line-height: 1.3;" id="previewTitle">
                    {{ $settings['hero_title'] ?? 'Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.' }}
                </h3>
                <!-- Subtitle -->
                <p class="text-muted text-sm mb-4" id="previewSubtitle">
                    {{ $settings['hero_subtitle'] ?? 'TB Care membantu pasien, keluarga, dan petugas kesehatan dalam mendukung proses pengobatan Tuberkulosis melalui informasi, pemantauan, dan pendampingan yang terintegrasi.' }}
                </p>
                <!-- Buttons Mock -->
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold mr-2 shadow-sm" disabled>
                        <i class="fas fa-sign-in-alt mr-1"></i> {{ $settings['hero_primary_cta'] ?? 'Masuk ke TB Care' }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm font-weight-bold" disabled>
                        <i class="fas fa-info-circle mr-1"></i> {{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const badgeInput = document.getElementById('heroBadgeInput');
        const titleInput = document.getElementById('heroTitleInput');
        const subInput   = document.getElementById('heroSubtitleInput');

        const previewBadge = document.getElementById('previewBadge');
        const previewTitle = document.getElementById('previewTitle');
        const previewSub   = document.getElementById('previewSubtitle');

        if (badgeInput && previewBadge) {
            badgeInput.addEventListener('input', () => {
                previewBadge.textContent = badgeInput.value || 'Badge Teks';
            });
        }
        if (titleInput && previewTitle) {
            titleInput.addEventListener('input', () => {
                previewTitle.textContent = titleInput.value || 'Judul Utama Hero';
            });
        }
        if (subInput && previewSub) {
            subInput.addEventListener('input', () => {
                previewSub.textContent = subInput.value || 'Subjudul penjelas hero...';
            });
        }
    });
</script>
@endpush

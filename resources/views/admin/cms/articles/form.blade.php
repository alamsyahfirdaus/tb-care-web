@extends('admin.layouts.app')

@push('styles')
    <!-- Summernote Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-bs4.min.css') }}">
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.articles.index') }}">Artikel Edukasi</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit Artikel' : 'Tulis Artikel' }}</li>
@endsection

@section('content')
<form action="{{ $isEdit ? route('cms.articles.update', $article->id) : route('cms.articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row">
        <!-- Kolom Kiri: Konten Utama -->
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-{{ $isEdit ? 'edit' : 'pen-nib' }} text-primary mr-2"></i>{{ $pageTitle }}
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Judul Artikel -->
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Artikel <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="articleTitle" class="form-control form-control-lg font-weight-bold @error('title') is-invalid @enderror"
                               placeholder="Masukkan judul artikel edukasi kesehatan TB..."
                               value="{{ old('title', $article->title) }}" required>
                    </div>

                    <!-- Slug URL -->
                    <div class="form-group">
                        <label class="font-weight-bold">Slug URL (Permalink) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light text-muted text-xs">/edukasi/</span>
                            </div>
                            <input type="text" name="slug" id="articleSlug" class="form-control @error('slug') is-invalid @enderror"
                                   placeholder="otomatis-dari-judul"
                                   value="{{ old('slug', $article->slug) }}">
                        </div>
                        <small class="text-muted">Slug unik yang menjadi alamat URL artikel di portal publik.</small>
                    </div>

                    <!-- Ringkasan / Excerpt -->
                    <div class="form-group">
                        <label class="font-weight-bold">Ringkasan Singkat (Excerpt) <span class="text-danger">*</span></label>
                        <textarea name="excerpt" class="form-control @error('excerpt') is-invalid @enderror"
                                  rows="3" placeholder="Tuliskan 1-2 kalimat ringkasan penting untuk kartu artikel..." required>{{ old('excerpt', $article->excerpt) }}</textarea>
                    </div>

                    <!-- Konten Lengkap (Summernote Editor) -->
                    <div class="form-group">
                        <label class="font-weight-bold">Konten Lengkap Artikel <span class="text-danger">*</span></label>
                        <textarea name="content" id="summernoteEditor" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Card SEO & Meta -->
            <div class="card card-outline card-secondary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-search text-secondary mr-2"></i>Optimasi Mesin Pencari (SEO)
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="font-weight-bold mb-0">SEO Title</label>
                            <small class="text-muted"><span id="seoTitleCount">0</span> / 60 karakter disarankan</small>
                        </div>
                        <input type="text" name="seo_title" id="seoTitleInput" class="form-control"
                               placeholder="Judul untuk hasil pencarian Google"
                               value="{{ old('seo_title', $article->seo_title) }}">
                        <small class="text-muted">Biarkan kosong jika ingin menggunakan judul artikel default.</small>
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="font-weight-bold mb-0">SEO Description</label>
                            <small class="text-muted"><span id="seoDescCount">0</span> / 160 karakter disarankan</small>
                        </div>
                        <textarea name="seo_description" id="seoDescInput" class="form-control" rows="2"
                                  placeholder="Deskripsi cuplikan Google...">{{ old('seo_description', $article->seo_description) }}</textarea>
                        <small class="text-muted">Biarkan kosong jika ingin menggunakan ringkasan singkat artikel.</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Canonical URL Override (Opsional)</label>
                        <input type="url" name="canonical_url" id="canonicalInput" class="form-control @error('canonical_url') is-invalid @enderror"
                               placeholder="https://tbcare.umtas.ac.id/edukasi/{{ $article->slug ?? 'slug-artikel' }}"
                               value="{{ old('canonical_url', $article->canonical_url) }}">
                        <small class="text-muted">Kosongkan untuk menggunakan URL kanonis otomatis sistem.</small>
                    </div>

                    <!-- Pratinjau Snippet Google Search -->
                    <div class="p-3 bg-light rounded border mt-3">
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-2">
                            <i class="fab fa-google mr-1 text-primary"></i> Pratinjau Cuplikan Hasil Pencarian Google
                        </div>
                        <div class="text-primary font-weight-bold text-truncate" id="googlePreviewTitle" style="font-size: 1.05rem;">
                            {{ $article->seo_title ?: ($article->title ?: 'Judul Artikel Edukasi') }} | TB Care
                        </div>
                        <div class="text-success text-xs text-truncate mb-1" id="googlePreviewUrl">
                            {{ url('/edukasi/' . ($article->slug ?: 'judul-artikel')) }}
                        </div>
                        <div class="text-muted text-sm" id="googlePreviewDesc" style="line-height: 1.4;">
                            {{ Str::limit($article->seo_description ?: ($article->excerpt ?: 'Deskripsi materi edukasi kesehatan Tuberkulosis terpercaya dari tim medis TB Care UMTAS...'), 160) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pengaturan Penerbitan & Media -->
        <div class="col-lg-4">
            <!-- Status & Publikasi -->
            <div class="card card-outline card-info shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-paper-plane text-info mr-2"></i>Penerbitan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Status Artikel <span class="text-danger">*</span></label>
                        <select name="is_published" class="form-control">
                            <option value="1" {{ old('is_published', $article->is_published ?? true) ? 'selected' : '' }}>
                                Terbitkan (Published)
                            </option>
                            <option value="0" {{ !old('is_published', $article->is_published ?? true) ? 'selected' : '' }}>
                                Simpan sebagai Draft
                            </option>
                        </select>
                        <small class="text-muted">Artikel draft tidak akan terlihat di portal publik.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Jadwal Tanggal Terbit</label>
                        <input type="datetime-local" name="published_at" class="form-control"
                               value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
                        <small class="text-muted">Jika di masa depan, artikel baru tayang saat waktu tiba.</small>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_featured" class="custom-control-input" id="isFeaturedCheck" value="1"
                                   {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark" for="isFeaturedCheck">
                                <i class="fas fa-star text-warning mr-1"></i> Tandai Artikel Unggulan
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Urutan Tampil (Sort Order)</label>
                        <input type="number" name="sort_order" class="form-control"
                               value="{{ old('sort_order', $article->sort_order ?? ($nextSortOrder ?? 10)) }}" min="0">
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('cms.articles.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold btn-sm px-3">
                        <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Artikel' : 'Publikasikan' }}
                    </button>
                </div>
            </div>

            <!-- Kategori & Penulis -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-tag text-primary mr-2"></i>Kategori & Penulis
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Kategori Artikel <span class="text-danger">*</span></label>
                        <input type="text" name="category" list="categoryList" class="form-control @error('category') is-invalid @enderror"
                               placeholder="Pilih atau ketik kategori..."
                               value="{{ old('category', $article->category ?? 'Pengetahuan Dasar') }}" required>
                        <datalist id="categoryList">
                            <option value="Pengetahuan Dasar">
                            <option value="Gejala & Deteksi">
                            <option value="Pengobatan OAT">
                            <option value="Kepatuhan">
                            <option value="Nutrisi & Gaya Hidup">
                            <option value="Mitos & Fakta">
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Nama Penulis / Atribusi Medis</label>
                        <input type="text" name="author_name" class="form-control"
                               placeholder="Contoh: dr. Spesialis Paru — Mitra UMTAS"
                               value="{{ old('author_name', $article->author_name ?? 'Tim Medis TB Care UMTAS') }}">
                    </div>
                </div>
            </div>

            <!-- Thumbnail Gambar -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-image text-success mr-2"></i>Thumbnail Artikel
                    </h3>
                </div>
                <div class="card-body">
                    @if($article->thumbnail_url)
                        <div class="text-center mb-3">
                            <img src="{{ $article->thumbnail_url }}" alt="Thumbnail Saat Ini" id="thumbnailPreview"
                                 class="img-fluid rounded border" style="max-height: 180px; object-fit: cover;">
                            <small class="d-block text-muted mt-1">Gambar saat ini</small>
                        </div>
                    @else
                        <div class="text-center mb-3 p-3 bg-light rounded border" id="thumbnailPlaceholder">
                            <i class="fas fa-image fa-3x text-muted mb-2 d-block"></i>
                            <span class="text-xs text-muted">Belum ada thumbnail. Gambar default akan digunakan.</span>
                        </div>
                        <img id="thumbnailPreview" class="img-fluid rounded border mb-3 d-none" style="max-height: 180px; object-fit: cover;">
                    @endif

                    <div class="custom-file mb-2">
                        <input type="file" name="thumbnail" class="custom-file-input @error('thumbnail') is-invalid @enderror"
                               id="thumbnailInput" accept="image/jpeg,image/png,image/webp">
                        <label class="custom-file-label" for="thumbnailInput">Pilih gambar baru...</label>
                    </div>
                    <small class="text-muted d-block">Format: JPG, PNG, WebP. Maksimal 3 MB.</small>

                    <div class="form-group mt-3 mb-0">
                        <label class="font-weight-bold text-xs">Teks Alternatif Gambar (Alt Text)</label>
                        <input type="text" name="thumbnail_alt" class="form-control form-control-sm"
                               placeholder="Deskripsi gambar untuk aksesibilitas"
                               value="{{ old('thumbnail_alt', $article->thumbnail_alt) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<!-- Summernote Bootstrap 4 JS -->
<script src="{{ asset('assets/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Summernote
        $('#summernoteEditor').summernote({
            placeholder: 'Tuliskan isi lengkap artikel edukasi di sini...',
            tabsize: 2,
            height: 350,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Auto-slug dari judul artikel
        const titleInput = document.getElementById('articleTitle');
        const slugInput  = document.getElementById('articleSlug');

        if (titleInput && slugInput) {
            titleInput.addEventListener('input', function() {
                // Hanya generate slug otomatis jika belum diedit manual atau saat mode create
                @if(!$isEdit)
                    slugInput.value = titleInput.value
                        .toLowerCase()
                        .trim()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/[\s_-]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                @endif
            });
        }

        // Live Thumbnail Preview
        const thumbInput = document.getElementById('thumbnailInput');
        const thumbPrev  = document.getElementById('thumbnailPreview');
        const thumbHold  = document.getElementById('thumbnailPlaceholder');

        if (thumbInput && thumbPrev) {
            thumbInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        thumbPrev.src = evt.target.result;
                        thumbPrev.classList.remove('d-none');
                        if (thumbHold) thumbHold.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);

                    // Update label nama file
                    const label = document.querySelector('.custom-file-label');
                    if (label) label.textContent = file.name;
                }
            });
        }

        // Live Google Preview & Character Counters
        const seoTitleInput   = document.getElementById('seoTitleInput');
        const seoDescInput    = document.getElementById('seoDescInput');
        const seoTitleCount   = document.getElementById('seoTitleCount');
        const seoDescCount    = document.getElementById('seoDescCount');
        const googleTitle     = document.getElementById('googlePreviewTitle');
        const googleDesc      = document.getElementById('googlePreviewDesc');
        const googleUrl       = document.getElementById('googlePreviewUrl');

        function updateSeoPreview() {
            const currentTitle = (seoTitleInput && seoTitleInput.value.trim()) || (titleInput && titleInput.value.trim()) || 'Judul Artikel Edukasi';
            const currentDesc  = (seoDescInput && seoDescInput.value.trim()) || 'Deskripsi materi edukasi kesehatan Tuberkulosis terpercaya dari tim medis TB Care UMTAS...';
            const currentSlug  = (slugInput && slugInput.value.trim()) || 'judul-artikel';

            if (seoTitleCount && seoTitleInput) seoTitleCount.textContent = seoTitleInput.value.length;
            if (seoDescCount && seoDescInput) seoDescCount.textContent = seoDescInput.value.length;
            if (googleTitle) googleTitle.textContent = currentTitle + ' | TB Care';
            if (googleDesc) googleDesc.textContent = currentDesc;
            if (googleUrl) googleUrl.textContent = "{{ url('/edukasi') }}/" + currentSlug;
        }

        if (seoTitleInput) seoTitleInput.addEventListener('input', updateSeoPreview);
        if (seoDescInput) seoDescInput.addEventListener('input', updateSeoPreview);
        if (titleInput) titleInput.addEventListener('input', updateSeoPreview);
        if (slugInput) slugInput.addEventListener('input', updateSeoPreview);
        updateSeoPreview();
    });
</script>
@endpush

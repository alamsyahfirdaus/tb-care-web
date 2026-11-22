@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.articles.index') }}">Artikel Edukasi</a></li>
    <li class="breadcrumb-item active">Pratinjau Editorial</li>
@endsection

@section('content')
<!-- Status Banner -->
<div class="alert alert-{{ $article->is_published ? 'success' : 'warning' }} shadow-sm d-flex justify-content-between align-items-center mb-4">
    <div>
        <i class="fas fa-{{ $article->is_published ? 'check-circle' : 'exclamation-circle' }} mr-2"></i>
        <strong>Status Artikel: {{ $article->is_published ? 'PUBLISHED (Terbit ke Publik)' : 'DRAFT (Hanya terlihat oleh Admin)' }}</strong>
        @if($article->is_published && $article->published_at && $article->published_at->isFuture())
            <span class="badge badge-warning ml-2">Terjadwal untuk {{ $article->published_at->format('d M Y H:i') }}</span>
        @endif
    </div>
    <div class="btn-group btn-group-sm">
        @if($article->is_published)
            <a href="{{ route('landing.article.show', $article->slug) }}" target="_blank" class="btn btn-outline-dark font-weight-bold">
                <i class="fas fa-external-link-alt mr-1"></i> Buka Halaman Publik
            </a>
        @endif
        <a href="{{ route('cms.articles.edit', $article->id) }}" class="btn btn-primary font-weight-bold ml-1">
            <i class="fas fa-edit mr-1"></i> Edit Konten
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 p-md-5">
                <!-- Meta Kategori & Tanggal -->
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                    <span class="badge badge-info px-3 py-2 font-weight-bold" style="font-size: 0.85rem;">
                        {{ $article->category }}
                    </span>
                    <span class="text-muted text-xs">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $article->formatted_published_date }}
                        &bull;
                        <i class="far fa-user mr-1"></i> {{ $article->author_name ?? 'Tim Medis TB Care' }}
                    </span>
                </div>

                <!-- Judul Utama -->
                <h1 class="font-weight-bold text-dark mb-4" style="line-height: 1.3; font-size: 2rem;">
                    {{ $article->title }}
                </h1>

                <!-- Excerpt / Lead -->
                <div class="p-3 bg-light rounded border-left mb-4" style="border-left: 4px solid var(--tb-primary) !important;">
                    <p class="font-italic text-dark mb-0 font-weight-500" style="font-size: 1.05rem;">
                        {{ $article->excerpt }}
                    </p>
                </div>

                <!-- Featured Image -->
                @if($article->thumbnail_url)
                    <div class="text-center mb-4">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->thumbnail_alt ?? $article->title }}"
                             class="img-fluid rounded shadow-sm" style="max-height: 420px; width: 100%; object-fit: cover;">
                        @if($article->thumbnail_alt)
                            <small class="text-muted d-block mt-1 font-italic">{{ $article->thumbnail_alt }}</small>
                        @endif
                    </div>
                @endif

                <!-- Konten Utama -->
                <div class="article-rendered-content text-dark mb-5" style="line-height: 1.8; font-size: 1.025rem;">
                    {!! $article->content !!}
                </div>

                <!-- Footer Box Medis -->
                <div class="card bg-light border-0 shadow-none mb-0">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="mr-3">
                            <span class="badge badge-primary p-3 rounded-circle"><i class="fas fa-stethoscope fa-2x"></i></span>
                        </div>
                        <div>
                            <strong class="d-block text-dark">Informasi Medis Resmi & Terpercaya</strong>
                            <small class="text-muted">Artikel disusun untuk edukasi masyarakat dan mendukung eliminasi Tuberkulosis bersama UMTAS.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between">
                <a href="{{ route('cms.articles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Artikel
                </a>
                <a href="{{ route('cms.articles.edit', $article->id) }}" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-edit mr-1"></i> Edit Artikel Ini
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

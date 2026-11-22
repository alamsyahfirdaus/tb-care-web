@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Artikel Edukasi</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-newspaper text-primary mr-2"></i>Daftar Artikel & Edukasi TB Care
        </h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('cms.articles.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tulis Artikel Baru
            </a>
        </div>
    </div>
    <!-- Filter & Search Bar -->
    <div class="card-body border-bottom bg-light py-2">
        <form method="GET" action="{{ route('cms.articles.index') }}" class="row align-items-center">
            <!-- Search -->
            <div class="col-md-4 col-12 mb-2 mb-md-0">
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control" placeholder="Cari judul, ringkasan, atau penulis..." value="{{ $keyword ?? '' }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                    </div>
                </div>
            </div>
            <!-- Category Filter -->
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <select name="category" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ ($category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <!-- Status Filter -->
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">Semua Status ({{ $totalAll }})</option>
                    <option value="published" {{ ($status ?? '') === 'published' ? 'selected' : '' }}>Terbit / Published ({{ $totalPublished }})</option>
                    <option value="draft" {{ ($status ?? '') === 'draft' ? 'selected' : '' }}>Draft ({{ $totalDraft }})</option>
                </select>
            </div>
            <!-- Reset Button -->
            <div class="col-md-2 text-md-right text-left">
                @if(!empty($keyword) || !empty($category) || !empty($status))
                    <a href="{{ route('cms.articles.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times mr-1"></i> Reset Filter
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table List -->
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="bg-light text-xs text-muted">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th style="width: 70px;" class="text-center">Gambar</th>
                    <th>Judul Artikel & Slug</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tanggal Terbit</th>
                    <th style="width: 90px;" class="text-center">Status</th>
                    <th style="width: 190px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $index => $art)
                <tr>
                    <td class="text-center font-weight-bold">{{ $articles->firstItem() + $index }}</td>
                    <td class="text-center">
                        @if($art->thumbnail_url)
                            <img src="{{ $art->thumbnail_url }}" alt="{{ $art->title }}" class="img-thumbnail" style="width: 50px; height: 38px; object-fit: cover;">
                        @else
                            <span class="badge badge-light border text-muted py-2 px-2" title="Tanpa Thumbnail">
                                <i class="fas fa-image"></i>
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="font-weight-bold text-dark">
                            {{ $art->title }}
                            @if($art->is_featured)
                                <span class="badge badge-warning text-xs ml-1"><i class="fas fa-star mr-1"></i>Unggulan</span>
                            @endif
                        </div>
                        <code class="text-xs text-muted">{{ $art->slug }}</code>
                    </td>
                    <td>
                        <span class="badge badge-info px-2 py-1">{{ $art->category }}</span>
                    </td>
                    <td>
                        <small class="text-dark font-weight-bold d-block">{{ $art->author_name ?? 'Tim Medis' }}</small>
                    </td>
                    <td>
                        <small class="text-muted d-block">
                            <i class="far fa-calendar-alt mr-1"></i>{{ $art->formatted_published_date }}
                        </small>
                    </td>
                    <td class="text-center">
                        @if($art->is_published)
                            @if($art->published_at && $art->published_at->isFuture())
                                <span class="badge badge-warning" title="Akan tampil otomatis saat tanggal tiba">Terjadwal</span>
                            @else
                                <span class="badge badge-success">Terbit</span>
                            @endif
                        @else
                            <span class="badge badge-secondary">Draft</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('cms.articles.preview', $art->id) }}" class="btn btn-outline-info" title="Pratinjau Editorial">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('cms.articles.toggle_publish', $art->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-{{ $art->is_published ? 'warning' : 'success' }}" title="{{ $art->is_published ? 'Tarik Jadi Draft' : 'Terbitkan Artikel' }}">
                                    <i class="fas fa-{{ $art->is_published ? 'file-alt' : 'paper-plane' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('cms.articles.edit', $art->id) }}" class="btn btn-outline-primary" title="Edit Artikel">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.articles.destroy', $art->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel \'{{ addslashes($art->title) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus Artikel">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="fas fa-newspaper fa-2x mb-2 d-block text-secondary"></i>
                        Tidak ada artikel edukasi yang sesuai dengan kriteria pencarian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($articles->hasPages())
    <div class="card-footer bg-light py-2">
        {{ $articles->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Fitur Unggulan</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-cubes text-primary mr-2"></i>Daftar Fitur Unggulan Platform
        </h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('cms.features.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Fitur Baru
            </a>
        </div>
    </div>
    <div class="card-body border-bottom bg-light py-2">
        <form method="GET" action="{{ route('cms.features.index') }}" class="row align-items-center">
            <div class="col-md-5 col-12 mb-2 mb-md-0">
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control" placeholder="Cari judul atau deskripsi fitur..." value="{{ $keyword ?? '' }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                        @if(!empty($keyword))
                            <a href="{{ route('cms.features.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-7 text-md-right text-muted text-xs">
                Total: <strong>{{ $features->total() }}</strong> fitur terdaftar
            </div>
        </form>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="bg-light text-xs text-muted">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th style="width: 60px;" class="text-center">Ikon</th>
                    <th>Judul Fitur & Slug</th>
                    <th>Deskripsi Singkat</th>
                    <th style="width: 90px;" class="text-center">Urutan</th>
                    <th style="width: 100px;" class="text-center">Status</th>
                    <th style="width: 170px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($features as $index => $item)
                <tr>
                    <td class="text-center font-weight-bold">{{ $features->firstItem() + $index }}</td>
                    <td class="text-center">
                        <span class="badge badge-light border p-2 text-primary" style="font-size: 1.1rem;">
                            <i class="{{ $item->icon ?? 'fas fa-pills' }}"></i>
                        </span>
                    </td>
                    <td>
                        <div class="font-weight-bold text-dark">{{ $item->title }}</div>
                        <code class="text-xs text-muted">{{ $item->slug }}</code>
                    </td>
                    <td>
                        <small class="text-muted d-block" style="max-width: 380px;">{{ Str::limit($item->description, 110) }}</small>
                    </td>
                    <td class="text-center font-weight-bold text-secondary">{{ $item->sort_order }}</td>
                    <td class="text-center">
                        @if($item->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('cms.features.toggle_active', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-{{ $item->is_active ? 'warning' : 'success' }}" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-{{ $item->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('cms.features.edit', $item->id) }}" class="btn btn-outline-primary" title="Edit Fitur">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.features.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus fitur \'{{ addslashes($item->title) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus Fitur">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="fas fa-cubes fa-2x mb-2 d-block text-secondary"></i>
                        Belum ada fitur unggulan yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($features->hasPages())
    <div class="card-footer bg-light py-2">
        {{ $features->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

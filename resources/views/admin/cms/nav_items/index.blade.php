@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Menu Navigasi</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-bars text-primary mr-2"></i>Item Menu Navigasi Header
        </h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('cms.nav_items.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Menu Baru
            </a>
        </div>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="bg-light text-xs text-muted">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th>Label Menu</th>
                    <th>URL Tujuan</th>
                    <th class="text-center" style="width: 140px;">Tipe Target</th>
                    <th style="width: 80px;" class="text-center">Urutan</th>
                    <th style="width: 100px;" class="text-center">Status</th>
                    <th style="width: 170px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($navItems as $index => $item)
                <tr>
                    <td class="text-center font-weight-bold">{{ $index + 1 }}</td>
                    <td>
                        <strong class="text-dark">{{ $item->label }}</strong>
                    </td>
                    <td>
                        <code>{{ $item->url }}</code>
                    </td>
                    <td class="text-center">
                        @if($item->is_external)
                            <span class="badge badge-warning"><i class="fas fa-external-link-alt mr-1"></i>Eksternal</span>
                        @else
                            <span class="badge badge-light border">Halaman / Anchor</span>
                        @endif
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
                            <form action="{{ route('cms.nav_items.toggle_active', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-{{ $item->is_active ? 'warning' : 'success' }}" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-{{ $item->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('cms.nav_items.edit', $item->id) }}" class="btn btn-outline-primary" title="Edit Menu">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.nav_items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu \'{{ addslashes($item->label) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus Menu">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="fas fa-bars fa-2x mb-2 d-block text-secondary"></i>
                        Belum ada item menu navigasi terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

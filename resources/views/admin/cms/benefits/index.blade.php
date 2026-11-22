@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Manfaat Pengguna</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-hand-holding-medical text-primary mr-2"></i>Poin Manfaat Platform TB Care
        </h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('cms.benefits.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Manfaat Baru
            </a>
        </div>
    </div>
    <div class="card-body border-bottom bg-light py-2">
        <div class="d-flex align-items-center justify-content-between">
            <div class="btn-group btn-group-sm">
                <a href="{{ route('cms.benefits.index') }}" class="btn btn-{{ empty($category) ? 'primary' : 'outline-primary' }}">
                    Semua Kategori
                </a>
                <a href="{{ route('cms.benefits.index', ['category' => 'pasien']) }}" class="btn btn-{{ $category === 'pasien' ? 'primary' : 'outline-primary' }}">
                    <i class="fas fa-user-injured mr-1"></i> Untuk Pasien & PMO
                </a>
                <a href="{{ route('cms.benefits.index', ['category' => 'petugas']) }}" class="btn btn-{{ $category === 'petugas' ? 'primary' : 'outline-primary' }}">
                    <i class="fas fa-user-md mr-1"></i> Untuk Petugas & Faskes
                </a>
            </div>
            <div class="text-muted text-xs">
                Total: <strong>{{ $benefits->total() }}</strong> poin manfaat terdaftar
            </div>
        </div>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="bg-light text-xs text-muted">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th style="width: 140px;">Kategori</th>
                    <th style="width: 60px;" class="text-center">Ikon</th>
                    <th>Judul Manfaat</th>
                    <th>Deskripsi Singkat</th>
                    <th style="width: 80px;" class="text-center">Urutan</th>
                    <th style="width: 100px;" class="text-center">Status</th>
                    <th style="width: 170px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($benefits as $index => $item)
                <tr>
                    <td class="text-center font-weight-bold">{{ $benefits->firstItem() + $index }}</td>
                    <td>
                        @if($item->category === 'pasien')
                            <span class="badge badge-info px-2 py-1"><i class="fas fa-user-injured mr-1"></i> Pasien & PMO</span>
                        @else
                            <span class="badge badge-success px-2 py-1"><i class="fas fa-user-md mr-1"></i> Petugas & Faskes</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge badge-light border p-2 text-primary" style="font-size: 1.1rem;">
                            <i class="{{ $item->icon ?? 'fas fa-check-circle' }}"></i>
                        </span>
                    </td>
                    <td>
                        <strong class="text-dark">{{ $item->title }}</strong>
                    </td>
                    <td>
                        <small class="text-muted d-block" style="max-width: 380px;">{{ $item->description }}</small>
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
                            <form action="{{ route('cms.benefits.toggle_active', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-{{ $item->is_active ? 'warning' : 'success' }}" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-{{ $item->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('cms.benefits.edit', $item->id) }}" class="btn btn-outline-primary" title="Edit Manfaat">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.benefits.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus manfaat \'{{ addslashes($item->title) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus Manfaat">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="fas fa-hand-holding-medical fa-2x mb-2 d-block text-secondary"></i>
                        Belum ada poin manfaat terdaftar untuk kategori ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($benefits->hasPages())
    <div class="card-footer bg-light py-2">
        {{ $benefits->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

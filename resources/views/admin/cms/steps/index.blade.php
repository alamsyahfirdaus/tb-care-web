@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">Alur Pengobatan</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-project-diagram text-primary mr-2"></i>Tahapan Alur Pengobatan TB Care
        </h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('cms.steps.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Langkah Baru
            </a>
        </div>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="bg-light text-xs text-muted">
                <tr>
                    <th style="width: 70px;" class="text-center">Langkah</th>
                    <th style="width: 60px;" class="text-center">Ikon</th>
                    <th>Judul Tahapan</th>
                    <th>Deskripsi Singkat</th>
                    <th style="width: 90px;" class="text-center">Urutan</th>
                    <th style="width: 100px;" class="text-center">Status</th>
                    <th style="width: 170px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($steps as $step)
                <tr>
                    <td class="text-center">
                        <span class="badge badge-primary px-3 py-2 font-weight-bold" style="font-size: 0.95rem;">
                            0{{ $step->step_number }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-light border p-2 text-info" style="font-size: 1.1rem;">
                            <i class="{{ $step->icon ?? 'fas fa-arrow-right' }}"></i>
                        </span>
                    </td>
                    <td>
                        <strong class="text-dark">{{ $step->title }}</strong>
                    </td>
                    <td>
                        <small class="text-muted d-block" style="max-width: 420px;">{{ $step->description }}</small>
                    </td>
                    <td class="text-center font-weight-bold text-secondary">{{ $step->sort_order }}</td>
                    <td class="text-center">
                        @if($step->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('cms.steps.toggle_active', $step->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-{{ $step->is_active ? 'warning' : 'success' }}" title="{{ $step->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-{{ $step->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('cms.steps.edit', $step->id) }}" class="btn btn-outline-primary" title="Edit Langkah">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.steps.destroy', $step->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus langkah \'{{ addslashes($step->title) }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus Langkah">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="fas fa-project-diagram fa-2x mb-2 d-block text-secondary"></i>
                        Belum ada tahapan alur yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

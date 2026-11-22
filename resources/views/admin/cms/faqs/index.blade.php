@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item active">FAQ</li>
@endsection

@section('content')
<div class="card card-outline card-primary shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-question-circle text-primary mr-2"></i>Daftar Pertanyaan yang Sering Diajukan (FAQ)
        </h3>
        <div class="card-tools ml-auto">
            <a href="{{ route('cms.faqs.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah FAQ Baru
            </a>
        </div>
    </div>
    <div class="card-body border-bottom bg-light py-2">
        <form method="GET" action="{{ route('cms.faqs.index') }}" class="row align-items-center">
            <div class="col-md-5 col-12 mb-2 mb-md-0">
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control" placeholder="Cari pertanyaan atau jawaban..." value="{{ $keyword ?? '' }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                        @if(!empty($keyword))
                            <a href="{{ route('cms.faqs.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-7 text-md-right text-muted text-xs">
                Total: <strong>{{ $faqs->total() }}</strong> FAQ terdaftar
            </div>
        </form>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="bg-light text-xs text-muted">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th style="width: 320px;">Pertanyaan</th>
                    <th>Jawaban Resmi</th>
                    <th style="width: 80px;" class="text-center">Urutan</th>
                    <th style="width: 100px;" class="text-center">Status</th>
                    <th style="width: 170px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faqs as $index => $item)
                <tr>
                    <td class="text-center font-weight-bold">{{ $faqs->firstItem() + $index }}</td>
                    <td>
                        <strong class="text-dark">{{ $item->question }}</strong>
                    </td>
                    <td>
                        <small class="text-muted d-block" style="max-width: 440px;">{{ Str::limit($item->answer, 120) }}</small>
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
                            <form action="{{ route('cms.faqs.toggle_active', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-{{ $item->is_active ? 'warning' : 'success' }}" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-{{ $item->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('cms.faqs.edit', $item->id) }}" class="btn btn-outline-primary" title="Edit FAQ">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.faqs.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan FAQ ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Hapus FAQ">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="fas fa-question-circle fa-2x mb-2 d-block text-secondary"></i>
                        Belum ada pertanyaan FAQ terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($faqs->hasPages())
    <div class="card-footer bg-light py-2">
        {{ $faqs->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

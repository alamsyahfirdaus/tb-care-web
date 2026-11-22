@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.nav_items.index') }}">Menu Navigasi</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit Menu' : 'Tambah Menu' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ $isEdit ? route('cms.nav_items.update', $item->id) : route('cms.nav_items.store') }}" method="POST">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-{{ $isEdit ? 'edit' : 'plus-circle' }} text-primary mr-2"></i>{{ $pageTitle }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Label Menu <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control @error('label') is-invalid @enderror"
                               placeholder="Contoh: Fitur, Tentang, Edukasi"
                               value="{{ old('label', $item->label) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">URL Tujuan (Tautan) <span class="text-danger">*</span></label>
                        <input type="text" name="url" class="form-control @error('url') is-invalid @enderror"
                               placeholder="Contoh: #fitur atau /unduh-android atau https://..."
                               value="{{ old('url', $item->url) }}" required>
                        <small class="text-muted">Gunakan awalan <code>#</code> untuk navigasi anchor pada landing page, atau URL penuh untuk link eksternal.</small>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_external" class="custom-control-input" id="isExternalCheck" value="1"
                                   {{ old('is_external', $item->is_external) ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold text-dark" for="isExternalCheck">
                                <i class="fas fa-external-link-alt mr-1 text-warning"></i> Buka pada tab baru (Target _blank / Eksternal)
                            </label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Urutan Tampil (Sort Order) <span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $item->sort_order ?? ($nextSortOrder ?? 10)) }}" min="0" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Status Visibilitas</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="navActiveSwitch" value="1"
                                       {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-normal" for="navActiveSwitch">Tampilkan di Menu Header</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('cms.nav_items.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Menu' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.benefits.index') }}">Manfaat Pengguna</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit Manfaat' : 'Tambah Manfaat' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ $isEdit ? route('cms.benefits.update', $benefit->id) : route('cms.benefits.store') }}" method="POST">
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
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Target Pengguna (Kategori) <span class="text-danger">*</span></label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                <option value="pasien" {{ old('category', $benefit->category) === 'pasien' ? 'selected' : '' }}>
                                    Pasien & Keluarga (PMO)
                                </option>
                                <option value="petugas" {{ old('category', $benefit->category) === 'petugas' ? 'selected' : '' }}>
                                    Petugas Kesehatan & Puskesmas
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Kelas Ikon FontAwesome <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i id="benefitIconPreview" class="{{ old('icon', $benefit->icon ?? 'fas fa-check-circle') }}"></i></span>
                                </div>
                                <input type="text" name="icon" id="benefitIconInput" class="form-control @error('icon') is-invalid @enderror"
                                       placeholder="Contoh: fas fa-check-circle"
                                       value="{{ old('icon', $benefit->icon ?? 'fas fa-check-circle') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Judul Singkat Manfaat <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               placeholder="Contoh: Pengingat Minum Obat Tepat Waktu"
                               value="{{ old('title', $benefit->title) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Penjelasan Lengkap Manfaat <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="3" placeholder="Uraikan bagaimana sistem ini mempermudah pengguna terkait..." required>{{ old('description', $benefit->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Urutan Tampil (Sort Order) <span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $benefit->sort_order ?? ($nextSortOrder ?? 10)) }}" min="0" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Status Visibilitas</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="benefitActiveSwitch" value="1"
                                       {{ old('is_active', $benefit->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-normal" for="benefitActiveSwitch">Tampilkan di Landing Page</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('cms.benefits.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Manfaat' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const iconInput   = document.getElementById('benefitIconInput');
        const iconPreview = document.getElementById('benefitIconPreview');
        if (iconInput && iconPreview) {
            iconInput.addEventListener('input', () => {
                iconPreview.className = iconInput.value || 'fas fa-check-circle';
            });
        }
    });
</script>
@endpush

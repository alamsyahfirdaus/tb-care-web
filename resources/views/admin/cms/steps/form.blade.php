@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.steps.index') }}">Alur Pengobatan</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit Langkah' : 'Tambah Langkah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ $isEdit ? route('cms.steps.update', $step->id) : route('cms.steps.store') }}" method="POST">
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
                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold">Nomor Langkah <span class="text-danger">*</span></label>
                            <input type="number" name="step_number" class="form-control @error('step_number') is-invalid @enderror"
                                   value="{{ old('step_number', $step->step_number ?? ($nextStepNumber ?? 1)) }}" min="1" required>
                            <small class="text-muted">Contoh: 1, 2, 3, 4.</small>
                        </div>
                        <div class="col-md-9 form-group">
                            <label class="font-weight-bold">Judul Tahapan <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Contoh: Akses & Pendaftaran Faskes"
                                   value="{{ old('title', $step->title) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Kelas Ikon FontAwesome <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i id="stepIconPreview" class="{{ old('icon', $step->icon ?? 'fas fa-user-plus') }}"></i></span>
                            </div>
                            <input type="text" name="icon" id="stepIconInput" class="form-control @error('icon') is-invalid @enderror"
                                   placeholder="Contoh: fas fa-user-plus"
                                   value="{{ old('icon', $step->icon ?? 'fas fa-user-plus') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Tahapan <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="3" placeholder="Jelaskan apa yang dilakukan pasien pada tahap ini..." required>{{ old('description', $step->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Urutan Tampil (Sort Order) <span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $step->sort_order ?? ($nextSortOrder ?? 10)) }}" min="0" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Status Visibilitas</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="stepActiveSwitch" value="1"
                                       {{ old('is_active', $step->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-normal" for="stepActiveSwitch">Tampilkan di Landing Page</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('cms.steps.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Langkah' }}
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
        const iconInput   = document.getElementById('stepIconInput');
        const iconPreview = document.getElementById('stepIconPreview');
        if (iconInput && iconPreview) {
            iconInput.addEventListener('input', () => {
                iconPreview.className = iconInput.value || 'fas fa-arrow-right';
            });
        }
    });
</script>
@endpush

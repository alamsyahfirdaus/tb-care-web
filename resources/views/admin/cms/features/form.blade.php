@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.features.index') }}">Fitur Unggulan</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit Fitur' : 'Tambah Fitur' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ $isEdit ? route('cms.features.update', $feature->id) : route('cms.features.store') }}" method="POST">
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
                        <label class="font-weight-bold">Judul Fitur <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="featureTitle" class="form-control @error('title') is-invalid @enderror"
                               placeholder="Contoh: Monitoring Pengobatan OAT"
                               value="{{ old('title', $feature->title) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Slug URL (Opsional)</label>
                        <input type="text" name="slug" id="featureSlug" class="form-control @error('slug') is-invalid @enderror"
                               placeholder="Otomatis dari judul jika dikosongkan"
                               value="{{ old('slug', $feature->slug) }}">
                        <small class="text-muted">Identifier unik untuk fitur (contoh: <code>monitoring-pengobatan-oat</code>).</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Kelas Ikon FontAwesome <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i id="iconPreview" class="{{ old('icon', $feature->icon ?? 'fas fa-pills') }}"></i></span>
                            </div>
                            <input type="text" name="icon" id="iconInput" class="form-control @error('icon') is-invalid @enderror"
                                   placeholder="Contoh: fas fa-pills"
                                   value="{{ old('icon', $feature->icon ?? 'fas fa-pills') }}" required>
                        </div>
                        <small class="text-muted d-block mt-1">Pilih cepat ikon kesehatan di bawah ini:</small>
                        <div class="mt-2">
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-pills"><i class="fas fa-pills mr-1"></i> fa-pills</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-bell"><i class="fas fa-bell mr-1"></i> fa-bell</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-history"><i class="fas fa-history mr-1"></i> fa-history</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-calendar-check"><i class="fas fa-calendar-check mr-1"></i> fa-calendar-check</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-comments"><i class="fas fa-comments mr-1"></i> fa-comments</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-book-medical"><i class="fas fa-book-medical mr-1"></i> fa-book-medical</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-stethoscope"><i class="fas fa-stethoscope mr-1"></i> fa-stethoscope</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary icon-picker-btn" data-icon="fas fa-shield-alt"><i class="fas fa-shield-alt mr-1"></i> fa-shield-alt</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Ringkas Fitur <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="3" placeholder="Jelaskan bagaimana fitur ini membantu pasien atau petugas..." required>{{ old('description', $feature->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Urutan Tampil (Sort Order) <span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $feature->sort_order ?? ($nextSortOrder ?? 10)) }}" min="0" required>
                            <small class="text-muted">Urutan angka terkecil ditampilkan pertama.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Status Visibilitas</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="isActiveSwitch" value="1"
                                       {{ old('is_active', $feature->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-normal" for="isActiveSwitch">Tampilkan di Landing Page</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('cms.features.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Fitur' }}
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
        const iconInput   = document.getElementById('iconInput');
        const iconPreview = document.getElementById('iconPreview');

        if (iconInput && iconPreview) {
            iconInput.addEventListener('input', () => {
                iconPreview.className = iconInput.value || 'fas fa-pills';
            });
        }

        document.querySelectorAll('.icon-picker-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const iconClass = this.getAttribute('data-icon');
                if (iconInput) {
                    iconInput.value = iconClass;
                    iconPreview.className = iconClass;
                }
            });
        });
    });
</script>
@endpush

@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('cms.dashboard') }}">CMS</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cms.faqs.index') }}">FAQ</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Edit FAQ' : 'Tambah FAQ' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form action="{{ $isEdit ? route('cms.faqs.update', $faq->id) : route('cms.faqs.store') }}" method="POST">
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
                        <label class="font-weight-bold">Pertanyaan <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control @error('question') is-invalid @enderror"
                               placeholder="Contoh: Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan?"
                               value="{{ old('question', $faq->question) }}" required>
                        <small class="text-muted">Gunakan kalimat tanya yang sering muncul dari pasien atau keluarga.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Jawaban Resmi Medis / Sistem <span class="text-danger">*</span></label>
                        <textarea name="answer" class="form-control @error('answer') is-invalid @enderror"
                                  rows="6" placeholder="Tuliskan jawaban yang akurat, terstruktur, dan menenangkan..." required>{{ old('answer', $faq->answer) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Urutan Tampil (Sort Order) <span class="text-danger">*</span></label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $faq->sort_order ?? ($nextSortOrder ?? 10)) }}" min="0" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Status Visibilitas</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" name="is_active" class="custom-control-input" id="faqActiveSwitch" value="1"
                                       {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-normal" for="faqActiveSwitch">Tampilkan di Landing Page</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <a href="{{ route('cms.faqs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan FAQ' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

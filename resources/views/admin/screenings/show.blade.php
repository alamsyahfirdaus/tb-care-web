@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('screenings.index') }}">Skrining TB</a></li>
    <li class="breadcrumb-item active">{{ $screening->code }}</li>
@endsection

@section('content')
    @php
        $subjectAge = $screening->displaySubjectAge();
        $scrDate = $screening->screened_at ?? $screening->created_at;
        $bannerColor = $screening->isTerdugaTb()
            ? '#dc3545'
            : ($screening->isBukanTerdugaTb()
                ? '#28a745'
                : ($screening->risk_level === 'Risiko Tinggi' ? '#dc3545' : ($screening->risk_level === 'Risiko Sedang' ? '#ffc107' : '#6c757d')));
    @endphp

    <!-- Top Result Banner -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm" style="border-left: 5px solid {{ $bannerColor }};">
                <div class="card-body p-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap align-items-center mb-1">
                                <span class="badge badge-light border text-sm font-weight-bold mr-2">{{ $screening->code }}</span>
                                @if(!$isLegacy)
                                    <span class="badge badge-info mr-2">Skrining V2 (Terstruktur)</span>
                                @else
                                    <span class="badge badge-tb-legacy mr-2"><i class="fas fa-history mr-1"></i> Skrining Lama (Legacy)</span>
                                @endif
                                <span class="text-xs text-muted">
                                    Tanggal: {{ $scrDate ? $scrDate->format('d F Y, H:i') . ' WIB' : '-' }}
                                </span>
                            </div>
                            <h4 class="font-weight-bold text-dark mt-1 mb-0">
                                {{ $screening->person_name }}
                                ({{ !is_null($subjectAge) ? $subjectAge . ' Tahun' : 'Usia -' }} &bull; {{ $screening->gender === 'P' ? 'Perempuan' : 'Laki-laki' }})
                            </h4>
                            @if($screening->closeContact)
                                <small class="text-muted">
                                    Anggota Kontak Serumah &bull; Hubungan: <strong>{{ $screening->closeContact->relationship }}</strong>
                                </small>
                            @endif
                        </div>

                        <div class="text-right my-2">
                            @if($screening->isTerdugaTb())
                                <span class="badge badge-tb-terduga px-3 py-2 text-md font-weight-bold mr-1">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Terduga TB
                                </span>
                            @elseif($screening->isBukanTerdugaTb())
                                <span class="badge badge-tb-bukan-terduga px-3 py-2 text-md font-weight-bold mr-1">
                                    <i class="fas fa-check-circle mr-1"></i> Bukan Terduga TB
                                </span>
                            @else
                                <span class="badge badge-tb-legacy px-3 py-2 text-md font-weight-bold mr-1">
                                    <i class="fas fa-history mr-1"></i> Data Lama (Legacy)
                                </span>
                            @endif

                            @if($screening->risk_level === 'Risiko Tinggi')
                                <span class="badge badge-tb-tinggi px-3 py-2 text-sm font-weight-bold mr-1">Risiko Tinggi</span>
                            @elseif($screening->risk_level === 'Risiko Sedang')
                                <span class="badge badge-tb-sedang px-3 py-2 text-sm font-weight-bold mr-1">Risiko Sedang</span>
                            @else
                                <span class="badge badge-tb-rendah px-3 py-2 text-sm font-weight-bold mr-1">Risiko Rendah</span>
                            @endif

                            <button type="button" class="btn btn-sm btn-primary font-weight-bold ml-1" data-toggle="modal" data-target="#modal-update-status">
                                <i class="fas fa-edit mr-1"></i> Ubah Status Tindak Lanjut
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Identity, Household Contact, Patient & Audit Trail -->
        <div class="col-md-4">
            <!-- 1. Identitas Skrining & Kontak Serumah -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title font-weight-bold mb-0"><i class="fas fa-id-card mr-1 text-primary"></i> Identitas Kontak / Peserta</h6>
                </div>
                <div class="card-body p-3">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 44%;">Kode Skrining:</td>
                            <td class="font-weight-bold text-primary">{{ $screening->code }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jenis Catatan:</td>
                            <td>{{ $isLegacy ? 'Legacy Screening' : 'Screening V2' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama:</td>
                            <td class="font-weight-bold text-dark">{{ $screening->person_name }}</td>
                        </tr>
                        @if($screening->closeContact)
                            <tr>
                                <td class="text-muted">Hubungan:</td>
                                <td><span class="badge badge-info">{{ $screening->closeContact->relationship }}</span></td>
                            </tr>
                        @endif
                        <tr>
                            <td class="text-muted">NIK:</td>
                            <td class="font-weight-bold">{{ $screening->nik ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. Telepon:</td>
                            <td>{{ $screening->phone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Lahir:</td>
                            <td>{{ $screening->date_of_birth ? $screening->date_of_birth->format('d F Y') : (optional($screening->closeContact)->date_of_birth ? \Carbon\Carbon::parse($screening->closeContact->date_of_birth)->format('d F Y') : '-') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Usia / Kategori:</td>
                            <td>{{ !is_null($subjectAge) ? $subjectAge . ' Tahun' : '-' }} &bull; <span class="badge badge-light border">{{ $screening->displayAgeCategory() }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jenis Kelamin:</td>
                            <td>{{ $screening->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Puskesmas:</td>
                            <td class="font-weight-bold text-primary">{{ optional($screening->puskesmas)->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Wilayah:</td>
                            <td>Kec. {{ optional($screening->subdistrict)->name ?? '-' }}, {{ optional($screening->village)->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat:</td>
                            <td>{{ $screening->address ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- 2. Pasien Indeks & Keterkaitan Kontak -->
            @if($screening->patient || $screening->closeContact)
                <div class="card card-outline card-teal shadow-sm mb-3">
                    <div class="card-header bg-light">
                        <h6 class="card-title font-weight-bold mb-0"><i class="fas fa-user-friends mr-1 text-teal"></i> Pasien Indeks &amp; Kontak Serumah</h6>
                    </div>
                    <div class="card-body p-3">
                        @if($screening->patient)
                            <div class="mb-2">
                                <small class="text-muted d-block">Pasien Indeks (Pemilik Akun / Kasus TB):</small>
                                <strong class="text-dark d-block">{{ optional($screening->patient->user)->name ?? $screening->patient->name ?? ('Pasien #' . $screening->patient->id) }}</strong>
                                <small class="text-muted d-block">NIK: {{ $screening->patient->nik ?: '-' }}</small>
                                <a href="{{ route('patients.show', $screening->patient->encrypted_id) }}" class="btn btn-xs btn-outline-primary font-weight-bold mt-1">
                                    <i class="fas fa-external-link-alt mr-1"></i> Buka Detail Pasien Indeks
                                </a>
                            </div>
                        @endif
                        @if($screening->closeContact)
                            <div class="pt-2 border-top">
                                <small class="text-muted d-block">Data Kontak Serumah Terkait:</small>
                                <strong>{{ $screening->closeContact->contact_code }}</strong> &bull; {{ $screening->closeContact->relationship }}
                                <div class="text-xs text-muted mt-1">Status TPT: <span class="badge badge-info">{{ $screening->closeContact->tpt_status ?? '-' }}</span></div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 3. Status, Audit Review & Recommendation -->
            <div class="card card-outline card-info shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="card-title font-weight-bold mb-0 text-info"><i class="fas fa-stethoscope mr-1"></i> Tindak Lanjut &amp; Audit Tinjauan</h6>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3">
                        <small class="text-muted d-block font-weight-bold">Status Tindak Lanjut:</small>
                        @if($screening->status === 'Perlu Tindak Lanjut')
                            <span class="badge badge-danger px-3 py-2 text-sm font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> Perlu Tindak Lanjut</span>
                        @elseif($screening->status === 'Dalam Pemantauan')
                            <span class="badge badge-warning px-3 py-2 text-sm font-weight-bold text-dark"><i class="fas fa-clock mr-1"></i> Dalam Pemantauan</span>
                        @else
                            <span class="badge badge-success px-3 py-2 text-sm font-weight-bold"><i class="fas fa-check mr-1"></i> Selesai</span>
                        @endif
                    </div>

                    <div class="mb-3 p-2 bg-light rounded border">
                        <small class="text-muted d-block font-weight-bold">Audit Pemeriksa / Reviewer Petugas:</small>
                        @if($screening->reviewed_by || $screening->reviewed_at)
                            <div class="text-sm font-weight-bold text-dark mt-1">
                                <i class="fas fa-user-check text-success mr-1"></i> {{ optional($screening->reviewer)->name ?? 'Petugas #' . $screening->reviewed_by }}
                            </div>
                            <small class="text-muted">
                                Waktu Tinjauan: {{ $screening->reviewed_at ? $screening->reviewed_at->format('d F Y, H:i') . ' WIB' : '-' }}
                            </small>
                        @else
                            <div class="text-xs text-muted mt-1">Belum ada tinjauan petugas tercatat.</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block font-weight-bold">Rekomendasi Sistem:</small>
                        <div class="p-2 bg-light rounded border text-sm mt-1">
                            {{ $screening->recommendation ?: 'Tidak ada rekomendasi khusus.' }}
                        </div>
                    </div>

                    <div>
                        <small class="text-muted d-block font-weight-bold">Catatan Tindak Lanjut Petugas:</small>
                        <div class="p-2 bg-light rounded border text-xs mt-1 text-muted">
                            {{ $screening->notes ?: 'Belum ada catatan tindak lanjut.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Structured V2 Clinical Breakdown or Safe Legacy Fallback -->
        <div class="col-md-8">
            @if(!$isLegacy)
                <!-- A. Deterministic Rule Explanation -->
                <div class="card card-outline card-primary shadow-sm mb-3">
                    <div class="card-header bg-light">
                        <h6 class="card-title font-weight-bold mb-0 text-primary">
                            <i class="fas fa-project-diagram mr-1"></i> Ringkasan Penentuan Hasil (Backend SSOT)
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row text-center mb-3">
                            <div class="col-6 col-md-3 mb-2">
                                <div class="p-2 bg-light rounded border h-100">
                                    <small class="text-muted d-block">Hasil Skrining</small>
                                    <strong class="{{ $screening->isTerdugaTb() ? 'text-danger' : 'text-success' }}">{{ $screening->effectiveResultLabel() }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <div class="p-2 bg-light rounded border h-100">
                                    <small class="text-muted d-block">Aturan Terpenuhi</small>
                                    <strong class="text-dark">{{ $screening->matched_rule ?: '-' }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <div class="p-2 bg-light rounded border h-100">
                                    <small class="text-muted d-block">Faktor Risiko</small>
                                    <strong class="text-dark">{{ $screening->risk_factors_count ?? 0 }} / 6</strong>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <div class="p-2 bg-light rounded border h-100">
                                    <small class="text-muted d-block">Gejala (Utama + Tambahan)</small>
                                    <strong class="text-dark">{{ $screening->has_main_symptom ? 'Ya' : 'Tidak' }} + {{ $screening->additional_symptoms_count ?? 0 }}/8</strong>
                                </div>
                            </div>
                        </div>
                        @if($screening->deterministicRuleExplanation())
                            <div class="alert alert-light border mb-2 py-2 px-3 text-sm">
                                <i class="fas fa-info-circle text-primary mr-1"></i>
                                <strong>Penjelasan Aturan:</strong> {{ $screening->deterministicRuleExplanation() }}
                            </div>
                        @endif
                        <small class="text-muted d-block">
                            <i class="fas fa-notes-medical mr-1"></i>
                            Hasil skrining merupakan penapisan awal (<em>Terduga TB</em> atau <em>Bukan Terduga TB</em>) dan bukan diagnosis pasti TB. Konfirmasi klinis dilakukan melalui pemeriksaan lanjutan di fasilitas kesehatan.
                        </small>
                    </div>
                </div>

                <!-- B. 6 Individual Risk Factors -->
                <div class="card card-outline card-warning shadow-sm mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="card-title font-weight-bold mb-0"><i class="fas fa-shield-alt mr-1 text-warning"></i> Rincian 6 Faktor Risiko (RF-01 s.d. RF-06)</h6>
                        <span class="badge badge-warning text-dark font-weight-bold">Total Aktif: {{ $screening->risk_factors_count ?? 0 }}</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 90px;">Kode</th>
                                    <th>Faktor Risiko</th>
                                    <th style="width: 240px;">Status / Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riskFactorsList as $rf)
                                    <tr>
                                        <td class="font-weight-bold text-primary">{{ $rf['code'] }}</td>
                                        <td>
                                            {{ $rf['label'] }}
                                            @if($rf['detail'])
                                                <div class="text-xs text-muted font-weight-bold mt-1">{{ $rf['detail'] }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rf['is_active'])
                                                <span class="badge badge-danger font-weight-bold">{{ $rf['display'] }}</span>
                                            @elseif(stripos($rf['display'], 'Tidak Berlaku') !== false)
                                                <span class="badge badge-secondary">{{ $rf['display'] }}</span>
                                            @else
                                                <span class="badge badge-light border text-muted">{{ $rf['display'] }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- C. Clinical Measurements (Informational) -->
                <div class="card card-outline card-teal shadow-sm mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="card-title font-weight-bold mb-0"><i class="fas fa-weight mr-1 text-teal"></i> Pengukuran Klinis &amp; Lab (Opsional)</h6>
                        <span class="badge badge-light border text-xs">Data Pendukung Non-Diagnostik</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-md-4 col-6 mb-2">
                                <small class="text-muted d-block">Berat Badan</small>
                                <strong>{{ !is_null($measurementsData['weight_kg']) ? ($measurementsData['weight_kg'] . ' kg') : 'Tidak diisi' }}</strong>
                            </div>
                            <div class="col-md-4 col-6 mb-2">
                                <small class="text-muted d-block">Tinggi Badan</small>
                                <strong>{{ !is_null($measurementsData['height_cm']) ? ($measurementsData['height_cm'] . ' cm') : 'Tidak diisi' }}</strong>
                            </div>
                            <div class="col-md-4 col-6 mb-2">
                                <small class="text-muted d-block">IMT / BMI (Informasional)</small>
                                <strong>{{ !is_null($measurementsData['bmi_value']) ? ($measurementsData['bmi_value'] . ' kg/m2') : 'Tidak tersedia' }}</strong>
                            </div>
                            <div class="col-md-4 col-6 mb-2">
                                <small class="text-muted d-block">Tekanan Darah</small>
                                <strong>
                                    @if(!is_null($measurementsData['blood_pressure_systolic']) && !is_null($measurementsData['blood_pressure_diastolic']))
                                        {{ $measurementsData['blood_pressure_systolic'] }}/{{ $measurementsData['blood_pressure_diastolic'] }} mmHg
                                    @else
                                        Tidak diisi
                                    @endif
                                </strong>
                            </div>
                            <div class="col-md-4 col-6 mb-2">
                                <small class="text-muted d-block">Gula Darah Sewaktu (GDS)</small>
                                <strong>{{ !is_null($measurementsData['gds_mg_dl']) ? ($measurementsData['gds_mg_dl'] . ' mg/dL') : 'Tidak diisi' }}</strong>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1">
                            Catatan: Pengukuran fisik &amp; nilai IMT/BMI hanya bersifat informasional pendukung dan tidak mengubah penentuan hasil skrining TB.
                        </small>
                    </div>
                </div>

                <!-- D. Symptoms Breakdown (1 Main + 8 Individual Additional) -->
                <div class="card card-outline card-danger shadow-sm mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="card-title font-weight-bold mb-0"><i class="fas fa-lungs mr-1 text-danger"></i> Rincian Gejala (1 Gejala Utama + 8 Gejala Tambahan)</h6>
                        <span class="badge badge-danger font-weight-bold">Tambahan: {{ $symptomsData['additional_count'] }} / 8</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 90px;">Kode</th>
                                    <th>Pertanyaan Gejala</th>
                                    <th style="width: 120px;" class="text-center">Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="{{ $symptomsData['has_main_symptom'] ? 'table-danger' : '' }}">
                                    <td class="font-weight-bold text-primary">SYM-MAIN</td>
                                    <td>
                                        <strong>Gejala Utama: Batuk terus menerus (berdahak atau tidak berdahak)</strong>
                                    </td>
                                    <td class="text-center">
                                        @if($symptomsData['has_main_symptom'])
                                            <span class="badge badge-danger px-3 py-1 font-weight-bold">YA</span>
                                        @else
                                            <span class="badge badge-light border px-3 py-1 text-muted">TIDAK</span>
                                        @endif
                                    </td>
                                </tr>
                                @foreach($symptomsData['additional_items'] as $sym)
                                    <tr class="{{ ($sym['is_yes'] && $sym['is_critical']) ? 'table-warning' : '' }}">
                                        <td class="font-weight-bold text-muted">{{ $sym['code'] }}</td>
                                        <td>
                                            {{ $sym['label'] }}
                                            @if($sym['is_critical'])
                                                <span class="badge badge-warning text-dark text-xs ml-1">Gejala Kritis</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($sym['is_yes'])
                                                <span class="badge badge-danger px-3 py-1 font-weight-bold">YA</span>
                                            @else
                                                <span class="badge badge-light border px-3 py-1 text-muted">TIDAK</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <!-- Legacy Screening Notice -->
                <div class="alert alert-secondary shadow-sm mb-3">
                    <h6 class="font-weight-bold mb-1"><i class="fas fa-history mr-1"></i> Rekam Skrining Historis (Legacy — Format Lama)</h6>
                    <div class="text-sm">
                        Catatan skrining ini direkam sebelum pembaruan formulir v2 (<code>screening_result = NULL</code>).
                        Sesuai kebijakan integritas data klinis, sistem <strong>tidak melakukan rekalkulasi otomatis</strong> maupun memfabrikasi nilai usia, faktor risiko, pengukuran, atau aturan evaluasi yang belum tersedia pada saat pencatatan.
                    </div>
                </div>

                <div class="card card-outline card-secondary shadow-sm mb-3">
                    <div class="card-header bg-light">
                        <h6 class="card-title font-weight-bold mb-0"><i class="fas fa-archive mr-1"></i> Ringkasan Skor Historis (Legacy)</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row text-center">
                            <div class="col-md-4 mb-2">
                                <small class="text-muted d-block">Kategori Risiko Tercatat</small>
                                <strong>{{ $screening->risk_level }}</strong>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted d-block">Total Skor Legacy</small>
                                <strong>{{ $screening->total_score }}</strong>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted d-block">Jumlah Gejala Tercatat</small>
                                <strong>{{ $screening->symptoms_count }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Raw Stored Answers Audit Table -->
            <div class="card card-outline card-light shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title font-weight-bold mb-0 text-dark">
                        <i class="fas fa-clipboard-check mr-1"></i> Log Jawaban Kuesioner Tersimpan
                    </h6>
                    <span class="badge badge-light border">{{ $screening->answers->count() }} Baris Jawaban</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="screeningAnswersTable" class="table table-sm table-bordered table-hover data-table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">No</th>
                                    <th>Kode</th>
                                    <th>Kategori / Kelompok</th>
                                    <th>Pertanyaan Penapisan</th>
                                    <th style="width: 110px;" class="text-center">Jawaban</th>
                                    <th style="width: 70px;" class="text-center">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($screening->answers as $ans)
                                    @php
                                        $isYes = in_array((string) $ans->answer, ['1', 'Ya', 'ya', 'YA'], true);
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted font-weight-bold">{{ $loop->iteration }}</td>
                                        <td class="text-xs font-weight-bold text-primary">{{ $ans->question_code ?: '-' }}</td>
                                        <td><span class="badge badge-light border">{{ $ans->group_name ?? 'Lainnya' }}</span></td>
                                        <td>
                                            <span class="font-weight-bold text-dark">{{ $ans->question_text ?? optional($ans->question)->question }}</span>
                                            @if($ans->notes)
                                                <div class="text-xs text-muted">{{ $ans->notes }}</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($isYes)
                                                <span class="badge badge-danger px-2 py-1 font-weight-bold">YA</span>
                                            @elseif((string) $ans->answer === '0' || stripos((string) $ans->answer, 'tidak') !== false)
                                                <span class="badge badge-light border px-2 py-1 text-muted">TIDAK</span>
                                            @else
                                                <span class="badge badge-info px-2 py-1">{{ $ans->answer }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center font-weight-bold text-muted" data-order="{{ $ans->score }}">{{ $ans->score }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Update Status Tindak Lanjut -->
    <div class="modal fade" id="modal-update-status" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('screenings.update_status', $screening->encrypted_id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Perbarui Status Tindak Lanjut Skrining</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="status">Status Tindak Lanjut <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="Perlu Tindak Lanjut" {{ $screening->status === 'Perlu Tindak Lanjut' ? 'selected' : '' }}>Perlu Tindak Lanjut (Rujuk ke Puskesmas)</option>
                                <option value="Dalam Pemantauan" {{ $screening->status === 'Dalam Pemantauan' ? 'selected' : '' }}>Dalam Pemantauan (Edukasi 14 Hari)</option>
                                <option value="Selesai" {{ $screening->status === 'Selesai' ? 'selected' : '' }}>Selesai (Sudah Diperiksa / Tuntas)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="notes">Catatan Tindak Lanjut / Rujukan Faskes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Contoh: Kontak serumah telah dijadwalkan pemeriksaan TCM di Puskesmas...">{{ $screening->notes }}</textarea>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Perubahan status akan mencatat akun Anda sebagai pemeriksa (<code>reviewed_by</code>) beserta waktu tinjauan server tanpa mengubah hasil skrining asli.
                        </small>
                    </div>
                    <div class="modal-footer bg-light d-flex justify-content-between">
                        <button type="button" class="btn btn-default font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary font-weight-bold shadow-sm">
                            <i class="fas fa-save mr-1"></i> Simpan Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

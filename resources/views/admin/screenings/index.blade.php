@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('screenings.index') }}">Skrining TB</a></li>
    <li class="breadcrumb-item active">{{ $resultFilter ?? ($riskFilter ?? ($statusFilter ?: 'Semua Skrining')) }}</li>
@endsection

@section('content')
    <!-- Quick Filter Pills (Result, Status & Legacy) -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="btn-group btn-group-sm flex-wrap" role="group">
                <a href="{{ route('screenings.index') }}"
                   class="btn {{ empty($resultFilter) && empty($riskFilter) && empty($statusFilter) ? 'btn-primary' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-list mr-1"></i> Semua ({{ number_format($stats['total']) }})
                </a>
                <a href="{{ route('screenings.index', ['result' => 'Terduga TB']) }}"
                   class="btn {{ $resultFilter === 'Terduga TB' ? 'btn-danger' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-exclamation-circle mr-1"></i> Terduga TB ({{ number_format($stats['terduga_tb']) }})
                </a>
                <a href="{{ route('screenings.index', ['result' => 'Bukan Terduga TB']) }}"
                   class="btn {{ $resultFilter === 'Bukan Terduga TB' ? 'btn-success' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-check-circle mr-1"></i> Bukan Terduga TB ({{ number_format($stats['bukan_terduga_tb']) }})
                </a>
                <a href="{{ route('screenings.action_needed') }}"
                   class="btn {{ $statusFilter === 'Perlu Tindak Lanjut' ? 'btn-danger' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-bell mr-1"></i> Perlu Tindak Lanjut ({{ number_format($stats['action_needed']) }})
                </a>
                <a href="{{ route('screenings.index', ['status' => 'Dalam Pemantauan']) }}"
                   class="btn {{ $statusFilter === 'Dalam Pemantauan' ? 'btn-warning text-dark' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-clock mr-1"></i> Dalam Pemantauan ({{ number_format($stats['monitoring']) }})
                </a>
                <a href="{{ route('screenings.index', ['status' => 'Selesai']) }}"
                   class="btn {{ $statusFilter === 'Selesai' ? 'btn-success' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-check mr-1"></i> Selesai ({{ number_format($stats['completed']) }})
                </a>
                <a href="{{ route('screenings.index', ['result' => 'legacy']) }}"
                   class="btn {{ $resultFilter === 'legacy' ? 'btn-secondary' : 'btn-default' }} font-weight-bold mb-1">
                    <i class="fas fa-history mr-1"></i> Data Lama / Legacy ({{ number_format($stats['legacy']) }})
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-outline card-warning filter-card mb-3 shadow-sm">
        <div class="card-body py-2">
            <form action="{{ route('screenings.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-md-3 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Pencarian</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input type="text" name="q" value="{{ $keyword }}" class="form-control"
                                   placeholder="Kode, nama kontak, NIK, pasien indeks...">
                        </div>
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Hasil Skrining</label>
                        <select name="result" class="form-control form-control-sm">
                            <option value="">-- Semua Hasil --</option>
                            <option value="Terduga TB" {{ $resultFilter === 'Terduga TB' ? 'selected' : '' }}>Terduga TB</option>
                            <option value="Bukan Terduga TB" {{ $resultFilter === 'Bukan Terduga TB' ? 'selected' : '' }}>Bukan Terduga TB</option>
                            <option value="legacy" {{ $resultFilter === 'legacy' ? 'selected' : '' }}>Data Lama (Legacy)</option>
                        </select>
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Kategori Risiko</label>
                        <select name="risk" class="form-control form-control-sm">
                            <option value="">-- Semua Risiko --</option>
                            <option value="Risiko Tinggi" {{ $riskFilter === 'Risiko Tinggi' ? 'selected' : '' }}>Risiko Tinggi</option>
                            <option value="Risiko Sedang" {{ $riskFilter === 'Risiko Sedang' ? 'selected' : '' }}>Risiko Sedang</option>
                            <option value="Risiko Rendah" {{ $riskFilter === 'Risiko Rendah' ? 'selected' : '' }}>Risiko Rendah</option>
                        </select>
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Status Tindak Lanjut</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="Perlu Tindak Lanjut" {{ $statusFilter === 'Perlu Tindak Lanjut' ? 'selected' : '' }}>Perlu Tindak Lanjut</option>
                            <option value="Dalam Pemantauan" {{ $statusFilter === 'Dalam Pemantauan' ? 'selected' : '' }}>Dalam Pemantauan</option>
                            <option value="Selesai" {{ $statusFilter === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-md-3 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Kategori Usia</label>
                        <select name="age_category" class="form-control form-control-sm">
                            <option value="">-- Semua Usia --</option>
                            <option value="<15" {{ $ageCategoryFilter === '<15' ? 'selected' : '' }}>Anak (&lt; 15 Tahun)</option>
                            <option value=">=15" {{ $ageCategoryFilter === '>=15' ? 'selected' : '' }}>Remaja / Dewasa (&ge; 15 Tahun)</option>
                        </select>
                    </div>
                </div>

                <div class="form-row align-items-end mt-1">
                    <div class="col-md-3 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Pasien Indeks</label>
                        <select name="patient_id" class="form-control form-control-sm select2">
                            <option value="">-- Semua Pasien Indeks --</option>
                            @foreach($patientsList as $pat)
                                <option value="{{ $pat->id }}" {{ (string) $patientFilter === (string) $pat->id ? 'selected' : '' }}>
                                    {{ optional($pat->user)->name ?? $pat->name ?? ('Pasien #' . $pat->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Anggota Kontak</label>
                        <select name="close_contact_id" class="form-control form-control-sm select2">
                            <option value="">-- Semua Kontak --</option>
                            @foreach($contactsList as $cc)
                                <option value="{{ $cc->id }}" {{ (string) $contactFilter === (string) $cc->id ? 'selected' : '' }}>
                                    {{ $cc->name }} ({{ $cc->relationship }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Puskesmas</label>
                        <select name="puskesmas_id" class="form-control form-control-sm select2">
                            <option value="">-- Puskesmas --</option>
                            @foreach($puskesmasList as $pkm)
                                <option value="{{ $pkm->id }}" {{ (string) $puskesmasFilter === (string) $pkm->id ? 'selected' : '' }}>
                                    {{ $pkm->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Tanggal Mulai</label>
                        <input type="date" name="date_start" value="{{ $dateStart }}" class="form-control form-control-sm" title="Tanggal Mulai">
                    </div>

                    <div class="col-md-2 my-1">
                        <label class="text-xs text-muted font-weight-bold mb-1">Tanggal Akhir</label>
                        <input type="date" name="date_end" value="{{ $dateEnd }}" class="form-control form-control-sm" title="Tanggal Akhir">
                    </div>

                    <div class="col-md-1 my-1 d-flex">
                        <button type="submit" class="btn btn-sm btn-primary font-weight-bold mr-1 flex-grow-1" title="Terapkan Filter">
                            <i class="fas fa-filter"></i>
                        </button>
                        <a href="{{ route('screenings.index') }}" class="btn btn-sm btn-default" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Screenings Table -->
    <div class="card shadow-sm">
        <div class="card-header border-bottom-0 d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-stethoscope mr-1 text-warning"></i> {{ $pageTitle }}
            </h3>
            <span class="badge badge-light border">
                Menampilkan {{ $screenings->count() }} dari {{ number_format($screenings->total()) }} data
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="screeningsTable" class="table table-bordered table-hover align-middle w-100 mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 45px;" class="text-center">No</th>
                            <th>Kode &amp; Tanggal</th>
                            <th>Anggota Kontak Serumah &amp; Pasien Indeks</th>
                            <th>Usia &amp; JK</th>
                            <th>Puskesmas / Wilayah</th>
                            <th>Hasil Skrining</th>
                            <th>Risiko &amp; Indikator</th>
                            <th>Status &amp; Tinjauan</th>
                            <th style="width: 110px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($screenings as $scr)
                            @php
                                $subjectAge = $scr->displaySubjectAge();
                                $scrDate = $scr->screened_at ?? $scr->created_at;
                            @endphp
                            <tr>
                                <td class="text-center text-muted font-weight-bold">
                                    {{ ($screenings->currentPage() - 1) * $screenings->perPage() + $loop->iteration }}
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('screenings.show', $scr->encrypted_id) }}" class="font-weight-bold text-primary d-block">
                                        {{ $scr->code }}
                                    </a>
                                    <small class="text-muted">
                                        {{ $scrDate ? $scrDate->format('d/m/Y H:i') . ' WIB' : '-' }}
                                    </small>
                                </td>
                                <td>
                                    <span class="font-weight-bold text-dark d-block">{{ $scr->person_name }}</span>
                                    @if($scr->closeContact)
                                        <span class="badge badge-info text-xs font-weight-bold">
                                            <i class="fas fa-people-arrows mr-1"></i> Kontak Serumah: {{ $scr->closeContact->relationship }}
                                        </span>
                                    @elseif($scr->patient)
                                        <span class="badge badge-light border text-xs text-muted">
                                            <i class="fas fa-link mr-1"></i> Terkait Pasien Indeks
                                        </span>
                                    @endif
                                    @if($scr->patient)
                                        <div class="text-xs text-muted mt-1">
                                            Pasien Indeks:
                                            <a href="{{ route('patients.show', $scr->patient->encrypted_id) }}" class="font-weight-bold text-dark">
                                                {{ optional($scr->patient->user)->name ?? $scr->patient->name ?? ('Pasien #' . $scr->patient->id) }}
                                            </a>
                                        </div>
                                    @endif
                                    <div class="text-xs text-muted">NIK: {{ $scr->nik ?: '-' }}</div>
                                </td>
                                <td class="text-nowrap">
                                    <div>{{ !is_null($subjectAge) ? ($subjectAge . ' Th') : '-' }} &bull; <strong>{{ $scr->gender === 'P' ? 'P' : 'L' }}</strong></div>
                                    <small class="text-muted">{{ $scr->displayAgeCategory() }}</small>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-primary">{{ optional($scr->puskesmas)->name ?? '-' }}</div>
                                    <div class="text-xs text-muted">Kec. {{ optional($scr->subdistrict)->name ?? '-' }}</div>
                                </td>
                                <td>
                                    @if($scr->isTerdugaTb())
                                        <span class="badge badge-tb-terduga">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> Terduga TB
                                        </span>
                                        @if($scr->matched_rule)
                                            <div class="text-xs text-muted mt-1">{{ $scr->matched_rule }}</div>
                                        @endif
                                    @elseif($scr->isBukanTerdugaTb())
                                        <span class="badge badge-tb-bukan-terduga">
                                            <i class="fas fa-check-circle mr-1"></i> Bukan Terduga TB
                                        </span>
                                        @if($scr->matched_rule)
                                            <div class="text-xs text-muted mt-1">{{ $scr->matched_rule }}</div>
                                        @endif
                                    @else
                                        <span class="badge badge-tb-legacy" title="Data skrining historis sebelum formulir v2">
                                            <i class="fas fa-history mr-1"></i> Rekam Lama (Legacy)
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($scr->risk_level === 'Risiko Tinggi')
                                        <span class="badge badge-tb-tinggi"><i class="fas fa-biohazard mr-1"></i> Risiko Tinggi</span>
                                    @elseif($scr->risk_level === 'Risiko Sedang')
                                        <span class="badge badge-tb-sedang"><i class="fas fa-exclamation mr-1"></i> Risiko Sedang</span>
                                    @else
                                        <span class="badge badge-tb-rendah"><i class="fas fa-shield-alt mr-1"></i> Risiko Rendah</span>
                                    @endif
                                    @if(!$scr->isLegacyRecord())
                                        <div class="text-xs text-muted mt-1">
                                            RF: <strong>{{ $scr->risk_factors_count ?? 0 }}</strong> &bull;
                                            Gejala: <strong>{{ ($scr->has_main_symptom ? 1 : 0) + ($scr->additional_symptoms_count ?? 0) }}</strong>
                                        </div>
                                    @else
                                        <div class="text-xs text-muted mt-1">Skor Legacy: <strong>{{ $scr->total_score }}</strong></div>
                                    @endif
                                </td>
                                <td>
                                    @if($scr->status === 'Perlu Tindak Lanjut')
                                        <span class="badge badge-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> Perlu Tindak Lanjut</span>
                                    @elseif($scr->status === 'Dalam Pemantauan')
                                        <span class="badge badge-warning font-weight-bold text-dark"><i class="fas fa-clock mr-1"></i> Dalam Pemantauan</span>
                                    @else
                                        <span class="badge badge-success font-weight-bold"><i class="fas fa-check mr-1"></i> Selesai</span>
                                    @endif
                                    <div class="text-xs text-muted mt-1">
                                        @if($scr->reviewed_at && $scr->reviewer)
                                            <i class="fas fa-user-check text-success mr-1"></i> Direview: {{ $scr->reviewer->name }}
                                        @else
                                            <i class="far fa-clock mr-1"></i> Belum direview petugas
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('screenings.show', $scr->encrypted_id) }}"
                                       class="btn btn-info btn-xs font-weight-bold" title="Buka Detail & Rincian Skrining">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <button type="button" class="btn btn-danger btn-xs" title="Hapus Skrining"
                                            data-delete-url="{{ route('screenings.destroy', $scr->encrypted_id) }}"
                                            data-delete-label="Skrining {{ $scr->code }} - {{ $scr->person_name }}"
                                            onclick="confirmDelete(this.dataset.deleteUrl, this.dataset.deleteLabel)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2 text-secondary"></i>
                                    Tidak ditemukan data skrining yang sesuai dengan filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($screenings->hasPages())
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center">
                <small class="text-muted">
                    Halaman {{ $screenings->currentPage() }} dari {{ $screenings->lastPage() }}
                </small>
                <div>
                    {{ $screenings->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
@endsection

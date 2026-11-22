@extends('admin.layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item active">CMS Website</li>
@endsection

@section('content')
<div class="row mb-3">
    <!-- Stat 1: Artikel Edukasi -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info shadow-sm">
            <div class="inner">
                <h3>{{ $stats['total_articles'] }}</h3>
                <p>Artikel Edukasi ({{ $stats['published_articles'] }} Terbit / {{ $stats['draft_articles'] }} Draft)</p>
            </div>
            <div class="icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <a href="{{ route('cms.articles.index') }}" class="small-box-footer">
                Kelola Artikel <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Stat 2: Fitur Unggulan -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success shadow-sm">
            <div class="inner">
                <h3>{{ $stats['active_features'] }} / {{ $stats['total_features'] }}</h3>
                <p>Fitur Unggulan Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-cubes"></i>
            </div>
            <a href="{{ route('cms.features.index') }}" class="small-box-footer">
                Kelola Fitur <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Stat 3: FAQ -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning shadow-sm">
            <div class="inner">
                <h3 class="text-white">{{ $stats['active_faqs'] }} / {{ $stats['total_faqs'] }}</h3>
                <p class="text-white">Tanya Jawab (FAQ) Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <a href="{{ route('cms.faqs.index') }}" class="small-box-footer">
                Kelola FAQ <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    <!-- Stat 4: Distribusi Android -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-teal shadow-sm">
            <div class="inner">
                <h3>{{ $latestAndroid ? 'v' . $latestAndroid->version_name : 'Belum Ada' }}</h3>
                <p>Rilis Android APK Aktif</p>
            </div>
            <div class="icon">
                <i class="fab fa-android"></i>
            </div>
            <a href="{{ route('app-versions.index') }}" class="small-box-footer">
                Kelola Rilis APK <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Kolom Kiri: Pintasan Cepat & Rilis Android -->
    <div class="col-lg-8">
        <!-- Quick Actions Bar -->
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-bolt text-warning mr-2"></i>Aksi Cepat Pengelolaan Website
                </h3>
                <div class="card-tools ml-auto">
                    <form action="{{ route('cms.clear_cache') }}" method="POST" class="d-inline" onsubmit="return confirm('Bersihkan seluruh cache CMS? Konten publik akan segera membaca database terbaru.');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold" title="Hapus cache memori agar perubahan segera terlihat">
                            <i class="fas fa-sync-alt mr-1"></i> Bersihkan Cache CMS
                        </button>
                    </form>
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm font-weight-bold ml-1">
                        <i class="fas fa-external-link-alt mr-1"></i> Buka Landing Page
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('cms.articles.create') }}" class="btn btn-block btn-light border py-3 shadow-none">
                            <i class="fas fa-pen-fancy text-primary fa-2x mb-2 d-block"></i>
                            <span class="font-weight-bold text-sm text-dark">Tulis Artikel Baru</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('cms.hero') }}" class="btn btn-block btn-light border py-3 shadow-none">
                            <i class="fas fa-bullhorn text-success fa-2x mb-2 d-block"></i>
                            <span class="font-weight-bold text-sm text-dark">Edit Hero Section</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('cms.features.create') }}" class="btn btn-block btn-light border py-3 shadow-none">
                            <i class="fas fa-plus-circle text-info fa-2x mb-2 d-block"></i>
                            <span class="font-weight-bold text-sm text-dark">Tambah Fitur</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('app-versions.create') }}" class="btn btn-block btn-light border py-3 shadow-none">
                            <i class="fab fa-android text-teal fa-2x mb-2 d-block"></i>
                            <span class="font-weight-bold text-sm text-dark">Rilis APK Android</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid Section Website Navigator -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-sitemap mr-2 text-primary"></i>Navigasi Modul Konten Landing Page
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted text-xs">
                            <tr>
                                <th>Section Landing Page</th>
                                <th>Tipe Data</th>
                                <th>Status / Jumlah</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-sliders-h text-primary mr-2"></i>Identitas & Kontak</div>
                                    <small class="text-muted">Nama brand, deskripsi, favicon, logo, kontak resmi, alamat UMTAS</small>
                                </td>
                                <td><span class="badge badge-light border">Pengaturan</span></td>
                                <td><span class="badge badge-success">Terkonfigurasi</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.settings') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit mr-1"></i> Edit</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-bullhorn text-success mr-2"></i>Hero Section</div>
                                    <small class="text-muted">Headline utama, subheadline, tombol CTA "Masuk", tombol "Pelajari"</small>
                                </td>
                                <td><span class="badge badge-light border">Pengaturan</span></td>
                                <td><span class="badge badge-success">Aktif</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.hero') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit mr-1"></i> Edit</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-info-circle text-info mr-2"></i>Tentang TB Care</div>
                                    <small class="text-muted">Narasi platform digital UMTAS, catatan pasien, catatan petugas</small>
                                </td>
                                <td><span class="badge badge-light border">Pengaturan</span></td>
                                <td><span class="badge badge-success">Aktif</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.about') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit mr-1"></i> Edit</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-cubes text-warning mr-2"></i>Fitur Unggulan</div>
                                    <small class="text-muted">Kartu fitur interaktif pemantauan OAT, pengingat, konsultasi, dan edukasi</small>
                                </td>
                                <td><span class="badge badge-light border">Daftar Item</span></td>
                                <td><span class="badge badge-primary">{{ $stats['total_features'] }} Fitur</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.features.index') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-list mr-1"></i> Kelola</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-project-diagram text-danger mr-2"></i>Alur Pengobatan</div>
                                    <small class="text-muted">Langkah tahapan pendampingan (Pendaftaran, Regimen, Konfirmasi, Sembuh)</small>
                                </td>
                                <td><span class="badge badge-light border">Daftar Item</span></td>
                                <td><span class="badge badge-primary">{{ $stats['total_steps'] }} Langkah</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.steps.index') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-list mr-1"></i> Kelola</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-hand-holding-medical text-teal mr-2"></i>Manfaat Pengguna</div>
                                    <small class="text-muted">Poin-poin manfaat untuk kelompok Pasien/PMO dan Petugas Kesehatan</small>
                                </td>
                                <td><span class="badge badge-light border">Daftar Item</span></td>
                                <td><span class="badge badge-primary">{{ $stats['total_benefits'] }} Manfaat</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.benefits.index') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-list mr-1"></i> Kelola</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-newspaper text-primary mr-2"></i>Artikel Edukasi TB</div>
                                    <small class="text-muted">Materi edukatif, fakta medis, panduan kepatuhan OAT dengan modal reader & page</small>
                                </td>
                                <td><span class="badge badge-light border">Daftar Item</span></td>
                                <td><span class="badge badge-primary">{{ $stats['total_articles'] }} Artikel</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.articles.index') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-list mr-1"></i> Kelola</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-question-circle text-secondary mr-2"></i>Tanya Jawab (FAQ)</div>
                                    <small class="text-muted">Accordion interaktif pertanyaan seputar TB dan aplikasi</small>
                                </td>
                                <td><span class="badge badge-light border">Daftar Item</span></td>
                                <td><span class="badge badge-primary">{{ $stats['total_faqs'] }} FAQ</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.faqs.index') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-list mr-1"></i> Kelola</a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-weight-bold text-dark"><i class="fas fa-shoe-prints text-dark mr-2"></i>CTA Akhir & Unduhan</div>
                                    <small class="text-muted">Ajakan bertindak sebelum footer dan kartu promosi unduh APK</small>
                                </td>
                                <td><span class="badge badge-light border">Pengaturan</span></td>
                                <td><span class="badge badge-success">Aktif</span></td>
                                <td class="text-right">
                                    <a href="{{ route('cms.cta_footer') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit mr-1"></i> Edit</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Rilis Android & Update Terkini -->
    <div class="col-lg-4">
        <!-- Status Rilis Android APK -->
        <div class="card card-outline card-teal shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fab fa-android text-teal mr-2"></i>Distribusi Android APK
                </h3>
                <div class="card-tools">
                    <a href="{{ route('app-versions.index') }}" class="btn btn-xs btn-outline-teal font-weight-bold">
                        Kelola Rilis <i class="fas fa-chevron-right ml-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($latestAndroid)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <span class="badge badge-teal p-3 rounded-circle"><i class="fab fa-android text-white fa-2x"></i></span>
                        </div>
                        <div>
                            <h5 class="font-weight-bold mb-0 text-dark">TB Care Mobile v{{ $latestAndroid->version_name }}</h5>
                            <span class="badge badge-success">Rilis Publik Aktif</span>
                            <small class="d-block text-muted mt-1">Build: {{ $latestAndroid->version_code }} &bull; {{ $latestAndroid->formatted_file_size }}</small>
                        </div>
                    </div>
                    <ul class="list-group list-group-unbordered text-sm mb-3">
                        <li class="list-group-item d-flex justify-content-between py-2">
                            <span class="text-muted">OS Minimum:</span>
                            <span class="font-weight-bold">{{ $latestAndroid->min_android_version ?? 'Android 7.0+' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-2">
                            <span class="text-muted">Tanggal Rilis:</span>
                            <span class="font-weight-bold">{{ $latestAndroid->formatted_release_date }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-2">
                            <span class="text-muted">Status Unduhan:</span>
                            <span class="text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i>Siap Diunduh</span>
                        </li>
                    </ul>
                    <a href="{{ route('landing.download_android') }}" target="_blank" class="btn btn-teal btn-block font-weight-bold text-white shadow-none">
                        <i class="fas fa-download mr-1"></i> Tes Unduh APK Publik
                    </a>
                @else
                    <div class="alert alert-warning text-sm mb-0">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Belum ada rilis versi Android aktif. Tautan unduh publik akan menggunakan pesan aman.
                        <a href="{{ route('app-versions.create') }}" class="font-weight-bold text-dark d-block mt-2">
                            <i class="fas fa-plus mr-1"></i> Buat Rilis APK Baru Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Pembaruan Konten Terakhir -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h3 class="card-title font-weight-bold text-dark">
                    <i class="fas fa-history mr-2 text-secondary"></i>Pembaruan Terkini
                </h3>
            </div>
            <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-3 pr-3">
                    @forelse($recentUpdates as $update)
                        <li class="item py-2">
                            <div class="product-info ml-0">
                                <span class="badge badge-light border float-right text-xs">
                                    {{ $update['time'] ? $update['time']->diffForHumans() : '-' }}
                                </span>
                                <span class="font-weight-bold text-dark text-sm d-block">{{ $update['type'] }}</span>
                                <span class="product-description text-muted text-xs text-truncate">
                                    {{ $update['title'] }}
                                </span>
                            </div>
                        </li>
                    @empty
                        <li class="item text-muted text-center py-3 text-sm">
                            Belum ada riwayat pembaruan konten.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

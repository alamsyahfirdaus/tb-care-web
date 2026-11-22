<!-- SECTION 2 — HERO -->
<section id="beranda" class="hero-section" aria-labelledby="heroHeadline">
    <div class="landing-container">
        @if(session('download_error'))
            <div class="alert alert-warning mb-4" role="alert" style="background-color: #FEF3C7; border: 1px solid #F59E0B; color: #92400E; padding: 1rem 1.25rem; border-radius: var(--radius-sm);">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('download_error') }}
            </div>
        @endif

        <div class="hero-grid">
            <!-- Left Hero Content -->
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-heartbeat" aria-hidden="true"></i>
                    <span>{{ $settings['hero_badge'] ?? 'Inisiatif Kesehatan Digital — UMTAS Tasikmalaya' }}</span>
                </div>

                <h1 id="heroHeadline" class="hero-title">
                    {{ $settings['hero_title'] ?? 'Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.' }}
                </h1>

                <p class="hero-subtitle">
                    {{ $settings['hero_subtitle'] ?? 'TB Care membantu pasien, keluarga, dan petugas kesehatan dalam mendukung proses pengobatan Tuberkulosis melalui informasi, pemantauan, dan pendampingan yang terintegrasi.' }}
                </p>

                <div class="hero-cta-group">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-landing btn-landing-primary" data-analytics="primary-cta" data-analytics-name="Buka Dashboard">
                            <i class="fas fa-th-large" aria-hidden="true"></i>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ $settings['hero_primary_url'] ?? route('login') }}" class="btn-landing btn-landing-primary" data-analytics="primary-cta" data-analytics-name="{{ $settings['hero_primary_cta'] ?? 'Masuk ke TB Care' }}">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                            <span>{{ $settings['hero_primary_cta'] ?? 'Masuk ke TB Care' }}</span>
                        </a>
                    @endauth

                    <a href="{{ $settings['hero_secondary_url'] ?? '#tentang' }}" class="btn-landing btn-landing-outline" data-analytics="secondary-cta" data-analytics-name="{{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <span>{{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}</span>
                    </a>

                    <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-outline" data-analytics="android-download" data-analytics-name="Unduh Android Hero" @if(!empty($latestRelease) && $latestRelease->isAvailable()) data-analytics-version="{{ $latestRelease->version_name }}" @endif>
                        <i class="fab fa-google-play" aria-hidden="true"></i>
                        <span>Unduh Aplikasi Android</span>
                        @if(!empty($latestRelease) && $latestRelease->isAvailable())
                            <small class="badge badge-success ml-1 px-2 py-1 text-xs">v{{ $latestRelease->version_name }}</small>
                        @endif
                    </a>
                </div>

                <!-- Trust Points -->
                <div class="hero-trust-list">
                    <div class="trust-item">
                        <i class="fas fa-shield-alt trust-icon" aria-hidden="true"></i>
                        <span>Data Terproteksi & Terenkripsi</span>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-clinic-medical trust-icon" aria-hidden="true"></i>
                        <span>Terhubung dengan Puskesmas</span>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-user-friends trust-icon" aria-hidden="true"></i>
                        <span>Dukungan Kader PMO</span>
                    </div>
                </div>
            </div>

            <!-- Right Hero Visual (Clinical Mockup) -->
            <div class="hero-visual" aria-hidden="true">
                <div class="hero-visual-card">
                    <div class="mockup-phone-frame">
                        <div class="mockup-header">
                            <div class="mockup-app-title">
                                <span class="mockup-status-dot"></span>
                                <span>{{ $settings['app_name'] ?? 'TB Care' }} Monitoring</span>
                            </div>
                            <span class="text-xs text-muted font-weight-bold">Faskes Pembina</span>
                        </div>

                        <!-- Adherence Stat -->
                        <div class="mockup-widget">
                            <div class="mockup-widget-title">Kepatuhan Minum Obat (Kohort)</div>
                            <div class="mockup-widget-val">
                                <span>98.5% Kepatuhan</span>
                                <span class="mockup-badge mockup-badge-success">Sangat Baik</span>
                            </div>
                        </div>

                        <!-- Today Schedule Card -->
                        <div class="mockup-schedule-card mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-xs text-uppercase font-weight-bold text-dark">Jadwal Minum Obat Hari Ini</span>
                                <span class="badge badge-success px-2 py-1">Terverifikasi</span>
                            </div>
                            <div class="schedule-time">08:00 WIB</div>
                            <div class="schedule-desc">
                                <i class="fas fa-pills mr-1"></i> Regimen OAT Kategori 1 (Fase Intensif)
                            </div>
                        </div>

                        <!-- Officer Support Pill -->
                        <div class="mockup-widget mb-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="mr-2 text-primary">
                                        <i class="fas fa-user-nurse fa-lg"></i>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold text-sm text-dark">Pendampingan Kader TB</div>
                                        <div class="text-xs text-muted">Wilayah Puskesmas Domisili</div>
                                    </div>
                                </div>
                                <span class="text-xs font-weight-bold text-success">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2 — HERO (SoftLand 2-Column Adaptation) -->
<section id="beranda" class="hero-section" aria-labelledby="heroHeadline">
    <div class="landing-container">
        @if(session('download_error'))
            <div class="alert alert-warning mb-4" role="alert" style="background-color: #FEF3C7; border: 1px solid #F59E0B; color: #92400E; padding: 1rem 1.25rem; border-radius: var(--radius-sm);">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('download_error') }}
            </div>
        @endif

        <div class="hero-grid">
            <!-- Left Hero Content -->
            <div class="hero-content" data-aos="fade-up" data-aos-delay="100">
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
                    <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-primary" data-analytics="android-download" data-analytics-name="Unduh Android Hero" @if(!empty($latestRelease) && $latestRelease->isAvailable()) data-analytics-version="{{ $latestRelease->version_name }}" @endif>
                        <i class="fab fa-google-play" aria-hidden="true"></i>
                        <span>{{ $settings['hero_download_cta'] ?? 'Unduh Aplikasi TB Care' }}</span>
                        @if(!empty($latestRelease) && $latestRelease->isAvailable())
                            <small class="badge badge-success ml-1 px-2 py-1 text-xs" style="background-color: var(--status-success); color: #FFFFFF; border-radius: var(--radius-sm); font-size: 0.75rem;">v{{ $latestRelease->version_name }}</small>
                        @endif
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-landing btn-landing-outline" data-analytics="primary-cta" data-analytics-name="Buka Dashboard">
                            <i class="fas fa-th-large" aria-hidden="true"></i>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ $settings['hero_primary_url'] ?? route('login') }}" class="btn-landing btn-landing-outline" data-analytics="primary-cta" data-analytics-name="{{ $settings['hero_primary_cta'] ?? 'Masuk ke TB Care' }}">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                            <span>{{ $settings['hero_primary_cta'] ?? 'Masuk ke TB Care' }}</span>
                        </a>
                    @endauth

                    <a href="{{ $settings['hero_secondary_url'] ?? '#tentang' }}" class="btn-landing btn-landing-outline" data-analytics="secondary-cta" data-analytics-name="{{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <span>{{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}</span>
                    </a>
                </div>

                <!-- Trust Points -->
                <div class="hero-trust-list">
                    <div class="trust-item">
                        <i class="fas fa-shield-alt trust-icon" aria-hidden="true"></i>
                        <span>Data Terproteksi &amp; Hak Akses Faskes</span>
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

            <!-- Right Hero Visual (Clinical Smartphone Mockup) -->
            <div class="hero-visual" data-aos="zoom-out" data-aos-delay="200" aria-hidden="true">
                <div class="mockup-phone-frame">
                    <div class="mockup-header">
                        <div class="mockup-app-title">
                            <span class="mockup-status-dot"></span>
                            <span>{{ $settings['app_name'] ?? 'TB Care' }} Monitoring</span>
                        </div>
                        <span class="text-xs text-muted font-weight-bold" style="font-size: 0.75rem; color: var(--text-secondary);">Faskes Pembina</span>
                    </div>

                    <!-- Adherence Cohort Metric -->
                    <div class="mockup-widget">
                        <div class="mockup-widget-title">Kepatuhan Minum Obat (Kohort)</div>
                        <div class="mockup-widget-val">
                            <span>98.5% Kepatuhan</span>
                            <span class="mockup-badge mockup-badge-success">Sangat Baik</span>
                        </div>
                    </div>

                    <!-- Daily Regimen Schedule Card -->
                    <div class="mockup-schedule-card mb-3" style="margin-bottom: 1rem;">
                        <div class="d-flex justify-content-between align-items-center mb-1" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                            <span style="font-size: 0.6875rem; text-transform: uppercase; font-weight: 700; color: var(--text-heading);">Jadwal Minum Obat Hari Ini</span>
                            <span style="background-color: var(--status-success-bg); color: var(--status-success); padding: 0.15rem 0.5rem; border-radius: var(--radius-full); font-size: 0.6875rem; font-weight: 600;">Terverifikasi</span>
                        </div>
                        <div class="schedule-time">08:00 WIB</div>
                        <div class="schedule-desc">
                            <i class="fas fa-pills mr-1" style="margin-right: 0.25rem;"></i> Regimen OAT Kategori 1 (Fase Intensif)
                        </div>
                    </div>

                    <!-- Kader Health Worker Monitoring Pill -->
                    <div class="mockup-widget" style="margin-bottom: 0;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="color: var(--primary); font-size: 1.25rem;">
                                    <i class="fas fa-user-nurse"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 0.8125rem; color: var(--text-heading);">Pendampingan Kader TB</div>
                                    <div style="font-size: 0.6875rem; color: var(--text-secondary);">Wilayah Puskesmas Domisili</div>
                                </div>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--status-success);">Aktif</span>
                        </div>
                    </div>
                </div>
                <div class="mockup-illustration-note text-center mt-2" style="font-size: 0.6875rem; color: var(--text-muted); padding-top: 0.35rem;">
                    <i class="fas fa-info-circle mr-1" aria-hidden="true" style="margin-right: 0.25rem;"></i> Tampilan menggunakan data contoh
                </div>
            </div>
        </div>
    </div>
</section>

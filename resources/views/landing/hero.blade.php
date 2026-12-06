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
                <h1 id="heroHeadline" class="hero-title">
                    {{ $settings['hero_title'] ?? 'Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.' }}
                </h1>

                <p class="hero-subtitle">
                    {{ $settings['hero_subtitle'] ?? 'TB Care membantu pasien, keluarga, dan petugas kesehatan dalam mendukung proses pengobatan Tuberkulosis melalui informasi, pemantauan, dan pendampingan yang terintegrasi.' }}
                </p>

                @php
                    $heroDownloadLabel = $settings['hero_download_cta'] ?? '';
                    if ($heroDownloadLabel === '' || $heroDownloadLabel === 'Unduh Aplikasi TB Care') {
                        $heroDownloadLabel = 'Unduh TB Care Android';
                    }

                    $heroLoginLabel = $settings['hero_primary_cta'] ?? '';
                    if ($heroLoginLabel === '' || $heroLoginLabel === 'Masuk ke TB Care') {
                        $heroLoginLabel = 'Login Admin & Petugas';
                    }
                @endphp

                <div class="hero-cta-group">
                    <a href="/app/" class="btn-landing btn-landing-primary" data-analytics="web-app-open" data-analytics-name="Buka TB Care Web Hero">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                        <span>Buka TB Care Web</span>
                    </a>

                    <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-primary" data-analytics="android-download" data-analytics-name="Unduh TB Care Android Hero" @if(!empty($latestRelease) && $latestRelease->isAvailable()) data-analytics-version="{{ $latestRelease->version_name }}" @endif>
                        <i class="fab fa-android" aria-hidden="true"></i>
                        <span>{{ $heroDownloadLabel }}</span>
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-landing btn-landing-outline" data-analytics="primary-cta" data-analytics-name="Buka Dashboard">
                            <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ $settings['hero_primary_url'] ?? route('login') }}" class="btn-landing btn-landing-outline" data-analytics="primary-cta" data-analytics-name="{{ $heroLoginLabel }}">
                            <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                            <span>{{ $heroLoginLabel }}</span>
                        </a>
                    @endauth

                    <a href="{{ $settings['hero_secondary_url'] ?? '#tentang' }}" class="btn-landing btn-landing-subtle" data-analytics="secondary-cta" data-analytics-name="{{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}">
                        <span>{{ $settings['hero_secondary_cta'] ?? 'Pelajari TB Care' }}</span>
                    </a>
                </div>

                <!-- Trust Points -->
                <ul class="hero-trust-list">
                    <li>Data Terproteksi &amp; Hak Akses Faskes</li>
                    <li>Terhubung dengan Puskesmas</li>
                    <li>Dukungan Kader PMO</li>
                </ul>
            </div>

            <!-- Right Hero Visual (Clinical Smartphone Mockup — Ilustrasi) -->
            <div class="hero-visual" data-aos="zoom-out" data-aos-delay="200">
                <div class="mockup-phone-frame">
                    <div class="mockup-demo-banner">
                        ILUSTRASI ANTARMUKA &bull; DATA CONTOH
                    </div>
                    <div class="mockup-header">
                        <div class="mockup-app-title">
                            <span class="mockup-status-dot" aria-hidden="true"></span>
                            <span>{{ $settings['app_name'] ?? 'TB Care' }} Monitoring</span>
                        </div>
                        <span class="text-xs text-muted font-weight-bold" style="font-size: 0.75rem; color: var(--text-secondary);">Contoh Faskes</span>
                    </div>

                    <!-- Adherence Cohort Metric (Ilustrasi) -->
                    <div class="mockup-widget">
                        <div class="mockup-widget-title">Simulasi Kepatuhan (Contoh)</div>
                        <div class="mockup-widget-val">
                            <span>98.5% Kepatuhan</span>
                            <span class="mockup-badge mockup-badge-success">Contoh Baik</span>
                        </div>
                    </div>

                    <!-- Daily Regimen Schedule Card (Ilustrasi) -->
                    <div class="mockup-schedule-card mb-3" style="margin-bottom: 1rem;">
                        <div class="d-flex justify-content-between align-items-center mb-1" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                            <span style="font-size: 0.6875rem; text-transform: uppercase; font-weight: 700; color: var(--text-heading);">Contoh Jadwal Minum Obat</span>
                            <span style="background-color: var(--status-success-bg); color: var(--status-success); padding: 0.15rem 0.5rem; border-radius: var(--radius-full); font-size: 0.6875rem; font-weight: 600;">Terverifikasi</span>
                        </div>
                        <div class="schedule-time">08:00 WIB</div>
                        <div class="schedule-desc">
                            <i class="fas fa-pills mr-1" aria-hidden="true" style="margin-right: 0.25rem;"></i> Regimen OAT (Contoh Ilustrasi)
                        </div>
                    </div>

                    <!-- Kader Health Worker Monitoring Pill (Ilustrasi) -->
                    <div class="mockup-widget" style="margin-bottom: 0;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="color: var(--primary); font-size: 1.25rem;">
                                    <i class="fas fa-user-nurse" aria-hidden="true"></i>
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
                <div class="mockup-illustration-note">
                    <i class="fas fa-info-circle" aria-hidden="true" style="margin-right: 0.25rem; color: var(--primary);"></i>
                    Tampilan menggunakan data contoh untuk ilustrasi antarmuka (bukan capaian klinis aktual).
                </div>
            </div>
        </div>
    </div>
</section>

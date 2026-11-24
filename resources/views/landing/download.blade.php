<!-- SECTION 9 — ANDROID APK DOWNLOAD MANAGEMENT -->
<section id="download" class="landing-section" aria-labelledby="downloadTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">
                <i class="fab fa-android" aria-hidden="true"></i>
                <span>Aplikasi Mobile TB Care</span>
            </div>
            <h2 id="downloadTitle" class="section-title">
                {{ $settings['download_headline'] ?? 'Akses TB Care Melalui Aplikasi Android' }}
            </h2>
            <p class="section-subtitle">
                {{ $settings['download_desc'] ?? 'Akses fitur TB Care melalui perangkat Android untuk mendukung pemantauan dan pendampingan pengobatan Tuberkulosis.' }}
            </p>
        </div>

        <div class="download-card-wrapper" data-aos="zoom-in" data-aos-delay="100">
            <div class="download-box">
                <div class="row align-items-center" style="display: flex; flex-wrap: wrap; align-items: center;">
                    <div class="col-lg-7" style="flex: 1 1 300px; padding: 0.5rem;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <div style="font-size: 2.75rem; color: #10B981; min-width: 48px;">
                                <i class="fab fa-android"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 1.1875rem; font-weight: 700; color: var(--text-heading); margin-bottom: 0.25rem;">TB Care Mobile untuk Pasien &amp; Kader</h3>
                                <p style="font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 0;">Platform Android Resmi &bull; Universitas Muhammadiyah Tasikmalaya</p>
                            </div>
                        </div>

                        @if(!empty($latestRelease))
                            <!-- Metadata Rilis Versi Aktif -->
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                                <span style="background-color: var(--status-success-bg); color: var(--status-success); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 700;">
                                    <i class="fas fa-tag mr-1" style="margin-right: 0.25rem;"></i> Versi {{ $latestRelease->version_name }} (Build {{ $latestRelease->version_code }})
                                </span>
                                @if($latestRelease->formatted_file_size !== '-')
                                    <span style="background-color: var(--primary-light); color: var(--primary); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 700;">
                                        <i class="fas fa-file-archive mr-1" style="margin-right: 0.25rem;"></i> {{ $latestRelease->formatted_file_size }}
                                    </span>
                                @endif
                                <span style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); color: var(--text-secondary); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem;">
                                    <i class="fas fa-mobile-alt mr-1" style="margin-right: 0.25rem;"></i> {{ $latestRelease->min_android_version ?? 'Android 7.0+' }}
                                </span>
                                <span style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); color: var(--text-secondary); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem;">
                                    <i class="fas fa-calendar-alt mr-1" style="margin-right: 0.25rem;"></i> {{ $latestRelease->formatted_release_date }}
                                </span>
                            </div>

                            @if(!empty($latestRelease->release_notes))
                                <div style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 0.75rem 1rem; font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 1rem;">
                                    <strong><i class="fas fa-bullhorn mr-1 text-primary" style="color: var(--primary); margin-right: 0.25rem;"></i> Catatan Rilis:</strong>
                                    <div style="margin-top: 0.25rem;">{!! nl2br(e($latestRelease->release_notes)) !!}</div>
                                </div>
                            @endif
                        @else
                            <div style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 0.75rem 1rem; font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 1rem;">
                                <i class="fas fa-info-circle mr-1 text-primary" style="color: var(--primary); margin-right: 0.25rem;"></i>
                                Paket rilis APK terbaru dikelola langsung oleh Administrator melalui sistem TB Care Web.
                            </div>
                        @endif

                        <p style="font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 0;">
                            <i class="fas fa-shield-alt mr-1" style="color: var(--status-success); margin-right: 0.25rem;"></i> Bebas malware, diverifikasi oleh sistem checksum SHA-256 UMTAS.
                        </p>
                    </div>

                    <div class="col-lg-5" style="flex: 1 1 240px; padding: 0.5rem; text-align: center;">
                        <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-primary w-100 py-3 shadow-sm" style="width: 100%; padding: 0.875rem 1.25rem; font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem;" data-analytics="android-download" data-analytics-name="Download APK Section" @if(!empty($latestRelease)) data-analytics-version="{{ $latestRelease->version_name }}" @endif>
                            <i class="fab fa-google-play fa-lg" aria-hidden="true"></i>
                            <span>{{ $settings['download_cta_label'] ?? 'Download Aplikasi Android' }}</span>
                        </a>
                        <small style="color: var(--text-muted); display: block; font-size: 0.75rem; margin-top: 0.5rem;">
                            Memerlukan izin pemasangan aplikasi dari sumber tepercaya pada pengaturan Android.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

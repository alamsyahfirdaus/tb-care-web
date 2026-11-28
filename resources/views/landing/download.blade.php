<!-- SECTION 9 — ANDROID APK DOWNLOAD MANAGEMENT -->
<section id="download" class="landing-section" aria-labelledby="downloadTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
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

                        @if(!empty($latestRelease) && $latestRelease->isAvailable())
                            <!-- Metadata Rilis Versi Aktif -->
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                                <span style="background-color: var(--status-success-bg); color: var(--status-success); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 700;">
                                    <i class="fas fa-tag mr-1" style="margin-right: 0.25rem;" aria-hidden="true"></i> Versi {{ $latestRelease->version_name }} (Build {{ $latestRelease->version_code }})
                                </span>
                                @if($latestRelease->formatted_file_size !== '-')
                                    <span style="background-color: var(--primary-light); color: var(--primary); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 700;">
                                        <i class="fas fa-file-archive mr-1" style="margin-right: 0.25rem;" aria-hidden="true"></i> {{ $latestRelease->formatted_file_size }}
                                    </span>
                                @endif
                                <span style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); color: var(--text-secondary); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem;">
                                    <i class="fas fa-mobile-alt mr-1" style="margin-right: 0.25rem;" aria-hidden="true"></i> {{ $latestRelease->min_android_version ?? 'Android 7.0+' }}
                                </span>
                                <span style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); color: var(--text-secondary); padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); font-size: 0.75rem;">
                                    <i class="fas fa-calendar-alt mr-1" style="margin-right: 0.25rem;" aria-hidden="true"></i> {{ $latestRelease->formatted_release_date }}
                                </span>
                            </div>

                            @if(!empty($latestRelease->release_notes))
                                <div style="background-color: var(--bg-section-alt); border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 0.75rem 1rem; font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 1rem;">
                                    <strong><i class="fas fa-bullhorn mr-1 text-primary" style="color: var(--primary); margin-right: 0.25rem;" aria-hidden="true"></i> Catatan Rilis:</strong>
                                    <div style="margin-top: 0.25rem;">{!! nl2br(e($latestRelease->release_notes)) !!}</div>
                                </div>
                            @endif

                            @if(!empty($latestRelease->sha256_checksum))
                                <p style="font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 0;">
                                    <i class="fas fa-shield-alt mr-1" style="color: var(--status-success); margin-right: 0.25rem;" aria-hidden="true"></i> Integritas berkas rilis dapat diverifikasi dengan nilai checksum SHA-256 resmi berikut:
                                    <span class="d-block text-xs font-mono text-muted mt-1" style="font-size: 0.6875rem; font-family: monospace; word-break: break-all; color: var(--text-secondary); display: block; margin-top: 0.25rem;">
                                        SHA-256: {{ $latestRelease->sha256_checksum }}
                                    </span>
                                </p>
                            @endif
                        @else
                            <div style="background-color: var(--status-warning-bg); border: 1px solid #FDE68A; border-radius: var(--radius-sm); padding: 0.85rem 1rem; font-size: 0.8125rem; color: #78350F; margin-bottom: 0.5rem;">
                                <i class="fas fa-info-circle mr-1" style="color: var(--status-warning); margin-right: 0.25rem;" aria-hidden="true"></i>
                                Berkas APK rilis aktif belum dipublikasikan di portal saat ini. Apabila Anda membutuhkan aplikasi segera, silakan hubungi petugas Puskesmas pembina atau Administrator TB Care.
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-5" style="flex: 1 1 240px; padding: 0.5rem; text-align: center;">
                        <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-primary w-100 py-3 shadow-sm" style="width: 100%; padding: 0.875rem 1.25rem; font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem;" data-analytics="android-download" data-analytics-name="Download APK Section" @if(!empty($latestRelease) && $latestRelease->isAvailable()) data-analytics-version="{{ $latestRelease->version_name }}" @endif>
                            <i class="fab fa-android fa-lg" aria-hidden="true"></i>
                            <span>{{ $settings['download_cta_label'] ?? 'Unduh Aplikasi TB Care' }}</span>
                        </a>
                        <small style="color: var(--text-secondary); display: block; font-size: 0.75rem; margin-top: 0.5rem;">
                            @if(!empty($latestRelease) && $latestRelease->isAvailable())
                                Format paket instalasi Android (.APK) resmi untuk pasien dan kader kesehatan.
                            @else
                                Distribusi langsung berkas Android (.APK) &mdash; klik untuk memeriksa ketersediaan rilis terbaru.
                            @endif
                        </small>
                    </div>
                </div>

                <!-- Panduan Instalasi APK Android yang Aman (Phase 9.5L) -->
                <div class="apk-install-guide mt-4 pt-3" style="border-top: 1px solid var(--border-color); margin-top: 1.5rem; padding-top: 1.25rem;">
                    <div style="font-size: 0.875rem; font-weight: 700; color: var(--text-heading); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-shield-virus text-primary" style="color: var(--primary);" aria-hidden="true"></i>
                        <span>Panduan Pemasangan Berkas APK Resmi TB Care</span>
                    </div>
                    <div class="install-steps-row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.75rem;">
                        <div style="background-color: var(--bg-section-alt); padding: 0.75rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                            <span style="font-weight: 700; color: var(--primary); font-size: 0.8125rem;">Langkah 1:</span>
                            <p style="font-size: 0.75rem; color: var(--text-secondary); margin: 0.25rem 0 0 0;">Unduh berkas APK resmi melalui tombol <strong>Unduh Aplikasi TB Care</strong> di atas.</p>
                        </div>
                        <div style="background-color: var(--bg-section-alt); padding: 0.75rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                            <span style="font-weight: 700; color: var(--primary); font-size: 0.8125rem;">Langkah 2:</span>
                            <p style="font-size: 0.75rem; color: var(--text-secondary); margin: 0.25rem 0 0 0;">Buka file yang telah selesai diunduh dari bilah notifikasi atau folder <em>Download</em>.</p>
                        </div>
                        <div style="background-color: var(--bg-section-alt); padding: 0.75rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                            <span style="font-weight: 700; color: var(--primary); font-size: 0.8125rem;">Langkah 3:</span>
                            <p style="font-size: 0.75rem; color: var(--text-secondary); margin: 0.25rem 0 0 0;">Jika diminta izin, aktifkan izin instalasi untuk peramban (browser) yang Anda gunakan saat ini.</p>
                        </div>
                        <div style="background-color: var(--bg-section-alt); padding: 0.75rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                            <span style="font-weight: 700; color: var(--primary); font-size: 0.8125rem;">Langkah 4:</span>
                            <p style="font-size: 0.75rem; color: var(--text-secondary); margin: 0.25rem 0 0 0;">Tekan <strong>Instal</strong> dan buka aplikasi TB Care untuk masuk menggunakan akun Anda.</p>
                        </div>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin: 0.75rem 0 0 0;">
                        <i class="fas fa-lock" style="color: var(--primary); margin-right: 0.25rem;" aria-hidden="true"></i>
                        Catatan keamanan: Gunakan hanya berkas <code>.apk</code> dari portal resmi ini. Anda tidak perlu menonaktifkan Google Play Protect; setelah pemasangan selesai, Anda dapat menutup kembali izin instalasi pada peramban.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

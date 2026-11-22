<!-- SECTION — ANDROID APK DOWNLOAD MANAGEMENT -->
<section id="download" class="landing-section landing-section-alt" aria-labelledby="downloadTitle">
    <div class="landing-container">
        <div class="section-header mb-4">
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

        <div style="max-width: 860px; margin: 0 auto;">
            <div class="card p-4 p-md-5 border-0 shadow-sm" style="background-color: #FFFFFF; border-radius: var(--radius-md); border: 1px solid var(--border-color) !important;">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3 text-success" style="font-size: 2.75rem;">
                                <i class="fab fa-android"></i>
                            </div>
                            <div>
                                <h3 class="h5 font-weight-bold mb-1 text-dark">TB Care Mobile untuk Pasien & Kader</h3>
                                <p class="text-xs text-muted mb-0">Platform Android Resmi &bull; Universitas Muhammadiyah Tasikmalaya</p>
                            </div>
                        </div>

                        @if(!empty($latestRelease))
                            <!-- Metadata Rilis Versi Aktif -->
                            <div class="d-flex flex-wrap gap-2 mb-3 text-xs">
                                <span class="badge badge-success px-2 py-1 font-weight-bold">
                                    <i class="fas fa-tag mr-1"></i> Versi {{ $latestRelease->version_name }} (Build {{ $latestRelease->version_code }})
                                </span>
                                @if($latestRelease->formatted_file_size !== '-')
                                    <span class="badge badge-info px-2 py-1 font-weight-bold">
                                        <i class="fas fa-file-archive mr-1"></i> {{ $latestRelease->formatted_file_size }}
                                    </span>
                                @endif
                                <span class="badge badge-light border px-2 py-1 text-muted">
                                    <i class="fas fa-mobile-alt mr-1"></i> {{ $latestRelease->min_android_version ?? 'Android 7.0+' }}
                                </span>
                                <span class="badge badge-light border px-2 py-1 text-muted">
                                    <i class="fas fa-calendar-alt mr-1"></i> {{ $latestRelease->formatted_release_date }}
                                </span>
                            </div>

                            @if(!empty($latestRelease->release_notes))
                                <div class="p-3 mb-3 rounded text-xs text-secondary" style="background-color: var(--bg-section); border: 1px solid var(--border-color);">
                                    <strong><i class="fas fa-bullhorn mr-1 text-primary"></i> Catatan Rilis:</strong>
                                    <div class="mt-1">{!! nl2br(e($latestRelease->release_notes)) !!}</div>
                                </div>
                            @endif
                        @else
                            <div class="p-3 mb-3 rounded text-xs text-muted" style="background-color: var(--bg-section); border: 1px solid var(--border-color);">
                                <i class="fas fa-info-circle mr-1 text-primary"></i>
                                Paket rilis APK terbaru dikelola langsung oleh Administrator melalui sistem TB Care Web.
                            </div>
                        @endif

                        <p class="text-xs text-muted mb-0">
                            <i class="fas fa-shield-alt text-success mr-1"></i> Bebas malware, diverifikasi oleh sistem checksum SHA-256 UMTAS.
                        </p>
                    </div>

                    <div class="col-lg-5 text-lg-right text-center">
                        <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-primary w-100 py-3 mb-2 shadow-sm font-weight-bold" style="font-size: 1rem;" data-analytics="android-download" data-analytics-name="Download APK Section" @if(!empty($latestRelease)) data-analytics-version="{{ $latestRelease->version_name }}" @endif>
                            <i class="fab fa-google-play fa-lg mr-2" aria-hidden="true"></i>
                            <span>{{ $settings['download_cta_label'] ?? 'Download Aplikasi Android' }}</span>
                        </a>
                        <small class="text-muted d-block text-xs mt-2">
                            Memerlukan izin pemasangan aplikasi dari sumber tepercaya pada pengaturan Android.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

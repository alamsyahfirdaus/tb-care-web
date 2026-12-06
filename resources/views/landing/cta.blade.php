<!-- SECTION 11 — FINAL CALL TO ACTION (Solid #2955ae) -->
<section id="cta" class="final-cta-section" aria-labelledby="finalCtaTitle">
    <div class="landing-container">
        <div class="final-cta-box" data-aos="fade-up">
            <h2 id="finalCtaTitle" class="final-cta-title">
                {{ $settings['cta_title'] ?? 'Mari Dukung Perjalanan Pengobatan TB yang Lebih Terarah.' }}
            </h2>
            <p class="final-cta-desc">
                {{ $settings['cta_desc'] ?? 'Akses TB Care untuk mendukung informasi, pemantauan, dan pendampingan pengobatan Tuberkulosis. Bersama kita wujudkan masyarakat yang sehat dan bebas dari Tuberkulosis.' }}
            </p>
            @php
                $ctaDownloadLabel = $settings['cta_download_label'] ?? '';
                if ($ctaDownloadLabel === '' || $ctaDownloadLabel === 'Unduh Aplikasi TB Care' || $ctaDownloadLabel === 'Unduh Aplikasi Android (APK)') {
                    $ctaDownloadLabel = 'Unduh TB Care Android';
                }

                $ctaLoginLabel = $settings['cta_primary_label'] ?? '';
                if ($ctaLoginLabel === '' || $ctaLoginLabel === 'Masuk ke TB Care') {
                    $ctaLoginLabel = 'Login Admin & Petugas';
                }
            @endphp

            <div class="final-cta-actions">
                <a href="/app/" class="btn-landing btn-landing-light" data-analytics="web-app-open" data-analytics-name="Final CTA Buka TB Care Web">
                    <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    <span>Buka TB Care Web</span>
                </a>

                <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-light" data-analytics="android-download" data-analytics-name="Final CTA Unduh TB Care Android">
                    <i class="fab fa-android" aria-hidden="true"></i>
                    <span>{{ $ctaDownloadLabel }}</span>
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn-landing btn-landing-outline-inverse" data-analytics="primary-cta" data-analytics-name="Final CTA Buka Dashboard">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                        <span>Buka Dashboard</span>
                    </a>
                @else
                    <a href="{{ $settings['hero_primary_url'] ?? route('login') }}" class="btn-landing btn-landing-outline-inverse" data-analytics="primary-cta" data-analytics-name="{{ $ctaLoginLabel }}">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>{{ $ctaLoginLabel }}</span>
                    </a>
                @endauth

                <a href="https://wa.me/{{ $settings['contact_phone'] ?? '62893829624' }}" target="_blank" rel="noopener noreferrer" class="btn-landing btn-landing-ghost-inverse" data-analytics="secondary-cta" data-analytics-name="Final CTA WhatsApp Bantuan">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    <span>Hubungi Layanan Bantuan</span>
                </a>
            </div>
        </div>
    </div>
</section>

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
            <div class="final-cta-actions">
                <a href="{{ route('landing.download_android') }}" class="btn-landing btn-landing-light" data-analytics="android-download" data-analytics-name="Final CTA Unduh Android">
                    <i class="fab fa-google-play" aria-hidden="true"></i>
                    <span>{{ $settings['cta_download_label'] ?? 'Unduh Aplikasi TB Care' }}</span>
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn-landing btn-landing-outline text-white border-white" style="color: #FFFFFF !important; border-color: rgba(255, 255, 255, 0.7);" data-analytics="primary-cta" data-analytics-name="Final CTA Buka Dashboard">
                        <i class="fas fa-th-large" aria-hidden="true"></i>
                        <span>Buka Dashboard</span>
                    </a>
                @else
                    <a href="{{ $settings['hero_primary_url'] ?? route('login') }}" class="btn-landing btn-landing-outline text-white border-white" style="color: #FFFFFF !important; border-color: rgba(255, 255, 255, 0.7);" data-analytics="primary-cta" data-analytics-name="{{ $settings['cta_primary_label'] ?? 'Masuk ke TB Care' }}">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>{{ $settings['cta_primary_label'] ?? 'Masuk ke TB Care' }}</span>
                    </a>
                @endauth

                <a href="https://wa.me/{{ $settings['contact_phone'] ?? '62893829624' }}" target="_blank" rel="noopener noreferrer" class="btn-landing btn-landing-outline text-white border-white" style="color: #FFFFFF !important; border-color: rgba(255, 255, 255, 0.7);" data-analytics="secondary-cta" data-analytics-name="Final CTA WhatsApp Bantuan">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    <span>Hubungi Layanan Bantuan</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 12 — FOOTER (SoftLand 4-Column Adaptation) -->
<footer id="footer" class="landing-footer" role="contentinfo">
    <div class="landing-container">
        <div class="footer-grid">
            <!-- Brand & Pengembang UMTAS -->
            <div class="footer-brand">
                <div class="footer-brand-title d-flex align-items-center" style="display: flex; align-items: center; gap: 0.625rem;">
                    <img src="{{ !empty($settings['logo_url']) ? asset('storage/' . $settings['logo_url']) : asset('assets/img/tbcare.png') }}"
                         alt="{{ $settings['app_name'] ?? 'TB Care' }}"
                         width="32"
                         height="32"
                         style="object-fit: contain;">
                    <span>{{ $settings['app_name'] ?? 'TB Care' }}</span>
                </div>
                <p class="footer-brand-desc">
                    {{ $settings['short_description'] ?? 'Sistem informasi dan pendampingan pengobatan Tuberkulosis terintegrasi. Inovasi teknologi kesehatan persembahan Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendukung percepatan eliminasi TB.' }}
                </p>
                {{-- <div class="footer-contact-item">
                    <i class="fas fa-university footer-contact-icon" aria-hidden="true"></i>
                    <span>LPPM &amp; Fakultas Ilmu Kesehatan, UMTAS</span>
                </div> --}}
            </div>

            <!-- Tautan Navigasi Cepat -->
            <div>
                <h4 class="footer-col-title">Navigasi</h4>
                <ul class="footer-links-list">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang TB Care</a></li>
                    <li><a href="#fitur">Fitur Unggulan</a></li>
                    <li><a href="#alur">Alur Pendampingan</a></li>
                    <li><a href="#manfaat">Manfaat Pengguna</a></li>
                    <li><a href="#download">Unduh Android</a></li>
                    <li><a href="#faq">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <!-- Regulasi & Akses -->
            <div>
                <h4 class="footer-col-title">Akses &amp; Privasi</h4>
                <ul class="footer-links-list">
                    <li>
                        <a href="{{ route('privacy-policy') }}">
                            Kebijakan Privasi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('account-deletion') }}">
                            Hapus Akun
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}">
                                Panel Dashboard
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}">
                                Login Petugas &amp; Admin
                            </a>
                        </li>
                    @endauth
                    <li>
                        <a href="{{ route('landing.download_android') }}">
                            Unduh TB Care APK
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kontak & Layanan Informasi -->
            <div>
                <h4 class="footer-col-title">Kontak Resmi</h4>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt footer-contact-icon" aria-hidden="true"></i>
                    <span>{{ $settings['contact_address'] ?? 'Jl. Tamansari No. 20, Kota Tasikmalaya, Jawa Barat, 46196' }}</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fab fa-whatsapp footer-contact-icon" aria-hidden="true"></i>
                    <a href="https://wa.me/{{ $settings['contact_phone'] ?? '62893829624' }}" target="_blank" rel="noopener noreferrer" style="color: #CBD5E1;">
                        WhatsApp Hotline Bantuan
                    </a>
                </div>
                @if(!empty($settings['contact_email']))
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope footer-contact-icon" aria-hidden="true"></i>
                        <a href="mailto:{{ $settings['contact_email'] }}" style="color: #CBD5E1;">
                            {{ $settings['contact_email'] }}
                        </a>
                    </div>
                @endif
                <div class="footer-contact-item">
                    <i class="fas fa-globe footer-contact-icon" aria-hidden="true"></i>
                    <a href="{{ $settings['website_url'] ?? 'https://tbcare.umtas.ac.id' }}" target="_blank" rel="noopener noreferrer" style="color: #CBD5E1;">
                        {{ parse_url($settings['website_url'] ?? 'https://tbcare.umtas.ac.id', PHP_URL_HOST) }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom">
            <div>
                {{ $settings['copyright_text'] ?? ('© ' . date('Y') . ' TB Care — Universitas Muhammadiyah Tasikmalaya. Seluruh hak cipta dilindungi.') }}
            </div>
            <div>
                Dirancang untuk Kepatuhan &amp; Keselamatan Pasien Tuberkulosis
            </div>
        </div>
    </div>
</footer>

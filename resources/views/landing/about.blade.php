<!-- SECTION 3 — ABOUT TB CARE (SoftLand Split Layout) -->
<section id="tentang" class="landing-section landing-section-alt" aria-labelledby="aboutTitle">
    <div class="landing-container">
        <div class="about-grid">
            <!-- Left Narrative Column -->
            <div class="about-content" data-aos="fade-up" data-aos-delay="100">
                <div class="section-badge">
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <span>{{ $settings['about_badge'] ?? 'Tentang Platform' }}</span>
                </div>

                <h2 id="aboutTitle" class="section-title">
                    {{ $settings['about_title'] ?? 'Mengenal TB Care' }}
                </h2>

                <p class="about-lead">
                    {{ $settings['about_lead'] ?? 'TB Care adalah platform digital terintegrasi yang diinisiasi oleh Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendampingi pasien, keluarga (PMO), kader kesehatan, dan petugas Puskesmas dalam memastikan pengobatan Tuberkulosis berjalan teratur hingga tuntas sembuh.' }}
                </p>

                <p class="about-text">
                    {{ $settings['about_desc_1'] ?? 'Pengobatan Tuberkulosis membutuhkan waktu minimal 6 bulan tanpa terputus. Ketidakteraturan minum obat atau putus berobat di tengah jalan sangat berisiko menyebabkan bakteri bermutasi menjadi kebal obat (TB Resisten Obat / MDR-TB), yang proses penyembuhannya jauh lebih berat dan panjang.' }}
                </p>

                <p class="about-text">
                    {{ $settings['about_desc_2'] ?? 'Hadir sebagai jembatan komunikasi dan pengawasan yang humanis, TB Care membantu mengatasi kendala jarak, keterbatasan waktu kunjungan tatap muka, dan stigma di masyarakat dengan menyediakan sarana pemantauan harian yang mudah diakses dari smartphone pasien maupun dashboard petugas.' }}
                </p>

                <div class="about-features-list">
                    <div class="about-feature-item">
                        <div class="about-feature-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                        <div>
                            <strong>Bagi Pasien &amp; Keluarga (PMO):</strong> {{ $settings['about_patient_note'] ?? 'Pengingat minum obat harian, grafik kemajuan terapi, dan sarana konsultasi privat dengan petugas pendamping.' }}
                        </div>
                    </div>
                    <div class="about-feature-item">
                        <div class="about-feature-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                        <div>
                            <strong>Bagi Kader Kesehatan Lapangan:</strong> Mendukung verifikasi kepatuhan minum obat di wilayah binaan dan pelacakan kontak erat secara terkoordinasi.
                        </div>
                    </div>
                    <div class="about-feature-item">
                        <div class="about-feature-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
                        <div>
                            <strong>Bagi Petugas Puskesmas (PJTB):</strong> {{ $settings['about_officer_note'] ?? 'Mempermudah evaluasi kohort kepatuhan pengobatan, deteksi dini pasien perlu pendampingan khusus, dan pencatatan kunjungan kontrol.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Visual & Academic Credential Card -->
            <div class="about-card-banner" data-aos="fade-up" data-aos-delay="200">
                <div class="umtas-banner-logo">
                    <div class="umtas-badge-icon" aria-hidden="true">
                        <i class="fas fa-university"></i>
                    </div>
                    <div>
                        <div class="umtas-title">Universitas Muhammadiyah Tasikmalaya</div>
                        <div class="umtas-sub">Inovasi Pengabdian Masyarakat &amp; Kesehatan Digital</div>
                    </div>
                </div>

                <p class="text-sm text-secondary mb-4" style="font-size: 0.875rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem;">
                    Dikembangkan melalui kolaborasi akademisi, tenaga keperawatan, dokter, dan praktisi teknologi informasi UMTAS guna mendukung percepatan eliminasi Tuberkulosis di Indonesia sesuai strategi nasional Kemenkes RI.
                </p>

                <div class="stat-pills-grid">
                    <div class="stat-pill-item">
                        <div class="stat-pill-num">Min. 6 Bulan</div>
                        <div class="stat-pill-label">Durasi Terapi Standar Lini Pertama</div>
                    </div>
                    <div class="stat-pill-item">
                        <div class="stat-pill-num">Terproteksi</div>
                        <div class="stat-pill-label">Akses Berbasis Peran &amp; Wilayah (RBAC)</div>
                    </div>
                    <div class="stat-pill-item">
                        <div class="stat-pill-num">2 Arah</div>
                        <div class="stat-pill-label">Komunikasi Pasien, Kader &amp; Faskes</div>
                    </div>
                    <div class="stat-pill-item">
                        <div class="stat-pill-num">Terintegrasi</div>
                        <div class="stat-pill-label">Pemantauan Kepatuhan Harian</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

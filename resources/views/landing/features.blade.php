<!-- SECTION 5 — FEATURES (SoftLand Clinical Features Showcase) -->
<section id="fitur" class="landing-section landing-section-alt" aria-labelledby="featuresTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-cubes" aria-hidden="true"></i>
                <span>Fitur Unggulan</span>
            </div>
            <h2 id="featuresTitle" class="section-title">
                Fitur untuk Mendukung Perjalanan Pengobatan
            </h2>
            <p class="section-subtitle">
                Seluruh fitur dirancang spesifik berdasarkan alur penanganan klinis resmi untuk memastikan setiap dosis obat diminum tepat waktu hingga pasien dinyatakan sembuh.
            </p>
        </div>

        <div class="features-grid" data-aos="fade-up" data-aos-delay="100">
            @forelse($features ?? [] as $feature)
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true">
                        <i class="{{ $feature->icon ?? 'fas fa-pills' }}"></i>
                    </div>
                    <h3 class="feature-title">{{ $feature->title }}</h3>
                    <p class="feature-desc">
                        {{ $feature->description }}
                    </p>
                </div>
            @empty
                <!-- Fallback 6 Authentic Clinical Features -->
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-pills"></i></div>
                    <h3 class="feature-title">Monitoring Pengobatan OAT</h3>
                    <p class="feature-desc">Pasien dapat mengonfirmasi asupan obat harian dengan mengunggah bukti foto minum obat yang diverifikasi langsung oleh kader kesehatan dan petugas Puskesmas.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-bell"></i></div>
                    <h3 class="feature-title">Pengingat Minum Obat Tepat Waktu</h3>
                    <p class="feature-desc">Notifikasi otomatis berulang mengingatkan waktu minum obat setiap hari sesuai jadwal yang ditetapkan dokter guna mencegah keterlambatan dosis.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-chart-line"></i></div>
                    <h3 class="feature-title">Riwayat Pengobatan & Kepatuhan</h3>
                    <p class="feature-desc">Visualisasi kalender kepatuhan minum obat secara transparan, memudahkan pasien dan keluarga memantau progres terapi menuju kesembuhan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-calendar-check"></i></div>
                    <h3 class="feature-title">Jadwal Kontrol & Kunjungan Faskes</h3>
                    <p class="feature-desc">Informasi jadwal kontrol rutin ke Puskesmas, pengambilan ulang paket obat OAT, dan tanggal evaluasi pemeriksaan dahak mikroskopis berkala.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-comments"></i></div>
                    <h3 class="feature-title">Pendampingan Petugas & Komunikasi</h3>
                    <p class="feature-desc">Saluran komunikasi dua arah yang aman antara pasien dengan kader PMO dan tenaga kesehatan Puskesmas untuk konsultasi efek samping obat.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-book-medical"></i></div>
                    <h3 class="feature-title">Pusat Informasi & Edukasi TB</h3>
                    <p class="feature-desc">Akses materi literasi kesehatan mengenai etika batuk, penularan, asupan nutrisi penunjang, dan pencegahan TB resisten obat yang tervalidasi medis.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

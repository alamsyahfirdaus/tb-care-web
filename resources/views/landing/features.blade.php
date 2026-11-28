<!-- SECTION 5 — FEATURES (SoftLand Clinical Features Showcase) -->
<section id="fitur" class="landing-section landing-section-alt" aria-labelledby="featuresTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <h2 id="featuresTitle" class="section-title">
                Fitur untuk Mendukung Perjalanan Pengobatan
            </h2>
            <p class="section-subtitle">
                Fitur-fitur TB Care dirancang untuk mendukung pasien meminum obat secara teratur dan memudahkan koordinasi bersama kader serta petugas Puskesmas.
            </p>
        </div>

        <div class="features-grid" data-aos="fade-up" data-aos-delay="100">
            @forelse($features ?? [] as $feature)
                <div class="feature-card">
                    <h3 class="feature-title">{{ $feature->title }}</h3>
                    <p class="feature-desc">
                        {{ $feature->description }}
                    </p>
                </div>
            @empty
                <!-- Fallback 6 Authentic Clinical Features -->
                <div class="feature-card">
                    <h3 class="feature-title">Monitoring Pengobatan OAT</h3>
                    <p class="feature-desc">Pasien mencatat konfirmasi minum obat harian dengan unggahan foto bukti obat yang diperiksa oleh kader kesehatan dan petugas Puskesmas.</p>
                </div>
                <div class="feature-card">
                    <h3 class="feature-title">Pengingat Minum Obat Tepat Waktu</h3>
                    <p class="feature-desc">Pengingat terjadwal di perangkat Android sesuai jam minum obat yang disepakati, dilengkapi dukungan pengingat dari kader pembina.</p>
                </div>
                <div class="feature-card">
                    <h3 class="feature-title">Riwayat Pengobatan &amp; Kepatuhan</h3>
                    <p class="feature-desc">Rekam jejak asupan obat dan persentase kepatuhan per episode terapi tersimpan rapi untuk membantu pemantauan bersama tenaga kesehatan.</p>
                </div>
                <div class="feature-card">
                    <h3 class="feature-title">Jadwal Kontrol &amp; Kunjungan Faskes</h3>
                    <p class="feature-desc">Informasi jadwal kontrol rutin ke Puskesmas pembina, catatan kunjungan petugas, serta pengingat jadwal kontrol pada aplikasi.</p>
                </div>
                <div class="feature-card">
                    <h3 class="feature-title">Pendampingan Petugas &amp; Komunikasi</h3>
                    <p class="feature-desc">Saluran percakapan langsung antara pasien dengan kader PMO dan petugas Puskesmas pembina untuk koordinasi pendampingan (bukan layanan darurat medis).</p>
                </div>
                <div class="feature-card">
                    <h3 class="feature-title">Pusat Informasi &amp; Edukasi TB</h3>
                    <p class="feature-desc">Kumpulan materi informasi TB berupa gambar infografis dan video edukatif yang dipublikasikan oleh pengelola dan petugas kesehatan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

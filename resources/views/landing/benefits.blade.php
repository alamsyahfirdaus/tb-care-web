<!-- SECTION 7 — USER BENEFITS (SoftLand 2-Role Comparison Grid) -->
<section id="manfaat" class="landing-section" aria-labelledby="benefitsTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-hand-holding-medical" aria-hidden="true"></i>
                <span>Manfaat Pengguna</span>
            </div>
            <h2 id="benefitsTitle" class="section-title">
                Dirancang untuk Mendukung Pasien dan Petugas Kesehatan
            </h2>
            <p class="section-subtitle">
                Solusi kesehatan digital yang berfokus pada kemudahan pengguna, meningkatkan angka kesembuhan dan menurunkan risiko drop out pengobatan.
            </p>
        </div>

        <div class="benefits-grid" data-aos="fade-up" data-aos-delay="100">
            <!-- 1. Pasien & Keluarga -->
            <div class="benefit-card">
                <div class="benefit-role-tag">
                    <i class="fas fa-user-injured" aria-hidden="true"></i>
                    <span>Untuk Pasien &amp; Keluarga (PMO)</span>
                </div>
                <h3 class="benefit-card-title">Kenyamanan &amp; Disiplin Menuju Kesembuhan</h3>
                <ul class="benefit-items-list">
                    @forelse($benefits['pasien'] ?? [] as $b)
                        <li class="benefit-list-item">
                            <i class="{{ $b->icon ?? 'fas fa-check-circle' }} benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>{{ $b->title }}:</strong> {{ $b->description }}</span>
                        </li>
                    @empty
                        <li class="benefit-list-item">
                            <i class="fas fa-check-circle benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>Pengingat Tepat Waktu:</strong> Mengurangi kecemasan terlupa minum obat berkat alarm terjadwal setiap hari.</span>
                        </li>
                        <li class="benefit-list-item">
                            <i class="fas fa-check-circle benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>Privasi &amp; Keamanan Terjaga:</strong> Seluruh data riwayat pengobatan tersimpan secara terenkripsi dan terlindungi.</span>
                        </li>
                        <li class="benefit-list-item">
                            <i class="fas fa-check-circle benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>Konsultasi Bebas Stigma:</strong> Komunikasi langsung dengan kader kesehatan dan petugas Puskesmas pendamping secara privat.</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <!-- 2. Petugas Kesehatan -->
            <div class="benefit-card">
                <div class="benefit-role-tag">
                    <i class="fas fa-user-md" aria-hidden="true"></i>
                    <span>Untuk Petugas Kesehatan &amp; Puskesmas</span>
                </div>
                <h3 class="benefit-card-title">Efisiensi Monitoring &amp; Intervensi Cepat</h3>
                <ul class="benefit-items-list">
                    @forelse($benefits['petugas'] ?? [] as $b)
                        <li class="benefit-list-item">
                            <i class="{{ $b->icon ?? 'fas fa-check-circle' }} benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>{{ $b->title }}:</strong> {{ $b->description }}</span>
                        </li>
                    @empty
                        <li class="benefit-list-item">
                            <i class="fas fa-check-circle benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>Monitoring Kohort Real-Time:</strong> Mengawasi status seluruh pasien TB di wilayah kerja faskes secara terpadu.</span>
                        </li>
                        <li class="benefit-list-item">
                            <i class="fas fa-check-circle benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>Deteksi Dini Mangkir Obat:</strong> Mengetahui pasien yang belum mengonfirmasi asupan obat sebelum terlewat lebih dari 24 jam.</span>
                        </li>
                        <li class="benefit-list-item">
                            <i class="fas fa-check-circle benefit-check-icon" aria-hidden="true"></i>
                            <span><strong>Koordinasi Kader Terarah:</strong> Menugaskan pelacakan lapangan ke alamat pasien secara cepat dan sistematis.</span>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 6 — USER BENEFITS -->
<section id="manfaat" class="landing-section" aria-labelledby="benefitsTitle">
    <div class="landing-container">
        <div class="section-header">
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

        <div class="benefits-grid">
            <!-- 1. Pasien & Keluarga -->
            <div class="benefit-card">
                <div class="benefit-role-tag">
                    <i class="fas fa-user-injured" aria-hidden="true"></i>
                    <span>Untuk Pasien &amp; Keluarga (PMO)</span>
                </div>
                <h3 class="benefit-card-title">Kenyamanan & Disiplin Menuju Kesembuhan</h3>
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
                    @endforelse
                </ul>
            </div>

            <!-- 2. Petugas Kesehatan -->
            <div class="benefit-card">
                <div class="benefit-role-tag">
                    <i class="fas fa-user-md" aria-hidden="true"></i>
                    <span>Untuk Petugas Kesehatan &amp; Puskesmas</span>
                </div>
                <h3 class="benefit-card-title">Efisiensi Monitoring & Intervensi Cepat</h3>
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
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>

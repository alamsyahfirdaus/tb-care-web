<!-- SECTION 7 — USER BENEFITS (SoftLand 2-Role Comparison Grid) -->
<section id="manfaat" class="landing-section" aria-labelledby="benefitsTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <h2 id="benefitsTitle" class="section-title">
                Dirancang untuk Mendukung Pasien dan Petugas Kesehatan
            </h2>
            <p class="section-subtitle">
                Solusi kesehatan digital yang berfokus pada kemudahan penggunaan untuk membantu keteraturan minum obat dan pendampingan pasien.
            </p>
        </div>

        <div class="benefits-grid" data-aos="fade-up" data-aos-delay="100">
            <!-- 1. Pasien & Keluarga -->
            <div class="benefit-card">
                <div class="benefit-role-tag">
                    <span>Untuk Pasien &amp; Keluarga (PMO)</span>
                </div>
                <h3 class="benefit-card-title">Kenyamanan &amp; Disiplin Menuju Kesembuhan</h3>
                <ul class="benefit-items-list">
                    @forelse($benefits['pasien'] ?? [] as $b)
                        <li class="benefit-list-item">
                            <span><strong>{{ $b->title }}:</strong> {{ $b->description }}</span>
                        </li>
                    @empty
                        <li class="benefit-list-item">
                            <span><strong>Pengingat Tepat Waktu:</strong> Membantu pasien dan keluarga mengingat jadwal minum obat melalui alarm harian pada perangkat Android.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Pantauan Progres Nyata:</strong> Pasien dan keluarga dapat meninjau riwayat konfirmasi minum obat serta ringkasan episode terapi yang sedang berjalan.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Privasi &amp; Kerahasiaan Terlindungi:</strong> Akses data dibatasi menggunakan kontrol berbasis peran (RBAC) sehingga hanya terbaca oleh pasien serta petugas/kader berwenang.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Dukungan Moral Tanpa Stigma:</strong> Sarana komunikasi langsung dengan kader pembina dan petugas Puskesmas membantu pasien tetap termotivasi.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Skrining Kontak Serumah:</strong> Memfasilitasi pencatatan dan skrining gejala anggota keluarga serumah agar risiko penularan dapat ditindaklanjuti lebih awal.</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <!-- 2. Petugas Kesehatan -->
            <div class="benefit-card">
                <div class="benefit-role-tag">
                    <span>Untuk Petugas Kesehatan &amp; Puskesmas</span>
                </div>
                <h3 class="benefit-card-title">Efisiensi Monitoring &amp; Intervensi Terarah</h3>
                <ul class="benefit-items-list">
                    @forelse($benefits['petugas'] ?? [] as $b)
                        <li class="benefit-list-item">
                            <span><strong>{{ $b->title }}:</strong> {{ $b->description }}</span>
                        </li>
                    @empty
                        <li class="benefit-list-item">
                            <span><strong>Monitoring Kohort Terpadu:</strong> Memantau status kepatuhan pengobatan pasien TB di wilayah kerja faskes secara terorganisir dari dashboard web maupun mobile.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Deteksi Dini Pasien Perlu Pendampingan:</strong> Menampilkan daftar pasien yang belum mengirim konfirmasi minum obat hari ini agar tindak lanjut kader lebih tepat sasaran.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Sinergi Kader di Lapangan:</strong> Memudahkan penugasan kader berdasarkan wilayah desa/kelurahan binaan serta verifikasi kepatuhan harian.</span>
                        </li>
                        <li class="benefit-list-item">
                            <span><strong>Rekapitulasi Data Terstruktur:</strong> Menyediakan data pengobatan, kunjungan kontrol, dan riwayat konfirmasi yang tertata untuk mendukung evaluasi program TB faskes.</span>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>

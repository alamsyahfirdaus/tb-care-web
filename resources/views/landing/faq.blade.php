<!-- SECTION 10 — FAQ (SoftLand Accordion Adaptation) -->
<section id="faq" class="landing-section landing-section-alt" aria-labelledby="faqTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <h2 id="faqTitle" class="section-title">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="section-subtitle">
                Informasi seputar penggunaan aplikasi, alur pendampingan pengobatan, dan perlindungan privasi data pasien.
            </p>
        </div>

        <div class="faq-wrapper" data-aos="fade-up" data-aos-delay="100">
            <div class="faq-accordion" role="region" aria-label="Daftar Pertanyaan Umum">
                @forelse($faqs ?? [] as $idx => $faq)
                    @php
                        $qLower = strtolower($faq->question ?? '');
                        if (str_contains($qLower, 'apa itu aplikasi') || str_contains($qLower, 'siapa saja')) {
                            $faqCategory = 'Tentang TB Care';
                        } elseif (str_contains($qLower, 'akun') || str_contains($qLower, 'sandi') || str_contains($qLower, 'kendala') || str_contains($qLower, 'mulai menggunakan')) {
                            $faqCategory = 'Penggunaan Aplikasi';
                        } elseif (str_contains($qLower, 'pengobatan') || str_contains($qLower, '6 bulan') || str_contains($qLower, 'dokter')) {
                            $faqCategory = 'Pengobatan';
                        } elseif (str_contains($qLower, 'privasi') || str_contains($qLower, 'rekam medis') || str_contains($qLower, 'data')) {
                            $faqCategory = 'Privasi';
                        } elseif (str_contains($qLower, 'memasang') || str_contains($qLower, 'apk') || str_contains($qLower, 'internet')) {
                            $faqCategory = 'Instalasi APK';
                        } else {
                            $faqCategory = 'Informasi Umum';
                        }
                    @endphp
                    <div class="faq-item {{ $loop->first ? 'active faq-active' : '' }}">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faqAns{{ $idx }}">
                                <span>{{ $faq->question }}</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAns{{ $idx }}" class="faq-answer faq-content">
                            <p>{!! nl2br(e($faq->answer)) !!}</p>
                        </div>
                    </div>
                @empty
                    <!-- 1. Tentang TB Care -->
                    <div class="faq-item active faq-active">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-expanded="true" aria-controls="faqAnsDefault1">
                                <span>Apa itu aplikasi TB Care dan siapa yang mengembangkannya?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault1" class="faq-answer faq-content">
                            <p>TB Care adalah platform kesehatan digital yang dikembangkan di lingkungan Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendukung pengelolaan pencatatan, pengingat minum obat, dan pendampingan pasien Tuberkulosis bersama keluarga (PMO), kader, dan petugas Puskesmas.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-expanded="false" aria-controls="faqAnsDefault2">
                                <span>Siapa saja yang dapat menggunakan aplikasi TB Care?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault2" class="faq-answer faq-content">
                            <p>TB Care digunakan oleh kelompok peran berikut:<br>
                            1. <strong>Pasien TB &amp; Keluarga (PMO):</strong> Mencatat bukti minum obat, melihat jadwal kontrol, skrining kontak serumah, dan mengakses materi edukasi.<br>
                            2. <strong>Kader Kesehatan:</strong> Memantau pasien desa binaan, memverifikasi konfirmasi asupan obat, dan mengirim pengingat.<br>
                            3. <strong>Petugas Puskesmas (PJTB):</strong> Mengelola data pengobatan, jadwal kontrol, dan pemeriksaan klinis.<br>
                            4. <strong>Dinas Kesehatan:</strong> Memantau rekapitulasi pengobatan tingkat daerah.</p>
                        </div>
                    </div>

                    <!-- 2. Penggunaan Aplikasi -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault3" aria-expanded="false">
                                <span>Bagaimana pasien mendapatkan akun dan mulai menggunakan TB Care?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault3" class="faq-answer faq-content">
                            <p>Pasien dapat didaftarkan langsung oleh petugas Puskesmas pembina atau mendaftar secara mandiri pada aplikasi TB Care Android untuk memilih Puskesmas serta domisili sehingga terhubung dengan pendampingan faskes terkait.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault4" aria-expanded="false">
                                <span>Bagaimana jika pasien lupa kata sandi atau mengalami kendala teknis aplikasi?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault4" class="faq-answer faq-content">
                            <p>Pasien dapat meminta bantuan petugas Puskesmas pembina untuk memperbarui kata sandi atau menghubungi saluran layanan bantuan resmi yang tercantum di bagian bawah halaman ini maupun halaman Kebijakan Privasi.</p>
                        </div>
                    </div>

                    <!-- 3. Pengobatan -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault5" aria-expanded="false">
                                <span>Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault5" class="faq-answer faq-content">
                            <p>Untuk terapi standar TB sensitif obat, pengobatan umumnya berlangsung minimal 6 bulan (atau lebih lama pada kasus tertentu sesuai ketetapan dokter) agar bakteri aktif maupun yang bertahan dalam tubuh tertangani tuntas dan mencegah kekambuhan serta resistensi obat.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault6" aria-expanded="false">
                                <span>Apakah aplikasi TB Care menggantikan konsultasi langsung dengan dokter?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault6" class="faq-answer faq-content">
                            <p><strong>Tidak.</strong> TB Care adalah alat bantu pencatatan, pengingat jadwal, dan komunikasi pendampingan. Aplikasi ini tidak mendiagnosis penyakit, tidak meresepkan obat, serta tidak menggantikan konsultasi dokter maupun pemeriksaan dahak di Puskesmas.</p>
                        </div>
                    </div>

                    <!-- 4. Privasi -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault7" aria-expanded="false">
                                <span>Data apa saja yang dikumpulkan dan bagaimana kerahasiaan data pasien dikelola?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault7" class="faq-answer faq-content">
                            <p>TB Care hanya mencatat data yang diperlukan untuk pendampingan pengobatan, seperti nama, NIK (identitas faskes), Puskesmas pembina, jadwal minum obat, dan riwayat konfirmasi asupan. Kata sandi di-hash (bcrypt), akses API memakai token Sanctum di atas jalur HTTPS/TLS, ID URL web dienkripsi, dan akses dibatasi berdasarkan peran serta wilayah faskes (RBAC).</p>
                        </div>
                    </div>

                    <!-- 5. Instalasi APK -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault8" aria-expanded="false">
                                <span>Bagaimana cara memasang aplikasi TB Care dan apakah membutuhkan internet setiap saat?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault8" class="faq-answer faq-content">
                            <p>Aplikasi dapat diunduh melalui berkas instalasi Android (.APK) apabila rilis aktif sudah dipublikasikan di bagian Unduh Android. Setelah masuk akun, alarm pengingat lokal tetap berbunyi saat luring (offline), sedangkan koneksi internet diperlukan saat mengirim konfirmasi foto asupan obat maupun pesan konsultasi.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

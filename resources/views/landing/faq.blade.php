<!-- SECTION 10 — FAQ (SoftLand Accordion Adaptation) -->
<section id="faq" class="landing-section landing-section-alt" aria-labelledby="faqTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-question-circle" aria-hidden="true"></i>
                <span>Tanya Jawab</span>
            </div>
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
                            <p>TB Care adalah platform kesehatan digital terintegrasi yang diinisiasi oleh civitas akademika Universitas Muhammadiyah Tasikmalaya (UMTAS). Aplikasi ini dirancang untuk mendampingi pasien, keluarga (PMO), kader kesehatan, dan petugas Puskesmas dalam memantau kepatuhan minum obat serta memastikan pengobatan Tuberkulosis berjalan tuntas.</p>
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
                            <p>TB Care digunakan secara kolaboratif oleh empat pihak:<br>
                            1. <strong>Pasien TB:</strong> Mencatat konfirmasi asupan obat, melihat jadwal kontrol, dan membaca artikel edukasi.<br>
                            2. <strong>Keluarga / Pengawas Minum Obat (PMO):</strong> Membantu mengingatkan dan mendampingi pasien minum obat di rumah.<br>
                            3. <strong>Kader Kesehatan:</strong> Memverifikasi konfirmasi asupan obat dan melakukan koordinasi penugasan wilayah binaan.<br>
                            4. <strong>Petugas Puskesmas (PJTB):</strong> Mengelola kohort pengobatan, evaluasi dahak, dan riwayat klinis pasien.</p>
                        </div>
                    </div>

                    <!-- 2. Penggunaan & Akun -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault3" aria-expanded="false">
                                <span>Bagaimana pasien mendapatkan akun dan mulai menggunakan TB Care?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault3" class="faq-answer faq-content">
                            <p>Pasien dapat didaftarkan langsung oleh petugas TB di Puskesmas pembina saat awal diagnosis dan penentuan regimen, atau mendaftar secara mandiri melalui aplikasi TB Care Mobile. Setelah terdaftar, akun pasien akan terhubung dengan faskes domisili dan kader pendamping terdekat.</p>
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
                            <p>Pasien dapat meminta bantuan kepada kader pendamping atau petugas Puskesmas pembina untuk mengatur ulang (reset) kata sandi. Pengguna juga dapat menghubungi hotline bantuan teknis melalui layanan WhatsApp resmi yang tercantum di bagian bawah halaman ini.</p>
                        </div>
                    </div>

                    <!-- 3. Pengobatan & Pendampingan Medis -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault5" aria-expanded="false">
                                <span>Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan tanpa terputus?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault5" class="faq-answer faq-content">
                            <p>Bakteri <em>Mycobacterium tuberculosis</em> membelah secara lambat dan dapat bertahan dalam keadaan dorman (tertidur) di dalam tubuh. Pengobatan standar minimal 6 bulan (fase intensif 2 bulan dan fase lanjutan 4 bulan) mutlak diperlukan untuk membasmi seluruh bakteri secara tuntas dan mencegah bakteri bermutasi menjadi kebal obat (TB Resisten Obat / MDR-TB).</p>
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
                            <p><strong>Tidak.</strong> TB Care adalah alat bantu pendampingan dan pemantauan kepatuhan pengobatan, bukan pengganti konsultasi medis tatap muka, diagnosis laboratorium, maupun keputusan terapi dokter. Pasien tetap wajib datang ke Puskesmas sesuai jadwal kontrol rutin untuk evaluasi klinis dan pemeriksaan dahak berkala.</p>
                        </div>
                    </div>

                    <!-- 4. Privasi & Keamanan Data -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault7" aria-expanded="false">
                                <span>Data apa saja yang dikumpulkan dan bagaimana kerahasiaan data pasien dikelola?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault7" class="faq-answer faq-content">
                            <p>TB Care hanya mencatat data yang relevan untuk keberhasilan terapi, seperti nama, NIK (terenkripsi), faskes pembina, jadwal minum obat, dan log konfirmasi asupan. Data dilindungi dengan kontrol hak akses berbasis peran (RBAC) dan hanya dapat diakses oleh pasien serta petugas faskes berwenang yang merawat pasien bersangkutan.</p>
                        </div>
                    </div>

                    <!-- 5. Pemasangan Aplikasi Android -->
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-controls="faqAnsDefault8" aria-expanded="false">
                                <span>Bagaimana cara memasang aplikasi TB Care dan apakah membutuhkan internet setiap saat?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault8" class="faq-answer faq-content">
                            <p>Aplikasi dapat diunduh melalui tombol <strong>Unduh Aplikasi TB Care</strong> di halaman ini. Pengingat alarm obat akan tetap berbunyi di ponsel meskipun sedang luring (offline), namun koneksi internet diperlukan saat pasien mengirimkan konfirmasi asupan obat dan berkonsultasi dengan kader/petugas.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

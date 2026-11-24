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
                    <div class="faq-item active faq-active">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-expanded="true" aria-controls="faqAnsDefault1">
                                <span>Apa itu aplikasi TB Care dan siapa yang mengembangkannya?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault1" class="faq-answer faq-content">
                            <p>TB Care adalah aplikasi kesehatan digital terintegrasi yang dikembangkan oleh civitas akademika Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendampingi pasien TB dan kader kesehatan.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question-heading">
                            <button type="button" class="faq-question-btn" aria-expanded="false" aria-controls="faqAnsDefault2">
                                <span>Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan?</span>
                                <i class="fas fa-chevron-down faq-icon faq-toggle" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div id="faqAnsDefault2" class="faq-answer faq-content">
                            <p>Bakteri penyebab TB membelah sangat lambat dan dapat bersembunyi dalam keadaan dorman. Pengobatan minimal 6 bulan tanpa terputus mutlak diperlukan untuk membunuh kuman secara tuntas dan mencegah kuman menjadi kebal obat (MDR-TB).</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

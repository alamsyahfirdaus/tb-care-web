<!-- SECTION 8 — FAQ -->
<section id="faq" class="landing-section" aria-labelledby="faqTitle">
    <div class="landing-container">
        <div class="section-header">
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

        <div class="faq-wrapper">
            <div class="faq-accordion" role="region" aria-label="Daftar Pertanyaan Umum">
                @forelse($faqs ?? [] as $idx => $faq)
                    <div class="faq-item {{ $loop->first ? 'active' : '' }}">
                        <button type="button" class="faq-question-btn" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faqAns{{ $idx }}">
                            <span>{{ $faq->question }}</span>
                            <i class="fas fa-chevron-down faq-icon" aria-hidden="true"></i>
                        </button>
                        <div id="faqAns{{ $idx }}" class="faq-answer">
                            <p>{!! nl2br(e($faq->answer)) !!}</p>
                        </div>
                    </div>
                @empty
                    <div class="faq-item active">
                        <button type="button" class="faq-question-btn" aria-expanded="true" aria-controls="faqAnsDefault">
                            <span>Apa itu aplikasi TB Care dan siapa yang mengembangkannya?</span>
                            <i class="fas fa-chevron-down faq-icon" aria-hidden="true"></i>
                        </button>
                        <div id="faqAnsDefault" class="faq-answer">
                            <p>TB Care adalah aplikasi kesehatan digital terintegrasi yang dikembangkan oleh civitas akademika Universitas Muhammadiyah Tasikmalaya (UMTAS).</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

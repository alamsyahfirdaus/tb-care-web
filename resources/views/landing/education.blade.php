<!-- SECTION 8 — HEALTHCARE EDUCATION (Medical Article Cards) -->
<section id="edukasi" class="landing-section landing-section-alt" aria-labelledby="educationTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                <span>Literasi Kesehatan</span>
            </div>
            <h2 id="educationTitle" class="section-title">
                Informasi dan Edukasi Tuberkulosis
            </h2>
            <p class="section-subtitle">
                Pengetahuan medis terpercaya yang dikurasi oleh tenaga kesehatan untuk memutus rantai penularan dan menghapus stigma di masyarakat.
            </p>
        </div>

        <div class="education-grid" data-aos="fade-up" data-aos-delay="100">
            @forelse($articles ?? [] as $article)
                <article class="edu-card">
                    <div class="edu-card-top" aria-hidden="true">
                        <i class="{{ $article->icon ?? 'fas fa-book-medical' }}"></i>
                    </div>
                    <div class="edu-card-body">
                        <span class="edu-tag">{{ $article->category }}</span>
                        <h3 class="edu-title">{{ $article->title }}</h3>
                        <p class="edu-snippet">
                            {{ $article->excerpt }}
                        </p>
                        <div class="edu-footer">
                            <span>{{ $article->formatted_date ?? (isset($article->published_at) ? date('d M Y', strtotime($article->published_at)) : '20 Nov 2026') }}</span>
                            <div class="d-flex align-items-center gap-2" style="display: flex; align-items: center; gap: 0.5rem;">
                                <button type="button" class="btn-read-article" data-article-id="{{ $article->id }}" data-analytics="article_preview" data-analytics-slug="{{ $article->slug }}" aria-haspopup="dialog" title="Pratinjau cepat">
                                    <span>Baca</span>
                                    <i class="fas fa-expand-alt" aria-hidden="true"></i>
                                </button>
                                <span class="text-muted text-xs" style="color: var(--text-muted); font-size: 0.75rem;">|</span>
                                <a href="{{ route('landing.article.show', $article->slug) }}" class="btn-read-article" data-analytics="article_detail_click" data-analytics-slug="{{ $article->slug }}" title="Halaman lengkap">
                                    <span>Lengkap</span>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <article class="edu-card">
                    <div class="edu-card-top" aria-hidden="true"><i class="fas fa-book-medical"></i></div>
                    <div class="edu-card-body">
                        <span class="edu-tag">Pengetahuan Dasar TB</span>
                        <h3 class="edu-title">Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis</h3>
                        <p class="edu-snippet">Pemahaman mendasar mengenai infeksi bakteri Mycobacterium tuberculosis, cara penularan lewat udara, dan fakta bahwa TB dapat disembuhkan tuntas.</p>
                        <div class="edu-footer">
                            <span>20 Nov 2026</span>
                            <button type="button" class="btn-read-article" data-article-id="1" data-analytics="article_preview" data-analytics-slug="mengenal-tuberkulosis">
                                <span>Baca</span> <i class="fas fa-expand-alt"></i>
                            </button>
                        </div>
                    </div>
                </article>
                <article class="edu-card">
                    <div class="edu-card-top" aria-hidden="true"><i class="fas fa-shield-virus"></i></div>
                    <div class="edu-card-body">
                        <span class="edu-tag">Kepatuhan Terapi</span>
                        <h3 class="edu-title">Pentingnya Menuntaskan Pengobatan OAT Hingga Sembuh</h3>
                        <p class="edu-snippet">Bahaya menghentikan obat di tengah jalan sebelum tuntas 6 bulan, risiko mutasi bakteri resisten obat (MDR-TB), dan peran penting pengawas minum obat (PMO).</p>
                        <div class="edu-footer">
                            <span>20 Nov 2026</span>
                            <button type="button" class="btn-read-article" data-article-id="2" data-analytics="article_preview" data-analytics-slug="pentingnya-menuntaskan-oat">
                                <span>Baca</span> <i class="fas fa-expand-alt"></i>
                            </button>
                        </div>
                    </div>
                </article>
            @endforelse
        </div>
    </div>
</section>

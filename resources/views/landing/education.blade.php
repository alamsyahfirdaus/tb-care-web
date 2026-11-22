<!-- SECTION 7 — EDUCATION -->
<section id="edukasi" class="landing-section landing-section-alt" aria-labelledby="educationTitle">
    <div class="landing-container">
        <div class="section-header">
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

        <div class="education-grid">
            @forelse($articles ?? [] as $article)
                <article class="edu-card">
                    <div class="edu-card-top">
                        <i class="{{ $article->icon ?? 'fas fa-book-medical' }}" aria-hidden="true"></i>
                    </div>
                    <div class="edu-card-body">
                        <span class="edu-tag">{{ $article->category }}</span>
                        <h3 class="edu-title">{{ $article->title }}</h3>
                        <p class="edu-snippet">
                            {{ $article->excerpt }}
                        </p>
                        <div class="edu-footer">
                            <span>{{ $article->formatted_date ?? (isset($article->published_at) ? date('d M Y', strtotime($article->published_at)) : '20 Nov 2026') }}</span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn-read-article" data-article-id="{{ $article->id }}" data-analytics="article_preview" data-analytics-slug="{{ $article->slug }}" aria-haspopup="dialog" title="Pratinjau cepat">
                                    <span>Baca</span>
                                    <i class="fas fa-expand-alt" aria-hidden="true"></i>
                                </button>
                                <span class="text-muted text-xs">|</span>
                                <a href="{{ route('landing.article.show', $article->slug) }}" class="btn-read-article" data-analytics="article_detail_click" data-analytics-slug="{{ $article->slug }}" title="Halaman lengkap">
                                    <span>Lengkap</span>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    Materi edukasi sedang disiapkan oleh tim medis.
                </div>
            @endforelse
        </div>
    </div>
</section>

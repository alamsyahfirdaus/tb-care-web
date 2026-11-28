<!-- SECTION 8 — HEALTHCARE EDUCATION (Medical Article Cards) -->
<section id="edukasi" class="landing-section landing-section-alt" aria-labelledby="educationTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <h2 id="educationTitle" class="section-title">
                Informasi dan Edukasi Tuberkulosis
            </h2>
            <p class="section-subtitle">
                Ringkasan informasi dasar mengenai Tuberkulosis dan kepatuhan terapi sebagai bacaan edukatif pendukung bagi pasien dan keluarga.
            </p>
        </div>

        <div class="education-grid" data-aos="fade-up" data-aos-delay="100">
            @forelse($articles ?? [] as $article)
                <article class="edu-card">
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

        <!-- Medical Content Disclaimer Banner (Phase 9.5K) -->
        <div class="education-disclaimer-card" role="note" aria-label="Penafian Medis Resmi">
            <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                <i class="fas fa-notes-medical" style="color: var(--status-warning); font-size: 1.125rem; margin-top: 0.15rem;" aria-hidden="true"></i>
                <div style="font-size: 0.8125rem; color: #78350F; line-height: 1.55;">
                    <strong style="color: #78350F;">Penafian Medis Resmi:</strong> Seluruh informasi dan artikel edukasi pada halaman ini bersifat informasi umum untuk literasi kesehatan. Konten ini <strong>tidak menggantikan</strong> konsultasi, diagnosis laboratorium, penetapan regimen obat, maupun keputusan medis dokter di fasilitas pelayanan kesehatan. Jangan menghentikan atau mengubah dosis obat tanpa persetujuan dokter.
                </div>
            </div>
        </div>
    </div>
</section>

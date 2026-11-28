<!-- ARTICLE DETAIL MODAL READER -->
<div class="article-modal" id="articleModal" role="dialog" aria-modal="true" aria-labelledby="modalArticleTitle">
    <div class="article-modal-dialog">
        <!-- Modal Header -->
        <div class="article-modal-header">
            <div>
                <span class="badge badge-primary px-2 py-1 text-xs mb-1" id="modalArticleCategory">Edukasi TB</span>
                <h3 class="article-modal-title" id="modalArticleTitle">Judul Materi Edukasi</h3>
            </div>
            <button type="button" class="btn-close-modal" data-close-modal aria-label="Tutup jendela artikel">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Modal Meta & Body -->
        <div class="article-modal-body">
            <div class="article-meta-badge">
                <span><i class="fas fa-calendar-alt mr-1 text-primary" aria-hidden="true"></i> <span id="modalArticleDate">-</span></span>
                <span><i class="fas fa-user-edit mr-1 text-primary" aria-hidden="true"></i> <span id="modalArticleAuthor">Tim Medis TB Care UMTAS</span></span>
            </div>
            <div class="article-body-text" id="modalArticleContent">
                <!-- Konten dinamis disuntikkan via landing.js -->
            </div>
            <div class="mt-3 p-3 rounded" style="margin-top: 1.25rem; padding: 0.85rem 1rem; background-color: var(--status-warning-bg); border: 1px solid #FDE68A; border-left: 4px solid var(--status-warning); border-radius: var(--radius-sm); font-size: 0.75rem; color: #78350F;">
                <strong>Penafian Medis:</strong> Materi ini adalah informasi edukasi umum dan tidak menggantikan konsultasi langsung, diagnosis, maupun anjuran pengobatan dari dokter atau petugas Puskesmas.
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="article-modal-footer">
            <button type="button" class="btn-landing btn-landing-outline py-2 px-4 text-sm" data-close-modal>
                Tutup Artikel
            </button>
        </div>
    </div>
</div>

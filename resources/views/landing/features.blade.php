<!-- SECTION 4 — FEATURE SHOWCASE -->
<section id="fitur" class="landing-section" aria-labelledby="featuresTitle">
    <div class="landing-container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-cubes" aria-hidden="true"></i>
                <span>Fitur Unggulan</span>
            </div>
            <h2 id="featuresTitle" class="section-title">
                Fitur untuk Mendukung Perjalanan Pengobatan
            </h2>
            <p class="section-subtitle">
                Seluruh fitur dirancang spesifik berdasarkan alur penanganan klinis resmi untuk memastikan setiap dosis obat diminum tepat waktu hingga pasien dinyatakan sembuh.
            </p>
        </div>

        <div class="features-grid">
            @forelse($features ?? [] as $feature)
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true">
                        <i class="{{ $feature->icon ?? 'fas fa-pills' }}"></i>
                    </div>
                    <h3 class="feature-title">{{ $feature->title }}</h3>
                    <p class="feature-desc">
                        {{ $feature->description }}
                    </p>
                </div>
            @empty
                <!-- Fallback Features -->
                <div class="feature-card">
                    <div class="feature-icon-wrapper" aria-hidden="true"><i class="fas fa-pills"></i></div>
                    <h3 class="feature-title">Monitoring Pengobatan OAT</h3>
                    <p class="feature-desc">Pasien dapat mengonfirmasi asupan obat harian dengan mengunggah bukti foto minum obat yang diverifikasi langsung oleh kader kesehatan dan petugas Puskesmas.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

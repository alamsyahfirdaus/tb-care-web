<!-- SECTION 4 — HOW IT WORKS (SoftLand Featured Steps Adaptation) -->
<section id="alur" class="landing-section" aria-labelledby="howItWorksTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <h2 id="howItWorksTitle" class="section-title">
                Bagaimana TB Care Membantu?
            </h2>
            <p class="section-subtitle">
                Alur pendampingan terstruktur dan praktis yang menghubungkan pasien dengan ekosistem pelayanan kesehatan sejak diagnosis awal hingga tuntas sembuh.
            </p>
        </div>

        <div class="steps-grid" data-aos="fade-up" data-aos-delay="100">
            @forelse($steps ?? [] as $step)
                <div class="step-card">
                    <div class="step-num">{{ str_pad((string) $step->step_number, 2, '0', STR_PAD_LEFT) }}</div>
                    <h3 class="step-title">{{ $step->title }}</h3>
                    <p class="step-desc">
                        {{ $step->description }}
                    </p>
                </div>
            @empty
                <div class="step-card">
                    <div class="step-num">01</div>
                    <h3 class="step-title">Akses &amp; Pendaftaran</h3>
                    <p class="step-desc">Pasien didaftarkan oleh petugas Puskesmas pembina atau melakukan pendaftaran melalui aplikasi agar terhubung dengan kader pendamping dan faskes domisili.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">02</div>
                    <h3 class="step-title">Penetapan Regimen oleh Faskes</h3>
                    <p class="step-desc">Dokter dan petugas faskes menetapkan serta mencatat regimen pengobatan medis, tanggal mulai terapi, jam minum obat, dan jadwal kontrol pasien.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">03</div>
                    <h3 class="step-title">Konfirmasi Harian</h3>
                    <p class="step-desc">Pasien menerima pengingat terjadwal, meminum obat sesuai anjuran medis, dan mengirim bukti foto asupan harian untuk diverifikasi kader/petugas.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">04</div>
                    <h3 class="step-title">Evaluasi &amp; Sembuh Bersama Faskes</h3>
                    <p class="step-desc">Tenaga kesehatan Puskesmas mengevaluasi progres kepatuhan dan menjadwalkan pemeriksaan dahak berkala hingga pengobatan dinyatakan tuntas secara medis.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

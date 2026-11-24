<!-- SECTION 4 — HOW IT WORKS (SoftLand Featured Steps Adaptation) -->
<section id="alur" class="landing-section" aria-labelledby="howItWorksTitle">
    <div class="landing-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-route" aria-hidden="true"></i>
                <span>Alur Pendampingan</span>
            </div>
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
                    <div class="step-num-badge">0{{ $step->step_number }}</div>
                    <h3 class="step-title">{{ $step->title }}</h3>
                    <p class="step-desc">
                        {{ $step->description }}
                    </p>
                </div>
            @empty
                <div class="step-card">
                    <div class="step-num-badge">01</div>
                    <h3 class="step-title">Akses & Pendaftaran</h3>
                    <p class="step-desc">Pasien didaftarkan oleh Puskesmas pembina atau melakukan registrasi mandiri melalui aplikasi untuk terhubung dengan kader dan faskes domisili.</p>
                </div>
                <div class="step-card">
                    <div class="step-num-badge">02</div>
                    <h3 class="step-title">Penetapan Regimen</h3>
                    <p class="step-desc">Petugas medis menetapkan dosis dan jadwal minum obat sesuai fase pengobatan (intensif atau lanjutan) yang dipantau setiap hari.</p>
                </div>
                <div class="step-card">
                    <div class="step-num-badge">03</div>
                    <h3 class="step-title">Konfirmasi Harian</h3>
                    <p class="step-desc">Pasien mengonfirmasi asupan obat melalui pengingat harian dan mengunggah bukti yang langsung diverifikasi oleh kader kesehatan.</p>
                </div>
                <div class="step-card">
                    <div class="step-num-badge">04</div>
                    <h3 class="step-title">Evaluasi & Sembuh</h3>
                    <p class="step-desc">Pemeriksaan dahak berkala dan evaluasi kohort dilakukan secara teratur hingga pasien menyelesaikan seluruh tahapan terapi dan dinyatakan sembuh.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

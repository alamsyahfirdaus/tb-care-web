<!-- SECTION 5 — HOW IT WORKS -->
<section id="alur" class="landing-section landing-section-alt" aria-labelledby="howItWorksTitle">
    <div class="landing-container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-route" aria-hidden="true"></i>
                <span>Alur Pendampingan</span>
            </div>
            <h2 id="howItWorksTitle" class="section-title">
                Bagaimana TB Care Membantu?
            </h2>
            <p class="section-subtitle">
                Alur pendampingan terstruktur dan praktis yang menghubungkan pasien dengan ekosistem pelayanan kesehatan sejak diagnosis awal hingga tuntas.
            </p>
        </div>

        <div class="steps-grid">
            @forelse($steps ?? [] as $step)
                <div class="step-card">
                    <div class="step-num-badge">{{ $step->step_number }}</div>
                    <h3 class="step-title">{{ $step->title }}</h3>
                    <p class="step-desc">
                        {{ $step->description }}
                    </p>
                </div>
            @empty
                <div class="step-card">
                    <div class="step-num-badge">1</div>
                    <h3 class="step-title">Akses & Pendaftaran</h3>
                    <p class="step-desc">Pasien didaftarkan oleh Puskesmas pembina atau melakukan registrasi mandiri melalui aplikasi untuk terhubung dengan kader dan faskes domisili.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

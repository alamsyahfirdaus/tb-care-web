<?php

namespace App\Services;

class LandingPageFallback
{
    /**
     * Pengaturan umum Landing Page default
     */
    public static function getSettings(): array
    {
        return [
            // General & Branding
            'app_name'           => 'TB Care',
            'tagline'            => 'UMTAS Digital Health',
            'short_description'  => 'Sistem informasi dan pendampingan pengobatan Tuberkulosis terintegrasi persembahan Universitas Muhammadiyah Tasikmalaya.',
            'logo_url'           => null,
            'favicon_url'        => null,
            'contact_phone'      => '62893829624',
            'contact_email'      => 'tbcare@umtas.ac.id',
            'contact_address'    => 'Jl. Tamansari No. 20, Kota Tasikmalaya, Jawa Barat, 46196',
            'website_url'        => 'https://tbcare.umtas.ac.id',
            'copyright_text'     => '© ' . date('Y') . ' TB Care — Universitas Muhammadiyah Tasikmalaya. Seluruh hak cipta dilindungi.',

            // SEO & Analytics
            'meta_title'          => 'TB Care | Pendamping Pengobatan Tuberkulosis Terintegrasi — UMTAS',
            'meta_description'    => 'TB Care adalah platform kesehatan digital yang diinisiasi oleh Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendampingi pasien, keluarga (PMO), dan faskes Puskesmas dalam memantau kepatuhan minum obat Tuberkulosis.',
            'meta_keywords'       => 'TB Care, Tuberkulosis, TBC, UMTAS, Pengobatan OAT, Kepatuhan Minum Obat, Kader TB, Puskesmas Tasikmalaya, Eliminasi TB',
            'canonical_url'       => 'https://tbcare.umtas.ac.id',
            'og_image_url'        => null,
            'google_analytics_id' => null,

            // Hero Section
            'hero_badge'         => 'Inisiatif Kesehatan Digital — UMTAS Tasikmalaya',
            'hero_title'         => 'Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.',
            'hero_subtitle'      => 'TB Care membantu pasien, keluarga, dan petugas kesehatan dalam mendukung proses pengobatan Tuberkulosis melalui informasi, pemantauan, dan pendampingan yang terintegrasi.',
            'hero_download_cta'  => 'Unduh Aplikasi TB Care',
            'hero_primary_cta'   => 'Masuk ke TB Care',
            'hero_primary_url'   => null, // default to route('login')
            'hero_secondary_cta' => 'Pelajari TB Care',
            'hero_secondary_url' => '#tentang',

            // About Section
            'about_badge'        => 'Tentang Platform',
            'about_title'        => 'Mengenal TB Care',
            'about_lead'         => 'TB Care adalah platform digital terintegrasi yang diinisiasi oleh Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendampingi pasien, keluarga (PMO), kader kesehatan, dan petugas Puskesmas dalam memastikan pengobatan Tuberkulosis berjalan teratur hingga tuntas sembuh.',
            'about_desc_1'       => 'Pengobatan Tuberkulosis membutuhkan waktu minimal 6 bulan tanpa terputus. Ketidakteraturan minum obat atau putus berobat di tengah jalan sangat berisiko menyebabkan bakteri bermutasi menjadi kebal obat (TB Resisten Obat / MDR-TB), yang proses penyembuhannya jauh lebih berat dan panjang.',
            'about_desc_2'       => 'Hadir sebagai jembatan komunikasi dan pengawasan yang humanis, TB Care membantu mengatasi kendala jarak, keterbatasan waktu kunjungan tatap muka, dan stigma di masyarakat dengan menyediakan sarana pemantauan harian yang mudah diakses dari smartphone pasien maupun dashboard petugas.',
            'about_patient_note' => 'Bagi Pasien & Keluarga (PMO): Pengingat minum obat harian, grafik kemajuan terapi, dan sarana konsultasi privat dengan petugas pendamping.',
            'about_officer_note' => 'Bagi Petugas Kesehatan & Kader: Mempermudah evaluasi kohort kepatuhan pengobatan, deteksi dini pasien perlu pendampingan khusus, dan pencatatan kunjungan kontrol.',

            // Final CTA
            'cta_title'          => 'Mari Dukung Perjalanan Pengobatan TB yang Lebih Terarah.',
            'cta_desc'           => 'Akses TB Care untuk mendukung informasi, pemantauan, dan pendampingan pengobatan Tuberkulosis. Bersama kita wujudkan masyarakat yang sehat dan bebas dari Tuberkulosis.',
            'cta_primary_label'  => 'Masuk ke TB Care',
            'cta_download_label' => 'Unduh Aplikasi TB Care',

            // Android Download Section
            'download_headline'  => 'Akses TB Care Melalui Aplikasi Android',
            'download_desc'      => 'Akses fitur TB Care melalui perangkat Android untuk mendukung pemantauan dan pendampingan pengobatan Tuberkulosis.',
            'download_cta_label' => 'Unduh Aplikasi TB Care',
        ];
    }

    /**
     * Menu Navigasi Default
     */
    public static function getNavItems(): array
    {
        return [
            ['label' => 'Beranda', 'url' => '#beranda', 'is_external' => false],
            ['label' => 'Tentang', 'url' => '#tentang', 'is_external' => false],
            ['label' => 'Fitur', 'url' => '#fitur', 'is_external' => false],
            ['label' => 'Alur Kerja', 'url' => '#alur', 'is_external' => false],
            ['label' => 'Manfaat', 'url' => '#manfaat', 'is_external' => false],
            ['label' => 'Edukasi', 'url' => '#edukasi', 'is_external' => false],
            ['label' => 'FAQ', 'url' => '#faq', 'is_external' => false],
        ];
    }

    /**
     * 6 Fitur Unggulan Terverifikasi Default
     */
    public static function getFeatures(): array
    {
        return [
            [
                'title'       => 'Monitoring Pengobatan OAT',
                'slug'        => 'monitoring-pengobatan-oat',
                'description' => 'Pasien dapat mengonfirmasi asupan obat harian dengan mengunggah bukti foto minum obat yang diverifikasi langsung oleh kader kesehatan dan petugas Puskesmas.',
                'icon'        => 'fas fa-pills',
            ],
            [
                'title'       => 'Pengingat Minum Obat Tepat Waktu',
                'slug'        => 'pengingat-minum-obat-tepat-waktu',
                'description' => 'Notifikasi otomatis yang teratur mengingatkan jadwal minum obat harian pasien, meminimalisir risiko lupa atau terlambat meminum dosis penting.',
                'icon'        => 'fas fa-bell',
            ],
            [
                'title'       => 'Riwayat Pengobatan & Kepatuhan',
                'slug'        => 'riwayat-pengobatan-dan-kepatuhan',
                'description' => 'Rekam jejak konsumsi obat tersimpan rapi, lengkap dengan persentase kepatuhan kohort pengobatan untuk memudahkan evaluasi klinis dokter.',
                'icon'        => 'fas fa-chart-line',
            ],
            [
                'title'       => 'Jadwal Kontrol & Kunjungan Faskes',
                'slug'        => 'jadwal-kontrol-dan-kunjungan-faskes',
                'description' => 'Pencatatan tanggal kontrol berkala ke Puskesmas, jadwal pengambilan paket obat berikutnya, evaluasi dahak ulang, serta agenda home visit petugas.',
                'icon'        => 'fas fa-calendar-check',
            ],
            [
                'title'       => 'Pendampingan Petugas & Komunikasi',
                'slug'        => 'pendampingan-petugas-dan-komunikasi',
                'description' => 'Saluran percakapan privat langsung antara pasien dengan kader PMO dan petugas faskes untuk konsultasi keluhan, efek samping ringan, atau motivasi.',
                'icon'        => 'fas fa-comments',
            ],
            [
                'title'       => 'Pusat Informasi & Edukasi TB',
                'slug'        => 'pusat-informasi-dan-edukasi-tb',
                'description' => 'Materi literasi kesehatan terpercaya berupa artikel infografis dan video edukatif untuk meningkatkan pemahaman pasien serta keluarga serumah.',
                'icon'        => 'fas fa-book-medical',
            ],
        ];
    }

    /**
     * 4 Langkah Alur Kerja Default
     */
    public static function getSteps(): array
    {
        return [
            [
                'step_number' => 1,
                'title'       => 'Akses & Pendaftaran',
                'description' => 'Pasien didaftarkan oleh faskes pembina atau melakukan registrasi mandiri untuk terhubung dengan kader pendamping dan Puskesmas domisili.',
            ],
            [
                'step_number' => 2,
                'title'       => 'Penetapan Regimen',
                'description' => 'Petugas faskes mencatat tanggal mulai terapi, regimen pengobatan medis, jam minum obat, serta jadwal kunjungan kontrol ke dalam sistem.',
            ],
            [
                'step_number' => 3,
                'title'       => 'Konfirmasi Harian',
                'description' => 'Pasien menerima pengingat harian, meminum obat, dan mencatat konfirmasi asupan harian dengan pendampingan kader kesehatan.',
            ],
            [
                'step_number' => 4,
                'title'       => 'Evaluasi & Sembuh',
                'description' => 'Petugas faskes memantau perkembangan kepatuhan dan menjadwalkan pemeriksaan dahak berkala hingga rangkaian terapi tuntas dievaluasi.',
            ],
        ];
    }

    /**
     * Manfaat Pengguna Default (Pasien & Petugas)
     */
    public static function getBenefits(): array
    {
        return [
            'pasien' => [
                [
                    'title'       => 'Pengingat Tepat Waktu',
                    'description' => 'Mengurangi kecemasan terlupa minum obat berkat alarm terjadwal setiap hari.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Pantauan Progres Nyata',
                    'description' => 'Pasien dan keluarga dapat melihat grafik kemajuan pengobatan dari bulan ke bulan.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Privasi & Kerahasiaan Terlindungi',
                    'description' => 'Riwayat pengobatan hanya dapat diakses oleh pasien dan tenaga medis faskes berwenang.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Dukungan Moral Tanpa Stigma',
                    'description' => 'Konsultasi privat langsung dengan kader pembina memberikan rasa tenang dan dihargai.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Edukasi Pencegahan Keluarga',
                    'description' => 'Panduan praktis bagi anggota keluarga serumah untuk mencegah penularan Tuberkulosis.',
                    'icon'        => 'fas fa-check-circle',
                ],
            ],
            'petugas' => [
                [
                    'title'       => 'Monitoring Kohort Terpadu',
                    'description' => 'Memantau status pengobatan seluruh pasien TB di wilayah kerja faskes secara terorganisir.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Deteksi Dini Pasien Perlu Pendampingan',
                    'description' => 'Mengetahui jika ada pasien yang belum mencatat asupan obat sebelum terjadi risiko putus berobat.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Sinergi Kader di Lapangan',
                    'description' => 'Memudahkan delegasi tugas verifikasi dan penugasan wilayah kader per desa/kelurahan.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Pelaporan Standar & Akurat',
                    'description' => 'Membantu rekapitulasi data kepatuhan pengobatan sesuai indikator pelaporan program TB faskes.',
                    'icon'        => 'fas fa-check-circle',
                ],
            ],
        ];
    }

    /**
     * 4 Artikel Edukasi Kesehatan Default
     */
    public static function getArticles(): array
    {
        return [
            [
                'id'           => 1,
                'title'        => 'Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis',
                'slug'         => 'mengenal-tuberkulosis-penyebab-penularan-fakta-medis',
                'category'     => 'Pengetahuan Dasar',
                'excerpt'      => 'Pelajari bagaimana bakteri Mycobacterium tuberculosis menular melalui udara dan fakta medis bahwa penyakit ini dapat disembuhkan secara tuntas.',
                'author_name'  => 'Tim Medis TB Care UMTAS',
                'published_at' => '2026-11-20',
                'formatted_date' => '20 Nov 2026',
                'icon'         => 'fas fa-lungs-virus',
                'content'      => '<p><strong>Tuberkulosis (TB)</strong> adalah penyakit menular yang disebabkan oleh bakteri <em>Mycobacterium tuberculosis</em>. Sebagian besar kuman TB menyerang organ paru-paru (TB Paru), namun dapat pula menyerang bagian tubuh lainnya seperti kelenjar getah bening, tulang, selaput otak, dan organ lainnya (TB Ekstra Paru).</p><h4>Bagaimana Cara Penularan TB?</h4><p>Kuman TB menular melalui udara saat seorang pasien TB paru yang infeksius batuk, bersin, berbicara, atau meludah tanpa menutup mulut. Percikan renik (<em>droplet nuclei</em>) yang mengandung bakteri TB dapat terhirup oleh orang sehat di sekitarnya.</p><h4>Fakta Penting: TB Dapat Disembuhkan!</h4><p>Banyak anggapan keliru di masyarakat bahwa TB adalah penyakit keturunan, kutukan, atau guna-guna. Secara medis, <strong>Tuberkulosis murni disebabkan oleh infeksi bakteri dan DAPAT DISEMBUHKAN SECARA TUNTAS</strong> asalkan pasien mematuhi rangkaian pengobatan Obat Anti Tuberkulosis (OAT) secara disiplin sesuai anjuran dokter.</p><h4>Pencegahan di Lingkungan Rumah</h4><ul><li>Pastikan rumah memiliki ventilasi udara yang baik dan terpapar sinar matahari langsung.</li><li>Terapkan etika batuk yang benar: tutup mulut dan hidung dengan lengan atas bagian dalam atau tisu.</li><li>Gunakan masker terutama pada masa awal pengobatan (fase intensif).</li><li>Lakukan skrining dan investigasi kontak erat bagi seluruh anggota keluarga serumah.</li></ul>',
            ],
            [
                'id'           => 2,
                'title'        => 'Gejala Utama TB yang Perlu Diwaspadai Sejak Dini',
                'slug'         => 'gejala-utama-tb-yang-perlu-diwaspadai-sejak-dini',
                'category'     => 'Gejala & Deteksi',
                'excerpt'      => 'Kenali tanda-tanda klinis penting seperti batuk berdahak lebih dari 2 minggu, demam meriang, berkeringat di malam hari, dan berat badan menurun.',
                'author_name'  => 'dr. Spesialis Paru — Mitra UMTAS',
                'published_at' => '2026-11-18',
                'formatted_date' => '18 Nov 2026',
                'icon'         => 'fas fa-head-side-cough',
                'content'      => '<p>Mengetahui gejala klinis Tuberkulosis sejak dini sangat penting agar penegakan diagnosis dan pengobatan dapat segera dimulai sebelum terjadi komplikasi atau penularan ke anggota keluarga.</p><h4>Tanda & Gejala Utama:</h4><ul><li><strong>Batuk berdahak terus-menerus:</strong> Berlangsung selama 2 minggu atau lebih, terkadang disertai bercak darah.</li><li><strong>Demam meriang:</strong> Terutama pada sore atau malam hari tanpa penyebab yang jelas.</li><li><strong>Keringat malam hari:</strong> Berkeringat tanpa melakukan aktivitas fisik berat.</li><li><strong>Penurunan berat badan drastis:</strong> Disertai hilangnya nafsu makan dan rasa cepat lelah.</li><li><strong>Nyeri dada atau sesak napas:</strong> Sering dirasakan saat batuk atau menarik napas dalam.</li></ul><h4>Langkah Pemeriksaan Medis:</h4><p>Jika Anda atau keluarga mengalami gejala di atas, segera kunjungi fasilitas kesehatan (Puskesmas). Pemeriksaan standar meliputi <strong>Tes Cepat Molekuler (TCM) dahak</strong>, pemeriksaan mikroskopis BTA, serta foto Rontgen dada.</p>',
            ],
            [
                'id'           => 3,
                'title'        => 'Pentingnya Menuntaskan Pengobatan OAT Hingga Sembuh',
                'slug'         => 'pentingnya-menuntaskan-pengobatan-oat-hingga-sembuh',
                'category'     => 'Pengobatan OAT',
                'excerpt'      => 'Mengapa terapi TB harus berlangsung minimal 6 bulan? Pahami risiko bahaya putus obat dan resistensi kuman kebal obat (MDR-TB).',
                'author_name'  => 'Departemen Farmasi & Keperawatan UMTAS',
                'published_at' => '2026-11-15',
                'formatted_date' => '15 Nov 2026',
                'icon'         => 'fas fa-capsules',
                'content'      => '<p>Pengobatan Tuberkulosis standar membutuhkan waktu minimal <strong>6 bulan berturut-turut</strong> tanpa terputus. Mengapa durasi pengobatan TB begitu lama?</p><h4>Dua Fase Penting Pengobatan:</h4><ul><li><strong>Fase Intensif (2 bulan pertama):</strong> Pasien meminum obat setiap hari untuk membunuh sebagian besar kuman TB aktif dan mencegah pasien menularkan kuman kepada orang lain.</li><li><strong>Fase Lanjutan (4 bulan berikutnya):</strong> Bertujuan membunuh sisa kuman TB yang bersifat \'dorman\' (tertidur) agar tidak terjadi kekambuhan (relapse).</li></ul><h4>Bahaya Putus Obat: Resistensi Obat (TB-RO / MDR-TB)</h4><p>Banyak pasien merasa tubuhnya sudah sehat setelah 1-2 bulan pengobatan lalu menghentikan konsumsi obat sendiri. Tindakan ini sangat berbahaya! Kuman TB yang tersisa dapat bermutasi menjadi kebal terhadap obat lini pertama. Pengobatan TB Resisten Obat memerlukan waktu jauh lebih panjang (18-24 bulan) dengan obat yang lebih kompleks.</p><p><strong>Aplikasi TB Care</strong> hadir untuk mendampingi Anda setiap hari melalui pengingat otomatis dan verifikasi kader agar tidak ada satu dosis pun yang terlewat.</p>',
            ],
            [
                'id'           => 4,
                'title'        => 'Mitos dan Fakta Seputar TB di Masyarakat',
                'slug'         => 'mitos-dan-fakta-seputar-tb-di-masyarakat',
                'category'     => 'Edukasi Komunitas',
                'excerpt'      => 'Luruskan kesalahpahaman umum mengenai TB sebagai penyakit kutukan atau keturunan, serta pentingnya dukungan moral bagi pasien.',
                'author_name'  => 'Tim Promosi Kesehatan Komunitas TB Care',
                'published_at' => '2026-11-12',
                'formatted_date' => '12 Nov 2026',
                'icon'         => 'fas fa-users-slash',
                'content'      => '<p>Stigma sosial terhadap penderita Tuberkulosis sering kali berakar dari informasi yang keliru. Mari luruskan beberapa mitos yang sering beredar:</p><h4>Mitos 1: "TB adalah penyakit keturunan."</h4><p><strong>FAKTA:</strong> TB sama sekali bukan penyakit genetika atau keturunan. TB adalah penyakit infeksi bakteri menular. Jika beberapa anggota keluarga serumah terkena TB, hal itu disebabkan penularan melalui droplet udara di lingkungan tempat tinggal yang sama.</p><h4>Mitos 2: "TB menular lewat piring, sendok, atau jabat tangan."</h4><p><strong>FAKTA:</strong> Kuman TB tidak menular melalui peralatan makan, air minum, atau kontak fisik jabat tangan. Penularan terjadi hanya melalui udara ketika droplet dahak penderita terhirup ke saluran napas.</p><h4>Mitos 3: "Pasien TB harus diisolasi dan dijauhi seumur hidup."</h4><p><strong>FAKTA:</strong> Pasien yang telah menjalani pengobatan teratur selama 2-3 minggu umumnya sudah tidak lagi infeksius atau menularkan kuman ke orang lain. Pasien membutuhkan dukungan moral dan pendampingan keluarga, bukan pengucilan.</p>',
            ],
        ];
    }

    /**
     * 8 Pertanyaan Umum FAQ Default (Terkelompok Tematik)
     */
    public static function getFaqs(): array
    {
        return [
            // 1. Tentang TB Care
            [
                'question' => 'Apa itu aplikasi TB Care dan siapa yang mengembangkannya?',
                'answer'   => 'TB Care adalah aplikasi kesehatan digital terintegrasi yang dikembangkan oleh civitas akademika Universitas Muhammadiyah Tasikmalaya (UMTAS). Aplikasi ini dirancang khusus untuk mendukung proses pengelolaan, pemantauan kepatuhan minum obat, dan pendampingan pasien Tuberkulosis secara kolaboratif bersama keluarga (PMO) dan petugas fasilitas kesehatan (Puskesmas).',
            ],
            [
                'question' => 'Siapa saja yang dapat menggunakan aplikasi TB Care?',
                'answer'   => "TB Care digunakan oleh empat kelompok pengguna utama:\n1. Pasien TB: Mengonfirmasi minum obat, melihat jadwal kontrol, dan mengakses edukasi melalui aplikasi mobile.\n2. Kader PMO: Mendampingi dan memverifikasi bukti minum obat harian pasien di wilayah binaannya.\n3. Petugas Puskesmas (PJTB): Mengelola kohort pengobatan, kunjungan kontrol, dan rekam medis pasien.\n4. Dinas Kesehatan: Memantau analitik sebaran kasus dan capaian pengobatan di tingkat daerah.",
            ],
            // 2. Penggunaan & Akun
            [
                'question' => 'Bagaimana pasien mendapatkan akun dan mulai menggunakan TB Care?',
                'answer'   => 'Pasien dapat didaftarkan langsung oleh petugas TB di Puskesmas pembina saat awal diagnosis dan penentuan regimen, atau mendaftar secara mandiri melalui aplikasi TB Care Mobile. Setelah terdaftar, akun pasien akan terhubung dengan faskes domisili dan kader pendamping terdekat.',
            ],
            [
                'question' => 'Bagaimana jika pasien lupa kata sandi atau mengalami kendala teknis aplikasi?',
                'answer'   => 'Pasien dapat meminta bantuan kepada kader pendamping atau petugas Puskesmas pembina untuk mengatur ulang (reset) kata sandi. Pengguna juga dapat menghubungi hotline bantuan teknis melalui layanan WhatsApp resmi yang tercantum di bagian bawah halaman ini.',
            ],
            // 3. Pengobatan & Pendampingan Medis
            [
                'question' => 'Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan tanpa terputus?',
                'answer'   => 'Bakteri Mycobacterium tuberculosis membelah secara lambat dan dapat bertahan dalam kondisi dorman (tertidur) di dalam tubuh. Pengobatan standar minimal 6 bulan (fase intensif 2 bulan dan fase lanjutan 4 bulan) mutlak diperlukan untuk membasmi seluruh bakteri secara tuntas dan mencegah bakteri bermutasi menjadi kebal obat (TB Resisten Obat / MDR-TB).',
            ],
            [
                'question' => 'Apakah aplikasi TB Care menggantikan konsultasi langsung dengan dokter?',
                'answer'   => 'Tidak. TB Care adalah alat bantu pendampingan dan pemantauan kepatuhan pengobatan, bukan pengganti konsultasi medis tatap muka, diagnosis laboratorium, maupun keputusan terapi dokter. Pasien tetap wajib datang ke Puskesmas sesuai jadwal kontrol rutin untuk evaluasi klinis dan pemeriksaan dahak berkala.',
            ],
            // 4. Privasi & Keamanan Data
            [
                'question' => 'Data apa saja yang dikumpulkan dan bagaimana kerahasiaan data pasien dikelola?',
                'answer'   => 'TB Care hanya mencatat data yang relevan untuk keberhasilan terapi, seperti nama, NIK (terenkripsi), faskes pembina, jadwal minum obat, dan log konfirmasi asupan. Data dilindungi dengan kontrol hak akses berbasis peran (RBAC) dan hanya dapat diakses oleh pasien serta petugas faskes berwenang yang merawat pasien bersangkutan.',
            ],
            // 5. Pemasangan Aplikasi Android
            [
                'question' => 'Bagaimana cara memasang aplikasi TB Care dan apakah membutuhkan internet setiap saat?',
                'answer'   => 'Aplikasi dapat diunduh melalui tombol Unduh Aplikasi TB Care di halaman ini. Pengingat alarm obat akan tetap berbunyi di ponsel meskipun sedang luring (offline), namun koneksi internet diperlukan saat pasien mengirimkan konfirmasi asupan obat dan berkonsultasi dengan kader/petugas.',
            ],
        ];
    }
}

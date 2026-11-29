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
            'tagline'            => 'Universitas Muhammadiyah Tasikmalaya',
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
            'about_lead'         => 'TB Care adalah platform kesehatan digital yang diinisiasi di Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk membantu pasien, keluarga (PMO), kader kesehatan, dan petugas Puskesmas dalam memantau keteraturan pengobatan Tuberkulosis sesuai arahan fasilitas kesehatan.',
            'about_desc_1'       => 'Pengobatan Tuberkulosis membutuhkan kedisiplinan jangka panjang (minimal 6 bulan untuk terapi standar lini pertama dan dapat lebih lama sesuai indikasi klinis). Ketidakteraturan minum obat berisiko menimbulkan kekambuhan maupun resistensi obat (TB-RO / MDR-TB).',
            'about_desc_2'       => 'TB Care berfungsi sebagai alat bantu pencatatan harian, pengingat jadwal minum obat, akses jadwal kontrol Puskesmas, dan saluran komunikasi pendampingan tanpa menggantikan pemeriksaan tatap muka dengan tenaga kesehatan.',
            'about_patient_note' => 'Membantu mengingat waktu minum obat harian, melihat ringkasan riwayat terapi, dan berkomunikasi dengan kader pendamping atau petugas Puskesmas pembina.',
            'about_officer_note' => 'Memudahkan pemantauan kohort kepatuhan pasien sesuai wilayah kerja Puskesmas, identifikasi dini pasien yang perlu pendampingan, dan pencatatan jadwal kontrol.',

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
                'description' => 'Pasien mencatat konfirmasi minum obat harian dengan unggahan foto bukti obat yang kemudian diperiksa oleh kader kesehatan dan petugas Puskesmas.',
                'icon'        => 'fas fa-pills',
            ],
            [
                'title'       => 'Pengingat Minum Obat Tepat Waktu',
                'slug'        => 'pengingat-minum-obat-tepat-waktu',
                'description' => 'Pengingat terjadwal di perangkat Android sesuai jam minum obat yang disepakati, dilengkapi dukungan pengingat dari kader pembina.',
                'icon'        => 'fas fa-bell',
            ],
            [
                'title'       => 'Riwayat Pengobatan & Kepatuhan',
                'slug'        => 'riwayat-pengobatan-dan-kepatuhan',
                'description' => 'Rekam jejak asupan obat dan persentase kepatuhan per episode terapi tersimpan rapi untuk membantu pemantauan bersama tenaga kesehatan.',
                'icon'        => 'fas fa-chart-line',
            ],
            [
                'title'       => 'Jadwal Kontrol & Kunjungan Faskes',
                'slug'        => 'jadwal-kontrol-dan-kunjungan-faskes',
                'description' => 'Informasi jadwal kontrol rutin ke Puskesmas pembina, catatan kunjungan petugas, serta pengingat jadwal kontrol pada aplikasi.',
                'icon'        => 'fas fa-calendar-check',
            ],
            [
                'title'       => 'Pendampingan Petugas & Komunikasi',
                'slug'        => 'pendampingan-petugas-dan-komunikasi',
                'description' => 'Saluran percakapan langsung antara pasien dengan kader PMO dan petugas Puskesmas pembina untuk koordinasi pendampingan (bukan layanan darurat medis).',
                'icon'        => 'fas fa-comments',
            ],
            [
                'title'       => 'Pusat Informasi & Edukasi TB',
                'slug'        => 'pusat-informasi-dan-edukasi-tb',
                'description' => 'Kumpulan materi informasi TB berupa gambar infografis dan video edukatif yang dipublikasikan oleh pengelola dan petugas kesehatan.',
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
                'description' => 'Pasien didaftarkan oleh petugas Puskesmas pembina atau melakukan registrasi akun melalui aplikasi agar terhubung dengan kader dan faskes domisili.',
            ],
            [
                'step_number' => 2,
                'title'       => 'Penetapan Regimen oleh Faskes',
                'description' => 'Dokter dan petugas faskes menetapkan serta mencatat jenis regimen pengobatan, tanggal mulai terapi, dan jadwal kontrol klinis pasien.',
            ],
            [
                'step_number' => 3,
                'title'       => 'Konfirmasi Harian',
                'description' => 'Pasien menerima pengingat terjadwal, meminum obat sesuai anjuran medis, dan mengirim bukti foto asupan harian untuk diverifikasi kader/petugas.',
            ],
            [
                'step_number' => 4,
                'title'       => 'Evaluasi & Sembuh Bersama Faskes',
                'description' => 'Tenaga kesehatan Puskesmas memantau progres kepatuhan dan melakukan pemeriksaan dahak berkala hingga pengobatan dinyatakan tuntas secara medis.',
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
                    'description' => 'Membantu pasien dan keluarga mengingat jadwal minum obat melalui alarm harian pada perangkat Android.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Pantauan Progres Nyata',
                    'description' => 'Pasien dan keluarga dapat meninjau riwayat konfirmasi minum obat serta ringkasan episode terapi yang sedang berjalan.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Privasi & Kerahasiaan Terlindungi',
                    'description' => 'Akses data dibatasi menggunakan kontrol berbasis peran (RBAC) sehingga hanya terbaca oleh pasien serta petugas/kader berwenang.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Dukungan Moral Tanpa Stigma',
                    'description' => 'Sarana komunikasi langsung dengan kader pembina dan petugas Puskesmas membantu pasien tetap termotivasi.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Skrining Kontak Serumah',
                    'description' => 'Memfasilitasi pencatatan dan skrining gejala anggota keluarga serumah agar risiko penularan dapat ditindaklanjuti lebih awal.',
                    'icon'        => 'fas fa-check-circle',
                ],
            ],
            'petugas' => [
                [
                    'title'       => 'Monitoring Kohort Terpadu',
                    'description' => 'Memantau status kepatuhan pengobatan pasien TB di wilayah kerja faskes secara terorganisir dari dashboard web maupun mobile.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Deteksi Dini Pasien Perlu Pendampingan',
                    'description' => 'Menampilkan daftar pasien yang belum mengirim konfirmasi minum obat hari ini agar tindak lanjut kader lebih tepat sasaran.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Sinergi Kader di Lapangan',
                    'description' => 'Memudahkan penugasan kader berdasarkan wilayah desa/kelurahan binaan serta verifikasi kepatuhan harian.',
                    'icon'        => 'fas fa-check-circle',
                ],
                [
                    'title'       => 'Rekapitulasi Data Terstruktur',
                    'description' => 'Menyediakan data pengobatan, kunjungan kontrol, dan riwayat konfirmasi yang tertata untuk mendukung evaluasi program TB faskes.',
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
                'excerpt'      => 'Pelajari bagaimana bakteri Mycobacterium tuberculosis menular melalui udara dan pentingnya pengobatan tuntas sesuai anjuran tenaga kesehatan.',
                'author_name'  => 'Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)',
                'published_at' => '2026-11-20',
                'formatted_date' => '20 Nov 2026',
                'icon'         => 'fas fa-lungs-virus',
                'content'      => '<p><strong>Tuberkulosis (TB)</strong> adalah penyakit menular yang disebabkan oleh bakteri <em>Mycobacterium tuberculosis</em>. Sebagian besar kuman TB menyerang paru-paru (TB Paru), namun dapat pula menyerang organ tubuh lainnya (TB Ekstra Paru).</p><h4>Bagaimana Cara Penularan TB?</h4><p>Kuman TB dapat menular melalui udara saat pasien TB paru yang masih infeksius batuk, bersin, berbicara, atau meludah tanpa menerapkan etika batuk. Percikan renik di udara berisiko terhirup oleh orang di sekitarnya.</p><h4>Fakta Penting Seputar Penyembuhan</h4><p>TB bukanlah penyakit keturunan maupun kutukan. TB merupakan infeksi bakteri yang dapat ditangani dan disembuhkan melalui konsumsi Obat Anti Tuberkulosis (OAT) secara teratur sesuai evaluasi dokter.</p><h4>Langkah Pencegahan di Lingkungan Rumah</h4><ul><li>Upayakan ventilasi udara rumah baik dan mendapat pencahayaan matahari cukup.</li><li>Terapkan etika batuk yang benar: tutup mulut dan hidung dengan tisu atau siku bagian dalam.</li><li>Gunakan masker sesuai anjuran petugas kesehatan, terutama pada tahap awal pengobatan.</li><li>Lakukan pemeriksaan kontak serumah di fasilitas kesehatan bila diarahkan petugas Puskesmas.</li></ul>',
            ],
            [
                'id'           => 2,
                'title'        => 'Gejala Utama TB yang Perlu Diwaspadai Sejak Dini',
                'slug'         => 'gejala-utama-tb-yang-perlu-diwaspadai-sejak-dini',
                'category'     => 'Gejala & Deteksi',
                'excerpt'      => 'Kenali tanda-tanda klinis umum seperti batuk berlangsung 2 minggu atau lebih, demam, berkeringat di malam hari, dan penurunan berat badan.',
                'author_name'  => 'Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)',
                'published_at' => '2026-11-18',
                'formatted_date' => '18 Nov 2026',
                'icon'         => 'fas fa-head-side-cough',
                'content'      => '<p>Mengenali gejala yang mengarah pada Tuberkulosis sejak awal membantu masyarakat segera memperoleh pemeriksaan medis di fasilitas pelayanan kesehatan.</p><h4>Tanda &amp; Gejala yang Perlu Dikonsultasikan:</h4><ul><li><strong>Batuk berlangsung 2 minggu atau lebih:</strong> Dapat disertai dahak maupun bercak darah.</li><li><strong>Demam meriang berkepanjangan:</strong> Terkadang muncul pada sore atau malam hari.</li><li><strong>Keringat malam hari:</strong> Muncul tanpa aktivitas fisik berat.</li><li><strong>Penurunan berat badan dan nafsu makan:</strong> Disertai badan terasa lemas.</li></ul><h4>Pemeriksaan di Fasilitas Kesehatan:</h4><p>Diagnosis pasti Tuberkulosis hanya dapat ditegakkan melalui pemeriksaan medis di Puskesmas atau rumah sakit (seperti pemeriksaan dahak TCM/mikroskopis maupun evaluasi klinis dokter). Jangan melakukan swadiagnosis.</p>',
            ],
            [
                'id'           => 3,
                'title'        => 'Pentingnya Menuntaskan Pengobatan OAT Hingga Sembuh',
                'slug'         => 'pentingnya-menuntaskan-pengobatan-oat-hingga-sembuh',
                'category'     => 'Pengobatan OAT',
                'excerpt'      => 'Pahami pentingnya kepatuhan meminum obat sesuai durasi yang ditetapkan dokter untuk mencegah kekambuhan dan kuman kebal obat.',
                'author_name'  => 'Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)',
                'published_at' => '2026-11-15',
                'formatted_date' => '15 Nov 2026',
                'icon'         => 'fas fa-capsules',
                'content'      => '<p>Pengobatan Tuberkulosis standar umumnya membutuhkan waktu minimal <strong>6 bulan berturut-turut</strong> atau lebih sesuai tipe TB dan penetapan dokter yang merawat.</p><h4>Dua Tahap Umum Pengobatan:</h4><ul><li><strong>Tahap Awal (Intensif):</strong> Bertujuan menurunkan jumlah bakteri aktif dan mengurangi risiko penularan sesuai pantauan faskes.</li><li><strong>Tahap Lanjutan:</strong> Bertujuan membasmi sisa bakteri yang masih bertahan agar risiko kekambuhan berkurang.</li></ul><h4>Risiko Menghentikan Obat Sepihak</h4><p>Walaupun keluhan membaik setelah beberapa minggu, penghentian obat tanpa persetujuan dokter dapat menyebabkan pengobatan tidak tuntas dan memicu bakteri menjadi kebal terhadap obat (TB Resisten Obat) yang memerlukan terapi lebih kompleks.</p><p><strong>Aplikasi TB Care</strong> berfungsi sebagai alat bantu pengingat dan pencatatan harian bersama PMO agar jadwal pengobatan dari dokter tetap terjaga.</p>',
            ],
            [
                'id'           => 4,
                'title'        => 'Mitos dan Fakta Seputar TB di Masyarakat',
                'slug'         => 'mitos-dan-fakta-seputar-tb-di-masyarakat',
                'category'     => 'Edukasi Komunitas',
                'excerpt'      => 'Luruskan kesalahpahaman umum mengenai TB sebagai penyakit keturunan serta pentingnya dukungan keluarga dan komunitas selama masa terapi.',
                'author_name'  => 'Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)',
                'published_at' => '2026-11-12',
                'formatted_date' => '12 Nov 2026',
                'icon'         => 'fas fa-users-slash',
                'content'      => '<p>Stigma sosial terhadap pasien Tuberkulosis sering muncul akibat informasi yang kurang tepat. Berikut beberapa pelurusan umum yang perlu dipahami bersama:</p><h4>Mitos 1: &ldquo;TB adalah penyakit keturunan.&rdquo;</h4><p><strong>FAKTA:</strong> TB bukan penyakit genetika atau turunan, melainkan penyakit infeksi bakteri yang menular melalui udara.</p><h4>Mitos 2: &ldquo;TB menular lewat jabat tangan.&rdquo;</h4><p><strong>FAKTA:</strong> Penularan TB terutama terjadi melalui percikan droplet di udara dari saluran napas, bukan melalui jabat tangan.</p><h4>Mitos 3: &ldquo;Pasien TB harus dijauhi seumur hidup.&rdquo;</h4><p><strong>FAKTA:</strong> Pasien TB membutuhkan dukungan moral keluarga (PMO) dan masyarakat agar disiplin berobat sesuai arahan tenaga kesehatan hingga dinyatakan selesai oleh dokter.</p>',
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
                'answer'   => 'TB Care adalah platform kesehatan digital yang dikembangkan di lingkungan Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk membantu pengelolaan pencatatan, pengingat minum obat, dan pendampingan pasien Tuberkulosis bersama keluarga (PMO), kader, serta Puskesmas pembina.',
            ],
            [
                'question' => 'Siapa saja yang dapat menggunakan aplikasi TB Care?',
                'answer'   => "TB Care digunakan oleh kelompok peran berikut:\n1. Pasien TB & Keluarga (PMO): Mencatat bukti minum obat, melihat jadwal kontrol, skrining kontak serumah, dan mengakses materi edukasi di aplikasi Android.\n2. Kader Kesehatan: Memantau pasien wilayah desa binaan, memverifikasi asupan obat, dan mengirim pengingat.\n3. Petugas Puskesmas (PJTB): Mengelola data pengobatan, jadwal kontrol, dan pemeriksaan klinis via web admin & mobile.\n4. Dinas Kesehatan: Memantau rekapitulasi pengobatan tingkat daerah.",
            ],
            // 2. Penggunaan Aplikasi
            [
                'question' => 'Bagaimana pasien mendapatkan akun dan mulai menggunakan TB Care?',
                'answer'   => 'Pasien dapat didaftarkan oleh petugas Puskesmas pembina atau melakukan pendaftaran mandiri pada aplikasi TB Care Android untuk memilih Puskesmas serta wilayah domisili sehingga terhubung dengan pendampingan faskes terkait.',
            ],
            [
                'question' => 'Bagaimana jika pasien lupa kata sandi atau mengalami kendala teknis aplikasi?',
                'answer'   => 'Pasien dapat meminta bantuan petugas Puskesmas pembina untuk memperbarui akses atau menghubungi saluran bantuan resmi pengelola yang tercantum di bagian footer maupun halaman Kebijakan Privasi.',
            ],
            // 3. Pengobatan
            [
                'question' => 'Mengapa pengobatan Tuberkulosis harus dijalani minimal 6 bulan?',
                'answer'   => 'Untuk terapi standar TB sensitif obat, pengobatan umumnya dijalani minimal 6 bulan (atau lebih lama pada kondisi tertentu sesuai penetapan dokter) guna memastikan bakteri aktif maupun yang bertahan dalam tubuh tertangani tuntas dan mencegah terjadinya kekambuhan maupun resistensi obat.',
            ],
            [
                'question' => 'Apakah aplikasi TB Care menggantikan konsultasi langsung dengan dokter?',
                'answer'   => 'Tidak. TB Care adalah alat bantu pencatatan, pengingat jadwal, dan komunikasi pendampingan. Aplikasi ini tidak melakukan diagnosis otomatis, tidak menetapkan resep obat, dan tidak menggantikan evaluasi dokter maupun pemeriksaan dahak di Puskesmas.',
            ],
            // 4. Privasi
            [
                'question' => 'Data apa saja yang dikumpulkan dan bagaimana kerahasiaan data pasien dikelola?',
                'answer'   => 'TB Care mencatat data yang dibutuhkan untuk pendampingan pengobatan, seperti nama, NIK (identitas faskes), Puskesmas pembina, jadwal minum obat, dan riwayat konfirmasi asupan. Kata sandi di-hash (bcrypt), autentikasi API memakai token Sanctum di atas koneksi HTTPS/TLS, tautan ID web dienkripsi, serta akses dibatasi berdasarkan peran dan wilayah faskes (RBAC). Penjelasan lengkap tersedia di halaman Kebijakan Privasi.',
            ],
            // 5. Instalasi APK
            [
                'question' => 'Bagaimana cara memasang aplikasi TB Care dan apakah membutuhkan internet setiap saat?',
                'answer'   => 'Pengguna dapat mengunduh berkas instalasi Android (.APK) apabila rilis aktif sudah tersedia di bagian Unduh Android. Setelah terpasang dan akun masuk, alarm pengingat lokal tetap dapat berjalan meski sedang luring (offline), sedangkan koneksi internet dibutuhkan saat mengirim konfirmasi foto minum obat, memperbarui jadwal, dan mengirim pesan chat.',
            ],
        ];
    }
}

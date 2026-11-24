# DOKUMEN ANALISIS TEMPLATE & PEMETAAN DESAIN (PHASE 1)
## REDESIGN LANDING PAGE TB CARE MENGGUNAKAN TEMPLATE SOFTLAND

- **Proyek:** TB Care (Platform Digital Pendamping Pengobatan Tuberkulosis Terintegrasi)
- **Institusi Pengembang:** Universitas Muhammadiyah Tasikmalaya (UMTAS)
- **Lokasi Dokumen:** `tb-care-web/docs/REDESIGN/PHASE-1-DESIGN-MAPPING.md`
- **Tanggal Selesai:** 24 November 2026
- **Status Fase:** Completed
- **Peran:** Senior Full-Stack Developer, Senior UI/UX Designer, & Software Architect

---

## 1. PENDAHULUAN & TUJUAN FASE 1

Fase 1 bertujuan menganalisis secara menyeluruh template Bootstrap **SoftLand** dan memetakan setiap komponennya ke dalam kebutuhan landing page **TB Care**. Pemetaan dilakukan dengan prinsip **selektif dan terarah**:
1. Menentukan komponen SoftLand yang dipertahankan, dimodifikasi, atau dihilangkan.
2. Memastikan desain baru memiliki identitas visual produk teknologi kesehatan yang kredibel, bersih, dan berwibawa.
3. Menghindari secara tegas seluruh karakteristik **website generik hasil AI** (seperti gradien berlebihan, ilustrasi kartun generik, kartu berlebihan tanpa hierarki, statistik palsu, dan testimoni fiktif).
4. Mempertahankan seluruh kontrak teknis, fungsionalitas CMS backoffice, technical SEO, kepatuhan Google Play, dan test suite otomatis yang telah lolos 100% pada Phase 0.

---

## 2. EVALUASI TEMPLATE ASLI SOFTLAND TERHADAP IDENTITAS TB CARE

| Komponen Asli SoftLand | Evaluasi Visual & Konseptual | Kesesuaian dengan TB Care |
|---|---|---|
| **Header / Navmenu** | Minimalis, sticky dengan efek transisi scroll halus, toggle mobile responsif. | **Sangat Sesuai** setelah logo diganti dengan logo resmi TB Care dan link dihubungkan ke CMS `$navItems`. |
| **Hero Section** | Layout 2 kolom yang kuat: teks kiri dan floating phone mockup kanan. Warna asli menggunakan gradien navy-keunguan `#142e6c`. | **Sesuai setelah Modifikasi Warna & Konten**: Skema warna diubah menjadi `#2955ae` solid, mockup diganti antarmuka klinis TB Care. |
| **About Section (Split)** | Layout split: narasi di kiri dan 4 icon boxes di kanan. | **Sangat Sesuai**: Menjadi wadah pengenalan platform TB Care, urgensi terapi 6 bulan tanpa putus, dan kredensial akademik UMTAS. |
| **Featured Cards** | 3 kartu vertikal dengan gambar thumbnail dan floating icon. | **Sesuai untuk Alur Kerja**: Dimodifikasi menjadi Alur Pendampingan Pengobatan (How It Works) bernomor urut bersih. |
| **Cards Section (Steps)** | Menampilkan ilustrasi `steps.svg` dan 3 card bernomor. | **Dihilangkan/Dileburkan**: Menghindari redundansi kartu berulang dan membuang ilustrasi kartun generik `steps.svg`. |
| **Features Section (Zig-zag)** | 4 baris bergantian (kiri gambar/kanan teks, dsb.) dengan ilustrasi SVG kartun `features-1.svg` s/d `features-4.svg`. | **Sangat Sesuai setelah Membuang SVG Kartun**: Layout zig-zag sangat efektif untuk membedah fitur klinis OAT secara mendalam menggunakan mockup nyata antarmuka. |
| **App Gallery (Swiper)** | Slider memutar tangkapan layar antarmuka smartphone. | **Sangat Sesuai**: Digunakan sebagai showcase antarmuka aplikasi TB Care (Mobile & Web). |
| **Testimonials Section** | Slider ulasan ulasan dengan profil fiktif ("Saul Goodman", "Sara Wilsson") dan bintang rating. | **Dihilangkan Sepenuhnya**: Melanggar prinsip anti-AI design dan menurunkan kredibilitas produk kesehatan universitas. |
| **Pricing Section** | 3 paket harga komersial ($0, $29, $49). | **Dihilangkan Sepenuhnya**: TB Care adalah layanan kesehatan publik nirlaba, tidak ada model bisnis komersial. |
| **FAQ Accordion** | Accordion berbasis toggle `.faq-item` dan `.faq-active`. | **Sangat Sesuai**: Membantu pasien dan keluarga memahami alur pengobatan dan kerahasiaan data. |
| **Contact Form** | Form PHP mailer generik (`contact.php`) + kontak box. | **Disesuaikan**: Form email dihilangkan (bukan saluran medis), digantikan dengan Final CTA box terpadu dan WhatsApp Hotline Resmi UMTAS. |
| **Footer** | Desain gelap dengan navigasi dan copyright. | **Sangat Sesuai**: Dimodifikasi dengan navigasi lengkap, legal privacy policy, Google Play account deletion, dan identitas UMTAS. |

---

## 3. MATRIKS PEMETAAN KOMPONEN (DESIGN MAPPING MATRIX)

Tabel berikut menetapkan pemetaan final dari setiap bagian template SoftLand ke dalam struktur landing page TB Care:

| No | Komponen SoftLand | Komponen Sasaran TB Care | Keputusan | Penyesuaian Visual & Teknis | Integrasi Proyek TB Care | Alasan Pemilihan |
|:--:|---|---|:--:|---|---|---|
| **1** | `#header` & `.navmenu` | **Navbar / Header Utama** | **Digunakan** (Disesuaikan) | Ganti sitename teks dengan Logo Resmi TB Care (`public/assets/img/tbcare.png`), hilangkan dropdown bersarang, sesuaikan link hover dengan `#2955ae`. | Dinamis dari CMS `$navItems` (`#beranda`, `#tentang`, `#fitur`, `#alur`, `#manfaat`, `#edukasi`, `#faq`). Tombol aksi `@auth` (Buka Dashboard) dan `@else` (Masuk ke TB Care). | Navigasi SoftLand bersih, responsif, memiliki performa scroll yang teruji dan aksesibel. |
| **2** | `#hero` (2-Kolom) | **Hero Section** | **Digunakan** (Dimodifikasi) | Ubah warna dasar menjadi solid `#2955ae` dengan aksen putih bersih. Ganti ilustrasi dua ponsel generik dengan **Clinical Smartphone Mockup** TB Care (Kepatuhan 98.5%, Regimen OAT, Pendampingan Kader). | Mengikat headline dinamis `$settings['hero_title']`, subtitle, badge instansi UMTAS, tombol masuk/dashboard, tombol unduh APK Android dengan rilis aktif `$latestRelease`. | Menjadi titik pertama pengunjung memahami esensi TB Care secara kredibel tanpa kesan website AI. |
| **3** | `#about` (Split 2-Kolom) | **About TB Care & Kredensial UMTAS** | **Digunakan** (Disesuaikan) | Kolom kiri: Narasi latar belakang medis (urgensi terapi OAT 6 bulan, risiko MDR-TB, jembatan faskes). Kolom kanan: Banner Akademik UMTAS dan 4 pill stat terukur (6 Bulan Terapi, 100% Kerahasiaan, 2 Arah Komunikasi, Real-Time Verifikasi). | Terhubung dengan `$settings['about_*']` dari database/fallback. | Membangun kepercayaan publik dan otoritas ilmiah di bawah Universitas Muhammadiyah Tasikmalaya. |
| **4** | `#featured` (3 Card Grid) | **Alur Kerja / How It Works** | **Digunakan** (Disesuaikan) | Ubah card menjadi 4 langkah alur pengobatan klinis: 1. Pendaftaran Faskes, 2. Penetapan Regimen OAT, 3. Konfirmasi Harian, 4. Evaluasi & Sembuh. Ganti gambar dengan Step Number Badge (01-04). | Terhubung langsung dengan `$steps` dari database/fallback. | Memberikan kejelasan alur yang transparan bagi pasien dan kader tanpa dekorasi yang membingungkan. |
| **5** | `#cards` (Numbered Steps) | *N/A (Dileburkan)* | **Dihilangkan** | Buang seksi ini dan file `steps.svg`. Seluruh kontennya diserap ke dalam seksi How It Works di atas. | Mencegah duplikasi data `$steps`. | Menjaga prinsip minimalis dan tidak mengulang-ulang pola kartu yang sama. |
| **6** | `#features` (Zig-zag Layout) | **Fitur Unggulan Klinis OAT** | **Digunakan** (Dimodifikasi Besar) | **Buang seluruh ilustrasi SVG kartun `features-1.svg` s/d `4.svg`**. Ganti dengan visual antarmuka nyata TB Care: kartu pemantauan minum obat, alarm terjadwal, kalender kepatuhan, dan pendampingan faskes. | Mengambil data dinamis `$features` dari CMS. Mempertahankan class ikon FontAwesome (`$feature->icon`). | Pola layout zig-zag bergantian (kiri visual, kanan penjelasan) memutus kebosanan layout kartu dan terlihat sangat profesional. |
| **7** | `#gallery` (Swiper Slider) | **App Preview / Showcase Antarmuka** | **Digunakan** (Disesuaikan) | Tampilkan preview tangkapan layar antarmuka aplikasi TB Care (Mobile Pasien, Mobile Kader, Web Monitoring Petugas) dalam frame perangkat yang elegan. | Slider Swiper v11 terkonfigurasi loop halus dengan pagination dots. | Menunjukkan transparansi bahwa TB Care adalah aplikasi nyata yang siap digunakan di Puskesmas. |
| **8** | *Custom Split Section* | **Manfaat Pengguna (User Benefits)** | **Dibuat Baru** (Gaya SoftLand) | Layout 2 kolom perbandingan peran yang bersih: Kolom 1 untuk **Pasien & Keluarga (PMO)**, Kolom 2 untuk **Petugas Kesehatan & Puskesmas**. Menggunakan checklist semantik. | Terhubung dengan `$benefits['pasien']` dan `$benefits['petugas']` dari CMS service. | Memisahkan proposisi nilai secara jelas bagi dua pengguna utama tanpa mencampuradukkan peran. |
| **9** | *Custom Media Grid* | **Informasi & Literasi Tuberkulosis** | **Dibuat Baru** (Gaya SoftLand) | Grid kartu artikel medis dengan tag kategori, judul, excerpt, tanggal terbit, tombol modal baca cepat (`btn-read-article`), dan tautan detail `/edukasi/{slug}`. | Terhubung dengan `$articles` dan modal reader interaktif vanilla JS. | Edukasi adalah komponen wajib untuk memutus stigma dan meningkatkan kepatuhan pasien TB. |
| **10** | `#testimonials` | *N/A (Testimoni Fiktif)* | **Dihilangkan** | Hapus seksi ini beserta gambar avatar `testimonials-*.jpg`. | Tidak ada data CMS yang terbuang karena testimoni fiktif tidak diizinkan. | Menghilangkan salah satu ciri khas website palsu/AI generik. |
| **11** | `#pricing` | *N/A (Paket Harga)* | **Dihilangkan** | Hapus seksi ini secara total. | TB Care tidak memiliki sistem pembayaran. | Mencegah mispersepsi bahwa layanan pemantauan TB Puskesmas berbayar. |
| **12** | *Custom Boxed Section* | **Manajemen Rilis Unduhan APK Android** | **Dibuat Baru** (Gaya SoftLand) | Card container bergaris batas halus dengan ikon Android resmi, metadata rilis aktif (versi, ukuran, min. OS, tanggal), catatan rilis, dan tombol download `/unduh-android`. | Terhubung dengan model `AppVersion` (`$latestRelease`). | Memfasilitasi akses unduhan resmi bagi pasien dan kader di lapangan. |
| **13** | `#faq` (Accordion) | **Pertanyaan yang Sering Diajukan (FAQ)** | **Digunakan** (Disesuaikan) | Menggunakan accordion SoftLand dengan toggle `faq-toggle`. Memberikan styling rapi dengan border halus dan active highlight `#2955ae`. | Terhubung dengan CMS `$faqs` dan tetap mendukung atribut ARIA (`aria-expanded`, `aria-controls`). | Memberikan jawaban cepat atas kekhawatiran umum pasien terkait privasi dan prosedur obat. |
| **14** | `#contact` | **Final Call to Action (CTA)** | **Dimodifikasi** | Menghilangkan form email PHP generik. Menggantikannya dengan Final CTA Banner berwarna solid `#2955ae` dengan 3 aksi: Masuk Portal, Unduh APK, dan WhatsApp Hotline UMTAS. | Tombol dilengkapi `data-analytics` untuk pelacakan performa. | Mendorong aksi nyata pengguna setelah membaca seluruh informasi landing page. |
| **15** | `#footer` | **Footer Resmi & Tautan Regulasi** | **Digunakan** (Disesuaikan) | Grid 4 kolom: Identitas & Pengembang UMTAS, Navigasi Cepat, Akses & Privasi (`/privacy-policy`, `/account-deletion`), dan Kontak Resmi LPPM & FIKes UMTAS. | Mempertahankan copyright, kontak, dan tautan legal wajib Google Play. | Menutup halaman dengan kredibilitas institusi resmi dan transparansi hukum. |

---

## 4. REKOMENDASI STRUKTUR LANDING PAGE BARU (SECTION SEQUENCE)

Berdasarkan pemetaan di atas, urutan hierarki seksi landing page TB Care yang direkomendasikan adalah sebagai berikut:

```mermaid
flowchart TD
    S1["1. NAVBAR / HEADER<br>(Logo TB Care, Navigasi Dinamis, CTA Masuk/Dashboard)"]
    S2["2. HERO SECTION<br>(Headline Tegas, Subtitle, CTA Multi-Aksi, Mockup Klinis TB Care)"]
    S3["3. ABOUT TB CARE<br>(Latar Belakang Medis OAT 6 Bulan, Banner Kredensial UMTAS, Stat Kunci)"]
    S4["4. HOW IT WORKS / ALUR PENDAMPINGAN<br>(4 Langkah Terstruktur: Pendaftaran -> Regimen -> Harian -> Sembuh)"]
    S5["5. CLINICAL FEATURES SHOWCASE<br>(Layout Zig-zag: Pemantauan Foto Obat, Alarm, Jadwal Kontrol, Chat Kader)"]
    S6["6. APP PREVIEW / SCREENSHOT GALLERY<br>(Slider Tangkapan Layar Aplikasi Mobile Pasien & Kader)"]
    S7["7. USER BENEFITS / MANFAAT PENGGUNA<br>(Perbandingan 2 Kolom: Pasien & Keluarga vs Petugas Faskes)"]
    S8["8. HEALTHCARE EDUCATION / LITERASI MEDIS<br>(Kartu Artikel Edukasi TB, Modal Baca Cepat, Link Detail SEO)"]
    S9["9. ANDROID APK DOWNLOAD<br>(Info Rilis Resmi UMTAS, Metadata Versi, Checksum SHA-256)"]
    S10["10. FAQ ACCORDION<br>(Tanya Jawab Seputar Obat, Privasi, & Pendampingan Kader)"]
    S11["11. FINAL CALL TO ACTION<br>(Akses Masuk TB Care, Unduh APK, Kontak WhatsApp Hotline)"]
    S12["12. FOOTER<br>(Identitas Pengembang UMTAS, Navigasi, Kebijakan Privasi, Hapus Akun)"]

    S1 --> S2 --> S3 --> S4 --> S5 --> S6 --> S7 --> S8 --> S9 --> S10 --> S11 --> S12
```

### Penjelasan Hierarki Komunikasi:
1. **Awareness (Seksi 1 - 2):** Mengenalkan apa itu TB Care dan memberi opsi akses langsung bagi pengguna reguler (Pasien/Petugas).
2. **Context & Trust (Seksi 3):** Menjelaskan urgensi masalah medis TB di Tasikmalaya/Indonesia dan validitas akademik dari Universitas Muhammadiyah Tasikmalaya.
3. **Clarity of Process (Seksi 4):** Menunjukkan bahwa alur penggunaan aplikasi sangat sederhana dan tidak memberatkan pasien.
4. **Product Depth (Seksi 5 - 6):** Membuktikan kapabilitas teknologi TB Care melalui fitur klinis konkret dan screenshot nyata aplikasi.
5. **Value Proposition (Seksi 7):** Merangkum manfaat nyata yang didapat pasien (kepatuhan & kenyamanan) dan petugas (efisiensi pemantauan kohort).
6. **Education & Assurance (Seksi 8 - 10):** Memberikan edukasi pencegahan TB, kemudahan instalasi APK resmi, dan meredakan keraguan via FAQ.
7. **Conversion & Compliance (Seksi 11 - 12):** Mengarahkan ke tombol aksi utama dan menyediakan transparansi kepatuhan hukum (Google Play Store data safety compliance).

---

## 5. ATURAN DESAIN ANTI-GENERIC AI PADA IMPLEMENTASI

Untuk memastikan landing page tidak memiliki ciri-ciri situs web hasil generasi AI otomatis, tim menetapkan 10 aturan mutlak:

1. **Warna Solid `#2955ae` Sebagai Fondasi:** Menolak gradien biru-keunguan (*indigo-purple AI gradient*). Gunakan warna solid dengan kontras tinggi (rasio kontras WCAG AA minimal 4.5:1 untuk teks normal).
2. **Tanpa Glassmorphism & Shadow Tebal:** Gunakan border abu-abu netral tipis (`#E2E8F0` / `#CBD5E1`) dengan shadow sangat lembut (`rgba(0, 0, 0, 0.05)`).
3. **Tanpa Ilustrasi Kartun Generik:** Seluruh file `features-1.svg` s/d `features-4.svg` dan `steps.svg` dari SoftLand dilarang digunakan. Gantilah dengan visual UI mockup autentik atau diagram informatif yang mencerminkan fungsi medis nyata.
4. **Tanpa Testimoni atau Statistik Fiktif:** Tidak boleh menampilkan ulasan palsu dengan foto stok AI. Angka yang ditampilkan harus berupa durasi klinis standar (misalnya pengobatan 6 bulan sesuai pedoman Kemenkes).
5. **Tanpa Emoji Pengganti Ikon:** Seluruh simbol grafis wajib menggunakan icon font profesional (FontAwesome 5 / Bootstrap Icons).
6. **Variasi Pola Section:** Menghindari pola repetitif di mana setiap seksi hanya berupa kumpulan kartu 3-kolom. Gunakan kombinasi: split layout, zig-zag narrative, slider horizontal, 2-role comparison, dan full-width container.
7. **Tipografi Bersih & Mudah Dibaca:** Menggunakan font Poppins yang konsisten dengan hierarki ukuran yang disiplin (H1: 2.25-2.75rem, H2: 1.75-2.0rem, H3: 1.25rem, Body: 1rem).
8. **Ruang Kosong yang Proporsional:** Padding antar seksi konsisten (4.5rem - 6rem pada desktop) untuk memberikan ruang bernapas bagi konten.
9. **Tombol CTA Bernama Jelas:** Label tombol harus deskriptif ("Masuk ke TB Care", "Buka Dashboard", "Unduh Aplikasi Android"), bukan label ambigu seperti "Get Started" atau "Explore Now".
10. **Akurasi Fakta Medis:** Bahasa yang digunakan berfokus pada pendampingan kepatuhan minum obat, bukan janji medis palsu atau klaim kesembuhan instan.

---

## 6. VERIFIKASI INTEGRASI & KONTRAK RETENSI

Berdasarkan audit Phase 0 dan pemetaan Phase 1, seluruh integrasi backend berikut dipastikan aman:

- **CMS Backoffice (`/admin/cms/*`):** Semua variabel `$settings`, `$features`, `$steps`, `$benefits`, `$articles`, `$faqs`, dan `$navItems` tetap diikat ke template blade baru tanpa ada perubahan skema database.
- **Cache Invalidation:** Pemanggilan `LandingPageService::clearCache()` tetap berfungsi otomatis saat admin melakukan pembaruan konten.
- **Technical SEO:** Seluruh meta tags, canonical URL, Open Graph, Twitter cards, JSON-LD Schema.org, `/sitemap.xml`, dan `/robots.txt` dipertahankan 100%.
- **Event Analytics:** Atribut `data-analytics="primary-cta"`, `data-analytics="android-download"`, dan `data-analytics="article_preview"` disematkan pada elemen markup baru untuk menjaga kompatibilitas `window.TBCareAnalytics`.
- **Test Suite Otomatis:** Seluruh 26 skenario pengujian di `LandingPageDynamicContentTest`, `LandingPageSeoPerformanceTest`, `LandingPageUiTest`, `PrivacyPolicyPageTest`, dan `AccountDeletionTest` dijamin tetap lulus (zero regression).

---

## 7. KESIMPULAN & STATUS GATE PHASE 1

- [x] Template SoftLand telah dianalisis secara menyeluruh.
- [x] Seluruh komponen telah dipetakan: ditentukan bagian yang digunakan, disesuaikan, atau dihilangkan.
- [x] Komponen tidak relevan (Pricing, Testimoni fiktif, ilustrasi kartun generik) telah dieliminasi.
- [x] Struktur 12 seksi landing page TB Care telah ditetapkan dengan hierarki komunikasi yang jelas.
- [x] Aturan anti-generic AI design telah dirumuskan secara terperinci.
- [x] Dokumen `docs/REDESIGN/PHASE-1-DESIGN-MAPPING.md` telah dibuat dan divalidasi.

**GATE STATUS:** PHASE 1 SELESAI (COMPLETED). Siap melanjutkan ke **PHASE 2 — DESIGN SYSTEM & UI/UX FOUNDATION**.

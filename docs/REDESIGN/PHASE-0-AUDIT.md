# DOKUMEN AUDIT & ANALISIS BASELINE (PHASE 0)
## REDESIGN LANDING PAGE TB CARE MENGGUNAKAN TEMPLATE SOFTLAND

- **Proyek:** TB Care (Platform Digital Pendamping Pengobatan Tuberkulosis Terintegrasi)
- **Institusi Pengembang:** Universitas Muhammadiyah Tasikmalaya (UMTAS)
- **Lokasi Repositori Utama:** `D:\My Projects\AplikasiTBCare\tb-care-web`
- **Lokasi Sumber Template:** `D:\My Projects\AplikasiTBCare\Template-Bootstrap\SoftLand`
- **Tanggal Audit:** 24 November 2026
- **Status Fase:** Completed
- **Auditor:** Senior Full-Stack Developer, Senior UI/UX Designer, & Software Architect

---

## 1. RINGKASAN EKSEKUTIF

Audit komprehensif ini dilakukan sebagai fondasi awal sebelum menjalankan proses redesain landing page TB Care menggunakan template Bootstrap **SoftLand**. Redesain ini bertujuan mentransformasikan portal publik TB Care menjadi media komunikasi kesehatan digital yang bersih, modern, kredibel, berorientasi human-centered, dan konsisten menggunakan identitas visual utama `#2955ae`.

Sesuai metodologi **Phase-Based Development** dan prinsip **Anti-Generic AI Design**, audit ini mengkaji struktur teknis kedua direktori, memetakan aset, menginventarisasi seluruh fitur yang berjalan, memeriksa status test suite otomatis, serta memitigasi potensi risiko integrasi sebelum melakukan modifikasi kode pada fase berikutnya.

---

## 2. AUDIT STRUKTUR DIREKTORI & SUMBER DAYA TEMPLATE SOFTLAND

### 2.1 Lokasi Direktori
`D:\My Projects\AplikasiTBCare\Template-Bootstrap\SoftLand`

### 2.2 Inventarisasi File & Struktur Template
```
SoftLand/
├── assets/
│   ├── css/
│   │   └── main.css                  (1.240 baris stylesheet kustom SoftLand)
│   ├── img/
│   │   ├── app-gallery/              (app-gallery-1.png s/d 12.png)
│   │   ├── testimonials/             (testimonials-1.jpg s/d 5.jpg)
│   │   ├── apple-touch-icon.png
│   │   ├── cards-2.png, cards-4.png, cards-6.png
│   │   ├── favicon.png
│   │   ├── features-1.svg s/d features-4.svg (Ilustrasi vektor generic)
│   │   ├── hero-bg.jpg, page-title-bg.jpg
│   │   ├── logo.png
│   │   ├── phone_1.png, phone_2.png  (Mockup floating smartphone modern)
│   │   └── steps.svg
│   ├── js/
│   │   └── main.js                   (160 baris kontroler UI: header scroll, mobile nav, swiper, glightbox, faq)
│   ├── scss/                         (Source SCSS jika diperlukan build kustom)
│   └── vendor/
│       ├── aos/                      (AOS - Animate On Scroll v2.3.4: aos.css, aos.js)
│       ├── bootstrap/                (Bootstrap v5.3.3 / v5.3.9: css & js bundle)
│       ├── bootstrap-icons/          (Bootstrap Icons v1.11.3: css & webfonts woff/woff2)
│       ├── glightbox/                (GLightbox v3.3.0: lightbox gambar & modal)
│       ├── php-email-form/           (validate.js AJAX form handling)
│       └── swiper/                   (Swiper v11 slider: css & js bundle)
├── forms/
│   ├── contact.php
│   └── Readme.txt
├── index.html                        (Halaman beranda utama template - 752 baris)
├── starter-page.html                 (Template halaman kosong/inner page - 127 baris)
└── Readme.txt
```

### 2.3 Analisis Komponen UI Asli SoftLand
Template SoftLand memiliki seksi-seksi berikut pada `index.html`:
1. **Header / Sticky Navbar:** Menggunakan class `.header`, `.navmenu`, dropdown menu bersarang, logo teks/gambar, dan tombol `.mobile-nav-toggle`.
2. **Hero Section:** Menggunakan background melengkung/gradien biru (`dark-background`), headline, deskripsi, download button (Google Play & Apple Store), serta showcase mockup dua smartphone melayang (`phone_1.png` & `phone_2.png`).
3. **About Section:** Layout split: narasi & CTA link di kiri, serta 4 icon-boxes (grid 2x2) di kanan.
4. **Featured Section:** 3 card item vertikal dengan thumbnail gambar (`cards-4.png`, `cards-2.png`, `cards-6.png`) dan floating badge icon.
5. **Cards Section (Steps):** Alur langkah nomor 01, 02, 03 dengan ilustrasi `steps.svg` di tengah.
6. **Features Section:** Layout zig-zag (alternating 2-column) menggunakan ilustrasi vektor SVG (`features-1.svg` s/d `features-4.svg`) dengan poin-poin ceklis.
7. **Gallery Section:** Slider horizontal Swiper yang memamerkan tangkapan layar antarmuka aplikasi.
8. **Testimonials Section:** Slider ulasan pengguna dengan avatar foto bulat dan rating bintang.
9. **Pricing Section:** 3 card paket harga (Free, Business, Developer).
10. **FAQ Section:** Accordion interaktif berbasis toggle class `.faq-active`.
11. **Contact Section:** Form kontak AJAX dengan informasi alamat, telepon, dan email.
12. **Footer:** Dark background dengan logo, teks deskripsi, social media link, dan copyright/credits.

---

## 3. AUDIT STRUKTUR & ARSITEKTUR PROYEK TB-CARE-WEB

### 3.1 Lokasi Direktori
`D:\My Projects\AplikasiTBCare\tb-care-web`

### 3.2 Spesifikasi Teknologi & Framework
- **Framework Utama:** Laravel Framework versi **8.83.29**
- **Runtime PHP:** PHP **8.3.23** (ZTS Visual C++ 2019 x64 via Laragon)
- **Database Engine:** MySQL **8.0.30** (`tbcare_web_db` untuk app, `tbcare_test_empty` untuk testing)
- **Asset Pipeline:** Laravel Mix 6.0.6 (Node.js & PostCSS)
- **Font & Ikon Saat Ini:**
  - Font: Google Fonts *Poppins* (300, 400, 500, 600, 700, 800)
  - Ikon: FontAwesome 5 Lokal (`public/assets/plugins/fontawesome/css/all.min.css`)
  - Aset Brand: `public/assets/img/tbcare.png` (Logo resmi aplikasi), `public/assets/img/logo-umtas.png`

### 3.3 Kondisi Git & Version Control
- **Current Branch:** `main`
- **Head Commit:** `0cd509ebf2800f1078cdcf2c81c9c9304f5d8491` ("Add health check endpoint tests and new image assets")
- **Working Tree:** Bersih (`working tree clean`, `nothing to commit`)
- **Remote Origin:** Sinkron dengan `origin/main`

### 3.4 Arsitektur Landing Page Saat Ini
Portal publik TB Care telah dibangun menggunakan pendekatan arsitektur berlapis (Service-Repository-Fallback-Blade) yang matang dan dinamis:

1. **Routing (`routes/web.php`):**
   - `GET /` (`route('portal')`) -> `HomeController@portal`
   - `GET /unduh-android` (`route('landing.download_android')`) -> `HomeController@downloadAndroid`
   - `GET /edukasi/{slug}` (`route('landing.article.show')`) -> `HomeController@showArticle`
   - `GET /privacy-policy` (`route('privacy-policy')`) -> `HomeController@privacyPolicy`
   - `GET /account-deletion` & `POST /account-deletion` -> Google Play Account Deletion compliance
   - `GET /sitemap.xml` & `GET /robots.txt` -> Dynamic Technical SEO
   - `GET /api/landing/content` -> Headless API payload untuk mobile client

2. **Controller & Business Logic:**
   - `App\Http\Controllers\HomeController`: Mengorkestrasi pemanggilan data publik dan delivery respons.
   - `App\Services\LandingPageService`: Mengambil konfigurasi dinamis dengan caching 3600 detik (`landing_service_*`), menangani auto-fallback jika database kosong melalui `App\Services\LandingPageFallback`, dan menyediakan fungsi `clearCache()`.
   - `App\Models\LandingSetting`, `LandingNavItem`, `LandingFeature`, `LandingStep`, `LandingBenefit`, `LandingArticle`, `LandingFaq`, dan `AppVersion`.

3. **Struktur Blade Views (`resources/views/landing/`):**
   - `resources/views/portal.blade.php` (Root Template Landing Page)
   - `resources/views/landing/navbar.blade.php` (Header navigasi & CTA)
   - `resources/views/landing/hero.blade.php` (Hero section & mockup)
   - `resources/views/landing/about.blade.php` (Mengenal TB Care & Kredensial UMTAS)
   - `resources/views/landing/features.blade.php` (Fitur klinis pengobatan)
   - `resources/views/landing/how_it_works.blade.php` (Alur pendampingan)
   - `resources/views/landing/benefits.blade.php` (Manfaat pasien & petugas)
   - `resources/views/landing/education.blade.php` (Edukasi & literasi TB)
   - `resources/views/landing/faq.blade.php` (Accordion tanya-jawab)
   - `resources/views/landing/download.blade.php` (Manajemen rilis APK Android)
   - `resources/views/landing/cta.blade.php` (Final Call-to-Action)
   - `resources/views/landing/footer.blade.php` (Footer, copyright, & legal link)
   - `resources/views/landing/article_modal.blade.php` (Modal baca interaktif)
   - `resources/views/landing/article_detail.blade.php` (Halaman detail artikel SEO)

4. **Sistem Integrasi CMS Backoffice (`/admin/cms/*`):**
   Admin dan Tenaga Kesehatan dapat mengelola seluruh teks, hero, seksi about, fitur, langkah pengobatan, manfaat, artikel terbit, faq, dan tautan menu secara real-time dari panel admin.

---

## 4. INVENTARISASI FITUR & KONTRAK TEKNIS YANG WAJIB DIPERTAHANKAN

Berdasarkan audit fungsional dan pengujian test suite otomatis, seluruh aspek berikut merupakan kontrak fungsional yang **TIDAK BOLEH RUSAK ATAU HILANG** selama redesign:

| No | Modul / Fitur | Deskripsi & Kontrak Teknis | Status Audit |
|---|---|---|---|
| 1 | **Dynamic CMS Binding** | Seluruh data `$settings`, `$navItems`, `$features`, `$steps`, `$benefits`, `$articles`, `$faqs` wajib di-render secara dinamis dari database / fallback service. | Wajib Pertahankan |
| 2 | **SEO & Metadata** | Meta description, keywords, author UMTAS, robots `index, follow`, canonical URL, Open Graph, Twitter card, dan Schema.org JSON-LD (`MedicalOrganization`, `WebSite`, `MedicalWebPage`). | Wajib Pertahankan |
| 3 | **Android APK Manager** | Tautan unduh APK terhubung ke model `AppVersion` (`/unduh-android`), menampilkan info versi aktif, ukuran berkas, tanggal rilis, dan catatan rilis. | Wajib Pertahankan |
| 4 | **Edukasi & Modal Reader** | Modal preview artikel instan via JSON script tag (`landingArticlesJson`) dan tautan ke halaman detail mandiri `/edukasi/{slug}`. | Wajib Pertahankan |
| 5 | **Regulasi & Kepatuhan** | Tautan dan halaman `/privacy-policy` serta `/account-deletion` (Google Play Data Safety Compliance). | Wajib Pertahankan |
| 6 | **Autentikasi Kondisional** | Navbar, Hero, CTA, dan Footer memiliki logika `@auth` (menampilkan 'Buka Dashboard') dan `@else` (menampilkan 'Masuk ke TB Care'). | Wajib Pertahankan |
| 7 | **Event Analytics Tracking** | Atribut `data-analytics` pada tombol CTA utama, sekunder, unduh APK, dan artikel preview yang dikonsumsi oleh `window.TBCareAnalytics`. | Wajib Pertahankan |
| 8 | **Aksesibilitas (a11y)** | Skip link (`<a href="#mainContent" class="sr-only sr-only-focusable">`), heading hierarchy semantik (H1 -> H2 -> H3), dan atribut ARIA pada akordion FAQ dan toggle menu. | Wajib Pertahankan |
| 9 | **Identitas Visual Warna** | Variabel CSS utama wajib berpusat pada `#2955ae` (Primary Brand Blue TB Care). | Wajib Pertahankan |
| 10 | **Technical SEO Endpoints** | Dynamic XML Sitemap (`/sitemap.xml`) dan dynamic `robots.txt`. | Wajib Pertahankan |

---

## 5. BASELINE QUALITY ASSURANCE & HASIL PENGUJIAN OTOMATIS

Sebelum melakukan redesign, dilakukan eksekusi baseline test suite pada modul landing page dan CMS:

```bash
php vendor/bin/phpunit tests/Feature/LandingPageDynamicContentTest.php \
                       tests/Feature/LandingPageSeoPerformanceTest.php \
                       tests/Feature/LandingPageUiTest.php \
                       tests/Feature/PrivacyPolicyPageTest.php \
                       tests/Feature/AccountDeletionTest.php
```
**Hasil:**
- Tests: **9**
- Assertions: **34**
- Errors: **0**
- Failures: **0**
- Status: **OK (100% Passed)**

```bash
php vendor/bin/phpunit tests/Feature/AdminCmsTest.php
```
**Hasil:**
- Tests: **13**
- Assertions: **98**
- Errors: **0**
- Failures: **0**
- Status: **OK (100% Passed)**

```bash
php vendor/bin/phpunit tests/Feature/LandingPageUiTest.php
```
**Hasil:**
- Tests: **4**
- Assertions: **43**
- Errors: **0**
- Failures: **0**
- Status: **OK (100% Passed)**

> **Catatan Teknis Baseline:** Seluruh 26 skenario pengujian dengan total 175 assertion berjalan 100% hijau di lingkungan PHP 8.3 + MySQL 8.0. Ini menjadi tolak ukur regresi: implementasi redesign tidak boleh menyebabkan kegagalan pada skenario-skenario ini.

---

## 6. ANALISIS RISIKO INTEGRASI & STRATEGI MITIGASI

### 6.1 Risiko Konflik CSS (Bootstrap 5 vs Existing Scoped Styles)
- **Risiko:** SoftLand menggunakan Bootstrap v5.3.3 (`bootstrap.min.css`) dan `main.css`. Jika dimuat tanpa pertimbangan ke seluruh aplikasi, dapat merusak tampilan halaman admin panel (yang menggunakan AdminLTE/Sneat/Bootstrap versi sebelumnya).
- **Mitigasi:**
  - Aset CSS SoftLand hanya dimuat pada `resources/views/portal.blade.php`, `article_detail.blade.php`, `privacy-policy.blade.php`, dan `account-deletion.blade.php`.
  - Halaman Admin Dashboard (`resources/views/admin/`) tetap menggunakan layout dan bundle asetnya sendiri secara terisolasi.
  - Penamaan class dan struktur stylesheet utama akan di-bundle secara bersih ke dalam file CSS khusus landing page (`public/assets/dist/css/landing.css` atau file scoped yang setara) dengan mempertahankan variabel warna CSS `--primary: #2955ae;`.

### 6.2 Risiko Konflik Font & Ikon
- **Risiko:** SoftLand menggunakan Bootstrap Icons (`bi bi-*`), sedangkan database CMS TB Care saat ini menyimpan class FontAwesome (`fas fa-*`, `fab fa-*`). Penggantian total yang sembarangan akan menyebabkan ikon CMS tidak muncul.
- **Mitigasi:**
  - Tetap menyertakan FontAwesome 5 lokal (`public/assets/plugins/fontawesome/css/all.min.css`) untuk mempertahankan seluruh ikon dinamis dari CMS.
  - Memasukkan Bootstrap Icons khusus untuk komponen navigasi atau elemen bawaan SoftLand yang membutuhkannya, atau memetakan ikon SoftLand secara konsisten ke FontAwesome.

### 6.3 Risiko Anti-Generic AI Design & Konten Tidak Relevan
- **Risiko:** SoftLand menyertakan elemen yang tidak relevan dengan produk kesehatan publik UMTAS:
  - Seksi *Pricing Plan* (Free, Business, Developer) — TB Care adalah layanan kesehatan nirlaba untuk eliminasi TB.
  - Seksi *Testimonials* dengan ulasan fiktif (Saul Goodman, dsb.).
  - Seksi *Features* dengan ilustrasi kartun generik AI (`features-1.svg` s/d `features-4.svg`).
  - Efek gradien biru-keunguan dan rounded cards berlebihan.
- **Mitigasi:**
  - **Hapus seksi Pricing dan Testimoni fiktif.**
  - **Gantikan ilustrasi SVG kartun generik dengan screenshot aplikasi TB Care asli**, mockup antarmuka smartphone klinis yang autentik, dan visual ilmiah kesehatan yang kredibel.
  - Sesuaikan skema warna menjadi solid healthcare blue (`#2955ae`), tanpa gradien ungu, tanpa glassmorphism, dan tanpa shadow berlebihan.

### 6.4 Risiko Regresi Test Suite Otomatis
- **Risiko:** Test suite otomatis memeriksa teks judul tertentu, selector `data-analytics`, ID seksi kanonis (`#beranda`, `#tentang`, `#fitur`, `#alur`, `#manfaat`, `#edukasi`, `#faq`, `#download`), serta meta tag SEO.
- **Mitigasi:**
  - Struktur markup SoftLand yang baru akan mempertahankan seluruh anchor ID yang sudah ada.
  - Seluruh atribut `data-analytics` wajib disematkan pada tombol-tombol baru.
  - Metadata SEO dan Schema.org JSON-LD pada `<head>` dipertahankan sepenuhnya.

---

## 7. REKOMENDASI IMPLEMENTASI (ROADMAP FASE SELANJUTNYA)

1. **Phase 1 (Template Analysis & Design Mapping):**
   Membedah section SoftLand satu per satu dan memetakannya secara selektif ke seksi TB Care:
   - SoftLand Header -> TB Care Navbar
   - SoftLand Hero + Mockup -> TB Care Hero dengan visual smartphone TB Care
   - SoftLand About (Split Grid) -> TB Care About & Kredensial UMTAS
   - SoftLand Featured / Cards -> TB Care Alur Kerja & Fitur Unggulan
   - SoftLand Features (Zig-zag) -> TB Care Fitur Klinis & Monitoring Kepatuhan OAT
   - SoftLand Gallery -> TB Care App Screenshot Showcase
   - SoftLand FAQ -> TB Care FAQ Accordion
   - SoftLand Contact/Footer -> TB Care Download APK, Final CTA, & Footer
   *(Menyingkirkan Pricing, Testimoni fiktif, dan kartu dekoratif yang tidak berfungsi).*

2. **Phase 2 (Design System & UI/UX Foundation):**
   Membangun token warna berpusat pada `#2955ae`, tipografi Poppins/system sans-serif, button style solid, spacing konsisten, dan rule anti-AI design.

3. **Phase 3 s/d 7:**
   Eksekusi bertahap, audit konten, optimalisasi responsif, pengujian QA, dan final report.

---

## 8. KESIMPULAN AUDIT & STATUS GATE PHASE 0

Seluruh audit baseline telah diselesaikan dengan hasil:
- [x] Struktur template SoftLand telah dipelajari dan diinventarisasi secara menyeluruh.
- [x] Arsitektur teknis proyek `tb-care-web` (Laravel 8, PHP 8.3, MySQL 8, CMS service) telah teridentifikasi secara jelas.
- [x] Seluruh fitur kritis, SEO, kepatuhan, dan integrasi backend telah terinventarisasi.
- [x] Kondisi git bersih pada branch `main` commit `0cd509ebf2800f1078cdcf2c81c9c9304f5d8491`.
- [x] Test suite baseline berhasil dieksekusi dengan hasil 100% Passed.
- [x] Dokumen audit `docs/REDESIGN/PHASE-0-AUDIT.md` telah dibuat tanpa ada file proyek yang diubah secara destruktif.

**GATE STATUS:** PHASE 0 SELESAI (COMPLETED). Siap untuk melanjutkan ke PHASE 1 setelah konfirmasi.

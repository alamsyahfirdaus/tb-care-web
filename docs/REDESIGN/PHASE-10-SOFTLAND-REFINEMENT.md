# PHASE 10 — SOFTLAND TEMPLATE ALIGNMENT & RED BOX REFINEMENT

**Project:** TB Care Landing Page (`d:\My Projects\AplikasiTBCare\tb-care-web`)
**Branch:** `main` (working copy lokal; **NO COMMIT / NO PUSH / NO DEPLOY**)
**Date:** 2026-11-28
**Status:** **COMPLETED**

---

## 1. Penghapusan Elemen Kotak Merah (Red Box Removal)

Sesuai evaluasi visual terhadap screenshot landing page TB Care sebelumnya, dua elemen berikut telah dihapus bersih tanpa penambahan ornamen pengganti:

1. **Red Box #1 — Tombol CTA Navbar (`.navbar-actions`)**
   - **File Blade:** `resources/views/landing/navbar.blade.php`
   - **Perubahan:** Menghapus seluruh blok `<div class="navbar-actions">` yang menampilkan tombol `Masuk ke TB Care` / `Buka Dashboard` di kanan navbar. Header kini selaras dengan struktur **SoftLand**: brand logo di kiri (`TB Care`) + daftar link navigasi bersih di kanan + `#mobileToggle` di viewport tablet/mobile.
   - **File CSS:** `public/assets/dist/css/landing.css` — menghapus rule `.navbar-actions` (desktop & `@media (max-width: 991.98px)`).
   - **Fungsionalitas Terjaga:** Akses login & dashboard petugas (`route('login')` dan `route('dashboard')`) tetap tersedia jelas pada **Hero CTA**, **Final CTA**, dan **Footer**.

2. **Red Box #2 — Baris Eyebrow Hero (`.hero-eyebrow`)**
   - **File Blade:** `resources/views/landing/hero.blade.php`
   - **Perubahan:** Menghapus `<p class="hero-eyebrow">` di atas `<h1 id="heroHeadline">`. Hero langsung dibuka dengan headline utama yang tegas, subjudul, tombol aksi, ringkasan poin kepercayaan, dan frame mockup kanan — persis seperti struktur Hero template **SoftLand**.
   - **File CSS:** `public/assets/dist/css/landing.css` — menghapus rule `.hero-eyebrow`.

---

## 2. Penyelarasan Visual & Tata Letak ke Template SoftLand

Seluruh penyempurnaan mempertahankan `--primary: #2955ae;`, `--primary-dark: #1e3f85;`, nol gradient, nol decorative badges/pills, dan nol nested-box clutter:

| Area | File | Penyempurnaan yang Dilakukan |
| :--- | :--- | :--- |
| **Section Typography** | `landing.css` | Menyelaraskan `.section-title` ke skala SoftLand `2rem` (`32px`) dengan margin bawah header `3.25rem` dan `.section-subtitle` `1rem` (`16px`). Menyesuaikan `.hero-title` ke `2.5rem` (`40px`) dengan `line-height: 1.22`. |
| **About Metric Cells** | `landing.css` | Menghilangkan kesan *card inside card* pada `.stat-pills-grid` / `.stat-pill-item`: menghapus background abu-abu dan border kotak individual di dalam `.about-card-banner`, diganti garis pemisah atas tipis (`border-top: 1px solid var(--border-color)`) dan tipografi metrik terbuka (`Min. 6 Bulan`, `Terproteksi`, `2 Arah`, `Terintegrasi`). |
| **How It Works Steps** | `landing.css` | Menyelaraskan `.step-card` dengan gaya `#cards .card-item` SoftLand: permukaan datar `var(--bg-section-alt)`, `border: none`, `box-shadow: none`, padding `2.25rem 1.75rem`, serta nomor `.step-num` (`01`–`04`) solid `#2955ae` (`opacity: 1; font-size: 1.75rem; font-weight: 700`). |
| **Fitur Klinis Grid** | `landing.css` | Menghapus shadow & efek hover lift SaaS pada `.feature-card`, menggunakan `border-radius: var(--radius-sm)` dan border tipis rata untuk tampilan editorial bersih. |
| **App Preview Gallery** | `landing.css` | Menyelaraskan `.gallery-card-item` ke `#gallery` SoftLand dengan menghapus wrapper card putih luar (background, border, shadow, dan padding berlebih), serta menyamakan `.gallery-img-frame` (`border-radius: 28px`, `border: 4px solid var(--text-heading)`). |
| **Benefits & Education** | `landing.css` | Menyeragamkan `.benefit-card` dan `.edu-card` tanpa `box-shadow` berlebih dan tanpa loncatan hover (`transform: none`). |
| **Download APK Guide** | `download.blade.php`, `landing.css` | Menghilangkan 4 mini-card berborder di dalam `.download-box` menjadi `.install-step-item` terbuka dengan hairline `border-top`, serta menyesuaikan `.install-steps-row` (`minmax(170px, 1fr)`) sehingga `Langkah 1`–`Langkah 4` tersusun sejajar 1 baris rapi di desktop (`4` kolom) tanpa baris yatim (`3+1`). |
| **FAQ Accordion** | `landing.css` | Menyelaraskan `.faq-item` ke SoftLand `#faq`: `border-radius: 5px`, border lembut `rgba(15, 23, 42, 0.14)`, gap `0.9375rem`, dan latar lembut aktif `.faq-active` (`#f4f7fc`). |

---

## 3. Fungsionalitas & Perubahan User yang Dijaga Utuh

- Seluruh route Laravel, autentikasi (`login`, `dashboard`), AdminLTE CMS, API mobile, FAQ interaktif, Article Modal, halaman detail `/edukasi/{slug}`, `/privacy-policy`, `/account-deletion`, `/sitemap.xml`, `/robots.txt`, serta penafian medis & keterangan ilustrasi data contoh tetap berfungsi normal.
- Editan manual pengguna sebelum sesi ini (penamaan `Universitas Muhammadiyah Tasikmalaya` pada `LandingPageFallback.php`, `general.blade.php`, `navbar.blade.php`, `LandingPageUiTest.php`, serta komentar pada `footer.blade.php` lines 18–21) dijaga tanpa perubahan.

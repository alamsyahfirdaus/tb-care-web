# PHASE 10 — SOFTLAND TEMPLATE VS TB CARE COMPARISON

**Project:** TB Care Landing Page (`d:\My Projects\AplikasiTBCare\tb-care-web`)
**Reference Template:** `d:\My Projects\AplikasiTBCare\Template-Bootstrap\SoftLand` (`index.html`, `assets/css/main.css`)
**Reference Visuals:** SoftLand BootstrapMade PDF vs TB Care Pre-Refinement Screenshot PDF (with Red Box #1 & Red Box #2)
**Date:** 2026-11-28

---

## 1. Tujuan Evaluasi

Dokumen ini memetakan perbedaan struktural dan visual antara landing page TB Care saat ini dan template referensi **SoftLand**, sekaligus mengidentifikasi dua elemen spesifik yang ditandai **kotak merah (Red Box)** pada screenshot review agar seluruh perbaikan berlangsung terarah, minimalis, natural, dan tanpa merusak fungsi Laravel/CMS/Backend.

---

## 2. Identifikasi Elemen Kotak Merah (Red Box)

| No | Lokasi di Screenshot | File & Elemen Target | Alasan Penandaan | Tindakan Phase 10 |
|----|----------------------|----------------------|------------------|-------------------|
| **Red Box #1** | Navbar kanan atas | `resources/views/landing/navbar.blade.php` (`.navbar-actions`: tombol `Masuk ke TB Care` / `Buka Dashboard`) | Pada template **SoftLand**, header navigasi bersifat bersih hanya dengan brand logo di kiri dan link teks navigasi di kanan, tanpa tombol CTA kotak di bar navigasi. Tombol CTA sudah tersedia langsung di Hero section, Final CTA, dan Footer. | **Hapus** blok `.navbar-actions` dari `navbar.blade.php` dan aturan CSS `.navbar-actions` dari `landing.css` tanpa menggantinya dengan ornamen baru. |
| **Red Box #2** | Hero section di atas `<h1>` | `resources/views/landing/hero.blade.php` (`<p class="hero-eyebrow">...`) | Template **SoftLand** Hero langsung memulai bagian teks dengan Headline utama (`<h1>`), subjudul, dan tombol aksi tanpa baris teks eyebrow/tag pre-headline di atas `<h1>`. | **Hapus** elemen `<p class="hero-eyebrow">` dari `hero.blade.php` dan aturan CSS `.hero-eyebrow` dari `landing.css` tanpa menggantinya dengan badge/pill baru. |

---

## 3. Matriks Perbandingan 12 Komponen (SoftLand vs TB Care)

| # | Komponen | Referensi SoftLand (`index.html` & `main.css`) | Kondisi TB Care Sebelum Alignment | Keputusan Refinement |
|---|----------|------------------------------------------------|-----------------------------------|----------------------|
| 1 | **Navbar** | Sticky header, brand di kiri, `.navmenu` link bersih di kanan, `.mobile-nav-toggle` di mobile, tanpa tombol CTA di header. | Memiliki brand + `Universitas Muhammadiyah Tasikmalaya`, link navigasi `#navbarLinks`, mobile toggle `#mobileToggle`, plus `.navbar-actions` tombol CTA biru (**Red Box #1**). | Hapus `.navbar-actions`; pertahankan brand text, nav links, mobile toggle `44x44px`, dan struktur sticky header bersih. |
| 2 | **Hero (`#beranda`)** | 2 kolom (`col-lg-8` konten + `col-lg-4` frame smartphone), langsung `<h1>` + paragraf deskripsi + tombol aksi + mockup HP kanan. Tidak ada eyebrow text/pill. | 2 kolom (`.hero-grid`) dengan `<p class="hero-eyebrow">` di atas `<h1>` (**Red Box #2**), label versi kecil `v...` di dalam tombol download, 3 CTA, `ul.hero-trust-list`, mockup HP kanan. | Hapus `<p class="hero-eyebrow">` dan hapus label versi `<small>v...</small>` di tombol Hero agar tipografi Hero langsung tegas dan bersih seperti SoftLand; pertahankan seluruh CTA (`Android APK`, `Masuk ke TB Care`/`Buka Dashboard`, `#tentang`), `hero-trust-list`, dan mockup HP. |
| 3 | **About (`#tentang`)** | Layout 2 kolom terbuka (`col-xl-5` narasi + `col-xl-7` 2x2 blok fitur), banyak ruang napas (`.section { padding: 60px 0 }`). | 2 kolom; panel kanan `.about-card-banner` masih membungkus 4 mini-card berborder (`.stat-pill-item` di dalam `.stat-pills-grid`) -> kesan *card inside card*. | Hilangkan border & background box pada `.stat-pill-item` menjadi sel metrik terbuka dengan garis pemisah tipis (*hairline divider*), menghilangkan nested-box. |
| 4 | **Alur Penggunaan (`#alur`)** | Bagian `#cards` memakai `.card-item` permukaan abu-abu lembut datar (`color-mix` light tint, `padding: 50px 30px`, tanpa border/box-shadow tebal) dengan nomor `01/02/03` besar `font-weight: 700`. | `.steps-grid` menggunakan `.step-card` berbentuk kartu putih dengan border & shadow yang berat. | Selaraskan `.step-card` dengan gaya `#cards .card-item` SoftLand: permukaan solid `#f8fafc`, `border: none`, `box-shadow: none`, nomor `01`–`04` tegas berwarna `#2955ae` (`font-size: 1.75rem`, `font-weight: 700`). |
| 5 | **Fitur Aplikasi (`#fitur`)** | Grid/blok fitur bersih dan terbuka dengan penekanan tipografi judul & deskripsi ringkas tanpa ketergantungan kotak ber-shadow. | 6 modul klinis dalam `.feature-card` berborder & ber-shadow di dalam `.features-grid`. | Ringankan berat visual `.feature-card` (kurangi box-shadow, gunakan tampilan bersih border tipis/permukaan rapi sesuai SoftLand) agar grid 3x2 tetap terstruktur namun terasa ringan & tidak kaku. |
| 6 | **App Preview (`#preview`)** | `#gallery` menampilkan frame layar smartphone langsung di dalam Swiper carousel (`.swiper-wrapper` padding vertikal `60px`, active slide menonjol, dots pagination bersih) **tanpa kotak card putih luar**. | `.gallery-card-item` membungkus `.gallery-img-frame` dengan card putih berborder & padding luar tambahan. | Lepas wrapper border, background box, dan box-shadow pada `.gallery-card-item` agar frame layar HP tampil langsung di Swiper gallery persis seperti SoftLand `#gallery`. |
| 7 | **Manfaat Aplikasi (`#manfaat`)** | Konten terstruktur bersih dengan batas antar blok ringan dan tipografi jelas, tanpa pill warna-warni. | `.benefit-card` memakai border dan shadow dengan label peran teks polos (`.benefit-role-tag`). | Pertahankan struktur 3 peran (Pasien, PMO/Keluarga, Tenaga Kesehatan); selaraskan ketebalan border dan spacing dengan ritme minimalis SoftLand. |
| 8 | **Edukasi TB (`#edukasi`)** | Mengikuti ritme `.section-title` center + grid editorial bersih tanpa badge kategori berwarna. | `.edu-card` menampilkan artikel edukasi dinamis CMS + tombol modal/halaman detail + disclaimer medis. | Pastikan keseragaman `.section-header` (`h2` skala `32px`), jarak grid rapi, serta nol badge/ikon dekoratif. |
| 9 | **Download Android (`#download`)** | Mengikuti kontainer section bersih tanpa kotak berlapis-lapis di dalam kotak. | `.download-box` memuat status rilis, tombol download/peringatan rilis, dan 4 `.install-step` berupa mini-card berborder di dalam box (*card inside card*). | Sederhanakan step instalasi di dalam `.download-box` menjadi grid terbuka dengan garis pemisah ringan tanpa border kotak bagian dalam. |
| 10 | **FAQ (`#faq`)** | `.col-lg-10` terpusat, `.faq-item` rata (`padding: 20px`, `margin-bottom: 15px`, `border-radius: 5px`, border halus `15%` opacity, warna background aktif lembut `.faq-active`). | `.faq-item` accordion dengan `.faq-question-btn` dan chevron fungsional. | Selaraskan `border-radius: 5px`, padding `1.25rem`, border lembut, dan active background `#f4f7fc` agar terasa identik dengan SoftLand `#faq`. |
| 11 | **Final CTA** | Bagian penutup tegas sebelum footer, tanpa gradient, teks jelas, tombol kontras tinggi. | `.final-cta-section` solid `#2955ae` dengan tombol Download Android dan Masuk/Dashboard. | Pertahankan komposisi solid `#2955ae` (tanpa gradient) dan pastikan konsistensi tombol CTA dengan Hero. |
| 12 | **Footer (`footer`)** | Kolom informasi bersih, link navigasi tersusun rapi, garis pembatas tipis di bawah sebelum copyright. | 4 kolom (`TB Care` termasuk baris unit yang di-comment user di `footer.blade.php` lines 18–21, `Navigasi`, `Akses & Privasi`, `Kontak Resmi`) + copyright bar. | Pertahankan struktur 4 kolom dan komentar user di `footer.blade.php` sepenuhnya; rapikan spasi tipografi sesuai SoftLand. |

---

## 4. Batasan Desain yang Ditegakkan

1. **Warna Utama Tetap:** `--primary: #2955ae;` dan `--primary-dark: #1e3f85;` tetap digunakan sebagai identitas utama TB Care.
2. **Tanpa Elemen AI-Generik:** Nol gradient, nol glassmorphism/backdrop-blur dekoratif, nol badge/pill dekoratif, nol ikon hiasan, nol emoji.
3. **Pelestarian Fungsional:** Seluruh route Laravel, autentikasi, portal CMS AdminLTE, API, download APK, modal artikel, halaman detail artikel, Kebijakan Privasi, Hapus Akun, disclaimer medis, dan editan manual user (`Universitas Muhammadiyah Tasikmalaya`, comment di footer) tetap utuh.

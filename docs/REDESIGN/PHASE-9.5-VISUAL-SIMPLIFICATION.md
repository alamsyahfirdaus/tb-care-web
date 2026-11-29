# PHASE 9.5 — VISUAL SIMPLIFICATION & HUMAN-DESIGNED REFINEMENT
## TB Care Landing Page (`tb-care-web`)

**Tanggal:** 28 November 2026
**Branch:** `main`
**Commit Baseline:** `9977ec7` (Content & UX Refinement) -> `8b960f7` (Visual Simplification + Recovery Finalization Working Copy)
**Status:** **COMPLETED — ALL VERIFIED** *(Items require human content/deployment confirmation)*

---

## A. Objective

Menyederhanakan tampilan visual landing page TB Care hasil redesign SoftLand agar tampil seperti website institusi kesehatan resmi dan produk digital yang dirancang manusia (*human-designed*), bukan template generik atau hasil *AI-generated*:

- **LESS DECORATION, MORE CLARITY**
- **LESS ICONS, MORE TYPOGRAPHY**
- **LESS BADGES, MORE CONTENT HIERARCHY**
- **LESS CARDS, MORE NATURAL LAYOUT**
- **ZERO GRADIENTS** (Warna utama solid `#2955ae`)

---

## B. Visual Problems Identified

Audit terhadap kondisi sebelum penyederhanaan (commit `9977ec7`) mengidentifikasi beberapa pola visual berlebih:

1. **Badge/pill di hampir setiap section:** Setiap section menggunakan komponen `.section-badge` / `.hero-badge` berikon dan berbentuk kapsul (`border-radius: 9999px`) di atas judul `<h2>` (Hero, About, How It Works, Features, App Preview, Benefits, Education, Download, FAQ).
2. **Ikon dekoratif berlebih (97 kemunculan referensi ikon di views):**
   - Checkmark bulat pada daftar narasi About (`fa-check`) dan checklist Manfaat (`fa-check-circle`).
   - Kotak ikon besar di setiap Feature card (`.feature-icon-wrapper`) dan header kartu Edukasi (`.edu-card-top`).
   - Ikon berulang pada badge section, tombol CTA sekunder/navigasi (`fa-th-large`, `fa-sign-in-alt`, `fa-info-circle`), role tag Manfaat (`fa-user-injured`, `fa-user-md`), link footer (`Akses & Privasi`), dan metadata rilis APK.
3. **Number badge bulat pada workflow:** Langkah 01–04 memakai lingkaran solid `.step-num-badge` berukuran tetap.
4. **FAQ category pill pada setiap pertanyaan:** Label kategori (`.faq-category-badge`) berulang di dalam setiap tombol pertanyaan FAQ.
5. **Bug visual ditemukan saat audit pemulihan (Recovery Check):**
   - `app_preview.blade.php` masih menyisakan markup `.section-badge` dengan `<i class="fas fa-mobile-alt">` meskipun CSS `.section-badge` sudah dihapus.
   - `article_modal.blade.php` dan `article_detail.blade.php` menggunakan `.badge.badge-primary` (BS4) di atas Bootstrap 5 / non-Bootstrap sehingga kategori pada modal tampil putih-di-atas-putih (tidak terbaca).
   - `landing.css` menggunakan `.article-modal-close` padahal Blade memakai `.btn-close-modal`, serta belum mendefinisikan `.article-modal-footer` dan `.article-meta-badge`.
   - Aturan Bootstrap 5 (`ul { padding-left: 2rem; }`) mengalahkan reset `* { padding: 0; }`, menyebabkan `.footer-links-list` dan `.benefit-items-list` menjorok 32px ke kanan.
   - Dead CSS (`.about-feature-icon`, `.edu-card-top`, `.features-zigzag`, `.features-item`, `.feature-check-list`, `.feature-visual-box`) masih tertinggal di `landing.css`.

---

## C. Decorative Icons Removed

Total ikon FontAwesome/Bootstrap Icons pada template landing berkurang dari **97 kemunculan** (commit `9977ec7`) menjadi **45 kemunculan di file Blade** (**41 elemen ikon ter-render** pada DOM beranda `GET /` dengan artikel database), seluruhnya berstatus **fungsional**.

| Icon / Kelas | Lokasi | Tujuan | Keputusan |
|---|---|---|---|
| `fas fa-heartbeat` | Hero badge (`hero.blade.php`) | Dekorasi eyebrow pill | **REMOVE** |
| `fas fa-info-circle` | Hero tombol "Pelajari", About badge | Dekorasi tombol & section badge | **REMOVE** |
| `fas fa-th-large`, `fas fa-sign-in-alt` | Navbar, Hero, CTA, Footer links | Dekorasi aksi masuk/dashboard | **REMOVE** |
| `fas fa-shield-alt`, `fas fa-clinic-medical`, `fas fa-user-friends` | Hero trust list | Ikon poin kepercayaan | **REMOVE** |
| `fas fa-check` (x3), `fas fa-university` | About list & UMTAS banner | Checkmark bulat & ikon banner | **REMOVE** |
| `fas fa-route`, `fas fa-cubes`, `fas fa-graduation-cap`, `fas fa-hand-holding-medical`, `fas fa-question-circle` | Section badges (`how_it_works`, `features`, `education`, `benefits`, `faq`) | Dekorasi pill judul section | **REMOVE** |
| `fas fa-mobile-alt` | `app_preview.blade.php` `.section-badge` | Dekorasi pill judul preview | **REMOVE** (saat recovery) |
| `fab fa-android` (section badge & footer link) | `download.blade.php` section badge, `footer.blade.php` link | Dekorasi badge & link footer | **REMOVE** |
| `fas fa-pills`, `fas fa-bell`, `fas fa-chart-line`, `fas fa-calendar-check`, `fas fa-comments`, `fas fa-book-medical` | Feature card icon wrappers (`features.blade.php`) | Kotak ikon fitur | **REMOVE** |
| `fas fa-book-medical`, `fas fa-shield-virus` | Kartu atas Edukasi (`.edu-card-top`) | Dekorasi banner kartu artikel | **REMOVE** |
| `fas fa-user-injured`, `fas fa-user-md`, `fas fa-check-circle` (x9+) | Manfaat Pasien & Petugas (`benefits.blade.php`) | Tag peran & bullet checklist | **REMOVE** |
| `fas fa-shield-alt`, `fas fa-user-times` | Footer kolom "Akses & Privasi" | Dekorasi link teks | **REMOVE** |
| `fas fa-tag`, `fas fa-file-archive`, `fas fa-mobile-alt`, `fas fa-calendar-alt`, `fas fa-bullhorn` | Download metadata rilis kondisional (`download.blade.php`) | Dekorasi metadata versi APK | **REMOVE** (saat recovery) |
| `fas fa-bars` | `navbar.blade.php` | Hamburger toggle menu mobile | **KEEP (Fungsional)** |
| `fab fa-android` | Hero CTA, Download box & CTA, Final CTA | Identitas unduh APK Android | **KEEP (Fungsional)** |
| `fab fa-whatsapp` | Final CTA & Footer kontak | Identitas tautan WhatsApp bantuan | **KEEP (Fungsional)** |
| `fas fa-chevron-down` | `faq.blade.php` accordion buttons | Indikator buka/tutup FAQ | **KEEP (Fungsional)** |
| `fas fa-exclamation-triangle` | `hero.blade.php` alert session error | Peringatan kegagalan unduh | **KEEP (Fungsional)** |
| `fas fa-expand-alt`, `fas fa-arrow-right` | `education.blade.php` tombol Baca/Lengkap | Indikator modal pratinjau & halaman penuh | **KEEP (Fungsional)** |
| `fas fa-notes-medical` | `education.blade.php` disclaimer | Penanda penafian medis resmi | **KEEP (Fungsional)** |
| `fas fa-info-circle`, `fas fa-pills`, `fas fa-user-nurse`, `fas fa-camera`, `fas fa-check-circle` | Hero mockup, App Preview slides, Notice APK | Simulasi UI ponsel & penanda informasi penting | **KEEP (UI Simulasi / Info)** |
| `fas fa-shield-alt`, `fas fa-shield-virus`, `fas fa-lock` | `download.blade.php` SHA-256 & catatan keamanan APK | Penanda verifikasi keamanan APK | **KEEP (Fungsional)** |
| `fas fa-university`, `fas fa-map-marker-alt`, `fas fa-envelope`, `fas fa-globe` | `footer.blade.php` kolom brand & kontak resmi | Identifikasi alamat fisik, email, domain | **KEEP (Semantik Kontak)** |
| `fas fa-times`, `fas fa-calendar-alt`, `fas fa-user-edit`, `fas fa-arrow-left`, `fas fa-home` | `article_modal.blade.php`, `article_detail.blade.php` | Tutup modal, metadata publikasi, tombol kembali | **KEEP (Fungsional)** |
| `bi bi-arrow-up-short` | `portal.blade.php` tombol scroll-top | Indikator kembali ke atas | **KEEP (Fungsional)** |

*(Tidak ada ikon yang diganti dengan emoji atau karakter Unicode dekoratif.)*

---

## D. Badge and Pill Removal

1. **Dihapus 100% (Target: `0` decorative badges/pills):**
   - `.section-badge` dihapus dari seluruh 8 section (`about`, `how_it_works`, `features`, `app_preview`, `benefits`, `education`, `download`, `faq`) beserta aturan CSS-nya.
   - `.hero-badge` dihapus dari `hero.blade.php` dan diganti `.hero-eyebrow` (teks uppercase polos tanpa background/border/pill).
   - `.step-num-badge` (lingkaran angka 01–04) dihapus dari `how_it_works.blade.php`.
   - `.faq-category-badge` dihapus dari item dinamis & 8 item fallback `faq.blade.php`.
   - `.benefit-role-tag` diubah dari pill kapsul menjadi label teks uppercase dengan `border-bottom`.
   - `.badge.badge-primary` di `article_modal.blade.php` dan `article_detail.blade.php` diganti menjadi label teks editorial `.edu-tag`.
   - Badge versi `vX.Y.Z` pada Hero CTA dan pill metadata APK kondisional di `download.blade.php` disederhanakan menjadi teks bersih tanpa pill wrapper.
2. **Dipertahankan sesuai aturan fungsional:**
   - Status simulasi UI dalam frame ponsel hero (`.mockup-badge` `Contoh Baik`, `Terverifikasi`) sebagai representasi komponen antarmuka aplikasi.
   - Banner informasi transparan (`.mockup-demo-banner` di Hero & App Preview) serta Official Medical Disclaimer Banner (`.education-disclaimer-card`).

---

## E. Gradient Audit

Pemeriksaan menyeluruh dilakukan terhadap CSS (`public/assets/dist/css/landing.css`), view Blade (`resources/views/portal.blade.php`, `resources/views/landing/*.blade.php`), inline `style=""`, `<svg>`, serta computed CSS `getComputedStyle(el).backgroundImage` di Headless Chrome DOM:

- Pencarian `linear-gradient`, `radial-gradient`, `conic-gradient`, `gradient` pada `landing.css` dan seluruh view landing: **0 temuan**.
- Pemeriksaan Chrome DOM computed styles pada seluruh node halaman `/`: **0 elemen menggunakan gradient (`computedGradientsCount: 0`)**.
- Latar section CTA tetap menggunakan warna solid resmi `#2955ae` (`--primary`).

---

## F. Card Simplification

- Menghilangkan `.feature-icon-wrapper` kotak ikon di dalam 6 kartu Fitur (`features.blade.php`), menyisakan judul dan deskripsi yang bersih dengan fokus tipografi.
- Menghilangkan `.edu-card-top` banner berikon pada kartu Edukasi (`education.blade.php`), mengubah kartu menjadi tata letak editorial murni (`Kategori -> Judul -> Ringkasan -> Tanggal & Aksi`).
- Menghilangkan kotak ikon `.umtas-badge-icon` di panel kanan `about.blade.php` dan ikon checkmark bulat pada 3 peran `about.blade.php` serta daftar Manfaat (`benefits.blade.php`).
- Mengubah daftar Manfaat menjadi tipografi teks tebal beraksen garis tepi kiri tipis (`border-left: 2px solid var(--primary-light)`) tanpa checkbox icon.
- Menghapus CSS card layout lama yang tidak terpakai (`.features-zigzag`, `.feature-visual-box`, `.feature-check-list`, `.about-feature-icon`, `.edu-card-top`).

---

## G. Typography Refinement

- **Hero Eyebrow (`.hero-eyebrow`):** Teks polos `0.8125rem`, `font-weight: 600`, `text-transform: uppercase`, `letter-spacing: 0.08em`, `#2955ae`.
- **Workflow Step Number (`.step-num`):** Tipografi numeral editorial besar (`2rem`, `font-weight: 800`, `opacity: 0.18`, `#2955ae`) menggantikan badge lingkaran.
- **Role Label (`.benefit-role-tag`):** Teks uppercase `0.75rem`, `letter-spacing: 0.06em`, `border-bottom: 2px solid var(--primary-light)`.
- **Hero Trust List (`.hero-trust-list`):** Semantic `<ul>` tanpa border/pill dengan penanda `::before` garis mendatar (`—`).
- **Perbaikan Alignment Daftar:** Menambahkan `padding-left: 0; margin-bottom: 0;` pada `.navbar-nav-links`, `.benefit-items-list`, dan `.footer-links-list` agar tidak terdorong `32px` oleh aturan Bootstrap `ul { padding-left: 2rem; }`.
- **Perbaikan Modal & Halaman Artikel:** Menambahkan `.btn-close-modal`, `.article-meta-badge`, `.article-modal-footer` pada `landing.css`, serta inline spacing/layout untuk kutipan dan tombol bawah pada `article_detail.blade.php`.

---

## H. Sections Modified

1. Navbar (`navbar.blade.php`) — hapus ikon dari CTA masuk/dashboard.
2. Hero (`hero.blade.php`) — `.hero-eyebrow`, CTA bersih tanpa ikon tambahan, `<ul>` trust list.
3. About (`about.blade.php`) — hapus `.section-badge`, `.about-feature-icon`, `.umtas-badge-icon`.
4. How It Works (`how_it_works.blade.php`) — hapus `.section-badge`, ganti lingkaran angka menjadi `.step-num`.
5. Features (`features.blade.php`) — hapus `.section-badge` dan `.feature-icon-wrapper`.
6. App Preview (`app_preview.blade.php`) — hapus `.section-badge`, rapikan banner keterangan ilustrasi.
7. Benefits (`benefits.blade.php`) — hapus `.section-badge`, hapus ikon tag peran dan seluruh `.benefit-check-icon`.
8. Education (`education.blade.php`) — hapus `.section-badge` dan `.edu-card-top`.
9. Article Modal & Detail (`article_modal.blade.php`, `article_detail.blade.php`) — ganti `.badge.badge-primary` dengan `.edu-tag`, perbaiki spacing & tata letak modal/detail.
10. Download (`download.blade.php`) — hapus `.section-badge` dan dekorasi mini-ikon metadata rilis kondisional.
11. FAQ (`faq.blade.php`) — hapus `.section-badge` dan `.faq-category-badge` dari item dinamis & fallback.
12. Final CTA (`cta.blade.php`) — hapus ikon dari CTA masuk/dashboard, pertahankan ikon fungsional Android & WhatsApp.
13. Footer (`footer.blade.php`) — hapus ikon pada tautan navigasi kolom "Akses & Privasi".

---

## I. Files Modified

- `public/assets/dist/css/landing.css`
- `resources/views/landing/navbar.blade.php`
- `resources/views/landing/hero.blade.php`
- `resources/views/landing/about.blade.php`
- `resources/views/landing/how_it_works.blade.php`
- `resources/views/landing/features.blade.php`
- `resources/views/landing/app_preview.blade.php`
- `resources/views/landing/benefits.blade.php`
- `resources/views/landing/education.blade.php`
- `resources/views/landing/article_modal.blade.php`
- `resources/views/landing/article_detail.blade.php`
- `resources/views/landing/download.blade.php`
- `resources/views/landing/faq.blade.php`
- `resources/views/landing/cta.blade.php`
- `resources/views/landing/footer.blade.php`
- `docs/REDESIGN/PHASE-9.5-VISUAL-SIMPLIFICATION.md`
- `docs/REDESIGN/FINAL-REPORT.md`

*(Backend, controllers, models, routes, migrations, API, autentikasi, dan aset AdminLTE tidak diubah.)*

---

## J. Responsive Testing

Pengujian langsung pada Headless Chrome (CDP) pasca-edit terakhir di 5 viewport:

| Viewport | `clientWidth` | `scrollWidth` | Overflow | Broken Img | Console/HTTP Errors | Mobile Toggle |
|---|---:|---:|---:|---:|---:|---|
| Desktop `1920x1080` | 1905 px | 1905 px | **0 px** | 0 | 0 | Hidden (Desktop Nav active) |
| Laptop `1366x768` | 1351 px | 1351 px | **0 px** | 0 | 0 | Hidden (Desktop Nav active) |
| Tablet `768x1024` | 768 px | 768 px | **0 px** | 0 | 0 | Visible |
| Mobile `390x844` | 390 px | 390 px | **0 px** | 0 | 0 | Visible |
| Mobile `360x740` | 360 px | 360 px | **0 px** | 0 | 0 | Visible |
| Article Detail (`1366px`) | — | — | **0 px** | 0 | 0 | Desktop Nav active |

*Catatan: `desktop_1920` dan `laptop_1366` memiliki `clientWidth = width - 15px` karena lebar scrollbar vertikal standar browser; `scrollWidth == clientWidth` (`0 px` horizontal overflow).*

---

## K. Functional Testing

1. **HTTP Smoke Test Endpoint Publik (`http://127.0.0.1:8000`):**
   - `GET /` → **200 OK**
   - `GET /unduh-android` → **302 Redirect** (safe redirect dengan fallback alert jika rilis belum aktif)
   - `GET /privacy-policy` → **200 OK**
   - `GET /account-deletion` → **200 OK**
   - `GET /login` → **200 OK**
   - `GET /sitemap.xml` → **200 OK** (`application/xml`, valid `<urlset>`)
   - `GET /robots.txt` → **200 OK** (`text/plain`, `Disallow: /admin/`, `Allow: /`)
   - `GET /edukasi/mengenal-tuberkulosis-penyebab-penularan-fakta-medis` → **200 OK**
2. **Kontrol Interaktif DOM (Headless Chrome CDP):**
   - **Mobile Nav Toggle (`390px`):** klik ke-1 membuka menu (`.open` & `aria-expanded="true"`), klik ke-2 menutup kembali (`aria-expanded="false"`).
   - **Anchor Links:** seluruh 16 tautan anchor `#...` di DOM memiliki target ID yang valid (`missingAnchorTargets: []`).
   - **Swiper App Preview:** `swiperReady: true` (`.swiper-initialized`).
   - **FAQ Accordion:** 8 item FAQ aktif; klik item ke-2 menutup item ke-1 dan membuka item ke-2 (`secondExpanded: true`, `aria-expanded="true"`).
   - **Article Reader Modal:** tombol Baca membuka `#articleModal` dengan judul, kategori `PENGETAHUAN DASAR`, tanggal `20 Nov 2026`, tombol close X rapi, dan footer terpisah garis; tombol tutup mengembalikan status tertutup.

---

## L. PHPUnit Results

Dijalankan penuh setelah perubahan final kode & CSS:

1. `php artisan test --without-tty`:
   - **Result:** `345 passed` (`0 failures`, `0 errors`)
   - **Time:** `102.54s`
2. `php .\vendor\bin\phpunit`:
   - **Result:** `OK (345 tests, 3773 assertions)`
   - **Failures / Errors:** `0 failures`, `0 errors`
   - **Time:** `01:37.405` (Memory `84.00 MB`)

---

## M. Before and After Summary

| Aspek Visual | Sebelum (`9977ec7`) | Sesudah (Phase 9.5 Visual Simplification) |
|---|---|---|
| Section badge pill di atas heading | 8 section memakai `.section-badge` berikon | **0** section badge |
| Hero eyebrow | Pill kapsul berikon `fa-heartbeat` | Teks polos uppercase `.hero-eyebrow` |
| Ikon FontAwesome/BI pada views landing | 97 kemunculan (termasuk dekoratif & checklist) | 45 di source / 41 ter-render (hanya fungsional & simulasi) |
| Nomor langkah alur | Lingkaran biru solid `.step-num-badge` | Angka editorial besar semi-transparan `.step-num` |
| Fitur cards | Kotak ikon besar di tiap kartu | Judul + deskripsi bersih |
| Manfaat list & role tag | Pill tag berikon + `fa-check-circle` di tiap poin | Label uppercase bergaris bawah + left-border tipis tanpa ikon |
| Kartu Edukasi | Header warna biru + ikon besar `.edu-card-top` | Editorial murni: kategori teks, judul, cuplikan, footer |
| FAQ pertanyaan | Tiap soal punya `.faq-category-badge` | Teks pertanyaan bersih dengan indikator chevron fungsional |
| Gradient CSS | 0 | **0** (terverifikasi CSS, HTML inline, & computed DOM) |
| List alignment (Bootstrap 5) | Footer links & benefit items menjorok 32px | Rata kiri presisi (`padding-left: 0px`) |
| Article Modal & Detail | Kategori modal putih-di-atas-putih, footer modal tanpa padding | Kategori `.edu-tag` terbaca jelas, modal header/footer/close terstruktur |

---

## N. Remaining Issues

1. **Git History Sesi Recovery (`8b960f7`):** Sebelum sesi recovery dimulai, sebuah commit lokal `8b960f7` (`Add new image files to the public/images directory`, ahead of `origin/main`) sudah mencatat draf awal visual simplification beserta 21 gambar uji dari run test sebelumnya. Sesuai aturan recovery, riwayat git tidak di-reset; perubahan lanjutan perbaikan modal, alignment, dead CSS, `app_preview`, dan dokumentasi berada di working tree uncommitted untuk ditinjau sebelum commit/push resmi.
2. **Item Konfirmasi Manusia (Tidak Berubah dari Phase 9.5 Content/UX):**
   - Konfirmasi nomor WhatsApp resmi (`62893829624` di CMS vs `6282215161998` di Privacy Policy & Mobile).
   - Konfirmasi alamat kampus resmi (`Jl. Tamansari No. 20` vs `Jl. Tamansari No.KM 2,5, Mulyasari`).
   - Konfirmasi email `tbcare@umtas.ac.id` dan nama unit `LPPM & Fakultas Ilmu Kesehatan, UMTAS`.
   - Tinjauan medis & sitasi resmi oleh tenaga kesehatan mitra UMTAS untuk 4 artikel edukasi bawaan.
   - Publikasi berkas APK produksi via menu Admin (`/app-versions`), saat ini kondisional karena `app_versions` belum memiliki rilis aktif.

---

## O. Final Status

```text
PHASE 9.5 VISUAL SIMPLIFICATION
COMPLETED — ALL VERIFIED
```
*(Seluruh verifikasi teknis visual, responsive 5 viewport, fungsional, HTTP smoke test, dan 345 PHPUnit tests / 3,773 assertions dinyatakan LULUS tanpa commit/push/deploy.)*

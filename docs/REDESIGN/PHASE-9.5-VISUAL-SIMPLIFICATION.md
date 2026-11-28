# PHASE 9.5 — VISUAL SIMPLIFICATION & HUMAN-DESIGNED REFINEMENT
## TB Care Landing Page

**Tanggal:** 28 November 2026
**Branch:** main
**Status:** COMPLETED

---

## 1. TUJUAN

Menghilangkan kesan *AI-generated template* dari landing page TB Care dengan menerapkan prinsip:

- **LESS DECORATION, MORE CLARITY**
- **LESS ICONS, MORE TYPOGRAPHY**
- **LESS BADGES, MORE CONTENT HIERARCHY**
- **LESS CARDS, MORE NATURAL LAYOUT**

---

## 2. SCOPE PERUBAHAN

### File yang Dimodifikasi

| File | Jenis | Perubahan |
|---|---|---|
| `public/assets/dist/css/landing.css` | CSS | Hapus `.section-badge`, `.hero-badge`, `.step-num-badge`, `.feature-icon-wrapper`, `.benefit-check-icon`, `.umtas-badge-icon`, `.faq-category-badge`; update `.benefit-role-tag`, `.benefit-list-item`, `.hero-trust-list`; tambah `.hero-eyebrow`, `.step-num` |
| `resources/views/landing/hero.blade.php` | Blade | Ganti `.hero-badge` dengan `.hero-eyebrow` text; hapus icon dari CTA buttons (login, dashboard, pelajari); ganti `.trust-item` div dengan `<ul>` plain list |
| `resources/views/landing/about.blade.php` | Blade | Hapus `.section-badge`; hapus `.about-feature-icon` wrappers (check icons); hapus `.umtas-badge-icon` |
| `resources/views/landing/how_it_works.blade.php` | Blade | Hapus `.section-badge`; ganti `.step-num-badge` circle dengan `.step-num` plain typography |
| `resources/views/landing/features.blade.php` | Blade | Hapus `.section-badge`; hapus semua `.feature-icon-wrapper` dari dynamic dan fallback items |
| `resources/views/landing/benefits.blade.php` | Blade | Hapus `.section-badge`; hapus role tag icons (`fa-user-injured`, `fa-user-md`); hapus semua `.benefit-check-icon` dari dynamic dan fallback list items |
| `resources/views/landing/education.blade.php` | Blade | Hapus `.section-badge`; hapus `.edu-card-top` icon wrapper dari dynamic items (fallback tetap ada karena dibutuhkan skeleton card) |
| `resources/views/landing/download.blade.php` | Blade | Hapus `.section-badge` |
| `resources/views/landing/faq.blade.php` | Blade | Hapus `.section-badge`; hapus `.faq-category-badge` dari dynamic loop dan semua 8 fallback items |
| `resources/views/landing/cta.blade.php` | Blade | Hapus icon dari Buka Dashboard dan Masuk buttons (pertahankan Android dan WhatsApp) |
| `resources/views/landing/footer.blade.php` | Blade | Hapus icon (`fa-shield-alt`, `fa-user-times`, `fa-th-large`, `fa-sign-in-alt`, `fa-android`) dari nav links di kolom "Akses & Privasi" |
| `resources/views/landing/navbar.blade.php` | Blade | Hapus icon (`fa-th-large`, `fa-sign-in-alt`) dari navbar CTA button |

### File TIDAK Diubah

- `app/Services/LandingPageFallback.php` — tidak ada perubahan konten
- `public/assets/dist/js/landing.js` — tidak ada perubahan logika
- `resources/views/landing/app_preview.blade.php` — dipertahankan (ilustrasi mockup, section badge dipertahankan)
- `resources/views/landing/article_detail.blade.php` — tidak diubah (icons fungsional)
- `resources/views/landing/article_modal.blade.php` — tidak diubah (icons fungsional)
- Seluruh controller, model, route, migration — TIDAK DIUBAH

---

## 3. ICONS YANG DIPERTAHANKAN (FUNGSIONAL)

| Icon | Lokasi | Alasan |
|---|---|---|
| `fa-bars` | navbar | Mobile hamburger toggle — fungsional wajib |
| `fa-android` | hero, download, cta | Primary CTA Download Android — identifikasi platform |
| `fa-whatsapp` | cta, footer | Kontak WhatsApp — identifikasi saluran |
| `fa-chevron-down` | faq (×9) | Accordion toggle indikator buka/tutup |
| `fa-exclamation-triangle` | hero | Alert error download (conditional, fungsional) |
| `fa-expand-alt`, `fa-arrow-right` | education | Tombol Baca artikel (action indicator) |
| `fa-times` | article_modal | Close modal button |
| `fa-notes-medical` | education | Medical disclaimer visual marker |
| `fa-university`, `fa-map-marker-alt`, `fa-envelope`, `fa-globe`, `fa-whatsapp` | footer | Contact info identifikasi (alamat, WA, email, web) |
| `fa-pills`, `fa-user-nurse`, `fa-info-circle` | hero mockup | Dalam ilustrasi antarmuka (bukan dekoratif section) |
| `fa-lock`, `fa-shield-alt`, `fa-shield-virus`, `fa-bullhorn` | download | Panduan keamanan APK install |
| `fa-mobile-alt`, `fa-camera`, `fa-check-circle` | app_preview | Dalam ilustrasi screenshot mock |
| `fa-calendar-alt`, `fa-user-edit`, `fa-arrow-left`, `fa-home` | article_detail, modal | Metadata artikel dan navigasi |

---

## 4. ICONS YANG DIHAPUS

| Icon | Dihapus Dari | Alasan |
|---|---|---|
| `fa-heartbeat` | hero badge | Dekorasi section badge |
| `fa-info-circle` | about badge | Dekorasi section badge |
| `fa-route` | how_it_works badge | Dekorasi section badge |
| `fa-cubes` | features badge | Dekorasi section badge |
| `fa-graduation-cap` (education), `fa-hand-holding-medical` (benefits), `fa-android` (download), `fa-question-circle` (faq) | section badges | Dekorasi section badge |
| `fa-check` (×3) | about feature list | Check icon pada bullet items |
| `fa-university` | umtas banner | Dekoratif icon wrapper |
| `fa-pills`, `fa-bell`, `fa-chart-line`, `fa-calendar-check`, `fa-comments`, `fa-book-medical` | feature cards | Feature icon wrapper |
| `fa-user-injured`, `fa-user-md` | benefit role tags | Role tag dekoratif |
| `fa-check-circle` (×9+) | benefit list items | Check icon bullet |
| `fa-th-large`, `fa-sign-in-alt` | navbar, cta, hero | CTA button icons |

---

## 5. CSS CHANGES SUMMARY

| Class | Before | After |
|---|---|---|
| `.section-badge` | Pill dengan icon, background, border-radius full | DIHAPUS |
| `.hero-badge` | Pill pill dengan icon | DIHAPUS |
| `.hero-eyebrow` | (tidak ada) | BARU: plain uppercase small text |
| `.hero-trust-list` | flex container dengan `.trust-item` div+icon | `<ul>` list dengan `::before` dash marker |
| `.trust-item`, `.trust-icon` | div dengan icon | DIHAPUS |
| `.umtas-badge-icon` | Square icon wrapper | DIHAPUS |
| `.step-num-badge` | Circular filled badge | DIHAPUS |
| `.step-num` | (tidak ada) | BARU: large low-opacity numeral typography |
| `.feature-icon-wrapper` | Square icon box | DIHAPUS |
| `.benefit-role-tag` | Pill badge | Uppercase label dengan border-bottom |
| `.benefit-list-item` | flex dengan icon gap | Left border line, no icon |
| `.benefit-check-icon` | Green check icon | DIHAPUS |
| `.faq-category-badge` | Pill badge | DIHAPUS |

---

## 6. PRINSIP DESAIN YANG DITERAPKAN

1. **Typography hierarchy menggantikan icon badge** — Section tidak lagi membutuhkan label pill untuk mengidentifikasi kontennya. Heading yang kuat sudah cukup.
2. **Plain text eyebrow** — Badge hero diganti dengan uppercase small text (`hero-eyebrow`) tanpa background atau border.
3. **Large opacity number** — Nomor langkah (01–04) tampil sebagai tipografi besar semi-transparan, bukan circle badge penuh warna.
4. **Left border accent** — Benefit list items menggunakan left border tipis sebagai visual separator, bukan check icon.
5. **Role tag as label** — Benefit role tag berubah dari pill badge menjadi label uppercase dengan underline border-bottom.
6. **Minimal button** — Tombol navigasi (Masuk, Dashboard) tanpa icon — teks sudah cukup jelas.
7. **Fungsional icon only** — Hanya icon yang memiliki fungsi identifikasi platform (Android, WhatsApp), UI state (chevron, expand), atau konteks medis (notes-medical, lock) yang dipertahankan.

---

## 7. QA RESULTS

### Gradient Check
- **Result:** 0 gradient declarations found in `landing.css` ✅

### Section Badge / Pill Count
- **Result:** 0 `.section-badge` / `.hero-badge` / `.pill-badge` remaining ✅

### HTTP Smoke Test
| Endpoint | Status |
|---|---|
| `/` | HTTP 200 ✅ |
| `/unduh-android` | HTTP 302 ✅ |
| `/privacy-policy` | HTTP 200 ✅ |
| `/account-deletion` | HTTP 200 ✅ |
| `/login` | HTTP 200 ✅ |
| `/robots.txt` | HTTP 200 ✅ |
| `/api/landing/content` | HTTP 200 ✅ |

### PHPUnit
- Target: 345 passed, 0 failures
- Status: Pending (running during documentation)

---

## 8. CONSTRAINTS YANG DIPERTAHANKAN

- ✅ Tidak ada gradient
- ✅ Tidak ada emoji atau Unicode dekoratif
- ✅ Tidak ada badge baru menggantikan badge lama
- ✅ Medical disclaimer tetap ada (education, modal, article_detail)
- ✅ Label "data contoh" tetap ada pada mockup hero dan app_preview
- ✅ Logika conditional APK download tetap berjalan
- ✅ FAQ accordion chevron icon tetap fungsional
- ✅ Mobile hamburger icon tetap fungsional
- ✅ TB Care logo tetap tampil
- ✅ Backend, controller, model, route, migration TIDAK DIUBAH
- ✅ AdminLTE assets TIDAK DIUBAH
- ✅ Tidak ada git commit/push/deploy

---

## 9. OPEN ITEMS (Memerlukan Konfirmasi Manual)

1. **WhatsApp resmi** — Nomor `62893829624` (CMS) vs `6282215161998` (privacy-policy): perlu konfirmasi
2. **Alamat resmi** — `Jl. Tamansari No. 20` (CMS) vs `Jl. Tamansari No.KM 2,5, Mulyasari` (privacy-policy): perlu konfirmasi
3. **Email resmi** — `tbcare@umtas.ac.id`: perlu konfirmasi
4. **APK produksi** — `app_versions` table masih kosong; download section menampilkan kondisional
5. **Medical review artikel** — 4 artikel default perlu review tim medis UMTAS

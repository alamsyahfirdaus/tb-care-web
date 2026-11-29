# PHASE 10 — VISUAL & FUNCTIONAL QUALITY ASSURANCE REPORT

**Project:** TB Care Landing Page (`d:\My Projects\AplikasiTBCare\tb-care-web`)
**Date:** 2026-11-28
**Browser Engine:** Headless Google Chrome (DevTools Protocol via `qa_cdp.mjs` & `audit_visual.mjs`)
**Backend Test Runner:** PHPUnit `9.6.23`
**Status:** **PASSED (ALL CHECKS GREEN)**

---

## 1. Verifikasi Multi-Viewport Responsive (Chrome CDP)

Diakses terhadap server lokal `http://127.0.0.1:8000/` pasca penyelarasan akhir SoftLand dan pembersihan cache (`php artisan view:clear`):

| Viewport Name | Dimensi | Overflow (`scrollWidth - clientWidth`) | Broken Images | Swiper Init | Mobile Toggle | Desktop Nav | Font Body | Errors (JS / Console / HTTP >=400) | Status |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **Desktop** | `1920x1080` | `0px` | `0 / 2` | `true` | `false` (hidden) | `true` (visible) | `16px` | `0` | **PASS** |
| **Laptop** | `1366x768` | `0px` | `0 / 2` | `true` | `false` (hidden) | `true` (visible) | `16px` | `0` | **PASS** |
| **Tablet** | `768x1024` | `0px` | `0 / 2` | `true` | `true` (visible) | `false` (drawer) | `16px` | `0` | **PASS** |
| **Smartphone** | `390x844` | `0px` | `0 / 2` | `true` | `true` (visible) | `false` (drawer) | `16px` | `0` | **PASS** |
| **Smartphone Small** | `360x740` | `0px` | `0 / 2` | `true` | `true` (visible) | `false` (drawer) | `16px` | `0` | **PASS** |

---

## 2. Verifikasi Audit Visual DOM (`audit_visual.mjs` & Visual Screenshot Inspection)

| Pemeriksaan | Hasil Pengukuran | Status |
| :--- | :--- | :---: |
| **Computed Gradients** | `0` (`computedGradientsCount: 0`) | **PASS** |
| **Residual Decorative Badges / Pills** | `0` (`residualDecorativeElementsCount: 0`) | **PASS** |
| **Preview Section Badge** | `false` (`null`) | **PASS** |
| **FAQ Category Badge Pills** | `0` (`faqCategoriesCount: 0`) | **PASS** |
| **List Padding Alignment** | `footerUlPaddingLeft: 0px`, `benefitUlPaddingLeft: 0px` | **PASS** |
| **Medical Disclaimer Banner** | `true` (tampil di section Edukasi) | **PASS** |
| **Mockup Data Illustration Banner** | `true` (tampil di Hero & App Preview) | **PASS** |
| **Rendered Icons (Functional Only)** | `40` ikon fungsional pada DOM `/` (navigation, FAQ chevrons, download/WA CTA, modal controls, medical disclaimer, contact links, hero mockup) | **PASS** |
| **Red Box #1 (Navbar `.navbar-actions`)** | Dihapus bersih pada seluruh screenshot desktop (`1920`, `1366`) & mobile (`768`, `390`, `360`) | **PASS** |
| **Red Box #2 (Hero `.hero-eyebrow`)** | Dihapus bersih di atas `<h1>` pada seluruh screenshot | **PASS** |
| **Download Install Steps (`sec_download.png`)** | 4 langkah tampil sejajar 1 baris rapi tanpa nested border kotak | **PASS** |

---

## 3. Verifikasi Interaktivitas & Endpoint Publik

### A. Interactive Controls (Chrome CDP)
- **Mobile Navigation Drawer (`390x844`):** Klik `#mobileToggle` membuka menu (`openAfterClick: true`), klik kedua menutup menu (`closedAfterSecondClick: true`).
- **FAQ Accordion (`1366x768`):** `8` item FAQ terdeteksi; klik item ke-2 membuka jawaban (`secondExpanded: true`) dengan background tint `#f4f7fc`.
- **Education Article Modal (`1366x768`):** Klik `[data-article-id]` membuka modal (`modalOpen: true`, judul & tanggal `20 Nov 2026` terisi akurat); klik `[data-close-modal]` menutup modal bersih (`modalClosed: true`).
- **Internal Anchor Navigation:** Seluruh `16` link anchor mengarah ke target yang valid (`missingAnchorTargets: []`).
- **Halaman Detail Artikel (`/edukasi/mengenal-tuberkulosis-penyebab-penularan-fakta-medis`):** Judul ter-render valid dan `overflowPx: 0`.

### B. Smoke Test Endpoint Publik (PowerShell `Invoke-WebRequest`)
- `GET /` -> **`200 OK`**
- `GET /privacy-policy` -> **`200 OK`**
- `GET /account-deletion` -> **`200 OK`**
- `GET /edukasi/mengenal-tuberkulosis-penyebab-penularan-fakta-medis` -> **`200 OK`**
- `GET /login` -> **`200 OK`**

---

## 4. Full Automated Test Suite (`php .\vendor\bin\phpunit`)

Dijalankan penuh setelah seluruh perubahan kode Phase 10 (CSS, Blade, test cleanup):

```text
PHPUnit 9.6.23 by Sebastian Bergmann and contributors.

OK (345 tests, 3797 assertions)
Time: 02:02.035, Memory: 84.00 MB

Untracked files check in public/images: 0
```

Seluruh **345 test** (**3,797 assertions**) lulus tanpa *error*, tanpa *failure*, tanpa *skipped*, dan tidak meninggalkan artefak file gambar uji pada `public/images/`.

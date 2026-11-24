# RELEASE MANIFEST — TB CARE WEB PRODUCTION
## Versi Rilis: v1.0.0 (Landing Page, Dynamic CMS, APK Distribution & Brand Consistency)
**Tanggal Rilis:** 23 November 2026  
**Target Domain:** https://tbcare.umtas.ac.id  
**Repositori Lokal:** `D:\My Projects\AplikasiTBCare\tb-care-web`  
**Status Rilis:** **RELEASE PACKAGE READY** (Ready for Server Deployment by IT UMTAS)

---

## 1. IDENTITAS ARSIP RILIS (RELEASE PACKAGE)

| Parameter | Nilai / Spesifikasi |
|---|---|
| **Nama File Paket** | `tbcare-release-v1.0.0.zip` |
| **Lokasi Penyimpanan** | `D:\My Projects\AplikasiTBCare\releases\tbcare-release-v1.0.0.zip` |
| **Ukuran Arsip (Compressed)** | `21,509,732 bytes` (~20.51 MB) |
| **Ukuran Ekstraksi (Uncompressed)**| `87,993,864 bytes` (~83.92 MB) |
| **Jumlah File Termasuk** | `2,468 file` |
| **Algoritma Checksum** | `SHA-256` |
| **Nilai Checksum (SHA-256)** | `84ce7d49d98f4a0b31b660d4f7b5b6eaf99d709f29f53f83b6368283eb44eb9e` |
| **File Verifikasi Checksum** | `D:\My Projects\AplikasiTBCare\releases\tbcare-release-v1.0.0.zip.sha256` |

> **Catatan Keamanan Paket:**
> Paket rilis bersih dari file sensitif (`.env` produksi, credential, keyfile), direktori version control (`.git`), direktori vendor (`vendor/` diinstall di server via Composer), dan file cache/log pengujian lokal.

---

## 2. REPOSITORY & BASE COMMIT METADATA

| Komponen | Status / Nilai |
|---|---|
| **Active Branch** | `main` |
| **Base Commit Hash** | `74e1b87` (*commit dasar terverifikasi pada git log lokal*) |
| **Status Perubahan Git** | File modifikasi pada views, routes, models, dan file deploy baru telah diaudit dan diintegrasikan ke dalam paket rilis v1.0.0. Tidak ada push sepihak tanpa konfirmasi tim IT UMTAS. |
| **Status Test Suite** | **329 Tests Passed (100% Green)**, 3,558 Assertions, 0 Failures, 0 Regressions. |

---

## 3. DAFTAR MIGRATION DATABASE (PHASE 2 - 5B)

Seluruh migrasi baru bersifat **100% aditif (zero-destructive)** terhadap data pasien, faskes, kader, maupun riwayat pengobatan yang telah ada.

| File Migration | Tipe Operasi | Dampak Terhadap Skema Eksisting | Keterangan |
|---|---|---|---|
| `2026_11_22_000001_add_min_android_version_to_app_versions_table.php` | `ADD COLUMN` | Non-destructive (nullable `min_android_version` pada tabel `app_versions`) | Mendukung distribusi APK Android dengan validasi versi minimum OS Android. |
| `2026_11_22_000002_create_landing_cms_tables.php` | `CREATE TABLE` | Non-destructive (membuat 7 tabel independen baru) | Membuat tabel: `landing_hero_sections`, `landing_features`, `landing_benefits`, `landing_how_it_works`, `landing_articles`, `landing_faqs`, `landing_settings`. |
| `2026_11_22_000003_add_canonical_url_to_landing_articles_table.php` | `ADD COLUMN` | Non-destructive (nullable `canonical_url` pada tabel `landing_articles`) | Optimasi SEO untuk pencegahan duplicate content pada artikel edukasi TB. |

### Perintah Eksekusi di Server Produksi:
```bash
php artisan migrate --force
```

### Kebijakan Rollback Database:
- **Kebijakan:** *Conservative retention policy*.
- Jika terjadi rollback source code ke versi sebelum Phase 2, database **TIDAK PERLU** di-rollback karena kolom dan tabel baru tidak akan dibaca oleh kode lama dan tidak mengganggu relasi foreign key pasien eksisting.
- Rollback database (`migrate:rollback`) hanya dijalankan jika secara eksplisit disetujui, karena akan menghapus tabel `landing_*` dan data konten artikel/FAQ yang telah diinput di CMS.

---

## 4. PERUBAHAN KONFIGURASI ENVIRONMENT (`.env`)

Template konfigurasi produksi lengkap telah disediakan di `.env.production.example`. Parameter baru yang perlu ditambahkan ke file `.env` produksi:

```dotenv
# ==============================================================================
# KONFIGURASI PRODUKSI UTAMA
# ==============================================================================
APP_NAME="TB Care"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tbcare.umtas.ac.id

# ==============================================================================
# CACHE & OPTIMASI (Gunakan file atau redis)
# ==============================================================================
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

# ==============================================================================
# TB CARE LANDING PAGE & CMS CACHE DURATION (DETIK)
# ==============================================================================
LANDING_PAGE_CACHE_TTL=3600
LANDING_CONTENT_CACHE_ENABLED=true

# ==============================================================================
# ANDROID APK DISTRIBUTION
# ==============================================================================
APK_STORAGE_DISK=public
APK_MAX_UPLOAD_SIZE_MB=50

# ==============================================================================
# BRANDING & ASSETS
# ==============================================================================
PRIMARY_BRAND_COLOR="#2955ae"
```

---

## 5. DAFTAR ASSET & STORAGE SYMLINK

1. **Brand Standard Assets:**
   - Logo Resmi: `public/assets/img/tbcare.png` (Uniform Across Public, Login, Favicon & Admin).
   - Favicon: `public/favicon.ico` dan `public/assets/img/tbcare.png`.
   - Warna Brand Hex: `#2955ae` (Solid, zero linear gradients).
2. **Symlink Storage:**
   - Jalankan `php artisan storage:link` di server produksi.
   - Symlink menghubungkan `public/storage` ke `storage/app/public` untuk upload gambar hero, artikel edukasi, dan file APK Android.

---

## 6. DAFTAR ROUTE BARU & ENDPOINT PENTING

| Method | Endpoint | Akses | Deskripsi & Fungsi |
|---|---|---|---|
| `GET` | `/` | Publik | Landing Page Utama TB Care (Dynamic CMS with Fallback & Cache) |
| `GET` | `/artikel/{slug}` | Publik | Modal / Halaman Detail Artikel Edukasi TB |
| `GET` | `/download/android` | Publik | Redirect ke APK Android aktif rilis terbaru |
| `GET` | `/privacy-policy` | Publik | Halaman Kebijakan Privasi Aplikasi Mobile |
| `GET` | `/account-deletion` | Publik | Petunjuk Penghapusan Akun Pasien/Kader |
| `GET` | `/sitemap.xml` | Publik | SEO Dynamic Sitemap untuk Search Engine |
| `GET` | `/robots.txt` | Publik | Direktif Crawling Robot Mesin Pencari |
| `GET` | `/api/landing/content`| Publik/Mobile | API REST Endpoint Konten Dinamis Landing Page |
| `GET` | `/api/health` | Publik (Throttled) | Health Check Endpoint (DB connection, App, Cache status) |
| `*` | `/admin/cms/*` | Admin Only | CMS Backoffice Management (Hero, Features, Articles, FAQ, Settings) |
| `*` | `/admin/app-versions/*` | Admin Only | Manajemen Distribusi APK Android & Version Enforcement |

---

## 7. DEPENDENCY & SYSTEM REQUIREMENTS

- **PHP Version:** `^8.0 || ^8.1 || ^8.2 || ^8.3` (Diuji pada PHP 8.3)
- **PHP Extensions:** `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `zip`, `curl`
- **Database:** MySQL 8.0+ atau MariaDB 10.4+ (Collation: `utf8mb4_unicode_ci`)
- **Composer:** Composer v2.x
- **Web Server:** Nginx atau Apache dengan mod_rewrite aktif
- **Reverse Proxy / CDN:** Cloudflare compatible (dukungan SSL Termination & Cache Rules)
- **Storage Perm:** `storage/` dan `bootstrap/cache/` memiliki izin tulis (775/777) oleh user webserver (`www-data` atau `cpanel user`).

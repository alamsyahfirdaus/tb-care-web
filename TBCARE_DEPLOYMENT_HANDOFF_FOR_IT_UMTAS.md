# BERITA ACARA SERAH TERIMA & PANDUAN DEPLOYMENT PRODUKSI
## APLIKASI DIGITAL TB CARE (TUBERCULOSIS CARE)
### Kepada: Tim Teknis UPT TIK / IT Administrator Universitas Muhammadiyah Tasikmalaya (UMTAS)
**Dokumen Referensi:** BAST-TBC-REL-2026-11-V1  
**Tanggal:** 23 November 2026  
**Status:** **RELEASE READY & PACKAGED**  
**Versi Rilis:** v1.0.0 (Landing Page, Dynamic CMS, APK Distribution, SEO & Brand Standardization)  
**Target Domain:** https://tbcare.umtas.ac.id  

---

## 1. PENDAHULUAN & LATAR BELAKANG

Dokumen ini disusun sebagai panduan resmi serah terima teknis dan panduan operasional deployment pembaruan sistem **TB Care Web** kepada Tim IT / Administrator Server UPT TIK Universitas Muhammadiyah Tasikmalaya (UMTAS).

Pembaruan ini menambahkan fungsionalitas publik dan tata kelola konten tanpa mengubah, menghapus, atau mengganggu alur sistem layanan pemantauan pengobatan tuberkulosis yang sedang berjalan.

### Ringkasan Fitur Baru yang Diserahterimakan:
1. **Public Landing Page Dinamis:** Halaman depan modern yang informatif, edukatif, mobile-responsive, dan ramah SEO untuk masyarakat umum dan fasyankes.
2. **Admin Content Management System (CMS):** Panel pengelolaan konten mandiri di dashboard admin (`/admin/cms`) untuk mengelola teks Hero, fitur layanan, manfaat aplikasi, alur kerja (How It Works), artikel edukasi TB, serta FAQ tanpa perlu intervensi kode.
3. **Android APK Download & Distribution Management:** Sistem upload, versioning, dan pengunduhan file APK Android resmi langsung dari domain `tbcare.umtas.ac.id` dengan validasi versi minimum OS Android.
4. **Endpoint Health Check Otomatis:** Endpoint `GET /api/health` yang aman, ter-throttle, dan tidak membocorkan credential, dirancang untuk memudahkan pemantauan uptime server dan koneksi database.
5. **Standarisasi Brand Identity:** Penerapan warna resmi `#2955ae` dan logo resmi `public/assets/img/tbcare.png` secara seragam di seluruh antarmuka publik, login, dan panel admin.

---

## 2. JAMINAN KEAMANAN DATA (ZERO DISRUPTION GUARANTEE)

Tim pengembang memberikan **Jaminan Keamanan Data (Zero Disruption)** sebagai berikut:
1. **Tidak Ada Perubahan Destruktif:** Tidak ada tabel lama yang dihapus atau diubah tipe kolomnya (`no DROP table`, `no DROP column`, `no RENAME column`).
2. **Isolasi Database CMS:** Fitur CMS menggunakan 7 (tujuh) tabel baru yang berdiri sendiri (`landing_hero_sections`, `landing_features`, `landing_benefits`, `landing_how_it_works`, `landing_articles`, `landing_faqs`, `landing_settings`) tanpa foreign key cascade ke tabel pasien atau riwayat obat.
3. **Kolom Tambahan Bersifat Nullable:**
   - Kolom `min_android_version` pada tabel `app_versions` bersifat opsional (`NULLABLE`).
   - Kolom `canonical_url` pada tabel `landing_articles` bersifat opsional (`NULLABLE`).
4. **Integritas Data Medis 100% Terjaga:** Seluruh data rekam medis pasien TB, riwayat minum obat, data kader, dan data fasyankes tidak mengalami perubahan struktur sama sekali.
5. **Uji Regresi Penuh:** Seluruh unit & feature test suite sebanyak **329 pengujian (3,558 assertions)** telah dijalankan dan lulus 100% tanpa error maupun regresi.

---

## 3. ARTEFAK RILIS (RELEASE ASSETS)

Tim pengembang telah menyiapkan paket rilis terverifikasi yang siap diunggah ke server:

| Nama Berkas | Ukuran | SHA-256 Checksum |
|---|---|---|
| `tbcare-release-v1.0.0.zip` | 20.51 MB | `84ce7d49d98f4a0b31b660d4f7b5b6eaf99d709f29f53f83b6368283eb44eb9e` |
| `tbcare-release-v1.0.0.zip.sha256` | 93 Bytes | Berkas verifikasi integritas checksum SHA-256 |

*Paket rilis berada di direktori lokal `releases/` dan telah dibersihkan dari file `.env`, folder `.git`, vendor, serta cache.*

---

## 4. METODE IMPLEMENTASI DEPLOYMENT (PILIH SALAH SATU)

Tim IT UMTAS dapat memilih salah satu dari 2 (dua) metode deployment berikut:

### METODE A: VIA GIT REPOSITORY (Jika server terhubung langsung ke Git remote)
```bash
# 1. Masuk ke direktori web app
cd /var/www/tbcare   # sesuaikan path server

# 2. Aktifkan maintenance mode
php artisan down --message="Pemeliharaan sistem berkala TB Care. Silakan tunggu beberapa saat." --retry=60

# 3. Buat backup darurat sebelum update
bash deploy/backup.sh

# 4. Ambil pembaruan source code
git fetch origin
git checkout main
git pull origin main

# 5. Pasang dependensi PHP
composer install --no-dev --optimize-autoloader

# 6. Jalankan migrasi database baru
php artisan migrate --force

# 7. Pastikan symlink storage terhubung
php artisan storage:link

# 8. Optimasi cache produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 9. Nonaktifkan maintenance mode
php artisan up
```

---

### METODE B: VIA RELEASE PACKAGE ZIP (Jika deploy via cPanel File Manager / SFTP)
```bash
# 1. Upload berkas tbcare-release-v1.0.0.zip ke server (misal ke direktori /tmp atau home user)

# 2. Verifikasi integritas checksum berkas di server:
sha256sum tbcare-release-v1.0.0.zip
# Pastikan output sama persis dengan:
# 84ce7d49d98f4a0b31b660d4f7b5b6eaf99d709f29f53f83b6368283eb44eb9e

# 3. Aktifkan maintenance mode
cd /var/www/tbcare
php artisan down --retry=60

# 4. Backup database & codebase saat ini
mysqldump -u <user> -p tbcare_prod > /backup/tbcare_backup_$(date +%F).sql
cp -r /var/www/tbcare /backup/tbcare_code_$(date +%F)

# 5. Ekstrak paket rilis menimpa direktori aplikasi (file .env aman karena tidak ada di dalam zip):
unzip -o /tmp/tbcare-release-v1.0.0.zip -d /var/www/tbcare/

# 6. Perbarui composer jika ada paket baru:
composer install --no-dev --optimize-autoloader

# 7. Eksekusi migrasi skema database baru:
php artisan migrate --force

# 8. Buat symlink publik storage (jika belum ada):
php artisan storage:link

# 9. Clear & build cache:
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 10. Pulihkan hak akses file:
chown -R www-data:www-data /var/www/tbcare/storage /var/www/tbcare/bootstrap/cache
chmod -R 775 /var/www/tbcare/storage /var/www/tbcare/bootstrap/cache

# 11. Buka kembali aplikasi:
php artisan up
```

---

## 5. PENYESUAIAN ENVIRONMENT PRODUKSI (`.env`)

Harap pastikan baris variabel berikut telah ditambahkan ke berkas `.env` pada server produksi:

```dotenv
# Pengaturan Cache Landing Page (dalam detik)
LANDING_PAGE_CACHE_TTL=3600
LANDING_CONTENT_CACHE_ENABLED=true

# Pengaturan Distribusi APK
APK_STORAGE_DISK=public
APK_MAX_UPLOAD_SIZE_MB=50

# Brand Identity Hex
PRIMARY_BRAND_COLOR="#2955ae"
```

---

## 6. PROSEDUR VERIFIKASI PASCA-DEPLOYMENT (POST-DEPLOYMENT SMOKE TEST)

Setelah langkah deployment selesai, lakukan pemeriksaan singkat berikut:

1. **Uji Health Check Endpoint:**
   Buka URL: `https://tbcare.umtas.ac.id/api/health`
   *Hasil yang diharapkan:*
   ```json
   {
       "status": "healthy",
       "timestamp": "...",
       "app": "TB Care",
       "services": {
           "database": "connected",
           "cache": "operational",
           "storage": "writable"
       }
   }
   ```
2. **Uji Public Landing Page:**
   Buka browser ke `https://tbcare.umtas.ac.id/`
   *Hasil yang diharapkan:* Halaman muka TB Care tampil dengan styling warna `#2955ae`, logo resmi, tombol download Android, artikel edukasi, dan FAQ.
3. **Uji API Landing Content:**
   Buka URL: `https://tbcare.umtas.ac.id/api/landing/content`
   *Hasil yang diharapkan:* Mengembalikan respon JSON `200 OK` berisi payload data hero, features, benefits, dan articles.
4. **Uji Login Administrator & Akses CMS:**
   Masuk ke `https://tbcare.umtas.ac.id/login`, masuk dengan kredensial Admin eksisting, lalu buka menu **Landing CMS** di sidebar dashboard untuk memastikan CRUD Hero, Fitur, Artikel, dan FAQ berfungsi.
5. **Uji Login Petugas / Pasien Eksisting:**
   Lakukan login dengan akun kader/pasien untuk memverifikasi fungsionalitas inti pencatatan minum obat berjalan normal 100%.

---

## 7. PROSEDUR ROLLBACK DARURAT (EMERGENCY ROLLBACK)

Jika dalam waktu 15 menit pasca-deployment ditemukan kendala fatal yang tidak dapat diselesaikan segera:

1. **Rollback Aplikasi:**
   ```bash
   php artisan down
   git checkout <commit_hash_sebelumnya> # atau restore folder codebase dari backup
   php artisan cache:clear
   php artisan config:cache
   php artisan up
   ```
2. **Status Database:**
   - **TIDAK PERLU me-rollback database**, karena penambahan tabel CMS dan kolom nullable tidak memengaruhi kode versi lama.
   - Data pasien, jadwal minum obat, dan riwayat klinis tetap utuh dan aman.

---

## 8. NARAHUBUNG TEKNIS (TECHNICAL CONTACT)

Apabila tim IT UMTAS membutuhkan asistensi atau klarifikasi teknis selama proses deployment:
- **Lead Developer & Software Architect TB Care**
- **Sistem Pelaporan Kendala:** Tim Pengembang siap mendampingi secara langsung atau remote session saat deployment dijadwalkan oleh UPT TIK UMTAS.

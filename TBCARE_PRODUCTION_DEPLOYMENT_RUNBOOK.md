# PRODUCTION DEPLOYMENT RUNBOOK — TB CARE WEB
## Standard Operating Procedure (SOP) Eksekusi Rilis & Rollback Produksi
**Target:** https://tbcare.umtas.ac.id  
**Versi Target:** v1.0.0  
**Tingkat Risiko:** Rendah (Skema Database 100% Aditif & Terisolasi)  
**Estimasi Maintenance Window:** 10 — 15 Menit  
**Waktu Rekomendasi:** Di luar jam sibuk fasyankes (Pukul 22.00 - 04.00 WIB)

---

## 1. STRUKTUR & TAHAP OPERASIONAL

```
[TAHAP 1: PRE-FLIGHT & BACKUP] ──> [TAHAP 2: MAINTENANCE MODE] ──> [TAHAP 3: KODE & MIGRASI]
                                                                             │
[TAHAP 6: SELESAI] <── [TAHAP 5: VERIFIKASI POST-FLIGHT] <── [TAHAP 4: OPTIMASI & UP]
                                        │
                         (Jika verifikasi gagal) ──> [RUNBOOK ROLLBACK DARURAT]
```

---

## 2. TAHAP 1: PRE-FLIGHT CHECKLIST & BACKUP LENGKAP

Sebelum menyentuh source code atau mematikan website, lakukan audit awal pada server:

### A. Verifikasi Sumber Daya Server:
```bash
# Cek ruang penyimpanan disk (pastikan sisa minimal 5 GB)
df -h /

# Cek penggunaan RAM dan Swap
free -m

# Cek proses berjalan dan load CPU
top -b -n 1 | head -n 15
```

### B. Eksekusi Backup Lengkap (Database & Source Code):
Gunakan skrip teruji `deploy/backup.sh` atau perintah manual berikut:
```bash
# Menggunakan skrip bawaan:
cd /var/www/tbcare
bash deploy/backup.sh

# Atau perintah manual:
BACKUP_DIR="/var/backups/tbcare/$(date +%Y%m%d_%H%M%S)"
mkdir -p "$BACKUP_DIR"

# 1. Backup Database MySQL
mysqldump -u <db_user> -p<db_password> --single-transaction --quick --routines --triggers tbcare_prod > "$BACKUP_DIR/tbcare_db_backup.sql"
gzip "$BACKUP_DIR/tbcare_db_backup.sql"

# 2. Backup Codebase & Storage
tar -czf "$BACKUP_DIR/tbcare_app_code.tar.gz" -C /var/www/tbcare --exclude="storage/logs/*" --exclude="storage/framework/cache/*" .

# 3. Verifikasi ukuran berkas backup
ls -lh "$BACKUP_DIR"
```
*Pastikan berkas `.sql.gz` dan `.tar.gz` terbentuk dengan ukuran wajar sebelum lanjut.*

---

## 3. TAHAP 2: MENGAKTIFKAN MAINTENANCE MODE

Beri notifikasi ramah bagi pengguna dan fasyankes yang mengakses sistem:

```bash
cd /var/www/tbcare

php artisan down \
  --message="Aplikasi TB Care sedang dalam pemeliharaan sistem berkala untuk peningkatan performa. Silakan akses kembali dalam beberapa saat." \
  --retry=60 \
  --secret="tbcare-maintenance-bypass-2026"
```
> *Catatan: Operator dapat mengakses web selama maintenance dengan mengakses URL `https://tbcare.umtas.ac.id/tbcare-maintenance-bypass-2026`.*

---

## 4. TAHAP 3: PEMBARUAN CODEBASE & EKSEKUSI MIGRASI

### Opsi A: Menggunakan Git Pull (Jika Server Terhubung Git)
```bash
cd /var/www/tbcare

# Pastikan status lokal bersih
git status

# Ambil pembaruan dari branch main
git fetch origin
git checkout main
git pull origin main

# Verifikasi commit hash (harus sesuai dengan rilis v1.0.0)
git log -1 --oneline
```

### Opsi B: Menggunakan Paket Rilis ZIP (`tbcare-release-v1.0.0.zip`)
```bash
# 1. Pindahkan paket zip yang sudah diunggah ke server
cd /var/www/tbcare

# 2. Validasi checksum SHA-256
sha256sum /path/to/tbcare-release-v1.0.0.zip
# Hash HARUS: 84ce7d49d98f4a0b31b660d4f7b5b6eaf99d709f29f53f83b6368283eb44eb9e

# 3. Ekstrak zip menimpa direktori
unzip -o /path/to/tbcare-release-v1.0.0.zip -d /var/www/tbcare/
```

### Eksekusi Dependensi & Migrasi:
```bash
# Install dependensi PHP produksi (tanpa dev package)
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

# Jalankan migrasi database baru
php artisan migrate --force

# Output yang diharapkan:
# Migrating: 2026_11_22_000001_add_min_android_version_to_app_versions_table
# Migrated:  2026_11_22_000001_add_min_android_version_to_app_versions_table (...)
# Migrating: 2026_11_22_000002_create_landing_cms_tables
# Migrated:  2026_11_22_000002_create_landing_cms_tables (...)
# Migrating: 2026_11_22_000003_add_canonical_url_to_landing_articles_table
# Migrated:  2026_11_22_000003_add_canonical_url_to_landing_articles_table (...)
```

---

## 5. TAHAP 4: OPTIMASI CACHE, PERMISSION & RE-ENABLE WEBSITE

```bash
# 1. Pastikan symlink storage aktif
php artisan storage:link

# 2. Bersihkan sisa cache lama
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear

# 3. Bangun cache baru untuk performa maksimal di produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Atur kepemilikan dan hak akses berkas web server
chown -R www-data:www-data /var/www/tbcare
chmod -R 775 /var/www/tbcare/storage /var/www/tbcare/bootstrap/cache

# 5. Nonaktifkan maintenance mode (Web Live)
php artisan up
```

---

## 6. TAHAP 5: VERIFIKASI POST-FLIGHT (SMOKE TEST OTOMATIS)

Jalankan serangkaian verifikasi via terminal server:

```bash
# 1. Uji Health Check Endpoint (HARUS HTTP 200)
curl -s -i "https://tbcare.umtas.ac.id/api/health" | head -n 10

# 2. Uji API Landing Content (HARUS HTTP 200)
curl -s -o /dev/null -w "%{http_code}\n" "https://tbcare.umtas.ac.id/api/landing/content"

# 3. Uji Landing Page Utama (HARUS HTTP 200)
curl -s -o /dev/null -w "%{http_code}\n" "https://tbcare.umtas.ac.id/"

# 4. Uji Sitemap XML & Robots.txt
curl -s -o /dev/null -w "%{http_code}\n" "https://tbcare.umtas.ac.id/sitemap.xml"
curl -s -o /dev/null -w "%{http_code}\n" "https://tbcare.umtas.ac.id/robots.txt"

# 5. Periksa Error Log Terbaru (Pastikan tidak ada fatal error)
tail -n 30 /var/www/tbcare/storage/logs/laravel.log
```

---

## 7. PROSEDUR ROLLBACK DARURAT (EMERGENCY ROLLBACK SOP)

Jika ditemukan anomali kritis (misalnya HTTP 500 terus menerus, layout rusak parah, atau kegagalan koneksi database):

```bash
cd /var/www/tbcare

# 1. Masuk kembali ke mode maintenance
php artisan down --message="Pemulihan sistem sedang berlangsung. Mohon tunggu."

# 2. Rollback Codebase:
# Jika menggunakan Git:
git checkout HEAD~1  # Atau checkout commit hash stabil sebelumnya
# Jika menggunakan file backup:
tar -xzf /var/backups/tbcare/<TANGGAL_BACKUP>/tbcare_app_code.tar.gz -C /var/www/tbcare

# 3. Bersihkan & Rebuild Cache
composer install --no-dev --optimize-autoloader
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Status Database:
# JANGAN rollback database kecuali benar-benar diperlukan.
# Skema baru tabel landing_* bersifat pasif dan tidak memengaruhi operasional versi lama.

# 5. Aktifkan kembali aplikasi
php artisan up

# 6. Verifikasi sistem lama telah pulih
curl -s -I "https://tbcare.umtas.ac.id/login" | head -n 5
```

---

## 8. PANDUAN PEMECAHAN MASALAH CEPAT (TROUBLESHOOTING)

| Gejala Masalah | Penyebab Umum | Solusi Cepat |
|---|---|---|
| **Error 500 Internal Server Error** | Cache lama konflik atau izin direktori storage salah | Jalankan: `chmod -R 775 storage bootstrap/cache` lalu `php artisan config:clear && php artisan cache:clear` |
| **Gambar Hero / Artikel 404** | Symlink `public/storage` belum terbentuk | Jalankan: `php artisan storage:link` |
| **Error "Class not found"** | Autoload Composer belum diperbarui | Jalankan: `composer dump-autoload -o` |
| **Cloudflare Error 520 / 522** | Web server Nginx/Apache berhenti atau timeout | Periksa service Nginx/PHP-FPM: `systemctl status php8.3-fpm` dan `systemctl status nginx` |
| **Upload APK / Gambar Gagal (413 Payload Too Large)** | `upload_max_filesize` di Nginx/PHP terlalu kecil | Ubah `client_max_body_size 64M;` di Nginx dan `upload_max_filesize = 50M` di `php.ini`, lalu reload service |

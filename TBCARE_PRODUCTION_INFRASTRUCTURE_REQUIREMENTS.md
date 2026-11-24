# TB CARE — PRODUCTION INFRASTRUCTURE & SERVER REQUIREMENTS
## Spesifikasi Arsitektur Server, Dependency, & Pengaturan Keamanan
**Aplikasi:** TB Care — Tuberculosis Care Digital Platform  
**Target Domain:** https://tbcare.umtas.ac.id  
**Tanggal:** 23 November 2026  
**Penyusun:** Senior DevOps & Laravel Production Engineering Team

---

## 1. SPESIFIKASI MINIMUM & REKOMENDASI SERVER

| Komponen | Spesifikasi Minimum | Spesifikasi Rekomendasi (Optimal) |
|---|---|---|
| **CPU Architecture** | x86_64 / amd64, 2 vCPU | 4 vCPU Intel Xeon / AMD EPYC |
| **RAM (Memory)** | 2 GB RAM (dengan 2 GB Swap) | 4 GB — 8 GB RAM |
| **Disk Storage** | 20 GB SSD / NVMe | 50 GB+ NVMe SSD |
| **Disk I/O** | Standard SSD (150 IOPS) | High-speed NVMe (1000+ IOPS) |
| **Sistem Operasi** | Ubuntu Server 22.04 LTS / Debian 12 / AlmaLinux 9 / CloudLinux | Ubuntu Server 24.04 LTS / CloudLinux cPanel |
| **Bandwidth / Jaringan**| 100 Mbps unmetered | 1 Gbps unmetered |

---

## 2. WEB SERVER & REVERSE PROXY CONFIGURATION

Aplikasi TB Care mendukung **Nginx** (disarankan) atau **Apache 2.4** dengan modul rewrite aktif.

### A. Nginx Configuration Directive (Rekomendasi):
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name tbcare.umtas.ac.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name tbcare.umtas.ac.id;

    root /var/www/tbcare/public;
    index index.php index.html;

    # SSL Certificates (Cloudflare Origin Certificate atau Let's Encrypt)
    ssl_certificate /etc/ssl/certs/tbcare_umtas_ac_id.crt;
    ssl_certificate_key /etc/ssl/private/tbcare_umtas_ac_id.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # Max body size untuk upload APK Android & Banner CMS
    client_max_body_size 64M;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Static assets caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff2|woff|ttf|svg)$ {
        expires 30d;
        add_header Cache-Control "public, no-transform";
        access_log off;
    }

    # Protected PHP-FPM Handler
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock; # Sesuaikan dengan versi PHP server
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
        fastcgi_read_timeout 120;
    }

    # Deny access to sensitive files
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### B. Apache Configuration Directive (.htaccess):
File `.htaccess` standar Laravel telah disertakan pada direktori `public/`. Pastikan modul berikut aktif:
```bash
a2enmod rewrite headers ssl
```

---

## 3. RUNTIME PHP & EXTENSIONS

Aplikasi TB Care dibangun berbasis framework **Laravel 8.83.29** dan telah diaudit kompatibel berjalan pada:
- **PHP Version Target:** `PHP 8.0, 8.1, 8.2, atau 8.3` (Diuji lokal: PHP 8.3.23).

### Ekstensi PHP Wajib (Required Extensions):
| Ekstensi | Fungsi & Kegunaan |
|---|---|
| `pdo_mysql` | Komunikasi database relational MySQL/MariaDB |
| `openssl` | Enkripsi data, SSL/TLS, dan token keamanan |
| `mbstring` | Pemrosesan string multibyte untuk konten CMS |
| `tokenizer` | Engine parsing template Blade & Laravel internals |
| `xml` / `dom` / `simplexml` | Ekspor/impor data & sitemap generator |
| `ctype` | Validasi karakter |
| `json` | Serialisasi REST API & payload JSON mobile |
| `fileinfo` | Deteksi MIME type aman untuk upload APK Android & gambar CMS |
| `gd` atau `imagick` | Optimasi gambar banner & thumbnail artikel |
| `zip` | Ekstraksi backup & import paket |
| `curl` | Komunikasi integrasi HTTP eksternal |

### Parameter PHP Runtime (`php.ini`):
```ini
upload_max_filesize = 50M
post_max_size = 50M
memory_limit = 256M
max_execution_time = 120
max_input_time = 120
expose_php = Off
display_errors = Off
display_startup_errors = Off
log_errors = On
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
date.timezone = Asia/Jakarta
```

---

## 4. DATABASE REQUIREMENTS (MySQL / MariaDB)

- **Engine:** MySQL 8.0+ atau MariaDB 10.4+
- **Character Set & Collation:** `utf8mb4` dengan collation `utf8mb4_unicode_ci`
- **Storage Engine:** `InnoDB` (Wajib untuk integritas foreign key dan ACID transaction)
- **SQL Mode:** Pastikan `STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION`
- **Kapasitas Database:** Minimum 2 GB alokasi awal, dengan pertumbuhan disk dinamis.
- **Max Connections:** Minimum 100 connections.

---

## 5. FILESYSTEM PERMISSIONS & STORAGE STRUCTURE

User webserver (`www-data`, `nginx`, atau `cpanel-user`) memerlukan hak akses baca dan tulis pada direktori tertentu:

```bash
# Set kepemilikan user dan group web server (misal www-data)
chown -R www-data:www-data /var/www/tbcare

# Set permission direktori & file standar aman
find /var/www/tbcare -type d -exec chmod 755 {} \;
find /var/www/tbcare -type f -exec chmod 644 {} \;

# Berikan hak tulis eksklusif untuk storage & cache
chmod -R 775 /var/www/tbcare/storage
chmod -R 775 /var/www/tbcare/bootstrap/cache

# Buat symlink public storage jika belum ada
php artisan storage:link
```

Struktur direktori storage yang harus ada:
- `storage/app/public/hero/` (Gambar hero section CMS)
- `storage/app/public/articles/` (Gambar artikel edukasi CMS)
- `storage/app/public/apk/` (File installer Android APK)
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `storage/logs/`

---

## 6. CLOUDFLARE WAF & PROXY INTEGRATION

Domain `https://tbcare.umtas.ac.id` saat ini terproteksi oleh Cloudflare WAF (Managed Challenge). Agar aplikasi beroperasi optimal:

1. **SSL/TLS Mode:** Atur ke **Full** atau **Full (Strict)** di dashboard Cloudflare (gunakan SSL origin certificate pada web server).
2. **Page Rules / Cache Rules:**
   - **Bypass Cache untuk Area Admin:** URL pattern `tbcare.umtas.ac.id/admin*` -> **Cache Level: Bypass**.
   - **Bypass Cache untuk Health Check & Auth:** URL pattern `tbcare.umtas.ac.id/api/health*` dan `tbcare.umtas.ac.id/login*` -> **Cache Level: Bypass**.
   - **Cache HTML Landing Page (Opsional):** Landing page memiliki internal cache Laravel (`LANDING_PAGE_CACHE_TTL=3600`), sehingga caching Cloudflare dapat diatur ke **Standard**.
3. **Turnstile / Bot Management:**
   - Pastikan path `tbcare.umtas.ac.id/api/*` dikecualikan dari Managed Challenge agar aplikasi Android TB Care dapat mengakses API secara lancar tanpa hambatan interaktif CAPTCHA/Turnstile.

---

## 7. SCHEDULED TASKS (CRON JOBS)

Aplikasi Laravel memerlukan cron job tunggal untuk menjalankan task scheduler otomatis (notifikasi, pembersihan cache, dsb.):

Tambahkan baris berikut pada crontab user web server (`crontab -e -u www-data`):
```cron
* * * * * cd /var/www/tbcare && php artisan schedule:run >> /dev/null 2>&1
```

# VERIFIKASI INFORMASI INFRASTRUKTUR PRODUKSI — TB CARE WEB
## Status Kesiapan, Audit Kompatibilitas, dan Identifikasi Kebutuhan Server
**Aplikasi:** TB Care — Tuberculosis Care Digital Platform  
**Target Domain:** `https://tbcare.umtas.ac.id`  
**Fase:** Phase 7B — Infrastructure Verification & Controlled Release  
**Tanggal Evaluasi:** 23 November 2026  
**Auditor:** Senior DevOps & Laravel Production Engineering Team  

---

## 1. TABEL AUDIT STATUS INFORMASI INFRASTRUKTUR

Berdasarkan audit teknis, pemeriksaan DNS publik, analisis respon HTTP, dan inventarisasi lokal per 23 November 2026, berikut adalah status aktual ketercukupan informasi infrastruktur produksi:

| No | Parameter Infrastruktur | Status Keterisian | Detail / Nilai Terverifikasi | Tindakan Lanjutan |
|---|---|:---:|---|---|
| 1 | **Domain Produksi** | **KNOWN** | `https://tbcare.umtas.ac.id` | Tervalidasi aktif via DNS |
| 2 | **Server Hosting / Provider** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi provider (Cloud VPS / Dedicated / Shared cPanel UMTAS) |
| 3 | **Operating System** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi distro OS (Ubuntu 22.04 LTS / Debian / CloudLinux) |
| 4 | **Web Server Origin** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi engine (Nginx / Apache 2.4 / LiteSpeed) |
| 5 | **PHP Version Origin** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Target kompatibilitas: PHP 8.0 - 8.3 (Lokal: PHP 8.3.23) |
| 6 | **PHP Extensions** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Wajib: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `zip`, `curl` |
| 7 | **MySQL/MariaDB Version** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Target: MySQL 8.0+ / MariaDB 10.4+ (Collation: `utf8mb4_unicode_ci`, InnoDB) |
| 8 | **Database Host** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi socket/IP (misal `127.0.0.1` atau internal DB server) |
| 9 | **Database Name** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi nama database produksi yang saat ini digunakan |
| 10 | **SSH Access** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi apakah akses SSH (port, user, key) dibuka untuk developer |
| 11 | **cPanel / Panel Access** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi apakah panel hosting tersedia untuk tim |
| 12 | **Metode Deployment** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Rekomendasi: Opsi D (IT Managed) atau Opsi A (SSH + CLI) |
| 13 | **Document Root** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Wajib diarahkan ke direktori `.../public` |
| 14 | **Laravel App Path** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Path direktori kerja aplikasi di server (misal `/var/www/tbcare`) |
| 15 | **Public Directory Config** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Symlink `public/storage` ke `storage/app/public` |
| 16 | **Cloudflare Configuration**| **PARTIAL** | Terdeteksi Cloudflare Reverse Proxy aktif (Ray ID: `a5eddc7ab847f888-SIN`, Challenge Turnstile aktif). | Koordinasikan bypass bot challenge untuk path `/api/*` dan `/admin/*` |
| 17 | **Backup System** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi mekanisme automated snapshot / mysqldump UMTAS |
| 18 | **Backup Storage** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Konfirmasi lokasi offsite / secondary drive penyimpanan backup |
| 19 | **Maintenance Window** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Rekomendasi developer: Pukul 22.00 - 04.00 WIB |
| 20 | **Deployment Approval** | **UNKNOWN** | `UNKNOWN — REQUIRES CONFIRMATION FROM UPT TIK UMTAS` | Memerlukan formulir persetujuan resmi bermaterai/bertandatangan |

---

## 2. HASIL PEMERIKSAAN PROKSI & DNS PUBLIK

Pemeriksaan jaringan non-intrusif pada host `tbcare.umtas.ac.id`:

```text
Resolved DNS A Records:
104.21.90.118
172.67.200.103
Resolved DNS AAAA Records:
2606:4700:3033::ac43:c867
2606:4700:3034::6815:5a76

HTTP Head Response (GET https://tbcare.umtas.ac.id/):
HTTP/1.1 403 Forbidden
Server: cloudflare
Cf-Mitigated: challenge
CF-RAY: a5eddc7ab847f888-SIN
```

### Implikasi Keamanan & Infrastruktur:
1. **Server Origin Terlindungi:** Seluruh port dan alamat IP asli server backend dilindungi Cloudflare. Pengujian atau manipulasi HTTP langsung tanpa otentikasi akan dicegat oleh WAF bot challenge.
2. **Tidak Dapat Melakukan Auto-Deploy Tanpa Server Access:** Deployment hanya dapat dilakukan secara aman dari sisi dalam (*inside the perimeter*) via SSH atau kontrol panel server oleh pihak yang berwenang.

---

## 3. FORMULIR DAFTAR PERTANYAAN RESMI UNTUK UPT TIK UMTAS

Untuk memastikan deployment berjalan aman dan tepat sasaran, berikut daftar data teknis yang dimohonkan konfirmasinya kepada Tim UPT TIK UMTAS:

### Bagian A: Lingkungan Server
1. Berapa versi PHP yang aktif pada server produksi `tbcare.umtas.ac.id`?  
   *(Rekomendasi aplikasi: PHP 8.0 s/d 8.3)*
2. Apakah modul PHP `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `zip`, dan `curl` sudah terpasang dan aktif?
3. Di mana path direktori root aplikasi TB Care berada pada server?  
   *(Contoh: `/var/www/tbcare` atau `/home/tbcare/public_html`)*
4. Apakah document root web server telah diarahkan ke subfolder `/public`?

### Bagian B: Database & Hak Akses
1. Apakah database MySQL/MariaDB berada di server yang sama (`localhost`) atau dedicated DB server terpisah?
2. Apakah kredensial database di `.env` produksi saat ini memiliki privilese `CREATE TABLE`, `ALTER TABLE`, dan `INDEX` untuk menjalankan 3 migrasi CMS baru?

### Bagian C: Metode & Jadwal Deployment
1. Metode deployment mana yang disetujui UPT TIK UMTAS:
   - **Opsi A:** Developer diberikan akses SSH sementara untuk mengeksekusi deployment.
   - **Opsi D (Direkomendasikan):** Tim IT UMTAS mengeksekusi deployment secara mandiri menggunakan paket rilis `tbcare-release-v1.0.0.zip` didampingi tim pengembang.
2. Kapan jendela pemeliharaan (*maintenance window*) resmi dijadwalkan oleh pihak UMTAS?
3. Siapa PIC / Administrator Server yang bertindak sebagai verifikator akhir saat proses rilis berlangsung?

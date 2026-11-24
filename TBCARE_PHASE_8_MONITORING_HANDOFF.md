# DOKUMEN SERAH TERIMA PEMANTAUAN PRODUKSI (PHASE 8 MONITORING HANDOFF)
## APLIKASI DIGITAL TB CARE — POST-DEPLOYMENT MONITORING & STABILIZATION
**Aplikasi:** TB Care — Tuberculosis Care Digital Platform  
**Target Domain:** `https://tbcare.umtas.ac.id`  
**Health Check Endpoint:** `https://tbcare.umtas.ac.id/api/health`  
**Versi Target:** `v1.0.0`  
**Transisi:** Phase 7B (Controlled Release) menuju Phase 8 (Live Monitoring & Stabilization)  
**Tanggal:** 23 November 2026  

---

## 1. PENDAHULUAN & RUANG LINGKUP PEMANTAUAN

Dokumen ini disusun sebagai panduan teknis operasional bagi tim Site Reliability Engineer (SRE), System Administrator UPT TIK UMTAS, dan Tim Pengembang TB Care untuk melakukan pemantauan proaktif (*live monitoring*) selama 72 jam pertama pasca-deployment produksi.

Tujuan utama pemantauan adalah memastikan stabilitas performa, ketersediaan layanan publik, keandalan sinkronisasi aplikasi mobile Android, dan perlindungan penuh atas data rekam medis pasien TB.

---

## 2. PILAR PEMANTAUAN SISTEM (MONITORING PILLARS)

```
                     ┌─────────────────────────────────────────┐
                     │     PEMANTAUAN SISTEM TB CARE PRODUKSI  │
                     └────────────────────┬────────────────────┘
          ┌──────────────┬────────────────┼──────────────┬──────────────┐
          ▼              ▼                ▼              ▼              ▼
    [AVAILABILITY]  [APPLICATION]    [DATABASE]    [PERFORMANCE]   [SECURITY]
    - Uptime 99.9%  - Laravel logs   - Connection  - TTFB < 500ms  - Rate Limit
    - Health API    - 4xx/5xx status - Slow queries- CPU < 70%     - WAF Blocks
    - SSL Cert      - Auth failures  - Disk space  - RAM < 80%     - Brute-force
```

### A. Ketersediaan Sistem (Availability Monitoring)
1. **Health Check Polling:**
   - URL: `https://tbcare.umtas.ac.id/api/health`
   - Frekuensi Polling: Setiap 5 menit.
   - Status Normal: HTTP 200 dengan payload:
     ```json
     {"status":"healthy","application":"operational","database":"operational"}
     ```
   - Alert Trigger: HTTP != 200 selama 2 kali pengecekan berturut-turut.
2. **Public Homepage Uptime:**
   - URL: `https://tbcare.umtas.ac.id/`
   - Target Uptime: 99.9%.
3. **Masa Berlaku Sertifikat SSL/TLS:**
   - Validitas sertifikat SSL origin dan Cloudflare Edge harus dipantau agar tidak kedaluwarsa.

### B. Aplikasi & Log Error (Application Health)
1. **Pemantauan Log Laravel (`storage/logs/laravel.log`):**
   - Amati log dengan level `CRITICAL`, `ALERT`, dan `EMERGENCY`.
   - Periksa apakah terdapat error `QueryException`, `TokenMismatchException`, atau unhandled exceptions.
2. **Tingkat Kegagalan Permintaan (Error Rate):**
   - Batas toleransi error HTTP 5xx: < 0.1% dari total traffic harian.
3. **Integritas Sesi & Autentikasi Pengguna:**
   - Pantau apakah petugas Puskesmas atau kader mengalami *unexpected logout* saat menginput data pasien.

### C. Basis Data (Database Reliability)
1. **Konektivitas Pool:**
   - Pastikan koneksi database tidak mencapai batas `max_connections` (minimal alokasi 100 koneksi).
2. **Kueri Lambat (Slow Queries):**
   - Kueri pelaporan pasien dan dashboard kohort pengobatan dipantau agar waktu eksekusi < 1.0 detik.
3. **Integritas Transaksi:**
   - Seluruh mutasi jadwal obat dan riwayat kunjungan harus terbungkus dalam `DB::transaction()` untuk mencegah data parsial.

### D. Performa Infrastruktur (Performance & Resource Metrics)
1. **Beban CPU:** Rata-rata pemakaian CPU server < 70% pada jam kerja fasyankes (08:00 - 15:00 WIB).
2. **Pemakaian Memori (RAM):** Pemakaian RAM < 80% dengan kapasitas swap yang cukup.
3. **Kapasitas Penyimpanan Disk:**
   - Ruang disk bebas minimum: 3 GB.
   - Jika sisa ruang disk < 2 GB, kirimkan peringatan darurat (*High Alert*).

### E. Keamanan & Proteksi Siber (Security & WAF)
1. **Cloudflare WAF Events:**
   - Pantau event firewall Cloudflare di Singapore POP untuk mendeteksi anomali traffic atau serangan DDoS.
2. **Percobaan Login Berulang (Brute Force):**
   - Amati percobaan login gagal berulang pada `/login` dan `/api/login`. Rate limiter bawaan Laravel akan memblokir setelah 5 kali kegagalan.
3. **Perlindungan Berkas Sensitif:**
   - Pastikan URL `https://tbcare.umtas.ac.id/.env` atau `https://tbcare.umtas.ac.id/storage/logs/` tetap mengembalikan HTTP 403 atau 404 (tidak dapat diakses publik).

---

## 3. CHECKLIST PEMANTAUAN FUNGSIONAL PENGGUNA (USER FUNCTIONALITY)

Lakukan verifikasi berkala terhadap fungsi-fungsi vital berikut:

| Modul | Pengguna Target | Poin Verifikasi Utama |
|---|---|---|
| **Portal Depan** | Publik & Masyarakat | Hero tampil utuh, artikel terbaca, FAQ dapat dibuka-tutup |
| **Download APK** | Pengguna Android | Tombol download APK mengarahkan ke file instalasi aktif |
| **Admin CMS** | Tim Administrator UMTAS | CRUD konten Hero, Fitur, Artikel, dan FAQ dapat disimpan tanpa error |
| **Akses Kader** | Kader TB Wilayah | Halaman pemantauan pasien binaan termuat dengan data valid |
| **Akses Petugas** | Petugas PJTB Puskesmas | Kohort pengobatan, registrasi pasien baru, dan verifikasi obat berjalan normal |
| **Aplikasi Mobile** | Pasien TB | Konfirmasi minum obat harian sukses tersinkronisasi ke server |

---

## 4. MATRIKS ESKALASI INSIDEN (INCIDENT ESCALATION MATRIX)

| Tingkat Keparahan | Definisi & Gejala | Waktu Respon Maksimal (SLA) | Penanggung Jawab (Action Team) |
|---|---|:---:|---|
| **SEVERITY 1 (CRITICAL)** | Server down total, Database error, HTTP 500 menyeluruh, atau data pasien tidak dapat diakses | **15 Menit** | Senior DevOps, Lead Developer, & Sysadmin UPT TIK |
| **SEVERITY 2 (MAJOR)** | Fitur vital terganggu (misal: konfirmasi minum obat mobile gagal, login petugas error), namun homepage aktif | **1 Jam** | Backend Developer & QA Specialist |
| **SEVERITY 3 (MINOR)** | Anomali visual minor, typo teks CMS, kendala non-fungsional yang tidak menghambat alur medis | **6 Jam** | Frontend Developer & CMS Content Officer |

---

## 5. REKOMENDASI PERANGKAT PEMANTAUAN (TOOLING STACK)

1. **Uptime Monitoring:** UptimeRobot / BetterStack / Cron polling internal mengecek endpoint `/api/health` setiap 5 menit.
2. **Log Alerting:** Monolog Slack/Email webhook atau log viewer harian pada `storage/logs/laravel.log`.
3. **Resource Monitoring:** Htop / Netdata / cPanel Resource Monitor untuk CPU, RAM, dan Disk.
4. **Cloudflare Analytics:** Pantau traffic volume, unique visitors, dan WAF events pada Cloudflare Dashboard.

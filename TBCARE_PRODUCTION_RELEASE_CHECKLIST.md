# PRODUCTION RELEASE CHECKLIST — TB CARE WEB
## Lembar Verifikasi Kesiapan, Eksekusi, dan Sign-Off Rilis Produksi
**Aplikasi:** TB Care — Tuberculosis Care Digital Platform  
**Target:** https://tbcare.umtas.ac.id  
**Versi:** v1.0.0  
**Tanggal Evaluasi:** 23 November 2026  

---

## 1. PRE-DEPLOYMENT AUDIT CHECKLIST

| No | Item Pemeriksaan | Parameter Kriteria | Status | Verifikator |
|---|---|---|:---:|---|
| 1.1 | **Integritas Paket Rilis** | Berkas `tbcare-release-v1.0.0.zip` (SHA-256: `84ce7d49...eb9e`) tersedia dan terverifikasi | [x] PASSED | QA Team |
| 1.2 | **Keamanan Berkas Sensitif** | Berkas `.env`, keyfile, `.git`, dan log pasien tidak disertakan dalam paket rilis | [x] PASSED | Security Lead |
| 1.3 | **Kesiapan Database Migration** | 3 file migrasi baru (`2026_11_22_000001/2/3`) 100% aditif dan non-destructive | [x] PASSED | DBA Lead |
| 1.4 | **Kelayakan Test Suite Lokal** | 329/329 Unit & Feature Tests lulus (100% Green, 0 errors, 0 regressions) | [x] PASSED | QA Engineer |
| 1.5 | **Standarisasi Brand Identity** | Brand Hex `#2955ae`, Logo resmi `tbcare.png`, linear gradients 0% | [x] PASSED | UI/UX Designer |
| 1.6 | **Kesiapan Skrip Operasional** | Skrip `backup.sh`, `deploy.sh`, `rollback.sh` telah lolos uji keamanan | [x] PASSED | DevOps Lead |
| 1.7 | **Kapasitas Server Target** | Disk space > 5 GB, RAM tersedia > 1 GB, PHP >= 8.0 terpasang | [ ] PENDING* | IT UMTAS |
| 1.8 | **Akses Server Produksi** | Akses SSH / cPanel / Terminal server produksi tervalidasi | [ ] PENDING* | IT UMTAS |

*> Catatan: Poin 1.7 dan 1.8 menunggu konfirmasi dan koordinasi langsung dari UPT TIK UMTAS.*

---

## 2. DEPLOYMENT EXECUTION CHECKLIST (DI SERVER PRODUKSI)

| No | Langkah Operasional | Perintah / Prosedur | Status | Waktu Eksekusi |
|---|---|---|:---:|:---:|
| 2.1 | **Full System Backup** | Eksekusi `deploy/backup.sh` atau `mysqldump` & `tar` codebase | [ ] PENDING | |
| 2.2 | **Maintenance Mode ON** | `php artisan down --retry=60` | [ ] PENDING | |
| 2.3 | **Codebase Synchronization** | Git pull `main` atau ekstraksi `tbcare-release-v1.0.0.zip` | [ ] PENDING | |
| 2.4 | **Composer Dependencies** | `composer install --no-dev --optimize-autoloader` | [ ] PENDING | |
| 2.5 | **Database Migration** | `php artisan migrate --force` | [ ] PENDING | |
| 2.6 | **Filesystem Symlink** | `php artisan storage:link` | [ ] PENDING | |
| 2.7 | **File Permissions** | `chmod -R 775 storage bootstrap/cache` | [ ] PENDING | |
| 2.8 | **Production Cache Warming** | `config:cache`, `route:cache`, `view:cache` | [ ] PENDING | |
| 2.9 | **Maintenance Mode OFF** | `php artisan up` | [ ] PENDING | |

---

## 3. POST-DEPLOYMENT SMOKE TEST & VERIFICATION

| No | Komponen Diuji | Endpoint / Fitur Target | Kriteria Sukses | Status |
|---|---|---|---|:---:|
| 3.1 | **Health Check API** | `GET /api/health` | HTTP 200, status: healthy, DB: connected | [ ] PENDING |
| 3.2 | **Landing Page Utama** | `GET /` | HTTP 200, visual render utuh, warna `#2955ae` | [ ] PENDING |
| 3.3 | **API Landing Content** | `GET /api/landing/content` | HTTP 200, payload JSON lengkap | [ ] PENDING |
| 3.4 | **Sitemap & Robots** | `GET /sitemap.xml`, `robots.txt` | HTTP 200, XML valid, indexing enabled | [ ] PENDING |
| 3.5 | **Autentikasi Petugas/Kader** | `POST /login` | Petugas & Kader login normal, data pasien utuh | [ ] PENDING |
| 3.6 | **Autentikasi Pasien** | `POST /login` | Pasien login normal, jadwal obat tampil | [ ] PENDING |
| 3.7 | **Dashboard Admin & CMS** | `GET /admin/cms` | Admin login normal, form CMS Hero/Artikel CRUD normal | [ ] PENDING |
| 3.8 | **Distribusi APK Android** | `GET /download/android` | Redirect ke file APK aktif atau fallback yang benar | [ ] PENDING |
| 3.9 | **Error Log Inspection** | `storage/logs/laravel.log` | Zero critical/fatal error logs pasca-deployment | [ ] PENDING |

---

## 4. SIGN-OFF & RELEASE APPROVAL MATRIX

| Peran Tanggung Jawab | Nama Pejabat / Tim | Instansi / Divisi | Status Persetujuan | Tanda Tangan / Tanggal |
|---|---|---|:---:|:---:|
| **Release Manager** | Tim Senior DevOps TB Care | Development Team | **APPROVED** | 23 Nov 2026 |
| **Lead Developer** | Senior Laravel Architect | Development Team | **APPROVED** | 23 Nov 2026 |
| **Quality Assurance Lead**| QA & Security Specialist | Development Team | **APPROVED** | 23 Nov 2026 |
| **Server Administrator** | Tim UPT TIK UMTAS | UMTAS IT | *MENUNGGU JADWAL*| |
| **Product Owner** | Tim Pengelola TB Care | UMTAS | *MENUNGGU JADWAL*| |

---

## 5. REKOMENDASI TINDAK LANJUT

1. **Jadwalkan Maintenance Window Resmi:** Koordinasikan dengan Tim UPT TIK UMTAS untuk menetapkan tanggal dan jam deployment (rekomendasi: pukul 22:00 - 23:30 WIB).
2. **Kirimkan Dokumen Handoff:** Serahkan dokumen `TBCARE_DEPLOYMENT_HANDOFF_FOR_IT_UMTAS.md` dan `RELEASE_MANIFEST_TBCARE.md` kepada penanggung jawab server UMTAS.
3. **Standby Tim Pengembang:** Selama jendela pemeliharaan berlangsung, tim pengembang standby penuh untuk pendampingan teknis dan verifikasi pasca-deploy.

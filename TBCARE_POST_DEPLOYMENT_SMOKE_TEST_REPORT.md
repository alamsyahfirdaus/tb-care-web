# LAPORAN UJI ASAP PASCA-DEPLOYMENT (POST-DEPLOYMENT SMOKE TEST REPORT)
## APLIKASI DIGITAL TB CARE — TUBERCULOSIS CARE DIGITAL PLATFORM
**Target Domain:** `https://tbcare.umtas.ac.id`  
**Baseline Test Lokal:** `http://127.0.0.1:8000` (Local Dev Environment)  
**Versi Target:** `v1.0.0`  
**Tanggal Uji:** 23 November 2026  
**Status Evaluasi:** **BASELINE PASSED LOCALLY (329/329) | PRODUCTION LIVE TEST PENDING DEPLOYMENT BY UPT TIK**

---

## 1. STATUS UJI ASAP: DUA LINGKUNGAN PENGUJIAN

Sesuai kebijakan rilis terkontrol (*controlled release*):
1. **Lingkungan Lokal / Staging (Local Dev):** Telah diuji secara menyeluruh dan **LULUS 100% (PASSED)**.
2. **Lingkungan Server Produksi Live (`https://tbcare.umtas.ac.id`):** Berstatus **PENDING DEPLOYMENT**. Pengujian live akan dieksekusi segera setelah Tim UPT TIK UMTAS menyelesaikan pembaruan kode dan migrasi sesuai Runbook.

---

## 2. HASIL PENGUJIAN BASELINE LOKAL & TEST SUITE

Pengujian regresi otomatis lokal telah dijalankan ulang pada Phase 7B:

```text
Eksekusi Perintah: php artisan test
Hasil:
  Tests:       329 passed
  Assertions:  3,558 assertions
  Errors:      0 errors
  Failures:    0 failures
  Waktu Uji:   108.82 detik (01:48.82)
  Status:      100% GREEN
```

### Verifikasi Respon Endpoint Lokal (`http://127.0.0.1:8000`):
1. **Health Check Endpoint (`GET /api/health`):**
   ```bash
   curl -s "http://127.0.0.1:8000/api/health"
   # Response HTTP 200 OK:
   # {"status":"healthy","application":"operational","database":"operational","timestamp":"2026-11-23T12:46:28+07:00"}
   ```
2. **Landing Page Dynamic Content API (`GET /api/landing/content`):**
   ```bash
   curl -s "http://127.0.0.1:8000/api/landing/content"
   # Response HTTP 200 OK:
   # Valid JSON payload containing settings, nav_items, features, benefits, steps, articles, faqs.
   ```

---

## 3. PROTOKOL UJI ASAP SERVER PRODUKSI (PRODUCTION SMOKE TEST PROTOCOL)

Berikut adalah matriks 12 uji asap yang **WAJIB** dijalankan oleh Tim IT UMTAS dan didampingi tim pengembang segera setelah rilis diekstrak di server live:

| Test ID | Skenario Pengujian | Endpoint / Target | Kriteria Sukses (Expected) | Status Live Saat Ini |
|---|---|---|---|:---:|
| **ST-01** | Health Check API | `GET /api/health` | HTTP 200, JSON `status: healthy`, `database: operational` | **PENDING LIVE DEPLOY** |
| **ST-02** | Public Landing Page | `GET /` | HTTP 200, render utuh, warna `#2955ae`, zero linear gradients | **PENDING LIVE DEPLOY** |
| **ST-03** | API Landing Content | `GET /api/landing/content` | HTTP 200, JSON payload lengkap, fallback berfungsi | **PENDING LIVE DEPLOY** |
| **ST-04** | Sitemap & SEO Crawler | `GET /sitemap.xml` | HTTP 200, format XML valid, URL canonical benar | **PENDING LIVE DEPLOY** |
| **ST-05** | Robots Directive | `GET /robots.txt` | HTTP 200, mengizinkan crawling publik & menolak `/admin/` | **PENDING LIVE DEPLOY** |
| **ST-06** | Download Android APK | `GET /download/android` | HTTP 200 / 302, redirect ke file APK aktif atau fallback | **PENDING LIVE DEPLOY** |
| **ST-07** | Detail Artikel Edukasi | `GET /artikel/{slug}` | HTTP 200, konten artikel termuat tanpa XSS | **PENDING LIVE DEPLOY** |
| **ST-08** | Autentikasi Admin | `POST /login` (Admin) | HTTP 302/200, admin masuk ke dashboard `/admin` | **PENDING LIVE DEPLOY** |
| **ST-09** | CMS Admin Backoffice | `GET /admin/cms` | HTTP 200, antarmuka CMS Hero, Fitur, Artikel, FAQ normal | **PENDING LIVE DEPLOY** |
| **ST-10** | Autentikasi Kader TB | `POST /login` (Kader) | HTTP 302/200, kader masuk ke web, data pasien terisolasi | **PENDING LIVE DEPLOY** |
| **ST-11** | Autentikasi Pasien Mobile| `POST /api/login` (Pasien) | HTTP 200, Sanctum token terbit, jadwal minum obat tampil | **PENDING LIVE DEPLOY** |
| **ST-12** | Log Bebas Fatal Error | `storage/logs/laravel.log` | Zero `CRITICAL`, zero `ALERT`, zero `EMERGENCY` log | **PENDING LIVE DEPLOY** |

---

## 4. PERINTAH VERIFIKASI CEPAT TERMINAL PRODUKSI

Administrator server dapat menyalin (*copy-paste*) baris perintah berikut di server produksi pasca `php artisan up`:

```bash
# 1. Verifikasi Health Endpoint
curl -s -o /dev/null -w "Health API: HTTP %{http_code}\n" https://tbcare.umtas.ac.id/api/health

# 2. Verifikasi Landing Page Content API
curl -s -o /dev/null -w "Landing API: HTTP %{http_code}\n" https://tbcare.umtas.ac.id/api/landing/content

# 3. Verifikasi Homepage Landing
curl -s -o /dev/null -w "Homepage: HTTP %{http_code}\n" https://tbcare.umtas.ac.id/

# 4. Verifikasi Sitemap XML
curl -s -o /dev/null -w "Sitemap: HTTP %{http_code}\n" https://tbcare.umtas.ac.id/sitemap.xml

# 5. Cek 20 baris log terakhir
tail -n 20 /var/www/tbcare/storage/logs/laravel.log
```

---

## 5. KRITERIA ROLLBACK OTOMATIS (TRIGGER CONDITIONS)

Apabila salah satu kondisi berikut terjadi selama uji asap:
1. Endpoint `https://tbcare.umtas.ac.id/api/health` mengembalikan HTTP 500 atau status database `error/disconnected`.
2. Login petugas Puskesmas atau pasien TB gagal total karena kegagalan sesi/koneksi.
3. Muncul error database berulang pada `laravel.log` akibat kegagalan eksekusi migrasi.

*Tindakan:* Eksekusi segera **[TBCARE_PRODUCTION_DEPLOYMENT_RUNBOOK.md](file:///D:/My%20Projects/AplikasiTBCare/tb-care-web/TBCARE_PRODUCTION_DEPLOYMENT_RUNBOOK.md) Bagian 7: Prosedur Rollback Darurat**.

# PHASE 13.6 — PRODUCTION ENVIRONMENT, HEALTH CONTENT & ANDROID RELEASE AUDIT

**Tanggal Audit:** 29 November 2026
**Lingkungan Saat Ini:** **`STATUS: LOCAL ENVIRONMENT AUDIT ONLY`** *(`.env` produksi tidak diubah)*

---

## 1. Checklist Kesiapan Environment Production (Phase 13.7 — Read-Only)

| Requirement | Current State | Status |
|---|---|---|
| **APP_ENV production** | `.env` lokal masih `APP_ENV=local` (`.env.production.example` sudah menyiapkan `production`) | **PENDING** |
| **APP_DEBUG false** | `.env` lokal masih `APP_DEBUG=true` (`.env.production.example` mensyaratkan `false`) | **PENDING** |
| **HTTPS** | Server lokal berjalan di `http://127.0.0.1:8000`; `.env.production.example` menargetkan `https://tbcare.umtas.ac.id` & `SESSION_SECURE_COOKIE=true`, sementara reverse proxy/TLS sertifikat diatur pada server produksi | **PENDING** |
| **Production URL** | `.env` lokal `APP_URL=http://localhost`; target `https://tbcare.umtas.ac.id` | **PENDING** |
| **Database configuration** | Koneksi lokal `mysql` `127.0.0.1:3306` DB `tbcare` sehat; kredensial & host DB produksi belum dapat diverifikasi di environment lokal | **PENDING** |
| **Database backup** | Ditemukan backup JSON lama ter-track di `database/backups/consultations_and_replies_backup_20261102_093513.json`; mekanisme backup otomatis harian terenkripsi di server produksi perlu disiapkan administrator | **PENDING** |
| **Mail configuration** | `.env` lokal `MAIL_MAILER=smtp`, `MAIL_PORT=587`, dengan `MAIL_HOST=` dan `MAIL_FROM_ADDRESS=` kosong (`config/mail.php` fallback `hello@example.com`) | **PENDING** |
| **Firebase configuration** | File `storage/app/firebase/service-account.json` tersedia lokal & ter-ignore di `.gitignore`; penempatan & izin file (`600`) di server produksi perlu verifikasi saat deploy | **PENDING** |
| **Storage permissions** | `storage/app`, `storage/framework`, `storage/logs`, `bootstrap/cache`, dan `public/images` eksis dan writable lokal (`readonly=0`) | **PASS (Lokal)** / Verifikasi ulang saat deploy |
| **Cache configuration** | `CACHE_DRIVER=file`; `LandingPageService` mengimplementasikan caching + invalidasi CMS (`view:cache`, `route:cache`, `config:cache` sudah teruji bersih) | **PASS** |
| **Queue configuration** | `.env` memakai `QUEUE_CONNECTION=sync` | **PASS (Synchronous)** |
| **Scheduler** | `app/Console/Kernel.php:19-21` mendefinisikan `patients:check-treatment-expiration` harian pukul `00:01` (`Asia/Jakarta`); cron job `php artisan schedule:run` perlu aktif di server produksi | **WARNING / Cron Needed on Prod** |
| **Error logging** | `config/logging.php` channel `stack` -> `single` (`storage/logs/laravel.log`); pastikan rotasi log (`daily`) & `LOG_LEVEL=warning` di produksi | **WARNING / Configure Log Level** |
| **Monitoring** | Google Analytics kode opsional di `portal.blade.php` bertipe privacy-first (`anonymize_ip: true`), saat ini `google_analytics_id = NULL` di CMS; belum ada APM/uptime eksternal terpasang | **PENDING** |
| **Security headers** | `App\Http\Middleware\SecurityHeaders` aktif pada group middleware `web` (`X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection`, `Referrer-Policy`, `Permissions-Policy`) | **PASS** |
| **Rate limiting** | `RouteServiceProvider.php:59` menerapkan limiter `api` `60 req/menit` | **PASS** |
| **Session security** | `config/session.php` menetapkan `expire_on_close=true`, `http_only=true`, `same_site=lax`, dan `'secure' => env('SESSION_SECURE_COOKIE')` (`true` di `.env.production.example`) | **PASS** |
| **CSRF** | `VerifyCsrfToken` aktif di group middleware `web` (`Kernel.php:38`) & seluruh form publik (`account-deletion`, `login`, CMS) memakai `@csrf` | **PASS** |
| **File upload validation** | Upload gambar & APK memvalidasi tipe MIME/ekstensi dan ukuran (`AppVersionController`: `.apk` max 100 MB + SHA-256; `CmsSettingController`: image mimes max 2 MB) | **PASS** |

---

## 2. Android APK & Google Play Release Readiness (Phase 13.8)

| Item | Current Value | Status |
|---|---|---|
| APK release available | `app_versions` = `0` baris (`0` aktif) | **`STATUS: RELEASE NOT AVAILABLE`** |
| Version name | Belum ada rilis aktif | **PENDING** |
| Version code | Belum ada rilis aktif | **PENDING** |
| SHA-256 checksum | Dihitung otomatis saat upload APK di CMS (`AppVersionController`) | **PENDING** |
| APK download URL | `GET /unduh-android` mengalihkan `302 -> /` dengan notice jujur | **PASS (Safe Empty-State Fallback)** |
| Google Play URL | Tidak dikonfigurasi (`NOT CONFIGURED`) | **PENDING** |
| Application package | `id.alsyafir.tbcare` (tercatat di `privacy-policy.blade.php:655`) | **CONSISTENT** |
| Privacy Policy URL | `GET /privacy-policy` -> `200 OK` | **PASS** |
| Account deletion URL | `GET /account-deletion` -> `200 OK` | **PASS** |
| Release notes | Kondisional saat `isAvailable()` bernilai `true` | **PASS** |

---

## 3. Health Content Validation & Pending User Administrative Updates (Phase 13.6 & Section 3)

- **Health Content Status:** `MEDICAL VALIDATION: PENDING EXTERNAL HEALTHCARE PROFESSIONAL REVIEW` (`4` artikel aktif, penafian medis tampil lengkap, tampilan/modal/detail/responsif lulus tanpa perubahan isi klinis).
- **Administrative & Institutional Items (`PENDING MANUAL USER UPDATE`):** Nomor WhatsApp (`6282215161998` vs `62893829624`), alamat kampus (`Jl. Tamansari No. 20` vs `Jl. Tamansari No.KM 2,5, Mulyasari`), email (`tbcare@umtas.ac.id`), tagline DB (`UMTAS Digital Health` vs fallback `Universitas Muhammadiyah Tasikmalaya`), dan komentar unit pengelola di footer akan diperbarui secara manual oleh pengguna dan tidak menjadi blocker teknis landing page.

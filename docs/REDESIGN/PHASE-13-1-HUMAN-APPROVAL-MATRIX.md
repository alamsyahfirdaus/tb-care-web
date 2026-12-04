# PHASE 13.1 — HUMAN APPROVAL MATRIX

**Tanggal Audit:** 29 November 2026
**Tujuan:** Menginventarisasi seluruh data institusional yang bersumber dari CMS, database `tbcare.landing_settings`, kode fallback, layout publik, Kebijakan Privasi, Hapus Akun, dan aplikasi mobile sebelum keputusan perubahan disetujui pengguna.

---

## 1. Matriks Persetujuan Informasi Institusi

| Item | Current Value | Source | Conflict | Required Approval | Status |
|---|---|---|---|---|---|
| **WhatsApp** | `62893829624` *(Landing/CMS)* vs `6282215161998` / `+62 822-1516-1998` *(Privacy/Deletion/Mobile)* | `tbcare.landing_settings.contact_phone`, `LandingPageFallback.php:19`, `general.blade.php:65`, `cta.blade.php:27`, `footer.blade.php:82`, `portal.blade.php:77` **vs** `privacy-policy.blade.php:938,963`, `account-deletion.blade.php:258`, `tb-care-mobile/lib/main/login.dart:343` | **Yes** | Required (tentukan satu nomor WhatsApp resmi yang aktif dan seragam di web & mobile) | `STATUS: PENDING HUMAN APPROVAL` |
| **Address** | `Jl. Tamansari No. 20, Kota Tasikmalaya, Jawa Barat, 46196` *(Landing/CMS)* vs `Jl. Tamansari No.KM 2,5, Mulyasari, Kec. Tamansari, Kota Tasikmalaya, Jawa Barat 46196` *(Privacy Policy)* | `tbcare.landing_settings.contact_address`, `LandingPageFallback.php:21`, `footer.blade.php:78`, `portal.blade.php:69` **vs** `privacy-policy.blade.php:942` | **Yes** | Required (tentukan penulisan alamat kampus resmi yang seragam) | `STATUS: PENDING HUMAN APPROVAL` |
| **Official Email** | `tbcare@umtas.ac.id` *(CMS/Footer/Fallback)*; tidak tercantum di Kebijakan Privasi/Hapus Akun; `.env` `MAIL_FROM_ADDRESS` kosong | `tbcare.landing_settings.contact_email`, `LandingPageFallback.php:20`, `general.blade.php:72`, `footer.blade.php:89-90`; absen di `privacy-policy.blade.php` & `account-deletion.blade.php` | **Yes** | Required (konfirmasi keaktifan mailbox `tbcare@umtas.ac.id` & pencantuman pada Kebijakan Privasi) | `STATUS: PENDING HUMAN APPROVAL` |
| **Institution Tagline** | `UMTAS Digital Health` *(Live DB/Render Navbar)* vs `Universitas Muhammadiyah Tasikmalaya` *(Fallback/CMS Form/Privacy)* | `tbcare.landing_settings.tagline` (`UMTAS Digital Health`) meng-override `LandingPageFallback.php:15`, `navbar.blade.php:13`, `general.blade.php:33` (`Universitas Muhammadiyah Tasikmalaya`) | **Yes** | Required (konfirmasi sinkronisasi `landing_settings.tagline` di database) | `STATUS: PENDING HUMAN APPROVAL` |
| **Managing Unit** | `LPPM & Fakultas Ilmu Kesehatan, UMTAS` *(terkomentari di Footer Blade; tidak tampil publik)* | `footer.blade.php:18-21` (`{{-- ... --}}`); tidak ada di DB maupun Kebijakan Privasi | **Yes** | Required (putuskan apakah blok unit pengelola dihapus permanen atau diaktifkan dengan nama unit resmi) | `STATUS: PENDING HUMAN APPROVAL` |
| **Google Play URL** | Tidak terkonfigurasi (`[None]` di DB maupun kode; tombol download mengarah ke `/unduh-android`) | Tidak ditemukan key `play_store_url` di `landing_settings`, `LandingPageFallback.php`, atau `download.blade.php` | **No** *(belum tersedia)* | Required jika aplikasi sudah/akan rilis di Google Play Store | `STATUS: PENDING HUMAN APPROVAL` |

---

## 2. Investigasi Detail Konflik

### A. WhatsApp (`6282215161998` vs `62893829624`)
- Nomor `62893829624` (9 digit lokal setelah `62`) digunakan oleh `landing_settings`, placeholder form CMS Admin, JSON-LD `portal.blade.php`, tombol CTA `cta.blade.php`, dan footer `footer.blade.php`.
- Nomor `6282215161998` (`+62 822-1516-1998`, 11 digit lokal setelah `62`) digunakan oleh halaman legal Google Play (`privacy-policy.blade.php`, `account-deletion.blade.php`) dan aplikasi Android Flutter (`tb-care-mobile/lib/main/login.dart`).

### B. Alamat (`Jl. Tamansari No. 20` vs `Jl. Tamansari No.KM 2,5, Mulyasari`)
- Portal utama dan metadata `PostalAddress` JSON-LD membaca `Jl. Tamansari No. 20, Kota Tasikmalaya, Jawa Barat, 46196` dari `landing_settings`.
- Halaman Kebijakan Privasi mencantumkan `Jl. Tamansari No.KM 2,5, Mulyasari, Kec. Tamansari, Kota Tasikmalaya, Jawa Barat 46196`.

### C. Official Email (`tbcare@umtas.ac.id`)
- Digunakan secara konsisten pada `landing_settings.contact_email`, `LandingPageFallback.php`, form CMS `general.blade.php`, dan tautan `mailto:` pada `footer.blade.php`.
- Tidak tercantum dalam bagian Kontak Resmi `privacy-policy.blade.php` ataupun `account-deletion.blade.php`.
- Konfigurasi `.env` lokal untuk `MAIL_HOST` dan `MAIL_FROM_ADDRESS` masih kosong (`config/mail.php` memakai fallback `hello@example.com`), sehingga keaktifan mailbox dan pengiriman email sistem belum dikonfirmasi.

### D. Tagline (`UMTAS Digital Health` vs `Universitas Muhammadiyah Tasikmalaya`)
- Meskipun `LandingPageFallback.php`, `navbar.blade.php`, dan `general.blade.php` telah diperbarui pengguna ke `Universitas Muhammadiyah Tasikmalaya`, record live `landing_settings.tagline` di MySQL `tbcare` masih menyimpan `UMTAS Digital Health`, sehingga tampilan navbar publik (`127.0.0.1:8000`) tetap merender `UMTAS Digital Health`.

---

## 3. Kesimpulan & Aturan

**Tidak ada perubahan nilai institusional yang dilakukan pada Phase 13.1.** Seluruh butir di atas berstatus **`STATUS: PENDING HUMAN APPROVAL`** dan menunggu keputusan resmi pengelola TB Care / UMTAS.

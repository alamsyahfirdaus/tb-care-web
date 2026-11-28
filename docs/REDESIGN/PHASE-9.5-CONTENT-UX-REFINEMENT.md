# LAPORAN FASE 9.5 — RECOVERY, AUDIT & CONTENT/UX REFINEMENT
## TB CARE LANDING PAGE — CONTENT, CREDIBILITY & UX REFINEMENT

**Tanggal Pembaruan:** 27 November 2026  
**Status Fase:** **COMPLETED — ITEMS REQUIRE HUMAN CONFIRMATION**  
**Proyek Web:** `D:\My Projects\AplikasiTBCare\tb-care-web` (Laravel `^8.75`, Sanctum `^2.15`, MySQL 8.0)  
**Proyek Mobile (Referensi Audit):** `D:\My Projects\AplikasiTBCare\tb-care-mobile` (Flutter / Dart `^3.7.2`)  
**Basis Redesign:** SoftLand Bootstrap 5 Adaptation (Commit `50f184e`, `#2955ae`)  
**Git Status:** Branch `main`, Working Tree Lokal, **NO COMMIT / NO PUSH / NO DEPLOYMENT**

---

### A. RECOVERY SUMMARY & CHECKPOINT VERIFICATION

Saat proses recovery dimulai setelah sesi sebelumnya terhenti, dilakukan pemeriksaan menyeluruh atas status layanan, basis data, berkas tampilan Blade, JavaScript interaktif, dan laporan terdahulu:

| Komponen | Kondisi Saat Recovery Dimulai | Tindakan Recovery & Lanjutan | Status Akhir |
|---|---|---|---|
| **MySQL (`mysqld.exe` Port 3306)** | Berhenti akibat server restart | Dihidupkan kembali sebagai daemon lokal pada port 3306 | **RUNNING** |
| **PHP Local Server (Port 8000)** | Berhenti; sebelumnya dijalankan tanpa `-t public` sehingga aset CSS/JS/img mengembalikan 404 | Diaktifkan ulang dengan `php -S 127.0.0.1:8000 -t public server.php`; seluruh aset lokal & endpoint publik HTTP 200 OK | **RUNNING** |
| **Database CMS (`tbcare` & `tbcare_test_empty`)** | Masih menyimpan row seed tanggal 22 Nov 2026 (memuat klaim `AES-256`, label duplikat `Bagi Pasien:`, dan 6 FAQ lama) meskipun `LandingPageFallback.php` sudah diperbarui | Disinkronkan ulang via `LandingCmsSeeder` ke data terverifikasi terbaru & dibersihkan cache-nya (`cache:clear`, `view:clear`) tanpa migrasi skema | **SYNCED** |
| **Checkpoint Phase 9.5** | Audit awal selesai (`CHECKPOINT D`), implementasi `E`/`F` parsial dengan beberapa ketidaksesuaian terhadap DB, modal, FAQ JS, ikon APK, dan disclaimer | Diselesaikan tuntas (`CHECKPOINT E`, `F`, `G`, `H`) | **COMPLETED** |

---

### B. HASIL AUDIT KLAIM & KONTEN (VERIFIED AGAINST CODEBASE)

| Konten / Klaim | Lokasi | Kategori Audit | Hasil Penanganan |
|---|---|---|---|
| `98.5% Kepatuhan` / `Sangat Baik` / `08:00 WIB` / `Pendampingan Kader TB` | Hero Smartphone Mockup | *MISLEADING / SHOULD BE REVISED* | Ditambahkan banner internal `.mockup-demo-banner` (`ILUSTRASI ANTARMUKA • DATA CONTOH`), label eksplisit pada widget (`Simulasi Kepatuhan (Contoh)`, `Contoh Baik`, `Contoh Jadwal Minum Obat`), serta keterangan kontras tinggi di bawah frame mockup. |
| `6 Bulan` pada stat card About | About Card (`about.blade.php`) | *MISLEADING / SHOULD BE REVISED* | Diperjelas menjadi `Min. 6 Bulan` (`Durasi Terapi Standar Lini Pertama`) dan dijelaskan pada narasi bahwa terapi lini lanjut (TB-RO/MDR-TB) dapat lebih lama sesuai indikasi klinis dokter. |
| `100% Privasi` | Stat Card About (`about.blade.php`) | *UNSUPPORTED* | Diganti menjadi `Terproteksi` (`Akses Berbasis Peran & Wilayah (RBAC)`). |
| `2 Arah` Komunikasi | Stat Card About & Fitur Komunikasi | *VERIFIED WITH DOCUMENTATION* | Dipertahankan untuk mencerminkan modul Live Chat 1-on-1 (`conversations`/`messages`, HTTP polling REST API antara Pasien, Kader Desa binaan, dan PJTB Puskesmas). |
| `Real-Time` Monitoring / Komunikasi | Benefits & Stat Card | *MISLEADING / SHOULD BE REVISED* | Diperbarui menjadi `Terintegrasi` (`Pemantauan Kepatuhan Harian`) dan `Monitoring Kohort Terpadu` karena sistem bekerja berbasis REST API + FCM push notification, bukan WebSocket streaming terus-menerus. |
| `NIK (terenkripsi)` & `Sangat aman... AES-256` | `LandingPageFallback`, `faq.blade.php`, DB `landing_faqs` ID #4 | *MISLEADING / SHOULD BE REVISED* | Dihapus setelah verifikasi kode [`PatientController.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/app/Http/Controllers/Api/PatientController.php#L85) (`patients.nik` dicari SQL `LIKE`). Diganti penjelasan akurat: hashing password `bcrypt`, token Sanctum HTTPS/TLS, enkripsi ID URL ([`EncryptedId.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/app/Support/EncryptedId.php)), dan RBAC `scopeAccessibleBy()`. |
| `Data Terproteksi & Hak Akses Faskes` | Hero Trust Points | *VERIFIED WITH DOCUMENTATION* | Sesuai [`PatientPolicy`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/app/Policies/PatientPolicy.php) dan RBAC wilayah Puskesmas/Kader. |
| `Deteksi Dini Pasien Perlu Pendampingan` | Benefits Petugas & About | *VERIFIED* | Diaplikasikan melalui dashboard Kader (`unconfirmed_patients` berdasarkan jam minum obat hari ini) & dashboard Petugas. |
| `Monitoring Pengobatan OAT` & Konfirmasi Foto | Features Card #1 | *VERIFIED* | Didukung `POST /api/treatments/proof`, `MedicationRecord` (`photo`, `is_verified`, `verified_by`, `confirmation_source`). |
| `Pengingat Minum Obat Tepat Waktu` | Features Card #2 | *VERIFIED WITH DOCUMENTATION* | Disesuaikan agar tidak mengklaim waktu alarm selalu dikunci dokter: di sistem aktual ([`PatientMedicationSchedule`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/app/Models/PatientMedicationSchedule.php) & `AlarmService`), alarm Android dijadwalkan dengan `AndroidAlarmManager` + `Workmanager` + `FlutterLocalNotificationsPlugin` dan jamnya dapat disesuaikan pasien/kader. |
| `Jadwal Kontrol & Kunjungan Faskes` | Features Card #4 | *VERIFIED* | Sesuai `TreatmentVisit` (terminologi "Kontrol"), catatan kunjungan, dan `visit_channel` reminder di Android. |
| `Pusat Informasi & Edukasi TB` | Features Card #6 & Education Section | *NEEDS MEDICAL CONTENT VERIFICATION* | Fitur CMS gambar/video YouTube (`EducationalMaterial`) terverifikasi di backend & mobile, namun artikel edukasi pada landing page belum memiliki referensi klinis resmi dan sebelumnya memakai penulis fiktif `"dr. Spesialis Paru — Mitra UMTAS"`. Ditambahkan disclaimer medis resmi di section `#edukasi`, modal reader, dan `/edukasi/{slug}`. |
| `Penetapan Regimen` & `Evaluasi & Sembuh` | Alur Kerja (`how_it_works.blade.php`) | *MISLEADING / SHOULD BE REVISED* | Diperjelas menjadi `Penetapan Regimen oleh Faskes` dan `Evaluasi & Sembuh Bersama Faskes` untuk menegaskan aplikasi tidak mendiagnosis, tidak meresepkan, dan tidak menyatakan sembuh otomatis. |
| `Unduh APK Android`, `Google Play Icon`, & `SHA-256` | Hero, Download Section, Final CTA | *UNSUPPORTED / MISLEADING* | Ikon `fa-google-play` diganti `fa-android` sesuai status [`RELEASE_METADATA.txt`](file:///d:/My%20Projects/AplikasiTBCare/TB_CARE_DIRECT_RELEASE/METADATA/RELEASE_METADATA.txt) (`DISTRIBUTION CHANNEL: Official Direct APK Distribution`). Karena `app_versions` di web DB saat ini masih `[]`, ditampilkan status jujur bahwa berkas APK rilis aktif belum dipublikasikan di portal dan klaim SHA-256 dibuat kondisional hanya saat rilis aktif + hash tersedia. |

---

### C. MATRIKS VERIFIKASI FITUR AKTUAL (MOBILE ANDROID & LARAVEL WEB)

| Fitur Landing Page | Implementasi Aktual di `tb-care-mobile` & `tb-care-web` | Status |
|---|---|---|
| **Pendaftaran & Akun Pasien** | `tb-care-mobile/lib/register.dart` (`POST /api/register`) + pendaftaran oleh Petugas via Web/Mobile (`PetugasAddPatientWizard`), transaksi atomik membuat `User`, `Patient`, dan `PatientTreatment` awal. | **VERIFIED** |
| **Konfirmasi Minum Obat + Foto + Verifikasi** | Pasien upload foto (`POST /api/treatments/proof`, toleransi terlambat >1 jam, batas hari ini 23:59 WIB); Kader verifikasi via `POST /api/kader/patients/{id}/verify-medication`; PJTB via `verifyMedication`. | **VERIFIED** |
| **Alarm & Pengingat Minum Obat** | `AlarmService` di Flutter memakai `AndroidAlarmManager.oneShotAt`, `Workmanager`, dan `FlutterLocalNotificationsPlugin` (berjalan luring setelah login). Kader & Petugas dapat mengirim pengingat FCM (`KaderController@sendReminder`, `BulkReminderController@sendBulk`). | **VERIFIED** |
| **Riwayat Kepatuhan & Multi-Episode** | `PatientTreatment::calculateDetailedAdherence()` dengan isolasi `patient_treatment_id` dan status `Sudah Minum`, `Terverifikasi`, `Belum Konfirmasi`, `Terlewat`. | **VERIFIED** |
| **Jadwal Kontrol Puskesmas** | `TreatmentVisitController` & `visit_schedule_page.dart` (`visit_date`, `visit_time`, `visit_status`), pengingat jadwal kontrol di perangkat pasien. | **VERIFIED** |
| **Konsultasi Dua Arah (Live Chat)** | `ConversationController` & `live_chat_page.dart` (`since_id` HTTP polling setiap interaksi / 3 detik di chat screen), validasi wilayah oleh `ChatAuthorizationService` (Pasien hanya ke Kader & PJTB wilayahnya). | **VERIFIED** |
| **Skrining Gejala & Kontak Serumah** | `ScreeningController`, `household_members_page.dart`, dan `screening.dart`. (Catatan: tombol skrining mandiri pada layar login mobile saat ini dikomentari; skrining aktif di dalam sesi pasien & kontak serumah). | **VERIFIED WITH NOTE** |
| **Edukasi TB (Gambar & Video YouTube)** | `EducationController`, `education.dart`, `materi_detail.dart`, `youtube_player_flutter`, serta artikel landing page di CMS (`landing_articles`). | **VERIFIED** |
| **Distribusi Rilis APK (`app_versions`)** | Backend `AppVersionController`, `AppVersionApiController`, serta artefak build lokal `TB_CARE_DIRECT_RELEASE/APK/TBCare-v0.1.0-build2.apk` (v0.1.0, build 2, 73.21 MB, API 24+/Android 7.0+). Saat ini belum ada record aktif di tabel `app_versions` web. | **VERIFIED INFRASTRUCTURE — RELEASE PENDING UPLOAD** |

---

### D. PERBAIKAN TEKNIS & UX YANG DIIMPLEMENTASIKAN PADA RECOVERY CONTINUATION

1. **`public/assets/dist/js/landing.js`:**
   - Memperbaiki bug accordion FAQ (*double-toggle event bubbling*) dengan hanya memasang listener pada elemen trigger tunggal (`.faq-question-btn` atau fallback `h3`), bukan pada `.faq-question-btn`, `.faq-item h3`, dan `.faq-toggle` sekaligus.
   - Menambahkan fallback format tanggal `published_at` pada modal pembaca artikel agar artikel dari database menampilkan tanggal terbit dengan benar (tidak lagi `-`).
2. **`resources/views/landing/hero.blade.php` & `public/assets/dist/css/landing.css`:**
   - Membedakan bobot visual 3 tingkat CTA Hero: Primary solid `#2955ae` (`Unduh Aplikasi TB Care` dengan ikon Android), Secondary outline (`Masuk ke TB Care` / `Buka Dashboard`), Tertiary subtle (`.btn-landing-subtle` pada `Pelajari TB Care` tetap memenuhi `min-height: 44px`).
   - Menambahkan banner `.mockup-demo-banner` di dalam frame smartphone (`ILUSTRASI ANTARMUKA • DATA CONTOH`) dan meningkatkan kontras `.mockup-illustration-note` menjadi `--text-body`.
3. **`resources/views/landing/about.blade.php`:**
   - Menghilangkan duplikasi prefiks peran (`Bagi Pasien & Keluarga (PMO): Bagi Pasien: ...`) dan menyelaraskan pesan tentang platform.
4. **`resources/views/landing/how_it_works.blade.php` & `resources/views/landing/features.blade.php` & `resources/views/landing/benefits.blade.php`:**
   - Memperjelas wewenang klinis (`Penetapan Regimen oleh Faskes`, `Evaluasi & Sembuh Bersama Faskes`) tanpa merusak assertion uji `LandingPageUiTest`.
   - Menyelaraskan deskripsi fitur dan manfaat dengan kapabilitas kode aktual serta menghilangkan klaim `Real-Time` dan peningkatan angka kesembuhan tanpa uji klinis.
5. **`resources/views/landing/app_preview.blade.php`:**
   - Memperbaiki CSS inline typo (`display: inline-inline-flex;` -> `display: inline-flex;`), memberi badge amber yang jujur bahwa pratinjau adalah ilustrasi desain antarmuka dengan data contoh.
6. **`resources/views/landing/education.blade.php`, `article_modal.blade.php`, `article_detail.blade.php`:**
   - Mengubah kartu disclaimer menjadi amber klinis berkontras tinggi (`#fffbeb` / `#d97706` / `#78350F`) dan menyematkannya di **ketiga** lokasi pembaca: section Edukasi, Modal Reader, dan halaman detail `/edukasi/{slug}`.
7. **`resources/views/landing/download.blade.php`:**
   - Mengganti ikon Play Store ke ikon Android, menjadikan tampilan hash SHA-256 dan metadata rilis kondisional pada ketersediaan `$latestRelease->isAvailable()`, dan menampilkan panduan aman instalasi APK 4 langkah tanpa anjuran menonaktifkan Google Play Protect.
8. **`resources/views/landing/faq.blade.php`:**
   - Menampilkan badge kategori tematik secara visual (`Tentang TB Care`, `Penggunaan Aplikasi`, `Pengobatan`, `Privasi`, `Instalasi APK`) baik untuk item dari DB maupun fallback, dan menghilangkan klaim `NIK (terenkripsi)` / `AES-256` yang tidak akurat.
9. **`resources/views/landing/cta.blade.php` & `footer.blade.php`:**
   - Memperbaiki ikon Download CTA (`fab fa-android`), membedakan prioritas tombol Primary / Secondary / Tertiary di Final CTA, serta menampilkan `contact_email` di Footer bila tersedia pada CMS.
10. **Sinkronisasi Basis Data (`tbcare` & `tbcare_test_empty`):**
    - Menjalankan ulang seeder CMS untuk mengganti konten lama (`landing_settings`, `landing_steps`, `landing_features`, `landing_benefits`, `landing_articles`, `landing_faqs`) dan membersihkan cache aplikasi.

---

### E. HASIL VISUAL QA (CHROME CDP ACROSS 5 VIEWPORTS)

Pengujian dijalankan langsung menggunakan Headless Chrome CDP (`v24.21.0` Node WebSocket script) terhadap `http://127.0.0.1:8000/` setelah seluruh perbaikan diterapkan:

| Viewport | Lebar / Tinggi | Client Width | Scroll Width | Horizontal Overflow | Broken Images | Swiper Ready | Mobile Toggle / Nav | Console & HTTP Errors |
|---|---|---:|---:|---:|---:|:---:|---|---|
| **Desktop 1920** | `1920x1080` | `1905 px` | `1905 px` | **0 px** | `0 / 2` | `true` | Toggle tersembunyi, Nav tampil | **0 errors** |
| **Laptop 1366** | `1366x768` | `1351 px` | `1351 px` | **0 px** | `0 / 2` | `true` | Toggle tersembunyi, Nav tampil | **0 errors** |
| **Tablet 768** | `768x1024` | `768 px` | `768 px` | **0 px** | `0 / 2` | `true` | Toggle tampil, Nav tersembunyi | **0 errors** |
| **Mobile 390** | `390x844` | `390 px` | `390 px` | **0 px** | `0 / 2` | `true` | Toggle buka-tutup **PASS** | **0 errors** |
| **Mobile 360** | `360x740` | `360 px` | `360 px` | **0 px** | `0 / 2` | `true` | Toggle tampil, Nav tersembunyi | **0 errors** |

**Pengujian Interaktif DOM:**
- Mobile Nav Toggle (`#mobileToggle`): Buka & tutup menu drawer (`aria-expanded` `"true"` / `"false"`) -> **PASS**.
- FAQ Accordion (`faqCount = 8`): Klik pertanyaan kedua (`secondExpanded = true`) -> **PASS**.
- Article Reader Modal: Buka modal (`modalOpen = true`, `modalTitle = "Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis"`, `modalDate = "20 Nov 2026"`) dan tutup modal (`modalClosed = true`) -> **PASS**.
- Verifikasi Pemeriksaan Visual Screenshot (`1920`, `mobile_390`, `#edukasi`, `#download`, `#faq`, `#footer`): Tata letak bersih, kontras terbaca, disclaimer dan label ilustrasi terlihat jelas.

---

### F. HASIL AUTOMATED TEST & ENDPOINT SMOKE CHECK

1. **Full Test Suite (`php artisan test` terhadap state kode akhir pada DB `tbcare_test_empty`):**
   - **Hasil:** **`Tests: 345 passed`** (seluruh 5 Unit test suites & 27 Feature test suites, **0 failures, 0 errors**, durasi **`87.25s`**).
2. **Public Endpoint Smoke Check (`http://127.0.0.1:8000`):**
   - `GET /` -> `HTTP 200`
   - `GET /unduh-android` -> `HTTP 302` (redirect ke `/` dengan pesan fallback karena `app_versions` kosong)
   - `GET /privacy-policy` -> `HTTP 200`
   - `GET /account-deletion` -> `HTTP 200`
   - `GET /edukasi/mengenal-tuberkulosis-penyebab-penularan-fakta-medis` -> `HTTP 200`
   - `GET /sitemap.xml` -> `HTTP 200`
   - `GET /robots.txt` -> `HTTP 200`
   - `GET /api/landing/content` -> `HTTP 200`
   - `GET /login` -> `HTTP 200`

---

### G. ITEMS REQUIRING HUMAN CONFIRMATION & MEDICAL VERIFICATION

Berikut daftar butir yang wajib dikonfirmasi langsung oleh pemilik proyek / pihak UMTAS sebelum rilis publik:

1. **Nomor WhatsApp Layanan Bantuan (`NEEDS CONFIRMATION`):**
   - CMS `contact_phone` / `LandingCmsSeeder` menggunakan `62893829624` (hanya 9 digit setelah kode negara `62`).
   - Sementara [`privacy-policy.blade.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/resources/views/privacy-policy.blade.php#L938), [`account-deletion.blade.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/resources/views/account-deletion.blade.php#L258), dan [`tb-care-mobile/lib/main/login.dart`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-mobile/lib/main/login.dart#L343) menggunakan `6282215161998` (`+62 822-1516-1998`, dengan catatan kode *"Ganti dengan nomor admin yang sesuai"*).
   - Pengelola perlu menetapkan satu nomor WhatsApp resmi yang aktif dan menyeragamkannya melalui CMS serta berkas kebijakan privasi.
2. **Alamat Kampus & Identitas Unit Institusi (`NEEDS CONFIRMATION`):**
   - CMS menggunakan `Jl. Tamansari No. 20, Kota Tasikmalaya, Jawa Barat, 46196`; sementara [`privacy-policy.blade.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/resources/views/privacy-policy.blade.php#L942) menggunakan `Jl. Tamansari No.KM 2,5, Mulyasari, Kec. Tamansari, Kota Tasikmalaya, Jawa Barat 46196`.
   - Footer mencantumkan `LPPM & Fakultas Ilmu Kesehatan, UMTAS` (`Fakultas Ilmu Kesehatan` terkonfirmasi pada sertifikat penandatangan keystore di [`BUILD_REPORT.md`](file:///d:/My%20Projects/AplikasiTBCare/TB_CARE_DIRECT_RELEASE/DOCUMENTATION/BUILD_REPORT.md#L34), sedangkan keterlibatan resmi `LPPM` dan alamat email `tbcare@umtas.ac.id` perlu konfirmasi admin).
3. **Verifikasi Konten Medis & Referensi Artikel Edukasi (`NEEDS MEDICAL CONTENT VERIFICATION`):**
   - Keempat artikel default di `landing_articles` (penyebab TB, gejala klinis, kepatuhan OAT minimal 6 bulan, mitos & fakta) perlu ditinjau dan diberi rujukan pedoman klinis resmi (misalnya PNPK/Pedoman Nasional Pengendalian TB Kemenkes RI) oleh tenaga medis mitra UMTAS.
4. **Publikasi Paket Rilis APK Android ke CMS Server (`OPERATIONAL NOTE`):**
   - Artefak rilis lokal [`TBCare-v0.1.0-build2.apk`](file:///d:/My%20Projects/AplikasiTBCare/TB_CARE_DIRECT_RELEASE/APK/TBCare-v0.1.0-build2.apk) (73.21 MB, SHA-256 `356429ce5de0ce3e782d4a52501443ec7161c1fc4ec3ec3352c6e9b8fb591cb5`, Min SDK Android 7.0+) telah dibangun secara lokal, sedangkan Google Play Store tercatat berstatus ditolak karena syarat akun personal ([`RELEASE_METADATA.txt`](file:///d:/My%20Projects/AplikasiTBCare/TB_CARE_DIRECT_RELEASE/METADATA/RELEASE_METADATA.txt#L40-L41)). Untuk mengaktifkan unduhan langsung pada `/unduh-android`, administrator perlu mengunggah APK ke menu **Manajemen Versi Aplikasi Mobile** (`/app-versions`).

---

### H. STATUS AKHIR

**PHASE 9.5 STATUS: `COMPLETED — ITEMS REQUIRE HUMAN CONFIRMATION`**  
Tidak ada Git Commit, Git Push, Deployment, maupun Migration yang dijalankan. Seluruh hasil kerja tersimpan aman secara lokal pada branch `main`.

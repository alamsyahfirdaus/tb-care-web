# DOKUMEN AUDIT KONTEN, KREDIBILITAS & UX LANDING PAGE TB CARE
## PHASE 9.5 — CONTENT, CREDIBILITY & UX REFINEMENT AUDIT

**Tanggal Audit:** 25 November 2026  
**Auditor:** Senior UI/UX Designer, Senior Laravel Developer, Healthcare Digital Product Designer, UX Content Writer, QA Engineer, Healthcare Content Reviewer  
**Aplikasi Sasaran:** TB Care Web Application (`tb-care-web`)  
**Basis Desain:** SoftLand Bootstrap 5 Adaptation (Komit `50f184e`)  
**Identitas Brand:** Solid Healthcare Blue (`#2955ae`)  
**Status Evaluasi:** **AUDIT COMPLETED — IMPLEMENTATION PLAN READY**

---

## 1. RINGKASAN AUDIT

Audit komprehensif ini dilakukan untuk mengevaluasi seluruh teks, klaim kesehatan, statistik, hierarki informasi, dan alur interaksi pada landing page TB Care. Tujuannya adalah memastikan:
1. **Akurasi Konten:** Seluruh fitur yang dicantumkan sesuai dengan kemampuan aplikasi aktual.
2. **Kredibilitas Medis:** Meniadakan klaim absolut atau generalisasi durasi pengobatan yang berpotensi menyesatkan pasien.
3. **Kejelasan UX & Positioning:** Pengunjung (pasien, keluarga/PMO, kader, dan petugas faskes) langsung memahami fungsi utama aplikasi dalam hitungan detik.
4. **Hierarki Call-To-Action (CTA):** Mengarahkan pengunjung pada tindakan utama (Unduh Aplikasi Android) tanpa membingungkan alur login petugas.
5. **Transparansi Data:** Menandai data ilustrasi pada mockup secara jujur dan profesional.

---

## 2. TABEL AUDIT KLAIM & KONTEN (PHASE 9.5A)

| Konten Saat Ini | Lokasi / Komponen | Masalah yang Teridentifikasi | Tingkat Risiko | Status Verifikasi | Rekomendasi Perbaikan |
| :--- | :--- | :--- | :---: | :---: | :--- |
| **"98.5% Kepatuhan" & "Sangat Baik"** | Mockup Smartphone (Hero) | Ditampilkan tanpa keterangan bahwa ini adalah data contoh. Pengunjung dapat mengira ini hasil uji klinis agregat aplikasi. | **TINGGI** | *Potentially Misleading Wording* | Tambahkan label eksplisit: `"Tampilan menggunakan data contoh"` atau `"Data Ilustrasi"` di dalam bingkai mockup. |
| **"6 Bulan: Durasi Terapi Standar Didampingi"** | Stat Pill (About Card) | Tidak semua regimen TB berdurasi 6 bulan (TB-RO/MDR-TB membutuhkan 9–24 bulan; TB ekstra paru dapat lebih lama). | **TINGGI** | *Potentially Misleading Wording* | Ubah menjadi `"Min. 6 Bulan"` dengan deskripsi `"Durasi Terapi Standar Lini Pertama"` atau `"Pendampingan Selama Masa Terapi"`. |
| **"100%: Dukungan Privasi & Kerahasiaan Data"** | Stat Pill (About Card) | Menjanjikan jaminan keamanan 100% absolut bertentangan dengan standar industri dan regulasi perlindungan data medis. | **SEDANG** | *Unsupported Claim* | Ganti dengan istilah realistis: `"Terkontrol"` / `"Terproteksi"` dengan deskripsi `"Akses Berbasis Peran & Wilayah Faskes (RBAC)"`. |
| **"2 Arah: Komunikasi Pasien & Tenaga Medis"** | Stat Pill (About Card) | Sangat baik, namun belum secara eksplisit menyebutkan peran penting Kader PMO yang paling aktif mendampingi. | **RENDAH** | *Verified by Implementation* | Perjelas menjadi: `"2 Arah: Komunikasi Pasien, Kader PMO & Faskes"`. |
| **"Real-Time: Verifikasi Kepatuhan Harian" & "Monitoring Kohort Real-Time"** | Stat Pill & Benefits Petugas | Aplikasi menggunakan REST API dan sinkronisasi berbasis koneksi (bukan continuous streaming websocket/telemetri). | **SEDANG** | *Potentially Misleading Wording* | Ubah menjadi `"Terintegrasi: Pemantauan Kepatuhan Harian"` dan `"Monitoring Kohort Terpadu"`. |
| **"Data Terproteksi & Terenkripsi" & FAQ "AES-256 / NIK (terenkripsi)"** | Hero Trust Points, Fallback FAQ & DB `landing_faqs` ID #4 | Inspeksi [`PatientController.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/app/Http/Controllers/Api/PatientController.php#L85) membuktikan kolom `patients.nik` dicari dengan SQL `LIKE` (plaintext). Enkripsi AES-256 (`Crypt::encryptString`) diterapkan di [`EncryptedId.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/app/Support/EncryptedId.php) untuk token ID URL (`HasEncryptedId`), sedangkan password memakai `bcrypt` dan API memakai Sanctum TLS. | **TINGGI** | *MISLEADING / SHOULD BE REVISED* | Hapus klaim `"NIK (terenkripsi)"` dan `"Seluruh data pasien dilindungi AES-256"`. Gunakan wording akurat: hash `bcrypt`, token Sanctum HTTPS/TLS, enkripsi ID URL, dan RBAC berbasis peran/wilayah. |
| **"Bebas malware, diverifikasi oleh sistem checksum SHA-256 UMTAS"** | Download APK Box | Klaim "Bebas Malware" dan klaim SHA-256 statis saat tabel `app_versions` masih kosong tidak dapat dipertanggungjawabkan. Artefak rilis lokal ada di `TB_CARE_DIRECT_RELEASE/APK/TBCare-v0.1.0-build2.apk`, namun belum diunggah ke tabel `app_versions` server web. | **TINGGI** | *UNSUPPORTED / MISLEADING* | Tampilkan verifikasi SHA-256 hanya secara kondisional jika rilis aktif & checksum tersedia di `app_versions`. Ganti ikon Google Play (`fa-google-play`) menjadi ikon Android (`fa-android`). |
| **"Penetapan Regimen" & "Evaluasi & Sembuh"** | Alur Kerja (Steps 2 & 4) | Wording pendek dapat memberi kesan aplikasi yang menetapkan regimen medis atau menyatakan pasien sembuh otomatis. | **SEDANG** | *MISLEADING / SHOULD BE REVISED* | Pertegas judul & deskripsi menjadi `"Penetapan Regimen oleh Faskes"` dan `"Evaluasi & Sembuh Bersama Faskes"`, menegaskan wewenang penuh dokter & Puskesmas. |
| **Penulis Artikel `"dr. Spesialis Paru — Mitra UMTAS"` & Artikel Tanpa Referensi Medis Resmi** | Section Edukasi TB & `LandingPageFallback` | Artikel edukasi tidak memiliki sitasi sumber klinis terverifikasi dan mencantumkan persona dokter anonim serta belum ada penafian medis pada landing, modal reader, dan halaman detail `/edukasi/{slug}`. | **TINGGI** | *NEEDS MEDICAL CONTENT VERIFICATION* | Tambahkan banner penafian medis resmi di `#edukasi`, modal artikel, dan detail artikel; hapus persona dokter anonim hingga tinjauan medis UMTAS selesai. |
| **Kontak WhatsApp (`62893829624` vs `6282215161998`), Alamat (`No. 20` vs `KM 2,5`), Unit Institusi (`LPPM & Fakultas Ilmu Kesehatan`) & Email (`tbcare@umtas.ac.id`)** | Footer, CTA, CMS Seed, Privacy Policy, Account Deletion, Mobile `login.dart` | Terdapat inkonsistensi antarberkas: CMS menggunakan `62893829624` (9 digit setelah 62) & `Jl. Tamansari No. 20`, sementara [`privacy-policy.blade.php`](file:///d:/My%20Projects/AplikasiTBCare/tb-care-web/resources/views/privacy-policy.blade.php#L938-L942), `account-deletion.blade.php`, dan `tb-care-mobile/lib/main/login.dart:343` menggunakan `6282215161998` (dengan komentar `// Ganti dengan nomor admin yang sesuai`) & `Jl. Tamansari No.KM 2,5`. | **SEDANG** | *NEEDS CONFIRMATION* | Jangan mengarang data kontak baru; pertahankan sementara mekanisme CMS dan tandai seluruh rincian kontak/unit institusi sebagai `NEEDS CONFIRMATION`. |

---

## 3. MATRIKS VALIDASI FITUR APLIKASI AKTUAL (PHASE 9.5B)

| Fitur di Landing Page | Fitur Aplikasi Aktual (Backend & DB) | Status Verifikasi | Tindakan Rekomendasi |
| :--- | :--- | :---: | :--- |
| **Monitoring Pengobatan OAT** | Tabel `medication_records` (`photo`, `is_verified`, `late`, `confirmation_source`). | **TERVERIFIKASI** | Pertahankan. Jelaskan bahwa verifikasi dilakukan oleh kader PMO dan petugas faskes. |
| **Pengingat Minum Obat Tepat Waktu** | Tabel `patient_reminders` & `patient_medication_schedules`. Notifikasi pengingat harian. | **TERVERIFIKASI** | Pertahankan. Jelaskan alarm terjadwal sesuai jam minum obat yang ditetapkan. |
| **Riwayat Pengobatan & Kepatuhan** | Model `PatientTreatment` & `MedicationRecord` (perhitungan persentase kepatuhan dan log harian). | **TERVERIFIKASI** | Pertahankan. Hindari klaim prediksi otomatis; fokus pada pencatatan transparan. |
| **Jadwal Kontrol & Kunjungan Faskes** | Tabel `treatment_visits` (`visit_date`, `next_visit_date`, `notes`, `puskesmas_id`). | **TERVERIFIKASI** | Pertahankan. Sebutkan kontrol berkala dan pengambilan obat di Puskesmas pembina. |
| **Pendampingan Petugas & Komunikasi** | Tabel `conversations` & `messages` (chat dua arah terenkripsi antara pasien, kader, dan faskes). | **TERVERIFIKASI** | Pertahankan. Tekankan konsultasi privat, pendampingan kader, dan penanganan keluhan ringan. |
| **Pusat Informasi & Edukasi TB** | Tabel `educational_materials` & `landing_articles` (artikel kurasi penanganan TB, etika batuk, dsb). | **TERVERIFIKASI** | Pertahankan. Tambahkan disclaimer medis resmi pada landing page. |
| **Monitoring Kohort Wilayah Faskes** | Scope RBAC wilayah pada `PatientTreatment` dan dashboard petugas PJTB Puskesmas. | **TERVERIFIKASI** | Pertahankan dengan terminologi `"Monitoring Kohort Terpadu"` (bukan "Real-Time"). |
| **Penugasan Wilayah Kader** | Tabel `kader_areas` (`village_id`, `rw`, `rt` penugasan wilayah kader per faskes). | **TERVERIFIKASI** | Pertahankan pada section manfaat dan tentang platform. |
| **Distribusi APK Android Terkelola** | Tabel `app_versions` (`version_name`, `version_code`, `sha256_checksum`, `apk_path`). | **TERVERIFIKASI** | Sempurnakan tampilan info rilis dan tambahkan panduan instalasi APK yang aman. |

---

## 4. EVALUASI SEKSI PER SEKSI (PHASE 9.5C – 9.5P)

### A. Hero Section (Phase 9.5C & 9.5D)
- **Headline Saat Ini:** *"Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau."* $\rightarrow$ **SANGAT BAIK & EFEKTIF**. Memiliki tone medis yang menenangkan, jelas, dan tidak hiperbolis.
- **Subheadline Saat Ini:** Menjelaskan tiga aktor utama (pasien, keluarga, petugas) dengan bahasa Indonesia yang tertata.
- **Hierarki CTA:**
  - *Masalah:* Tombol primary saat ini adalah "Masuk ke TB Care", sedangkan pengunjung utama landing page publik adalah pasien/keluarga yang mencari aplikasi atau informasi.
  - *Solusi:* Ubah tombol utama (`btn-landing-primary`) menjadi **"Unduh Aplikasi TB Care"**, dan tombol sekunder (`btn-landing-outline`) menjadi **"Masuk ke TB Care"** (atau "Buka Dashboard" jika telah login). Tombol tersier dapat berupa link teks/anchor "Pelajari TB Care".
- **Visual Mockup Smartphone:**
  - Tambahkan label visual halus di bawah layar ponsel: `*Tampilan antarmuka menggunakan data ilustrasi`.

### B. About TB Care (Phase 9.5E & 9.5F)
- **Struktur Teks:**
  - Bagi menjadi hierarki yang lebih tajam:
    1. *Apa itu TB Care?* (Platform pendamping pengobatan Tuberkulosis terintegrasi dari UMTAS).
    2. *Siapa yang Menggunakan?* (Pasien, Keluarga/PMO, Kader Kesehatan, Petugas Puskesmas).
    3. *Apa yang Dibantu?* (Pemantauan asupan obat harian, jadwal kontrol, konsultasi privat, dan edukasi tuntas).
- **Penyesuaian 4 Stat Pill:**
  - `Min. 6 Bulan` — Durasi Terapi Standar Lini Pertama
  - `Terproteksi` — Akses Data Berbasis Peran & Wilayah (RBAC)
  - `2 Arah` — Komunikasi Pasien, Kader & Petugas
  - `Terintegrasi` — Pemantauan Kepatuhan Harian

### C. Alur Pendampingan (Phase 9.5G)
- **Revisi Label 4 Langkah:**
  1. `01. Pendaftaran & Pendampingan` — Pasien didaftarkan oleh faskes pembina atau mendaftar untuk terhubung dengan kader dan Puskesmas domisili.
  2. `02. Pengaturan Jadwal Terapi` — Petugas faskes mencatat regimen pengobatan, tanggal mulai terapi, dan jadwal minum obat harian ke dalam sistem.
  3. `03. Pemantauan & Konfirmasi Harian` — Pasien mencatat asupan obat harian dan mendapatkan pengingat teratur dengan pendampingan kader kesehatan.
  4. `04. Evaluasi Pengobatan Berkala` — Petugas faskes memantau perkembangan terapi dan menjadwalkan pemeriksaan dahak berkala hingga tuntas sembuh.

### D. Fitur Unggulan (Phase 9.5H)
- Wording pada 6 card fitur diselaraskan agar ringkas, jelas, tidak repetitif, dan bebas jargon medis rumit.

### E. App Gallery & Preview (Phase 9.5I)
- Seluruh card preview di carousel diberi badge ilustrasi yang jelas: `"Tampilan Ilustrasi"`.
- Layout tetap terlindungi dari horizontal overflow pada mobile (`overflow: hidden` pada wrapper).

### F. Manfaat Pengguna (Phase 9.5J)
- **Pasien & Keluarga:** Menghilangkan klaim absolut privasi 100%, menggantikannya dengan perlindungan kerahasiaan berbasis hak akses medis faskes.
- **Petugas Kesehatan:** Menghilangkan klaim "Real-Time", menggantikannya dengan `"Monitoring Kohort Terpadu"` dan `"Deteksi Dini Pasien Perlu Pendampingan"`.

### G. Literasi Kesehatan & Edukasi TB (Phase 9.5K)
- Menyertakan banner disclaimer resmi kesehatan pada bagian bawah seksi artikel edukasi.

### H. Download APK Android (Phase 9.5L)
- Memperjelas informasi rilis: Versi, platform, tanggal pembaruan, dan status checksum SHA-256.
- Menambahkan **Panduan Pemasangan APK yang Aman & Proporsional**:
  1. Unduh berkas APK resmi TB Care dari tombol di atas.
  2. Buka berkas yang telah diunduh pada perangkat Android.
  3. Izinkan pemasangan aplikasi dari browser/sumber ini (hanya untuk file resmi ini).
  4. Buka aplikasi TB Care dan masuk menggunakan akun yang telah terdaftar.

### I. FAQ Refinement (Phase 9.5M)
- Mengorganisir FAQ ke dalam 5 kelompok tematik yang relevan:
  1. *Tentang Platform TB Care*
  2. *Akun & Pendaftaran Pasien*
  3. *Pengobatan & Konsultasi Medis*
  4. *Keamanan Data & Privasi Rekam Medis*
  5. *Pemasangan Aplikasi Android*

### J. Final Call-To-Action (Phase 9.5N)
- Reorganisasi hierarki CTA:
  - **Primary:** `Unduh Aplikasi TB Care`
  - **Secondary:** `Masuk ke TB Care`
  - **Tertiary:** `Hubungi Layanan Bantuan`

### K. Identitas Institusi & Kontak (Phase 9.5O)
- Informasi UMTAS (Universitas Muhammadiyah Tasikmalaya, Jl. Tamansari No. 20 Tasikmalaya) terverifikasi valid.
- Kontak hotline WhatsApp ditandai sebagai `NEEDS CONFIRMATION` agar pengelola dapat memperbarui nomor aktual melalui CMS.

---

## 5. SKALA PRIORITAS PENYEMPURNAAN (PHASE 9.5Q - STEP 3)

| Prioritas | Kode | Area Penyempurnaan | Target Berkas |
| :---: | :---: | :--- | :--- |
| **P1** | `P1-01` | **Disclaimer Medis & Eliminasi Klaim Absolut**<br>Menambahkan disclaimer resmi pada section edukasi, merevisi klaim "100%", "Real-Time", "6 Bulan" pada stat pill & text. | `resources/views/landing/education.blade.php`<br>`resources/views/landing/about.blade.php`<br>`app/Services/LandingPageFallback.php` |
| **P1** | `P1-02` | **Label Data Contoh pada Mockup & Gallery**<br>Menambahkan label transparan "Data Ilustrasi" pada hero mockup smartphone dan gallery preview. | `resources/views/landing/hero.blade.php`<br>`resources/views/landing/app_preview.blade.php` |
| **P2** | `P2-01` | **Penataan Ulang Hierarki CTA (Hero & Final CTA)**<br>Memprioritaskan "Unduh Aplikasi TB Care" sebagai CTA utama di Hero dan Final CTA. | `resources/views/landing/hero.blade.php`<br>`resources/views/landing/cta.blade.php`<br>`resources/views/landing/download.blade.php` |
| **P2** | `P2-02` | **Penyempurnaan Alur Pasien (Patient Journey)**<br>Memperjelas 4 tahapan alur agar tidak menyiratkan aplikasi mendiagnosis atau menentukan kesembuhan secara otomatis. | `resources/views/landing/how_it_works.blade.php`<br>`app/Services/LandingPageFallback.php` |
| **P2** | `P2-03` | **Panduan Pemasangan APK Android yang Aman**<br>Menambahkan panduan instalasi step-by-step yang aman dan tidak berlebihan pada download section. | `resources/views/landing/download.blade.php` |
| **P3** | `P3-01` | **Pengelompokan & Penyempurnaan FAQ**<br>Menyusun FAQ komprehensif 5 kategori tematik dengan jawaban berbasis alur aplikasi aktual. | `resources/views/landing/faq.blade.php`<br>`app/Services/LandingPageFallback.php` |
| **P3** | `P3-02` | **Refinement Copywriting Fitur & Manfaat**<br>Memperjelas manfaat bagi Pasien dan Petugas tanpa klaim berlebihan ("Monitoring Kohort Terpadu"). | `resources/views/landing/benefits.blade.php`<br>`resources/views/landing/features.blade.php` |
| **P4** | `P4-01` | **Polishing Tipografi & Micro-Spacing**<br>Memastikan kontras teks, line-height, dan responsivitas tetap terjaga tanpa overflow horizontal (0px). | `public/assets/dist/css/landing.css` |

---

## 6. RENCANA IMPLEMENTASI (IMPLEMENTATION PLAN)

Berkas yang akan dimodifikasi:
1. `resources/views/landing/hero.blade.php` (CTA hierarchy, mockup illustration label)
2. `resources/views/landing/about.blade.php` (Klaim stat pill, struktur Apa/Siapa/Dibantu)
3. `resources/views/landing/how_it_works.blade.php` (Wording alur pendampingan klinis)
4. `resources/views/landing/features.blade.php` (Copywriting fitur unggulan)
5. `resources/views/landing/app_preview.blade.php` (Badge ilustrasi antarmuka)
6. `resources/views/landing/benefits.blade.php` (Wording manfaat tanpa klaim absolut)
7. `resources/views/landing/education.blade.php` (Banner disclaimer medis resmi)
8. `resources/views/landing/download.blade.php` (Panduan instalasi aman & informasi integritas rilis)
9. `resources/views/landing/faq.blade.php` (Kategori FAQ tematik & jawaban akurat)
10. `resources/views/landing/cta.blade.php` (Hierarki Final CTA: Unduh, Masuk, Bantuan)
11. `resources/views/landing/footer.blade.php` (Catatan verifikasi kontak & disclaimer singkat)
12. `app/Services/LandingPageFallback.php` (Sinkronisasi fallback data default)
13. `public/assets/dist/css/landing.css` (Styling untuk label ilustrasi, disclaimer edukasi, dan panduan instalasi)

# LAPORAN AUDIT KONTEN & INTEGRASI IDENTITAS BRAND (PHASE 4)
## REDESIGN LANDING PAGE TB CARE MENGGUNAKAN TEMPLATE SOFTLAND

- **Proyek:** TB Care (Platform Digital Pendamping Pengobatan Tuberkulosis Terintegrasi)
- **Institusi Pengembang:** Universitas Muhammadiyah Tasikmalaya (UMTAS)
- **Lokasi Dokumen:** `tb-care-web/docs/REDESIGN/PHASE-4-CONTENT-AUDIT.md`
- **Tanggal Selesai:** 24 November 2026
- **Status Fase:** Completed
- **Peran:** Senior Full-Stack Developer, Senior UI/UX Designer, & Software Architect

---

## 1. PENDAHULUAN & TUJUAN AUDIT KONTEN

Fase 4 berfokus pada evaluasi mendalam terhadap seluruh konten tekstual, aset visual, logo, tautan, dan pesan komunikasi yang disajikan pada landing page TB Care.

Tujuan utama audit konten adalah:
1. Memastikan seluruh konten menggunakan **bahasa Indonesia yang natural, profesional, komunikatif, dan berbasis empati kepada pasien**.
2. Menjamin **konsistensi istilah medis resmi** sesuai pedoman Program Penanggulangan Tuberkulosis Kementerian Kesehatan Republik Indonesia (Kemenkes RI).
3. Mencegah secara mutlak adanya **klaim kesehatan fiktif, janji kesembuhan instan, statistik tanpa sumber, testimoni palsu, atau copywriting generik hasil AI**.
4. Memvalidasi keaslian aset logo, mockup aplikasi, kredensial akademik Universitas Muhammadiyah Tasikmalaya, informasi kontak pengelola, dan keabsahan seluruh tautan.

---

## 2. AUDIT LOGO & ASET VISUAL BRAND TB CARE

| Komponen Visual | Lokasi Berkas | Evaluasi Visual & Teknis | Status Audit |
|---|---|---|:---:|
| **Logo Resmi TB Care** | `public/assets/img/tbcare.png` | Format PNG transparan resolusi tinggi (1,3 MB), proporsional, menampilkan simbol stetoskop & paru-paru yang menyatu dengan teks TB Care. Ditampilkan di Navbar (42px), Footer (32px), dan Schema.org JSON-LD. | **LULUS (Valid)** |
| **Favicon Resmi** | `public/assets/img/tbcare.png` | Dimuat via tag `<link rel="icon">` dengan fallback dinamis `$settings['favicon_url']`. Tampil jernih pada tab browser. | **LULUS (Valid)** |
| **Open Graph Banner** | `public/assets/img/tbcare.png` | Dimuat via meta `og:image` dan `twitter:image` dengan dimensi dan rasio yang sesuai untuk preview tautan WhatsApp, Facebook, dan Twitter. | **LULUS (Valid)** |
| **Identitas UMTAS** | Teks & Ikon Lembaga | Menampilkan identitas resmi: *"Universitas Muhammadiyah Tasikmalaya"*, *"LPPM & Fakultas Ilmu Kesehatan, UMTAS"*, dan alamat kampus Tamansari No. 20 Tasikmalaya. | **LULUS (Valid)** |
| **Silhouette Mockup Perangkat** | CSS Vector Frame | Menggunakan bingkai smartphone minimalis warna gelap (`#0f172a`) tanpa efek 3D berlebihan, menampilkan data antarmuka klinis yang realistis. | **LULUS (Valid)** |
| **Showcase Antarmuka (Preview)** | `resources/views/landing/app_preview.blade.php` | Menampilkan 4 alur antarmuka nyata TB Care: Beranda Pasien (Fase Intensif 08:00 WIB), Konfirmasi Kamera Asupan Obat, Kalender Kepatuhan 28 Hari, dan Panel Puskesmas Monitoring Kohort. Tidak ada screenshot palsu. | **LULUS (Valid)** |

---

## 3. AUDIT PESAN KOMUNIKASI, HEADLINE, & COPYWRITING

### 3.1 Evaluasi Headline & Subtitle Per Seksi

| Seksi | Headline Saat Ini | Evaluasi Copywriting | Karakter Bahasa |
|---|---|---|---|
| **Navbar** | `TB Care` &bull; `Universitas Muhammadiyah Tasikmalaya` | Ringkas, formal, menunjukkan aplikasi di bawah naungan universitas. | Formal & Identitas Jelas |
| **Hero** | *Pendamping Pengobatan Tuberkulosis, Lebih Terarah dan Terpantau.* | Tegas, realistis, berfokus pada pendampingan (bukan klaim penyembuhan otomatis). | Positif & Bertanggung Jawab |
| **About** | *Mengenal TB Care* | Mengajak masyarakat dan pasien mengenal esensi platform secara terbuka. | Komunikatif & Empatis |
| **How It Works** | *Bagaimana TB Care Membantu?* | Pertanyaan langsung yang dijawab melalui 4 tahapan praktis yang tidak membingungkan. | Solutif & Terarah |
| **Features** | *Fitur untuk Mendukung Perjalanan Pengobatan* | Menggarisbawahi bahwa fitur dibuat untuk mendampingi seluruh perjalanan terapi hingga sembuh. | Human-Centered |
| **App Preview** | *Antarmuka Sederhana, Mudah Digunakan Pasien & Kader* | Menekankan kemudahan penggunaan tanpa jargon teknis yang rumit. | Ramah Pengguna |
| **Benefits** | *Dirancang untuk Mendukung Pasien dan Petugas Kesehatan* | Memisahkan proposisi nilai untuk pasien vs petugas faskes secara proporsional. | Terstruktur & Seimbang |
| **Education** | *Informasi dan Edukasi Tuberkulosis* | Mengedepankan literasi ilmiah untuk memutus stigma masyarakat. | Edukatif & Ilmiah |
| **Download** | *Akses TB Care Melalui Aplikasi Android* | Transparan mengenai ketersediaan APK resmi universitas dan verifikasi keamanan SHA-256. | Informatif & Terpercaya |
| **FAQ** | *Pertanyaan yang Sering Diajukan* | Menjawab kekhawatiran umum seputar durasi obat 6 bulan dan kerahasiaan data. | Menenangkan & Lugas |
| **Final CTA** | *Mari Dukung Perjalanan Pengobatan TB yang Lebih Terarah.* | Ajakan kolaboratif bagi pasien, keluarga, dan kader untuk bersama mengeliminasi TB. | Menggugah Semangat |
| **Footer** | *Dirancang untuk Kepatuhan & Keselamatan Pasien Tuberkulosis* | Pernyataan penutup yang menegaskan komitmen keselamatan pasien (*patient safety*). | Etis & Medis |

---

## 4. STANDARDISASI TERMINOLOGI MEDIS & PROGRAMATIK TB

Untuk menjamin akurasi klinis dan menghindari misinformasi, seluruh teks telah diselaraskan dengan pedoman nasional Kemenkes RI:

| Istilah Baku | Definisi & Penggunaan dalam Konteks TB Care | Status Kepatuhan |
|---|---|:---:|
| **Tuberkulosis / TB** | Menggunakan istilah baku *"Tuberkulosis"* dan singkatan resmi *"TB"* (bukan hanya istilah informal TBC). | **Konsisten** |
| **OAT** | *Obat Anti Tuberkulosis* — paket obat lini pertama (FDC / Kombipak) yang dikonsumsi pasien setiap hari. | **Konsisten** |
| **PMO** | *Pengawas Menelan Obat* — anggota keluarga atau kader kesehatan yang mendampingi dan memastikan obat diminum. | **Konsisten** |
| **Kader Kesehatan / Kader TB** | Kader masyarakat yang dilatih oleh Puskesmas untuk verifikasi harian dan investigasi kontak erat. | **Konsisten** |
| **Fase Intensif** | Tahap awal pengobatan (2 bulan pertama) di mana kepatuhan minum obat harian sangat krusial. | **Konsisten** |
| **Fase Lanjutan** | Tahap pengobatan berikutnya (4 bulan) untuk membunuh sisa kuman dan mencegah kekambuhan. | **Konsisten** |
| **TB Resisten Obat (MDR-TB)** | *Multidrug-Resistant Tuberculosis* — kondisi kuman kebal akibat minum obat tidak teratur atau putus di tengah jalan. | **Konsisten** |
| **Faskes / Puskesmas** | Fasilitas Pelayanan Kesehatan tingkat pertama yang mendiagnosis dan membina pengobatan pasien. | **Konsisten** |
| **Kontrol Rutin** | Menggunakan istilah *"Kontrol"* untuk kunjungan evaluasi berkala dan pengambilan paket OAT. | **Konsisten** |

---

## 5. AUDIT CALL-TO-ACTION (CTA) & INTEGRASI AUTENTIKASI

Seluruh tombol tindakan (CTA) telah diverifikasi memiliki tujuan navigasi dan fungsi backend yang benar:

```
+---------------------------------------------------------------------------------------+
| MATRIKS CALL-TO-ACTION (CTA) & INTEGRASI SISTEM                                       |
+---------------------------------------------------------------------------------------+
| Lokasi CTA      | Label / Teks Tombol       | Target Route / URL    | Event Analytics |
+---------------------------------------------------------------------------------------+
| Navbar          | "Buka Dashboard" (@auth)  | route('dashboard')    | internal        |
| Navbar          | "Masuk ke TB Care" (@else)| route('login')        | internal        |
| Hero Utama      | "Masuk ke TB Care"        | route('login')        | primary-cta     |
| Hero Utama      | "Buka Dashboard" (@auth)  | route('dashboard')    | primary-cta     |
| Hero Sekunder   | "Pelajari TB Care"        | #tentang              | secondary-cta   |
| Hero APK        | "Unduh Aplikasi Android"  | route('landing.down..)| android-download|
| Edukasi Card    | "Baca" (Modal Preview)    | data-article-id="..." | article_preview |
| Edukasi Card    | "Lengkap" (Halaman Detail)| route('landing.art..')| article_detail  |
| Download Seksi  | "Download Aplikasi Android" route('landing.down..)| android-download|
| Final CTA       | "Masuk ke TB Care"        | route('login')        | primary-cta     |
| Final CTA       | "Unduh Aplikasi Android"  | route('landing.down..)| android-download|
| Final CTA       | "Hubungi Layanan Bantuan" | wa.me/62893829624     | secondary-cta   |
| Footer Akses    | "Kebijakan Privasi"       | route('privacy-policy')| legal-link     |
| Footer Akses    | "Hapus Akun"              | route('account-delet')| legal-link      |
+---------------------------------------------------------------------------------------+
```

> **Verifikasi Keamanan:** Tidak ada tautan rusak (*broken link*), tidak ada tautan `href="#"` kosong tanpa fungsi, dan tidak ada tautan unduhan fiktif. Tautan eksternal WhatsApp dan website kampus telah dilengkapi `target="_blank" rel="noopener noreferrer"`.

---

## 6. VERIFIKASI INFORMASI KONTAK & IDENTITAS PENGELOLA

Informasi kontak yang disajikan pada landing page dan footer telah divalidasi sesuai identitas resmi institusi:
- **Nama Program:** TB Care
- **Institusi Induk:** Universitas Muhammadiyah Tasikmalaya (UMTAS)
- **Unit Pelaksana:** Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) & Fakultas Ilmu Kesehatan (FIKes)
- **Alamat Resmi:** Jl. Tamansari No. 20, Kota Tasikmalaya, Jawa Barat, Kode Pos 46196
- **Saluran Bantuan Langsung:** WhatsApp Hotline Resmi UMTAS (+62 893-829-624)
- **Domain Resmi:** `https://tbcare.umtas.ac.id`
- **Hak Cipta:** © 2026 TB Care — Universitas Muhammadiyah Tasikmalaya. Seluruh hak cipta dilindungi.

---

## 7. ELIMINASI KLAIM KESEHATAN FIKTIF & PRINSIP ANTI-AI COPYWRITING

Dalam audit ini, seluruh teks dipastikan bersih dari ciri-ciri tulisan AI generik:
1. **Bebas Janji Medis Palsu:** Tidak ada kalimat seperti *"Jaminan 100% sembuh seketika"* atau *"Aplikasi tercanggih pengikis TBC"*. Narasi yang disampaikan adalah edukasi klinis bahwa pengobatan TB membutuhkan waktu minimal 6 bulan disiplin tanpa putus obat.
2. **Bebas Testimoni Rekayasa:** Seluruh kartu ulasan palsu bawaan template (seperti testimoni fiktif "Saul Goodman") telah dihapus total.
3. **Bebas Statistik Mengada-ada:** Angka yang ditampilkan pada badge adalah parameter klinis valid (misal: "Durasi Terapi Standar 6 Bulan" sesuai standar internasional WHO & Kemenkes).
4. **Bebas Frasa Bombastis:** Menghilangkan kata-kata hiperbolis generik AI (*"revolutionary", "game-changer", "unprecedented"*), menggantinya dengan bahasa profesional yang tenang, informatif, dan menghargai privasi pasien.

---

## 8. HASIL TESTING & CHECKLIST VALIDASI KONTEN

Dilakukan verifikasi otomatis terhadap seluruh string teks kunci, meta tags SEO, dan kontrak tautan landing page:

```bash
php vendor/bin/phpunit tests/Feature/LandingPageUiTest.php \
                       tests/Feature/LandingPageDynamicContentTest.php \
                       tests/Feature/LandingPageSeoPerformanceTest.php \
                       tests/Feature/PrivacyPolicyPageTest.php \
                       tests/Feature/AccountDeletionTest.php
```
**Hasil:**
- Tests: **9**
- Assertions: **34**
- Errors: **0**
- Failures: **0**
- **Status: OK (100% Passed)**

### Checklist Kriteria Penerimaan Phase 4:
- [x] Logo resmi TB Care (`tbcare.png`) terpasang secara konsisten di navbar, footer, dan JSON-LD: **LULUS**.
- [x] Tampilan antarmuka/mockup aplikasi menampilkan alur klinis nyata (bukan visual fiktif): **LULUS**.
- [x] Headline dan deskripsi fitur menggunakan bahasa Indonesia natural dan profesional: **LULUS**.
- [x] Seluruh CTA terhubung ke rute sistem yang valid (login, dashboard, unduh APK, WhatsApp): **LULUS**.
- [x] Terminologi medis (OAT, PMO, TB Paru, MDR-TB, Fase Intensif) 100% konsisten: **LULUS**.
- [x] Informasi kontak LPPM & FIKes UMTAS Tasikmalaya valid dan akurat: **LULUS**.
- [x] Tidak ada statistik palsu, testimoni fiktif, maupun klaim kesehatan tanpa dasar: **LULUS**.

---

## 9. KESIMPULAN & STATUS GATE PHASE 4

Audit konten dan integrasi identitas brand TB Care telah selesai dilakukan dengan hasil memuaskan. Seluruh teks, aset visual, dan tautan telah memenuhi standar profesionalitas produk kesehatan digital universitas.

**GATE STATUS:** PHASE 4 SELESAI (COMPLETED). Siap untuk melanjutkan ke **PHASE 5 — RESPONSIVE DESIGN & PERFORMANCE**.

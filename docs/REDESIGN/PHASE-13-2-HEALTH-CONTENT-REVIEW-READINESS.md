# PHASE 13.2 — HEALTH CONTENT REVIEW READINESS

**Tanggal Audit:** 29 November 2026
**Tujuan:** Memverifikasi kondisi aktual konten edukasi Tuberkulosis pada database, kode fallback, tampilan modal/detail, disclaimer medis, serta memastikan tidak ada klaim validasi medis palsu sebelum ditinjau oleh tenaga kesehatan berwenang.

---

## 1. Status Audit Konten Edukasi (`tbcare.landing_articles` & `LandingPageFallback.php`)

Seluruh `4` artikel pada database `tbcare.landing_articles` (`is_published = 1`) konsisten dengan fallback pada `App\Services\LandingPageFallback::getArticles()`. Tidak ditemukan referensi tautan (`<a href=...>`) di dalam kolom HTML `content` maupun nama reviewer klinis terverifikasi.

| Article | Medical Source | Reviewer | Status | Risk |
|---|---|---|---|---|
| **1. Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis** (`mengenal-tuberkulosis-penyebab-penularan-fakta-medis`) | Penulisan internal (`Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)`); `0` sitasi tautan/dokumen terlampir di artikel DB. | Not confirmed | `PENDING MEDICAL REVIEW` | **Sedang** — Substansi dasar penularan udara & OAT akurat secara umum, tetapi kredibilitas akademik & kepatuhan klinis mensyaratkan sitasi pedoman resmi serta persetujuan tenaga kesehatan. |
| **2. Gejala Utama TB yang Perlu Diwaspadai Sejak Dini** (`gejala-utama-tb-yang-perlu-diwaspadai-sejak-dini`) | Penulisan internal (`Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)`); `0` sitasi terlampir di artikel DB. Secara eksplisit melarang swadiagnosis & merujuk tes TCM/mikroskopis Puskesmas/RS. | Not confirmed | `PENDING MEDICAL REVIEW` | **Sedang** — Aman secara etika (mengarahkan ke pemeriksaan faskes), namun belum memiliki validasi tertulis dokter/PJTB. |
| **3. Pentingnya Menuntaskan Pengobatan OAT Hingga Sembuh** (`pentingnya-menuntaskan-pengobatan-oat-hingga-sembuh`) | Penulisan internal (`Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)`); `0` sitasi terlampir di artikel DB. Menegaskan durasi $\ge 6$ bulan, peran PMO, & TB Care hanya alat bantu pengingat/pencatatan. | Not confirmed | `PENDING MEDICAL REVIEW` | **Sedang** — Tidak mengklaim aplikasi menyembuhkan TB; tetap membutuhkan verifikasi klinis atas penjelasan regimen standar & risiko TB Resisten Obat. |
| **4. Mitos dan Fakta Seputar TB di Masyarakat** (`mitos-dan-fakta-seputar-tb-di-masyarakat`) | Penulisan internal (`Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)`); `0` sitasi terlampir di artikel DB. | Not confirmed | `PENDING MEDICAL REVIEW` | **Rendah–Sedang** — Edukasi anti-stigma & penularan droplet sejalan dengan informasi kesehatan masyarakat, namun menunggu pengesahan reviewer medis. |

---

## 2. Verifikasi Penafian Medis & Keterangan Non-Klinis

1. **Education Section (`resources/views/landing/education.blade.php:69-76`):** Menampilkan banner `Penafian Medis Resmi` (`role="note"`) yang menegaskan materi bersifat literasi umum, tidak menggantikan konsultasi, diagnosis laboratorium, penetapan regimen, atau keputusan dokter, dan melarang menghentikan/mengubah dosis tanpa arahan dokter.
2. **Article Modal (`resources/views/landing/article_modal.blade.php:24-26`) & Detail Page (`resources/views/landing/article_detail.blade.php:165-167`):** Keduanya mempertahankan penafian medis yang konsisten dan mudah dibaca (tanpa ornamen dekoratif berlebihan).
3. **Hero & App Preview Mockups:** Membawa label `ILUSTRASI ANTARMUKA • DATA CONTOH` untuk mencegah salah tafsir atas angka simulasi.

---

## 3. Rekomendasi Sumber Resmi untuk Tinjauan Reviewer Medis *(Referensi Baru — Belum Diterapkan ke Konten)*

Berikut referensi kebijakan dan pedoman klinis resmi yang direkomendasikan sebagai rujukan saat tenaga kesehatan mitra UMTAS meninjau keempat artikel (*tidak ditambahkan ke konten sebelum disetujui*):

1. **Kementerian Kesehatan Republik Indonesia:**
   - **Keputusan Menteri Kesehatan RI Nomor HK.01.07/MENKES/755/2019** tentang *Pedoman Nasional Pelayanan Kedokteran (PNPK) Tata Laksana Tuberkulosis* (tersedia melalui portal resmi `jdih.kemkes.go.id` / `repository.kemkes.go.id`).
   - **Peraturan Presiden Nomor 67 Tahun 2021** tentang *Penanggulangan Tuberkulosis* dan *Strategi Nasional Eliminasi TBC* (`kemkes.go.id`).
2. **World Health Organization (WHO):**
   - **WHO Consolidated Guidelines on Tuberculosis: Module 4 — Treatment and Care** (`who.int`).

**Aturan Phase 13.2:** Konten artikel DB maupun fallback **tidak diubah** dan status tetap **`PENDING MEDICAL REVIEW`** hingga ditinjau oleh dokter/tenaga kesehatan mitra UMTAS.

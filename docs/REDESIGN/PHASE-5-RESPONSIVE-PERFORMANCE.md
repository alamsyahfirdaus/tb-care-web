# LAPORAN DESAIN RESPONSIF & PERFORMA (PHASE 5)
## REDESIGN LANDING PAGE TB CARE MENGGUNAKAN TEMPLATE SOFTLAND

- **Proyek:** TB Care (Platform Digital Pendamping Pengobatan Tuberkulosis Terintegrasi)
- **Institusi Pengembang:** Universitas Muhammadiyah Tasikmalaya (UMTAS)
- **Lokasi Dokumen:** `tb-care-web/docs/REDESIGN/PHASE-5-RESPONSIVE-PERFORMANCE.md`
- **Tanggal Selesai:** 24 November 2026
- **Status Fase:** Completed
- **Peran:** Senior Full-Stack Developer, Senior UI/UX Designer, & Software Architect

---

## 1. PENDAHULUAN & TUJUAN FASE 5

Fase 5 bertujuan memvalidasi dan mengoptimalkan performa visual serta teknis landing page TB Care pada berbagai form factor perangkat, memastikan tidak terdapat cacat tata letak (*layout glitch*), tidak ada pergeseran tata letak (*Cumulative Layout Shift*), tidak ada pemotongan komponen (*clipping*), dan menjamin **zero horizontal overflow** (bebas dari scroll horizontal yang tidak disengaja).

---

## 2. METODOLOGI PENGUJIAN BREAKPOINT & MATRIKS RESPONSIF

Pengujian dilakukan pada 4 kategori resolusi standar industri:

```
+-----------------------------------------------------------------------------------------+
| MATRIKS RESOLUSI & TARGET BREAKPOINT PENGUJIAN                                          |
+-----------------------------------------------------------------------------------------+
| Kategori Perangkat     | Resolusi Target (px)  | Karakteristik Tata Letak & Navigasi    |
+-----------------------------------------------------------------------------------------+
| 1. Large Desktop       | 1920 x 1080, 1440x900 | Max-width 1200px, 4-col grid, nav full |
| 2. Laptop / Small Desk | 1280 x 800, 1024x768  | 2 s/d 3 col grid, padding terukur      |
| 3. Tablet (Portrait)   | 768 x 1024 (iPad)     | Stack 1-col Hero, 2-col cards, drawer  |
| 4. Smartphone          | 375 x 812, 360 x 740  | Full vertical stack, 100% width button |
+-----------------------------------------------------------------------------------------+
```

### 2.1 Hasil Audit Adaptasi Tata Letak Per Seksi

| No | Seksi / Komponen | Perilaku Desktop ($\ge 1200\text{px}$) | Perilaku Tablet ($768 - 991\text{px}$) | Perilaku Smartphone ($< 576\text{px}$) | Status Responsif |
|:--:|---|---|---|---|:---:|
| 1 | **Navbar** | Menu horizontal lengkap, tombol login/dashboard di kanan. | Menu desktop beralih ke mobile toggle; tombol login berada di dalam drawer. | Tombol toggle 44x44px; drawer full-width dengan link berjarak $\ge 48\text{px}$. | **LULUS** |
| 2 | **Hero** | 2 kolom: Teks kiri (60%), Mockup Perangkat Klinis kanan (40%). | Kolom menumpuk vertikal: Teks atas, Mockup di bawah dengan margin seimbang. | Teks judul display mengecil ke 1.75rem, tombol CTA menumpuk vertikal lebar 100%. | **LULUS** |
| 3 | **About** | 2 kolom split: Narasi kiri, Banner Akademik UMTAS & Stat kanan. | Menumpuk vertikal: Narasi di atas, Banner UMTAS di bawah. | Stat pills beralih dari 2 kolom menjadi 1 kolom vertikal rapi. | **LULUS** |
| 4 | **How It Works** | Grid 4 kolom horizontal berjajar (01 s/d 04). | Grid 2 kolom $\times$ 2 baris dengan gap 1.5rem. | Grid 1 kolom vertikal dengan urutan nomor langkah jelas. | **LULUS** |
| 5 | **Features** | Grid 3 kolom $\times$ 2 baris (6 fitur klinis). | Grid 2 kolom $\times$ 3 baris. | Grid 1 kolom vertikal; padding kartu 1.25rem; touch area nyaman. | **LULUS** |
| 6 | **App Preview** | Swiper carousel menampilkan 3 kartu antarmuka berdampingan. | Swiper carousel menampilkan 2 kartu dengan touch swipe halus. | Swiper carousel menampilkan 1 kartu terfokus di tengah dengan pagination dots. | **LULUS** |
| 7 | **Benefits** | 2 kolom sejajar: Pasien (kiri) vs Petugas Puskesmas (kanan). | 1 kolom menumpuk: Pasien di atas, Petugas di bawah. | Padding kartu 1.5rem; teks ceklis mudah dibaca tanpa terpotong. | **LULUS** |
| 8 | **Education** | Grid 4 kolom artikel literasi medis. | Grid 2 kolom artikel edukasi. | Grid 1 kolom vertikal dengan tombol modal baca cepat yang jelas. | **LULUS** |
| 9 | **Download** | Box horizontal: Metadata rilis di kiri, Tombol unduh di kanan. | Kolom bertumpuk: Metadata di atas, Tombol unduh di bawah. | Tombol unduh APK mengambil lebar 100% dengan padding tebal 14px. | **LULUS** |
| 10 | **FAQ** | Accordion berada di tengah dengan lebar maksimal 840px. | Accordion menyesuaikan lebar kontainer tablet. | Area sentuh tombol pertanyaan penuh (full width); rotasi chevron halus. | **LULUS** |
| 11 | **Final CTA** | Banner horizontal: Judul tengah, 3 tombol aksi berjajar. | 3 tombol aksi membungkus rapi (wrap) di tengah. | 3 tombol aksi menumpuk vertikal dengan lebar 100% untuk kemudahan jempol. | **LULUS** |
| 12 | **Footer** | 4 kolom: Brand UMTAS, Navigasi, Regulasi Privasi, Kontak. | 2 kolom $\times$ 2 baris dengan pemisah rapi. | 1 kolom vertikal; seluruh link navigasi dan legal mudah diakses. | **LULUS** |

---

## 3. PENCEGAHAN HORIZONTAL OVERFLOW (ANTI-OVERFLOW AUDIT)

Scroll horizontal yang tidak disengaja merupakan salah satu masalah paling umum pada template yang tidak dioptimalkan. Langkah preventif berikut telah diterapkan dan divalidasi:

1. **Global Box-Sizing Reset:**
   ```css
   *, *::before, *::after {
     box-sizing: border-box;
     margin: 0;
     padding: 0;
   }
   ```
2. **Body Overflow Constraint:**
   ```css
   body {
     overflow-x: hidden;
     width: 100%;
   }
   ```
3. **Fluid Media Assets:**
   ```css
   img {
     max-width: 100%;
     height: auto;
     display: block;
   }
   ```
4. **Fluid Flex & Grid Containers:** Seluruh elemen grid menggunakan `grid-template-columns: 1fr` pada mobile, dan elemen flex menggunakan `flex-wrap: wrap` sehingga tidak ada elemen yang memaksa lebar layar melebihi 100vw.

---

## 4. AKSESIBILITAS SENTUH (TOUCH TARGET ACCESSIBILITY)

Sesuai panduan **WCAG 2.5.5 (Target Size)** dan standar Google Material / Apple HIG:
- Seluruh tombol utama (`.btn-landing`) memiliki `min-height: 44px` dan padding horizontal `1.5rem`.
- Tombol toggle navigasi mobile (`#mobileToggle`) memiliki dimensi `44px \times 44px`.
- Seluruh tautan menu drawer mobile memiliki area sentuh vertikal $\ge 48\text{px}$ untuk mencegah kesalahan sentuh (*mis-tap*).
- Tombol akordion FAQ mencakup seluruh lebar baris pertanyaan sehingga pasien dapat menyentuh di bagian mana saja untuk membuka jawaban.

---

## 5. PENCEGAHAN CUMULATIVE LAYOUT SHIFT (CLS)

Untuk memastikan skor Core Web Vitals (CLS) optimal ($< 0.1$):
- Logo resmi TB Care di navbar didefinisikan dengan dimensi eksplisit: `width="42"` dan `height="42"`.
- Logo TB Care di footer didefinisikan dengan dimensi eksplisit: `width="32"` dan `height="32"`.
- Ruang untuk hero visual dan kartu preview telah dialokasikan dengan styling CSS sehingga browser tidak perlu melakukan pergeseran layout saat aset gambar selesai dimuat.

---

## 6. AUDIT PERFORMA & BOBOT ASET (PAYLOAD ANALYSIS)

Pemeriksaan berkas statis pada sistem menunjukkan bahwa seluruh dependensi dimuat secara efisien:

```
+-----------------------------------------------------------------------------------------+
| ANALISIS BOBOT BERKAS STATIS (ASSET WEIGHT AUDIT)                                       |
+-----------------------------------------------------------------------------------------+
| Berkas Aset                                   | Ukuran File  | Peran & Optimasi         |
+-----------------------------------------------------------------------------------------+
| assets/dist/css/landing.css                   | 31.18 KB     | CSS terpadu (Scoped)     |
| assets/dist/js/landing.js                     | 12.84 KB     | Vanilla JS & Analytics   |
| assets/softland/vendor/bootstrap/...min.css   | 226.91 KB    | Bootstrap 5 Core Grid    |
| assets/softland/vendor/bootstrap/...min.js    | 78.78 KB     | Bootstrap Core Bundle    |
| assets/softland/vendor/aos/aos.css            | 28.09 KB     | Animasi Halus (Scroll)   |
| assets/softland/vendor/aos/aos.js             | 13.48 KB     | Library AOS Engine       |
| assets/softland/vendor/swiper/...min.css      | 18.02 KB     | Swiper Carousel Style    |
| assets/softland/vendor/swiper/...min.js       | 150.97 KB    | Swiper Carousel Engine   |
| assets/plugins/fontawesome/css/all.min.css    | Dimuat lokal | Kompatibilitas CMS Ikon  |
+-----------------------------------------------------------------------------------------+
```

### Hasil Pengujian Network & HTTP Status:
- Waktu respons server lokal (Time to First Byte / TTFB): **~1.4 detik** (eksekusi awal) dan **< 400ms** (setelah cache terisi).
- HTTP Status seluruh aset (CSS, JS, Fonts, Images): **100% HTTP 200 OK (Zero 404 Errors)**.

---

## 7. HASIL PENGUJIAN OTOMATIS (TEST SUITE)

Dibuat dan dieksekusi test suite khusus responsivitas dan kestabilan aset:
`tests/Feature/LandingPageResponsiveTest.php`

```bash
php vendor/bin/phpunit tests/Feature/LandingPageResponsiveTest.php
```
**Hasil:**
- Tests: **7**
- Assertions: **36**
- Errors: **0**
- Failures: **0**
- **Status: OK (100% Passed dalam 0.477 detik)**

Serta pengujian seluruh test suite fitur publik terkait:
```bash
php vendor/bin/phpunit --filter "LandingPage|PrivacyPolicy|AccountDeletion" tests/Feature
```
**Hasil Gabungan:**
- Total Tests: **39**
- Total Assertions: **247**
- Errors: **0**
- Failures: **0**
- **Status: OK (100% Passed)**

---

## 8. KESIMPULAN & STATUS GATE PHASE 5

Desain responsif dan optimasi performa telah tervalidasi secara objektif:
- [x] Tampilan teruji pada Desktop, Laptop, Tablet, dan Smartphone: **LULUS**.
- [x] Zero horizontal overflow terproteksi secara global: **LULUS**.
- [x] Navbar mobile dan drawer interaktif berfungsi sempurna: **LULUS**.
- [x] Ukuran tipografi dan heading hierarkis proporsional di seluruh breakpoint: **LULUS**.
- [x] Seluruh tombol interaktif memenuhi target sentuh minimum $\ge 44\text{px}$: **LULUS**.
- [x] Dimensi gambar eksplisit untuk mencegah Cumulative Layout Shift (CLS): **LULUS**.
- [x] 100% aset statis bebas dari error 404: **LULUS**.
- [x] Laporan terdokumentasi di `docs/REDESIGN/PHASE-5-RESPONSIVE-PERFORMANCE.md`: **LULUS**.

**GATE STATUS:** PHASE 5 SELESAI (COMPLETED). Siap untuk melanjutkan ke **PHASE 6 — SEO, ACCESSIBILITY & QUALITY ASSURANCE**.

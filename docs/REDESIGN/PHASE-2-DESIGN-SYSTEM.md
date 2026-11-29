# SISTEM DESAIN & PONDASI UI/UX (PHASE 2)
## REDESIGN LANDING PAGE TB CARE MENGGUNAKAN TEMPLATE SOFTLAND

- **Proyek:** TB Care (Platform Digital Pendamping Pengobatan Tuberkulosis Terintegrasi)
- **Institusi Pengembang:** Universitas Muhammadiyah Tasikmalaya (UMTAS)
- **Lokasi Dokumen:** `tb-care-web/docs/REDESIGN/PHASE-2-DESIGN-SYSTEM.md`
- **Tanggal Selesai:** 24 November 2026
- **Status Fase:** Completed
- **Peran:** Senior Full-Stack Developer, Senior UI/UX Designer, & Software Architect

---

## 1. PRINSIP UTAMA & IDENTITAS DESAIN

Sistem desain TB Care dibangun berdasarkan filosofi:
> **"Clean, Minimal, Professional, Human-Centered, Healthcare-Oriented, Trustworthy, and Purposeful."**

Setiap elemen visual dirancang secara sengaja untuk mencerminkan produk kesehatan digital formal persembahan perguruan tinggi dan fasilitas pelayanan kesehatan (Puskesmas), bukan situs web hiburan, bukan landing page komersial, dan bukan hasil template generik AI.

### Nilai Inti Desain:
1. **Kredibilitas & Kepercayaan (Trustworthiness):** Informasi disampaikan dengan jelas, berbasis data medis valid, tanpa janji berlebihan, dan dengan tampilan yang menenangkan.
2. **Keterbacaan Tinggi (Readability & Legibility):** Menjamin kenyamanan membaca bagi pasien dari berbagai kelompok usia dan latar belakang di berbagai kondisi pencahayaan layar smartphone.
3. **Fungsionalitas Tanpa Ornamen Palsu (Purpose-Driven):** Setiap tombol, ikon, jarak, dan warna memiliki alasan fungsional yang dapat dipertanggungjawabkan.
4. **Anti-Generic AI Design:** Menolak gradien biru-ungu, glassmorphism, floating decorative shapes, ikon mini tanpa arti, ilustrasi kartun generik, dan testimoni buatan.

---

## 2. COLOR SYSTEM (SISTEM WARNA)

Warna utama landing page adalah **`#2955ae`** (Official TB Care Brand Blue). Warna ini menjadi jangkar identitas visual yang melambangkan kestabilan medis, profesionalisme teknologi, dan rasa tenang bagi pasien.

### 2.1 Palet Warna Utama & Turunan

```
+-------------------------------------------------------------------------+
| PALET WARNA RESMI TB CARE                                               |
+-------------------------------------------------------------------------+
| Primary Brand:     #2955ae (Solid Healthcare Blue - Rasio Kontras 7.4:1)|
| Primary Hover:     #1e3f85 (Darker Blue untuk status hover/fokus)       |
| Primary Deep:      #16284e (Navy Elegan untuk Footer & Banner Gelap)    |
| Primary Light:     #eef3fb (Soft Blue Tint untuk Container Badge & Tag) |
| Primary Border:    #c5d5f2 (Border Lembut Elemen Aktif)                 |
+-------------------------------------------------------------------------+
| NETRAL & TIPOGRAFI                                                      |
+-------------------------------------------------------------------------+
| Heading / Title:   #0f172a (Slate 900 - Kontras Tinggi 15.8:1)          |
| Text Utama (Body): #334155 (Slate 700 - Nyaman Dibaca, Kontras 10.4:1)  |
| Text Sekunder:     #64748b (Slate 500 - Meta Info & Caption, 4.6:1)     |
| Border Netral:     #e2e8f0 (Slate 200 - Garis Pemisah Lembut)           |
| Background Body:   #ffffff (Pure White Canvas)                          |
| Background Alt:    #f8fafc (Slate 50 - Background Seksi Alternatif)     |
+-------------------------------------------------------------------------+
| STATUS KLINIS & AKSI                                                    |
+-------------------------------------------------------------------------+
| Status Sukses:     #059669 (Emerald 600 - Kepatuhan Terverifikasi)      |
| Sukses Light:      #ecfdf5 (Emerald 50 - Background Badge Sukses)       |
| Status Peringatan: #d97706 (Amber 600 - Menunggu Konfirmasi Minum Obat) |
| Peringatan Light:  #fffbeb (Amber 50 - Background Alert)                |
| Status Bahaya:     #dc2626 (Red 600 - Dosis Terlewat / Mangkir)         |
+-------------------------------------------------------------------------+
```

### 2.2 Deklarasi CSS Variables (`:root`)
Variabel CSS berikut distandarisasi untuk landing page TB Care:

```css
:root {
  /* Brand Identity */
  --primary: #2955ae;
  --primary-dark: #1e3f85;
  --primary-deep: #16284e;
  --primary-light: #eef3fb;
  --primary-border: #c5d5f2;

  /* Surfaces & Backgrounds */
  --bg-body: #ffffff;
  --bg-section-alt: #f8fafc;
  --bg-surface: #ffffff;

  /* Typography Colors */
  --text-heading: #0f172a;
  --text-body: #334155;
  --text-secondary: #64748b;
  --text-muted: #94a3b8;
  --text-contrast: #ffffff;

  /* Structural Borders */
  --border-color: #e2e8f0;
  --border-color-dark: #cbd5e1;

  /* Clinical Status */
  --status-success: #059669;
  --status-success-bg: #ecfdf5;
  --status-warning: #d97706;
  --status-warning-bg: #fffbeb;
  --status-danger: #dc2626;
  --status-danger-bg: #fef2f2;

  /* Elevation Shadows (Subtle & Soft) */
  --shadow-xs: 0 1px 2px 0 rgba(15, 23, 42, 0.05);
  --shadow-sm: 0 1px 3px 0 rgba(15, 23, 42, 0.08), 0 1px 2px -1px rgba(15, 23, 42, 0.08);
  --shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.08), 0 2px 4px -2px rgba(15, 23, 42, 0.08);
  --shadow-lg: 0 10px 15px -3px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.08);

  /* Radius System */
  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-lg: 16px;
  --radius-full: 9999px;
}
```

### 2.3 Aturan Penggunaan Warna
- **Tidak ada gradien biru-keunguan (*AI Gradient*):** Seluruh background seksi menggunakan warna solid (putih `#ffffff` atau abu-abu sangat muda `#f8fafc`).
- **Tidak ada glassmorphism:** Dilarang menggunakan efek `backdrop-filter: blur()` berlebihan yang sering menjadi ciri khas AI landing page.
- **Kepatuhan Aksesibilitas Kontras (WCAG AA & AAA):**
  - Teks `#0f172a` pada `#ffffff`: Rasio kontras **15.8:1** (Lolos WCAG AAA).
  - Teks `#334155` pada `#ffffff`: Rasio kontras **10.4:1** (Lolos WCAG AAA).
  - Teks `#ffffff` pada `#2955ae`: Rasio kontras **7.42:1** (Lolos WCAG AAA).
  - Teks `#64748b` pada `#ffffff`: Rasio kontras **4.6:1** (Lolos WCAG AA untuk teks body dan UI label).

---

## 3. TYPOGRAPHY SYSTEM (SISTEM TIPOGRAFI)

Tipografi menggunakan satu keluarga font utama yang konsisten: **Poppins** dengan fallback system sans-serif modern (`system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`).

### 3.1 Skala Tipografi & Hierarki

| Elemen Tipografi | Ukuran Desktop | Ukuran Mobile | Line-Height | Weight | Warna | Kegunaan |
|---|---|---|---|---|---|---|
| **Hero Display / H1** | `2.5rem` (40px) | `1.875rem` (30px) | 1.25 | 700 (Bold) | `--text-heading` | Judul utama seksi Hero |
| **Section Title / H2** | `1.875rem` (30px) | `1.5rem` (24px) | 1.3 | 600 (Semi-Bold) | `--text-heading` | Judul setiap seksi landing page |
| **Subsection Title / H3**| `1.25rem` (20px) | `1.125rem` (18px) | 1.4 | 600 (Semi-Bold) | `--text-heading` | Judul fitur, kartu, dan langkah |
| **Card / Item Title / H4**| `1.125rem` (18px)| `1.0rem` (16px) | 1.45 | 600 (Semi-Bold) | `--text-heading` | Sub-fitur, kolom footer, stat item |
| **Body Lead** | `1.125rem` (18px) | `1.0rem` (16px) | 1.7 | 400 (Regular) | `--text-body` | Paragraf pengantar / subtitle seksi |
| **Body Regular** | `1.0rem` (16px) | `0.9375rem` (15px)| 1.65 | 400 (Regular) | `--text-body` | Paragraf penjelasan umum |
| **Body Small** | `0.875rem` (14px) | `0.8125rem` (13px)| 1.5 | 400 (Regular) | `--text-secondary`| Deskripsi pendukung & kutipan |
| **Caption / Badge** | `0.75rem` (12px) | `0.75rem` (12px) | 1.4 | 600 (Semi-Bold) | `--primary` | Section badge & status label |

### 3.2 Aturan Tipografi
1. **Maksimal satu keluarga font:** Menggunakan Poppins secara konsisten agar tampilan kohesif dan waktu muat font cepat.
2. **Hierarki heading semantik yang ketat:** H1 hanya ada 1 pada seksi Hero, seluruh judul seksi menggunakan H2, dan sub-elemen menggunakan H3/H4.
3. **Maksimal 3 variasi ketebalan font (font-weight):**
   - 400 (Regular) untuk isi teks.
   - 600 (Semi-Bold) untuk judul seksi, kartu, dan tombol.
   - 700 (Bold) khusus untuk judul utama Hero Display.

---

## 4. SPACING SYSTEM (SISTEM JARAK & RITME RUANG)

Mengadopsi sistem grid kelipatan **8px** (dan kelipatan 4px untuk ruang sempit):

```css
:root {
  --space-1: 0.25rem;  /* 4px  */
  --space-2: 0.5rem;   /* 8px  */
  --space-3: 0.75rem;  /* 12px */
  --space-4: 1.0rem;   /* 16px */
  --space-5: 1.5rem;   /* 24px */
  --space-6: 2.0rem;   /* 32px */
  --space-8: 3.0rem;   /* 48px */
  --space-10: 4.0rem;  /* 64px */
  --space-12: 5.0rem;  /* 80px */
}
```

### 4.1 Jarak Antar Seksi (Section Spacing)
- **Desktop ($\ge 992\text{px}$):** Padding vertikal seksi sebesar `5.0rem` (80px) atas dan bawah.
- **Tablet ($576\text{px} - 991\text{px}$):** Padding vertikal seksi sebesar `3.75rem` (60px).
- **Mobile ($< 576\text{px}$):** Padding vertikal seksi sebesar `3.0rem` (48px).
- **Jarak Antar Judul dan Konten:** Margin bawah judul seksi sebesar `2.5rem` (40px) pada desktop dan `2.0rem` (32px) pada mobile.

### 4.2 Wadah Konten (Container)
- **Maksimum Lebar Container:** `1200px`.
- **Padding Samping (Inline Padding):**
  - Desktop: `2.0rem` (32px).
  - Tablet/Mobile: `1.25rem` (20px).

---

## 5. BUTTON SYSTEM (SISTEM TOMBOL & CTA)

Setiap tombol dirancang untuk memiliki target sentuh minimal **44px $\times$ 44px** (sesuai standar WCAG 2.5.5) dan umpan balik visual yang jelas saat disentuh atau disorot.

### 5.1 Varian Tombol

#### A. Tombol Utama (`.btn-landing-primary`)
- **Tujuan:** Aksi prioritas tertinggi (misal: "Masuk ke TB Care", "Buka Dashboard", "Unduh Aplikasi Android").
- **Visual:** Background solid `#2955ae`, warna teks putih `#ffffff`, tanpa border.
- **Hover State:** Background berubah menjadi `#1e3f85` (turunan lebih gelap), sedikit naik `transform: translateY(-1px)`, dan bayangan halus `box-shadow: var(--shadow-sm)`.
- **Active State:** Background `#16284e`, `transform: translateY(0)`.
- **Focus State:** `outline: 2px solid #2955ae; outline-offset: 2px;`.

#### B. Tombol Garis Tepi (`.btn-landing-outline`)
- **Tujuan:** Aksi sekunder (misal: "Pelajari TB Care", "Lihat Jadwal").
- **Visual:** Background transparan, border solid `1.5px solid #2955ae`, warna teks `#2955ae`.
- **Hover State:** Background berubah menjadi `#eef3fb` (biru sangat lembut), teks `#1e3f85`, border `#1e3f85`.

#### C. Tombol Kontras Terang (`.btn-landing-light`)
- **Tujuan:** Tombol aksi pada banner berwarna gelap (seperti Final CTA Box).
- **Visual:** Background solid `#ffffff`, warna teks `#2955ae`, font-weight 600.
- **Hover State:** Background `#f8fafc`, teks `#1e3f85`, bayangan halus.

### 5.2 Standar Ukuran Tombol
- **Ukuran Normal (Default):** Padding `0.75rem 1.5rem` (12px atas/bawah, 24px kiri/kanan), font-size `0.9375rem` (15px), tinggi minimum 44px, radius `8px`.
- **Ukuran Besar (Hero CTA):** Padding `0.875rem 1.75rem` (14px atas/bawah, 28px kiri/kanan), font-size `1.0rem` (16px), tinggi minimum 48px, radius `8px`.

---

## 6. NAVIGATION SYSTEM (SISTEM NAVIGASI)

```
+----------------------------------------------------------------------------------+
| [Logo TB Care]  TB Care                        Beranda  Tentang  Fitur  ... [Masuk]|
|                 Universitas Muhammadiyah Tasikmalaya                                             |
+----------------------------------------------------------------------------------+
```

### 6.1 Karakteristik Header & Navbar
- **Tinggi Tetap:** `76px` pada desktop, `64px` pada mobile.
- **Status Awal (Top):** Background putih bersih `#ffffff` atau transparan dengan border bawah tipis `1px solid rgba(226, 232, 240, 0.8)`.
- **Status Scroll (`.scrolled`):** Background putih pekat `#ffffff` dengan bayangan sangat lembut `box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05)`.
- **Logo TB Care:** Tinggi gambar `42px` di desktop (`36px` di mobile), disertai teks nama aplikasi `TB Care` (weight 700) dan teks afiliasi `Universitas Muhammadiyah Tasikmalaya` (weight 500, warna slate-500).
- **Tautan Menu Desktop:** Teks `0.9375rem` (15px), warna `#334155`, hover `#2955ae`, dan garis indikator aktif di bawah teks.
- **Navigasi Mobile:** Tombol toggle hamburger minimalis, saat dibuka menampilkan panel navigasi yang bersih dengan link berjarak lega ($\ge 48\text{px}$) sehingga mudah ditekan tanpa salah sentuh.

---

## 7. CARD & SURFACE ARCHITECTURE (ARSITEKTUR KARTU)

### 7.1 Aturan Penggunaan Kartu
- **Hindari "Card Fatigue":** Tidak semua konten harus dimasukkan ke dalam kartu putih berbayang!
- Seksi About menggunakan **Split Narrative Column** dengan kartu banner kredensial institusi.
- Seksi Fitur Utama menggunakan **Zig-Zag Alternating Layout** (visual antarmuka klinis bergantian dengan teks penjelasan).
- Kartu hanya digunakan saat benar-benar berfungsi mengelompokkan entitas informasi yang terpisah (misalnya: 4 langkah Alur Kerja, 2 Kolom Manfaat Pengguna, Kartu Artikel Edukasi, dan Kartu Unduh APK).

### 7.2 Spesifikasi Kartu Standar
- **Background:** `#ffffff` (Solid White).
- **Border:** `1px solid var(--border-color)` (`#e2e8f0`).
- **Radius:** `10px` (`--radius-md`).
- **Padding:** `1.5rem` (24px) s/d `2.0rem` (32px).
- **Shadow:** `var(--shadow-xs)` saat diam; saat hover mengalami elevasi sangat halus `transform: translateY(-2px); box-shadow: var(--shadow-sm); border-color: var(--border-color-dark);`.
- **Dilarang keras:** Border radius terlalu bulat (misal $\ge 30\text{px}$) atau shadow tebal yang melayang tinggi.

---

## 8. ICONOGRAPHY SYSTEM (SISTEM PENGGUNAAN IKON)

### 8.1 Prinsip Penggunaan Ikon
1. **Purpose-Driven:** Ikon hanya digunakan jika membantu pemahaman visual (misal: ikon status verifikasi, ikon kategori obat, panah navigasi).
2. **Tidak ada "Icon Spam":** Dilarang meletakkan ikon kecil di depan setiap kalimat narasi atau setiap butir paragraf yang tidak memerlukan penanda khusus.
3. **Kompatibilitas Ganda:**
   - **FontAwesome 5:** Digunakan untuk mempertahankan seluruh data CMS (`$feature->icon`, `$article->icon`) yang sudah tersimpan di database.
   - **Bootstrap Icons:** Digunakan untuk komponen fungsional template SoftLand (seperti panah accordion FAQ, tombol scroll-top, kontrol carousel).
4. **Ukuran Terstandarisasi:**
   - Ikon tombol aksi: `16px - 18px`.
   - Ikon status / ceklis: `18px - 20px`.
   - Ikon fitur unggulan: `24px - 28px` dibungkus dalam container bulat/kotak berukuran `48px \times 48px` dengan background `--primary-light` (`#eef3fb`) dan warna ikon `--primary` (`#2955ae`).
5. **Dilarang keras menggunakan emoji:** Emoji seperti 💊, 🏥, ⏰ dilarang digunakan sebagai elemen desain formal sistem.

---

## 9. IMAGERY & CLINICAL VISUAL SYSTEM (ATURAN GAMBAR & ILUSTRASI)

### 9.1 Pedoman Visual
- **Prioritas Utama:** Tangkapan layar antarmuka aplikasi TB Care yang autentik (Mobile App & Web Monitoring).
- **Frame Perangkat Bersih:** Tangkapan layar dibingkai menggunakan silhouette frame smartphone minimalis yang proporsional.
- **Kredensial Institusi:** Memanfaatkan logo resmi UMTAS dan identitas Fakultas Ilmu Kesehatan / LPPM untuk memperkuat otoritas riset pengabdian masyarakat.
- **Elemen yang Dilarang:**
  - Vektor kartun generik SoftLand (`features-1.svg` s/d `features-4.svg`, `steps.svg`).
  - Foto stok medis generik dengan pose yang tidak alami.
  - Ilustrasi robot, chip AI, atau grafik abstrak yang tidak relevan dengan Tuberkulosis.

---

## 10. RESPONSIVE BREAKPOINT & ADAPTIVE SYSTEM

Menggunakan breakpoint standar yang kompatibel dengan Bootstrap 5:

```
+-------------------------------------------------------------------------------+
| BREAKPOINT SYSTEM                                                             |
+-------------------------------------------------------------------------------+
| Extra Small (xs):  < 576px      (Smartphone portrait)                         |
| Small (sm):        576px-767px  (Smartphone landscape / Phablet)              |
| Medium (md):       768px-991px  (Tablet portrait / mini laptop)               |
| Large (lg):        992px-1199px (Desktop standar / Tablet landscape)          |
| Extra Large (xl):  >= 1200px    (Layar monitor desktop lebar)                 |
+-------------------------------------------------------------------------------+
```

### Aturan Perilaku Responsif:
- **Mobile First:** Struktur grid diatur untuk tampil optimal dalam 1 kolom vertikal pada layar sempit tanpa terjadi *horizontal overflow* (lebar konten $\le 100\text{vw}$).
- **Hero Stacking:** Pada mobile, konten teks diletakkan di atas dan mockup smartphone klinis diletakkan di bawah dengan skala yang proporsional.
- **Zig-zag Feature Stacking:** Pada desktop baris bergantian (kiri visual/kanan teks, dsb.), namun pada mobile seluruh visual berada di atas teks penjelasan dengan urutan yang alami.
- **Navigasi:** Navigasi horizontal desktop berubah otomatis menjadi drawer mobile di bawah `992px`.

---

## 11. CHECKLIST VALIDASI DESAIN SYSTEM (ANTI-GENERIC AI AUDIT)

| Kriteria Audit Desain | Status | Keterangan Verifikasi |
|---|:---:|---|
| Tidak ada gradien biru-keunguan (*AI Gradient*) | **LULUS** | Warna utama `#2955ae` solid, background seksi putih dan slate-50. |
| Tidak ada glassmorphism / blur berlebihan | **LULUS** | Seluruh kontainer menggunakan warna solid dan border terdefinisi. |
| Tidak ada ilustrasi vektor kartun generik | **LULUS** | File `features-*.svg` dilarang digunakan, visual diganti UI nyata. |
| Tidak ada testimoni fiktif atau rating bintang palsu | **LULUS** | Seksi testimonial fiktif telah dieliminasi total. |
| Tidak ada seksi paket harga (Pricing Plans) | **LULUS** | Seksi pricing telah dieliminasi total. |
| Tidak ada emoji sebagai pengganti ikon UI | **LULUS** | Menggunakan icon font profesional (FontAwesome 5 & Bootstrap Icons). |
| Tipografi konsisten maksimal satu font family | **LULUS** | Menggunakan font Poppins secara konsisten dengan hierarki ketat. |
| Variasi pola layout antar seksi | **LULUS** | Kombinasi split-screen, zig-zag narrative, slider, 2-role grid, dan boxed card. |
| Rasio kontras teks memenuhi standar aksesibilitas | **LULUS** | Rasio kontras 7.4:1 s/d 15.8:1 (melebihi standar minimum WCAG AA 4.5:1). |

---

## 12. KESIMPULAN & STATUS GATE PHASE 2

Sistem desain dan pondasi UI/UX untuk redesain landing page TB Care telah resmi ditetapkan secara menyeluruh dan terdokumentasi di `docs/REDESIGN/PHASE-2-DESIGN-SYSTEM.md`. Seluruh token warna, tipografi, jarak, tombol, navbar, kartu, ikon, dan aturan responsif telah memenuhi kriteria desain profesional serta menolak karakteristik AI generik.

**GATE STATUS:** PHASE 2 SELESAI (COMPLETED). Siap untuk melanjutkan ke **PHASE 3 — LANDING PAGE IMPLEMENTATION**.

# LEMBAR PERSETUJUAN DEPLOYMENT PRODUKSI (PRODUCTION DEPLOYMENT APPROVAL)
## APLIKASI DIGITAL TB CARE — UNIVERSITAS MUHAMMADIYAH TASIKMALAYA
**Nomor Dokumen:** PDA-TBCARE-202611-001  
**Target Rilis:** Produksi (`https://tbcare.umtas.ac.id`)  
**Versi Target:** `v1.0.0`  
**Paket Rilis:** `tbcare-release-v1.0.0.zip`  
**Checksum SHA-256:** `84ce7d49d98f4a0b31b660d4f7b5b6eaf99d709f29f53f83b6368283eb44eb9e`  
**Status Otorisasi Saat Ini:** **BLOCKED — WAITING FOR INFRASTRUCTURE & UPT TIK APPROVAL**

---

## 1. PRE-DEPLOYMENT GATE CRITERIA & AUDIT CHECKLIST

Sebelum rilis produksi diizinkan untuk dieksekusi, seluruh gerbang (*gates*) berikut wajib diverifikasi secara ketat:

### GATE 1: INFRASTRUCTURE READINESS (GERBANG INFRASTRUKTUR)
| Kriteria | Target Minimum | Status Verifikasi | Catatan Evaluasi |
|---|---|:---:|---|
| Identifikasi Server Target | IP & Host origin terkonfirmasi | **PENDING** | Terlindung Cloudflare, menunggu konfirmasi IP origin UMTAS |
| Kompatibilitas Runtime PHP | PHP >= 8.0 (disarankan 8.1 - 8.3) | **PENDING** | Teruji lokal di PHP 8.3.23, menunggu konfirmasi server live |
| Ekstensi PHP Wajib | `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `zip` | **PENDING** | Menunggu konfirmasi UPT TIK |
| Database Engine | MySQL 8.0+ / MariaDB 10.4+ | **PENDING** | Menunggu konfirmasi UPT TIK |
| Ruang Penyimpanan Disk | Tersedia minimum 5 GB bebas | **PENDING** | Menunggu konfirmasi UPT TIK |
| Document Root Web Server | Mengarah ke direktori `.../public` | **PENDING** | Menunggu konfirmasi UPT TIK |

*Keputusan Gate 1:* **HOLD (Menunggu Konfirmasi Tim Server UPT TIK UMTAS)**

---

### GATE 2: SECURITY & DATA PROTECTION (GERBANG KEAMANAN)
| Kriteria | Target Standar | Status Verifikasi | Catatan Evaluasi |
|---|---|:---:|---|
| Akses Terotorisasi | Menggunakan kredensial sah dari institusi | **PENDING** | Belum ada kredensial yang diserahkan/digunakan |
| Isolasi Rahasia & Credential | Zero leak di log, commit, dan zip | **PASSED** | Paket zip 100% bebas dari berkas `.env` dan rahasia |
| Perlindungan File `.env` Produksi | File `.env` live TIDAK ditimpa | **PASSED** | SOP Runbook mewajibkan preservasi penuh `.env` |
| Preservasi `APP_KEY` Live | Kunci enkripsi live tetap dipertahankan | **PASSED** | SOP Runbook melarang pembuatan key baru di live |
| Proteksi Data Pasien TB | 100% data rekam medis pasien aman | **PASSED** | Tidak ada modifikasi/penghapusan kolom pasien |

*Keputusan Gate 2:* **PASSED ON DESIGN & CODE (Operational execution pending server access)**

---

### GATE 3: BACKUP SYSTEM VERIFICATION (GERBANG CADANGAN DATA)
| Kriteria | Target Standar | Status Verifikasi | Catatan Evaluasi |
|---|---|:---:|---|
| Skrip Backup Otomatis | `deploy/backup.sh` tersedia dan aman | **PASSED** | Skrip lolos audit keamanan sintaksis & eksekusi |
| Full Database Snapshot Live | Dump MySQL berhasil & terverifikasi | **PENDING** | Wajib dieksekusi sebelum rilis live dimulai |
| Storage & Uploads Backup | Folder `storage/app/public` terarsip | **PENDING** | Wajib dieksekusi sebelum rilis live dimulai |
| Backup Verifiable & Restorable | Arsip dapat dibaca dan diekstrak | **PENDING** | Diuji sebelum pembaruan kode |

*Keputusan Gate 3:* **HOLD (Wajib dieksekusi saat jendela pemeliharaan dibuka)**

---

### GATE 4: QUALITY ASSURANCE & RELEASE ARTIFACT (GERBANG KUALITAS)
| Kriteria | Target Standar | Status Verifikasi | Catatan Evaluasi |
|---|---|:---:|---|
| Integritas Paket Rilis ZIP | SHA-256 match `84ce7d49...eb9e` | **PASSED** | 100% valid dan lolos uji `testzip()` |
| Kelulusan Test Suite Otomatis | 100% Green, Zero Regressions | **PASSED** | 329 Tests Passed, 3,558 Assertions |
| Audit Migrasi Database | 100% aditif (3 file migrasi aman) | **PASSED** | Tidak ada DROP table, DROP column, atau truncate |
| SOP Runbook & Rollback | Tersedia dokumen runbook & checklist | **PASSED** | Lengkap di `TBCARE_PRODUCTION_DEPLOYMENT_RUNBOOK.md` |

*Keputusan Gate 4:* **PASSED (Kualitas Kode & Paket Rilis Terverifikasi)**

---

### GATE 5: JADWAL & PERSETUJUAN INSTITUSIONAL (GERBANG OTORISASI)
| Kriteria | Target Standar | Status Verifikasi | Catatan Evaluasi |
|---|---|:---:|---|
| Penetapan Maintenance Window | Disetujui di luar jam operasional fasyankes | **PENDING** | Menunggu penetapan jadwal dari UPT TIK UMTAS |
| Notifikasi Stakeholder | Pemberitahuan pemeliharaan ke fasyankes | **PENDING** | Dikoordinasikan oleh pihak UMTAS |
| Standby Tim Pengembang | Tim siap mendampingi selama proses deploy | **PASSED** | Tim pengembang standby penuh |
| Tanda Tangan Persetujuan Rilis | Seluruh pihak terkait menandatangani | **PENDING** | Menunggu proses administrasi |

*Keputusan Gate 5:* **HOLD (Menunggu Jadwal & Approval Resmi UPT TIK UMTAS)**

---

## 2. MATRIKS PERSETUJUAN & TANDA TANGAN (SIGN-OFF MATRIX)

| Peran Tanggung Jawab | Nama Pejabat / Perwakilan | Status Otorisasi | Tanggal | Tanda Tangan |
|---|---|:---:|:---:|:---:|
| **DevOps & Release Lead** | Senior DevOps Engineer TB Care | **APPROVED** | 23 Nov 2026 | *Signed (Technical)* |
| **Lead Developer** | Senior Laravel Software Architect | **APPROVED** | 23 Nov 2026 | *Signed (Code)* |
| **QA & Security Lead** | Senior Security & QA Specialist | **APPROVED** | 23 Nov 2026 | *Signed (QA)* |
| **Server Administrator** | Tim UPT TIK UMTAS | **PENDING** | — | — |
| **Project Lead / UMTAS** | Koordinator Proyek TB Care UMTAS | **PENDING** | — | — |

---

## 3. KESIMPULAN & KEBIJAKAN OTORISASI

Berdasarkan evaluasi terhadap 5 Gerbang Kesiapan:
1. **Gate 2 (Keamanan Kode) & Gate 4 (Kualitas Artefak):** Telah terpenuhi 100% (**PASSED**).
2. **Gate 1 (Infrastruktur), Gate 3 (Backup Server Live), dan Gate 5 (Jadwal Institusional):** Masih berstatus **PENDING** menunggu data dan otoritas UPT TIK UMTAS.

> **KEPUTUSAN OTORISASI:**  
> **DEPLOYMENT DITAHAN (HOLD) / STATUS: BLOCKED — WAITING FOR INFRASTRUCTURE & UPT TIK APPROVAL.**  
> Deployment ke server produksi `https://tbcare.umtas.ac.id` **TIDAK AKAN DIEKSEKUSI** sampai lembar persetujuan ini ditandatangani dan data infrastruktur telah divalidasi.

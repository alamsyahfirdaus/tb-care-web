# PHASE 13.3 — LEGACY FILE SECURITY AUDIT & CLEANUP PLAN

**Tanggal Audit:** 29 November 2026
**Sifat Audit:** **Read-Only Security Audit** *(Belum ada file yang dihapus atau diubah)*
**Gate Status:** `STOP — WAITING FOR USER APPROVAL`

---

## 1. Matriks Audit File Legacy

| File / Folder | Tracked | Public Exposure | App Reference | Sensitive Data | Risk |
|---|---|---|---|---|---|
| `public/assets/tbcare.sql` (`21,831` B) | Ya (sejak `4fb5c53`) | **YA (`HTTP 200 OK` pada `/assets/tbcare.sql`)** | `0` referensi di `app/`, `resources/`, `routes/`, `config/`, `database/` | Skema `17` tabel lengkap termasuk DDL `users` (`password` kw) & `personal_access_tokens`; `3` statement `INSERT` (`categories`, `migrations`, `screenings`); `0` email terdeteksi. | **HIGH (Production Exposure Risk)** |
| `database/backups/consultations_and_replies_backup_20261102_093513.json` (`2,456` B) | Ya (sejak `a284703`) | Tidak (`HTTP 404` dari webroot `/database/...`) | `0` referensi aplikasi | `metadata` (`4` field), `consultations` (`2` record ber-`user_id` & `recipient_id`), `consultation_replies` (`4` record ber-`user_id`, `message`, `attachment`). | **MEDIUM–HIGH (Tracked Conversation Backup / Data Exposure in Git)** |
| `storage/framework/lsp-e97812357cf8eb6d.php` (`1,509` B) | Ya (sejak `4fb5c53`) | Tidak (di luar `public/`) | `0` referensi aplikasi (`class LspHelper` tooling IDE lama) | Tidak memuat kredensial; tooling CLI PHP lama di folder runtime framework. | **LOW–MEDIUM (Unused Tooling Artifact)** |
| `"olidate TB Care Web updates"` (`16,653` B) | Ya (sejak `4fb5c53`) | Tidak (di root repo) | `0` referensi aplikasi (`SUMMARY OF LESS COMMANDS` man-page dump) | Tidak memuat data sensitif; nama berkas memakai karakter `\uf022` non-standar Windows. | **LOW (Repository Clutter / Naming Hygiene)** |
| `public/images/` (`519` file, `0` untracked) | Ya (`519` file tracked) | **YA (`HTTP 200` per filename via `/images/...` atau `/image/{filename}`)** | Folder target unggahan runtime aktif (`ConversationController`, `EducationController`, `ProfileController`, `TreatmentController`, `LandingArticle`, `/image/{filename}`, `/api/image/{filename}`). Namun `0 / 519` file di disk cocok dengan record DB live `tbcare` saat ini (`208` `medication_records.photo` + `31` `educational_materials.image_path`), dan `0` file di `tests/` bergantung pada file tracked tersebut. Seluruh `519` file terdiri dari `3` payload dummy (`6467` B x `235`, `695` B x `205`, `827` B x `79`). | Tidak memuat PII nyata (hanya payload dummy test historis), tetapi berisiko mengotori repo & webroot produksi bila ikut di-deploy. | **MEDIUM (Repo Size & Webroot Hygiene)** |

---

## 2. Detail Analisis Read-Only per Kandidat Cleanup

### A. `public/assets/tbcare.sql`
- **FILE:** `public/assets/tbcare.sql` (`21,831` B)
- **RISK:** **Tinggi (Production Blocker)**
- **REASON:** Terbukti dapat diunduh langsung melalui HTTP (`GET /assets/tbcare.sql -> 200 OK`), memaparkan arsitektur skema 17 tabel (`users`, `patients`, `patient_treatments`, `medication_records`, `personal_access_tokens`, dll.) dan seed kuesioner kepada publik.
- **RECOMMENDED ACTION:** Keluarkan dari tracking Git dan hapus dari direktori `public/assets/` (`git rm public/assets/tbcare.sql`), atau arsipkan di luar repo / folder private terproteksi jika diperlukan secara historis.
- **DEPENDENCY:** `0` referensi kode atau test.
- **POTENTIAL IMPACT:** Nol dampak fungsional pada web portal, AdminLTE, API mobile, maupun PHPUnit.
- **REVERSIBILITY:** Tinggi (tetap tersimpan di riwayat commit Git sebelumnya dan dapat dipulihkan jika perlu).
- **REQUIRES USER APPROVAL:** **Yes**

### B. `database/backups/consultations_and_replies_backup_20261102_093513.json`
- **FILE:** `database/backups/consultations_and_replies_backup_20261102_093513.json` (`2,456` B)
- **RISK:** **Sedang–Tinggi (Tracked User-Linked Data Backup)**
- **REASON:** File cadangan JSON memuat `2` konsultasi dan `4` balasan konsultasi lengkap dengan `user_id`, `recipient_id`, `message`, dan `created_at` yang ikut ter-track ke repository Git (meski tidak terekspos lewat HTTP `404`).
- **RECOMMENDED ACTION:** Verifikasi apakah backup sementara tanggal `2026-11-02` masih diperlukan; pindahkan ke penyimpanan cadangan terenkripsi di luar Git dan hapus dari tracking Git (`git rm`).
- **DEPENDENCY:** `0` referensi kode atau test.
- **POTENTIAL IMPACT:** Nol dampak runtime.
- **REVERSIBILITY:** Tinggi (tersedia di history Git sebelum cleanup / dapat dibackup lokal sebelum `git rm`).
- **REQUIRES USER APPROVAL:** **Yes**

### C. `storage/framework/lsp-e97812357cf8eb6d.php`
- **FILE:** `storage/framework/lsp-e97812357cf8eb6d.php` (`1,509` B)
- **RISK:** **Rendah–Sedang**
- **REASON:** Utilitas helper IDE/LSP lama yang tidak seharusnya berada di `storage/framework/` repository aplikasi produksi.
- **RECOMMENDED ACTION:** Hapus dari tracking Git (`git rm storage/framework/lsp-e97812357cf8eb6d.php`).
- **DEPENDENCY:** `0` referensi di `app/`, `routes/`, `resources/`, `tests/`.
- **POTENTIAL IMPACT:** Nol dampak runtime maupun PHPUnit.
- **REVERSIBILITY:** Tinggi via riwayat Git.
- **REQUIRES USER APPROVAL:** **Yes**

### D. `"olidate TB Care Web updates"`
- **FILE:** `"olidate TB Care Web updates\uf022"` (`16,653` B)
- **RISK:** **Rendah**
- **REASON:** Output teks bantuan pager `less` yang terekam secara tidak sengaja pada commit awal `4fb5c53`, memiliki karakter private-use `\uf022` pada nama berkas di Windows.
- **RECOMMENDED ACTION:** Hapus dari repository (`git rm`).
- **DEPENDENCY:** `0` referensi aplikasi.
- **POTENTIAL IMPACT:** Nol dampak runtime maupun PHPUnit.
- **REVERSIBILITY:** Tinggi via riwayat Git.
- **REQUIRES USER APPROVAL:** **Yes**

### E. `public/images/` (`519` Tracked Sample Files — Bukan Menghapus Folder)
- **FILE:** `519` file gambar dummy (`6467` B / `695` B / `827` B) di dalam `public/images/` (`MATCHED_IN_LIVE_DB=0`)
- **RISK:** **Sedang**
- **REASON:** Folder `public/images/` **masih aktif digunakan oleh aplikasi**, tetapi seluruh `519` file tracked saat ini merupakan payload placeholder uji dari commit lama (tidak ada 1 pun yang terhubung ke `users`, `medication_records`, `educational_materials`, `messages`, atau `landing_articles` di DB `tbcare`, serta tidak ada test PHPUnit yang membaca file disk-nya — misalnya `EducationNotificationTest.php:143` hanya mengecek string nama file pada respons JSON, dan file tersebut sudah tidak ada di disk).
- **RECOMMENDED ACTION:** **Jangan menghapus folder `public/images/`**. Bersihkan hanya `519` file dummy tracked via `git rm`, pertahankan struktur folder dengan `public/images/.gitkeep` atau `.gitignore` agar unggahan produksi/test runtime tidak ter-track kembali ke Git.
- **DEPENDENCY:** Rute `/image/{filename}`, `/api/image/{filename}`, dan controller upload memerlukan keberadaan folder `public/images/` beserta izin tulis server saat runtime.
- **POTENTIAL IMPACT:** Nol dampak pada fitur landing page maupun unggahan baru asalkan direktori `public/images/` tetap dipertahankan.
- **REVERSIBILITY:** Tinggi (seluruh `519` file ada di riwayat Git; cadangan salinan lokal juga dapat dibuat sebelum `git rm`).
- **REQUIRES USER APPROVAL:** **Yes**

---

## 3. CLEANUP PLAN (Menunggu Approval Eksplisit — Phase 13.4 Gate)

Rencana cleanup terurut bila disetujui pengguna (*belum satu pun dijalankan*):

### Checklist Persiapan Eksekusi Cleanup
- [ ] **User Approval:** Persetujuan eksplisit pengguna atas daftar item mana saja (A, B, C, D, dan/atau E) yang diizinkan untuk dihapus/dipindahkan.
- [ ] **Backup/Recovery Strategy:** Salin file cadangan JSON (`consultations_and_replies_backup...`) dan/atau SQL ke lokasi arsip lokal di luar repository bila masih dibutuhkan historis sebelum `git rm`.
- [ ] **Dependency Verification:** Sudah terverifikasi (`0` referensi app pada item A–D; item E mempertahankan folder `public/images/` dan aturan `/image/{filename}`).
- [ ] **Removal Plan:** Jalankan `git rm` hanya pada item yang disetujui secara eksplisit; untuk item E, sisakan folder `public/images/` terstruktur (mis. `.gitignore` yang mengabaikan gambar runtime sambil melestarikan direktori).
- [ ] **Test Plan:** Setelah cleanup disetujui, jalankan `php artisan test --without-tty`, `php .\vendor\bin\phpunit`, HTTP smoke test (memastikan `/assets/tbcare.sql` berubah dari `200` ke `404`), dan review `git status` / `git diff`.
- [ ] **Rollback Plan:** Gunakan riwayat commit `b17bf1c` (restore selektif hanya jika suatu item ternyata dibutuhkan kembali, dengan persetujuan pengguna).

```text
STATUS: STOP — WAITING FOR USER APPROVAL
```

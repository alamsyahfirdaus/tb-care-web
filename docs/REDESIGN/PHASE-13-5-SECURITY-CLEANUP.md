# PHASE 13.5 — PRIORITY SECURITY CLEANUP AUDIT & APPROVAL SCOPE

**Tanggal Audit:** 29 November 2026
**Status:** **PENDING USER EXPLICIT CLEANUP APPROVAL** *(Belum ada file yang dihapus pada Phase 13.5)*

---

## 1. Status Temuan Prioritas Tinggi (`public/assets/tbcare.sql`)

Verifikasi ulang kondisi aktual pada 29 November 2026:
- **Lokasi File:** `public/assets/tbcare.sql` (`21,831` byte, ter-track sejak commit awal `4fb5c53`).
- **Akses HTTP Aktual:** `GET http://127.0.0.1:8000/assets/tbcare.sql` masih mengembalikan **`HTTP 200 OK`**.
- **Referensi Aplikasi:** `0` referensi pada `app/`, `resources/`, `routes/`, `config/`, `database/`, maupun `tests/`.
- **Kandungan Berisiko:** Berisi DDL `17` tabel aplikasi lengkap (termasuk definisi tabel `users` dan `personal_access_tokens`) dan `3` statement `INSERT` (`categories`, `migrations`, `screenings`; `0` email terdeteksi).
- **Status Eksekusi:** Sesuai aturan Phase 13 Section 9 & Section 17 (*"Hapus file dari repository dan webroot setelah scope cleanup Phase 13 disetujui... Do not delete files outside approved cleanup scope"*), **penghapusan belum dijalankan** karena belum ada persetujuan eksplisit dari pengguna setelah Approval Gate Phase 13.3.

---

## 2. Scope Cleanup yang Diajukan untuk Persetujuan Pengguna

### Prioritas Utama (Rekomendasi Terpisah & Minimum Blast Radius)
- **Target Tunggal:** `public/assets/tbcare.sql`
- **Aksi:** `git rm public/assets/tbcare.sql` (menghapus dari webroot publik dan tracking Git; riwayat tetap tersimpan di Git atau dapat disalin dulu ke arsip luar webroot jika diperlukan).
- **Verifikasi Pasca-Cleanup yang Diharapkan:** `GET /assets/tbcare.sql` -> **`404 NOT FOUND`**.

### Item Legacy Sekunder (Tetap Memerlukan Approval Terpisah per Item)
1. **`database/backups/consultations_and_replies_backup_20261102_093513.json`** (`2,456` B, tracked `a284703`, `404` dari HTTP): Backup konsultasi ter-track di Git; direkomendasikan pindahkan ke arsip non-Git bila diperlukan lalu `git rm`.
2. **`storage/framework/lsp-e97812357cf8eb6d.php`** (`1,509` B, tracked `4fb5c53`, `0` referensi): Tooling LSP lama; direkomendasikan `git rm`.
3. **`"olidate TB Care Web updates"`** (`16,653` B, tracked `4fb5c53`, `0` referensi): Dump bantuan pager `less`; direkomendasikan `git rm`.
4. **`public/images/`** (`519` file placeholder dummy tracked, `0` referensi live DB `tbcare`, `0` dependency hardcoded PHPUnit): **Direktori TIDAK BOLEH dihapus** karena rute `/image/{filename}`, `/api/image/{filename}`, serta controller unggahan pasien/kader membutuhkannya di runtime; pembersihan `519` file dummy tracked (sambil menjaga folder lewat `.gitkeep`/`.gitignore`) menunggu persetujuan eksplisit pengguna.

---

## 3. Audit Kredensial & `.gitignore`

- `.env`, `storage/app/firebase/service-account.json`, dan `.vscode/sftp.json` terverifikasi berstatus **untracked & ignored** oleh `.gitignore`.
- Tidak ditemukan secret, password, API key, token, private key, file `.apk`, `.jks`, atau `.keystore` dalam working tree maupun diff perubahan.

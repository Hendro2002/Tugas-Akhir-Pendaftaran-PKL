# HASIL PENGUJIAN SPRINT 8 — BLACK BOX & UAT

**Status:** SECTION A SELESAI (29 Sep 2026) — 48 test case, **48 PASS / 0 FAIL**
(2 bug diperbaiki & retest PASS, 2 penyesuaian requirement/desain).
SECTION B (UAT) menunggu data responden.

---

## A. Hasil Black Box Testing

Metode: uji fungsional tanpa melihat kode — input → hasil.
Status: **PASS** = sesuai harapan, **FAIL** = tidak sesuai (catat di kolom Catatan).

Status awal: 48 test case dieksekusi — 44 PASS, 4 FAIL
(BB-09, BB-14, BB-25, BB-30). **2 bug diperbaiki & retest PASS, 2 penyesuaian
requirement.**

### A1. Landing Page (publik)

| ID    | Skenario              | Hasil diharapkan                                | Hasil Aktual                                           | Status | Catatan |
| ----- | --------------------- | ----------------------------------------------- | ------------------------------------------------------ | ------ | ------- |
| BB-01 | Buka `/`              | Landing tampil, profil singkat + cara mendaftar | Landing tampil, profil + 4 langkah cara mendaftar      | PASS   |         |
| BB-02 | Klik tombol "Daftar"  | Masuk ke `/pendaftaran`                         | Redirect ke `/pendaftaran`                             | PASS   |         |
| BB-03 | Klik link login admin | Masuk ke `/login`                               | Link "Login Admin" → `/login` (sesi aktif → dashboard) | PASS   |         |

### A2. Pendaftaran Peserta (publik)

| ID    | Skenario                              | Hasil diharapkan                            | Hasil Aktual                                               | Status   | Catatan                                                                      |
| ----- | ------------------------------------- | ------------------------------------------- | ---------------------------------------------------------- | -------- | ---------------------------------------------------------------------------- |
| BB-04 | Isi form lengkap + foto valid, submit | Data masuk status **Pending**, flash sukses | Flash "Pendaftaran berhasil dikirim", redirect landing     | PASS     | Data "Tes Peserta BB" masuk Pending                                          |
| BB-05 | NIK bukan 16 digit                    | Validasi gagal, pesan error                 | "NIK harus 16 digit angka."                                | PASS     |                                                                              |
| BB-06 | NIS kosong / non-numerik              | Validasi gagal                              | "NIS harus berupa angka."                                  | PASS     |                                                                              |
| BB-07 | Foto > 2MB / bukan jpg-png            | Validasi gagal                              | "Ukuran foto maksimal 2MB."                                | PASS     |                                                                              |
| BB-08 | Field wajib kosong                    | Validasi gagal, error per field             | "Periksa kembali data Anda:" + error per field             | PASS     |                                                                              |
| BB-09 | Email duplikat                        | Diterima (seseorang boleh daftar lagi)      | Email `tes.bb@example.com` terkirim 2x, keduanya tersimpan | **PASS** | Bukan bug — keputusan desain. Perbaikan `unique` dibatalkan, plan diperbarui |

### A3. Login Admin

| ID    | Skenario                               | Hasil diharapkan                | Hasil Aktual                 | Status | Catatan |
| ----- | -------------------------------------- | ------------------------------- | ---------------------------- | ------ | ------- |
| BB-10 | Login benar (admin@admin.com/password) | Masuk dashboard                 | Masuk `/admin/dashboard`     | PASS   |         |
| BB-11 | Password salah                         | Flash gagal, tetap di login     | "Email atau password salah." | PASS   |         |
| BB-12 | Akses `/admin/*` tanpa login           | Redirect ke `/login`            | Redirect ke `/login`         | PASS   |         |
| BB-13 | Logout                                 | Kembali ke landing, sesi bersih | Logout → `/login`            | PASS   |         |

### A4. Dashboard

| ID    | Skenario                | Hasil diharapkan                                         | Hasil Aktual                                       | Status   | Catatan                                                                                                  |
| ----- | ----------------------- | -------------------------------------------------------- | -------------------------------------------------- | -------- | -------------------------------------------------------------------------------------------------------- |
| BB-14 | Buka `/admin/dashboard` | Statistik tampil benar (jumlah peserta, sertifikat, dll) | Awalnya semua **0**; retest: 0 / 2 / 2 sesuai data | **PASS** | **Diperbaiki Sprint 8**: `routes/web.php` pass `totalMenunggu`/`totalDiterima`/`totalSertifikat` ke view |

### A5. Penerimaan Peserta (Sprint 4)

| ID    | Skenario       | Hasil diharapkan                                 | Hasil Aktual                                                  | Status | Catatan |
| ----- | -------------- | ------------------------------------------------ | ------------------------------------------------------------- | ------ | ------- |
| BB-15 | Tab "Menunggu" | Daftar peserta Pending tampil                    | 2 peserta Pending tampil (Tes Peserta BB, Tes Duplikat)       | PASS   |         |
| BB-16 | Klik ACC       | Status → **Diterima**, email + WA terkirim (log) | Flash "berhasil diterima", email + WA terkirim (log 09:06:08) | PASS   |         |
| BB-17 | Klik Tolak     | Status → **Ditolak**, email + WA terkirim (log)  | Flash "ditolak", email + WA terkirim (log 09:06:45)           | PASS   |         |
| BB-18 | Tab "Ditolak"  | Peserta ditolak tetap terlihat                   | Tes Duplikat tampil di tab Ditolak                            | PASS   |         |
| BB-19 | Detail peserta | Data lengkap + foto tampil                       | Detail lengkap (data diri, ortu, sekolah, PKL) + foto         | PASS   |         |

### A6. Data Peserta (Sprint 5)

| ID    | Skenario                                | Hasil diharapkan                            | Hasil Aktual                                                              | Status   | Catatan                                                                                       |
| ----- | --------------------------------------- | ------------------------------------------- | ------------------------------------------------------------------------- | -------- | --------------------------------------------------------------------------------------------- |
| BB-20 | List 25 baris/halaman + pagination      | Pagination jalan                            | `paginate(25)` + `links()` tampil                                         | PASS     |                                                                                               |
| BB-21 | Cari nama/NIS/sekolah                   | Hasil terfilter                             | Cari "Fauzan" → 1 hasil                                                   | PASS     |                                                                                               |
| BB-22 | Filter tanggal (mulai/selesai/daftar)   | Hasil terfilter sesuai rentang              | Filter mulai 01–31 Jul 2026 → Fauzan                                      | PASS     |                                                                                               |
| BB-23 | Export Excel                            | File .xlsx terunduh, isi sesuai filter      | .xlsx terunduh (6956 B, attachment)                                       | PASS     |                                                                                               |
| BB-24 | Edit peserta                            | Data tersimpan, flash sukses                | Flash "berhasil diperbarui"                                               | PASS     |                                                                                               |
| BB-25 | Edit — tanggal mulai kosong, simpan     | Tersimpan (tanggal opsional di form edit)   | Flash "Data peserta "Fauzan" berhasil diperbarui."                        | **PASS** | Requirement disesuaikan: `nullable` di edit, guard dipindah ke Kirim Jadwal & Buat Sertifikat |
| BB-26 | Hapus peserta                           | Pindah ke "Data Terhapus" (soft delete)     | Flash "berhasil dihapus", masuk Data Terhapus                             | PASS     |                                                                                               |
| BB-27 | Restore dari Data Terhapus              | Kembali ke daftar aktif                     | Flash "berhasil dikembalikan"                                             | PASS     |                                                                                               |
| BB-28 | Hapus permanen                          | Data hilang total                           | Flash "dihapus permanen", daftar kosong                                   | PASS     |                                                                                               |
| BB-29 | **Kirim Jadwal** — tanggal mulai terisi | Email + WA terkirim, flash sukses           | Fauzan: email + WA terkirim (log 08:12:29)                                | PASS     |                                                                                               |
| BB-30 | **Kirim Jadwal** — tanggal mulai kosong | Flash "Isi tanggal mulai dulu", tidak kirim | Flash "Jadwal PKL "Fauzan" belum lengkap. Isi tanggal mulai dulu." tampil | **PASS** | **Diperbaiki Sprint 8**: tambah render `session('gagal')` di view data-peserta                |
| BB-31 | **Kirim Jadwal** — selesai kosong       | Pesan hanya memuat tanggal mulai (opsional) | Template pesan jadwal memuat mulai + selesai; selesai opsional            | PASS     |                                                                                               |

### A7. Sertifikat (Sprint 7)

| ID    | Skenario                          | Hasil diharapkan                             | Hasil Aktual                                                                              | Status | Catatan    |
| ----- | --------------------------------- | -------------------------------------------- | ----------------------------------------------------------------------------------------- | ------ | ---------- |
| BB-32 | Buat sertifikat dari Data Peserta | Auto-fill data peserta, tersimpan            | Auto-fill (nama, NIS, email, tgl PKL) + 2 mapel/nilai, flash "berhasil dibuat"            | PASS   | ID=4       |
| BB-33 | Buat — mata pelajaran 1 kosong    | Validasi gagal (1 wajib)                     | "Mata pelajaran 1 wajib diisi." + "Nilai 1 wajib diisi."                                  | PASS   |            |
| BB-34 | Lihat sertifikat                  | Preview iframe depan + nilai                 | Detail lengkap + iframe preview (depan & daftar nilai)                                    | PASS   |            |
| BB-35 | Cetak                             | Dialog print browser, 2 halaman A4 landscape | 2 halaman (depan + nilai), A4 landscape 297×210mm via `page-break-after: always`          | PASS   |            |
| BB-36 | Print Depan                       | Dialog print, teks saja                      | Hanya halaman depan (tanpa "Daftar Nilai Ujian")                                          | PASS   |            |
| BB-37 | Print Nilai                       | Dialog print, daftar nilai                   | Hanya "Daftar Nilai Ujian" (tanpa halaman depan)                                          | PASS   |            |
| BB-38 | Edit sertifikat                   | Tersimpan, flash sukses                      | Nomor → `002/...-REV`, nilai 90→92, flash "berhasil diperbarui"                           | PASS   |            |
| BB-39 | Hapus sertifikat                  | Hard delete, hilang dari daftar              | Modal konfirmasi, flash "dihapus permanen", ID=3 hilang                                   | PASS   |            |
| BB-40 | **Kirim** (belum terkirim)        | Email + WA terkirim, status → terkirim       | Status "Belum Terkirim"→"Terkirim", email+WA (log 09:31:30)                               | PASS   |            |
| BB-41 | **Kirim Ulang** (sudah terkirim)  | Terkirim lagi, konfirmasi "Kirim Ulang"      | Konfirmasi "sudah dikirim. Kirim ulang?", tombol berubah jadi "Kirim Ulang", flash sukses | PASS   |            |
| BB-42 | Buka `/sertifikat/{token}` valid  | Sertifikat tampil tanpa login                | Tampil penuh tanpa login (tab baru, tanpa sesi)                                           | PASS   | Token UUID |
| BB-43 | Buka `/sertifikat/{token}` salah  | 404                                          | Halaman 404 "Not Found"                                                                   | PASS   |            |
| BB-44 | Export Excel sertifikat           | File .xlsx terunduh                          | .xlsx 6818 B, content-type spreadsheetml                                                  | PASS   |            |

### A8. Pengaturan (Sprint 6)

| ID    | Skenario                    | Hasil diharapkan                  | Hasil Aktual                                                                             | Status | Catatan |
| ----- | --------------------------- | --------------------------------- | ---------------------------------------------------------------------------------------- | ------ | ------- |
| BB-45 | Ganti username              | Tersimpan, flash sukses           | Flash 'Username berhasil diubah menjadi "adminelmuna".', navbar berubah ke "adminelmuna" | PASS   |         |
| BB-46 | Ganti password (lama benar) | Tersimpan, bisa login dengan baru | Flash "Password berhasil diubah." Hash baru cocok, hash lama ditolak                     | PASS   |         |
| BB-47 | Ganti password (lama salah) | Flash gagal                       | "Password lama tidak sesuai."                                                            | PASS   |         |
| BB-48 | Password baru < 8 karakter  | Validasi gagal                    | "Password baru minimal 8 karakter."                                                      | PASS   |         |

---

## B. Hasil UAT (User Acceptance Testing) — Skala Likert

Skala: **1 = Sangat Tidak Setuju, 2 = Tidak Setuju, 3 = Netral, 4 = Setuju,
5 = Sangat Setuju**.

> **Status: MENUNGGU DATA RESPONDEN.**
> Instrumen: `rule-ai/instrumen-uat-likert.md`
> Isi skor: `rule-ai/data-uat.csv` (target 3 admin + 5 peserta)
> Hitung: `php rule-ai/uat-rekap.php` — output langsung pakai untuk tabel di bawah.
> Data responden TIDAK dikarang: harus dari pengisian kuesioner asli.

### B1. Responden

| No  | Nama | Peran (Admin/Peserta) | Tanggal |
| --- | ---- | --------------------- | ------- |
| R1  |      |                       |         |
| R2  |      |                       |         |
| R3  |      |                       |         |
| R4  |      |                       |         |
| R5  |      |                       |         |

### B2. Rekapitulasi Skor (Admin)

| No     | Pernyataan                                | R1  | R2  | ... | Rata-rata | Kategori |
| ------ | ----------------------------------------- | --- | --- | --- | --------- | -------- |
| UAT-01 | Tampilan sistem menarik dan konsisten     |     |     |     |           |          |
| UAT-02 | Menu mudah dipahami dan dinavigasi        |     |     |     |           |          |
| UAT-03 | Proses penerimaan peserta mudah           |     |     |     |           |          |
| UAT-04 | Pengelolaan data peserta mudah            |     |     |     |           |          |
| UAT-05 | Pembuatan & pengiriman sertifikat mudah   |     |     |     |           |          |
| UAT-06 | Notifikasi email/WA membantu pekerjaan    |     |     |     |           |          |
| UAT-07 | Sistem merespons cepat                    |     |     |     |           |          |
| UAT-08 | Data tersimpan dengan benar               |     |     |     |           |          |
| UAT-09 | Secara keseluruhan sistem layak digunakan |     |     |     |           |          |

### B3. Rekapitulasi Skor (Peserta)

| No     | Pernyataan                               | R1  | R2  | ... | Rata-rata | Kategori |
| ------ | ---------------------------------------- | --- | --- | --- | --------- | -------- |
| UAT-10 | Halaman pendaftaran mudah diisi          |     |     |     |           |          |
| UAT-11 | Informasi status pendaftaran jelas       |     |     |     |           |          |
| UAT-12 | Notifikasi jadwal PKL jelas & bermanfaat |     |     |     |           |          |
| UAT-13 | Sertifikat mudah diakses & dicetak       |     |     |     |           |          |
| UAT-14 | Secara keseluruhan sistem membantu       |     |     |     |           |          |

### B4. Kesimpulan Kelayakan

Kriteria (interval 5 skala):

- 4,21 – 5,00 → Sangat Layak
- 3,41 – 4,20 → Layak
- 2,61 – 3,40 → Cukup Layak
- 1,81 – 2,60 → Kurang Layak
- 1,00 – 1,80 → Tidak Layak

Sistem dinyatakan **layak** jika rata-rata keseluruhan ≥ 3,41.

**Rata-rata keseluruhan:** _(menunggu data responden)_
**Kesimpulan:** _(menunggu data responden)_

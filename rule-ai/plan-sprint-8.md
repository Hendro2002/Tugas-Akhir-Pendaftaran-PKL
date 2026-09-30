# PLAN SPRINT 8 — PENGUJIAN SISTEM

**Status:** DIMULAI (29 Sep 2026)

Tujuan: memastikan seluruh fitur Sprint 1–7 berjalan sesuai spesifikasi
(Black Box) dan diterima pengguna (UAT Likert), lalu perbaiki bug yang
ditemukan.

---

## A. Black Box Testing

Metode: uji fungsional tanpa melihat kode — input → hasil. Setiap test case
dicatat: ID, modul, skenario, input, hasil yang diharapkan, hasil aktual,
status (PASS/FAIL).

### A1. Landing Page (publik)

| ID    | Skenario              | Hasil diharapkan                                |
| ----- | --------------------- | ----------------------------------------------- |
| BB-01 | Buka `/`              | Landing tampil, profil singkat + cara mendaftar |
| BB-02 | Klik tombol "Daftar"  | Masuk ke `/pendaftaran`                         |
| BB-03 | Klik link login admin | Masuk ke `/login`                               |

### A2. Pendaftaran Peserta (publik)

| ID    | Skenario                              | Hasil diharapkan                            |
| ----- | ------------------------------------- | ------------------------------------------- |
| BB-04 | Isi form lengkap + foto valid, submit | Data masuk status **Pending**, flash sukses |
| BB-05 | NIK bukan 16 digit                    | Validasi gagal, pesan error                 |
| BB-06 | NIS kosong / non-numerik              | Validasi gagal                              |
| BB-07 | Foto > 2MB / bukan jpg-png            | Validasi gagal                              |
| BB-08 | Field wajib kosong                    | Validasi gagal, error per field             |
| BB-09 | Email duplikat                        | **Diterima** (seseorang boleh daftar lagi)  |

### A3. Login Admin

| ID    | Skenario                               | Hasil diharapkan                |
| ----- | -------------------------------------- | ------------------------------- |
| BB-10 | Login benar (admin@admin.com/password) | Masuk dashboard                 |
| BB-11 | Password salah                         | Flash gagal, tetap di login     |
| BB-12 | Akses `/admin/*` tanpa login           | Redirect ke `/login`            |
| BB-13 | Logout                                 | Kembali ke landing, sesi bersih |

### A4. Dashboard

| ID    | Skenario                | Hasil diharapkan                                         |
| ----- | ----------------------- | -------------------------------------------------------- |
| BB-14 | Buka `/admin/dashboard` | Statistik tampil benar (jumlah peserta, sertifikat, dll) |

### A5. Penerimaan Peserta (Sprint 4)

| ID    | Skenario       | Hasil diharapkan                                 |
| ----- | -------------- | ------------------------------------------------ |
| BB-15 | Tab "Menunggu" | Daftar peserta Pending tampil                    |
| BB-16 | Klik ACC       | Status → **Diterima**, email + WA terkirim (log) |
| BB-17 | Klik Tolak     | Status → **Ditolak**, email + WA terkirim (log)  |
| BB-18 | Tab "Ditolak"  | Peserta ditolak tetap terlihat                   |
| BB-19 | Detail peserta | Data lengkap + foto tampil                       |

### A6. Data Peserta (Sprint 5)

| ID    | Skenario                                | Hasil diharapkan                            |
| ----- | --------------------------------------- | ------------------------------------------- |
| BB-20 | List 25 baris/halaman + pagination      | Pagination jalan                            |
| BB-21 | Cari nama/NIS/sekolah                   | Hasil terfilter                             |
| BB-22 | Filter tanggal (mulai/selesai/daftar)   | Hasil terfilter sesuai rentang              |
| BB-23 | Export Excel                            | File .xlsx terunduh, isi sesuai filter      |
| BB-24 | Edit peserta                            | Data tersimpan, flash sukses                |
| BB-25 | Edit — tanggal mulai kosong, simpan     | **Tersimpan** (tanggal opsional di edit)    |
| BB-26 | Hapus peserta                           | Pindah ke "Data Terhapus" (soft delete)     |
| BB-27 | Restore dari Data Terhapus              | Kembali ke daftar aktif                     |
| BB-28 | Hapus permanen                          | Data hilang total                           |
| BB-29 | **Kirim Jadwal** — tanggal mulai terisi | Email + WA terkirim, flash sukses           |
| BB-30 | **Kirim Jadwal** — tanggal mulai kosong | Flash "Isi tanggal mulai dulu", tidak kirim |
| BB-31 | **Kirim Jadwal** — selesai kosong       | Tetap terkirim (tanggal selesai opsional)   |

### A7. Sertifikat (Sprint 7)

| ID    | Skenario                          | Hasil diharapkan                             |
| ----- | --------------------------------- | -------------------------------------------- |
| BB-32 | Buat sertifikat dari Data Peserta | Auto-fill data peserta, tersimpan            |
| BB-33 | Buat — mata pelajaran 1 kosong    | Validasi gagal (1 wajib)                     |
| BB-34 | Lihat sertifikat                  | Preview iframe depan + nilai                 |
| BB-35 | Cetak                             | Dialog print browser, 2 halaman A4 landscape |
| BB-36 | Print Depan                       | Dialog print, teks saja                      |
| BB-37 | Print Nilai                       | Dialog print, daftar nilai                   |
| BB-38 | Edit sertifikat                   | Tersimpan, flash sukses                      |
| BB-39 | Hapus sertifikat                  | Hard delete, hilang dari daftar              |
| BB-40 | **Kirim** (belum terkirim)        | Email + WA terkirim, status → terkirim       |
| BB-41 | **Kirim Ulang** (sudah terkirim)  | Terkirim lagi, konfirmasi "Kirim Ulang"      |
| BB-42 | Buka `/sertifikat/{token}` valid  | Sertifikat tampil tanpa login                |
| BB-43 | Buka `/sertifikat/{token}` salah  | 404                                          |
| BB-44 | Export Excel sertifikat           | File .xlsx terunduh                          |

### A8. Pengaturan (Sprint 6)

| ID    | Skenario                             | Hasil diharapkan                  |
| ----- | ------------------------------------ | --------------------------------- |
| BB-45 | Ganti username                       | Tersimpan, flash sukses           |
| BB-46 | Ganti password (password lama benar) | Tersimpan, bisa login dengan baru |
| BB-47 | Ganti password (lama salah)          | Flash gagal                       |
| BB-48 | Password baru < 8 karakter           | Validasi gagal                    |

---

## B. UAT (User Acceptance Testing) — Skala Likert

Kuesioner 5 skala: **1 = Sangat Tidak Setuju, 2 = Tidak Setuju, 3 = Netral,
4 = Setuju, 5 = Sangat Setuju**.

Responden: admin Elmuna (1–2 orang) + peserta PKL (3–5 orang).

### B1. Aspek yang dinilai (admin)

| No     | Pernyataan                                 | Aspek     |
| ------ | ------------------------------------------ | --------- |
| UAT-01 | Tampilan sistem menarik dan konsisten      | Tampilan  |
| UAT-02 | Menu mudah dipahami dan dinavigasi         | Kemudahan |
| UAT-03 | Proses penerimaan peserta mudah dilakukan  | Kemudahan |
| UAT-04 | Pengelolaan data peserta mudah             | Kemudahan |
| UAT-05 | Pembuatan & pengiriman sertifikat mudah    | Kemudahan |
| UAT-06 | Notifikasi email/WA membantu pekerjaan     | Manfaat   |
| UAT-07 | Sistem merespons cepat                     | Kinerja   |
| UAT-08 | Data tersimpan dengan benar (tidak hilang) | Keandalan |
| UAT-09 | Secara keseluruhan sistem layak digunakan  | Kepuasan  |

### B2. Aspek yang dinilai (peserta)

| No     | Pernyataan                               | Aspek     |
| ------ | ---------------------------------------- | --------- |
| UAT-10 | Halaman pendaftaran mudah diisi          | Kemudahan |
| UAT-11 | Informasi status pendaftaran jelas       | Manfaat   |
| UAT-12 | Notifikasi jadwal PKL jelas & bermanfaat | Manfaat   |
| UAT-13 | Sertifikat mudah diakses & dicetak       | Manfaat   |
| UAT-14 | Secara keseluruhan sistem membantu       | Kepuasan  |

### B3. Analisis hasil

- Hitung rata-rata skor per pernyataan & per aspek.
- Kriteria kelayakan (interval 5 skala, rentang 1–5):
    - 4,21 – 5,00 → Sangat Layak
    - 3,41 – 4,20 → Layak
    - 2,61 – 3,40 → Cukup Layak
    - 1,81 – 2,60 → Kurang Layak
    - 1,00 – 1,80 → Tidak Layak
- Sistem dinyatakan layak jika rata-rata ≥ 3,41 (Layak).

---

## C. Hasil Pengujian

- Hasil Black Box & UAT dicatat di file terpisah:
  `rule-ai/hasil-pengujian-sprint-8.md` (tabel PASS/FAIL + rekapitulasi
  Likert + kesimpulan kelayakan).
- Perbaikan bug & deliverable final dikerjakan setelah pengujian selesai.

# HASIL PENGERJAAN SPRINT — SIM PKL ELMUNA

Dokumen ini merangkum hasil pengerjaan setiap sprint beserta daftar file yang
dibuat dan diubah. Mengacu pada rencana 8 sprint pada BAB 3 (rule-ai.md).

**Status terakhir diperbarui:** 30 September 2026
**Sprint tercapai:** Sprint 1 – Sprint 10
**Catatan:** Section B (UAT) Sprint 8 masih menunggu data responden.

---

## Sprint 1 — Analisis Kebutuhan & Perancangan

**Bagian SDLC Scrum:** Planning + Analysis + Design (perancangan database & struktur proyek).

### Hasil

- Struktur database final dibuat: `users`, `tb_peserta_pkl`, `tb_sertifikat_pkl`.
- Tabel `tb_sertifikat_pkl` dibuat **tanpa relasi/FK** ke `tb_peserta_pkl`
  (snapshot data, sesuai rule-ai.md).
- Model Eloquent + routing dasar (group publik & group admin dengan middleware `auth`).
- Seeder admin untuk development.

### File dibuat

| File                                                                       | Keterangan                                                            |
| -------------------------------------------------------------------------- | --------------------------------------------------------------------- |
| `database/migrations/0001_01_01_000000_create_users_table.php`             | Tabel `users` (login admin)                                           |
| `database/migrations/2025_01_01_000001_create_tb_peserta_pkl_table.php`    | Tabel `tb_peserta_pkl` (soft delete aktif)                            |
| `database/migrations/2025_01_01_000002_create_tb_sertifikat_pkl_table.php` | Tabel `tb_sertifikat_pkl` (hard delete, tanpa `deleted_at`)           |
| `app/Models/PesertaPkl.php`                                                | Model peserta (`SoftDeletes`, PK `id_peserta_pkl`)                    |
| `app/Models/SertifikatPkl.php`                                             | Model sertifikat                                                      |
| `database/seeders/AdminSeeder.php`                                         | Admin: username `admin`, email `admin@admin.com`, password `password` |
| `routes/web.php`                                                           | Route group publik & admin                                            |

---

## Sprint 2 — Autentikasi Admin

**Bagian SDLC Scrum:** Implementation + Testing.

### Hasil

- Login **manual tanpa package auth** (Breeze/Jetstream/Fortify), memakai
  `Auth::attempt()` bawaan Laravel.
- Middleware `auth` melindungi seluruh route admin, `guest` untuk halaman login.
- Logout + regenerate session (cegah session fixation).
- Halaman login sesuai tema warna 70-20-10.

### File dibuat

| File                                        | Keterangan                            |
| ------------------------------------------- | ------------------------------------- |
| `app/Http/Controllers/AuthController.php`   | `showLogin()`, `login()`, `logout()`  |
| `app/Http/Requests/LoginRequest.php`        | Validasi email + password             |
| `resources/views/auth/login.blade.php`      | Halaman login admin                   |
| `resources/views/layouts/admin.blade.php`   | Layout dashboard (navbar, tema warna) |
| `resources/views/admin/dashboard.blade.php` | Dashboard admin                       |

### Catatan

- Kartu statistik di dashboard masih angka `0` (placeholder) — penyempurnaan menyusul.

---

## Sprint 3 — Pendaftaran Online Peserta PKL

**Bagian SDLC Scrum:** Design (form) + Implementation + Testing.

### Hasil

- Landing page (profil singkat + cara mendaftar) dan halaman pendaftaran.
- Form pendaftaran **18 field + upload foto**, tanpa CAPTCHA, tanpa field tanggal PKL
  (tanggal PKL diisi admin di Sprint 5).
- Validasi memakai Form Request: NIK 16 digit, NIS numerik maks 20 karakter,
  foto jpg/png maks 2MB.
- Foto disimpan di `storage/app/private/foto_peserta` (tidak publicly accessible);
  diakses lewat `FotoController` yang diproteksi login admin.
- Data tersimpan dengan `status_pendaftaran = pending`.

### File dibuat

| File                                             | Keterangan                            |
| ------------------------------------------------ | ------------------------------------- |
| `app/Http/Controllers/HomeController.php`        | Landing page                          |
| `app/Http/Controllers/PendaftaranController.php` | `create()`, `store()`                 |
| `app/Http/Controllers/FotoController.php`        | Sajikan foto peserta (proteksi login) |
| `app/Http/Requests/PendaftaranRequest.php`       | Validasi seluruh field pendaftaran    |
| `resources/views/landing.blade.php`              | Landing page                          |
| `resources/views/pendaftaran/create.blade.php`   | Form pendaftaran                      |

---

## Sprint 4 — Validasi & Seleksi Peserta

**Bagian SDLC Scrum:** Implementation + Testing.

### Hasil

- Modul **Penerimaan Peserta PKL** dengan 2 tab:
    - **Menunggu** — daftar peserta berstatus `pending`; admin lihat detail, ACC, atau Tolak.
    - **Ditolak** — arsip read-only peserta berstatus `ditolak`.
- Aksi ACC → `status_pendaftaran = diterima`; Tolak → `status_pendaftaran = ditolak`.
- Peserta yang sudah diproses tidak bisa diproses ganda (ada pengecekan status).
- Pagination 25 data per halaman.

### File dibuat

| File                                                   | Keterangan                                 |
| ------------------------------------------------------ | ------------------------------------------ |
| `app/Http/Controllers/PenerimaanPesertaController.php` | `index()`, `show()`, `terima()`, `tolak()` |
| `resources/views/admin/penerimaan/index.blade.php`     | Halaman + tab Menunggu/Ditolak             |
| `resources/views/admin/penerimaan/show.blade.php`      | Detail peserta                             |

---

## Sprint 5 — Pengelolaan Data Peserta & Ekspor

**Bagian SDLC Scrum:** Implementation + Testing.

### Hasil

- Modul **Data Peserta PKL** — hanya menampilkan peserta berstatus `diterima`.
- Admin mengisi `tanggal_mulai_pkl` & `tanggal_selesai_pkl` di form edit.
- Transisi `status_pkl` (`belum_mulai` / `berlangsung` / `selesai`) diubah manual
  oleh admin lewat dropdown.
- Tombol per baris: **Edit**, **Buat Sertifikat** (sementara disabled — aktif di Sprint 7),
  **Hapus** (soft delete), **Restore**.
- Halaman arsip **Data Terhapus** dengan tombol Restore dan Hapus Permanen
  (sekalian hapus file foto dari storage).
- Pencarian (nama / NIS / asal sekolah) + filter tanggal (pilih kolom tanggal,
  rentang dari–sampai).
- **Export Excel** memakai PhpSpreadsheet, mengikuti filter & pencarian yang aktif.
- Foto peserta ditampilkan di modul ini (lewat `FotoController`).
- Pagination 25 data per halaman.

### File dibuat

| File                                                    | Keterangan                                                                                             |
| ------------------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| `app/Http/Controllers/DataPesertaController.php`        | `index()`, `edit()`, `update()`, `destroy()`, `terhapus()`, `restore()`, `hapusPermanen()`, `export()` |
| `app/Http/Requests/PesertaPklUpdateRequest.php`         | Validasi data peserta saat edit                                                                        |
| `resources/views/admin/data-peserta/index.blade.php`    | Tabel + filter + export                                                                                |
| `resources/views/admin/data-peserta/edit.blade.php`     | Form edit (termasuk tanggal PKL & status PKL)                                                          |
| `resources/views/admin/data-peserta/terhapus.blade.php` | Arsip data terhapus                                                                                    |

### Catatan

- Tombol **Buat Sertifikat** masih berupa placeholder `disabled` — baru diaktifkan
  di Sprint 7 karena modul Pembuatan Sertifikat belum ada.

---

## Sprint 6 — Notifikasi Email/WhatsApp & Pengaturan Aplikasi

**Bagian SDLC Scrum:** Implementation + Testing (sudah diuji kirim email & WhatsApp sungguhan).

### Hasil

- **Notifikasi otomatis** saat admin ACC atau Tolak peserta:
    - Alur: `PenerimaanPesertaController` → Event `StatusPendaftaranBerubah`
      → Listener → Job `KirimNotifikasiPeserta` di **queue `database`**
      (tidak memblokir proses admin).
    - **Email**: 2 Mailable + template (`diterima` / `ditolak`), tema warna 70-20-10.
    - **WhatsApp (Fonnte)**: request langsung `Http::post()` ke
      `https://api.fonnte.com/send` — tanpa library/abstraction layer tambahan,
      header `Authorization: <token>`, body `target` + `message`.
    - **Normalisasi nomor WA** otomatis: `08xx` / `8xx` / `+628xx` → `628xxx`.
    - Pengiriman email & WA masing-masing dibungkus try-catch + log, jadi kalau
      satu gagal tidak menggagalkan yang lain.
- **Modul Pengaturan Aplikasi**:
    - Ganti **username** admin.
    - Ganti **password** admin — wajib input password lama (dicek dengan `Hash::check`),
      password baru minimal 8 karakter, tidak boleh sama dengan password lama,
      dan ada konfirmasi password.
    - **Email admin read-only** (tidak bisa diubah, sesuai rule-ai.md).

### File dibuat

| File                                               | Keterangan                                        |
| -------------------------------------------------- | ------------------------------------------------- |
| `app/Mail/PesertaDiterima.php`                     | Mailable email diterima                           |
| `app/Mail/PesertaDitolak.php`                      | Mailable email ditolak                            |
| `resources/views/emails/diterima.blade.php`        | Template email diterima                           |
| `resources/views/emails/ditolak.blade.php`         | Template email ditolak                            |
| `app/Events/StatusPendaftaranBerubah.php`          | Event perubahan status pendaftaran                |
| `app/Listeners/KirimNotifikasiListener.php`        | Listener → dispatch Job ke queue                  |
| `app/Jobs/KirimNotifikasiPeserta.php`              | Job kirim Email + WhatsApp + log                  |
| `app/Providers/EventServiceProvider.php`           | Pemetaan event → listener                         |
| `app/Http/Controllers/PengaturanController.php`    | `index()`, `updateUsername()`, `updatePassword()` |
| `app/Http/Requests/UbahUsernameRequest.php`        | Validasi username                                 |
| `app/Http/Requests/UbahPasswordRequest.php`        | Validasi password + cek password lama             |
| `resources/views/admin/pengaturan/index.blade.php` | Halaman Pengaturan Aplikasi                       |

### File diubah

| File                                                   | Perubahan                                                                                               |
| ------------------------------------------------------ | ------------------------------------------------------------------------------------------------------- |
| `.env`                                                 | Perbaik typo `MAIL_HOST` (`mtp.gmail.com` → `smtp.gmail.com`); `MAIL_FROM_NAME` jadi `"SIM PKL Elmuna"` |
| `config/services.php`                                  | Tambah blok `fonnte` (`token` + `url`)                                                                  |
| `bootstrap/providers.php`                              | Daftarkan `EventServiceProvider`                                                                        |
| `routes/web.php`                                       | Route closure `/admin/pengaturan` diganti controller (`GET index`, `PUT username`, `PUT password`)      |
| `app/Http/Controllers/PenerimaanPesertaController.php` | `terima()` & `tolak()` dispatch `StatusPendaftaranBerubah`                                              |

### Hasil Pengujian

- ✅ Email diterima & ditolak terkirim ke `qyzell25@gmail.com` (SMTP Gmail berfungsi).
- ✅ API Fonnte merespons `200`, `status: true`, quota 1000 (sisa 999).
- ✅ Bug notifikasi ganda teratasi (lihat catatan di bawah).

### Catatan Queue (Sinkron)

Awalnya notifikasi memakai queue `database` (butuh `php artisan queue:listen`
berjalan terus). Karena aplikasi akan dideploy ke **shared hosting** — yang
umumnya tidak mengizinkan proses daemon seperti `queue:listen` — maka
`QUEUE_CONNECTION` diubah ke `sync`.

Dampaknya: Job `KirimNotifikasiPeserta` dijalankan **langsung** saat admin klik
ACC/Tolak (tidak masuk antrian). Admin menunggu sekitar 2–5 detik (durasi kirim
email + WhatsApp) sebelum halaman selesai reload. Ini aman untuk skala skripsi
karena jumlah peserta sedikit.

Struktur Event → Listener → Job tetap dipertahankan, jadi kalau nanti aplikasi
dipindah ke VPS (yang mendukung Supervisor), cukup ubah `QUEUE_CONNECTION`
kembali ke `database` tanpa mengubah kode.

### Catatan Perbaikan Bug: Notifikasi Terkirim 2 Kali

**Gejala:** Saat admin klik ACC/Tolak, WhatsApp dan email terkirim **dua kali**.

**Penyebab:** `App\Providers\EventServiceProvider` didaftarkan manual di
`bootstrap/providers.php`, padahal Laravel 11+ juga melakukan **auto-discovery**
terhadap semua class di `app/Listeners` (mendeteksi method `handle()`). Akibatnya
listener `KirimNotifikasiListener` terdaftar **dua kali** (sekali dari `$listen`
manual, sekali dari auto-discovery), sehingga Job `KirimNotifikasiPeserta`
dijalankan dua kali.

**Solusi:** Hapus `App\Providers\EventServiceProvider` dari
`bootstrap/providers.php` dan andalkan auto-discovery Laravel. File
`app/Providers/EventServiceProvider.php` tetap ada (tidak dipakai), karena
`app/Listeners/KirimNotifikasiListener::handle()` sudah otomatis dikenali.

**Verifikasi:** Setelah perbaikan, 1 event → tepat 1 email + 1 WhatsApp (cek
`storage/logs/laravel.log`).

---

## Sprint 7 — Pembuatan & Pengiriman Sertifikat

**Status:** SELESAI. Notifikasi Jadwal PKL **SELESAI** (tombol manual).

### Hasil

- Modul **Pembuatan Sertifikat** selesai. Sertifikat baru hanya bisa dibuat lewat
  tombol **Buat Sertifikat** di Data Peserta PKL (tidak ada tombol "Tambah").
- Field auto-fill read-only dari data peserta: nama, tempat_lahir, tanggal_lahir,
  nis, asal_sekolah, email, telepon, tanggal_mulai_pkl, tanggal_selesai_pkl.
- Field manual: `nomor_sertifikat`, `tanggal_terbit`, `mata_pelajaran1`–5 &
  `hasil1`–5 (1 wajib, 2–5 opsional). Keterangan nilai terisi otomatis.
- **3 tombol cetak** per sertifikat (sesuai spesifikasi), semuanya memakai
  `window.print()` (dicetak lewat dialog print browser, bukan download PDF):
    - **Cetak** → halaman HTML **2 halaman A4 landscape** (depan + daftar nilai),
      halaman depan memakai background `public/img/sertifikat.webp`.
    - **Print Depan** → halaman HTML `window.print()`, hanya teks saja (kertas
      fisik sudah didesain, jadi tidak perlu background/foto).
    - **Print Nilai** → halaman HTML `window.print()` untuk halaman daftar nilai.
- **Halaman Lihat (show)** memuat **preview iframe** seluruh sertifikat (depan
    - background + daftar nilai) sebelum dicetak.
- Tombol per baris: Lihat, Edit, Hapus (**hard delete**), Cetak, Print Depan,
  Print Nilai, **Kirim**.
- **Tombol Kirim** (29 Sep) — kirim link download bertoken via **Email +
  WhatsApp** (Fonnte), lalu update `tanggal_kirim` & `status_kirim` jadi
  `terkirim`. Tombol tampil di semua baris: **Kirim** (oranye solid) saat
  `belum_terkirim`, **Kirim Ulang** (warna sama) saat `terkirim` — bisa
  dikirim ulang (resend), konfirmasi menyesuaikan status.
- **Halaman publik sertifikat** — peserta membuka link
  `/sertifikat/{token}` (tanpa login) → lihat sertifikat (depan + nilai)
    - tombol Cetak. Token salah → 404.
- **Tombol Kirim Jadwal** (29 Sep) — kirim notifikasi jadwal PKL (tanggal
  mulai & selesai) via **Email + WhatsApp** secara **manual** per baris di
  Data Peserta. Tidak otomatis saat edit, supaya tidak mengirim berulang
  kali. Guard: **tanggal mulai wajib terisi** (tanggal selesai opsional —
  kadang ada perpanjangan PKL), kalau belum → flash gagal.
- Export Excel data sertifikat (filter tanggal + search).
- **Sertifikat = snapshot** — data peserta disalin ke `tb_sertifikat_pkl`, tidak
  ada FK ke `tb_peserta_pkl` (sesuai rule-ai.md).

### Catatan teknis

- **Alur cetak mengikuti pola repo referensi UMNU**: tombol cetak membuka
  halaman HTML lalu memanggil `window.print()`, bukan generate PDF. Background
  sertifikat memakai `background-image: url(asset('img/sertifikat.webp'))` +
  `-webkit-print-color-adjust: exact` di `@media print`.
- **Revisi 25 Sep**: `cetak-print.blade.php` dirombak mengikuti template
  referensi UMNU — Bootstrap lokal (`/bootstrap-5.1.3-dist/`), class
  `.background-custom` (297×210mm), kolom foto peserta (3×4cm), QR code
  (`public/img/qr.webp`), tanda tangan MUHDORI. Halaman 2 (daftar nilai)
  ditambahkan dengan `page-break-after: always` di halaman 1.
- **Field disesuaikan dengan model**: `no_sertifikat` → `nomor_sertifikat`,
  `program` dihapus (model tidak punya kolom itu), `mapel1`/`nilai1` →
  `mata_pelajaran1`/`hasil1`. Icon `icon1.png` → `icon1.webp` (file aslinya webp).
- **Print guard**: halaman cetak hanya auto `window.print()` saat dibuka langsung
  (`window.self === window.top`). Saat dibuka sebagai iframe preview di halaman
  Lihat (`?preview=1`), auto-print dimatikan agar tidak menumpuk dialog print.
- **Halaman depan cetak memakai background `sertifikat.webp`**; Print Depan tetap
  polos karena kertas fisik sudah didesain.
- **Tanda tangan di-hardcode**: `public/img/tanda_tangan.webp` (MUHDORI) di
  halaman depan, `public/img/tanda_tangan-2.webp` (SITI SUGIHATI) di halaman nilai.
- **Field `hasil` tetap string** di database, tapi divalidasi `numeric`.
- **Konversi nilai**: ≥86 Memuaskan, 75–85 Baik, 65–74 Cukup, 55–64 Kurang,
  lainnya Tidak Lulus.
- **Bug `date::format()` di get_errors adalah false positive** — runtime aman.

### File dibuat

| File                                                     | Keterangan                                                                                                                |
| -------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| `app/Http/Controllers/SertifikatPklController.php`       | index, create, store, show, edit, update, destroy, cetak, cetakPrintDepan, cetakNilai, kirim, publik, publikCetak, export |
| `app/Http/Requests/SertifikatRequest.php`                | Validasi + pesan Bahasa Indonesia                                                                                         |
| `app/Mail/SertifikatTerkirim.php`                        | Mailable email berisi link download sertifikat                                                                            |
| `app/Mail/JadwalPklDitentukanMail.php`                   | Mailable email berisi jadwal PKL (mulai & selesai)                                                                        |
| `resources/views/emails/sertifikat-terkirim.blade.php`   | Template email sertifikat terkirim (tema 70-20-10)                                                                        |
| `resources/views/emails/jadwal-pkl.blade.php`            | Template email jadwal PKL (tema 70-20-10)                                                                                 |
| `resources/views/sertifikat/publik.blade.php`            | Halaman publik sertifikat bertoken (iframe + tombol cetak)                                                                |
| `resources/views/admin/sertifikat/index.blade.php`       | Daftar sertifikat + filter + Export Excel                                                                                 |
| `resources/views/admin/sertifikat/create.blade.php`      | Form buat sertifikat (auto-fill peserta)                                                                                  |
| `resources/views/admin/sertifikat/show.blade.php`        | Detail sertifikat                                                                                                         |
| `resources/views/admin/sertifikat/edit.blade.php`        | Form edit sertifikat                                                                                                      |
| `resources/views/admin/sertifikat/cetak-print.blade.php` | HTML 2 halaman (depan + nilai) untuk `window.print()`                                                                     |
| `resources/views/admin/sertifikat/_nilai.blade.php`      | Partial daftar nilai (dipakai cetak print & print nilai)                                                                  |
| `resources/views/admin/sertifikat/print-depan.blade.php` | HTML untuk `window.print()` halaman depan                                                                                 |
| `resources/views/admin/sertifikat/print-nilai.blade.php` | HTML untuk `window.print()` halaman nilai                                                                                 |
| `public/img/sertifikat.webp`                             | Background sertifikat (halaman depan cetak)                                                                               |
| `public/img/qr.webp`                                     | QR code (halaman depan cetak)                                                                                             |
| `public/img/icon1.webp`                                  | Favicon aplikasi                                                                                                          |
| `public/img/tanda_tangan.webp`                           | Tanda tangan MUHDORI (halaman depan)                                                                                      |
| `public/img/tanda_tangan-2.webp`                         | Tanda tangan SITI SUGIHATI (halaman nilai)                                                                                |

### File diubah

| File                                                 | Keterangan                                                   |
| ---------------------------------------------------- | ------------------------------------------------------------ |
| `routes/web.php`                                     | 13 route sertifikat (11 admin + 2 publik)                    |
| `resources/views/admin/data-peserta/index.blade.php` | Tombol Buat Sertifikat per baris                             |
| `resources/views/admin/sertifikat/index.blade.php`   | Tombol Kirim / Kirim Ulang per baris (warna sama, teks beda) |

### File dihapus

| File                                               | Keterangan                                                                    |
| -------------------------------------------------- | ----------------------------------------------------------------------------- |
| `resources/views/admin/sertifikat/cetak.blade.php` | Template PDF lama, tak terpakai setelah `cetak()` berubah ke `window.print()` |

### Pengujian (23 Sep 2026)

- Buat sertifikat dari Data Peserta → sukses, muncul di index.
- **Cetak** → halaman HTML 2 halaman A4 landscape, background `sertifikat.webp`
  tampil di halaman depan, tanda tangan tampil, `window.print()` ada, toolbar
  "Cetak Halaman Ini" ada.
- **Preview di halaman Lihat** → iframe memuat halaman cetak lengkap (depan +
  background + daftar nilai), auto-print tidak ikut aktif di iframe.
- **Print Depan** → 200 OK, `window.print()` ada.
- **Print Nilai** → 200 OK, `window.print()` ada.
- **Export Excel** → `application/vnd.openxmlformats…`, `file` = Microsoft Excel 2007+.
- **Show** → 200 OK, data sesuai.
- **Edit + Simpan** → sukses, perubahan tersimpan, redirect ke index.
- **Hapus (modal, hard delete)** → sukses, data hilang dari index.

### Pengujian Revisi (25 Sep 2026)

- **Cetak** (template UMNU) → halaman depan + background `sertifikat.webp` +
  QR + foto + tanda tangan MUHDORI, halaman 2 daftar nilai (5 mapel + keterangan
    - tanda tangan SITI SUGIHATI), nol 404.
- **Preview di halaman Lihat** → iframe memuat halaman cetak lengkap (depan +
  background + nilai), auto-print tidak aktif di iframe, nol 404.

### Pengujian Tombol Kirim (29 Sep 2026)

- **Kirim** → flash sukses, status jadi **Terkirim**, `tanggal_kirim` terisi.
- **Kirim Ulang** (sertifikat sudah terkirim) → dialog konfirmasi
  "sudah dikirim. Kirim ulang?", flash sukses, status tetap Terkirim,
  `tanggal_kirim` ter-update.
- **Email** terkirim ke `fauzan.xmm2@gmail.com` (log `Email sertifikat terkirim`).
- **WhatsApp** terkirim ke `6281802026412` (nomor ternormalisasi dari
  `081802026412`, log `WhatsApp sertifikat terkirim`).
- **Halaman publik** `/sertifikat/{token}` → tampil sertifikat lengkap (depan +
  nilai) via iframe, tombol Cetak ada, auto-print tidak aktif di iframe.
- **Token salah** → 404.

### Pengujian Kirim Jadwal (29 Sep 2026)

- **Kirim Jadwal** (tanggal mulai terisi) → flash sukses, email + WA terkirim
  (log `Notifikasi jadwal email terkirim` & `Notifikasi jadwal WhatsApp terkirim`).
- **Guard** — tanggal mulai kosong → flash gagal, tidak ada pengiriman.
- **Tanggal selesai opsional** — kalau kosong, pesan hanya memuat tanggal mulai
  (perpanjangan PKL).

---

## Sprint 8 — Pengujian Sistem

**Status:** BLACK BOX SELESAI — UAT MENUNGGU DATA RESPONDEN (29 Sep 2026)

Detail lengkap: `rule-ai/hasil-pengujian-sprint-8.md`.
Pembahasan tiap bug (penyebab, analisis, cara perbaiki):
`rule-ai/hasil-perbaikan-bug-sprint-8.md`.

### Black Box Testing — 48 test case, 48 PASS / 0 FAIL

| Modul           | ID        | Hasil                             |
| --------------- | --------- | --------------------------------- |
| A1 Landing Page | BB-01..03 | 3 PASS                            |
| A2 Pendaftaran  | BB-04..09 | 6 PASS (BB-09 = keputusan desain) |
| A3 Login        | BB-10..13 | 4 PASS                            |
| A4 Dashboard    | BB-14     | 1 PASS (diperbaiki Sprint 8)      |
| A5 Penerimaan   | BB-15..19 | 5 PASS                            |
| A6 Data Peserta | BB-20..31 | 12 PASS (BB-25, BB-30 diperbaiki) |
| A7 Sertifikat   | BB-32..44 | 13 PASS                           |
| A8 Pengaturan   | BB-45..48 | 4 PASS                            |

### Temuan & tindak lanjut

1. **BB-14** — dashboard menampilkan angka placeholder `0`.
   **Bug.** Fix: `routes/web.php` mengirim `totalMenunggu`/`totalDiterima`/
   `totalSertifikat` ke view. Retest: 0 / 2 / 2 sesuai data.
2. **BB-30** — flash `gagal` (guard "Kirim Jadwal") tidak pernah dirender.
   **Bug.** Fix: tambah blok `@if (session('gagal'))` di
   `data-peserta/index.blade.php`. Retest: flash tampil sebagai `alert-warning`.
3. **BB-09** — NIK/email duplikat saat pendaftaran. **Bukan bug.** Peserta boleh
   mendaftar ulang (PKL ulang di tahun berikutnya, atau PKL kedua di instansi
   berbeda), dan sistem ini bukan sistem verifikasi identitas. Perbaikan
   `unique` yang sempat dibuat **dibatalkan**; migration di-rollback lalu dihapus.
4. **BB-25** — tanggal PKL kosong di form edit. **Penyesuaian requirement.**
   Validasi di form edit dihapus (`nullable`); kewajiban diisi dipindahkan ke
   titik aksi **Kirim Jadwal** (sudah ada) dan **Buat Sertifikat** (guard baru di
   `SertifikatPklController::create()`).

### UAT (Likert) — belum ada data

- Instrumen siap: `rule-ai/instrumen-uat-likert.md` (14 pernyataan).
- Isi skor: `rule-ai/data-uat.csv`.
- Rekap otomatis: `php rule-ai/uat-rekap.php`.
- Skor **tidak dikarang** — menunggu pengisian responden (3 admin + 5 peserta).

### Deliverable

- 2 dokumen baru di `rule-ai/` (hasil pengujian + instrumen UAT).
- 4 file sumber diperbaiki.
- `phpunit` OK (2 tests).

---

## Sprint 9 — Tombol Expand (SELESAI)

**Status:** SELESAI (30 Sep 2026).
**Sumber:** masukan client (Elmuna) + jawaban kuesioner.
**Kuesioner & jawaban lengkap:** `rule-ai/pertanyaan-client-sprint-9.md`

### Keputusan desain final

Client awalnya memilih panel samping (A3), lalu setelah melihat hasilnya
memutuskan **expand tabel**: tombol toggle yang menampilkan seluruh kolom
atau sebagian kolom. Panel samping (offcanvas) dibatalkan.

### Hasil

- **Tombol toggle** di kanan atas tabel: "☰ Tampilkan Semua Data" ↔
  "☰ Tampilkan Sebagian Data". Berlaku ke seluruh baris sekaligus.
- Kolom ringkas yang sekarang tampil tetap. Saat expand, **seluruh kolom
  yang tersisa** dimunculkan (class `col-extra d-none`, di-toggle dengan
  `classList.toggle('d-none')`).
- Berlaku di **4 tabel admin**: Data Peserta, Data Terhapus, Penerimaan
  Peserta, dan Sertifikat.
- Semua baris terbuka bersamaan (satu toggle per halaman).
- Perubahan UI (warna, layout, tipografi) tetap ditunda ke sprint berikutnya.

### File diubah

| File                                                        | Keterangan                  |
| ----------------------------------------------------------- | --------------------------- |
| `resources/views/admin/data-peserta/index.blade.php`        | 15 kolom ekstra + toggle JS |
| `resources/views/admin/data-peserta/terhapus.blade.php`     | 16 kolom ekstra + toggle JS |
| `resources/views/admin/penerimaan/index.blade.php`          | 13 kolom ekstra + toggle JS |
| `resources/views/admin/sertifikat/index.blade.php`          | 18 kolom ekstra + toggle JS |
| `resources/views/admin/partials/panel-peserta.blade.php`    | Dihapus (tidak terpakai)    |
| `resources/views/admin/partials/panel-sertifikat.blade.php` | Dihapus (tidak terpakai)    |

### Catatan

- Kolom ekstra per tabel berbeda sesuai model: `tb_peserta_pkl` (NIK, JK,
  TTL, Agama, Alamat, Kecamatan, Kabupaten, Kode Pos, Telepon, Email,
  Ayah, Ibu, Jurusan, Status Pendaftaran), `tb_sertifikat_pkl` (TTL, Email,
  Telepon, Tanggal PKL, Mata Pelajaran 1-5 + Hasil 1-5, Tanggal Kirim,
  Token).
- Diuji di browser: toggle 2 arah bekerja di Data Peserta & Sertifikat,
  0 error JavaScript. Halaman Penerimaan & Terhapus kosong (belum ada data)
  tapi tombol & struktur kolom sudah benar.
- Modal hapus/konfirmasi di tiap halaman tetap utuh.

### Di luar lingkup sprint ini

Perubahan UI (warna, layout, tipografi, density tabel) — masuk sprint
berikutnya sesuai prioritas client.

---

## Sprint 10 — Logo, Favicon, dan Poles Tampilan Admin

**Status:** SELESAI.
**Sumber:** permintaan client — pasang logo dan ikon aplikasi.

### Hasil

- **Logo resmi Elmuna** (`public/img/elmuna2.webp`, 1299×264 RGBA) dipasang di
  navbar **Admin** (`layouts/admin.blade.php`, navbar navy) dan navbar **white**
  di halaman publik: `landing.blade.php` dan `pendaftaran/create.blade.php`.
  Dipakai layout flex `logo + teks` (`SIM PKL<br>Elmuna`) — logo hanya berisi
  wordmark "Elmuna Kebumen", jadi teks di sebelahnya menyuplai nama produk "SIM PKL"
  sekaligus menjadi label aksesibel.
- **Rasio logo dijaga lewat `height` + `width: auto`** (bukan width tetap),
  karena rasio aslinya 4.92:1 — rasio 4.92:1 (sangat lebar).
- **Kontras logo diverifikasi** di kedua latar navbar (navy `#123B63` dan
  putih) sebelum dipasang — wordmark emas + garis navy terbaca di keduanya.
- **`public/favicon.ico` diperbaiki** — sebelumnya **0 byte (rusak)**,
  sekarang digenerate ulang dari `public/img/icon1.webp` (225×225) dengan 4
  resolusi: 16×16, 32×32, 48×48, 64×64 (21498 byte, "MS Windows icon
  resource - 4 icons").
  **Background transparan** — alpha channel dipertahankan apa adanya (tidak
  di-flatten), sudah dikonfirmasi `icon1.webp` sumbernya memang RGBA dengan
  alpha 0 di sudut. Semua ukuran ico hasil generate juga alpha 0 di sudut,
  jadi tidak ada kotak putih di tab browser gelap/terang.
- **Audit aset gambar** — semua aset di `public/img/` sudah transparan:
  `icon1.webp`, `elmuna2.webp`, `tanda_tangan.webp`, `tanda_tangan-2.webp`,
  dan `favicon.ico`. Hanya `qr.webp` dan `sertifikat.webp` yang RGB opaque —
  memang benar (keduanya butuh latar putih/kertas).
- **Favicon dipasang di semua halaman web**: layout admin, landing,
  pendaftaran, login, 3 halaman cetak sertifikat, dan halaman publik
  sertifikat. Format standar: `rel="icon"` → `icon1.webp` (utama, WebP
  modern) + `rel="alternate icon" sizes="any"` → `favicon.ico` (fallback
  browser lama).
- **MIME type salah diperbaiki** di 4 view yang sebelumnya menandai file
  `.webp` sebagai `type="image/x-icon"` (cetak-print, print-depan,
  print-nilai, sertifikat/publik).
- `welcome.blade.php` (stub default Laravel) **tidak diberi favicon** — file
  tidak dirujuk route mana pun.

### File diubah

| File                                                     | Perubahan                                                                 |
| -------------------------------------------------------- | ------------------------------------------------------------------------- |
| `public/favicon.ico`                                     | 0 byte → 21498 byte, 4 ukuran (16/32/48/64 px), alpha transparan          |
| `resources/views/layouts/admin.blade.php`                | 2 favicon link + logo di navbar navy + CSS `.brand-logo` / `.brand-text`  |
| `resources/views/landing.blade.php`                      | 2 favicon link + logo di navbar white + CSS `.brand-logo` / `.brand-text` |
| `resources/views/pendaftaran/create.blade.php`           | 2 favicon link + logo di navbar white + CSS `.brand-logo` / `.brand-text` |
| `resources/views/auth/login.blade.php`                   | 2 favicon link (logo sudah ada sebelumnya)                                |
| `resources/views/admin/sertifikat/cetak-print.blade.php` | `type="image/x-icon"` → `type="image/webp"` + fallback ico                |
| `resources/views/admin/sertifikat/print-depan.blade.php` | `type="image/x-icon"` → `type="image/webp"` + fallback ico                |
| `resources/views/admin/sertifikat/print-nilai.blade.php` | `type="image/x-icon"` → `type="image/webp"` + fallback ico                |
| `resources/views/sertifikat/publik.blade.php`            | `type="image/x-icon"` → `type="image/webp"` + fallback ico                |

### Pengujian

- `/` → logo tampil proporsional di navbar white, favicon termuat.
- `/pendaftaran` → sama, navbar white, logo + "SIM PKL Elmuna".
- `/login` → logo di card navy gradient, kontras baik.
- `/admin/dashboard` & `/admin/data-peserta` → logo di navbar navy, kontras
  baik, menu dan tombol expand Sprint 9 tetap utuh.
- Cek DOM: `naturalWidth/Height` = 1299×264, `clientWidth/Height` = 187×38 →
  rasio render 4.92 identik dengan file asli (tidak teregang).

### Tambahan — Navbar Admin dipindah ke Sidebar

Permintaan client berikutnya: **"pindah navbar jadi sidebar"** (meneruskan
butir layout B2 yang tadinya ditunda).

- **Desktop (≥992px)** — `<aside class="sidebar sidebar-fixed d-none d-lg-flex">`
  positioned `fixed` di kiri, lebar 300px (`--sidebar-w`), gradien navy,
  brand di atas, 5 menu, footer (user + Logout) menempel bawah.
- **Mobile (<992px)** — sidebar fixed `display:none`, muncul topbar navy
  bertombol hamburger yang membuka `<div class="offcanvas" id="sidebarMobile">`
  dengan lebar 300px. Konten `.content-wrapper` jadi `margin-left: 0`.
- **Kelas `.offcanvas` dan sidebar fixed sengaja dipisah jadi dua elemen.**
  Percobaan awal memakai satu elemen untuk dua fungsi gagal: Bootstrap
  `.offcanvas` mengunci `width: var(--bs-offcanvas-width)` (400px) plus
  `visibility:hidden` + `transform:translateX(-100%)`, sehingga override
  CSS tidak bisa menkidsi sidebar fixed. Pemisahan elemen menghapus
  seluruh kelas `!important`.
- **Logo di sidebar dikecilkan ke `height: 30px`** (±148px lebar) dan
  `--sidebar-w` dinaikkan ke 300px — pada 260px teks brand "SIM PKL Elmuna"
  ikut terpotong. Rasio logo tetap terjaga (`width: auto`).
- Penanda menu aktif tetap bekerja di sub-rute (pakai `request()->is('admin/...*')`).

**Verifikasi:** `/admin/dashboard`, `/admin/penerimaan-peserta`,
`/admin/data-peserta`, `/admin/data-peserta/terhapus`, `/admin/data-peserta/3/edit`,
`/admin/sertifikat`, `/admin/sertifikat/buat/3`, `/admin/pengaturan` — semua
HTTP 200, sidebar 300px di semua halaman. Mobile 375px: topbar tampil, drawer
buka/tutup benar, `body` scroll lock dilepas. `php artisan test` → 2 passed.
Hanya `layouts/admin.blade.php` yang berubah.

### Tambahan — Poles Tampilan Admin

Permintaan client berikutnya: **"perbaiki semua tampilan agar lebih bagus"**
(meneruskan butir warna B1 dan layout B2). Fokus pada konsistensi visual,
bukan menambah fitur.

#### File diubah

Commit `sprint 10: poles tampilan admin` — 21 file, +1022 / −354 baris.

| File                                                     | +/- | Perubahan                                                                 |
| -------------------------------------------------------- | --- | ------------------------------------------------------------------------- |
| `resources/views/layouts/admin.blade.php`                | +425/−61 | Sidebar fixed (desktop) + offcanvas (mobile) + design system CSS baru        |
| `resources/views/pendaftaran/create.blade.php`           | +171/−86 | Navbar white dengan logo, form dirapikan                                      |
| `resources/views/admin/dashboard.blade.php`              | +52/−11 | Kartu statistik `.stat-card`, kartu Pintasan baru                            |
| `resources/views/admin/sertifikat/index.blade.php`       | +36/−38 | Sel aksi 7 tombol → 1 baris, tombol brand, `.nowrap`/`.clip`                 |
| `resources/views/admin/sertifikat/show.blade.php`        | +32/−33 | Tombol Cetak + badge "Baik" → kelas brand, tabel nilai `.nowrap`              |
| `resources/views/admin/data-peserta/index.blade.php`     | +31/−30 | `.aksi`, `.nowrap`, `.clip`, `badge-navy`                                     |
| `resources/views/landing.blade.php`                      | +19/−2  | Navbar white dengan logo + favicon                                            |
| `resources/views/admin/penerimaan/index.blade.php`       | +18/−17 | `.aksi`, `.nowrap`, `.clip`, tombol brand                                     |
| `resources/views/admin/sertifikat/create.blade.php`      | +17/−17 | `card-soft`, `form-label-brand`, `modal-header-brand`                        |
| `resources/views/admin/sertifikat/edit.blade.php`        | +17/−17 | `card-soft`, `form-label-brand`, `modal-header-brand`                        |
| `resources/views/admin/data-peserta/terhapus.blade.php`  | +16/−15 | `.aksi`, `.nowrap`, `.clip`, tombol soft                                     |
| `resources/views/admin/penerimaan/show.blade.php`        | +10/−10 | `card-soft`, `modal-header-brand`                                             |
| `resources/views/admin/pengaturan/index.blade.php`       | +7/−7   | `card-soft` + `page-title`                                                   |
| `resources/views/admin/data-peserta/edit.blade.php`      | +5/−5   | `card-soft`, `form-label-brand`                                              |
| `public/favicon.ico`                                     | biner  | 0 byte (rusak) → 21498 byte, 4 ukuran, alpha transparan                       |
| `resources/views/auth/login.blade.php`                   | +2     | Favicon link                                                                |
| `resources/views/admin/sertifikat/cetak-print.blade.php` | +2/−1   | MIME `image/x-icon` → `image/webp` + fallback ico                             |
| `resources/views/admin/sertifikat/print-depan.blade.php` | +2/−1   | MIME `image/x-icon` → `image/webp` + fallback ico                             |
| `resources/views/admin/sertifikat/print-nilai.blade.php` | +2/−1   | MIME `image/x-icon` → `image/webp` + fallback ico                             |
| `resources/views/sertifikat/publik.blade.php`            | +2/−1   | MIME `image/x-icon` → `image/webp` + fallback ico                             |
| `rule-ai/hasil-sprint.md`                               | +175   | Dokumentasi Sprint 10                                                        |

> Catatan: `layouts/admin.blade.php` membesar 425 baris sebagian karena
> **sidebar menggantikan navbar** — sidebar desktop dan offcanvas mobile berdiri
> sendiri sebagai dua elemen (lihat bagian "Tambahan — Navbar Admin
> dipindah ke Sidebar" di atas). Sisa pertambahan = design system CSS.

#### Yang diubah

**`layouts/admin.blade.php`** (satu file, diwarisi 11 view admin):

- Latar `body` putih → `#F4F6FA` supaya kartu putih menONTOK.
- Kartu → `card-soft` (tanpa border, radius 14px, shadow halus).
- Judul/subjudul halaman → `page-title` (navy tebal) + `page-sub`.
- Label form → `form-label-brand`.
- Tombol brand: `btn-navy`, `btn-orange`, `btn-outline-navy`,
  `btn-soft-success`, `btn-soft-danger` (tombol merah/oranye solid terlalu
  keras untuk dipakai bertumpuk di setiap baris tabel).
- Header modal → `modal-header-brand` (navy).
- Badge navy → `badge-navy`.
- Tabel: header uppercase `letter-spacing` di atas `#F7F9FC`, padding sel
  `8.8px 12px`, tanpa border bawah di baris terakhir.
- Utilitas tabel: `.nowrap` (tidak wrap), `.clip` (ellipsis + `title`),
  `.aksi` (sel aksi satu baris + tombol kecil).
- Kartu statistik: `.stat-card` (garis atas navy), `.stat-label`, `.stat-value`.
- Pintasan: `.shortcut`, `.shortcut-bar`, `.shortcut-judul`, `.shortcut-ket`.

**Tabel di 4 halaman** — semua sel aksi kini satu baris:

| Halaman                 | Tinggi baris sebelum → sesudah |
| ----------------------- | ------------------------------ |
| `sertifikat/index`      | 270px → 46px                   |
| `data-peserta/index`    | 313px aksi → 1 baris           |
| `data-peserta/terhapus` | ditambahkan `.aksi`            |
| `penerimaan/index`      | ditambahkan `.aksi`            |

**`admin/dashboard.blade.php`** — 3 kartu statistik pakai `.stat-card` +
angka besar 2,1rem, dan halaman yang tadinya kosong di bawahnya kini diisi
kartu **Pintasan** berisi 3 tautan ke menu yang paling sering dipakai
(Penerimaan, Data Peserta, Sertifikat).

**`admin/sertifikat/show.blade.php`** — tombol Cetak `text-white` +
`background:#123B63` inline → `btn-navy`; badge "Baik" inline → `badge-navy`;
tabel nilai diberi `.nowrap`.

#### Yang SENGAJA tidak diubah

- Empat view cetak (`cetak-print`, `print-depan`, `print-nilai`,
  `sertifikat/publik`) — output cetak, bukan UI aplikasi.
- Tidak ada library UI baru (Tailwind dsb tetap dilarang).

#### Hasil verifikasi

- `php -l` 11 view admin → bersih; `php artisan view:clear` → 200 di `/login`.
- `php artisan test` → **2 passed (2 assertions)**.
- Audit kelas yatim: semua kelas yang dipakai di view punya definisi di
  layout (terygonol `btn-outline-navy` yang sempat dipakai 24× tanpa definisi).
- Probe DOM (viewport 1500px via CDP): sidebar `display:flex`, radius kartu
  14px, `thead` uppercase, baris tabel 46px, padding sel 8,8px × 12px,
  `btn-orange` `rgb(244,123,32)`, `btn-outline-navy` navy.

#### Menutup item client

- **B1 (warna)** — tertutup. Palet navy `#123B63` + oranye `#F47B20` kini
  dipakai konsisten lewat kelas, bukan `style` inline.
- **B2 (layout)** — tertutup. Tinggi baris tabel sudah seragam, kartu
  dashboard terisi, jarak antar-elemen rapi.
- B3–B5 (tipografi, density tabel, tombol & form) — sudah ikut dikerjakan
  sebagian di sprint ini, tapi tetap menunggu penilaian client.

### Di luar lingkup sprint ini

- C2 (deadline), C3 (referensi desain), C4 (perangkat) belum dijawab.
- UAT Likert masih **menunggu data responden** (tidak boleh difabrikasi).

## Catatan Global

- **Stack:** Laravel 12 (MVC), Bootstrap via CDN + CSS murni, DomPDF, PhpSpreadsheet,
  Gmail SMTP, Fonnte untuk WhatsApp.
- **Tidak ada package auth tambahan** — login memakai `Auth::attempt()` bawaan Laravel.
- **Tidak ada dependency baru** selain DomPDF & PhpSpreadsheet yang sudah disetujui.
- **Aset gambar:** sudah lengkap. Aset ada di `public/img/` (bukan di
  `rule-ai/bahan`, folder itu hanya tempat referensi/referensi client).
  Lihat Sprint 7 (sertifikat, QR, tanda tangan) dan Sprint 10 (logo +
  favicon, sidebar, poles tampilan). Tidak ada lagi placeholder yang perlu
  diganti.
- **Kredensial** (Gmail SMTP & Fonnte) sudah final di `.env`.
- **Queue:** memakai `sync` (bukan `database`) karena akan dideploy ke shared
  hosting yang tidak mendukung proses daemon `queue:listen`. Lihat catatan
  Sprint 6.

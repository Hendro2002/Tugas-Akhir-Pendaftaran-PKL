# HASIL PENGERJAAN SPRINT — SIM PKL ELMUNA

Dokumen ini merangkum hasil pengerjaan setiap sprint beserta daftar file yang
dibuat dan diubah. Mengacu pada rencana 8 sprint pada BAB 3 (rule-ai.md).

**Status terakhir diperbarui:** 19 September 2026
**Sprint tercapai:** Sprint 1 – Sprint 6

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

**Status:** BELUM DIMULAI

Rencana (dari rule-ai.md):

- Modul **Pembuatan Sertifikat** (tanpa tombol "Tambah" — sertifikat baru hanya
  lewat tombol **Buat Sertifikat** dari Data Peserta PKL).
- Field auto-fill dari data peserta: nama, tempat_lahir, tanggal_lahir, nis,
  asal_sekolah, email, telepon, tanggal_mulai_pkl, tanggal_selesai_pkl.
- Field manual: `mata_pelajaran1`–`mata_pelajaran5` & `hasil1`–`hasil5`
  (1 wajib, 2–5 opsional), `nomor_sertifikat` diisi manual admin.
- Tombol per baris: Lihat, Edit, Hapus (**hard delete**), **Cetak** (PDF DomPDF),
  **Kirim** (link download bertoken via Email + WhatsApp).
- Export Excel data sertifikat (filter tanggal + search).
- Aktifkan tombol **Buat Sertifikat** di modul Data Peserta PKL.
- **Notifikasi Jadwal PKL** (tambahan, disepakati): saat admin mengisi/mengubah
  `tanggal_mulai_pkl` di form Edit Data Peserta, kirim email + WhatsApp berisi
  jadwal mulai & selesai PKL ke peserta.
    - Pakai pola yang sama: Event `JadwalPklDitentukan` → Listener → Job.
    - **Wajib guard perubahan:** notifikasi hanya dikirim jika
      `tanggal_mulai_pkl` benar-benar berubah dari nilai lama (cek
      `isDirty()`/nilai asli sebelum `update()`). Tujuannya mencegah WA terkirim
      ulang saat admin hanya mengubah field lain (misal alamat).
    - **Jangan daftarkan EventServiceProvider manual** di `bootstrap/providers.php`
      — andalkan auto-discovery Laravel (lihat catatan bug Sprint 6).
    - Template email & WA: tanggal mulai, tanggal selesai, status PKL, dan
      kontak admin Elmuna.
    - Catatan: notifikasi dikirim **saat admin mengisi tanggal**, bukan pengingat
      otomatis H-1 (butuh scheduler/cron yang terbatas di shared hosting).

---

## Sprint 8 — Pengujian Sistem

**Status:** BELUM DIMULAI

Rencana (dari rule-ai.md):

- Black Box Testing seluruh fitur.
- User Acceptance Testing (UAT) skala Likert.
- Perbaikan bug hasil pengujian.

---

## Catatan Global

- **Stack:** Laravel 12 (MVC), Bootstrap via CDN + CSS murni, DomPDF, PhpSpreadsheet,
  Gmail SMTP, Fonnte untuk WhatsApp.
- **Tidak ada package auth tambahan** — login memakai `Auth::attempt()` bawaan Laravel.
- **Tidak ada dependency baru** selain DomPDF & PhpSpreadsheet yang sudah disetujui.
- **Aset gambar:** folder `rule-ai/bahan` masih kosong → semua aset memakai
  placeholder/alt sementara.
- **Kredensial** (Gmail SMTP & Fonnte) sudah final di `.env`.
- **Queue:** memakai `sync` (bukan `database`) karena akan dideploy ke shared
  hosting yang tidak mendukung proses daemon `queue:listen`. Lihat catatan
  Sprint 6.

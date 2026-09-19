# ATURAN PENGERJAAN TUGAS AKHIR — SIM PKL ELMUNA

## Konteks Proyek

Aku (Fauzan Hendro Mustianto, NIM TI1024144, Teknik Informatika UNU Kebumen) sedang mengerjakan skripsi:
"Sistem Informasi Manajemen PKL berbasis Web untuk Elmuna" (lembaga kursus privat di Kabupaten Kebumen).

Stack teknis:

- Backend: Laravel 12 (arsitektur MVC)
- Metodologi pengembangan: Agile Scrum (8 sprint)
- Frontend: Bootstrap via CDN + CSS murni saja — DILARANG Tailwind/library UI lain
- PDF: DomPDF (barryvdh/laravel-dompdf) — untuk cetak & kirim sertifikat
- Export Excel: PhpSpreadsheet (phpoffice/phpspreadsheet)
- Email: Gmail SMTP (kredensial menyusul)
- WhatsApp: Fonnte (unofficial, free tier), token menyusul — langsung diimplementasi tanpa abstraksi/interface, agar mudah dipahami pembimbing. Dokumentasi resmi: https://docs.fonnte.com

## Aturan Hak Akses Pengguna

1. **Admin** — bisa login, akses dashboard
2. **Peserta** — tidak bisa login, hanya akses landing page & halaman pendaftaran

Implikasi teknis: route group terpisah (admin pakai middleware auth, publik tidak).

## Aturan Umum

1. Ikuti arsitektur MVC Laravel secara konsisten.
2. **Gunakan Eloquent ORM di semua controller** — DILARANG DB Facade/Query Builder mentah.
3. Penamaan sesuai konvensi Laravel.
4. Setiap fitur baru disertai penjelasan: sprint keberapa & bagian SDLC Scrum-nya.
5. Jangan menambah dependency baru tanpa konfirmasi (DomPDF & PhpSpreadsheet SUDAH disetujui).
6. Kode rapi, terkomentar seperlunya, SEDERHANA — hindari pattern/abstraksi berlebihan supaya mudah dijelaskan ke pembimbing.
7. Semua view pakai Bootstrap (CDN) + CSS custom saja.
8. Jika ada aset gambar yang belum tersedia (menyusul), gunakan gambar placeholder/alt sementara — jangan menunda pengerjaan fitur hanya karena menunggu aset final.

## Sumber Aset (Gambar/Ikon/Dokumen)

- Lokasi: `Rule-Ai/bahan` — folder ini ada di root project Laravel (sejajar dengan `app/`, `public/`, dll)
- Semua aset tercampur jadi satu folder (tidak ada subfolder per kategori)
- Kalau butuh aset (logo, foto, ikon, dsb) untuk suatu fitur, CEK DULU folder `Rule-Ai/bahan` — kalau ada file yang sesuai, salin (copy) ke lokasi yang seharusnya di project (misal `public/images/`, `resources/views/...`, sesuai konteks penggunaan)
- Kalau aset yang dibutuhkan TIDAK ada di folder itu → baru gunakan placeholder/alt

## Cara Kerja

- Fitur dikirim satu per satu sesuai sprint.
- Tanyakan dulu kalau ada ambiguitas requirement sebelum coding.
- Berikan ringkasan file yang diubah/dibuat setelah selesai.
- Kabari kalau ada penyimpangan dari BAB 3.

## Format Komunikasi

- Bahasa Indonesia, jelaskan istilah teknis yang kompleks.

---

## Aturan Desain UI

### Warna (70-20-10)

- 70% WHITE (#FFFFFF) — dominan/background
- 20% NAVY (#123B63) — sekunder (header, section)
- 10% ORANGE (#F47B20) — aksen (CTA, highlight)

### Layout

- Modern dengan sentuhan 3D (shadow layered, subtle depth, hover ringan, gradient tipis).
- Konsisten di semua halaman.

### Halaman

1. **Landing Page** — modern tapi isi tetap prioritas; wajib ada profil singkat & cara mendaftar.
2. **Halaman Pendaftaran** — desain mengikuti tema. Tidak ada CAPTCHA.
3. **Login Admin** — desain sama dengan halaman lain.
4. **Dashboard Admin** — sederhana, modern, teks harus jelas terbaca.

### Pagination

- Semua tabel dashboard: 25 data per halaman.

---

## Autentikasi Login (Admin)

- Manual, TANPA package auth (Breeze/Jetstream/Fortify), tetap pakai Laravel core: Auth::attempt(), Hash::check(), session Laravel. (Bawaan Laravel)
- Desain menyesuaikan tema keseluruhan.
- Seeder admin untuk development:
    - username: `admin`
    - email: `admin@admin.com`
    - password: `password`

---

## Alur Pendaftaran

1. Peserta isi & submit form pendaftaran.
2. Data masuk dengan status_pendaftaran = **Pending**.
3. Admin cek data di modul Penerimaan Peserta PKL (tab "Menunggu").
4. Admin **ACC** (→ Diterima) atau **Tolak** (→ Ditolak, tetap terlihat di tab "Ditolak").
5. Notifikasi otomatis via Email + WhatsApp (Fonnte) dikirim sesuai hasil keputusan (2 template pesan: diterima/ditolak).

Implikasi teknis: gunakan Event/Listener atau Job Queue agar pengiriman notifikasi tidak memblokir proses admin.

---

## Halaman Pendaftaran — Field Form

TANPA tanggal_mulai_pkl/tanggal_selesai_pkl (diisi admin belakangan).

### Data Diri

1. NIK (wajib, 16 digit)
2. NIS (wajib, numerik, maks ±20 karakter, tanpa batas digit ketat)
3. Nama Lengkap (wajib)
4. Foto (wajib — jpg/png, maks 2MB, kompresi default)
5. Jenis Kelamin (wajib)
6. Tempat Lahir (wajib)
7. Tanggal Lahir (wajib)
8. Agama (wajib)
9. Alamat (wajib)
10. Kecamatan (wajib)
11. Kabupaten (wajib)
12. Kode Pos (wajib)
13. No. Telepon (wajib)
14. Email (wajib)

### Data Orang Tua

15. Nama Ayah (wajib)
16. Nama Ibu (wajib)

### Data Sekolah

17. Asal Sekolah (wajib)
18. Jurusan (wajib)

Catatan: gunakan Form Request Laravel untuk validasi tiap field.

---

## Dashboard Admin — 4 Modul

### 1. Penerimaan Peserta PKL

- 2 tab: **Menunggu** (pending) dan **Ditolak** (arsip read-only)
- Tab Menunggu: lihat detail, ACC, atau Tolak
- Aksi ACC/Tolak memicu notifikasi otomatis (email + WA)

### 2. Data Peserta PKL

- HANYA menampilkan peserta status = **Diterima**
- Admin isi tanggal_mulai_pkl & tanggal_selesai_pkl di sini
- Transisi status_pkl (belum_mulai/berlangsung/selesai) diubah MANUAL oleh admin via dropdown
- Tombol per baris: Edit | **Buat Sertifikat** | Hapus (soft delete) | Restore
- "Buat Sertifikat" → redirect ke Pembuatan Sertifikat, auto-fill data relevan
- TIDAK ADA pencegahan duplikat — admin bisa klik "Buat Sertifikat" berkali-kali untuk peserta yang sama tanpa peringatan
- Fitur: lihat data, cari/filter, export ke Excel (filter tanggal — admin pilih kolom tanggal yang mau dipakai)
- Foto peserta ditampilkan di modul ini saja

### 3. Pembuatan Sertifikat

- TIDAK ada tombol "Tambah" — sertifikat baru hanya lewat "Buat Sertifikat" dari Data Peserta PKL
- Field auto-fill dari peserta: nama, tempat_lahir, tanggal_lahir, nis, asal_sekolah, email, telepon, tanggal_mulai_pkl, tanggal_selesai_pkl
- Field manual: mata_pelajaran1 (wajib) s/d mata_pelajaran5 (opsional), hasil1 (wajib) s/d hasil5 (opsional)
- nomor_sertifikat diisi manual oleh admin (tidak auto-generate)
- Tombol per baris:
    - Lihat (detail)
    - Edit
    - Hapus — **HARD DELETE** (destroy langsung, tidak ada soft delete/deleted_at untuk tabel ini)
    - Cetak — generate PDF (DomPDF), langsung download
    - Kirim — kirim LINK download (bukan attachment PDF) via Email + WhatsApp (Fonnte); link permanen, diamankan pakai token unik acak (Str::uuid()/Str::random(), bawaan Laravel)
- Fitur: cari/filter, export ke Excel (filter tanggal — admin pilih kolom)

### 4. Pengaturan Aplikasi

- Admin bisa ganti **username**
- Admin bisa ganti **password**
- Email admin **TIDAK bisa diubah** (fixed/read-only)
- (Dikerjakan bareng Sprint WhatsApp)

---

## Struktur Database — FINAL

### 1. users (login admin)

- id, name/username, email (unique, tidak bisa diubah lewat UI), password (hashed), remember_token, created_at, updated_at

### 2. tb_peserta_pkl

- id_peserta_pkl (PK, auto)
- nik (wajib, 16 digit)
- nis (wajib, numerik, longgar)
- nama (wajib)
- foto (wajib — jpg/png, maks 2MB, disimpan di storage yang diproteksi/tidak publicly accessible)
- jenis_kelamin (wajib)
- tempat_lahir (wajib)
- tanggal_lahir (wajib)
- agama (wajib)
- alamat (wajib)
- kecamatan (wajib)
- kabupaten (wajib)
- kode_pos (wajib)
- telepon (wajib)
- email (wajib)
- nama_ayah (wajib)
- nama_ibu (wajib)
- asal_sekolah (wajib)
- jurusan (wajib)
- tanggal_mulai_pkl (wajib, diisi admin)
- tanggal_selesai_pkl (wajib, diisi admin)
- status_pendaftaran (enum: pending, diterima, ditolak) — default pending
- status_pkl (enum: belum_mulai, berlangsung, selesai) — diubah manual admin
- created_at, updated_at, deleted_at (soft delete AKTIF)

### 3. tb_sertifikat_pkl (TIDAK ADA RELASI/FK ke tb_peserta_pkl — snapshot data, independen)

- id (PK, auto-increment)
- nomor_sertifikat (wajib, diisi manual admin)
- nama (wajib, auto-fill)
- tempat_lahir (wajib, auto-fill)
- tanggal_lahir (wajib, auto-fill)
- nis (wajib, auto-fill)
- asal_sekolah (wajib, auto-fill)
- email (wajib, auto-fill)
- telepon (wajib, auto-fill)
- tanggal_mulai_pkl (wajib, auto-fill)
- tanggal_selesai_pkl (wajib, auto-fill)
- mata_pelajaran1 (wajib) s/d mata_pelajaran5 (opsional)
- hasil1 (wajib) s/d hasil5 (opsional)
- tanggal_terbit (wajib)
- tanggal_kirim (nullable)
- status_kirim (enum: belum_terkirim, terkirim, gagal) — default belum_terkirim
- token (string, unique — untuk link download aman, permanen tanpa expiry)
- created_at, updated_at
- (TIDAK ADA deleted_at — hard delete)

---

## Integrasi WhatsApp (Fonnte)

- Token API di `.env`: `FONNTE_TOKEN=` (menyusul)
- Implementasi langsung pakai `Http::post()` Laravel ke endpoint Fonnte — TANPA interface/abstraction layer
- Dokumentasi resmi: https://docs.fonnte.com — cek dulu sebelum implementasi untuk format request/endpoint terbaru
- Migrasi ke Meta WhatsApp Cloud API untuk produksi = di luar cakupan skripsi ini, tidak perlu disiapkan strukturnya sekarang

## Integrasi Email (Gmail SMTP)

- Kredensial di `.env` (menyusul):
    ```
    MAIL_MAILER=smtp
    MAIL_HOST=smtp.gmail.com
    MAIL_PORT=587
    MAIL_USERNAME=
    MAIL_PASSWORD=
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS=
    MAIL_FROM_NAME="SIM PKL Elmuna"
    ```
- MAIL_PASSWORD wajib pakai Gmail App Password (bukan password akun Gmail biasa)

---

## Rencana Sprint (8 Sprint — sesuai BAB 3)

### Sprint 1: Analisis Kebutuhan & Perancangan

- Migration: users, tb_peserta_pkl, tb_sertifikat_pkl (tanpa FK)
- Model Eloquent, routing dasar (group admin & publik)
- Seeder admin (username: admin, email: admin@admin.com, password: password)

### Sprint 2: Autentikasi Admin

- Login manual (Auth::attempt(), Hash::check())
- Halaman login sesuai tema, middleware auth, logout

### Sprint 3: Pendaftaran Online Peserta PKL

- Landing page + halaman & form pendaftaran (18 field + upload foto)
- Validasi Form Request
- Simpan dengan status_pendaftaran = pending

### Sprint 4: Validasi & Seleksi Peserta

- Modul Penerimaan Peserta PKL: tab Menunggu + tab Ditolak
- Aksi ACC/Tolak (update status)

### Sprint 5: Pengelolaan Data Peserta & Ekspor

- Modul Data Peserta PKL (filter diterima saja)
- Isi tanggal_mulai_pkl/tanggal_selesai_pkl, ubah status_pkl manual
- CRUD, tombol Buat Sertifikat, export Excel via PhpSpreadsheet (filter tanggal + search)

### Sprint 6: Notifikasi Email/WhatsApp & Pengaturan Aplikasi

- Setup Gmail SMTP (kredensial menyusul)
- Setup Fonnte (token .env menyusul, HTTP request langsung)
- Event/Listener untuk notifikasi otomatis ACC/Tolak
- Modul Pengaturan Aplikasi (ganti username & password admin)
- Template pesan diterima/ditolak

### Sprint 7: Pembuatan & Pengiriman Sertifikat

- Modul Pembuatan Sertifikat (tanpa tombol Tambah), auto-fill dari peserta
- Input manual mata pelajaran & hasil, nomor sertifikat manual
- Setup DomPDF untuk generate PDF sertifikat
- Tombol Cetak (download PDF) & Kirim (link bertoken via email+WA)
- Export Excel data sertifikat via PhpSpreadsheet

### Sprint 8: Pengujian Sistem

- Black Box Testing seluruh fitur
- User Acceptance Testing (UAT) — skala Likert
- Perbaikan bug hasil pengujian

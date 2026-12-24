# Changes Log

## 2026-12-24 23:54:10 WIB

- Menghapus kewajiban nilai dan mata pelajaran saat sertifikat dibuat; bila salah satunya diisi, pasangannya wajib lengkap. Instruktur tetap wajib mengisi pasangan nilai pertama saat mengedit.
- Menyatukan tampilan peserta dan instruktur dalam layout responsif dengan sidebar. Menu peserta berisi logbook, sertifikat, edit data diri, dan keluar; menu instruktur berisi logbook, isi nilai sertifikat, dan keluar.
- Menambahkan dashboard instruktur dengan ringkasan logbook menunggu validasi; merapikan tampilan logbook dan halaman sertifikat peserta/instruktur.
- Memperbaiki redirect autentikasi agar rute peserta menuju login peserta dan peserta yang sudah login tetap di portal peserta.
- Halaman sertifikat peserta kini menampilkan status belum tersedia bila sertifikat belum siap.
- Verifikasi: 5 tes terkait lulus (14 assertions) dan Blade berhasil dikompilasi. Tes fitur penuh terkendala driver PDO MySQL yang tidak tersedia.

## 2026-12-24 23:04 WIB

- Memperbaiki error Blade pada halaman edit profil peserta dengan memisahkan directive `@endif` dan `@if` yang sebelumnya menempel.
- Memindahkan validasi logbook ke modal; instruktur dapat memilih diterima/ditolak, mengisi catatan, lalu menyimpan tanpa input langsung di tabel.
- Tombol validasi berubah menjadi **Edit** setelah divalidasi; modal menampilkan keputusan dan catatan sebelumnya.
- Menambahkan pencarian logbook berdasarkan nama peserta, termasuk mempertahankan query saat pagination.
- Menambahkan kolom status validasi baca-saja untuk membedakan logbook yang sudah dan belum divalidasi; tidak menambah kolom database.
- Menghapus input waktu saat peserta mengirim logbook; waktu kegiatan ditetapkan dari timestamp server.
- Menyelaraskan tampilan dashboard peserta dan instruktur dengan dashboard admin serta menampilkan notifikasi sesuai pola proyek.
- Menambahkan halaman sertifikat peserta setelah sertifikat berhasil dikirim. Peserta dapat melihat dan mencetak/mengunduh sertifikat miliknya, tanpa akses edit.
- Menambahkan tes fitur untuk waktu logbook server dan akses sertifikat peserta.
- Verifikasi: Blade berhasil dikompilasi; seluruh tes lulus (6 tes, 13 assertions) di lingkungan pengguna.

## 2026-12-24 21:52:32 WIB

- Menambahkan autentikasi siswa terpisah dari admin/instruktur. Kredensial siswa disimpan dan diverifikasi langsung melalui `tb_peserta_pkl`, tanpa menggabungkan akun dengan tabel `users`.
- Formulir pendaftaran kini meminta password untuk pembuatan akun siswa. Siswa dapat login melalui halaman khusus dan mengubah data profilnya.
- Menambahkan role admin dan instruktur dengan Spatie Permission; instruktur disiapkan melalui seeder.
- Menambahkan fitur logbook harian siswa dengan waktu berbasis timestamp, serta halaman validasi instruktur untuk menerima atau menolak logbook.
- Menambahkan pengisian mata pelajaran dan nilai sertifikat. Status kesiapan cetak ditentukan dari kelengkapan keduanya.
- Menambahkan pengujian pemisahan autentikasi dan kesiapan sertifikat.

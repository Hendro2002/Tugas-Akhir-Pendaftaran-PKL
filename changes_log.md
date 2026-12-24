# Changes Log

## 2026-12-24 21:52:32 WIB

- Menambahkan autentikasi siswa terpisah dari admin/instruktur. Kredensial siswa disimpan dan diverifikasi langsung melalui `tb_peserta_pkl`, tanpa menggabungkan akun dengan tabel `users`.
- Formulir pendaftaran kini meminta password untuk pembuatan akun siswa. Siswa dapat login melalui halaman khusus dan mengubah data profilnya.
- Menambahkan role admin dan instruktur dengan Spatie Permission; instruktur disiapkan melalui seeder.
- Menambahkan fitur logbook harian siswa dengan waktu berbasis timestamp, serta halaman validasi instruktur untuk menerima atau menolak logbook.
- Menambahkan pengisian mata pelajaran dan nilai sertifikat. Status kesiapan cetak ditentukan dari kelengkapan keduanya.
- Menambahkan pengujian pemisahan autentikasi dan kesiapan sertifikat.

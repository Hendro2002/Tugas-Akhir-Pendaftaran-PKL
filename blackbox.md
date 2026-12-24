# Black-box Testing — Sistem Pendaftaran PKL

## Metode

Pengujian menggunakan **Equivalence Partitioning (EP)**, yaitu membagi masukan ke kelas ekuivalen yang diperkirakan menghasilkan perilaku sama. Setiap kasus mengambil satu wakil dari kelas valid atau tidak valid. Batas penting diuji terpisah sebagai pelengkap (Boundary Value Analysis).

Pengujian dilakukan dari sisi pengguna melalui halaman/form dan respons aplikasi, tanpa memeriksa implementasi internal. Saat menguji validasi, ubah satu masukan per kasus agar penyebab hasil mudah diketahui.

**Hasil aktual** diisi setelah pengujian manual. Status: `Lulus` jika hasil aktual sesuai hasil yang diharapkan, `Gagal` jika tidak sesuai.

## 1. Pendaftaran peserta

| ID     | Kelas / pertanyaan pengujian                                                        | Data uji                                                                                                            | Hasil yang diharapkan                                                | Aktual / status |
| ------ | ----------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------- | --------------- |
| REG-01 | Apakah pendaftaran berhasil dengan seluruh data valid?                              | Semua field valid; NIK 16 digit; NIS angka; foto JPG/PNG ≤2 MB; tanggal lahir lampau; kode pos 5 digit; email valid | Data tersimpan sebagai `pending`; pesan sukses tampil                | —               |
| REG-02 | Apakah sistem menolak field wajib yang kosong?                                      | Kosongkan nama, lalu ulangi untuk field wajib lainnya                                                               | Form ditampilkan kembali dengan pesan validasi; data tidak tersimpan | —               |
| REG-03 | Apakah sistem menerima NIK 16 digit?                                                | NIK 16 digit angka                                                                                                  | Form dapat diproses                                                  | —               |
| REG-04 | Apakah sistem menolak NIK kurang/lebih dari 16 digit atau mengandung huruf?         | NIK 15 digit, 17 digit, atau `123456789012345a`                                                                     | Validasi NIK gagal; data tidak tersimpan                             | —               |
| REG-05 | Apakah sistem menerima NIS angka sampai batas 20 digit?                             | NIS angka, panjang ≤20                                                                                              | Form dapat diproses                                                  | —               |
| REG-06 | Apakah sistem menolak NIS berisi huruf atau lebih dari 20 digit?                    | NIS `12ABC` atau 21 digit                                                                                           | Validasi NIS gagal                                                   | —               |
| REG-07 | Apakah sistem menerima foto JPG/JPEG/PNG sampai 2 MB?                               | Satu gambar valid berukuran ≤2 MB                                                                                   | Foto diterima dan pendaftaran berhasil                               | —               |
| REG-08 | Apakah sistem menolak foto kosong, bukan gambar, format lain, atau lebih dari 2 MB? | Tanpa foto; file teks; GIF; gambar >2 MB                                                                            | Validasi foto gagal                                                  | —               |
| REG-09 | Apakah sistem hanya menerima jenis kelamin `L` atau `P`?                            | Nilai `L`, `P`, lalu nilai lain                                                                                     | `L`/`P` diterima; nilai lain ditolak                                 | —               |
| REG-10 | Apakah sistem menolak tanggal lahir hari ini, masa depan, atau tanggal tidak valid? | Hari ini; tanggal mendatang; tanggal mustahil                                                                       | Validasi tanggal gagal                                               | —               |
| REG-11 | Apakah sistem menerima kode pos 5 digit dan menolak format lain?                    | `12345`; `1234`; `123456`; `12A45`                                                                                  | Hanya format 5 digit diterima                                        | —               |
| REG-12 | Apakah sistem menolak email tidak valid atau melebihi batas panjang?                | `email-salah`; email >255 karakter                                                                                  | Validasi email gagal                                                 | —               |
| REG-13 | Apakah sistem menolak input teks yang melebihi batas field?                         | Isi satu field dengan teks melewati batas yang ditentukan                                                           | Validasi gagal; data tidak tersimpan                                 | —               |
| REG-14 | Apakah pembatasan pengiriman berlaku setelah 3 kiriman dalam 1 menit?               | Kirim 4 kali dalam 1 menit                                                                                          | Kiriman berikutnya dibatasi                                          | —               |

## 2. Login dan logout admin

| ID      | Kelas / pertanyaan pengujian                                              | Data uji                                       | Hasil yang diharapkan                                           | Aktual / status |
| ------- | ------------------------------------------------------------------------- | ---------------------------------------------- | --------------------------------------------------------------- | --------------- |
| AUTH-01 | Apakah admin dapat login dengan email dan password yang benar?            | Kredensial admin valid                         | Sesi login terbentuk; diarahkan ke dashboard atau tujuan semula | —               |
| AUTH-02 | Apakah sistem menolak password yang salah?                                | Email admin benar; password salah              | Login gagal; pesan kesalahan tampil                             | —               |
| AUTH-03 | Apakah sistem menolak email yang tidak terdaftar?                         | Email valid-format tetapi tidak terdaftar      | Login gagal                                                     | —               |
| AUTH-04 | Apakah sistem menolak email/password kosong atau format email salah?      | Email kosong/salah-format atau password kosong | Validasi gagal; tetap di halaman login                          | —               |
| AUTH-05 | Apakah halaman admin terlindungi sebelum login?                           | Buka URL admin tanpa sesi                      | Pengguna diarahkan ke login atau akses ditolak                  | —               |
| AUTH-06 | Apakah pengguna yang sudah login tidak dapat membuka halaman login guest? | Login, lalu buka `/login`                      | Dialihkan dari halaman login                                    | —               |
| AUTH-07 | Apakah login dibatasi setelah 5 percobaan dalam 1 menit?                  | Lakukan lebih dari 5 percobaan cepat           | Percobaan berikutnya dibatasi                                   | —               |
| AUTH-08 | Apakah logout mengakhiri sesi?                                            | Logout, lalu buka kembali URL admin            | Sesi berakhir; pengguna diminta login                           | —               |

## 3. Penerimaan peserta

| ID     | Kelas / pertanyaan pengujian                                                   | Data uji                                      | Hasil yang diharapkan                                     | Aktual / status |
| ------ | ------------------------------------------------------------------------------ | --------------------------------------------- | --------------------------------------------------------- | --------------- |
| ADM-01 | Apakah daftar menampilkan peserta pada tab menunggu dan ditolak?               | Buka kedua tab                                | Peserta sesuai status tampil                              | —               |
| ADM-02 | Apakah tab yang tidak dikenal kembali ke tab menunggu?                         | Buka daftar dengan nilai tab tidak dikenal    | Daftar menampilkan tab menunggu                           | —               |
| ADM-03 | Apakah detail peserta `pending` atau `ditolak` dapat dibuka?                   | ID peserta dengan salah satu status tersebut  | Halaman detail tampil                                     | —               |
| ADM-04 | Apakah detail peserta berstatus lain ditolak?                                  | ID peserta berstatus `diterima`               | Akses detail ditolak/dialihkan sesuai aplikasi            | —               |
| ADM-05 | Apakah peserta `pending` dapat diterima?                                       | Pilih peserta `pending`, jalankan aksi terima | Status menjadi `diterima`; pesan sukses/notifikasi dipicu | —               |
| ADM-06 | Apakah peserta `pending` dapat ditolak?                                        | Pilih peserta `pending`, jalankan aksi tolak  | Status menjadi `ditolak`; pesan sukses/notifikasi dipicu  | —               |
| ADM-07 | Apakah aksi terima/tolak menolak ID tidak ada atau status yang sudah diproses? | ID tidak ada; peserta `diterima`/`ditolak`    | Aksi gagal; pesan kesalahan tampil; status tidak berubah  | —               |
| ADM-08 | Apakah pagination menampilkan maksimal 25 data per halaman?                    | Siapkan lebih dari 25 data                    | Halaman membagi data; navigasi halaman bekerja            | —               |

## 4. Data peserta diterima

| ID     | Kelas / pertanyaan pengujian                                                 | Data uji                                                                         | Hasil yang diharapkan                                                      | Aktual / status |
| ------ | ---------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------- | --------------- |
| PES-01 | Apakah daftar hanya menampilkan peserta berstatus diterima?                  | Terdapat data dengan beberapa status                                             | Hanya peserta `diterima` tampil                                            | —               |
| PES-02 | Apakah pencarian menemukan nama, NIS, atau asal sekolah?                     | Cari masing-masing nilai yang ada                                                | Data yang cocok tampil; pencarian tanpa kecocokan menampilkan hasil kosong | —               |
| PES-03 | Apakah filter tanggal berfungsi untuk kolom tanggal yang diizinkan?          | Pilih `tanggal_mulai_pkl`, `tanggal_selesai_pkl`, atau `created_at`; isi rentang | Hanya data pada rentang tampil                                             | —               |
| PES-04 | Apakah edit menolak field wajib kosong atau nilai di luar aturan?            | Kosongkan satu field wajib / masukkan format tidak valid                         | Validasi gagal; data lama tidak berubah                                    | —               |
| PES-05 | Apakah rentang PKL menerima tanggal selesai sama atau setelah tanggal mulai? | Tanggal selesai sama/lebih akhir, lalu lebih awal                                | Rentang benar diterima; tanggal selesai lebih awal ditolak                 | —               |
| PES-06 | Apakah status PKL hanya menerima pilihan yang tersedia?                      | `belum_mulai`, `berlangsung`, `selesai`, lalu nilai lain                         | Tiga pilihan diterima; nilai lain ditolak                                  | —               |
| PES-07 | Apakah penghapusan memindahkan data ke arsip dan pemulihan mengembalikannya? | Hapus sementara, lalu pulihkan peserta                                           | Data hilang dari daftar aktif, kemudian muncul kembali setelah dipulihkan  | —               |
| PES-08 | Apakah hapus permanen menghapus data dan foto terkait?                       | Hapus permanen peserta arsip                                                     | Record dan foto lokal dihapus                                              | —               |
| PES-09 | Apakah pengiriman jadwal memberi peringatan jika tanggal mulai kosong?       | Peserta tanpa tanggal mulai PKL                                                  | Pengiriman tidak dilakukan; pesan peringatan tampil                        | —               |
| PES-10 | Apakah ekspor mengikuti pencarian dan filter yang dipilih?                   | Ekspor hasil pencarian/rentang tanggal tertentu                                  | File XLSX terunduh dan berisi data sesuai filter; hasil kosong ditangani   | —               |

## 5. Sertifikat

| ID     | Kelas / pertanyaan pengujian                                                         | Data uji                                                                                            | Hasil yang diharapkan                                                                            | Aktual / status |
| ------ | ------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------ | --------------- |
| SER-01 | Apakah sertifikat dapat dibuat untuk peserta diterima dengan jadwal lengkap?         | Peserta `diterima`, tanggal mulai/selesai tersedia; seluruh input sertifikat valid                  | Sertifikat tersimpan dengan token dan status `belum_terkirim`                                    | —               |
| SER-02 | Apakah sistem menolak peserta yang tidak ada atau bukan berstatus diterima?          | ID tidak ada / peserta status lain                                                                  | Sertifikat tidak dibuat; pesan/penanganan kesalahan sesuai aplikasi                              | —               |
| SER-03 | Apakah sistem menolak peserta diterima tanpa jadwal PKL lengkap?                     | Tanggal mulai atau selesai peserta kosong                                                           | Sertifikat tidak dapat dibuat                                                                    | —               |
| SER-04 | Apakah sistem menolak field wajib kosong?                                            | Kosongkan satu field wajib sertifikat                                                               | Validasi gagal; sertifikat tidak tersimpan                                                       | —               |
| SER-05 | Apakah sistem menerima email dan tanggal valid, serta menolak format tidak valid?    | Email/tanggal valid, lalu email rusak atau tanggal mustahil                                         | Input valid diterima; input tidak valid ditolak                                                  | —               |
| SER-06 | Apakah tanggal selesai PKL harus sama atau setelah tanggal mulai?                    | Tanggal selesai sama/lebih akhir, lalu lebih awal                                                   | Urutan benar diterima; urutan terbalik ditolak                                                   | —               |
| SER-07 | Apakah nilai mata pelajaran wajib numerik?                                           | Nilai angka, lalu teks                                                                              | Angka diterima; teks ditolak                                                                     | —               |
| SER-08 | Apakah mata pelajaran dan nilai opsional boleh kosong, tetapi divalidasi jika diisi? | Kosongkan field opsional; lalu isi nilai nonnumerik                                                 | Kosong diterima; nilai terisi nonnumerik ditolak                                                 | —               |
| SER-09 | Apakah input yang melewati batas panjang ditolak?                                    | Nomor sertifikat >100 karakter; nama/email >255; NIS >50; telepon >20; mapel >100                   | Validasi gagal pada field terkait                                                                | —               |
| SER-10 | Apakah token sertifikat valid membuka halaman publik tanpa login?                    | Buka URL dengan token valid                                                                         | Halaman sertifikat tampil                                                                        | —               |
| SER-11 | Apakah token yang tidak dikenal ditolak?                                             | Buka URL dengan token acak                                                                          | Halaman not-found/penanganan tidak ditemukan tampil                                              | —               |
| SER-12 | Apakah status pengiriman diperbarui sesuai hasil kanal email dan WhatsApp?           | Kedua kanal berhasil; keduanya gagal; hanya satu berhasil                                           | Keduanya berhasil atau salah satu berhasil: status `terkirim`; keduanya gagal: kegagalan dicatat | —               |
| SER-13 | Apakah pencarian dan filter tanggal sertifikat memberikan hasil sesuai?              | Cari nomor sertifikat/nama/NIS/sekolah; filter `tanggal_terbit`, `tanggal_kirim`, atau `created_at` | Hasil sesuai kata kunci dan rentang; tanpa kecocokan hasil kosong                                | —               |
| SER-14 | Apakah ekspor sertifikat mengikuti filter?                                           | Ekspor setelah pencarian/filter                                                                     | File XLSX memuat data terfilter                                                                  | —               |

## 6. Pengaturan akun admin

| ID     | Kelas / pertanyaan pengujian                                                                              | Data uji                                                                       | Hasil yang diharapkan                       | Aktual / status |
| ------ | --------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------ | ------------------------------------------- | --------------- |
| SET-01 | Apakah username dengan panjang 3–255 karakter dapat disimpan?                                             | Panjang 3, panjang normal, panjang 255                                         | Username tersimpan                          | —               |
| SET-02 | Apakah username kosong, kurang dari 3, atau lebih dari 255 karakter ditolak?                              | Kosong; 2 karakter; 256 karakter                                               | Validasi gagal; username lama tidak berubah | —               |
| SET-03 | Apakah password dapat diganti dengan password lama yang benar, password baru valid, dan konfirmasi cocok? | Password lama benar; password baru 8–255 karakter dan berbeda; konfirmasi sama | Password berhasil diperbarui                | —               |
| SET-04 | Apakah sistem menolak password lama salah atau kosong?                                                    | Password lama salah/kosong                                                     | Validasi gagal; password tidak berubah      | —               |
| SET-05 | Apakah sistem menolak password baru yang terlalu pendek, terlalu panjang, atau sama dengan password lama? | Panjang 7; 256; sama dengan password lama                                      | Validasi gagal                              | —               |
| SET-06 | Apakah sistem menolak konfirmasi password yang kosong atau tidak sama?                                    | Konfirmasi kosong/tidak cocok                                                  | Validasi gagal; password tidak berubah      | —               |
| SET-07 | Apakah ubah password dibatasi setelah 5 permintaan dalam 1 menit?                                         | Kirim lebih dari 5 permintaan cepat                                            | Permintaan berikutnya dibatasi              | —               |

## Pertanyaan UAT untuk pengguna

1. Apakah formulir pendaftaran mudah dipahami dan semua informasi yang diminta jelas?
2. Apakah pesan kesalahan menunjukkan field yang perlu diperbaiki?
3. Apakah pengguna menerima konfirmasi setelah pendaftaran berhasil?
4. Apakah admin dapat menemukan peserta dengan pencarian dan filter yang tersedia?
5. Apakah informasi status peserta mudah dibedakan?
6. Apakah proses menerima atau menolak peserta memberikan konfirmasi yang jelas?
7. Apakah jadwal PKL dan informasi sertifikat tampil dengan benar?
8. Apakah tautan sertifikat dapat dibuka dan hasil cetak terbaca?
9. Apakah ekspor data dapat dibuka dan isinya sesuai filter?
10. Apakah ada langkah atau pesan yang membingungkan selama penggunaan?

## Catatan cakupan

- Duplikasi NIK, NIS, atau nomor sertifikat tidak ditetapkan sebagai aturan dalam kebutuhan yang ditinjau; perlakuannya perlu dikonfirmasi sebelum dijadikan kriteria lulus/gagal.
- Setelah eksekusi, isi kolom **Aktual / status** dengan respons aplikasi dan `Lulus`/`Gagal`.

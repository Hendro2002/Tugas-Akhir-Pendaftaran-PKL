# PERTANYAAN UNTUK CLIENT — SPRINT 9

**Status:** Jawaban client diterima (29 Sep 2026)
**Dasar:** masukan client setelah Sprint 8 selesai.

Dokumen ini berisi pertanyaan yang wajib dijawab sebelum Sprint 9 dimulai.
Semua pertanyaan berasal dari hasil pemeriksaan kode dan tampilan saat ini,
bukan tebakan.

---

## Jawaban Client (29 Sep 2026)

| Kode  | Jawaban                                         | Arti kerja                                                                                                      |
| ----- | ----------------------------------------------- | --------------------------------------------------------------------------------------------------------------- |
| A1    | Kolom awal menyusul, kolom akhir semuanya       | Kolom yang sudah tampil sekarang tetap jadi baris ringkas. Saat expand, seluruh kolom yang tersisa dimunculkan. |
| A2    | Di bagian kiri, jadi langsung seluruh data kena | Tombol di kolom paling kiri. Berlaku otomatis ke seluruh baris di halaman.                                      |
| A3    | Menyamping                                      | Detail muncul di panel samping, bukan di dalam tabel.                                                           |
| A4    | Semua                                           | Berlaku di semua tabel admin, termasuk Data Terhapus, Penerimaan, dan Sertifikat.                               |
| A5    | Semua                                           | Semua baris boleh diexpand bersamaan.                                                                           |
| B1-B5 | Menusul                                         | Perubahan UI ditunda ke sprint berikutnya.                                                                      |
| C1    | Expand dulu, baru desain                        | Sprint 9 hanya berisi tombol expand. Perubahan UI masuk sprint setelahnya.                                      |
| C2-C4 | Belum dijawab                                   | Deadline, referensi desain, dan perangkat masih kosong.                                                         |

### Konsekuensi teknis

1. **A1** = tambah kolom baru, bukan memindahkan kolom. Kolom ringkas yang
   sekarang (No, Foto, Nama, NIS, Asal Sekolah, Mulai, Selesai, Status,
   Aksi) tetap. Yang dimunculkan saat expand adalah sisa kolom
   `tb_peserta_pkl`: NIK, Jenis Kelamin, Tempat Lahir, Tanggal Lahir,
   Agama, Alamat, Kecamatan, Kabupaten, Kode Pos, Telepon, Email,
   Nama Ayah, Nama Ibu, Jurusan, Status Pendaftaran.
2. **A2** = tombol di kolom paling kiri. Karena berlaku otomatis ke seluruh
   baris, cukup satu toggle per halaman ("Tampilkan Semua Data"), bukan
   tombol per baris. Lebih murah juga: satu render, bukan 25 request.
3. **A3 dan A5 bertentangan.** Panel samping hanya bisa menampilkan satu
   baris pada satu waktu, sedangkan A5 meminta semua baris boleh terbuka.
   Perlu diputuskan: panel menumpuk dengan scroll, atau A5 dikoreksi menjadi
   satu baris saja.
4. **A4** = 4 tabel, masing-masing punya kumpulan kolom berbeda
   (`tb_sertifikat_pkl` punya 18 kolom sendiri). Solusi paling kecil: satu
   komponen panel yang menerima data baris, dipakai di 4 view.
5. **C1** = tidak ada pekerjaan UI sama sekali di sprint ini. Warna, layout,
   tipografi, dan density tabel tidak disentuh.

## Bagian A — Tombol Expand

Tabel admin saat ini hanya menampilkan sebagian kolom.
`tb_peserta_pkl` punya **24 kolom**, tapi tabel cuma menampakkan sebagian
(No, Foto, Nama, NIS, Asal Sekolah, Tanggal PKL, Status, Aksi). Sisanya
tersembunyi sampai halaman Edit dibuka.

### A1. Kolom mana yang muncul saat expand?

Pilihan (boleh lebih dari satu):

| Kelompok  | Kolom                                     |
| --------- | ----------------------------------------- |
| Identitas | NIK, NIS, Nama, Jenis Kelamin, TTL, Agama |
| Kontak    | Telepon, Email                            |
| Alamat    | Alamat, Kecamatan, Kabupaten, Kode Pos    |
| Sekolah   | Asal Sekolah, Jurusan                     |
| Keluarga  | Nama Ayah, Nama Ibu                       |
| PKL       | Tanggal Mulai, Tanggal Selesai, Status    |

**Default saya:** semua kolom yang belum tampil di baris ringkas.

### A2. Tombolnya di mana?

- [ ] Kolom `Aksi` (pada tombol "Edit", "Buat Sertifikat", "Kirim Jadwal", "Hapus")
- [ ] Kolom baru di kiri, sebelum kolom "No"
- [ ] Baris nama peserta bisa diklik langsung (tanpa tombol)

### A3. Tampilan saat expand?

- [ ] Kolom tambahan muncul di bawah, menggeser baris lain (paling umum)
- [ ] Detail muncul dalam bentuk **popup/modal**
- [ ] Detail muncul di **panel samping** (klik baris, panel kanan terbuka)

### A4. Berlaku di modul mana?

- [ ] Data Peserta saja
- [ ] Data Peserta + Penerimaan Peserta
- [ ] Data Peserta + Penerimaan + Sertifikat
- [ ] Semua tabel, termasuk **Data Terhapus**

### A5. Berapa baris boleh di-expand bersamaan?

- [ ] Satu baris saja (klik yang lain otomatis menutup)
- [ ] Boleh semua baris sekaligus

---

## Bagian B — Perubahan UI

"Perubahan UI" belum spesifik. Berikut yang bisa dipilih — pilih yang relevan.

### B1. Warna

- [ ] Tidak ada perubahan
- [ ] Warna utama/aksen diganti (NAVY `#123B63` → warna lain?)
- [ ] Tambah warna pada tabel: zebra stripes, header lebih tegas
- [ ] Mode gelap (dark mode)

### B2. Tata letak (layout)

- [ ] Sidebar menu: lebar, posisi, atau dibuat bisa disembunyikan (collapse)
- [ ] Header: tinggi, isi, atau tidak ada
- [ ] Breadcrumb / judul halaman
- [ ] Ukuran container konten (lebar penuh atau lebih sempit)

### B3. Tipografi

- [ ] Ukuran font global
- [ ] Font (sekarang `Instrument Sans`)
- [ ] Tebal pada judul & tabel

### B4. Density tabel

- [ ] Baris lebih rapat (lebih banyak data terlihat)
- [ ] Baris lebih lega (lebih nyaman dibaca)
- [ ] Zebra stripes (baris selang-seling warna)

### B5. Tombol & form

- [ ] Bentuk tombol (rounded, warna, ukuran)
- [ ] Input form lebih besar / lebih kecil
- [ ] Ikon pada tombol (tambah ikon di tombol Edit, Hapus, dll)

---

## Bagian C — Pertanyaan Umum

### C1. Prioritas

Kalau tidak cukup waktu untuk semua, mana **lebih dulu**?

- [ ] Tombol expand
- [ ] Perubahan UI
- [ ] Keduanya sama penting

### C2. Deadline

Kapan harus selesai? Ada demo atau Sidang tertentu?

### C3. Referensi

Ada gambar / website / contoh desain yang jadi patokan?

### C4. Perangkat yang dipakai

- [ ] Desktop/laptop saja
- [ ] Mobile/tablet juga (harus responsive?)
- [ ] UKM Lab Komputer / perangkat sekolah

---

## Ringkasan Jawaban (terisi)

| Pertanyaan                  | Jawaban                                 |
| --------------------------- | --------------------------------------- |
| A1. Kolom mana saat expand? | Kolom akhir semuanya (kolom awal tetap) |
| A2. Tombol di kolom mana?   | Bagian kiri, otomatis seluruh data      |
| A3. Tampilan expand?        | Panel menyamping                        |
| A4. Modul mana?             | Semua                                   |
| A5. Baris expand bersamaan? | Semua                                   |
| B1-B5. UI apa saja?         | Menusul, ditunda                        |
| C1. Prioritas?              | Expand dulu, baru desain                |
| C2. Deadline?               | Belum                                   |
| C3. Referensi desain?       | Belum                                   |
| C4. Perangkat?              | Belum                                   |

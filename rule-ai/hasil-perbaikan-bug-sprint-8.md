# HASIL PERBAIKAN BUG & PEMBAHASANNYA — SPRINT 8

Dokumen ini khusus membahas **bug yang ditemukan saat pengujian Black Box** dan
**pembahasan / analisisnya**. Rekap seluruh 48 test case ada di
`rule-ai/hasil-pengujian-sprint-8.md`.

**Status:** 4 temuan - 2 bug diperbaiki, 2 keputusan desain / penyesuaian
requirement (29 September 2026)

---

## 1. Ringkasan Temuan

| No  | Test Case | Modul           | Temuan                                       | Jenis            | Tindakan                             | Status akhir |
| --- | --------- | --------------- | -------------------------------------------- | ---------------- | ------------------------------------ | ------------ |
| 1   | BB-09     | A2 Pendaftaran  | NIK & email duplikat tidak divalidasi        | Keputusan desain | Biarkan (perbaikan dibatalkan)       | **Resolved** |
| 2   | BB-14     | A4 Dashboard    | Kartu statistik selalu menampilkan `0`       | **Bug**          | Kirim data agregat dari route        | **Fixed**    |
| 3   | BB-30     | A6 Data Peserta | Flash `gagal` tidak pernah dirender          | **Bug**          | Tambah blok render di view           | **Fixed**    |
| 4   | BB-25     | A6 Data Peserta | Validasi tanggal terlalu sempit di form edit | Penyesuaian req. | `nullable` di edit + guard di 2 aksi | **Resolved** |

Tingkat keberhasilan pengujian:

- Setelah penyesuaian requirement + perbaikan: **48 PASS / 0 FAIL** (100%)

---

## 2. Temuan 1 (BB-09) - NIK/Email Duplikat, Bukan Bug (Keputusan Desain)

### 2.1 Deskripsi

Rencana pengujian (`rule-ai/plan-sprint-8.md`) menuliskan ekspektasi bahwa
pendaftaran dengan NIK atau email yang **sudah terdaftar harus ditolak**.
Ketika pengujian dilakukan, sistem justru **menerima** pendaftaran kedua dengan
identitas yang sama persis.

Pada titik ini sempat ditafsirkan sebagai bug, dan pernah dibuat perbaikannya
(validation `unique` + unique index di basis data). Setelah berdiskusi dengan
pemilik sistem, kesimpulannya berubah.

### 2.2 Hasil Pengujian

| Aspek                  | Ekspektasi plan (semula)     | Hasil Aktual                                     | Status |
| ---------------------- | ---------------------------- | ------------------------------------------------ | ------ |
| Email duplikat ditolak | Validasi gagal + pesan jelas | Email `tes.bb@example.com` terkirim 2x, diterima | FAIL   |
| NIK duplikat ditolak   | Validasi gagal + pesan jelas | NIK `3273051234567890` tersimpan 2x              | FAIL   |

### 2.3 Pembahasan - Kenapa Bukan Bug

Pertanyaan yang harus dijawab bukan "apakah duplikat itu boleh terjadi", tapi
"apakah aturan main sistem ini mengizinkan peserta mendaftar lebih dari sekali".

Jawabannya: **memang iya, dan itu memang disengaja.**-Alasannya:

1. **Sistem ini bukan sistem identitas.** SIM PKL Elmuna tidak memverifikasi
   siapa pengguna. Tidak ada login peserta, tidak ada proses verifikasi NIK
   seperti pada sistem RTS/RDOIVD. NIK dan email di sini functioning sebagai
   **data administrative peserta** yang diisi sendiri pada formulir.

2. **Registrasi ulang adalah kebutuhan nyata.** Seorang peserta PKL bisa:
    - Mengulang PKL di tahun berikutnya (PKL berbeda, periode berbeda)
    - Mengikuti PKL kedua di instansi berbeda
    - Mengganti nama dengan SKU/Nama orang tua setelah memperbaiki data

    Ketiganya **wajib dimungkinkan** oleh sistem. Menolaknya hanya akan
    memindahkan masalah: peserta akan mengarang NIK atau email palsu agar
    lolos, dan itu justru **lebih buruk** daripada membiarkan duplikat.

3. **Risiko riil ada di tabel sertifikat, bukan di tabel peserta.** Akar
   masalah yang-benar-benar perlu dijaga adalah satu orang tidak boleh
   mendapat **dua sertifikat PKL untuk periode yang sama**. Itu dicegah di
   modul sertifikat, bukan dengan mengunci pendaftaran peserta.

4. **Memvalidasi NIK secara online tidak realistis.** NIK bukan email - tidak ada
   API publik yang bisa dikonfirmasi statusnya tanpadatabasezf kep sensitivitiesduyanewaan yang tidak ada di sistem ini. Menempelkan aturan `unique` pada NIK sebenarnya
   memberi **rasa aman semu** (false sense of security) tanpa benar-benar
   memverifikasi apa pun.

### 2.4 Tindakan

Seluruh perbaikan BB-09 **dibatalkan dan dikembalikan**:

- `app/Http/Requests/PendaftaranRequest.php` - aturan `unique` pada `nik` dan
  `email` serta pesan `nik.unique` / `email.unique` **dihapus**:
    ```php
    'nik' => 'required|digits:16',
    'email' => 'required|email|max:255',
    ```
- `database/migrations/2025_01_01_000003_add_unique_nik_email_to_tb_peserta_pkl_table.php` -
  migration **dihapus** (sudah di-rollback lebih dulu, lalu file-nya dihapus).
  `SHOW INDEX FROM tb_peserta_pkl` -> `count = 0`, tidak ada batasan unik
  tersisa.
- `rule-ai/plan-sprint-8.md` BB-09 diperbarui: ekspektasi menjadi **"Diterima"**
  dengan alasan \"Duplikat NIK/email disengaja\".
- Data uji duplikat dihapus, `tanggal_mulai_pkl` peserta uji dipulihkan.

### 2.5 Hasil Retest

| Uji                                       | Hasil                                              | Status |
| ----------------------------------------- | -------------------------------------------------- | ------ |
| Pendaftaran ulang dengan NIK + email sama | **Berhasil** (2 baris dengan `tes.bb@example.com`) | PASS   |
| Constraint DB menolak duplikat            | Tidak ada (sesuai desain)                          | PASS   |
| Pendaftaran pertama dengan data unik      | Tetap berhasil, tidak ada regresi                  | PASS   |
| `migrate:status`                          | Hanya 5 migration, semuanya `Ran`                  | PASS   |

---

## 3. Bug 2 (BB-14) - Kartu Statistik Dashboard Selalu `0`

### 3.1 Deskripsi

Tiga kartu statistik di halaman `/admin/dashboard` (Menunggu Validasi, Peserta
Diterima, Sertifikat Dibuat) **selalu menampilkan angka `0`**, berapa pun jumlah
data yang sebenarnya di dalam basis data.

### 3.2 Langkah Reproduksi

1. Login sebagai admin, buka `/admin/dashboard`
2. Pastikan basis data punya peserta (2 peserta berstatus Pending pada saat
   pengujian)
3. Lihat ketiga kartu statistik
4. Hasil: ketiganya menampilkan `0`

### 3.3 Hasil Pengujian

| Aspek             | Ekspektasi              | Hasil Aktual                        | Status |
| ----------------- | ----------------------- | ----------------------------------- | ------ |
| Menunggu Validasi | Jumlah peserta Pending  | `0` (padahal ada 2 peserta Pending) | FAIL   |
| Peserta Diterima  | Jumlah peserta Diterima | `0`                                 | FAIL   |
| Sertifikat Dibuat | Jumlah sertifikat       | `0`                                 | FAIL   |

### 3.4 Analisis Penyebab

Ternyata masalahnya **bukan** di dalam view, melainkan di route.

**`routes/web.php`** mengirim view tanpa data sama sekali:

```php
// SEBELUM - view dipanggil tanpa data
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');
```

Karena tidak ada variabel yang dikirim, angka hard-coded di dalam view yang
selalu tampil:

```blade
{{-- resources/views/admin/dashboard.blade.php --}}
{{-- Kartu statistik placeholder - diisi pada Sprint 4 & 5 --}}
<h2 class="fw-bold mb-0" style="color:#123B63;">0</h2>
<h2 class="fw-bold mb-0" style="color:#123B63;">0</h2>
<h2 class="fw-bold mb-0" style="color:#F47B20;">0</h2>
```

Catatan pada view sendiri sudah memberi petunjuk: _"placeholder - diisi pada Sprint
4 & 5"_. Angka `0` memang ditulis sebagai sementara sejak Sprint 2, dan tidak
pernah diganti ketika modul Sprint 4 (Penerimaan) dan Sprint 5 (Data Peserta)
sudah selesai. Ini kesalahan **jadwal pengerjaan**: Sprint 3 (dashboard) selesai
lebih dulu daripada Sprint 4 dan Sprint 5 yang menjadi sumber datanya.

### 3.5 Perbaikan

#### Bagian route - hitung agregat di sumber data

`routes/web.php` ditambah import model dan computation:

```php
use App\Models\PesertaPkl;
use App\Models\SertifikatPkl;

// ...

Route::get('/dashboard', function () {
    return view('admin.dashboard', [
        'totalMenunggu' => PesertaPkl::where('status_pendaftaran', 'pending')->count(),
        'totalDiterima' => PesertaPkl::where('status_pendaftaran', 'diterima')->count(),
        'totalSertifikat' => SertifikatPkl::count(),
    ]);
})->name('dashboard');
```

`count()` dipakai, bukan `get()->count()`, agar basis data hanya mengembalikan
satu baris angka. Tiga query ringan, tidak ada N+1.

#### Bagian view - tampilkan variabel

```blade
{{-- resources/views/admin/dashboard.blade.php --}}
{{-- Kartu statistik --}}
<h2 class="fw-bold mb-0" style="color:#123B63;">{{ $totalMenunggu }}</h2>
<h2 class="fw-bold mb-0" style="color:#123B63;">{{ $totalDiterima }}</h2>
<h2 class="fw-bold mb-0" style="color:#F47B20;">{{ $totalSertifikat }}</h2>
```

Komentar placeholder juga dihapus supaya tidak menyesatkan pembaca kode di
masa depan.

### 3.6 Hasil Retest

| Uji                                           | Hasil                               | Status |
| --------------------------------------------- | ----------------------------------- | ------ |
| Data uji: 0 Pending, 2 Diterima, 2 Sertifikat | Dashboard menampilkan **0 / 2 / 2** | PASS   |
| Angka berubah sesuai perubahan data           | Angka mengikuti basis data          | PASS   |
| View tidak error saat data kosong             | `0` tampil normal, tidak exception  | PASS   |

**Catatan arsitektur (batas-ceiling):** perhitungan masih berada di dalam
closure route. Untuk aplikasi yang tumbuh, logika ini sebaiknya dipindah ke
`DashboardController`. Untuk skala skripsi saat ini, closure route sudah cukup dan
menghemat satu file.

---

## 4. Bug 3 (BB-30) - Flash Peringatan `gagal` Tidak Tampil

### 4.1 Deskripsi

Ketika admin menekan tombol **Kirim Jadwal** untuk peserta yang belum memiliki
tanggal mulai PKL, sistem **tidak mengirim notifikasi** (perilaku benar), tetapi
**tidak menampilkan pesan apa pun**. Tombol seakan tidak melakukan apa-apa.

### 4.2 Langkah Reproduksi

1. Login admin, buka `/admin/data-peserta`
2. Cari peserta berstatus Diterima yang `tanggal_mulai_pkl`-nya kosong
3. Klik tombol **Kirim Jadwal**
4. Hasil: tidak ada notifikasi, tidak ada pesan, tidak ada perubahan halaman

### 4.3 Hasil Pengujian

| Aspek                | Ekspektasi                        | Hasil Aktual                                           | Status |
| -------------------- | --------------------------------- | ------------------------------------------------------ | ------ |
| Tanggal mulai terisi | Email + WA terkirim, flash sukses | Email + WA terkirim (log `Notifikasi jadwal ...`)      | PASS   |
| Tanggal mulai kosong | Flash gagal tampil, tidak kirim   | Tidak kirim (benar), tapi flash gagal **tidak tampil** | FAIL   |

### 4.4 Analisis Penyebab

Ini adalah bug khas yang sering muncul pada pola **flash message di Laravel**.

Controller **sudah benar**. `app/Http/Controllers/DataPesertaController.php`
baris 75-82 mengirim pesan dengan key `gagal`:

```php
public function kirimJadwal($id)
{
    $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id);

    if (! $peserta->tanggal_mulai_pkl) {
        return redirect()
            ->route('data-peserta.index')
            ->with('gagal', 'Jadwal PKL "' . $peserta->nama . '" belum lengkap. Isi tanggal mulai dulu.');
    }

    // ...
}
```

Masalahnya ada di **view `data-peserta/index.blade.php` yang hanya merender dua
key flash saja**:

```blade
@if (session('sukses'))
    <div class="alert alert-success">{{ session('sukses') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
```

Controller mengirim dengan key `gagal`, sedangkan view mencari key `error`.
**Keduanya tidak pernah bertemu** - pesan terkirim ke sesi, tapi tidak ada satu
pun `session('gagal')` di seluruh view.

Konsekuensi lebih luas: pesan `gagal` yang tidak pernah dirender akan tetap
menempel di sesi sampai kedaluwarsa. Kalau nanti ada halaman lain yang
mengambil flash `gagal` tanpa sengaja, pesan basi bisa muncul di tempat yang
salah.

### 4.5 Perbaikan

Satu blok baru di `resources/views/admin/data-peserta/index.blade.php`, tepat
setelah blok `session('error')`:

```blade
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if (session('gagal'))
    <div class="alert alert-warning">{{ session('gagal') }}</div>
@endif
```

Dipakai `alert-warning` (kuning) karena kondisi ini bukan kegagalan fatal - admin
hanya perlu melengkapi data, lalu menekan tombol lagi. Warna merah
(`alert-danger`) sebaiknya disimpan untuk hal yang benar-benar salah.

**Sudah di-scan:** `grep` seluruh `resources/views/` dan `app/` memastikan tidak
ada key flash lain yang belum dirender. Hanya ada tiga key: `sukses`, `error`,
`gagal` - ketiganya sekarang tampil.

### 4.6 Hasil Retest

| Uji                              | Hasil                                                                                 | Status |
| -------------------------------- | ------------------------------------------------------------------------------------- | ------ |
| Kirim jadwal tanpa tanggal mulai | Flash **"Jadwal PKL "Tes Peserta BB" belum lengkap. Isi tanggal mulai dulu."** tampil | PASS   |
| Tombol Kirim Jadwal tetap ada    | Admin bisa langsung melengkapi data lalu mencoba lagi                                 | PASS   |
| Pesan sukses tetap tampil normal | Tidak ada interferensi dengan flash `sukses`                                          | PASS   |

---

## 5. Temuan 4 (BB-25) - Validasi Tanggal Dipindah ke Titik Aksi

### 5.1 Deskripsi

Rencana pengujian awal menuliskan ekspektasi untuk BB-25 sebagai: "Edit peserta

- tanggal mulai kosong, simpan" menghasilkan "**Tersimpan (tidak ada notifikasi
  otomatis)**".

Implementasi pertama tidak sesuai: form edit mewajibkan tanggal PKL
(`required`), sehingga skenario simpan-tanpa-tanggal ditolak dengan pesan
"Tanggal mulai PKL wajib diisi."

Setelah dibahas, keputusan dibalik: tanggal PKL **opsional di form edit**, dan
kewajibannya dipindah ke titik aksi - saat admin menekan **Kirim Jadwal** dan
**Buat Sertifikat**.

### 5.2 Hasil Pengujian

| Aspek                      | Ekspektasi (semula) | Ekspektasi (revisi)                         | Status |
| -------------------------- | ------------------- | ------------------------------------------- | ------ |
| Simpan edit tanpa tanggal  | Ditolak validasi    | **Tersimpan** (tanpa error per field)       | PASS   |
| Kirim Jadwal tanpa tanggal | Error validasi form | Flash "Isi tanggal mulai dulu"              | PASS   |
| Buat Sertifikat tanpa tgl  | Error validasi form | Flash "Mohon isi tanggal mulai dan selesai" | PASS   |

### 5.3 Analisis - Kenapa Kewajiban Dipindah

Wajibnya tanggal PKL memang ada, tapi **bukan di form edit**:

1. **Proses edit bukan proses utama.** Admin sering membuka form edit hanya
   untuk memperbaiki satu field (misalnya alamat atau nama orang tua). Memaksa
   mengisi tanggal PKL yang belum diketahui membuat pekerjaan rutin terasa repot.

2. **Kewajiban ada di tempat yang benar.** Tanggal PKL baru relevan saat jadwal
   dikirim ke peserta. Karena itu pesan error sebaiknya muncul di titik itu,
   dalam bentuk yang bisa langsung ditindaklanjuti admin.

3. **Form edit jadi lebih jujur.** Field opsional ditandai opsional (tanpa `*`),
   disertai helper text yang menjelaskan kapan wajibnya diisi. Form yang
   menandai field wajib padahal opsional menghasilkan data tidak konsisten.

### 5.4 Tindakan

| File                                                | Perubahan                                                           |
| --------------------------------------------------- | ------------------------------------------------------------------- |
| `app/Http/Requests/PesertaPklUpdateRequest.php`     | `tanggal_mulai_pkl` / `tanggal_selesai_pkl` menjadi `nullable`      |
| `resources/views/admin/data-peserta/edit.blade.php` | Tanda `*` dihapus; helper text "Opsional" ditambahkan               |
| `app/Http/Controllers/SertifikatPklController.php`  | Guard di `create()`: peserta tanpa tanggal -> flash "Mohon isi ..." |
| `app/Http/Controllers/DataPesertaController.php`    | Guard di `kirimJadwal()` sudah ada, tidak berubah                   |
| `rule-ai/plan-sprint-8.md`                          | Ekspektasi BB-25 menjadi "Tersimpan"                                |

### 5.5 Pelajaran

Ekspektasi pengujian tidak pernah final. Saat rencana ditulis, cara penalaran
tentang "field mana yang wajib" bisa berubah karena konteks sistem menjadi lebih
jelas. Yang penting dokumen dan kode **selalu sinkron** - ketika ekspektasi
berubah, keduanya diperbarui di sprint yang sama.

---

## 6. File yang Diubah

Total: **5 file sumber diubah**, **1 migration dibuat lalu dihapus**.

| File                                                      | Tipe                                 | Temuan |
| --------------------------------------------------------- | ------------------------------------ | ------ |
| `app/Http/Requests/PendaftaranRequest.php`                | Diubah                               | 1      |
| `app/Http/Requests/PesertaPklUpdateRequest.php`           | Diubah                               | 4      |
| `app/Http/Controllers/SertifikatPklController.php`        | Diubah                               | 4      |
| `routes/web.php`                                          | Diubah                               | 2      |
| `resources/views/admin/dashboard.blade.php`               | Diubah                               | 2      |
| `resources/views/admin/data-peserta/index.blade.php`      | Diubah                               | 3      |
| `resources/views/admin/data-peserta/edit.blade.php`       | Diubah                               | 4      |
| `database/migrations/2025_01_01_000003_..._nik_email.php` | Dibuat **lalu dihapus** (dibatalkan) | 1      |

Tidak ada dependency baru. Tidak ada perubahan skema tabel - batasan `unique` yang
semula ditambahkan sudah di-rollback, `SHOW INDEX FROM tb_peserta_pkl` ->
`count = 0`.

---

## 7. Verifikasi Akhir

| Pemeriksaan         | Perintah                         | Hasil             |
| ------------------- | -------------------------------- | ----------------- |
| Status migration    | `php artisan migrate:status`     | 5 migration `Ran` |
| Index unik DB       | `SHOW INDEX FROM tb_peserta_pkl` | `count = 0`       |
| Unit test           | `./vendor/bin/phpunit`           | OK (2 tests)      |
| Gaya kode           | `./vendor/bin/pint`              | Bersih            |
| Cache               | `php artisan optimize:clear`     | Sukses            |
| Uji ulang Black Box | BB-09, BB-14, BB-25, BB-30       | 4/4 PASS          |

---

## 8. Kesimpulan

Dari 48 test case Black Box, **2 bug fungsional** ditemukan dan seluruhnya
diperbaiki:

- **BB-14** adalah effect of placeholder yang tertinggal dari sprint sebelumnya.
  Diperbaiki dengan mengirim agregat dari route ke view.
- **BB-30** adalah bug penampungan pesan - logika sudah benar, hanya tampilan
  yang hilang. Diperbaiki dengan beberapa baris di view.

Dua temuan lain berakhir sebagai **keputusan desain**, bukan bug:

- **BB-09** (NIK/email duplikat) dibiarkan. Peserta memang boleh mendaftar
  ulang, dan sistem ini bukan sistem verifikasi identitas.
- **BB-25** (tanggal kosong di form edit) kini diizinkan; kewajiban diisi
  dipindahkan ke titik aksi "Kirim Jadwal" dan "Buat Sertifikat" di mana
  tanggal itu benar-benar dipakai.

Tidak ada perubahan arsitektur dan tidak ada perubahan skema basis data, sehingga
risiko regresi sangat kecil. Tidak ditemukan bug pada modul Login (A3),
Penerimaan (A5), Sertifikat (A7), maupun Pengaturan (A8) - semuanya langsung
PASS.

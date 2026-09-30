# INSTRUMEN UAT — SISTEM INFORMASI MANAJEMEN PKL ELMUNA

Metode: **User Acceptance Test (UAT)** skala **Likert 5 poin**.
Sasaran: 3 admin (staf dinas) + 5 peserta PKL.

## Petunjuk Pengisian

1. Kuesioner ini berisi **14 pernyataan** tentang sistem SIM PKL Elmuna.
2. Pilih **satu** jawaban yang paling sesuai dengan pendapat Bapak/Bunda:
    - **1** = Sangat Tidak Setuju
    - **2** = Tidak Setuju
    - **3** = Netral
    - **4** = Setuju
    - **5** = Sangat Setuju
3. Tidak ada jawaban benar/salah — semua pendapat yang jujur dihargai.
4. Isi identitas singkat, lalu beri tanda centang (✓) pada kolom skor.

## Identitas Responden

| No  | Nama | Peran (Admin / Peserta) | Tanggal Pengisian |
| --- | ---- | ----------------------- | ----------------- |
| R1  |      |                         |                   |
| R2  |      |                         |                   |
| R3  |      |                         |                   |
| R4  |      |                         |                   |
| R5  |      |                         |                   |

## A. Pernyataan untuk Admin (UAT-01 s.d. UAT-09)

| No     | Pernyataan                                            | 1   | 2   | 3   | 4   | 5   |
| ------ | ----------------------------------------------------- | --- | --- | --- | --- | --- |
| UAT-01 | Tampilan sistem menarik dan konsisten                 | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-02 | Menu mudah dipahami dan dinavigasi                    | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-03 | Proses penerimaan peserta PKL mudah dilakukan         | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-04 | Pengelolaan data peserta PKL mudah dilakukan          | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-05 | Pembuatan & pengiriman sertifikat mudah dilakukan     | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-06 | Notifikasi Email & WhatsApp sangat membantu pekerjaan | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-07 | Sistem merespons cepat saat dioperasikan              | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-08 | Data peserta & sertifikat tersimpan dengan benar      | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-09 | Secara keseluruhan sistem ini layak digunakan         | ☐   | ☐   | ☐   | ☐   | ☐   |

## B. Pernyataan untuk Peserta PKL (UAT-10 s.d. UAT-14)

| No     | Pernyataan                                  | 1   | 2   | 3   | 4   | 5   |
| ------ | ------------------------------------------- | --- | --- | --- | --- | --- |
| UAT-10 | Halaman pendaftaran PKL mudah diisi         | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-11 | Informasi status pendaftaran saya jelas     | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-12 | Notifikasi jadwal PKL jelas & bermanfaat    | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-13 | Sertifikat PKL mudah diakses & dicetak      | ☐   | ☐   | ☐   | ☐   | ☐   |
| UAT-14 | Secara keseluruhan sistem ini membantu saya | ☐   | ☐   | ☐   | ☐   | ☐   |

## Cara Rekapitulasi

1. Pindahkan skor ke `rule-ai/data-uat.csv` dengan header:
   `id,peran,uat01,uat02,...,uat14`
2. Jalankan kalkulator:

```bash
php rule-ai/uat-rekap.php
```

3. Salin output ke `hasil-pengujian-sprint-8.md` Section B.

## Kriteria Penilaian

| Interval    | Kategori     |
| ----------- | ------------ |
| 4,21 – 5,00 | Sangat Layak |
| 3,41 – 4,20 | Layak        |
| 2,61 – 3,40 | Cukup Layak  |
| 1,81 – 2,60 | Kurang Layak |
| 1,00 – 1,80 | Tidak Layak  |

Sistem dinyatakan **layak** jika rata-rata keseluruhan ≥ **3,41**.

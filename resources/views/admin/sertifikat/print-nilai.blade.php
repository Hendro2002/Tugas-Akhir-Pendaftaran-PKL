{{--
    CETAK PRINT NILAI — halaman web untuk dicetak langsung di browser.
    Hanya halaman daftar nilai (belakang sertifikat).
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Nilai — {{ $sertifikat->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
        }

        .halaman {
            width: 297mm;
            height: 210mm;
            padding: 18mm 22mm;
        }

        .judul-nilai {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            margin: 6mm 0 8mm;
        }

        .table-nama {
            margin: 0 auto 8mm;
            border-collapse: collapse;
            font-size: 18px;
        }

        .table-nama td {
            padding: 2mm 4mm;
        }

        .table-nama td.label {
            width: 45mm;
        }

        .table-nama td.titik-dua {
            width: 6mm;
            text-align: center;
        }

        .table-nilai {
            margin: 0 auto;
            border-collapse: collapse;
            font-size: 16px;
            width: 170mm;
        }

        .table-nilai th,
        .table-nilai td {
            border: 1px solid #000;
            padding: 3mm 4mm;
            text-align: center;
        }

        .table-nilai th {
            height: 14mm;
        }

        .table-nilai td.mapel {
            text-align: left;
            padding-left: 8mm;
        }

        .table-nilai td.kolom-no {
            width: 14mm;
        }

        .table-nilai td.kolom-nilai {
            width: 26mm;
        }

        .table-nilai td.kolom-ket {
            width: 42mm;
        }

        .baris-bawah {
            display: flex;
            justify-content: space-between;
            margin-top: 10mm;
        }

        .tabel-keterangan {
            border-collapse: collapse;
            font-size: 15px;
        }

        .tabel-keterangan td {
            padding: 1.5mm 5mm;
        }

        .tabel-keterangan td.judul-ket {
            font-weight: bold;
            padding-bottom: 3mm;
        }

        .tanda-tangan {
            text-align: center;
            font-size: 15px;
            margin-right: 8mm;
        }

        .tanda-tangan img {
            width: 34mm;
            margin: 2mm 0;
        }

        .tanda-tangan .nama-ttd {
            font-weight: bold;
        }

        .toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 8px;
            text-align: center;
            background: #123B63;
        }

        .toolbar button {
            border: none;
            border-radius: 8px;
            padding: 6px 16px;
            background: #F47B20;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }

        @media print {
            .toolbar {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Cetak Halaman Ini</button>
    </div>

    <div class="halaman">
        @include('admin.sertifikat._nilai')
    </div>
</body>

</html>

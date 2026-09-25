{{--
    CETAK PRINT DEPAN — halaman web untuk dicetak langsung di browser.
    Hanya tulisan halaman depan, TANPA background kertas dan tanpa foto
    (kertas fisik sudah didesain, foto dipasang manual).
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Print Depan — {{ $sertifikat->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
        }

        .halaman {
            width: 297mm;
            height: 210mm;
            padding: 18mm 22mm;
            position: relative;
        }

        .depan {
            text-align: center;
        }

        .depan .nomor {
            font-weight: bold;
            font-size: 16px;
            margin-top: 4mm;
        }

        .depan .diberikan {
            font-size: 21px;
            font-weight: bold;
            margin: 10mm 0 6mm;
        }

        .depan table.identitas {
            margin: 0 auto;
            border-collapse: collapse;
        }

        .depan table.identitas td {
            font-weight: bold;
            font-size: 16px;
            padding: 1.5mm 0;
            text-align: left;
        }

        .depan table.identitas td.titik {
            text-align: center;
            padding: 0 3mm;
        }

        .depan .telah {
            margin-top: 8mm;
            font-size: 16px;
            line-height: 8mm;
        }

        .depan .lulus {
            margin-top: 4mm;
            font-size: 16px;
            font-weight: bold;
        }

        .kolom-ttd {
            position: absolute;
            right: 30mm;
            bottom: 26mm;
            text-align: center;
            font-size: 14px;
        }

        .kolom-ttd img {
            width: 22mm;
            height: 22mm;
            margin: 2mm 0;
        }

        .nama-direktur {
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            text-decoration: underline;
        }

        .jabatan {
            font-size: 11px;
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

    <div class="halaman depan">
        <p class="nomor">No : {{ $sertifikat->nomor_sertifikat }}</p>

        <p class="diberikan">Diberikan Kepada :</p>

        <table class="identitas">
            <tr>
                <td>Nama</td>
                <td class="titik">:</td>
                <td>{{ $sertifikat->nama }}</td>
            </tr>
            <tr>
                <td>Tempat, tanggal lahir</td>
                <td class="titik">:</td>
                <td>{{ $sertifikat->tempat_lahir }},
                    {{ $sertifikat->tanggal_lahir?->isoFormat('DD MMMM Y') }}</td>
            </tr>
            <tr>
                <td>Nomor Induk Siswa</td>
                <td class="titik">:</td>
                <td>{{ $sertifikat->nis }}</td>
            </tr>
        </table>

        <div class="telah">
            <p>Telah Menyelesaikan Praktik Kerja Lapangan (PKL)</p>
            <p>yang diselenggarakan oleh LKP ELMUNA dari tanggal
                {{ $sertifikat->tanggal_mulai_pkl?->isoFormat('DD MMMM Y') }}
                sampai
                {{ $sertifikat->tanggal_selesai_pkl?->isoFormat('DD MMMM Y') }}
            </p>
        </div>
        <p class="lulus">dan dinyatakan : LULUS</p>

        <div class="kolom-ttd">
            <p>Kebumen, {{ $sertifikat->tanggal_terbit?->isoFormat('DD MMMM Y') }}</p>
            <p>LKP ELMUNA</p>
            <img src="{{ asset('img/tanda_tangan.webp') }}" alt="Tanda tangan Direktur">
            <p class="nama-direktur">MUHDORI, A. Md. T., S. Tr. Kom</p>
            <p class="jabatan">DIREKTUR</p>
        </div>
    </div>
</body>

</html>

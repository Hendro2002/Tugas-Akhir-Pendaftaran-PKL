{{--
    CETAK SERTIFIKAT — halaman web untuk dicetak langsung di browser
    (window.print()), 2 halaman A4 landscape:
    halaman 1 = sertifikat (depan) dengan background sertifikat.webp,
    halaman 2 = daftar nilai (belakang).

    Untuk print browser: background HARUS diaktifkan di dialog print
    (Background graphics / -webkit-print-color-adjust: exact).
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Sertifikat — {{ $sertifikat->nama }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            background: #fff;
        }

        .halaman {
            width: 297mm;
            height: 210mm;
            padding: 18mm 22mm;
            position: relative;
            overflow: hidden;
        }

        .pemisah-halaman {
            page-break-after: always;
        }

        /* ===== Halaman depan ===== */
        .depan {
            text-align: center;
            background-image: url("{{ asset('img/sertifikat.webp') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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

        .depan .kolom-ttd {
            position: absolute;
            right: 30mm;
            bottom: 26mm;
            text-align: center;
            font-size: 14px;
        }

        .depan .kolom-ttd img {
            width: 22mm;
            height: 22mm;
            margin: 2mm 0;
        }

        .depan .nama-direktur {
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            text-decoration: underline;
        }

        .depan .jabatan {
            font-size: 11px;
        }

        /* ===== Halaman nilai (memakai style dari _nilai.blade.php) ===== */
        .halaman-nilai {
            font-family: 'Times New Roman', Times, serif;
        }

        .judul-nilai {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            margin: 2mm 0 5mm;
        }

        .table-nama {
            margin: 0 auto 5mm;
            border-collapse: collapse;
            font-size: 16px;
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
            font-size: 14px;
            width: 170mm;
        }

        .table-nilai th,
        .table-nilai td {
            border: 1px solid #000;
            padding: 2mm 4mm;
            text-align: center;
        }

        .table-nilai th {
            height: 10mm;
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
            width: 100%;
            margin-top: 6mm;
        }

        .baris-bawah td {
            vertical-align: top;
        }

        .baris-bawah td.kolom-ket {
            width: 90mm;
        }

        .baris-bawah td.kolom-ttd {
            text-align: center;
        }

        .tabel-keterangan {
            border-collapse: collapse;
            font-size: 13px;
        }

        .tabel-keterangan td {
            padding: 1mm 5mm;
        }

        .tabel-keterangan td.judul-ket {
            font-weight: bold;
            padding-bottom: 2mm;
        }

        .tanda-tangan {
            text-align: center;
            font-size: 13px;
            margin-right: 8mm;
        }

        .tanda-tangan img {
            width: 28mm;
            margin: 1mm 0;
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

            .halaman {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Cetak Halaman Ini</button>
    </div>

    {{-- Hanya auto-print jika dibuka langsung (bukan di-embed di halaman Lihat) --}}
    @if (request()->query('preview') !== '1')
        <script>
            if (window.self === window.top) {
                window.print();
            }
        </script>
    @endif

    {{-- ===== Halaman 1: Sertifikat (depan) ===== --}}
    <div class="halaman depan pemisah-halaman">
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

    {{-- ===== Halaman 2: Daftar Nilai (belakang) ===== --}}
    <div class="halaman">
        @include('admin.sertifikat._nilai')
    </div>
</body>

</html>

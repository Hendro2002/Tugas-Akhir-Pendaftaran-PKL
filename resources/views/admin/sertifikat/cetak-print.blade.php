<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ url('/bootstrap-5.1.3-dist/css/bootstrap.min.css') }}" />
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <title>Elmuna_Sertifikat_PKL_{{ str_replace(' ', '_', $sertifikat->nama) }}</title>
    <link rel="stylesheet" href="{{ url('/bootstrap-5.1.3-dist/css/bootstrap.min.css') }}" />
    <style>
        /* Halaman cetak mandiri siswa: A4 landscape, tanpa margin browser. */
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            margin: 0;
        }

        /* CSS untuk background gambar */
        .background-custom {
            background-image: url("{{ asset('img/sertifikat.webp') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 210mm;
            width: 297mm;
            /* Atur tinggi sesuai kebutuhan */
        }

        .nomor_serti {
            font-weight: bold;
            font-family: Arial;
            font-size: 16px;
        }

        .diberikan {
            font-family: 'Arial';
            font-size: 21px;
            font-weight: bold;
        }

        .sertifikat tr td {
            font-family: Arial;
            font-weight: bold;
            font-size: 16px;
        }

        .telah {
            /* font-family: 'Monotype Corsiva'; */
            font-family: 'Arial';
            line-height: 3px;
            /* font-style: italic; */
        }

        .mbuh {
            font-family: Arial;
            font-size: 16px;
        }

        .mbuh p {
            margin-bottom: 0;
        }

        .tanda_tangan {
            margin-top: 3px;
            margin-bottom: 5px;
            width: 15mm;
            height: 15mm;
        }

        .nama_direk {
            font-family: 'Times New Roman';
        }

        .direk {
            font-size: 10px;
            margin-top: -5px;
        }

        .foto {
            width: 3cm;
            height: 4cm;
            border: 1px solid black;
        }



        /* Aturan print untuk menjaga background muncul saat dicetak */
        @media print {
            .background-custom {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }

            /* Bootstrap .row pakai margin negatif, membuat isi melebar melewati
               297mm dan memunculkan halaman kosong. Padding container-fluid
               juga menambah 12px. Keduanya dimatikan saat print. */
            .background-custom {
                padding: 0 !important;
            }

            .background-custom .row {
                margin: 0 !important;
            }
        }

        /* Halaman 2: daftar nilai (belakang sertifikat) */
        .halaman-nilai {
            height: 210mm;
            width: 297mm;
            padding: 20mm;
            font-family: "Times New Roman", Times, serif;
        }

        .halaman-nilai .judul {
            font-size: 40px;
            font-weight: bolder;
            margin: 0px;
        }

        .halaman-nilai .table-nama {
            font-size: 20px;
            width: 400px;
        }

        .halaman-nilai .table-nama tr td {
            padding: 5px;
        }

        .halaman-nilai .table-nama .table-nama-class {
            width: 35%;
        }

        .halaman-nilai .table-nama .table-nama-char {
            width: 5%;
            text-align: center;
        }

        .halaman-nilai .table-nama .table-nama-value {
            width: 60%;
        }

        .halaman-nilai .table-nilai {
            font-size: 18px;
            width: 800px;
        }

        .halaman-nilai .table-nilai tr td {
            border: 1px black solid;
            padding: 5px;
            text-align: center;
        }

        .halaman-nilai .custom-height {
            height: 80px;
        }

        .halaman-nilai .table-nilai .mapel {
            text-align: left;
            padding-left: 20px;
        }

        .halaman-nilai .tabel-keterangan tr td {
            padding: 5px;
            border: 0px;
        }

        .halaman-nilai .keterangan,
        .halaman-nilai .signature {
            padding: 20px;
        }

        .halaman-nilai .tanda-tangan img {
            width: 50%;
        }

        .pemisah-halaman {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <div class="container-fluid background-custom d-flex justify-content-center pemisah-halaman">
        <div class="row">
            <div class="col-md-12 my-0">
                <center>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <p class="mt-1 nomor_serti">No : {{ $sertifikat->nomor_sertifikat }}</p>
                    <p class="my-3 diberikan">Diberikan Kepada :</p>
                    <p>
                    <table class="sertifikat">
                        <tr>
                            <td>Nama</td>
                            <td> &nbsp;:&nbsp; </td>
                            <td>{{ $sertifikat->nama }}</td>
                        </tr>
                        <tr>
                            <td>Tempat, tanggal lahir</td>
                            <td> &nbsp;:&nbsp; </td>
                            <td>{{ $sertifikat->tempat_lahir }},
                                {{ $sertifikat->tanggal_lahir->isoFormat('DD MMMM Y') }}</td>
                        </tr>
                        <tr>
                            <td>Nomor Induk Siswa</td>
                            <td> &nbsp;:&nbsp; </td>
                            <td>{{ $sertifikat->nis }}
                            </td>
                        </tr>
                    </table>
                    </p>
                    <div class="telah">
                        <p>Telah Menyelesaikan Praktek Kerja Lapangan (PKL)</p>
                        <p>yang diselenggarakan oleh LKP ELMUNA dari tanggal
                            {{ $sertifikat->tanggal_mulai_pkl->isoFormat('DD MMMM Y') }}
                            sampai
                            {{ $sertifikat->tanggal_selesai_pkl->isoFormat('DD MMMM Y') }}
                        </p>
                        <p>dan dinyatakan : LULUS</p>
                    </div>
                </center>
            </div>
            <div class="col-md-6"></div>
            <div class="col-md-2 foto"></div>
            <div class="col-md-4 mb-5 mbuh">
                <center>
                    <p>Kebumen, {{ now()->isoFormat('dddd, DD MMMM Y') }}</p>
                    <p>LKP ELMUNA</p>
                    <img src="{{ asset('img/qr.webp') }}" alt="" class="tanda_tangan">
                    <p class="nama_direk"><b><u>MUHDORI, A. Md. T., S. Tr. Kom</u></b></p>
                    <p class="direk">DIREKTUR</p>
                </center>
            </div>
        </div>
    </div>

    {{-- ===== Halaman 2: Daftar Nilai (belakang sertifikat) ===== --}}
    <div class="container-fluid halaman-nilai">
        <center>
            <p class="judul">Daftar Nilai Ujian</p>
        </center>
        <table class="layout">
            <tr>
                <td colspan="2">
                    <center>
                        <table class="table-nama">
                            <tr>
                                <td class="table-nama-class">Nama</td>
                                <td class="table-nama-char">:</td>
                                <td class="table-nama-value">{{ $sertifikat->nama }}</td>
                            </tr>
                            <tr>
                                <td>No. Induk</td>
                                <td>:</td>
                                <td>{{ $sertifikat->nis }}</td>
                            </tr>
                        </table>
                    </center>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <center>
                        <div class="table-container">
                            <table class="table-nilai">
                                <tr>
                                    <td class="custom-height custom-width-1">No.</td>
                                    <td class="custom-width-2">MATA PELAJARAN</td>
                                    <td class="custom-width-3">NILAI</td>
                                    <td class="custom-width-4">KETERANGAN</td>
                                </tr>
                                @for ($i = 1; $i <= 5; $i++)
                                    @php
                                        $mapel = $sertifikat->{'mata_pelajaran' . $i};
                                        $hasil = $sertifikat->{'hasil' . $i};
                                        $ket = null;
                                        if ($hasil !== null && $hasil !== '') {
                                            if ($hasil >= 86) {
                                                $ket = 'Memuaskan';
                                            } elseif ($hasil >= 75) {
                                                $ket = 'Baik';
                                            } elseif ($hasil >= 65) {
                                                $ket = 'Cukup';
                                            } elseif ($hasil >= 55) {
                                                $ket = 'Kurang';
                                            } else {
                                                $ket = 'Tidak Lulus';
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $i }}.</td>
                                        <td class="mapel">{{ $mapel }}</td>
                                        <td>{{ $hasil }}</td>
                                        <td>{{ $ket }}</td>
                                    </tr>
                                @endfor
                            </table>
                        </div>
                    </center>
                </td>
            </tr>

            <tr>
                <td style="width: 50%" class="keterangan">
                    <table class="tabel-keterangan">
                        <tr>
                            <td colspan="4">Keterangan</td>
                        </tr>
                        <tr>
                            <td>A</td>
                            <td>86 - 100</td>
                            <td>=</td>
                            <td>Memuaskan</td>
                        </tr>
                        <tr>
                            <td>B</td>
                            <td>75 - 85</td>
                            <td>=</td>
                            <td>Baik</td>
                        </tr>
                        <tr>
                            <td>C</td>
                            <td>65 - 74</td>
                            <td>=</td>
                            <td>Cukup</td>
                        </tr>
                        <tr>
                            <td>D</td>
                            <td>55 - 64</td>
                            <td>=</td>
                            <td>Kurang</td>
                        </tr>
                        <tr>
                            <td>E</td>
                            <td>0 - 54</td>
                            <td>=</td>
                            <td>Tidak Lulus</td>
                        </tr>
                    </table>
                </td>

                <td class="signature" style="width: 50%">
                    <div class="tanda-tangan">
                        <center>
                            <p>
                                Kebumen, {{ now()->isoFormat('DD MMMM Y') }}<br />
                                Bagian Akademik
                            </p>
                            <img src="{{ asset('img/tanda_tangan-2.webp') }}" alt="">
                            <p>SITI SUGIHATI</p>
                        </center>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <script src="{{ url('/bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Auto-print hanya saat dibuka langsung, bukan di-iframe preview halaman Lihat
        if (window.self === window.top) {
            window.print();
        }
    </script>
</body>

</html>

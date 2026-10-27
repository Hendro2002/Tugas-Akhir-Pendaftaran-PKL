<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat PKL — {{ $sertifikat->nama }}</title>
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .card-sertifikat {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(18, 59, 99, .10);
            overflow: hidden;
        }

        .card-header-sertifikat {
            background: #123B63;
            color: #fff;
            padding: 20px 28px;
        }

        .iframe-sertifikat {
            width: 100%;
            height: 900px;
            border: none;
            background: #fff;
        }

        .btn-cetak {
            background: #F47B20;
            color: #fff;
            font-weight: 600;
            padding: 10px 32px;
            border-radius: 8px;
        }

        .btn-cetak:hover {
            background: #d96a12;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="card card-sertifikat">
            <div class="card-header-sertifikat d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Sertifikat PKL — {{ $sertifikat->nama }}</h5>
                    <small class="text-white-50">No. {{ $sertifikat->nomor_sertifikat }}</small>
                </div>
                <button type="button" class="btn btn-cetak" onclick="cetakSertifikat()">
                    🖨️ Cetak Sertifikat
                </button>
            </div>
            <div class="p-3">
                <iframe id="frame-sertifikat" src="{{ route('sertifikat.publik-cetak', $sertifikat->token) }}"
                    class="iframe-sertifikat" title="Sertifikat PKL"></iframe>
            </div>
        </div>
    </div>

    <script>
        // Cetak isi iframe (dokumen sertifikat), bukan halaman pembungkus,
        // agar aturan @page A4 landscape di dokumen cetak benar-benar dipakai.
        function cetakSertifikat() {
            document.getElementById('frame-sertifikat').contentWindow.print();
        }
    </script>
</body>

</html>

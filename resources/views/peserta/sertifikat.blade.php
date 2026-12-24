<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sertifikat PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5"><a href="{{ route('peserta.dashboard') }}">&larr; Dashboard</a>
        <h1 class="my-3">Sertifikat PKL</h1>
        <p>Nomor sertifikat: {{ $sertifikat->nomor_sertifikat }}</p><iframe class="w-100 bg-white border"
            style="height:80vh" src="{{ route('peserta.sertifikat.cetak') }}" title="Sertifikat PKL"></iframe><a
            class="btn btn-primary mt-3" target="_blank" href="{{ route('peserta.sertifikat.cetak') }}">Buka / Unduh
            Sertifikat</a>
    </main>
</body>

</html>

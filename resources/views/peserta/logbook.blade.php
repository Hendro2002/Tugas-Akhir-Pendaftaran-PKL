<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Logbook Harian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5"><a href="{{ route('peserta.dashboard') }}">&larr; Dashboard</a>
        <h1 class="my-3">Logbook Harian</h1>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card mb-4">
            <div class="card-body">
                <form method="post" action="{{ route('peserta.logbook.store') }}">@csrf<div class="mb-3"><label
                            class="form-label" for="kegiatan">Kegiatan</label>
                        <textarea class="form-control" id="kegiatan" name="kegiatan" rows="4" required>{{ old('kegiatan') }}</textarea>
                    </div><button class="btn btn-primary">Tambah Logbook</button></form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped bg-white">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logbooks as $item)
                        <tr>
                            <td>{{ $item->waktu_kegiatan->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->kegiatan }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>{{ $item->catatan_instruktur ?? '—' }}</td>
                    </tr>@empty<tr>
                            <td colspan="4">Belum ada logbook.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>

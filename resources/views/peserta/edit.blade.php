<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Data Peserta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5"><a href="{{ route('peserta.dashboard') }}">&larr; Dashboard</a>
        <h1 class="my-3">Edit Data Diri</h1>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="post" action="{{ route('peserta.profil.update') }}" enctype="multipart/form-data"
                class="card card-body">
                @csrf @method('PUT')<div class="row g-3">
                    @foreach (['nik' => 'NIK', 'nis' => 'NIS', 'nama' => 'Nama', 'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'agama' => 'Agama', 'alamat' => 'Alamat', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'kode_pos' => 'Kode pos', 'telepon' => 'Telepon', 'email' => 'Email', 'nama_ayah' => 'Nama ayah', 'nama_ibu' => 'Nama ibu', 'asal_sekolah' => 'Asal sekolah', 'jurusan' => 'Jurusan'] as $field => $label)
                        <div class="col-md-6"><label class="form-label"
                                for="{{ $field }}">{{ $label }}</label><input class="form-control"
                                id="{{ $field }}" name="{{ $field }}"
                                value="{{ old($field, $peserta->$field) }}"
                                @if ($field === 'tanggal_lahir') type="date" @endif required></div>
                    @endforeach
                    <div class="col-md-6"><label class="form-label" for="foto">Foto baru (opsional)</label><input
                            class="form-control" id="foto" type="file" name="foto"
                            accept="image/jpeg,image/png"></div>
                    <div class="col-md-6"><label class="form-label" for="jenis_kelamin">Jenis kelamin</label><select
                            id="jenis_kelamin" name="jenis_kelamin" class="form-select">
                            <option value="L" @selected($peserta->jenis_kelamin === 'L')>Laki-laki</option>
                            <option value="P" @selected($peserta->jenis_kelamin === 'P')>Perempuan</option>
                        </select></div>
                </div><button class="btn btn-primary mt-4">Simpan</button></form>
    </main>
</body>

</html>

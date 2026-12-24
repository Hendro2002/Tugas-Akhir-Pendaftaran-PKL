@extends('layouts.portal')

@section('title', 'Edit Data Diri')

@section('content')
    <div class="mb-4"><h1 class="page-title h3 mb-1">Edit Data Diri</h1><p class="page-sub">Perbarui informasi profil peserta.</p></div>
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('peserta.profil.update') }}" enctype="multipart/form-data" class="card card-soft">
        @csrf @method('PUT')
        <div class="card-body p-4"><div class="row g-3">
            @foreach (['nik' => 'NIK', 'nis' => 'NIS', 'nama' => 'Nama', 'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'agama' => 'Agama', 'alamat' => 'Alamat', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'kode_pos' => 'Kode pos', 'telepon' => 'Telepon', 'email' => 'Email', 'nama_ayah' => 'Nama ayah', 'nama_ibu' => 'Nama ibu', 'asal_sekolah' => 'Asal sekolah', 'jurusan' => 'Jurusan'] as $field => $label)
                <div class="col-md-6"><label class="form-label fw-semibold" for="{{ $field }}">{{ $label }}</label><input class="form-control" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $peserta->$field) }}" @if ($field === 'tanggal_lahir') type="date" @endif required></div>
            @endforeach
            <div class="col-md-6"><label class="form-label fw-semibold" for="jenis_kelamin">Jenis kelamin</label><select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required><option value="L" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'P')>Perempuan</option></select></div>
            <div class="col-md-6"><label class="form-label fw-semibold" for="foto">Foto baru (opsional)</label><input class="form-control" id="foto" type="file" name="foto" accept="image/jpeg,image/png"></div>
        </div><button class="btn btn-brand mt-4" type="submit">Simpan Perubahan</button></div>
    </form>
@endsection

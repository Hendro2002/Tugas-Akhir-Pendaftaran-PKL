@extends('layouts.admin')

@section('title', 'Edit Data Peserta')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Edit Data Peserta</h3>
            <p class="page-sub">Perbarui data peserta yang sudah diterima.</p>
        </div>
        <a href="{{ route('data-peserta.index') }}" class="btn btn-outline-navy">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('data-peserta.update', $peserta->id_peserta_pkl) }}" class="card border-0"
        style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        @csrf
        @method('PUT')

        <div class="card-body p-4">

            {{-- Foto (read-only) --}}
            <fieldset class="mb-4">
                <legend class="fw-bold" style="color:#123B63; font-size:1rem;">Foto Peserta</legend>
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ route('admin.foto', $peserta->id_peserta_pkl) }}" alt="Foto {{ $peserta->nama }}"
                        style="width:110px; height:110px; object-fit:cover; border-radius:12px;">
                    <p class="text-muted mb-0" style="font-size:.85rem;">
                        Foto tidak dapat diubah di modul ini.
                    </p>
                </div>
            </fieldset>

            {{-- Data Diri --}}
            <fieldset class="mb-4">
                <legend class="fw-bold" style="color:#123B63; font-size:1rem;">Data Diri</legend>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nik" class="form-label">NIK <span style="color:#F47B20;">*</span></label>
                        <input type="text" inputmode="numeric" maxlength="16"
                            class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik"
                            value="{{ old('nik', $peserta->nik) }}">
                        @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nis" class="form-label">NIS <span style="color:#F47B20;">*</span></label>
                        <input type="text" inputmode="numeric" maxlength="20"
                            class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis"
                            value="{{ old('nis', $peserta->nis) }}">
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="nama" class="form-label">Nama Lengkap <span style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                            name="nama" value="{{ old('nama', $peserta->nama) }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label d-block">Jenis Kelamin <span style="color:#F47B20;">*</span></label>
                        <div class="d-flex gap-4 pt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l"
                                    value="L"
                                    {{ old('jenis_kelamin', $peserta->jenis_kelamin) === 'L' ? 'checked' : '' }}>
                                <label class="form-check-label" for="jk_l">Laki-laki</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_p"
                                    value="P"
                                    {{ old('jenis_kelamin', $peserta->jenis_kelamin) === 'P' ? 'checked' : '' }}>
                                <label class="form-check-label" for="jk_p">Perempuan</label>
                            </div>
                        </div>
                        @error('jenis_kelamin')
                            <div class="text-danger" style="font-size:.875rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir <span
                                style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                            id="tempat_lahir" name="tempat_lahir"
                            value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}">
                        @error('tempat_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span
                                style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                            id="tanggal_lahir" name="tanggal_lahir"
                            placeholder="dd/mm/yyyy" maxlength="10"
                            value="{{ old('tanggal_lahir', $peserta->tanggal_lahir?->format('d/m/Y')) }}">
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="agama" class="form-label">Agama <span style="color:#F47B20;">*</span></label>
                        <select class="form-select @error('agama') is-invalid @enderror" id="agama" name="agama">
                            <option value="">-- Pilih Agama --</option>
                            @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                <option value="{{ $agama }}"
                                    {{ old('agama', $peserta->agama) === $agama ? 'selected' : '' }}>{{ $agama }}
                                </option>
                            @endforeach
                        </select>
                        @error('agama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="telepon" class="form-label">No. Telepon <span
                                style="color:#F47B20;">*</span></label>
                        <input type="text" inputmode="tel" class="form-control @error('telepon') is-invalid @enderror"
                            id="telepon" name="telepon" value="{{ old('telepon', $peserta->telepon) }}">
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span style="color:#F47B20;">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email', $peserta->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat <span style="color:#F47B20;">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2">{{ old('alamat', $peserta->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="kecamatan" class="form-label">Kecamatan <span style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('kecamatan') is-invalid @enderror"
                            id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $peserta->kecamatan) }}">
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="kabupaten" class="form-label">Kabupaten <span style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('kabupaten') is-invalid @enderror"
                            id="kabupaten" name="kabupaten" value="{{ old('kabupaten', $peserta->kabupaten) }}">
                        @error('kabupaten')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="kode_pos" class="form-label">Kode Pos <span style="color:#F47B20;">*</span></label>
                        <input type="text" inputmode="numeric" maxlength="5"
                            class="form-control @error('kode_pos') is-invalid @enderror" id="kode_pos" name="kode_pos"
                            value="{{ old('kode_pos', $peserta->kode_pos) }}">
                        @error('kode_pos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Data Orang Tua --}}
            <fieldset class="mb-4">
                <legend class="fw-bold" style="color:#123B63; font-size:1rem;">Data Orang Tua</legend>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_ayah" class="form-label">Nama Ayah <span style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror"
                            id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah', $peserta->nama_ayah) }}">
                        @error('nama_ayah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nama_ibu" class="form-label">Nama Ibu <span style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror"
                            id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $peserta->nama_ibu) }}">
                        @error('nama_ibu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Data Sekolah --}}
            <fieldset class="mb-4">
                <legend class="fw-bold" style="color:#123B63; font-size:1rem;">Data Sekolah</legend>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="asal_sekolah" class="form-label">Asal Sekolah <span
                                style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror"
                            id="asal_sekolah" name="asal_sekolah"
                            value="{{ old('asal_sekolah', $peserta->asal_sekolah) }}">
                        @error('asal_sekolah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jurusan" class="form-label">Jurusan <span style="color:#F47B20;">*</span></label>
                        <input type="text" class="form-control @error('jurusan') is-invalid @enderror" id="jurusan"
                            name="jurusan" value="{{ old('jurusan', $peserta->jurusan) }}">
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Data PKL --}}
            <fieldset class="mb-2">
                <legend class="fw-bold" style="color:#123B63; font-size:1rem;">Data PKL</legend>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="tanggal_mulai_pkl" class="form-label">Tanggal Mulai PKL</label>
                        <input type="text" class="form-control @error('tanggal_mulai_pkl') is-invalid @enderror"
                            id="tanggal_mulai_pkl" name="tanggal_mulai_pkl"
                            placeholder="dd/mm/yyyy" maxlength="10"
                            value="{{ old('tanggal_mulai_pkl', $peserta->tanggal_mulai_pkl?->format('d/m/Y')) }}">
                        @error('tanggal_mulai_pkl')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Opsional. Wajib diisi sebelum menekan "Kirim Jadwal".</div>
                    </div>

                    <div class="col-md-4">
                        <label for="tanggal_selesai_pkl" class="form-label">Tanggal Selesai PKL</label>
                        <input type="text" class="form-control @error('tanggal_selesai_pkl') is-invalid @enderror"
                            id="tanggal_selesai_pkl" name="tanggal_selesai_pkl"
                            placeholder="dd/mm/yyyy" maxlength="10"
                            value="{{ old('tanggal_selesai_pkl', $peserta->tanggal_selesai_pkl?->format('d/m/Y')) }}">
                        @error('tanggal_selesai_pkl')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Opsional. Kosongkan bila perpanjangan.</div>
                    </div>

                    <div class="col-md-4">
                        <label for="status_pkl" class="form-label">Status PKL <span
                                style="color:#F47B20;">*</span></label>
                        <select class="form-select @error('status_pkl') is-invalid @enderror" id="status_pkl"
                            name="status_pkl">
                            <option value="belum_mulai"
                                {{ old('status_pkl', $peserta->status_pkl) === 'belum_mulai' ? 'selected' : '' }}>Belum
                                Mulai</option>
                            <option value="berlangsung"
                                {{ old('status_pkl', $peserta->status_pkl) === 'berlangsung' ? 'selected' : '' }}>
                                Berlangsung</option>
                            <option value="selesai"
                                {{ old('status_pkl', $peserta->status_pkl) === 'selesai' ? 'selected' : '' }}>Selesai
                            </option>
                        </select>
                        @error('status_pkl')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </fieldset>

        </div>

        <div class="card-footer d-flex gap-3 justify-content-end"
            style="background:#fff; border-top:1px solid #eef2f7; border-radius:0 0 14px 14px;">
            <a href="{{ route('data-peserta.index') }}" class="btn btn-outline-navy">Batal</a>
            <button type="submit" class="btn btn-orange">Simpan Perubahan</button>
        </div>
    </form>
@endsection

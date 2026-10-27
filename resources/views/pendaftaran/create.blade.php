<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran PKL - SIM PKL Elmuna</title>
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Tema warna 70-20-10 */
        :root {
            --navy: #123B63;
            --orange: #F47B20;
        }

        body {
            background: #F7F9FC;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #212529;
        }

        .navbar-landing {
            background: #FFFFFF;
            box-shadow: 0 2px 12px rgba(18, 59, 99, .08);
        }

        .navbar-landing .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--navy);
        }

        .navbar-landing .brand-logo {
            height: 38px;
            width: auto;
        }

        .navbar-landing .brand-text {
            font-weight: 700;
            line-height: 1.1;
        }

        .form-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(18, 59, 99, .06),
                0 8px 24px rgba(18, 59, 99, .10);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1b5288 100%);
            color: #FFFFFF;
            padding: 28px 24px;
        }

        .form-header h1 {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
        }

        .form-header p {
            font-size: .875rem;
            opacity: .85;
            margin: 6px 0 0;
        }

        fieldset legend {
            color: var(--navy);
            font-weight: 700;
            font-size: 1rem;
            border-bottom: 2px solid #eef2f7;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: var(--navy);
            font-size: .875rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 9px 13px;
            border: 1px solid #d8e0e8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(244, 123, 32, .18);
        }

        .form-text {
            font-size: .78rem;
        }

        .btn-orange {
            background: var(--orange);
            border: none;
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 10px;
            padding: 11px 28px;
            box-shadow: 0 4px 12px rgba(244, 123, 32, .35);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-orange:hover {
            background: #e06a12;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(244, 123, 32, .45);
        }

        .btn-kembali {
            border: 2px solid #d8e0e8;
            color: #495057;
            font-weight: 600;
            border-radius: 10px;
            padding: 9px 24px;
        }

        .btn-kembali:hover {
            background: #eef2f7;
            color: #212529;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-landing">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">
                <img src="{{ asset('img/elmuna2.webp') }}" alt="Logo Elmuna" class="brand-logo">
                <span class="brand-text">SIM PKL<br>Elmuna</span>
            </a>
            <div class="ms-auto">
                <a href="{{ route('landing') }}" class="text-decoration-none"
                    style="color:var(--navy); font-weight:600;">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="form-card">
                    <div class="form-header">
                        <h1>Form Pendaftaran PKL</h1>
                        <p>Lengkapi seluruh data di bawah ini. Tanda <span style="color:#FFC58A;">*</span> berarti wajib
                            diisi.</p>
                    </div>

                    <div class="p-4 p-md-5">

                        {{-- Ringkasan error umum --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Periksa kembali data Anda:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
                            @csrf

                            {{-- ===== DATA DIRI ===== --}}
                            <fieldset class="mb-5">
                                <legend>Data Diri</legend>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nik" class="form-label">NIK <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text" inputmode="numeric" maxlength="16"
                                            class="form-control @error('nik') is-invalid @enderror" id="nik"
                                            name="nik" value="{{ old('nik') }}" placeholder="16 digit angka">
                                        @error('nik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nis" class="form-label">NIS <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text" inputmode="numeric" maxlength="20"
                                            class="form-control @error('nis') is-invalid @enderror" id="nis"
                                            name="nis" value="{{ old('nis') }}" placeholder="Nomor Induk Siswa">
                                        @error('nis')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="nama" class="form-label">Nama Lengkap <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                            id="nama" name="nama" value="{{ old('nama') }}"
                                            placeholder="Sesuai akta kelahiran">
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="foto" class="form-label">Foto <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="file" accept="image/jpeg,image/png"
                                            class="form-control @error('foto') is-invalid @enderror" id="foto"
                                            name="foto">
                                        <div class="form-text">Format jpg/png, ukuran maksimal 2MB.</div>
                                        @error('foto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block">Jenis Kelamin <span
                                                style="color:var(--orange);">*</span></label>
                                        <div class="d-flex gap-4 pt-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="jk_l" value="L"
                                                    {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="jk_l">Laki-laki</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="jk_p" value="P"
                                                    {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="jk_p">Perempuan</label>
                                            </div>
                                        </div>
                                        @error('jenis_kelamin')
                                            <div class="text-danger" style="font-size:.875rem;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('tempat_lahir') is-invalid @enderror"
                                            id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}">
                                        @error('tempat_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                            id="tanggal_lahir" name="tanggal_lahir"
                                            placeholder="dd/mm/yyyy"
                                            value="{{ old('tanggal_lahir') }}"
                                            maxlength="10">
                                        @push('scripts')
                                            <script>
                                                // Format dd/mm/yyyy: otomatis pindah slash, blokir karakter non-digit
                                                (function () {
                                                    const el = document.getElementById('tanggal_lahir');
                                                    el.addEventListener('input', function (e) {
                                                        let v = e.target.value.replace(/\D/g, '');
                                                        if (v.length >= 3) v = v.slice(0, 2) + '/' + (v.slice(2));
                                                        if (v.length >= 6) v = v.slice(0, 2) + '/' + v.slice(3, 5) + '/' + v.slice(6, 10);
                                                        e.target.value = v.slice(0, 10);
                                                    });
                                                })();
                                            </script>
                                        @endpush
                                        @error('tanggal_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="agama" class="form-label">Agama <span
                                                style="color:var(--orange);">*</span></label>
                                        <select class="form-select @error('agama') is-invalid @enderror"
                                            id="agama" name="agama">
                                            <option value="">-- Pilih Agama --</option>
                                            @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                                <option value="{{ $agama }}"
                                                    {{ old('agama') == $agama ? 'selected' : '' }}>{{ $agama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('agama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="telepon" class="form-label">No. Telepon <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text" inputmode="tel"
                                            class="form-control @error('telepon') is-invalid @enderror" id="telepon"
                                            name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx">
                                        @error('telepon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="alamat" class="form-label">Alamat <span
                                                style="color:var(--orange);">*</span></label>
                                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2"
                                            placeholder="Alamat lengkap (jalan, RT/RW, desa)">{{ old('alamat') }}</textarea>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kecamatan" class="form-label">Kecamatan <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('kecamatan') is-invalid @enderror"
                                            id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}">
                                        @error('kecamatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kabupaten" class="form-label">Kabupaten <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('kabupaten') is-invalid @enderror"
                                            id="kabupaten" name="kabupaten" value="{{ old('kabupaten') }}">
                                        @error('kabupaten')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kode_pos" class="form-label">Kode Pos <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text" inputmode="numeric" maxlength="5"
                                            class="form-control @error('kode_pos') is-invalid @enderror"
                                            id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}"
                                            placeholder="5 digit angka">
                                        @error('kode_pos')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="email"
                                            class="form-control @error('email') is-invalid @enderror" id="email"
                                            name="email" value="{{ old('email') }}" placeholder="nama@email.com">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            {{-- ===== DATA ORANG TUA ===== --}}
                            <fieldset class="mb-5">
                                <legend>Data Orang Tua</legend>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nama_ayah" class="form-label">Nama Ayah <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('nama_ayah') is-invalid @enderror"
                                            id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah') }}">
                                        @error('nama_ayah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nama_ibu" class="form-label">Nama Ibu <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('nama_ibu') is-invalid @enderror"
                                            id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu') }}">
                                        @error('nama_ibu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            {{-- ===== DATA SEKOLAH ===== --}}
                            <fieldset class="mb-4">
                                <legend>Data Sekolah</legend>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="asal_sekolah" class="form-label">Asal Sekolah <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('asal_sekolah') is-invalid @enderror"
                                            id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}"
                                            placeholder="Contoh: SMK Negeri 1 Kebumen">
                                        @error('asal_sekolah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="jurusan" class="form-label">Jurusan <span
                                                style="color:var(--orange);">*</span></label>
                                        <input type="text"
                                            class="form-control @error('jurusan') is-invalid @enderror"
                                            id="jurusan" name="jurusan" value="{{ old('jurusan') }}"
                                            placeholder="Contoh: Teknik Komputer dan Jaringan">
                                        @error('jurusan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            <div class="d-flex gap-3 justify-content-end pt-3 border-top"
                                style="border-color:#eef2f7 !important;">
                                <a href="{{ route('landing') }}" class="btn btn-kembali">Batal</a>
                                <button type="submit" class="btn btn-orange">Kirim Pendaftaran</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

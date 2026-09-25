@extends('layouts.admin')

@section('title', 'Edit Sertifikat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color:#123B63;">Edit Sertifikat</h3>
            <p class="text-muted mb-0" style="font-size:.875rem;">
                Nomor: {{ $sertifikat->nomor_sertifikat }}
            </p>
        </div>
        <a href="{{ route('sertifikat.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sertifikat.update', $sertifikat->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Data peserta (editable, karena ini snapshot independen) --}}
        <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
            <div class="card-header bg-white border-0">
                <strong style="color:#123B63;">Data Peserta</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $sertifikat->nama) }}"
                            class="form-control @error('nama') is-invalid @enderror">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir"
                            value="{{ old('tempat_lahir', $sertifikat->tempat_lahir) }}"
                            class="form-control @error('tempat_lahir') is-invalid @enderror">
                        @error('tempat_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $sertifikat->tanggal_lahir?->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_lahir') is-invalid @enderror">
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis', $sertifikat->nis) }}"
                            class="form-control @error('nis') is-invalid @enderror">
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah"
                            value="{{ old('asal_sekolah', $sertifikat->asal_sekolah) }}"
                            class="form-control @error('asal_sekolah') is-invalid @enderror">
                        @error('asal_sekolah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Email</label>
                        <input type="email" name="email" value="{{ old('email', $sertifikat->email) }}"
                            class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">No. Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $sertifikat->telepon) }}"
                            class="form-control @error('telepon') is-invalid @enderror">
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Mulai PKL</label>
                        <input type="date" name="tanggal_mulai_pkl"
                            value="{{ old('tanggal_mulai_pkl', $sertifikat->tanggal_mulai_pkl?->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_mulai_pkl') is-invalid @enderror">
                        @error('tanggal_mulai_pkl')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Selesai PKL</label>
                        <input type="date" name="tanggal_selesai_pkl"
                            value="{{ old('tanggal_selesai_pkl', $sertifikat->tanggal_selesai_pkl?->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_selesai_pkl') is-invalid @enderror">
                        @error('tanggal_selesai_pkl')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Data sertifikat --}}
        <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
            <div class="card-header bg-white border-0">
                <strong style="color:#123B63;">Data Sertifikat</strong>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">
                            Nomor Sertifikat <span style="color:#F47B20;">*</span>
                        </label>
                        <input type="text" name="nomor_sertifikat"
                            value="{{ old('nomor_sertifikat', $sertifikat->nomor_sertifikat) }}"
                            class="form-control @error('nomor_sertifikat') is-invalid @enderror">
                        @error('nomor_sertifikat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:.8rem; color:#123B63;">
                            Tanggal Terbit <span style="color:#F47B20;">*</span>
                        </label>
                        <input type="date" name="tanggal_terbit"
                            value="{{ old('tanggal_terbit', $sertifikat->tanggal_terbit?->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_terbit') is-invalid @enderror">
                        @error('tanggal_terbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <strong style="color:#123B63; font-size:.9rem;">Mata Pelajaran &amp; Nilai</strong>
                <div class="table-responsive mt-2">
                    <table class="table table-bordered align-middle">
                        <thead style="background:#F7F9FC;">
                            <tr>
                                <th style="width:50px;">No</th>
                                <th>Mata Pelajaran</th>
                                <th style="width:140px;">Nilai</th>
                                <th style="width:180px;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 5; $i++)
                                @php
                                    $mapel = old('mata_pelajaran' . $i, $sertifikat->{'mata_pelajaran' . $i});
                                    $hasil = old('hasil' . $i, $sertifikat->{'hasil' . $i});
                                @endphp
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        <input type="text" name="mata_pelajaran{{ $i }}"
                                            value="{{ $mapel }}"
                                            class="form-control form-control-sm @error('mata_pelajaran' . $i) is-invalid @enderror"
                                            placeholder="{{ $i === 1 ? 'Wajib diisi' : 'Opsional' }}">
                                        @error('mata_pelajaran' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td>
                                        <input type="number" name="hasil{{ $i }}" min="0"
                                            max="100" step="1" value="{{ $hasil }}"
                                            class="form-control form-control-sm @error('hasil' . $i) is-invalid @enderror"
                                            placeholder="{{ $i === 1 ? 'Wajib diisi' : 'Opsional' }}">
                                        @error('hasil' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-muted" style="font-size:.8rem;">Terisi otomatis</td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('sertifikat.show', $sertifikat->id) }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
    </form>
@endsection

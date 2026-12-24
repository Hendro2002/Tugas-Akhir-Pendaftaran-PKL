@extends(Auth::user()->hasRole('instruktur') ? 'layouts.instruktur' : 'layouts.admin')

@section('title', 'Buat Sertifikat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Buat Sertifikat</h3>
            <p class="page-sub">
                Data peserta terisi otomatis. Lengkapi nomor sertifikat, mata pelajaran, dan nilai.
            </p>
        </div>
        <a href="{{ Auth::user()->hasRole('instruktur') ? route('instruktur.sertifikat.index') : route('data-peserta.index') }}" class="btn btn-outline-navy btn-sm">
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

    <form action="{{ Auth::user()->hasRole('instruktur') ? route('instruktur.sertifikat.store', $peserta->id_peserta_pkl) : route('sertifikat.store', $peserta->id_peserta_pkl) }}" method="POST">
        @csrf

        {{-- Data auto-fill dari peserta (readonly) --}}
        <div class="card card-soft mb-3">
            <div class="card-header bg-white border-0" style="border-radius:14px 14px 0 0;">
                <strong style="color:#123B63;">Data Peserta</strong>
                <span class="text-muted" style="font-size:.8rem;">(otomatis dari data peserta)</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $peserta->nama) }}" class="form-control"
                            readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}"
                            class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $peserta->tanggal_lahir?->format('Y-m-d')) }}"
                            class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis', $peserta->nis) }}" class="form-control"
                            readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $peserta->asal_sekolah) }}"
                            class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Email</label>
                        <input type="email" name="email" value="{{ old('email', $peserta->email) }}"
                            class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">No. Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $peserta->telepon) }}"
                            class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Tanggal Mulai PKL</label>
                        <input type="date" name="tanggal_mulai_pkl"
                            value="{{ old('tanggal_mulai_pkl', $peserta->tanggal_mulai_pkl?->format('Y-m-d')) }}"
                            class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-brand">Tanggal Selesai PKL</label>
                        <input type="date" name="tanggal_selesai_pkl"
                            value="{{ old('tanggal_selesai_pkl', $peserta->tanggal_selesai_pkl?->format('Y-m-d')) }}"
                            class="form-control" readonly>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data manual --}}
        <div class="card card-soft mb-3">
            <div class="card-header bg-white border-0">
                <strong style="color:#123B63;">Data Sertifikat</strong>
                <span class="text-muted" style="font-size:.8rem;">(diisi admin)</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label form-label-brand">
                            Nomor Sertifikat <span style="color:#F47B20;">*</span>
                        </label>
                        <input type="text" name="nomor_sertifikat" value="{{ old('nomor_sertifikat') }}"
                            class="form-control @error('nomor_sertifikat') is-invalid @enderror"
                            placeholder="Contoh: 001/ELMUNA/PKL/2026">
                        @error('nomor_sertifikat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label form-label-brand">
                            Tanggal Terbit <span style="color:#F47B20;">*</span>
                        </label>
                        <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', date('Y-m-d')) }}"
                            class="form-control @error('tanggal_terbit') is-invalid @enderror">
                        @error('tanggal_terbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <strong style="color:#123B63; font-size:.9rem;">Mata Pelajaran &amp; Nilai</strong>
                <span class="text-muted" style="font-size:.8rem;">
                    (wajib minimal 1, keterangan nilai terisi otomatis)
                </span>
                <div class="table-responsive mt-2">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width:50px;">No</th>
                                <th>Mata Pelajaran</th>
                                <th style="width:140px;">Nilai</th>
                                <th style="width:180px;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 5; $i++)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        <input type="text" name="mata_pelajaran{{ $i }}"
                                            value="{{ old('mata_pelajaran' . $i) }}"
                                            class="form-control form-control-sm @error('mata_pelajaran' . $i) is-invalid @enderror"
                                            placeholder="{{ $i === 1 ? 'Wajib diisi' : 'Opsional' }}">
                                        @error('mata_pelajaran' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td>
                                        <input type="number" name="hasil{{ $i }}" min="0"
                                            max="100" step="1" value="{{ old('hasil' . $i) }}"
                                            class="form-control form-control-sm @error('hasil' . $i) is-invalid @enderror"
                                            placeholder="{{ $i === 1 ? 'Wajib diisi' : 'Opsional' }}">
                                        @error('hasil' . $i)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    <td class="text-muted" style="font-size:.8rem;">
                                        Terisi otomatis
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('data-peserta.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Simpan Sertifikat</button>
        </div>
    </form>
@endsection

@extends('layouts.admin')

@section('title', 'Detail Sertifikat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color:#123B63;">Detail Sertifikat</h3>
            <p class="text-muted mb-0" style="font-size:.875rem;">
                Nomor: {{ $sertifikat->nomor_sertifikat }}
            </p>
        </div>
        <a href="{{ route('sertifikat.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="card-header bg-white border-0">
            <strong style="color:#123B63;">Data Peserta</strong>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Nama</label>
                    <p class="form-control-static fw-semibold">{{ $sertifikat->nama }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Tempat, Tanggal Lahir</label>
                    <p class="form-control-static">
                        {{ $sertifikat->tempat_lahir }},
                        {{ $sertifikat->tanggal_lahir?->isoFormat('DD MMMM Y') }}
                    </p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">NIS</label>
                    <p class="form-control-static">{{ $sertifikat->nis }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Asal Sekolah</label>
                    <p class="form-control-static">{{ $sertifikat->asal_sekolah }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Email</label>
                    <p class="form-control-static">{{ $sertifikat->email }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">No. Telepon</label>
                    <p class="form-control-static">{{ $sertifikat->telepon }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Mulai PKL</label>
                    <p class="form-control-static">{{ $sertifikat->tanggal_mulai_pkl?->isoFormat('DD MMMM Y') }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Selesai PKL</label>
                    <p class="form-control-static">{{ $sertifikat->tanggal_selesai_pkl?->isoFormat('DD MMMM Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="card-header bg-white border-0">
            <strong style="color:#123B63;">Data Sertifikat</strong>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Nomor Sertifikat</label>
                    <p class="form-control-static fw-semibold">{{ $sertifikat->nomor_sertifikat }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Terbit</label>
                    <p class="form-control-static">{{ $sertifikat->tanggal_terbit?->isoFormat('DD MMMM Y') }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Status Kirim</label>
                    <p class="form-control-static">
                        @if ($sertifikat->status_kirim === 'belum_terkirim')
                            <span class="badge text-bg-secondary">Belum Terkirim</span>
                        @elseif ($sertifikat->status_kirim === 'terkirim')
                            <span class="badge text-bg-success">Terkirim</span>
                        @else
                            <span class="badge text-bg-danger">Gagal</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.8rem; color:#123B63;">Tanggal Kirim</label>
                    <p class="form-control-static">
                        {{ $sertifikat->tanggal_kirim?->isoFormat('DD MMMM Y') ?? '—' }}
                    </p>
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
                                $mapel = $sertifikat->{'mata_pelajaran' . $i};
                                $hasil = $sertifikat->{'hasil' . $i};
                            @endphp
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ $mapel ?? '—' }}</td>
                                <td>{{ $hasil ?? '—' }}</td>
                                <td>
                                    @if ($hasil !== null && $hasil !== '')
                                        @if ($hasil >= 86)
                                            <span class="badge text-bg-success">Memuaskan</span>
                                        @elseif ($hasil >= 75)
                                            <span class="badge" style="background:#123B63;">Baik</span>
                                        @elseif ($hasil >= 65)
                                            <span class="badge text-bg-secondary">Cukup</span>
                                        @elseif ($hasil >= 55)
                                            <span class="badge text-bg-warning">Kurang</span>
                                        @else
                                            <span class="badge text-bg-danger">Tidak Lulus</span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <strong style="color:#123B63;">Preview Sertifikat</strong>
            <a href="{{ route('sertifikat.cetak', $sertifikat->id) }}" class="btn btn-sm text-white"
                style="background:#123B63;" target="_blank">Cetak</a>
        </div>
        <div class="card-body p-0" style="overflow:hidden; border-radius:0 0 14px 14px;">
            <iframe src="{{ route('sertifikat.cetak', $sertifikat->id) }}?preview=1"
                style="width:100%; height:420px; border:0; display:block;"></iframe>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('sertifikat.cetak', $sertifikat->id) }}" class="btn text-white" style="background:#123B63;"
            target="_blank">Cetak</a>
        <a href="{{ route('sertifikat.cetak-print-depan', $sertifikat->id) }}" class="btn btn-outline-primary"
            target="_blank">Print Depan</a>
        <a href="{{ route('sertifikat.cetak-nilai', $sertifikat->id) }}" class="btn btn-outline-primary"
            target="_blank">Print Nilai</a>
        <a href="{{ route('sertifikat.edit', $sertifikat->id) }}" class="btn btn-outline-secondary">Edit</a>
    </div>
@endsection

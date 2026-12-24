@extends('layouts.portal')

@section('title', 'Isi Nilai Sertifikat')

@section('content')
    <div class="mb-4">
        <h1 class="page-title h3 mb-1">Isi Nilai Sertifikat</h1>
        <p class="page-sub">{{ $sertifikat->nama }} · Nomor {{ $sertifikat->nomor_sertifikat }}</p>
    </div>
    <div class="alert {{ $sertifikat->siap_cetak ? 'alert-success' : 'alert-warning' }}">
        Status: {{ $sertifikat->siap_cetak ? 'Siap cetak' : 'Belum dapat dicetak' }}
    </div>
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('instruktur.sertifikat.update', $sertifikat->id) }}" class="card card-soft">
        @csrf @method('PUT')
        <div class="card-body p-4"><div class="row g-3">
            @for ($i = 1; $i <= 5; $i++)
                <div class="col-md-6"><label class="form-label fw-semibold" for="mata_pelajaran{{ $i }}">Mata pelajaran {{ $i }} @if ($i === 1)*(wajib)@endif</label><input class="form-control" id="mata_pelajaran{{ $i }}" name="mata_pelajaran{{ $i }}" value="{{ old('mata_pelajaran'.$i, $sertifikat->{'mata_pelajaran'.$i}) }}" @required($i === 1)></div>
                <div class="col-md-6"><label class="form-label fw-semibold" for="hasil{{ $i }}">Nilai {{ $i }} @if ($i === 1)*(wajib)@endif</label><input class="form-control" type="number" min="0" max="100" step="any" id="hasil{{ $i }}" name="hasil{{ $i }}" value="{{ old('hasil'.$i, $sertifikat->{'hasil'.$i}) }}" @required($i === 1)></div>
            @endfor
        </div><button class="btn btn-brand mt-4" type="submit">Simpan Nilai & Mata Pelajaran</button></div>
    </form>
@endsection

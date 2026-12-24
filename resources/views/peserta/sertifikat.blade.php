@extends('layouts.portal')

@section('title', 'Sertifikat PKL')

@section('content')
    <div class="mb-4"><h1 class="page-title h3 mb-1">Sertifikat PKL</h1><p class="page-sub">Sertifikat tersedia setelah diterbitkan dan diverifikasi.</p></div>
    @if ($sertifikat)
        <div class="card card-soft"><div class="card-body p-3 p-md-4">
            <p class="fw-semibold">Nomor sertifikat: {{ $sertifikat->nomor_sertifikat }}</p>
            <iframe class="w-100 border rounded bg-white" style="height:75vh" src="{{ route('peserta.sertifikat.cetak') }}" title="Pratinjau sertifikat PKL"></iframe>
            <a class="btn btn-brand mt-3" target="_blank" rel="noopener" href="{{ route('peserta.sertifikat.cetak') }}"><i class="bi bi-printer me-1"></i>Buka / Cetak Sertifikat</a>
        </div></div>
    @else
        <div class="alert alert-info">Sertifikat belum tersedia atau belum siap dicetak.</div>
    @endif
@endsection

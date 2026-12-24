@extends('layouts.instruktur')

@section('title', 'Dashboard Peserta')

@section('content')
    <div class="mb-4">
        <h1 class="page-title h3 mb-1">Dashboard Peserta</h1>
        <p class="text-secondary mb-0">{{ $peserta->nama }} · {{ $peserta->email }}</p>
    </div>
    @if(\App\Models\SertifikatPkl::where('nis', $peserta->nis)->where('status_kirim', 'terkirim')->exists())
        <div class="mb-3"><a class="btn btn-outline-primary" href="{{ route('peserta.sertifikat') }}"><i class="bi bi-award me-1"></i>Lihat Sertifikat</a></div>
    @endif
    <div class="card card-soft">
        <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                <div>
                    <div class="small text-secondary mb-1">STATUS PENDAFTARAN</div>
                    <h2 class="h4 mb-0">{{ ucfirst($peserta->status_pendaftaran) }}</h2>
                </div>
                <span class="badge rounded-pill {{ $peserta->status_pendaftaran === 'diterima' ? 'text-bg-success' : 'text-bg-warning' }}">{{ ucfirst($peserta->status_pendaftaran) }}</span>
            </div>
            <hr>
            <p class="text-secondary">@if($peserta->status_pendaftaran === 'diterima')Pendaftaran diterima. Logbook harian sudah tersedia.@elseMenu logbook tersedia setelah pendaftaran diterima.@endif</p>
            <div class="d-flex flex-wrap gap-2">
                @if($peserta->status_pendaftaran === 'diterima')<a class="btn btn-brand" href="{{ route('peserta.logbook') }}"><i class="bi bi-journal-text me-1"></i>Buka Logbook Harian</a>@endif
                <form method="post" action="{{ route('logout.siswa') }}">@csrf<button type="submit" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button></form>
                <a class="btn btn-outline-primary" href="{{ route('peserta.profil') }}"><i class="bi bi-person-gear me-1"></i>Edit Data Diri</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('submit', function (event) {
            const button = event.target.querySelector('button[type="submit"], button:not([type])');
            if (!button || button.disabled) return;
            button.disabled = true;
            button.textContent = 'Memproses...';
        });
    </script>
@endpush

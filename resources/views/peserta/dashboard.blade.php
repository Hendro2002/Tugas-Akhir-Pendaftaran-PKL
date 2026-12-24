@extends('layouts.portal')

@section('title', 'Dashboard Peserta')

@section('content')
    <div class="mb-4">
        <h1 class="page-title h3 mb-1">Dashboard Peserta</h1>
        <p class="text-secondary mb-0">{{ $peserta->nama }} · {{ $peserta->email }}</p>
    </div>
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
            <p class="text-secondary">
                @if ($peserta->status_pendaftaran === 'diterima')
                    Pendaftaran diterima. Logbook harian sudah tersedia.
                @else
                    Menu logbook tersedia setelah pendaftaran diterima.
                @endif
            </p>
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

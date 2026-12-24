@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h3 class="page-title">Dashboard</h3>
        <p class="page-sub">Selamat datang, {{ Auth::user()->name }}.</p>
    </div>

    {{-- Kartu statistik --}}
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-soft h-100 stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1 stat-label">Menunggu Validasi</p>
                    <p class="fw-bold mb-0 stat-value" style="color:#123B63;">{{ $totalMenunggu }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-soft h-100 stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1 stat-label">Peserta Diterima</p>
                    <p class="fw-bold mb-0 stat-value" style="color:#123B63;">{{ $totalDiterima }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-soft h-100 stat-card">
                <div class="card-body">
                    <p class="text-muted mb-1 stat-label">Sertifikat Dibuat</p>
                    <p class="fw-bold mb-0 stat-value" style="color:#F47B20;">{{ $totalSertifikat }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Pintasan --}}
    <div class="card card-soft mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1" style="color:#123B63;">Pintasan</h5>
            <p class="text-muted mb-3 stat-label">Langsung ke menu yang paling sering dipakai.</p>
            <div class="row g-3">
                @php
                    $menu = [
                        [
                            'url' => route('penerimaan.index'),
                            'judul' => 'Penerimaan Peserta',
                            'ket' => 'Validasi pendaftar yang masuk',
                            'warna' => '#F47B20',
                        ],
                        [
                            'url' => route('data-peserta.index'),
                            'judul' => 'Data Peserta',
                            'ket' => 'Kelola peserta & jadwal PKL',
                            'warna' => '#123B63',
                        ],
                        [
                            'url' => route('sertifikat.index'),
                            'judul' => 'Sertifikat',
                            'ket' => 'Buat, cetak & kirim sertifikat',
                            'warna' => '#123B63',
                        ],
                        [
                            'url' => route('logbook.index'),
                            'judul' => 'Validasi Logbook',
                            'ket' => 'Tinjau dan validasi kegiatan harian',
                            'warna' => '#F47B20',
                        ],
                    ];
                @endphp
                @foreach ($menu as $m)
                    <div class="col-md-4">
                        <a href="{{ $m['url'] }}" class="shortcut d-block">
                            <span class="shortcut-bar" style="background:{{ $m['warna'] }};"></span>
                            <span class="shortcut-judul">{{ $m['judul'] }}</span>
                            <span class="shortcut-ket">{{ $m['ket'] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

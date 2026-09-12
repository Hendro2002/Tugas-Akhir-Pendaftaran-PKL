@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold" style="color:#123B63;">Dashboard</h3>
        <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}.</p>
    </div>

    {{-- Kartu statistik placeholder — diisi pada Sprint 4 & 5 --}}
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 h-100"
                 style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body">
                    <p class="text-muted mb-1" style="font-size:.85rem;">Menunggu Validasi</p>
                    <h2 class="fw-bold mb-0" style="color:#123B63;">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 h-100"
                 style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body">
                    <p class="text-muted mb-1" style="font-size:.85rem;">Peserta Diterima</p>
                    <h2 class="fw-bold mb-0" style="color:#123B63;">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 h-100"
                 style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body">
                    <p class="text-muted mb-1" style="font-size:.85rem;">Sertifikat Dibuat</p>
                    <h2 class="fw-bold mb-0" style="color:#F47B20;">0</h2>
                </div>
            </div>
        </div>
    </div>
@endsection
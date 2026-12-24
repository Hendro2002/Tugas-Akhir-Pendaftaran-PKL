@extends('layouts.portal')

@section('title', 'Dashboard Instruktur')

@section('content')
    <div class="mb-4">
        <h1 class="page-title h3 mb-1">Dashboard Instruktur</h1>
        <p class="page-sub">Ringkasan logbook yang menunggu validasi.</p>
    </div>
    <div class="row g-3">
        <div class="col-sm-6 col-xl-4">
            <a class="card card-soft text-decoration-none text-dark h-100" href="{{ route('instruktur.logbook.index') }}">
                <div class="card-body p-4 border-top border-3 rounded-top" style="border-color: var(--navy) !important">
                    <div class="text-secondary small mb-2">LOGBOOK MENUNGGU</div>
                    <div class="display-6 fw-bold" style="color: var(--navy)">{{ $totalLogbookMenunggu }}</div>
                    <div class="small text-secondary mt-2">Buka daftar validasi <i class="bi bi-arrow-right"></i></div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4">
            <a class="card card-soft text-decoration-none text-dark h-100" href="{{ route('instruktur.sertifikat.index') }}">
                <div class="card-body p-4 border-top border-3 rounded-top" style="border-color: var(--orange) !important">
                    <div class="text-secondary small mb-2">NILAI SERTIFIKAT</div>
                    <div class="h4 fw-bold mt-3" style="color: var(--navy)">Kelola nilai & mapel</div>
                    <div class="small text-secondary mt-2">Lengkapi sertifikat peserta <i class="bi bi-arrow-right"></i></div>
                </div>
            </a>
        </div>
    </div>
@endsection

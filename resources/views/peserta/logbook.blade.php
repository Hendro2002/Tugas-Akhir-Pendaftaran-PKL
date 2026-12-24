@extends('layouts.portal')

@section('title', 'Logbook Harian')

@section('content')
    <div class="mb-4">
        <h1 class="page-title h3 mb-1">Logbook Harian</h1>
        <p class="page-sub">Catat kegiatan PKL dan pantau hasil validasi instruktur.</p>
    </div>
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-soft mb-4">
        <div class="card-body p-4">
            <form method="post" action="{{ route('peserta.logbook.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label fw-semibold" for="kegiatan">Kegiatan</label><textarea class="form-control" id="kegiatan" name="kegiatan" rows="4" maxlength="5000" required>{{ old('kegiatan') }}</textarea></div>
                <button class="btn btn-brand" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah Logbook</button>
            </form>
        </div>
    </div>
    <div class="card card-soft"><div class="card-body p-0"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th class="ps-4">Waktu</th><th>Kegiatan</th><th>Status</th><th class="pe-4">Catatan Instruktur</th></tr></thead>
            <tbody>
                @forelse ($logbooks as $item)
                    <tr><td class="ps-4 text-nowrap">{{ $item->waktu_kegiatan->format('d-m-Y H:i') }}</td><td>{{ $item->kegiatan }}</td><td>{{ ucfirst($item->status) }}</td><td class="pe-4">{{ $item->catatan_instruktur ?? '—' }}</td></tr>
                @empty
                    <tr><td class="py-4 text-center text-secondary" colspan="4">Belum ada logbook.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div></div></div>
@endsection

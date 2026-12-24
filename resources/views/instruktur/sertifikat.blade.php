@extends('layouts.portal')

@section('title', 'Isi Nilai Sertifikat')

@section('content')
    <div class="mb-4"><h1 class="page-title h3 mb-1">Isi Nilai Sertifikat</h1><p class="page-sub">Lengkapi mata pelajaran dan nilai sebelum sertifikat dicetak.</p></div>
    <div class="card card-soft mb-4"><div class="card-body p-0"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0"><thead><tr><th class="ps-4">Peserta</th><th>NIS</th><th>Asal Sekolah</th><th class="pe-4">Aksi</th></tr></thead><tbody>
            @forelse ($tersedia as $peserta)
                <tr><td class="ps-4">{{ $peserta->nama }}</td><td>{{ $peserta->nis }}</td><td>{{ $peserta->asal_sekolah }}</td><td class="pe-4"><a class="btn btn-brand btn-sm" href="{{ route('instruktur.sertifikat.create', $peserta->id_peserta_pkl) }}">Buat Sertifikat</a></td></tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-secondary">Tidak ada peserta diterima tanpa sertifikat.</td></tr>
            @endforelse
        </tbody></table>
    </div></div></div>
    <h2 class="h5 page-title mb-3">Sertifikat Terdaftar</h2>
    <div class="card card-soft"><div class="card-body p-0"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0"><thead><tr><th class="ps-4">Peserta</th><th>Nomor</th><th>Verifikasi</th><th class="pe-4">Aksi</th></tr></thead><tbody>
            @forelse ($sertifikat as $item)
                <tr><td class="ps-4">{{ $item->nama }}</td><td>{{ $item->nomor_sertifikat }}</td><td><span class="badge {{ $item->siap_cetak ? 'text-bg-success' : 'text-bg-warning' }}">{{ $item->siap_cetak ? 'Siap cetak' : 'Belum dapat dicetak' }}</span></td><td class="pe-4"><a class="btn btn-outline-primary btn-sm" href="{{ route('instruktur.sertifikat.edit', $item->id) }}">Isi Nilai & Mapel</a></td></tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-secondary">Belum ada sertifikat.</td></tr>
            @endforelse
        </tbody></table>
    </div></div></div>
    <div class="mt-3">{{ $sertifikat->links() }}</div>
@endsection

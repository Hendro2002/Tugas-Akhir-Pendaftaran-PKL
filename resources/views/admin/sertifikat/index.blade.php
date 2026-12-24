@extends('layouts.admin')

@section('title', 'Pembuatan Sertifikat')

@section('content')
    <div class="mb-4">
        <h3 class="page-title">Pembuatan Sertifikat</h3>
        <p class="page-sub">
            Sertifikat dibuat dari Data Peserta PKL (tombol Buat Sertifikat).
        </p>
    </div>

    {{-- Filter bar --}}
    <div class="card card-soft mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('sertifikat.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label form-label-brand mb-1">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Nomor / nama / NIS / sekolah">
                </div>
                <div class="col-md-3">
                    <label class="form-label form-label-brand mb-1">Kolom Tanggal</label>
                    <select name="kolom_tanggal" class="form-select form-select-sm">
                        <option value="">-- Pilih --</option>
                        <option value="tanggal_terbit"
                            {{ request('kolom_tanggal') === 'tanggal_terbit' ? 'selected' : '' }}>Tanggal Terbit</option>
                        <option value="tanggal_kirim" {{ request('kolom_tanggal') === 'tanggal_kirim' ? 'selected' : '' }}>
                            Tanggal Kirim</option>
                        <option value="created_at" {{ request('kolom_tanggal') === 'created_at' ? 'selected' : '' }}>Tanggal
                            Dibuat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label form-label-brand mb-1">Dari</label>
                    <input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label form-label-brand mb-1">Sampai</label>
                    <input type="date" name="sampai" value="{{ request('sampai') }}"
                        class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-orange flex-fill">Cari</button>
                    <a href="{{ route('sertifikat.index') }}" class="btn btn-sm btn-outline-navy">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Export --}}
    <div class="d-flex justify-content-between mb-2">
        <button type="button" class="btn btn-sm btn-outline-navy" id="btnExpandAll">
            &#9776; Tampilkan Semua Data
        </button>
        <form method="POST" action="{{ route('sertifikat.export') }}" class="d-inline">
            @csrf
            <input type="hidden" name="q" value="{{ request('q') }}">
            <input type="hidden" name="kolom_tanggal" value="{{ request('kolom_tanggal') }}">
            <input type="hidden" name="dari" value="{{ request('dari') }}">
            <input type="hidden" name="sampai" value="{{ request('sampai') }}">
            <button type="submit" class="btn btn-sm btn-soft-success">
                Export Excel
            </button>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="card card-soft">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nomor Sertifikat</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Asal Sekolah</th>
                        <th>Tanggal Terbit</th>
                        <th>Verifikasi Cetak</th>
                        <th>Status Kirim</th>
                        <th class="col-extra d-none">Tempat Lahir</th>
                        <th class="col-extra d-none">Tanggal Lahir</th>
                        <th class="col-extra d-none">Email</th>
                        <th class="col-extra d-none">Telepon</th>
                        <th class="col-extra d-none">Tanggal Mulai PKL</th>
                        <th class="col-extra d-none">Tanggal Selesai PKL</th>
                        <th class="col-extra d-none">Mata Pelajaran 1</th>
                        <th class="col-extra d-none">Hasil 1</th>
                        <th class="col-extra d-none">Mata Pelajaran 2</th>
                        <th class="col-extra d-none">Hasil 2</th>
                        <th class="col-extra d-none">Mata Pelajaran 3</th>
                        <th class="col-extra d-none">Hasil 3</th>
                        <th class="col-extra d-none">Mata Pelajaran 4</th>
                        <th class="col-extra d-none">Hasil 4</th>
                        <th class="col-extra d-none">Mata Pelajaran 5</th>
                        <th class="col-extra d-none">Hasil 5</th>
                        <th class="col-extra d-none">Tanggal Kirim</th>
                        <th class="col-extra d-none">Token</th>
                        <th style="width:470px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sertifikat as $i => $s)
                        <tr>
                            <td class="nowrap">{{ $sertifikat->firstItem() + $i }}</td>
                            <td class="fw-semibold nowrap">{{ $s->nomor_sertifikat }}</td>
                            <td><span class="clip" title="{{ $s->nama }}">{{ $s->nama }}</span></td>
                            <td class="nowrap">{{ $s->nis }}</td>
                            <td><span class="clip" title="{{ $s->asal_sekolah }}">{{ $s->asal_sekolah }}</span></td>
                            <td class="nowrap">{{ $s->tanggal_terbit?->format('d-m-Y') }}</td>
                            <td class="nowrap"><span class="badge {{ $s->siap_cetak ? 'text-bg-success' : 'text-bg-warning' }}">{{ $s->siap_cetak ? 'Siap cetak' : 'Belum siap' }}</span></td>
                            <td class="nowrap">
                                @if ($s->status_kirim === 'belum_terkirim')
                                    <span class="badge text-bg-secondary">Belum Terkirim</span>
                                @elseif ($s->status_kirim === 'terkirim')
                                    <span class="badge text-bg-success">Terkirim</span>
                                @else
                                    <span class="badge text-bg-danger">Gagal</span>
                                @endif
                            </td>
                            <td class="col-extra d-none">{{ $s->tempat_lahir }}</td>
                            <td class="col-extra d-none nowrap">{{ $s->tanggal_lahir?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $s->email }}</td>
                            <td class="col-extra d-none">{{ $s->telepon }}</td>
                            <td class="col-extra d-none nowrap">{{ $s->tanggal_mulai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none nowrap">{{ $s->tanggal_selesai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $s->mata_pelajaran1 }}</td>
                            <td class="col-extra d-none">{{ $s->hasil1 }}</td>
                            <td class="col-extra d-none">{{ $s->mata_pelajaran2 }}</td>
                            <td class="col-extra d-none">{{ $s->hasil2 }}</td>
                            <td class="col-extra d-none">{{ $s->mata_pelajaran3 }}</td>
                            <td class="col-extra d-none">{{ $s->hasil3 }}</td>
                            <td class="col-extra d-none">{{ $s->mata_pelajaran4 }}</td>
                            <td class="col-extra d-none">{{ $s->hasil4 }}</td>
                            <td class="col-extra d-none">{{ $s->mata_pelajaran5 }}</td>
                            <td class="col-extra d-none">{{ $s->hasil5 }}</td>
                            <td class="col-extra d-none nowrap">{{ $s->tanggal_kirim?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $s->token }}</td>
                            <td class="aksi">
                                <a href="{{ route('sertifikat.show', $s->id) }}"
                                    class="btn btn-sm btn-outline-navy">Lihat</a>
                                @if ($s->siap_cetak)
                                    <a href="{{ route('sertifikat.cetak', $s->id) }}" class="btn btn-sm btn-navy" target="_blank">Cetak</a>
                                    <a href="{{ route('sertifikat.cetak-print-depan', $s->id) }}" class="btn btn-sm btn-outline-navy" target="_blank">Print Depan</a>
                                    <a href="{{ route('sertifikat.cetak-nilai', $s->id) }}" class="btn btn-sm btn-outline-navy" target="_blank">Print Nilai</a>
                                @else
                                    <span class="badge text-bg-warning">Lengkapi mapel & nilai</span>
                                @endif
                                <button type="button" class="btn btn-sm btn-orange btn-kirim-sertifikat"
                                    data-bs-toggle="modal" data-bs-target="#modalKirimSertifikat"
                                    data-nama="{{ $s->nama }}" data-status="{{ $s->status_kirim }}"
                                    data-action="{{ route('sertifikat.kirim', $s->id) }}">
                                    @if ($s->status_kirim === 'terkirim')
                                        Kirim Ulang
                                    @else
                                        Kirim
                                    @endif
                                </button>
                                <a href="{{ route('sertifikat.edit', $s->id) }}"
                                    class="btn btn-sm btn-outline-navy">Edit</a>
                                <button type="button" class="btn btn-sm btn-soft-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalHapus" data-action="{{ route('sertifikat.destroy', $s->id) }}"
                                    data-nama="{{ $s->nama }} ({{ $s->nomor_sertifikat }})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada sertifikat. Buat lewat tombol "Buat Sertifikat"
                                di Data Peserta PKL.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $sertifikat->links() }}
    </div>

    {{-- Modal konfirmasi hapus permanen --}}
    <div class="modal fade" id="modalHapus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header modal-header-brand">
                    <h5 class="modal-title">Hapus Sertifikat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="pesanHapus">Yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" id="formHapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Set action & pesan modal hapus --}}
    <script>
        document.querySelectorAll('#modalHapus').forEach(function(modal) {
            modal.addEventListener('show.bs.modal', function(event) {
                var tombol = event.relatedTarget;
                document.getElementById('formHapus').action = tombol.dataset.action;
                document.getElementById('pesanHapus').textContent =
                    'Yakin menghapus sertifikat "' + tombol.dataset.nama + '" permanen?';
            });
        });
    </script>

    {{-- Modal konfirmasi kirim sertifikat --}}
    <div class="modal fade" id="modalKirimSertifikat" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header modal-header-brand">
                    <h5 class="modal-title">Kirim Sertifikat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="pesanKirimSertifikat">Yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" id="formKirimSertifikat">
                        @csrf
                        <button type="submit" class="btn btn-orange">Ya, Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel samping: detail sertifikat --}}
@endsection

@push('scripts')
    <script>
        // Modal kirim sertifikat
        var modalKirimSertifikat = document.getElementById('modalKirimSertifikat');
        modalKirimSertifikat.addEventListener('show.bs.modal', function(event) {
            var tombol = event.relatedTarget;
            var nama = tombol.getAttribute('data-nama');
            var status = tombol.getAttribute('data-status');
            document.getElementById('pesanKirimSertifikat').textContent =
                status === 'terkirim' ?
                'Sertifikat "' + nama + '" sudah dikirim. Kirim ulang via Email & WhatsApp?' :
                'Kirim sertifikat "' + nama + '" via Email & WhatsApp?';
            document.getElementById('formKirimSertifikat').setAttribute('action', tombol.getAttribute(
                'data-action'));
        });

        // Tombol toggle: tampilkan semua / sebagian kolom
        var expanded = false;
        document.getElementById('btnExpandAll').addEventListener('click', function() {
            expanded = !expanded;
            document.querySelectorAll('.col-extra').forEach(function(el) {
                el.classList.toggle('d-none', !expanded);
            });
            this.innerHTML = expanded ? '&#9776; Tampilkan Sebagian Data' : '&#9776; Tampilkan Semua Data';
        });
    </script>
@endpush

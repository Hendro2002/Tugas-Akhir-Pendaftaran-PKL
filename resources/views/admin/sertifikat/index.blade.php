@extends('layouts.admin')

@section('title', 'Pembuatan Sertifikat')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-0" style="color:#123B63;">Pembuatan Sertifikat</h3>
        <p class="text-muted mb-0" style="font-size:.875rem;">
            Sertifikat dibuat dari Data Peserta PKL (tombol Buat Sertifikat).
        </p>
    </div>

    {{-- Filter bar --}}
    <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('sertifikat.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:.8rem; color:#123B63;">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Nomor / nama / NIS / sekolah">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:.8rem; color:#123B63;">Kolom Tanggal</label>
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
                    <label class="form-label mb-1" style="font-size:.8rem; color:#123B63;">Dari</label>
                    <input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label mb-1" style="font-size:.8rem; color:#123B63;">Sampai</label>
                    <input type="date" name="sampai" value="{{ request('sampai') }}"
                        class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm text-white flex-fill" style="background:#F47B20;">Cari</button>
                    <a href="{{ route('sertifikat.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Export --}}
    <div class="d-flex justify-content-between mb-2">
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnExpandAll">
            &#9776; Tampilkan Semua Data
        </button>
        <a href="{{ route('sertifikat.export', request()->query()) }}" class="btn btn-sm btn-success">
            Export Excel
        </a>
    </div>

    {{-- Tabel --}}
    <div class="card border-0" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#F7F9FC;">
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nomor Sertifikat</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Asal Sekolah</th>
                        <th>Tanggal Terbit</th>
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
                        <th style="width:420px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sertifikat as $i => $s)
                        <tr>
                            <td>{{ $sertifikat->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $s->nomor_sertifikat }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->asal_sekolah }}</td>
                            <td>{{ $s->tanggal_terbit?->format('d-m-Y') }}</td>
                            <td>
                                @if ($s->status_kirim === 'belum_terkirim')
                                    <span class="badge text-bg-secondary">Belum Terkirim</span>
                                @elseif ($s->status_kirim === 'terkirim')
                                    <span class="badge text-bg-success">Terkirim</span>
                                @else
                                    <span class="badge text-bg-danger">Gagal</span>
                                @endif
                            </td>
                            <td class="col-extra d-none">{{ $s->tempat_lahir }}</td>
                            <td class="col-extra d-none">{{ $s->tanggal_lahir?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $s->email }}</td>
                            <td class="col-extra d-none">{{ $s->telepon }}</td>
                            <td class="col-extra d-none">{{ $s->tanggal_mulai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $s->tanggal_selesai_pkl?->format('d-m-Y') ?? '—' }}</td>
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
                            <td class="col-extra d-none">{{ $s->tanggal_kirim?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $s->token }}</td>
                            <td>
                                <a href="{{ route('sertifikat.show', $s->id) }}"
                                    class="btn btn-sm btn-outline-secondary">Lihat</a>
                                <a href="{{ route('sertifikat.cetak', $s->id) }}" class="btn btn-sm text-white"
                                    style="background:#123B63;" target="_blank">Cetak</a>
                                <a href="{{ route('sertifikat.cetak-print-depan', $s->id) }}"
                                    class="btn btn-sm btn-outline-primary" target="_blank">Print Depan</a>
                                <a href="{{ route('sertifikat.cetak-nilai', $s->id) }}"
                                    class="btn btn-sm btn-outline-primary" target="_blank">Print Nilai</a>
                                <form method="POST" action="{{ route('sertifikat.kirim', $s->id) }}" class="d-inline"
                                    onsubmit="return confirm('{{ $s->status_kirim === 'terkirim' ? 'Sertifikat &quot;' . $s->nama . '&quot; sudah dikirim. Kirim ulang via Email &amp; WhatsApp?' : 'Kirim sertifikat &quot;' . $s->nama . '&quot; via Email &amp; WhatsApp?' }}');">
                                    @csrf
                                    @if ($s->status_kirim === 'terkirim')
                                        <button type="submit" class="btn btn-sm text-white"
                                            style="background:#F47B20;">Kirim Ulang</button>
                                    @else
                                        <button type="submit" class="btn btn-sm text-white"
                                            style="background:#F47B20;">Kirim</button>
                                    @endif
                                </form>
                                <a href="{{ route('sertifikat.edit', $s->id) }}"
                                    class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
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
                <div class="modal-header" style="background:#123B63; color:#fff; border-radius:14px 14px 0 0;">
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

    {{-- Panel samping: detail sertifikat --}}
@endsection

@push('scripts')
    <script>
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

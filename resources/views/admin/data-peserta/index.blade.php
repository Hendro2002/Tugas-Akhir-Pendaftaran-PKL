@extends('layouts.admin')

@section('title', 'Data Peserta PKL')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Data Peserta PKL</h3>
            <p class="page-sub">Peserta yang sudah diterima dan sedang menjalani PKL.</p>
        </div>
        <a href="{{ route('data-peserta.terhapus') }}" class="btn btn-outline-navy btn-sm">
            Data Terhapus
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="card card-soft mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('data-peserta.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label form-label-brand mb-1">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Nama / NIS / sekolah">
                </div>
                <div class="col-md-3">
                    <label class="form-label form-label-brand mb-1">Kolom Tanggal</label>
                    <select name="kolom_tanggal" class="form-select form-select-sm">
                        <option value="">-- Pilih --</option>
                        <option value="tanggal_mulai_pkl"
                            {{ request('kolom_tanggal') === 'tanggal_mulai_pkl' ? 'selected' : '' }}>Tanggal Mulai PKL
                        </option>
                        <option value="tanggal_selesai_pkl"
                            {{ request('kolom_tanggal') === 'tanggal_selesai_pkl' ? 'selected' : '' }}>Tanggal Selesai PKL
                        </option>
                        <option value="created_at" {{ request('kolom_tanggal') === 'created_at' ? 'selected' : '' }}>Tanggal
                            Daftar</option>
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
                    <a href="{{ route('data-peserta.index') }}" class="btn btn-sm btn-outline-navy">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Export --}}
    <div class="d-flex justify-content-between mb-2">
        <button type="button" class="btn btn-sm btn-outline-navy" id="btnExpandAll">
            &#9776; Tampilkan Semua Data
        </button>
        <form method="POST" action="{{ route('data-peserta.export') }}" class="d-inline">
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
                        <th style="width:70px;">Foto</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Asal Sekolah</th>
                        <th>Mulai PKL</th>
                        <th>Selesai PKL</th>
                        <th>Status PKL</th>
                        <th class="col-extra d-none">NIK</th>
                        <th class="col-extra d-none">Jenis Kelamin</th>
                        <th class="col-extra d-none">Tempat Lahir</th>
                        <th class="col-extra d-none">Tanggal Lahir</th>
                        <th class="col-extra d-none">Agama</th>
                        <th class="col-extra d-none">Alamat</th>
                        <th class="col-extra d-none">Kecamatan</th>
                        <th class="col-extra d-none">Kabupaten</th>
                        <th class="col-extra d-none">Kode Pos</th>
                        <th class="col-extra d-none">Telepon</th>
                        <th class="col-extra d-none">Email</th>
                        <th class="col-extra d-none">Nama Ayah</th>
                        <th class="col-extra d-none">Nama Ibu</th>
                        <th class="col-extra d-none">Jurusan</th>
                        <th class="col-extra d-none">Status Pendaftaran</th>
                        <th style="width:290px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $i => $p)
                        <tr>
                            <td class="nowrap">{{ $peserta->firstItem() + $i }}</td>
                            <td>
                                <img src="{{ route('admin.foto', $p->id_peserta_pkl) }}" alt="Foto {{ $p->nama }}"
                                    width="40" height="40" style="object-fit:cover; border-radius:50%;">
                            </td>
                            <td class="fw-semibold"><span class="clip"
                                    title="{{ $p->nama }}">{{ $p->nama }}</span></td>
                            <td class="nowrap">{{ $p->nis }}</td>
                            <td><span class="clip" title="{{ $p->asal_sekolah }}">{{ $p->asal_sekolah }}</span></td>
                            <td class="nowrap">{{ $p->tanggal_mulai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td class="nowrap">{{ $p->tanggal_selesai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td class="nowrap">
                                @if ($p->status_pkl === 'belum_mulai')
                                    <span class="badge text-bg-secondary">Belum Mulai</span>
                                @elseif ($p->status_pkl === 'berlangsung')
                                    <span class="badge badge-navy">Berlangsung</span>
                                @else
                                    <span class="badge text-bg-success">Selesai</span>
                                @endif
                            </td>
                            <td class="col-extra d-none">{{ $p->nik }}</td>
                            <td class="col-extra d-none">{{ $p->jenis_kelamin }}</td>
                            <td class="col-extra d-none">{{ $p->tempat_lahir }}</td>
                            <td class="col-extra d-none">{{ $p->tanggal_lahir?->format('d-m-Y') ?? '—' }}</td>
                            <td class="col-extra d-none">{{ $p->agama }}</td>
                            <td class="col-extra d-none">{{ $p->alamat }}</td>
                            <td class="col-extra d-none">{{ $p->kecamatan }}</td>
                            <td class="col-extra d-none">{{ $p->kabupaten }}</td>
                            <td class="col-extra d-none">{{ $p->kode_pos }}</td>
                            <td class="col-extra d-none">{{ $p->telepon }}</td>
                            <td class="col-extra d-none">{{ $p->email }}</td>
                            <td class="col-extra d-none">{{ $p->nama_ayah }}</td>
                            <td class="col-extra d-none">{{ $p->nama_ibu }}</td>
                            <td class="col-extra d-none">{{ $p->jurusan }}</td>
                            <td class="col-extra d-none">
                                {{ ucfirst(str_replace('_', ' ', (string) $p->status_pendaftaran)) }}</td>
                            <td class="aksi">
                                <a href="{{ route('data-peserta.edit', $p->id_peserta_pkl) }}"
                                    class="btn btn-sm btn-outline-navy">Edit</a>

                                {{-- Tombol Buat Sertifikat: ke form pembuatan sertifikat (Sprint 7) --}}
                                <a href="{{ route('sertifikat.create', $p->id_peserta_pkl) }}"
                                    class="btn btn-sm btn-orange">
                                    Buat Sertifikat
                                </a>

                                {{-- Tombol Kirim Jadwal: kirim notifikasi jadwal PKL manual (Sprint 7) --}}
                                <button type="button" class="btn btn-sm btn-outline-navy btn-kirim-jadwal"
                                    data-bs-toggle="modal" data-bs-target="#modalKirimJadwal"
                                    data-nama="{{ $p->nama }}"
                                    data-action="{{ route('data-peserta.kirim-jadwal', $p->id_peserta_pkl) }}">
                                    Kirim Jadwal
                                </button>

                                <button type="button" class="btn btn-sm btn-soft-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalHapus"
                                    data-action="{{ route('data-peserta.destroy', $p->id_peserta_pkl) }}"
                                    data-nama="{{ $p->nama }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada peserta yang diterima.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $peserta->links() }}
    </div>

    {{-- Modal konfirmasi kirim jadwal --}}
    <div class="modal fade" id="modalKirimJadwal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header modal-header-brand">
                    <h5 class="modal-title">Kirim Jadwal PKL</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="pesanKirimJadwal">Yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" id="formKirimJadwal">
                        @csrf
                        <button type="submit" class="btn btn-navy">Ya, Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Modal kirim jadwal
        var modalKirimJadwal = document.getElementById('modalKirimJadwal');
        modalKirimJadwal.addEventListener('show.bs.modal', function(event) {
            var tombol = event.relatedTarget;
            document.getElementById('pesanKirimJadwal').textContent =
                'Kirim jadwal PKL "' + tombol.getAttribute('data-nama') + '" via Email & WhatsApp?';
            document.getElementById('formKirimJadwal').setAttribute('action', tombol.getAttribute('data-action'));
        });

        // Modal hapus
        var modalHapus = document.getElementById('modalHapus');
        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function(event) {
                var tombol = event.relatedTarget;
                document.getElementById('pesanHapus').textContent =
                    'Yakin ingin menghapus peserta "' + tombol.getAttribute('data-nama') +
                    '"? Data bisa dikembalikan lewat halaman Data Terhapus.';
                document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-action'));
            });
        }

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

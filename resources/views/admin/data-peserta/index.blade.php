@extends('layouts.admin')

@section('title', 'Data Peserta PKL')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color:#123B63;">Data Peserta PKL</h3>
            <p class="text-muted mb-0" style="font-size:.875rem;">Peserta yang sudah diterima dan sedang menjalani PKL.</p>
        </div>
        <a href="{{ route('data-peserta.terhapus') }}" class="btn btn-outline-secondary btn-sm">
            Data Terhapus
        </a>
    </div>

    {{-- Filter bar --}}
    <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('data-peserta.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:.8rem; color:#123B63;">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                        placeholder="Nama / NIS / sekolah">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:.8rem; color:#123B63;">Kolom Tanggal</label>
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
                    <a href="{{ route('data-peserta.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Export --}}
    <div class="d-flex justify-content-between mb-2">
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnExpandAll">
            &#9776; Tampilkan Semua Data
        </button>
        <a href="{{ route('data-peserta.export', request()->query()) }}" class="btn btn-sm btn-success">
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
                        <th style="width:260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $i => $p)
                        <tr>
                            <td>{{ $peserta->firstItem() + $i }}</td>
                            <td>
                                <img src="{{ route('admin.foto', $p->id_peserta_pkl) }}" alt="Foto {{ $p->nama }}"
                                    width="40" height="40" style="object-fit:cover; border-radius:50%;">
                            </td>
                            <td class="fw-semibold">{{ $p->nama }}</td>
                            <td>{{ $p->nis }}</td>
                            <td>{{ $p->asal_sekolah }}</td>
                            <td>{{ $p->tanggal_mulai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td>{{ $p->tanggal_selesai_pkl?->format('d-m-Y') ?? '—' }}</td>
                            <td>
                                @if ($p->status_pkl === 'belum_mulai')
                                    <span class="badge text-bg-secondary">Belum Mulai</span>
                                @elseif ($p->status_pkl === 'berlangsung')
                                    <span class="badge" style="background:#123B63;">Berlangsung</span>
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
                            <td>
                                <a href="{{ route('data-peserta.edit', $p->id_peserta_pkl) }}"
                                    class="btn btn-sm btn-outline-secondary">Edit</a>

                                {{-- Tombol Buat Sertifikat: ke form pembuatan sertifikat (Sprint 7) --}}
                                <a href="{{ route('sertifikat.create', $p->id_peserta_pkl) }}"
                                    class="btn btn-sm text-white" style="background:#F47B20;">
                                    Buat Sertifikat
                                </a>

                                {{-- Tombol Kirim Jadwal: kirim notifikasi jadwal PKL manual (Sprint 7) --}}
                                <form method="POST"
                                    action="{{ route('data-peserta.kirim-jadwal', $p->id_peserta_pkl) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Kirim jadwal PKL &quot;{{ $p->nama }}&quot; via Email &amp; WhatsApp?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Kirim Jadwal</button>
                                </form>

                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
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

    {{-- Modal konfirmasi hapus (soft delete) --}}
    <div class="modal fade" id="modalHapus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header" style="background:#123B63; color:#fff; border-radius:14px 14px 0 0;">
                    <h5 class="modal-title">Hapus Peserta</h5>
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

@endsection

@push('scripts')
    <script>
        // Modal hapus
        var modalHapus = document.getElementById('modalHapus');
        modalHapus.addEventListener('show.bs.modal', function(event) {
            var tombol = event.relatedTarget;
            document.getElementById('pesanHapus').textContent =
                'Yakin ingin menghapus peserta "' + tombol.getAttribute('data-nama') +
                '"? Data bisa dikembalikan lewat halaman Data Terhapus.';
            document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-action'));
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

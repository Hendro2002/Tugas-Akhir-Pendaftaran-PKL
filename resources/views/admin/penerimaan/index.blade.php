@extends('layouts.admin')

@section('title', 'Penerimaan Peserta PKL')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Penerimaan Peserta PKL</h3>
            <p class="page-sub">Validasi pendaftar PKL yang masuk.</p>
        </div>
    </div>

    {{-- Tab --}}
    <div class="d-flex justify-content-between align-items-end mb-3">
        <ul class="nav nav-tabs mb-0">
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'menunggu' ? 'active' : '' }}"
                    href="{{ route('penerimaan.index', ['tab' => 'menunggu']) }}">
                    Menunggu
                    <span class="badge rounded-pill text-bg-warning ms-1">{{ $countMenunggu }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'ditolak' ? 'active' : '' }}"
                    href="{{ route('penerimaan.index', ['tab' => 'ditolak']) }}">
                    Ditolak
                    <span class="badge rounded-pill text-bg-danger ms-1">{{ $countDitolak }}</span>
                </a>
            </li>
        </ul>
        <button type="button" class="btn btn-sm btn-outline-navy" id="btnExpandAll">
            &#9776; Tampilkan Semua Data
        </button>
    </div>

    {{-- Tabel --}}
    <div class="card card-soft">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Asal Sekolah</th>
                        <th>Jurusan</th>
                        <th>Email</th>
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
                        <th class="col-extra d-none">Nama Ayah</th>
                        <th class="col-extra d-none">Nama Ibu</th>
                        <th class="col-extra d-none">Status Pendaftaran</th>
                        <th style="width:220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $i => $p)
                        <tr>
                            <td class="nowrap">{{ $peserta->firstItem() + $i }}</td>
                            <td class="fw-semibold"><span class="clip"
                                    title="{{ $p->nama }}">{{ $p->nama }}</span></td>
                            <td class="nowrap">{{ $p->nis }}</td>
                            <td><span class="clip" title="{{ $p->asal_sekolah }}">{{ $p->asal_sekolah }}</span></td>
                            <td><span class="clip" title="{{ $p->jurusan }}">{{ $p->jurusan }}</span></td>
                            <td class="nowrap">{{ $p->email }}</td>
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
                            <td class="col-extra d-none">{{ $p->nama_ayah }}</td>
                            <td class="col-extra d-none">{{ $p->nama_ibu }}</td>
                            <td class="col-extra d-none">
                                {{ ucfirst(str_replace('_', ' ', (string) $p->status_pendaftaran)) }}</td>
                            <td class="aksi">
                                <a href="{{ route('penerimaan.show', $p->id_peserta_pkl) }}"
                                    class="btn btn-sm btn-outline-navy">Detail</a>

                                @if ($tab === 'menunggu')
                                    {{-- ACC: trigger modal konfirmasi --}}
                                    <button type="button" class="btn btn-sm btn-orange" data-bs-toggle="modal"
                                        data-bs-target="#modalKonfirmasi"
                                        data-action="{{ route('penerimaan.terima', $p->id_peserta_pkl) }}" data-label="ACC"
                                        data-nama="{{ $p->nama }}" data-warna="success">
                                        ACC
                                    </button>

                                    {{-- Tolak: trigger modal konfirmasi --}}
                                    <button type="button" class="btn btn-sm btn-soft-danger" data-bs-toggle="modal"
                                        data-bs-target="#modalKonfirmasi"
                                        data-action="{{ route('penerimaan.tolak', $p->id_peserta_pkl) }}"
                                        data-label="Tolak" data-nama="{{ $p->nama }}" data-warna="danger">
                                        Tolak
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                @if ($tab === 'menunggu')
                                    Belum ada data pendaftar.
                                @else
                                    Belum ada peserta ditolak.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $peserta->links() }}
    </div>

    {{-- Modal konfirmasi ACC/Tolak --}}
    <div class="modal fade" id="modalKonfirmasi" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header modal-header-brand">
                    <h5 class="modal-title" id="modalJudul">Konfirmasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="modalPesan">Yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" id="formKonfirmasi">
                        @csrf
                        <button type="submit" class="btn" id="tombolKonfirmasi">Ya</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel samping: detail peserta --}}
@endsection

@push('scripts')
    <script>
        // Isi modal konfirmasi sesuai tombol yang diklik
        var modalKonfirmasi = document.getElementById('modalKonfirmasi');
        modalKonfirmasi.addEventListener('show.bs.modal', function(event) {
            var tombol = event.relatedTarget;
            var action = tombol.getAttribute('data-action');
            var label = tombol.getAttribute('data-label');
            var nama = tombol.getAttribute('data-nama');
            var warna = tombol.getAttribute('data-warna');

            document.getElementById('modalJudul').textContent = label + ' Peserta';
            document.getElementById('modalPesan').textContent =
                'Yakin ingin ' + label.toLowerCase() + ' pendaftar "' + nama + '"?';
            document.getElementById('formKonfirmasi').setAttribute('action', action);

            var btn = document.getElementById('tombolKonfirmasi');
            btn.textContent = 'Ya, ' + label;
            btn.className = 'btn btn-' + warna;
            if (warna === 'success') {
                btn.style.background = '#F47B20';
                btn.style.borderColor = '#F47B20';
            } else {
                btn.style.background = '';
                btn.style.borderColor = '';
            }

            // Reset kondisi tombol (bisa terklik lagi) tiap modal dibuka
            btn.disabled = false;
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

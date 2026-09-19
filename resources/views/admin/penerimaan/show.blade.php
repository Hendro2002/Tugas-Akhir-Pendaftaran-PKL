@extends('layouts.admin')

@section('title', 'Detail Pendaftar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color:#123B63;">Detail Pendaftar</h3>
            <p class="text-muted mb-0" style="font-size:.875rem;">Data lengkap pendaftar PKL.</p>
        </div>
        <a href="{{ route('penerimaan.index', ['tab' => $peserta->status_pendaftaran === 'ditolak' ? 'ditolak' : 'menunggu']) }}"
            class="btn btn-outline-secondary">Kembali</a>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        {{-- Foto + status --}}
        <div class="col-lg-3">
            <div class="card border-0" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body text-center">
                    <img src="{{ route('admin.foto', $peserta->id_peserta_pkl) }}" alt="Foto {{ $peserta->nama }}"
                        class="img-fluid mb-3" style="border-radius:12px; max-height:220px; object-fit:cover;">

                    <h5 class="fw-bold mb-1" style="color:#123B63;">{{ $peserta->nama }}</h5>

                    @if ($peserta->status_pendaftaran === 'pending')
                        <span class="badge text-bg-warning">Menunggu Validasi</span>
                    @elseif ($peserta->status_pendaftaran === 'ditolak')
                        <span class="badge text-bg-danger">Ditolak</span>
                    @endif
                </div>
            </div>

            @if ($peserta->status_pendaftaran === 'pending')
                <div class="d-grid gap-2 mt-3">
                    <button type="button" class="btn text-white" style="background:#F47B20;" data-bs-toggle="modal"
                        data-bs-target="#modalKonfirmasi"
                        data-action="{{ route('penerimaan.terima', $peserta->id_peserta_pkl) }}" data-label="ACC"
                        data-nama="{{ $peserta->nama }}" data-warna="success">
                        ACC Peserta
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalKonfirmasi"
                        data-action="{{ route('penerimaan.tolak', $peserta->id_peserta_pkl) }}" data-label="Tolak"
                        data-nama="{{ $peserta->nama }}" data-warna="danger">
                        Tolak Peserta
                    </button>
                </div>
            @endif
        </div>

        {{-- Data lengkap --}}
        <div class="col-lg-9">
            <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color:#123B63;">Data Diri</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th style="width:140px;" class="text-muted fw-normal">NIK</th>
                                    <td>{{ $peserta->nik }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">NIS</th>
                                    <td>{{ $peserta->nis }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Nama Lengkap</th>
                                    <td class="fw-semibold">{{ $peserta->nama }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Jenis Kelamin</th>
                                    <td>{{ $peserta->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Tempat Lahir</th>
                                    <td>{{ $peserta->tempat_lahir }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Tanggal Lahir</th>
                                    <td>{{ $peserta->tanggal_lahir?->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Agama</th>
                                    <td>{{ $peserta->agama }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th style="width:140px;" class="text-muted fw-normal">Alamat</th>
                                    <td>{{ $peserta->alamat }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Kecamatan</th>
                                    <td>{{ $peserta->kecamatan }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Kabupaten</th>
                                    <td>{{ $peserta->kabupaten }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Kode Pos</th>
                                    <td>{{ $peserta->kode_pos }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">No. Telepon</th>
                                    <td>{{ $peserta->telepon }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Email</th>
                                    <td>{{ $peserta->email }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color:#123B63;">Data Orang Tua</h5>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width:140px;" class="text-muted fw-normal">Nama Ayah</th>
                            <td>{{ $peserta->nama_ayah }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Nama Ibu</th>
                            <td>{{ $peserta->nama_ibu }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card border-0 mb-3" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color:#123B63;">Data Sekolah</h5>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width:140px;" class="text-muted fw-normal">Asal Sekolah</th>
                            <td>{{ $peserta->asal_sekolah }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Jurusan</th>
                            <td>{{ $peserta->jurusan }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card border-0" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color:#123B63;">Data PKL</h5>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width:140px;" class="text-muted fw-normal">Tanggal Mulai</th>
                            <td>{{ $peserta->tanggal_mulai_pkl?->format('d-m-Y') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Tanggal Selesai</th>
                            <td>{{ $peserta->tanggal_selesai_pkl?->format('d-m-Y') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Status PKL</th>
                            <td>{{ str_replace('_', ' ', ucfirst($peserta->status_pkl)) }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-normal">Terdaftar</th>
                            <td>{{ $peserta->created_at?->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal konfirmasi --}}
    <div class="modal fade" id="modalKonfirmasi" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header" style="background:#123B63; color:#fff; border-radius:14px 14px 0 0;">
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
@endsection

@push('scripts')
    <script>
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
    </script>
@endpush

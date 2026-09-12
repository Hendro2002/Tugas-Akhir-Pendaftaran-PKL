@extends('layouts.admin')

@section('title', 'Data Peserta Terhapus')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color:#123B63;">Data Peserta Terhapus</h3>
            <p class="text-muted mb-0" style="font-size:.875rem;">Arsip peserta yang sudah dihapus (soft delete).</p>
        </div>
        <a href="{{ route('data-peserta.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="card border-0" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#F7F9FC;">
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Asal Sekolah</th>
                        <th>Dihapus Pada</th>
                        <th style="width:220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $i => $p)
                        <tr>
                            <td>{{ $peserta->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $p->nama }}</td>
                            <td>{{ $p->nis }}</td>
                            <td>{{ $p->asal_sekolah }}</td>
                            <td>{{ $p->deleted_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-success"
                                        data-bs-toggle="modal" data-bs-target="#modalRestore"
                                        data-action="{{ route('data-peserta.restore', $p->id_peserta_pkl) }}"
                                        data-nama="{{ $p->nama }}">
                                    Restore
                                </button>

                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusPermanen"
                                        data-action="{{ route('data-peserta.hapus-permanen', $p->id_peserta_pkl) }}"
                                        data-nama="{{ $p->nama }}">
                                    Hapus Permanen
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada data yang terhapus.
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

    {{-- Modal konfirmasi restore --}}
    <div class="modal fade" id="modalRestore" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header" style="background:#123B63; color:#fff; border-radius:14px 14px 0 0;">
                    <h5 class="modal-title">Restore Peserta</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="pesanRestore">Yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" id="formRestore">
                        @csrf
                        <button type="submit" class="btn btn-success">Ya, Kembalikan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal konfirmasi hapus permanen --}}
    <div class="modal fade" id="modalHapusPermanen" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none; border-radius:14px;">
                <div class="modal-header" style="background:#123B63; color:#fff; border-radius:14px 14px 0 0;">
                    <h5 class="modal-title">Hapus Permanen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="pesanHapusPermanen">Yakin?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" id="formHapusPermanen">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus Permanen</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    var modalRestore = document.getElementById('modalRestore');
    modalRestore.addEventListener('show.bs.modal', function (event) {
        var tombol = event.relatedTarget;
        document.getElementById('pesanRestore').textContent =
            'Kembalikan data peserta "' + tombol.getAttribute('data-nama') + '" ke daftar peserta aktif?';
        document.getElementById('formRestore').setAttribute('action', tombol.getAttribute('data-action'));
    });

    var modalHapusPermanen = document.getElementById('modalHapusPermanen');
    modalHapusPermanen.addEventListener('show.bs.modal', function (event) {
        var tombol = event.relatedTarget;
        document.getElementById('pesanHapusPermanen').textContent =
            'Hapus PERMANEN peserta "' + tombol.getAttribute('data-nama') + '"? Data tidak dapat dikembalikan lagi.';
        document.getElementById('formHapusPermanen').setAttribute('action', tombol.getAttribute('data-action'));
    });
</script>
@endpush
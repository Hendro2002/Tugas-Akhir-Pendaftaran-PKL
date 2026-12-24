@extends(Auth::user()->hasRole('instruktur') ? 'layouts.portal' : 'layouts.admin')
@section('title', 'Validasi Logbook')
@section('content')
    <h1 class="page-title">
        Validasi Logbook Harian</h1>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form method="get" class="mb-3"><label for="search" class="form-label">Cari peserta</label>
        <div class="input-group"><input id="search" name="search" value="{{ $search }}" class="form-control"
                placeholder="Nama peserta"><button class="btn btn-outline-primary">Cari</button></div>
    </form>
    <div class="card card-soft"><div class="card-body p-0"><div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Waktu</th>
                    <th>Kegiatan</th>
                    <th>Keputusan</th>
                    <th>Status validasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logbooks as $item)
                    <tr>
                        <td>{{ $item->peserta->nama }}</td>
                        <td>{{ $item->waktu_kegiatan->format('d-m-Y H:i') }}</td>
                        <td>{{ $item->kegiatan }}</td>
                        <td>{{ in_array($item->status, ['diterima', 'ditolak'], true) ? ucfirst($item->status) : '—' }}
                            @if ($item->catatan_instruktur)
                                <br>{{ $item->catatan_instruktur }}
                            @endif
                        </td>
                        <td><span
                                class="badge text-bg-{{ $item->status === 'menunggu' ? 'warning' : 'success' }}">{{ $item->status === 'menunggu' ? 'Belum divalidasi' : 'Sudah divalidasi' }}</span>
                        </td>
                            <td><button class="btn btn-sm btn-brand" data-bs-toggle="modal"
                                data-bs-target="#validasi-{{ $item->id }}">{{ $item->status === 'menunggu' ? 'Validasi' : 'Edit' }}</button>
                            <div class="modal fade" id="validasi-{{ $item->id }}" tabindex="-1"
                                aria-labelledby="label-{{ $item->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="post"
                                            action="{{ route(request()->routeIs('instruktur.*') ? 'instruktur.logbook.validasi' : 'logbook.validasi', $item) }}">
                                            @csrf @method('PATCH')<div class="modal-header">
                                                <h2 class="modal-title fs-5" id="label-{{ $item->id }}">Validasi
                                                    logbook</h2><button type="button" class="btn-close"
                                                    data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body"><label class="form-label"
                                                    for="status-{{ $item->id }}">Status</label><select
                                                    id="status-{{ $item->id }}" name="status"
                                                    class="form-select mb-3">
                                                    <option value="diterima" @selected($item->status === 'diterima')>Diterima</option>
                                                    <option value="ditolak" @selected($item->status === 'ditolak')>Tidak diterima
                                                    </option>
                                                </select><label class="form-label"
                                                    for="catatan-{{ $item->id }}">Catatan instruktur</label>
                                                <textarea id="catatan-{{ $item->id }}" name="catatan_instruktur" class="form-control" maxlength="1000">{{ $item->catatan_instruktur }}</textarea>
                                            </div>
                                            <div class="modal-footer"><button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button><button
                                                    class="btn btn-primary">Simpan</button></div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty<tr>
                        <td colspan="6">Belum ada logbook.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div></div></div><div class="mt-3">{{ $logbooks->links() }}</div>
@endsection

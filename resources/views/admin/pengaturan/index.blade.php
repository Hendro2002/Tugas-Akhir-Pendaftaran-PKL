@extends('layouts.admin')

@section('title', 'Pengaturan Aplikasi')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold" style="color:#123B63;">Pengaturan Aplikasi</h3>
        <p class="text-muted mb-0" style="font-size:.875rem;">
            Kelola username &amp; password akun admin.
        </p>
    </div>

    <div class="row g-4">
        {{-- Username --}}
        <div class="col-md-6">
            <div class="card border-0 h-100" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:#123B63;">Username</h5>
                    <p class="text-muted mb-3" style="font-size:.85rem;">
                        Username dipakai untuk login &amp; tampil di navbar.
                    </p>

                    @if (session('suksesUsername'))
                        <div class="alert alert-success py-2" style="font-size:.85rem;">{{ session('suksesUsername') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pengaturan.username') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="username" class="form-label">Username Baru</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                id="username" name="username" value="{{ old('username', auth()->user()->name) }}"
                                placeholder="Masukkan username baru">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn text-white" style="background:#F47B20;">
                            Simpan Username
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Password --}}
        <div class="col-md-6">
            <div class="card border-0 h-100" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:#123B63;">Password</h5>
                    <p class="text-muted mb-3" style="font-size:.85rem;">
                        Password minimal 8 karakter.
                    </p>

                    @if (session('suksesPassword'))
                        <div class="alert alert-success py-2" style="font-size:.85rem;">{{ session('suksesPassword') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pengaturan.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="password_lama" class="form-label">Password Lama</label>
                            <input type="password" class="form-control @error('password_lama') is-invalid @enderror"
                                id="password_lama" name="password_lama" placeholder="Masukkan password lama">
                            @error('password_lama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_baru" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('password_baru') is-invalid @enderror"
                                id="password_baru" name="password_baru" placeholder="Masukkan password baru">
                            @error('password_baru')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control @error('konfirmasi_password') is-invalid @enderror"
                                id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password baru">
                            @error('konfirmasi_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn text-white" style="background:#F47B20;">
                            Simpan Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Email (read-only) --}}
        <div class="col-12">
            <div class="card border-0" style="border-radius:14px; box-shadow:0 4px 16px rgba(18,59,99,.10);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:#123B63;">Email Admin</h5>
                    <p class="text-muted mb-3" style="font-size:.85rem;">
                        Email tidak dapat diubah.
                    </p>

                    <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                </div>
            </div>
        </div>
    </div>
@endsection

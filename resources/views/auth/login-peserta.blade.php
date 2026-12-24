<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peserta - SIM PKL Elmuna</title>
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Tema warna 70-20-10: putih dominan, navy sekunder, oranye aksen */
        :root {
            --navy: #123B63;
            --orange: #F47B20;
        }

        body {
            background: #FFFFFF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #FFFFFF;
            border-radius: 16px;
            /* Efek 3D: shadow berlapis */
            box-shadow: 0 1px 2px rgba(18, 59, 99, .06),
                0 8px 24px rgba(18, 59, 99, .12),
                0 20px 48px rgba(18, 59, 99, .08);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1b5288 100%);
            color: #FFFFFF;
            padding: 32px 24px;
            text-align: center;
        }

        .login-header h1 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0;
        }

        .login-header p {
            font-size: .85rem;
            opacity: .85;
            margin: 6px 0 0;
        }

        .login-body {
            padding: 28px 24px 32px;
        }

        .form-label {
            font-weight: 600;
            color: var(--navy);
            font-size: .875rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 14px;
            border: 1px solid #d8e0e8;
        }

        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(244, 123, 32, .18);
        }

        .btn-login {
            background: var(--orange);
            border: none;
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 10px;
            padding: 11px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(244, 123, 32, .35);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-login:hover {
            background: #e06a12;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(244, 123, 32, .45);
        }

        .login-header a {
            display: inline-block;
        }

        .login-header img {
            height: 64px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="login-header">
            <a href="{{ url('/') }}"><img src="{{ asset('img/elmuna2.webp') }}" alt="Logo Elmuna"></a>
            <h4>Login Peserta</h4>
        </div>

        <div class="login-body">
            {{-- Pesan error umum --}}
            @if ($errors->any())
                <div class="alert alert-danger py-2" style="font-size:.875rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.siswa.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Login Peserta</button>
            </form>
            <p class="text-center mt-3 mb-0"><a href="{{ route('pendaftaran.create') }}">Belum punya akun? Daftar peserta</a></p>

        </div>
    </div>

</body>

</html>

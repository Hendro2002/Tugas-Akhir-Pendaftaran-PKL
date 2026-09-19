<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - SIM PKL Elmuna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Tema warna 70-20-10 */
        :root {
            --navy: #123B63;
            --orange: #F47B20;
        }

        body {
            background: #FFFFFF;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #212529;
        }

        .navbar-admin {
            background: linear-gradient(135deg, var(--navy) 0%, #1b5288 100%);
            box-shadow: 0 4px 16px rgba(18, 59, 99, .18);
        }

        .navbar-admin .navbar-brand {
            font-weight: 700;
            color: #FFFFFF;
        }

        .navbar-admin .nav-link {
            color: rgba(255, 255, 255, .85);
            font-weight: 500;
            transition: color .15s ease;
        }

        .navbar-admin .nav-link:hover,
        .navbar-admin .nav-link.active {
            color: var(--orange);
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(18, 59, 99, .18);
        }

        .btn-logout {
            background: none;
            border: none;
            color: #dc3545;
            padding: 0;
            font-size: .9rem;
        }

        .content-wrapper {
            padding: 28px 20px;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-admin">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">SIM PKL Elmuna</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navAdmin">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/penerimaan-peserta') ? 'active' : '' }}"
                            href="/admin/penerimaan-peserta">Penerimaan Peserta</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/data-peserta') ? 'active' : '' }}"
                            href="/admin/data-peserta">Data Peserta</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/sertifikat') ? 'active' : '' }}"
                            href="/admin/sertifikat">Sertifikat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/pengaturan') ? 'active' : '' }}"
                            href="/admin/pengaturan">Pengaturan</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{-- username yang sedang login --}}
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="px-3 py-1">
                                    @csrf
                                    <button type="submit" class="btn-logout">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="content-wrapper">
        <div class="container">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Proteksi klik ganda: disable tombol submit saat form sedang dikirim --}}
    <script>
        document.addEventListener('submit', function(event) {
            var form = event.target;
            if (form.tagName !== 'FORM') return;

            var tombol = form.querySelector('button[type="submit"], button:not([type])');
            if (!tombol || tombol.disabled) return;

            tombol.disabled = true;
            tombol.dataset.teksAsli = tombol.innerHTML;
            tombol.innerHTML = 'Memproses...';
        });
    </script>

    @stack('scripts')
</body>

</html>

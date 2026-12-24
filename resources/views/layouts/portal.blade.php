<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal') - SIM PKL Elmuna</title>
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @php
        $isPeserta = request()->routeIs('peserta.*');
        $user = $isPeserta ? auth('peserta')->user() : auth('web')->user();
        $menus = $isPeserta
            ? array_filter([
                ['route' => 'peserta.logbook', 'label' => 'Logbook', 'icon' => 'bi-journal-text', 'show' => $user->status_pendaftaran === 'diterima'],
                ['route' => 'peserta.sertifikat', 'label' => 'Sertifikat', 'icon' => 'bi-award', 'show' => true],
                ['route' => 'peserta.profil', 'label' => 'Edit Data Diri', 'icon' => 'bi-person-gear', 'show' => true],
            ], fn ($menu) => $menu['show'])
            : [
                ['route' => 'instruktur.logbook.index', 'label' => 'Logbook', 'icon' => 'bi-journal-text'],
                ['route' => 'instruktur.sertifikat.index', 'label' => 'Isi Nilai Sertifikat', 'icon' => 'bi-award'],
            ];
        $logoutRoute = $isPeserta ? 'logout.siswa' : 'logout';
    @endphp
    <style>
        :root { --navy: #123B63; --orange: #F47B20; --sidebar-w: 280px; }
        body { min-height: 100vh; background: #F4F6FA; color: #212529; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .portal-sidebar { position: fixed; inset: 0 auto 0 0; z-index: 1030; display: flex; width: var(--sidebar-w); flex-direction: column; padding: 1.25rem; background: var(--navy); color: #fff; }
        .portal-brand { display: flex; align-items: center; gap: .75rem; padding: .5rem .4rem 1.5rem; color: #fff; font-size: 1.05rem; font-weight: 700; text-decoration: none; }
        .portal-brand img { width: 42px; height: 42px; object-fit: contain; }
        .portal-caption { padding: .5rem .75rem; color: #b9c9d8; font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .portal-nav { display: grid; gap: .35rem; }
        .portal-nav a, .portal-logout { display: flex; width: 100%; align-items: center; gap: .75rem; border: 0; border-radius: 9px; padding: .75rem; background: transparent; color: #e7eef5; text-align: left; text-decoration: none; }
        .portal-nav a:hover, .portal-nav a.active, .portal-logout:hover { background: rgba(255,255,255,.13); color: #fff; }
        .portal-nav i, .portal-logout i { width: 1.25rem; font-size: 1.05rem; }
        .portal-user { margin-top: auto; border-top: 1px solid rgba(255,255,255,.18); padding-top: 1rem; }
        .portal-user-name { overflow: hidden; color: #fff; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
        .portal-user-role { color: #b9c9d8; font-size: .8rem; }
        .portal-main { min-height: 100vh; margin-left: var(--sidebar-w); }
        .portal-topbar { display: none; background: #fff; box-shadow: 0 2px 10px rgba(18,59,99,.08); }
        .portal-content { max-width: 1440px; margin: auto; padding: 2rem; }
        .page-title { margin-bottom: 0; color: var(--navy); font-weight: 700; }
        .page-sub { margin-bottom: 0; color: #6c757d; font-size: .875rem; }
        .card-soft { border: 0; border-radius: 14px; box-shadow: 0 4px 16px rgba(18,59,99,.10); }
        .btn-brand { border-color: var(--orange); background: var(--orange); color: #fff; }
        .btn-brand:hover { border-color: #db6b14; background: #db6b14; color: #fff; }
        .portal-mobile .offcanvas-header { background: var(--navy); color: #fff; }
        .portal-mobile .portal-sidebar { position: static; width: 100%; min-height: 100%; }
        @media (max-width: 991.98px) {
            .portal-sidebar.desktop { display: none; }
            .portal-main { margin-left: 0; }
            .portal-topbar { display: block; }
            .portal-content { padding: 1.25rem; }
        }
    </style>
</head>
<body>
    <aside class="portal-sidebar desktop">
        <a class="portal-brand" href="{{ $isPeserta ? route('peserta.dashboard') : route('instruktur.dashboard') }}">
            <img src="{{ asset('img/elmuna2.webp') }}" alt="">
            <span>SIM PKL Elmuna</span>
        </a>
        <div class="portal-caption">{{ $isPeserta ? 'Menu Peserta' : 'Menu Instruktur' }}</div>
        <nav class="portal-nav" aria-label="Menu utama">
            @foreach ($menus as $menu)
                <a href="{{ route($menu['route']) }}" @class(['active' => request()->routeIs($menu['route'])])>
                    <i class="bi {{ $menu['icon'] }}" aria-hidden="true"></i>{{ $menu['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="portal-user">
            <div class="portal-user-name">{{ $user->nama ?? $user->name }}</div>
            <div class="portal-user-role">{{ $isPeserta ? 'Peserta PKL' : 'Instruktur' }}</div>
            <form method="post" action="{{ route($logoutRoute) }}" class="mt-3">
                @csrf
                <button type="submit" class="portal-logout"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Keluar</button>
            </form>
        </div>
    </aside>

    <div class="portal-main">
        <nav class="navbar portal-topbar px-3">
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#portalMenu" aria-controls="portalMenu" aria-label="Buka menu">
                <i class="bi bi-list fs-3 text-primary"></i>
            </button>
            <span class="navbar-brand mb-0 fs-6 fw-bold">SIM PKL Elmuna</span>
        </nav>
        <div class="offcanvas offcanvas-start portal-mobile" tabindex="-1" id="portalMenu" aria-label="Menu portal">
            <div class="offcanvas-header"><h2 class="offcanvas-title fs-5">Menu {{ $isPeserta ? 'Peserta' : 'Instruktur' }}</h2><button class="btn-close btn-close-white" type="button" data-bs-dismiss="offcanvas" aria-label="Tutup"></button></div>
            <div class="offcanvas-body p-0">
                <aside class="portal-sidebar">
                    <nav class="portal-nav" aria-label="Menu utama">
                        @foreach ($menus as $menu)
                            <a href="{{ route($menu['route']) }}" @class(['active' => request()->routeIs($menu['route'])])><i class="bi {{ $menu['icon'] }}" aria-hidden="true"></i>{{ $menu['label'] }}</a>
                        @endforeach
                    </nav>
                    <form method="post" action="{{ route($logoutRoute) }}" class="portal-user">
                        @csrf
                        <button type="submit" class="portal-logout"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Keluar</button>
                    </form>
                </aside>
            </div>
        </div>
        <main class="portal-content">
            @if (session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
            @if (session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

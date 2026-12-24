<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Instruktur') - SIM PKL Elmuna</title>
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --navy: #123B63; --orange: #F47B20; }
        body { background: #F4F6FA; color: #212529; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar-brand { font-weight: 700; }
        .brand-nav { background: var(--navy); }
        .page-title { color: var(--navy); font-weight: 700; }
        .card-soft { border: 0; border-radius: 14px; box-shadow: 0 4px 16px rgba(18,59,99,.10); }
        .btn-brand { color: #fff; background: var(--orange); border-color: var(--orange); }
        .btn-brand:hover { color: #fff; background: #DB6B14; border-color: #DB6B14; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark brand-nav px-3 px-lg-4">
        <a class="navbar-brand" href="{{ route('instruktur.dashboard') }}">SIM PKL Elmuna <span class="fw-normal">· Instruktur</span></a>
        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-sm-flex gap-2">
                <a class="btn btn-sm btn-outline-light" href="{{ route('instruktur.logbook.index') }}"><i class="bi bi-journal-text me-1"></i>Logbook</a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('instruktur.sertifikat.index') }}"><i class="bi bi-award me-1"></i>Sertifikat</a>
            </div>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button></form>
        </div>
    </nav>
    <main class="container py-4 py-lg-5">
        @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
        @if(session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

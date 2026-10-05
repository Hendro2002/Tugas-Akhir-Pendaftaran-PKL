<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - SIM PKL Elmuna</title>
    <link rel="icon" href="{{ asset('img/icon1.webp') }}" type="image/webp">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Tema warna 70-20-10 */
        :root {
            --navy: #123B63;
            --orange: #F47B20;
            --sidebar-w: 300px;
        }

        /* Latar abu muda supaya kartu putih "pop" (sebelumnya kartu putih di atas
           putih = datar). */
        body {
            background: #F4F6FA;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #212529;
        }

        /* ===== Design system admin =====
           Semua view admin mewarisi aturan ini lewat layout, jadi cukup diubah
           di sini, bukan per-file. */
        /* Kartu: tepi hilang, bayangan halus, sudut membulat. */
        .card-soft {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(18, 59, 99, .10);
        }

        .page-title {
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 0;
        }

        .page-sub {
            color: #6C757D;
            font-size: .875rem;
            margin-bottom: 0;
        }

        .form-label-brand {
            color: var(--navy);
            font-size: .8rem;
        }

        /* Kartu statistik dashboard: garis warna di atas + angka besar. */
        .stat-card {
            overflow: hidden;
            border-top: 3px solid var(--navy);
        }

        .stat-label {
            font-size: .85rem;
        }

        .stat-value {
            font-size: 2.1rem;
            line-height: 1.1;
        }

        /* Kartu pintasan dashboard. */
        .shortcut {
            border: 1px solid #E3E9F0;
            border-radius: 12px;
            padding: 1rem;
            color: #212529;
            text-decoration: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .shortcut:hover {
            border-color: var(--navy);
            box-shadow: 0 4px 14px rgba(18, 59, 99, .12);
            color: #212529;
        }

        .shortcut-bar {
            display: block;
            width: 34px;
            height: 4px;
            border-radius: 2px;
            margin-bottom: .6rem;
        }

        .shortcut-judul {
            display: block;
            font-weight: 700;
            color: var(--navy);
        }

        .shortcut-ket {
            display: block;
            font-size: .8rem;
            color: #6C757D;
            margin-top: .15rem;
        }

        /* Tombol brand: orange/navy dipakai sebagai aksi utama, danger & success
           disamakan jadi garis tipis supaya tidak ramai warna di dalam tabel. */
        .btn-orange {
            background: var(--orange);
            border: 1px solid var(--orange);
            color: #FFFFFF;
        }

        .btn-orange:hover,
        .btn-orange:focus {
            background: #DB6B14;
            border-color: #DB6B14;
            color: #FFFFFF;
        }

        .btn-navy {
            background: var(--navy);
            border: 1px solid var(--navy);
            color: #FFFFFF;
        }

        .btn-navy:hover,
        .btn-navy:focus {
            background: #0E2F4F;
            border-color: #0E2F4F;
            color: #FFFFFF;
        }

        /* Aksi sekunder: garis navy, isi putih. */
        .btn-outline-navy {
            background: #FFFFFF;
            border: 1px solid var(--navy);
            color: var(--navy);
        }

        .btn-outline-navy:hover,
        .btn-outline-navy:focus {
            background: var(--navy);
            border-color: var(--navy);
            color: #FFFFFF;
        }

        .btn-soft-danger {
            background: #FFFFFF;
            border: 1px solid #E7A9B1;
            color: #B02A37;
        }

        .btn-soft-danger:hover {
            background: #B02A37;
            border-color: #B02A37;
            color: #FFFFFF;
        }

        .btn-soft-success {
            background: #FFFFFF;
            border: 1px solid #9CD3B2;
            color: #146C43;
        }

        .btn-soft-success:hover {
            background: #146C43;
            border-color: #146C43;
            color: #FFFFFF;
        }

        /* Header modal */
        .modal-header-brand {
            background: var(--navy);
            color: #FFFFFF;
            border-radius: 14px 14px 0 0;
            border: 0;
        }

        .badge-navy {
            background: var(--navy);
        }

        /* ===== Tabel: lebih rapat, isi sel tidak sembunyi-sembunyi ===== */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #F7F9FC;
            color: var(--navy);
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
            padding: .65rem .75rem;
            border-bottom: 1px solid #E3E9F0;
        }

        .table td {
            padding: .55rem .75rem;
            font-size: .85rem;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* Isi sel pendek (No/NIS/tanggal/status) tidak boleh turun baris. */
        .table td.nowrap,
        .table th.nowrap {
            white-space: nowrap;
        }

        /* Nama & sekolah yang panjang dipotong satu baris, penuh saat di-hover. */
        .clip {
            display: block;
            max-width: 190px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ===== Kolom Aksi: satu baris, rapat, tidak melompat =====
           Sebelumnya tiap tombolungkus sendiri sehingga baris tabel
           menjulang ±270px. */
        .aksi {
            white-space: nowrap;
        }

        .aksi .btn {
            --bs-btn-padding-y: .2rem;
            --bs-btn-padding-x: .5rem;
            --bs-btn-font-size: .78rem;
            --bs-btn-border-radius: .5rem;
        }

        /* ===== Sidebar =====
           Struktur menu & ikon mengikuti screenshot user (label "MENU",
           ikon kiri, panah kanan, footer "Login sebagai"), tapi warna
           TETAP brand navy/orange. */
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--navy) 0%, #1b5288 100%);
            box-shadow: 4px 0 20px rgba(18, 59, 99, .18);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            text-decoration: none;
            flex-shrink: 0;
            text-align: center;
        }

        /* Logo Elmuna (rasio 1299:264, transparan) — batas tinggi biar proporsional.
           Sekarang logo berdiri sendiri di atas teks brand, jadi boleh lebih besar
           (44px ≈ 217px lebar) tanpa memenuhi lebar sidebar 300px. */
        .sidebar-brand .brand-logo {
            height: 44px;
            width: auto;
        }

        .sidebar-brand .brand-text {
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.1;
            font-size: .95rem;
        }

        /* Label kategori, meniru screenshot ("MENU"). */
        .sidebar-nav-header {
            display: block;
            color: rgba(255, 255, 255, .55);
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: 8px 14px 6px;
        }

        .sidebar-nav {
            list-style: none;
            margin: 0;
            padding: 12px 10px;
            flex: 1;
        }

        /* Item menu: ikon kiri + label, panah chevron di kanan. */
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, .85);
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 4px;
            transition: background-color .15s ease, color .15s ease;
        }

        .sidebar-nav .nav-link .nav-icon {
            font-size: 1.05rem;
            line-height: 1;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-link .nav-text {
            flex: 1;
        }

        .sidebar-nav .nav-link .nav-arrow {
            font-size: .7rem;
            line-height: 1;
            opacity: .7;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255, 255, 255, .10);
            color: #FFFFFF;
        }

        .sidebar-nav .nav-link.active {
            background: var(--orange);
            color: #FFFFFF;
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active .nav-arrow {
            opacity: 1;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255, 255, 255, .12);
            flex-shrink: 0;
            background: rgba(255, 255, 255, .05);
            border-radius: 12px;
            margin: 12px;
        }

        /* Label kecil "Login sebagai" ala screenshot. */
        .sidebar-footer-label {
            color: rgba(255, 255, 255, .6);
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 6px;
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .sidebar-footer .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--orange);
            color: #FFFFFF;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-footer .user-name {
            color: #FFFFFF;
            font-weight: 600;
            font-size: .9rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-footer .user-email {
            color: rgba(255, 255, 255, .6);
            font-size: .78rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .btn-logout {
            background: none;
            border: none;
            color: #c9d1d9;
            padding: 0;
            font-size: .9rem;
        }

        .btn-logout:hover {
            color: #FFFFFF;
        }

        .content-wrapper {
            margin-left: var(--sidebar-w);
            padding: 28px 20px;
            min-height: 100vh;
        }

        .sidebar-fixed {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1045;
        }

        /* Offcanvas mobile — gradien navy, tombol tutup putih */
        #sidebarMobile {
            background: linear-gradient(180deg, var(--navy) 0%, #1b5288 100%);
        }

        #sidebarMobile .offcanvas-header {
            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        #sidebarMobile .offcanvas-title {
            color: #FFFFFF;
        }

        #sidebarMobile .sidebar {
            background: transparent;
            box-shadow: none;
        }

        /* ===== Mobile: topbar + offcanvas ===== */
        .topbar-mobile {
            display: none;
            background: linear-gradient(135deg, var(--navy) 0%, #1b5288 100%);
        }

        /* Tulisan brand di topbar mobile = PUTIH (sesuai permintaan). */
        .topbar-mobile .navbar-brand {
            color: #FFFFFF;
        }

        @media (max-width: 991.98px) {
            .sidebar-fixed {
                display: none;
            }

            .topbar-mobile {
                display: block;
            }

            .content-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    {{-- Sidebar desktop (fixed permanen) --}}
    <aside class="sidebar sidebar-fixed d-none d-lg-flex">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/elmuna2.webp') }}" alt="Logo Elmuna" class="brand-logo">
            <span class="brand-text">SIM PKL Elmuna</span>
        </a>

        <ul class="sidebar-nav">
            <span class="sidebar-nav-header">Menu</span>
            <li>
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-fill nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/penerimaan-peserta') ? 'active' : '' }}"
                    href="/admin/penerimaan-peserta">
                    <i class="bi bi-folder2-open nav-icon"></i>
                    <span class="nav-text">Penerimaan Peserta</span>
                    <i class="bi bi-chevron-right nav-arrow"></i>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/data-peserta*') ? 'active' : '' }}"
                    href="/admin/data-peserta">
                    <i class="bi bi-folder2-open nav-icon"></i>
                    <span class="nav-text">Data Peserta</span>
                    <i class="bi bi-chevron-right nav-arrow"></i>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/sertifikat*') ? 'active' : '' }}" href="/admin/sertifikat">
                    <i class="bi bi-award nav-icon"></i>
                    <span class="nav-text">Sertifikat</span>
                    <i class="bi bi-chevron-right nav-arrow"></i>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/pengaturan*') ? 'active' : '' }}" href="/admin/pengaturan">
                    <i class="bi bi-gear nav-icon"></i>
                    <span class="nav-text">Pengaturan</span>
                    <i class="bi bi-chevron-right nav-arrow"></i>
                </a>
            </li>
            <li>
                <a class="nav-link" href="{{ route('landing') }}">
                    <i class="bi bi-house-door nav-icon"></i>
                    <span class="nav-text">Halaman Awal</span>
                    <i class="bi bi-chevron-right nav-arrow"></i>
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start">
                        <i class="bi bi-box-arrow-right nav-icon"></i>
                        <span class="nav-text">Logout</span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </button>
                </form>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="sidebar-footer-label">Login sebagai</div>
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- Sidebar mobile (offcanvas) --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel"
        style="--bs-offcanvas-width: 300px;">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="sidebarMobileLabel">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Tutup"></button>
        </div>
        <div class="sidebar offcanvas-body d-flex flex-column p-0">
            <ul class="sidebar-nav">
                <span class="sidebar-nav-header">Menu</span>
                <li>
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-fill nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ request()->is('admin/penerimaan-peserta') ? 'active' : '' }}"
                        href="/admin/penerimaan-peserta">
                        <i class="bi bi-folder2-open nav-icon"></i>
                        <span class="nav-text">Penerimaan Peserta</span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ request()->is('admin/data-peserta*') ? 'active' : '' }}"
                        href="/admin/data-peserta">
                        <i class="bi bi-folder2-open nav-icon"></i>
                        <span class="nav-text">Data Peserta</span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ request()->is('admin/sertifikat*') ? 'active' : '' }}"
                        href="/admin/sertifikat">
                        <i class="bi bi-award nav-icon"></i>
                        <span class="nav-text">Sertifikat</span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a class="nav-link {{ request()->is('admin/pengaturan*') ? 'active' : '' }}"
                        href="/admin/pengaturan">
                        <i class="bi bi-gear nav-icon"></i>
                        <span class="nav-text">Pengaturan</span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="{{ route('landing') }}">
                        <i class="bi bi-house-door nav-icon"></i>
                        <span class="nav-text">Halaman Awal</span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start">
                            <i class="bi bi-box-arrow-right nav-icon"></i>
                            <span class="nav-text">Logout</span>
                            <i class="bi bi-chevron-right nav-arrow"></i>
                        </button>
                    </form>
                </li>
            </ul>
            <div class="sidebar-footer mt-auto">
                <div class="sidebar-footer-label">Login sebagai</div>
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div>
                        <div class="user-name">{{ Auth::user()->name }} [Admin]</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Topbar hanya di mobile --}}
    <nav class="navbar topbar-mobile d-lg-none">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile"
                aria-controls="sidebarMobile" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <span class="navbar-brand mb-0 h1" style="font-size:1.05rem; font-weight:700;">SIM PKL Elmuna</span>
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

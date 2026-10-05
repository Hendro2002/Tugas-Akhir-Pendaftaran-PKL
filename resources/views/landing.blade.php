<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM PKL Elmuna - Pendaftaran PKL Online</title>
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
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #212529;
        }

        .navbar-landing {
            background: #FFFFFF;
            box-shadow: 0 2px 12px rgba(18, 59, 99, .08);
        }

        .navbar-landing .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--navy);
        }

        /* Logo Elmuna transparan — batas tinggi, rasio dijaga lewat width:auto */
        .navbar-landing .brand-logo {
            height: 42px;
            width: auto;
        }

        .navbar-landing .brand-text {
            font-weight: 700;
            line-height: 1.1;
        }

        .btn-orange {
            background: var(--orange);
            border: none;
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 22px;
            box-shadow: 0 4px 12px rgba(244, 123, 32, .35);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-orange:hover {
            background: #e06a12;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(244, 123, 32, .45);
        }

        .btn-outline-navy {
            border: 2px solid var(--navy);
            color: var(--navy);
            font-weight: 600;
            border-radius: 10px;
            padding: 8px 18px;
        }

        .btn-outline-navy:hover {
            background: var(--navy);
            color: #FFFFFF;
        }

        /* Hero — section navy */
        .hero {
            background: linear-gradient(135deg, var(--navy) 0%, #1b5288 100%);
            color: #FFFFFF;
            padding: 90px 0 100px;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 2.5rem;
        }

        .hero p {
            opacity: .9;
            font-size: 1.05rem;
        }

        .section-title {
            color: var(--navy);
            font-weight: 700;
        }

        .card-3d {
            border: none;
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 1px 2px rgba(18, 59, 99, .06),
                0 8px 24px rgba(18, 59, 99, .10);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .card-3d:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 8px rgba(18, 59, 99, .08),
                0 16px 36px rgba(18, 59, 99, .16);
        }

        .step-number {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--orange);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(244, 123, 32, .35);
            flex-shrink: 0;
        }

        footer {
            background: var(--navy);
            color: rgba(255, 255, 255, .8);
            padding: 24px 0;
            font-size: .875rem;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-landing sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">
                <img src="{{ asset('img/elmuna2.webp') }}" alt="Logo Elmuna" class="brand-logo">
            </a>
            <div class="ms-auto">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-orange btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-navy btn-sm">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="mb-3">Pendaftaran PKL Online</h1>
                    <p class="mb-4">
                        Lembaga Kursus Privat Elmuna — Kabupaten Kebumen.<br>
                        Daftar Praktik Kerja Lapangan langsung dari rumah, tanpa perlu datang ke kantor.
                    </p>
                    <a href="{{ route('pendaftaran.create') }}" class="btn btn-orange btn-lg">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Profil Singkat --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Profil Singkat</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card-3d p-4">
                        <p class="mb-0">
                            Elmuna adalah lembaga kursus privat yang berlokasi di Kabupaten Kebumen.
                            Kami membuka kesempatan Praktik Kerja Lapangan (PKL) bagi siswa SMK/SMA
                            untuk mengembangkan kompetensi di bidang teknologi informasi dan administrasi.
                            Melalui program PKL ini, peserta mendapatkan pengalaman kerja nyata,
                            bimbingan langsung dari praktisi, serta sertifikat resmi setelah menyelesaikan program.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Cara Mendaftar --}}
    <section class="py-5" style="background:#F7F9FC;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Cara Mendaftar</h2>
                <p class="text-muted mb-0">Empat langkah mudah untuk mengikuti program PKL.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="step-number">1</div>
                            <h5 class="mb-0 fw-bold" style="color:var(--navy);">Isi Form</h5>
                        </div>
                        <p class="text-muted mb-0" style="font-size:.9rem;">
                            Lengkapi data diri, data orang tua, dan data sekolah pada form pendaftaran online.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="step-number">2</div>
                            <h5 class="mb-0 fw-bold" style="color:var(--navy);">Tunggu Validasi</h5>
                        </div>
                        <p class="text-muted mb-0" style="font-size:.9rem;">
                            Admin akan memeriksa kelengkapan data pendaftaran Anda.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="step-number">3</div>
                            <h5 class="mb-0 fw-bold" style="color:var(--navy);">Pengumuman</h5>
                        </div>
                        <p class="text-muted mb-0" style="font-size:.9rem;">
                            Hasil seleksi dikirim otomatis via Email dan WhatsApp yang Anda daftarkan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="step-number">4</div>
                            <h5 class="mb-0 fw-bold" style="color:var(--navy);">Ikuti PKL</h5>
                        </div>
                        <p class="text-muted mb-0" style="font-size:.9rem;">
                            Jika diterima, ikuti program PKL sesuai jadwal yang ditentukan admin.
                        </p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-orange btn-lg">Mulai Daftar</a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer>
        <div class="container text-center">
            &copy; {{ date('Y') }} SIM PKL Elmuna — Kabupaten Kebumen. Hak cipta dilindungi.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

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
            --navy2: #1b5288;
            --orange: #F47B20;
            --bg: #F7F9FC;
        }

        body {
            background: #FFFFFF;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #212529;
            line-height: 1.6;
        }

        /* Navbar */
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

        /* Tombol */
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

        .btn-ghost {
            border: 2px solid rgba(255, 255, 255, .6);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 22px;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, .12);
            color: #FFFFFF;
        }

        /* Hero — section navy */
        .hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 100%);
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

        .hero-illustration {
            width: 100%;
            max-width: 420px;
            height: auto;
        }

        /* Section */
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

        .icon-box {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #fff3e8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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

        /* Syarat checklist */
        .syarat-item {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            gap: 12px;
            align-items: center;
            box-shadow: 0 4px 14px rgba(18, 59, 99, .07);
        }

        .syarat-check {
            color: #FFFFFF;
            background: #22a06b;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        /* FAQ */
        .faq-item {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 4px 14px rgba(18, 59, 99, .07);
        }

        .faq-item summary {
            cursor: pointer;
            font-weight: 600;
            color: var(--navy);
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: '+';
            font-size: 1.25rem;
            color: var(--orange);
            font-weight: 700;
            transition: transform .15s ease;
        }

        .faq-item[open] summary::after {
            content: '−';
        }

        .faq-item p {
            margin: 10px 0 0;
            font-size: .9rem;
            color: #6c757d;
        }

        .cta {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 100%);
            color: #FFFFFF;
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
                    <a href="{{ route('login.siswa') }}" class="btn btn-outline-navy btn-sm">Login Siswa</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-navy btn-sm">Login Admin / Instruktur</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <h1 class="mb-3">Wujudkan Pengalaman Kerja Nyata Lewat PKL di Elmuna</h1>
                    <p class="mb-4">
                        Lembaga Kursus Privat Elmuna, Kabupaten Kebumen. Daftar Praktik Kerja Lapangan
                        langsung dari rumah, tanpa perlu datang ke kantor.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('pendaftaran.create') }}" class="btn btn-orange btn-lg">Daftar Sekarang</a>
                        <a href="#cara" class="btn btn-ghost btn-lg">Lihat Cara Mendaftar</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <svg class="hero-illustration" viewBox="0 0 400 320" xmlns="http://www.w3.org/2000/svg"
                        role="img" aria-label="Ilustrasi pendaftaran online">
                        <circle cx="200" cy="160" r="140" fill="#ffffff" opacity=".08" />
                        <circle cx="320" cy="60" r="30" fill="#f97b1c" opacity=".9" />
                        <circle cx="70" cy="250" r="18" fill="#f97b1c" opacity=".7" />
                        <!-- laptop -->
                        <rect x="95" y="90" width="210" height="135" rx="10" fill="#0c2a49" />
                        <rect x="105" y="100" width="190" height="115" rx="5" fill="#ffffff" />
                        <rect x="40" y="225" width="320" height="14" rx="7" fill="#d5dfeb" />
                        <rect x="165" y="225" width="70" height="6" rx="3" fill="#b4c4d6" />
                        <!-- isi layar: form -->
                        <rect x="118" y="112" width="70" height="8" rx="4" fill="#12385f" />
                        <rect x="118" y="130" width="164" height="14" rx="4" fill="#e7eef6" />
                        <rect x="118" y="152" width="164" height="14" rx="4" fill="#e7eef6" />
                        <rect x="118" y="174" width="100" height="14" rx="4" fill="#e7eef6" />
                        <rect x="118" y="194" width="64" height="14" rx="7" fill="#f97b1c" />
                        <!-- kartu centang -->
                        <g>
                            <rect x="270" y="150" width="100" height="56" rx="12" fill="#fff" />
                            <circle cx="298" cy="178" r="13" fill="#22a06b" />
                            <path d="M291 178l5 5 9-10" stroke="#fff" stroke-width="3" fill="none"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <rect x="318" y="168" width="40" height="6" rx="3" fill="#12385f" />
                            <rect x="318" y="182" width="28" height="6" rx="3" fill="#b4c4d6" />
                        </g>
                        <!-- topi wisuda -->
                        <g transform="translate(60 70)">
                            <polygon points="40,0 80,18 40,36 0,18" fill="#f97b1c" />
                            <path d="M18 28v20c0 8 44 8 44 0V28l-22 10z" fill="#d9640f" />
                            <line x1="80" y1="18" x2="80" y2="44" stroke="#fff"
                                stroke-width="3" />
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Profil Singkat --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Profil Singkat</h2>
                <p class="text-muted mb-0">Mengenal Elmuna lebih dekat</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card-3d p-4">
                        <p class="mb-0">
                            Elmuna adalah lembaga kursus privat yang berlokasi di Kabupaten Kebumen.
                            Kami membuka kesempatan Praktik Kerja Lapangan (PKL) bagi siswa SMK/SMA
                            untuk mengembangkan kompetensi di bidang teknologi informasi dan administrasi.
                            Selama PKL, kamu belajar langsung dari praktik, dibimbing oleh pembimbing yang
                            berpengalaman, dan mendapatkan bekal yang berguna untuk dunia kerja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="py-5" style="background:var(--bg);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Kenapa PKL di Elmuna?</h2>
                <p class="text-muted mb-0">Pengalaman belajar yang terarah dan menyenangkan</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="icon-box">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#f97b1c"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="8" r="3.5" />
                                <path d="M2 20c0-4 3-6 7-6s7 2 7 6" />
                                <path d="M17 11a3 3 0 100-6M22 20c0-3-2-5-5-5.7" />
                            </svg>
                        </div>
                        <h5 class="fw-bold mb-2 mt-3" style="color:var(--navy);">Dibimbing Langsung</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">Pembimbing berpengalaman mendampingi
                            proses belajarmu.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="icon-box">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#f97b1c"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="12" rx="2" />
                                <path d="M8 20h8M12 16v4" />
                            </svg>
                        </div>
                        <h5 class="fw-bold mb-2 mt-3" style="color:var(--navy);">Praktik Dunia Nyata</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">Terlibat langsung dalam pekerjaan, bukan
                            sekadar teori.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="icon-box">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#f97b1c"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12l9-8 9 8" />
                                <path d="M5 10v10h14V10" />
                            </svg>
                        </div>
                        <h5 class="fw-bold mb-2 mt-3" style="color:var(--navy);">Daftar dari Rumah</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">Pendaftaran 100% online, tanpa perlu
                            datang ke kantor.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-3d h-100 p-4">
                        <div class="icon-box">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#f97b1c"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 5h16v11H8l-4 4z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold mb-2 mt-3" style="color:var(--navy);">Info Otomatis</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">Hasil seleksi dikirim lewat Email dan
                            WhatsApp.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Cara Mendaftar --}}
    <section id="cara" class="py-5">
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
        </div>
    </section>

    {{-- Persyaratan --}}
    <section class="py-5" style="background:var(--bg);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Persyaratan Pendaftaran</h2>
                <p class="text-muted mb-0">Siapkan hal berikut sebelum mengisi formulir</p>
            </div>
            <div class="row justify-content-center g-3" style="max-width:720px;margin:0 auto;">
                <div class="col-12 syarat-item">
                    <span class="syarat-check">✓</span>
                    Siswa aktif SMK/SMA sederajat
                </div>
                <div class="col-12 syarat-item">
                    <span class="syarat-check">✓</span>
                    Data diri dan data orang tua/wali yang lengkap
                </div>
                <div class="col-12 syarat-item">
                    <span class="syarat-check">✓</span>
                    Data sekolah dan surat pengantar dari sekolah
                </div>
                <div class="col-12 syarat-item">
                    <span class="syarat-check">✓</span>
                    Nomor WhatsApp dan Email yang aktif
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Pertanyaan Umum</h2>
                <p class="text-muted mb-0">Masih ragu? Cek jawabannya di sini</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <details class="faq-item mb-3">
                        <summary>Apakah pendaftaran ini berbayar?</summary>
                        <p>Sesuaikan jawaban ini dengan kebijakan Elmuna (misalnya: pendaftaran PKL tidak dipungut
                            biaya).</p>
                    </details>
                    <details class="faq-item mb-3">
                        <summary>Berapa lama proses validasi?</summary>
                        <p>Admin akan memeriksa data kamu secepatnya. Hasilnya dikirim lewat Email dan WhatsApp.</p>
                    </details>
                    <details class="faq-item mb-3">
                        <summary>Bagaimana jika data saya salah?</summary>
                        <p>Hubungi admin Elmuna agar data pendaftaranmu bisa diperbaiki.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta py-5" id="daftar">
        <div class="container text-center">
            <h2 class="section-title mb-3 text-white">Siap Memulai Langkah Pertamamu?</h2>
            <p class="mb-4" style="opacity:.9;">Isi formulir pendaftaran hanya dalam beberapa menit.</p>
            <a href="{{ route('pendaftaran.create') }}" class="btn btn-orange btn-lg">Mulai Daftar</a>
        </div>
    </section>

    {{-- Footer --}}
    <footer>
        <div class="container text-center">
            &copy; {{ date('Y') }} SIM PKL Elmuna — Elmuna Kebumen. Hak cipta dilindungi.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

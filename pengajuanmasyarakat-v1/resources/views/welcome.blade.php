
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengajuan Masyarakat | Portal Pelayanan Digital</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #087e8b;
            --primary-dark: #075b69;
            --navy: #142b45;
            --text: #52657b;
            --muted: #8291a3;
            --bg: #f5f9fb;
            --white: #ffffff;
            --border: #e8eef2;
            --soft: #e9f7f6;
            --shadow: 0 18px 55px rgba(20,43,69,.09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--navy);
            background: var(--white);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: min(1160px, 88%);
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            height: 82px;
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(232,238,242,.9);
        }

        .nav-inner {
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(135deg, #0c9a9b, #076475);
            box-shadow: 0 7px 17px rgba(8,126,139,.22);
            font-size: 21px;
        }

        .brand span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 700;
            color: #617187;
            transition: .2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 21px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
            transition: .25s;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 7px 18px rgba(8,126,139,.19);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 11px 24px rgba(8,126,139,.25);
        }

        .btn-light {
            color: var(--primary);
            background: white;
            border: 1px solid #d8e8e9;
        }

        .btn-light:hover {
            background: var(--soft);
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            padding: 88px 0 100px;
            background:
                radial-gradient(circle at 85% 20%, rgba(8,126,139,.11), transparent 27%),
                linear-gradient(120deg, #f0faf9 0%, #f7fafc 65%, #edf6fa 100%);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(8,126,139,.09);
            border-radius: 50%;
            right: -150px;
            bottom: -240px;
        }

        .hero-grid {
            position: relative;
            display: grid;
            grid-template-columns: 1.02fr .98fr;
            gap: 65px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            background: #dff3f1;
            color: var(--primary-dark);
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            background: #0b9b8d;
            border-radius: 50%;
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(38px, 4.5vw, 58px);
            line-height: 1.16;
            letter-spacing: -2.5px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-description {
            max-width: 520px;
            color: #687b8e;
            font-size: 15px;
            line-height: 1.95;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-bottom: 35px;
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #718196;
            font-size: 12px;
            font-weight: 600;
        }

        .note-icon {
            width: 29px;
            height: 29px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dff3ec;
            color: #12866e;
        }

        /* HERO DASHBOARD ILLUSTRATION */

        .dashboard-wrap {
            position: relative;
            padding: 12px;
        }

        .dashboard {
            position: relative;
            z-index: 2;
            padding: 24px;
            background: white;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 23px;
            box-shadow: 0 25px 75px rgba(22,58,79,.13);
            transform: rotate(1deg);
        }

        .dash-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .dash-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .dash-subtitle {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .dash-avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--soft);
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .dash-welcome {
            padding: 18px;
            border-radius: 15px;
            background: linear-gradient(120deg, #087e8b, #075c70);
            color: white;
            margin-bottom: 19px;
        }

        .dash-welcome small {
            color: #c9efed;
            font-size: 10px;
        }

        .dash-welcome h3 {
            font-size: 20px;
            margin: 7px 0;
        }

        .dash-welcome p {
            color: #d9f2ef;
            font-size: 10px;
        }

        .dash-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 22px;
        }

        .stat {
            background: #f5f8fa;
            border: 1px solid #edf1f4;
            border-radius: 12px;
            padding: 13px 10px;
        }

        .stat-icon {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .stat strong {
            display: block;
            font-size: 18px;
            color: var(--navy);
        }

        .stat span {
            display: block;
            color: var(--muted);
            font-size: 9px;
            margin-top: 4px;
        }

        .dash-section-title {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .dash-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-top: 1px solid #edf1f4;
        }

        .dash-row-icon {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: #eaf6f5;
            display: grid;
            place-items: center;
            font-size: 15px;
        }

        .dash-row-info {
            flex: 1;
        }

        .dash-row-info strong {
            display: block;
            font-size: 10px;
        }

        .dash-row-info small {
            color: var(--muted);
            font-size: 9px;
        }

        .status {
            padding: 5px 8px;
            border-radius: 30px;
            background: #fff4df;
            color: #a86b12;
            font-size: 9px;
            font-weight: 800;
        }

        .status.done {
            background: #e2f6ec;
            color: #16845b;
        }

        .float-card {
            position: absolute;
            z-index: 3;
            right: -24px;
            bottom: 5px;
            padding: 14px 17px;
            background: white;
            border-radius: 13px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .float-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #e2f6ec;
            color: #16845b;
        }

        .float-card strong {
            display: block;
            font-size: 11px;
        }

        .float-card small {
            color: var(--muted);
            font-size: 9px;
        }

        /* GENERAL SECTION */

        section {
            padding: 88px 0;
        }

        .section-heading {
            max-width: 650px;
            text-align: center;
            margin: 0 auto 45px;
        }

        .section-heading small {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(27px, 3vw, 36px);
            letter-spacing: -1px;
            margin: 12px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* SERVICES */

        .services {
            background: #fff;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .service-card {
            position: relative;
            overflow: hidden;
            padding: 27px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            border-color: #b9dddd;
            box-shadow: var(--shadow);
        }

        .service-icon {
            width: 53px;
            height: 53px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: #e9f7f6;
            color: var(--primary);
            font-size: 24px;
            margin-bottom: 21px;
        }

        .service-card h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .service-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            min-height: 44px;
        }

        .service-link {
            display: inline-flex;
            margin-top: 18px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
        }

        /* ABOUT */

        .about {
            background: #f3f8fa;
        }

        .about-grid {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            align-items: center;
            gap: 65px;
        }

        .about-visual {
            min-height: 330px;
            border-radius: 23px;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 20% 20%, rgba(255,255,255,.35), transparent 25%),
                linear-gradient(135deg, #0b8c91, #124b68);
            color: white;
            text-align: center;
        }

        .about-visual-inner {
            max-width: 280px;
        }

        .about-building {
            font-size: 70px;
            margin-bottom: 18px;
        }

        .about-visual h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 22px;
            line-height: 1.4;
        }

        .about-content small {
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .about-content h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 34px;
            letter-spacing: -1px;
            margin: 13px 0 17px;
        }

        .about-content > p {
            color: var(--text);
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 24px;
        }

        .benefit {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin: 17px 0;
        }

        .benefit-check {
            flex-shrink: 0;
            width: 27px;
            height: 27px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dff3ec;
            color: #12866e;
            font-size: 12px;
            font-weight: 800;
        }

        .benefit strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .benefit span {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* PROCESS */

        .process-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .process-card {
            text-align: center;
            padding: 24px 15px;
        }

        .process-number {
            width: 58px;
            height: 58px;
            margin: 0 auto 20px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: #e4f5f3;
            color: var(--primary);
            font-size: 20px;
            font-weight: 800;
        }

        .process-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .process-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* CTA */

        .cta {
            padding: 0 0 85px;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            padding: 55px 35px;
            text-align: center;
            border-radius: 23px;
            background: linear-gradient(120deg, #087e8b, #104d67);
            color: white;
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .cta-box::before {
            width: 250px;
            height: 250px;
            left: -100px;
            top: -140px;
        }

        .cta-box::after {
            width: 300px;
            height: 300px;
            right: -100px;
            bottom: -210px;
        }

        .cta-box h2 {
            position: relative;
            z-index: 1;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 31px;
            margin-bottom: 13px;
        }

        .cta-box p {
            position: relative;
            z-index: 1;
            max-width: 560px;
            margin: 0 auto 25px;
            color: #d6eeee;
            font-size: 13px;
            line-height: 1.8;
        }

        .cta-box .btn {
            position: relative;
            z-index: 1;
            color: var(--primary);
            background: white;
        }

        /* FOOTER */

        footer {
            background: #122b40;
            color: #d7e2e9;
            padding: 48px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 45px;
            padding-bottom: 35px;
        }

        .footer-brand {
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .footer-grid p {
            max-width: 340px;
            color: #a9bdca;
            font-size: 12px;
            line-height: 1.9;
        }

        .footer-grid h4 {
            color: white;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .footer-grid a {
            display: block;
            color: #a9bdca;
            font-size: 12px;
            margin: 11px 0;
        }

        .footer-grid a:hover {
            color: white;
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 19px;
            text-align: center;
            color: #9aafbd;
            font-size: 11px;
        }

        /* MOBILE */

        @media(max-width: 950px) {
            .hero-grid {
                gap: 35px;
            }

            .nav-links {
                gap: 17px;
            }

            .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-grid {
                gap: 35px;
            }
        }

        @media(max-width: 720px) {
            .navbar {
                height: auto;
                padding: 15px 0;
            }

            .nav-inner {
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                padding: 7px 0;
                gap: 23px;
            }

            .nav-links a {
                white-space: nowrap;
            }

            .nav-actions {
                margin-left: auto;
            }

            .hero {
                padding: 60px 0 75px;
            }

            .hero-grid,
            .about-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 42px;
            }

            .dashboard-wrap {
                max-width: 530px;
                width: 100%;
                margin: 15px auto 0;
            }

            .about-visual {
                min-height: 260px;
            }

            .process-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-brand-column {
                grid-column: 1 / -1;
            }
        }

        @media(max-width: 480px) {
            .container {
                width: 90%;
            }

            .brand {
                font-size: 14px;
            }

            .brand-icon {
                width: 37px;
                height: 37px;
            }

            .nav-actions .btn {
                padding: 10px 14px;
                font-size: 11px;
            }

            .hero h1 {
                font-size: 37px;
                letter-spacing: -1.7px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .dashboard {
                padding: 17px;
            }

            .float-card {
                right: -5px;
                bottom: -17px;
            }

            section {
                padding: 65px 0;
            }

            .service-grid,
            .process-grid {
                grid-template-columns: 1fr;
            }

            .about-content h2 {
                font-size: 28px;
            }

            .cta-box {
                padding: 42px 20px;
            }

            .cta-box h2 {
                font-size: 25px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .footer-brand-column {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container nav-inner">

            <a href="#beranda" class="brand">
                <div class="brand-icon">▦</div>
                <div>PENGAJUAN <span>MASYARAKAT</span></div>
            </a>

            <div class="nav-links">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur Pengajuan</a>
                <a href="{{ route('syarat') }}">Syarat Bantuan</a>
            </div>

            <div class="nav-actions">
                <a href="{{ url('/login') }}" class="btn btn-primary">
                    Masuk <span>→</span>
                </a>
            </div>

        </div>
    </nav>

    <!-- HERO -->
    <header class="hero" id="beranda">
        <div class="container hero-grid">

            <div class="hero-content">
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    SISTEM PELAYANAN PUBLIK DIGITAL
                </div>

                <h1>
                    Pelayanan Masyarakat
                    Lebih <span>Mudah, Cepat</span>
                    dan Transparan.
                </h1>

                <p class="hero-description">
                    Selamat datang di Sistem Informasi Pengajuan Masyarakat.
                    Ajukan kebutuhan administrasi secara online, unggah
                    dokumen persyaratan, dan pantau perkembangan pengajuan
                    dengan mudah dalam satu sistem.
                </p>

                <div class="hero-buttons">
                    <a href="{{ url('/register') }}" class="btn btn-primary">
                        Mulai Pengajuan <span>→</span>
                    </a>

                    <a href="#layanan" class="btn btn-light">
                        Jelajahi Layanan
                    </a>
                </div>

                <div class="hero-note">
                    <div class="note-icon">✓</div>
                    Pelayanan digital yang mudah diakses kapan saja.
                </div>
            </div>

            <!-- ILUSTRASI DASHBOARD -->
            <div class="dashboard-wrap">

                <div class="dashboard">

                    <div class="dash-top">
                        <div>
                            <div class="dash-title">Ringkasan Pelayanan</div>
                            <div class="dash-subtitle">Sistem Pengajuan Masyarakat</div>
                        </div>
                        <div class="dash-avatar">🏛️</div>
                    </div>

                    <div class="dash-welcome">
                        <small>PORTAL PELAYANAN DIGITAL</small>
                        <h3>Selamat Datang!</h3>
                        <p>Semua kebutuhan pengajuan dalam satu tempat.</p>
                    </div>

                    <div class="dash-stats">
                        <div class="stat">
                            <div class="stat-icon">📄</div>
                            <strong>01</strong>
                            <span>Pengajuan</span>
                        </div>

                        <div class="stat">
                            <div class="stat-icon">⏳</div>
                            <strong>02</strong>
                            <span>Diproses</span>
                        </div>

                        <div class="stat">
                            <div class="stat-icon">✓</div>
                            <strong>03</strong>
                            <span>Selesai</span>
                        </div>
                    </div>

                    <div class="dash-section-title">Contoh Status Pengajuan</div>

                    <div class="dash-row">
                        <div class="dash-row-icon">🏠</div>
                        <div class="dash-row-info">
                            <strong>Surat Keterangan Domisili</strong>
                            <small>Contoh pengajuan masyarakat</small>
                        </div>
                        <span class="status">Diproses</span>
                    </div>

                    <div class="dash-row">
                        <div class="dash-row-icon">📋</div>
                        <div class="dash-row-info">
                            <strong>Surat Keterangan Usaha</strong>
                            <small>Contoh pengajuan masyarakat</small>
                        </div>
                        <span class="status done">Selesai</span>
                    </div>

                </div>

                <div class="float-card">
                    <div class="float-icon">✓</div>
                    <div>
                        <strong>Proses Lebih Teratur</strong>
                        <small>Pantau status pengajuan</small>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- LAYANAN -->
    <section class="services" id="layanan">
        <div class="container">

            <div class="section-heading">
                <small>JENIS PELAYANAN</small>
                <h2>Layanan Pengajuan Masyarakat</h2>
                <p>
                    Pilih jenis pelayanan administrasi sesuai kebutuhan.
                    Setiap pengajuan akan diproses melalui sistem yang terstruktur.
                </p>
            </div>

            <div class="service-grid">

                <div class="service-card">
                    <div class="service-icon">🏠</div>
                    <h3>Surat Keterangan Domisili</h3>
                    <p>Pengajuan surat keterangan tempat tinggal masyarakat.</p>
                    <a href="{{ url('/login') }}" class="service-link">Ajukan layanan →</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">🏪</div>
                    <h3>Surat Keterangan Usaha</h3>
                    <p>Pengajuan surat keterangan untuk kebutuhan administrasi usaha.</p>
                    <a href="{{ url('/login') }}" class="service-link">Ajukan layanan →</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">📑</div>
                    <h3>Surat Keterangan Tidak Mampu</h3>
                    <p>Pengajuan surat keterangan sesuai ketentuan dan persyaratan.</p>
                    <a href="{{ url('/login') }}" class="service-link">Ajukan layanan →</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">📝</div>
                    <h3>Surat Pengantar</h3>
                    <p>Pengajuan surat pengantar untuk berbagai keperluan masyarakat.</p>
                    <a href="{{ url('/login') }}" class="service-link">Ajukan layanan →</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">📁</div>
                    <h3>Pengajuan Lainnya</h3>
                    <p>Pengajuan kebutuhan administrasi lain yang tersedia dalam sistem.</p>
                    <a href="{{ url('/login') }}" class="service-link">Ajukan layanan →</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">🤝</div>
                    <h3>Informasi Pelayanan</h3>
                    <p>Dapatkan informasi mengenai prosedur dan persyaratan pengajuan.</p>
                    <a href="{{ route('syarat') }}" class="service-link">Lihat syarat →</a>
                </div>

            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="about" id="tentang">
        <div class="container about-grid">

            <div class="about-visual">
                <div class="about-visual-inner">
                    <div class="about-building">🏛️</div>
                    <h3>Satu Sistem untuk Pelayanan Masyarakat</h3>
                </div>
            </div>

            <div class="about-content">
                <small>TENTANG APLIKASI</small>
                <h2>Pelayanan Digital yang Lebih Terorganisir</h2>

                <p>
                    Sistem Informasi Pengajuan Masyarakat merupakan aplikasi
                    untuk membantu pengelolaan permohonan administrasi.
                    Masyarakat dapat mengirim pengajuan, sedangkan petugas
                    dan admin dapat mengelola proses pelayanan sesuai hak akses.
                </p>

                <div class="benefit">
                    <div class="benefit-check">✓</div>
                    <div>
                        <strong>Pengajuan Lebih Mudah</strong>
                        <span>Mengirim permohonan dan dokumen melalui sistem.</span>
                    </div>
                </div>

                <div class="benefit">
                    <div class="benefit-check">✓</div>
                    <div>
                        <strong>Proses Lebih Terstruktur</strong>
                        <span>Pengelolaan pengajuan, verifikasi, dan tanggapan.</span>
                    </div>
                </div>

                <div class="benefit">
                    <div class="benefit-check">✓</div>
                    <div>
                        <strong>Status Lebih Transparan</strong>
                        <span>Memantau perkembangan dan riwayat pengajuan.</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ALUR PENGAJUAN -->
    <section id="alur">
        <div class="container">

            <div class="section-heading">
                <small>LANGKAH PELAYANAN</small>
                <h2>Bagaimana Cara Mengajukan?</h2>
                <p>
                    Ikuti langkah-langkah berikut untuk mengajukan
                    permohonan melalui sistem.
                </p>
            </div>

            <div class="process-grid">

                <div class="process-card">
                    <div class="process-number">01</div>
                    <h3>Buat Akun</h3>
                    <p>Daftarkan akun masyarakat untuk masuk ke sistem.</p>
                </div>

                <div class="process-card">
                    <div class="process-number">02</div>
                    <h3>Pilih Layanan</h3>
                    <p>Pilih kategori pengajuan sesuai kebutuhan.</p>
                </div>

                <div class="process-card">
                    <div class="process-number">03</div>
                    <h3>Kirim Pengajuan</h3>
                    <p>Isi formulir dan unggah dokumen persyaratan.</p>
                </div>

                <div class="process-card">
                    <div class="process-number">04</div>
                    <h3>Pantau Status</h3>
                    <p>Pantau proses pengajuan melalui akun Anda.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="cta">
        <div class="container">
            <div class="cta-box">
                <h2>Mulai Pengajuan Anda Sekarang</h2>
                <p>
                    Gunakan layanan digital untuk mengajukan kebutuhan
                    administrasi dengan proses yang lebih mudah dan teratur.
                </p>
                <a href="{{ url('/register') }}" class="btn">
                    Daftar Akun Masyarakat <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="footer-grid">

                <div class="footer-brand-column">
                    <div class="footer-brand">PENGAJUAN MASYARAKAT</div>
                    <p>
                        Sistem informasi pelayanan dan pengajuan masyarakat
                        untuk mendukung proses administrasi yang lebih
                        mudah, terstruktur, dan transparan.
                    </p>
                </div>

                <div>
                    <h4>Navigasi</h4>
                    <a href="#beranda">Beranda</a>
                    <a href="#tentang">Tentang Aplikasi</a>
                    <a href="#layanan">Layanan</a>
                    <a href="#alur">Alur Pengajuan</a>
                    <a href="{{ route('syarat') }}">Syarat Pengajuan Bantuan</a>
                </div>

                <div>
                    <h4>Akses Sistem</h4>
                    <a href="{{ url('/login') }}">Masuk Pengguna</a>
                    <a href="{{ url('/register') }}">Daftar Masyarakat</a>
                </div>

            </div>

            <div class="copyright">
                © {{ date('Y') }} Sistem Informasi Pengajuan Masyarakat.
                Semua hak dilindungi.
            </div>

        </div>
    </footer>

</body>
</html>

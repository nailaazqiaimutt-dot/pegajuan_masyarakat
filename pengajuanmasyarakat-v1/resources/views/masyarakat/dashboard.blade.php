
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #26364d;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #142b50;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            font-size: 19px;
            font-weight: 800;
            padding: 0 12px 35px;
        }

        .brand span {
            color: #65b9ff;
        }

        .menu-label {
            color: #91a5c2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 15px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            color: #c7d4e6;
            padding: 14px 13px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 7px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            color: white;
            background: #24558d;
        }

        .menu-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 20px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: rgba(255,255,255,.09);
            color: white;
            border-radius: 10px;
            padding: 13px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-button:hover {
            background: #b83d4b;
        }

        .main {
            margin-left: 255px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 21px;
            color: #172b4d;
        }

        .topbar p {
            color: #8995a7;
            font-size: 12px;
            margin-top: 6px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 16px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(30,50,80,.04);
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #dceeff;
            color: #1765a5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .user-info strong {
            font-size: 12px;
            display: block;
        }

        .user-info small {
            color: #8995a7;
            font-size: 10px;
        }

        .welcome {
            background: linear-gradient(120deg, #174b82, #2785bd);
            border-radius: 18px;
            padding: 35px;
            color: white;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -50px;
            top: -90px;
        }

        .welcome small {
            color: #d5eaff;
            font-size: 12px;
        }

        .welcome h1 {
            font-size: 27px;
            margin: 13px 0;
        }

        .welcome p {
            color: #e1efff;
            font-size: 13px;
            line-height: 1.8;
            max-width: 550px;
        }

        .section-title {
            font-size: 17px;
            color: #172b4d;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(30,50,80,.04);
            border: 1px solid #edf1f6;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f3ff;
            font-size: 20px;
            margin-bottom: 17px;
        }

        .stat-card h3 {
            font-size: 24px;
            color: #172b4d;
        }

        .stat-card p {
            font-size: 12px;
            color: #8995a7;
            margin-top: 6px;
        }

        .menu-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .feature-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #edf1f6;
            box-shadow: 0 4px 18px rgba(30,50,80,.04);
            transition: .2s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(30,50,80,.08);
        }

        .feature-card .feature-icon {
            font-size: 25px;
            margin-bottom: 14px;
        }

        .feature-card h3 {
            color: #172b4d;
            font-size: 15px;
            margin-bottom: 9px;
        }

        .feature-card p {
            color: #8995a7;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .feature-card a {
            color: #1765a5;
            font-weight: 700;
            font-size: 12px;
            text-decoration: none;
        }

        .footer {
            text-align: center;
            color: #9aa5b4;
            font-size: 11px;
            margin-top: 35px;
            padding-bottom: 15px;
        }

        .mobile-menu {
            display: none;
            border: none;
            background: #174b82;
            color: white;
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
        }

        @media(max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .25s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
                padding: 22px;
            }

            .mobile-menu {
                display: block;
            }
        }

        @media(max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .menu-cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-wrap: wrap;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .user-info {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        PENGAJUAN<span>.</span>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="/masyarakat/dashboard" class="active">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="/masyarakat/pengajuan">
            <span class="menu-icon">📝</span>
            Pengajuan Saya
        </a>

        <a href="/masyarakat/riwayat">
            <span class="menu-icon">◷</span>
            Riwayat Pengajuan
        </a>

        <a href="/masyarakat/dokumen">
            <span class="menu-icon">📁</span>
            Dokumen
        </a>

        <a href="{{ route('notifikasi.index') }}">
            <span class="menu-icon">🔔</span>
            Notifikasi
        </a>

        <a href="{{ route('syarat') }}" target="_blank">
            <span class="menu-icon">📋</span>
            Syarat Pengajuan
        </a>

        <a href="/masyarakat/profil">
            <span class="menu-icon">👤</span>
            Profil Saya
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                ⇥ &nbsp; Keluar dari Akun
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div style="display:flex; align-items:center; gap:13px;">
            <button class="mobile-menu" onclick="toggleSidebar()">☰</button>
            <div>
                <h2>Dashboard</h2>
                <p>Ringkasan informasi pengajuan masyarakat</p>
            </div>
        </div>

        <div class="user-info">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name ?? 'Masyarakat' }}</strong>
                <small>Pengguna Masyarakat</small>
            </div>
        </div>
    </div>

    <section class="welcome">
        <small>SELAMAT DATANG DI SISTEM INFORMASI</small>

        <h1>Halo, {{ auth()->user()->name ?? 'Masyarakat' }}! 👋</h1>

        <p>
            Selamat datang di Dashboard Masyarakat.
            Melalui halaman ini, kamu dapat mengajukan permohonan,
            memantau proses pengajuan, dan melihat riwayat layanan.
        </p>
    </section>

    <h3 class="section-title">Ringkasan Aktivitas</h3>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <h3>-</h3>
            <p>Total Pengajuan</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <h3>-</h3>
            <p>Pengajuan Diproses</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <h3>-</h3>
            <p>Pengajuan Selesai</p>
        </div>

    </section>

    <h3 class="section-title">Layanan Masyarakat</h3>

    <section class="menu-cards">

        <div class="feature-card">
            <div class="feature-icon">📋</div>
            <h3>Buat Pengajuan</h3>
            <p>
                Ajukan permohonan atau layanan masyarakat
                melalui sistem secara online.
            </p>
            <a href="/masyarakat/pengajuan">Buka Pengajuan →</a>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Riwayat Pengajuan</h3>
            <p>
                Lihat daftar pengajuan yang pernah kamu
                kirimkan dan pantau perkembangannya.
            </p>
            <a href="/masyarakat/riwayat">Lihat Riwayat →</a>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📂</div>
            <h3>Dokumen Pengajuan</h3>
            <p>
                Kelola dan lihat dokumen yang berkaitan
                dengan pengajuan kamu.
            </p>
            <a href="/masyarakat/dokumen">Lihat Dokumen →</a>
        </div>

        <div class="feature-card">
            <div class="feature-icon">👤</div>
            <h3>Profil Saya</h3>
            <p>
                Periksa informasi akun dan data profil
                yang terdaftar pada sistem.
            </p>
            <a href="/masyarakat/profil">Lihat Profil →</a>
        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} Sistem Informasi Pengajuan Masyarakat
    </div>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>

</body>
</html>

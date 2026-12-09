
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') | Pengajuan Masyarakat</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f3f7fa;
            color: #183047;
        }

        .app {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            background: #102d45;
            color: white;
            min-height: 100vh;
            padding: 28px 18px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 45px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background: #078b91;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 14px;
        }

        .brand-name small {
            display: block;
            color: #8ed5d4;
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        .menu-label {
            color: #8299ad;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 14px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            color: #8da3b5;
            padding: 15px 14px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .menu a:hover {
            background: #1d425b;
            color: white;
        }

        .menu a.active {
            background: linear-gradient(120deg, #078d91, #08727f);
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }

        .info-box {
            margin-top: 30px;
            background: #203e55;
            border: 1px solid #34536a;
            border-radius: 13px;
            padding: 16px;
        }

        .info-box strong {
            font-size: 12px;
        }

        .info-box p {
            font-size: 10px;
            line-height: 1.8;
            color: #b0c1d0;
            margin-top: 9px;
        }

        .logout-form {
            margin-top: 20px;
        }

        .logout-btn {
            width: 100%;
            border: 1px solid #476076;
            color: #f5b9b9;
            background: transparent;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-family: inherit;
        }

        .logout-btn:hover {
            background: #793e49;
            color: white;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e9eff3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8a9aaa;
        }

        .breadcrumb strong {
            color: #19384f;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dff3ef;
            color: #078b91;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .content {
            padding: 30px 35px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-heading p {
            font-size: 13px;
            color: #8493a2;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 7px 25px rgba(20, 50, 70, .045);
            border: 1px solid #edf1f4;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f3f8fa;
            color: #587084;
            font-size: 11px;
            text-align: left;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #edf1f4;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            color: #8a9aaa;
            padding: 35px;
        }

        .mobile-toggle {
            display: none;
            border: none;
            background: none;
            font-size: 24px;
            cursor: pointer;
        }

        @media(max-width: 800px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .25s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .mobile-toggle {
                display: block;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app">

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">🏛️</div>

            <div class="brand-name">
                PENGAJUAN
                <small>LAYANAN MASYARAKAT</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('admin.pengajuan.index') }}"
               class="{{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}">
                <span class="menu-icon">📄</span>
                Data Pengajuan
            </a>

            <a href="{{ route('admin.masyarakat.index') }}"
               class="{{ request()->routeIs('admin.masyarakat.*') ? 'active' : '' }}">
                <span class="menu-icon">👥</span>
                Data Masyarakat
            </a>

            <a href="{{ route('admin.petugas.index') }}"
               class="{{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                <span class="menu-icon">👨‍💼</span>
                Data Petugas
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <span class="menu-icon">📁</span>
                Kategori Pengajuan
            </a>

            <a href="{{ route('admin.verifikasi.index') }}"
               class="{{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
                <span class="menu-icon">✅</span>
                Verifikasi
            </a>

            <a href="{{ route('admin.dokumen.index') }}"
               class="{{ request()->routeIs('admin.dokumen.*') ? 'active' : '' }}">
                <span class="menu-icon">🗂️</span>
                Daftar Dokumen
            </a>

            <a href="{{ route('admin.laporan.index') }}"
               class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <span class="menu-icon">📊</span>
                Laporan
            </a>

            <a href="{{ route('admin.user.index') }}"
               class="{{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                <span class="menu-icon">⚙️</span>
                Manajemen User
            </a>

            <a href="{{ route('admin.erd') }}"
               class="{{ request()->routeIs('admin.erd') ? 'active' : '' }}">
                <span class="menu-icon">🧩</span>
                ERD Database
            </a>

        </nav>

        <div class="info-box">
            <strong>Informasi Sistem</strong>
            <p>
                Sistem Informasi Pengajuan Masyarakat untuk membantu
                pelayanan administrasi secara lebih terstruktur.
            </p>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                ↪ Keluar dari Sistem
            </button>
        </form>

    </aside>


    <main class="main">

        <header class="topbar">

            <div style="display:flex;align-items:center;gap:15px;">
                <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>

                <div class="breadcrumb">
                    Halaman / <strong>@yield('breadcrumb', 'Dashboard')</strong>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:14px;">

                @include('partials.notif-bell')

                <div class="user-info">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
                </div>

            </div>

        </header>


        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>

@stack('scripts')

</body>
</html>

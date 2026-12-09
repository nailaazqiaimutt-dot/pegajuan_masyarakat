
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Petugas') - Pengajuan Masyarakat</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #3157a4;
            --primary-dark: #172b55;
            --sidebar: #14264d;
            --background: #f4f7fc;
            --text: #26344d;
            --muted: #8793a8;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .app {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 265px;
            background: linear-gradient(180deg, #172b55, #101e3d);
            color: white;
            position: fixed;
            inset: 0 auto 0 0;
            padding: 25px 18px;
            z-index: 100;
            overflow-y: auto;
            box-shadow: 5px 0 25px rgba(16, 30, 61, .08);
        }

        .brand {
            padding: 8px 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #416ac0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 16px;
            font-weight: 700;
        }

        .brand p {
            color: #aabbdc;
            font-size: 11px;
            margin-top: 5px;
        }

        .menu-title {
            color: #8298c0;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 29px 12px 13px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #cbd6eb;
            text-decoration: none;
            padding: 13px 14px;
            margin: 6px 0;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 500;
            transition: .25s;
        }

        .menu a:hover {
            background: rgba(255,255,255,.09);
            color: white;
            transform: translateX(3px);
        }

        .menu a.active {
            background: linear-gradient(100deg, #416bc2, #3157a4);
            color: white;
            box-shadow: 0 5px 15px rgba(49,87,164,.3);
        }

        .menu-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .logout-form {
            margin-top: 35px;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .logout-button {
            width: 100%;
            padding: 13px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 11px;
            color: #ffdce1;
            background: rgba(185,56,80,.15);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #b93850;
            color: white;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 265px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: 82px;
            background: white;
            border-bottom: 1px solid #e9edf5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h3 {
            font-size: 17px;
            font-weight: 700;
            color: #26344d;
        }

        .topbar small {
            display: block;
            color: #929db0;
            font-size: 11px;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: #e7edfb;
            color: #3157a4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
            color: #26344d;
        }

        .profile-info small {
            color: #8995a9;
            font-size: 11px;
            margin-top: 4px;
        }

        /* CONTENT */
        .content {
            padding: 32px 35px;
            min-height: calc(100vh - 82px);
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 750;
            color: #26344d;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #8995a9;
            font-size: 13px;
            line-height: 1.6;
        }

        /* WELCOME CARD */
        .welcome-card {
            background: linear-gradient(115deg, #24458b, #4775ce);
            color: white;
            border-radius: 17px;
            padding: 30px;
            margin-bottom: 27px;
            box-shadow: 0 10px 25px rgba(36,69,139,.13);
        }

        .welcome-card h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #e0e9ff;
            line-height: 1.8;
            font-size: 13px;
        }

        /* CARD */
        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin: 28px 0 16px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .quick-card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 15px;
            padding: 23px;
            text-decoration: none;
            color: #26344d;
            transition: .25s;
        }

        .quick-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(25,45,85,.08);
        }

        .quick-card .symbol {
            width: 48px;
            height: 48px;
            background: #edf2ff;
            color: #3157a4;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .quick-card h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .quick-card p {
            font-size: 12px;
            color: #8995a9;
            line-height: 1.7;
        }

        /* GENERAL TABLE AND CARD */
        .content .card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(35,55,90,.04);
        }

        .content .table {
            width: 100%;
            border-collapse: collapse;
        }

        .content .table th {
            background: #f5f7fc;
            color: #63718a;
            font-size: 12px;
            font-weight: 700;
            padding: 15px;
            text-align: left;
        }

        .content .table td {
            padding: 15px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        .content .table tbody tr:hover {
            background: #f8faff;
        }

        /* ALERT */
        .content .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        /* MOBILE */
        .mobile-toggle {
            display: none;
        }

        .overlay {
            display: none;
        }

        .menu-button {
            display: none;
        }

        @media (max-width: 800px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .25s;
            }

            .mobile-toggle:checked ~ .sidebar {
                transform: translateX(0);
            }

            .mobile-toggle:checked ~ .overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(10,20,40,.5);
                z-index: 90;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 72px;
                padding: 0 17px;
                gap: 12px;
            }

            .menu-button {
                display: inline-flex;
                cursor: pointer;
                font-size: 23px;
                color: #26344d;
            }

            .content {
                padding: 23px 17px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .profile-info {
                display: none;
            }

            .topbar h3 {
                font-size: 14px;
            }

            .topbar small {
                font-size: 10px;
            }

            .welcome-card {
                padding: 23px;
            }

            .welcome-card h2 {
                font-size: 19px;
            }
        }

        @media (min-width: 801px) {
            .menu-button {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app">

    <input type="checkbox" id="mobile-toggle" class="mobile-toggle">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">📋</div>
            <div>
                <h2>Pengajuan Masyarakat</h2>
                <p>Sistem Informasi Pelayanan</p>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">

            <a href="{{ route('petugas.dashboard') }}"
               class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('petugas.pengajuan.index') }}"
               class="{{ request()->routeIs('petugas.pengajuan.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Data Pengajuan
            </a>

            <a href="{{ route('petugas.verifikasi.index') }}"
               class="{{ request()->routeIs('petugas.verifikasi.*') ? 'active' : '' }}">
                <span class="menu-icon">✓</span>
                Verifikasi
            </a>

            <a href="{{ route('petugas.tanggapan.index') }}"
               class="{{ request()->routeIs('petugas.tanggapan.*') ? 'active' : '' }}">
                <span class="menu-icon">✉</span>
                Tanggapan
            </a>

            <a href="{{ route('petugas.status.index') }}"
               class="{{ request()->routeIs('petugas.status.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                Status Pengajuan
            </a>

            <a href="{{ route('petugas.dokumen.index') }}"
               class="{{ request()->routeIs('petugas.dokumen.*') ? 'active' : '' }}">
                <span class="menu-icon">🗂</span>
                Daftar Dokumen
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                ↪ &nbsp; Keluar dari Aplikasi
            </button>
        </form>

    </aside>

    <label for="mobile-toggle" class="overlay"></label>

    <main class="main">

        <header class="topbar">

            <label for="mobile-toggle" class="menu-button">☰</label>

            <div>
                <h3>@yield('header', 'Dashboard Petugas')</h3>
                <small>Sistem Informasi Pengajuan Masyarakat</small>
            </div>

            <div style="display:flex;align-items:center;gap:14px;">

                @include('partials.notif-bell')

                <div class="profile">

                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>

                    <div class="profile-info">
                        <strong>{{ auth()->user()->name ?? 'Petugas' }}</strong>
                        <small>Petugas</small>
                    </div>

                </div>

            </div>

        </header>

        <section class="content">

            @yield('content')

        </section>

    </main>

</div>

@stack('scripts')

</body>
</html>

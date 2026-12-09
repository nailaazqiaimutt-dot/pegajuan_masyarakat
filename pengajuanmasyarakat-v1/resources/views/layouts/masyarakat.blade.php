
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Masyarakat')</title>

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
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #142b50;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: .25s;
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
            min-height: 100vh;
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

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #172b4d;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #8995a7;
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 15px;
            border: 1px solid #edf1f6;
            box-shadow: 0 4px 18px rgba(30,50,80,.04);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #f2f6fb;
            color: #52647d;
            font-size: 12px;
            text-align: left;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid #edf1f6;
            color: #52647d;
            font-size: 12px;
        }

        .table tr:hover td {
            background: #f9fbfe;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f8ef;
            color: #187847;
        }

        .alert-danger {
            background: #fff1f1;
            color: #c0392b;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            color: white;
            background: #1765a5;
        }

        .btn-primary:hover {
            background: #124c80;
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

        .footer {
            text-align: center;
            color: #9aa5b4;
            font-size: 11px;
            margin-top: 35px;
            padding-bottom: 15px;
        }

        @media(max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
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
            .topbar {
                flex-wrap: wrap;
            }

            .user-info {
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        PENGAJUAN<span>.</span>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">

        <a href="{{ url('/masyarakat/dashboard') }}">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="{{ url('/masyarakat/pengajuan') }}">
            <span class="menu-icon">📝</span>
            Pengajuan Saya
        </a>

        <a href="{{ url('/masyarakat/riwayat') }}">
            <span class="menu-icon">◷</span>
            Riwayat Pengajuan
        </a>

        <a href="{{ url('/masyarakat/dokumen') }}">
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

        <a href="{{ url('/masyarakat/profil') }}">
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

            <button class="mobile-menu" onclick="toggleSidebar()">
                ☰
            </button>

            <div>
                <h2>@yield('title', 'Dashboard Masyarakat')</h2>
                <p>Sistem Informasi Pengajuan Masyarakat</p>
            </div>

        </div>

        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">

            @include('partials.notif-bell')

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

    </div>

    @yield('content')

    <div class="footer">
        © {{ date('Y') }} Sistem Informasi Pengajuan Masyarakat
    </div>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>

@stack('scripts')

</body>
</html>

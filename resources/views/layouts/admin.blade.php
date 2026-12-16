<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | E-Teratai</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            color: #26332f;
            background: #f7f8f4;
            font-size: 14px;
        }

        /* ==============================
           SIDEBAR
        ============================== */

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            background: #174e3f;
            color: #fff;
            padding: 22px 16px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 4px 30px;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #d6b45b;
            color: #174e3f;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 700;
        }

        .brand-description {
            font-size: 10px;
            color: #d5e5dd;
            line-height: 1.4;
            margin-top: 2px;
        }

        /* ==============================
           SIDEBAR MENU
        ============================== */

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 38px;
            padding: 9px 12px;
            color: #e4eee9;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #287e69;
            color: #fff;
        }

        .menu-link.active {
            font-weight: 700;
        }

        .menu-icon {
            width: 17px;
            text-align: center;
            font-size: 15px;
        }

        .menu-heading {
            color: #c3d9ce;
            font-size: 10px;
            letter-spacing: .7px;
            text-transform: uppercase;
            margin: 18px 12px 5px;
        }

        .submenu {
            padding-left: 20px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .submenu .menu-link {
            min-height: 38px;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,.18);
            margin: 18px 0 12px;
        }

        /* ==============================
           SIDEBAR BOTTOM
        ============================== */

        .sidebar-bottom {
            margin-top: auto;
        }

        .admin-identity {
            border-top: 1px solid rgba(255,255,255,.2);
            padding: 16px 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #d6b45b;
            color: #174e3f;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 11px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 10px;
            color: #c8ded3;
            margin-top: 2px;
        }

        .logout-button {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 8px;
            background: transparent;
            color: white;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.1);
        }

        /* ==============================
           MAIN CONTENT
        ============================== */

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* ==============================
           TOPBAR
        ============================== */

        .admin-topbar {
            height: 64px;
            background: #fff;
            border-bottom: 1px solid #e8ebe6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #737c76;
        }

        .breadcrumb strong {
            color: #26332f;
            font-weight: 600;
        }

        .notification-button {
            width: 36px;
            height: 36px;
            background: white;
            border: 1px solid #e8ebe6;
            border-radius: 9px;
            cursor: pointer;
            font-size: 16px;
        }

        /* ==============================
           PAGE CONTENT
        ============================== */

        .admin-content {
            padding: 32px;
            max-width: 1700px;
            margin: auto;
        }

        .page-title {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
            margin-bottom: 24px;
            color: #28322e;
        }

        /* ==============================
           ALERT
        ============================== */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media(max-width: 850px) {
            .admin-sidebar {
                width: 210px;
            }

            .admin-main {
                margin-left: 210px;
            }

            .admin-content {
                padding: 24px 18px;
            }
        }

        @media(max-width: 650px) {
            .admin-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-content {
                padding: 20px 14px;
            }

            .admin-topbar {
                padding: 0 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- ==============================
         SIDEBAR
    ============================== --}}

    <aside class="admin-sidebar">

        {{-- BRAND --}}
        <div class="brand">
            <div class="brand-logo">♜</div>

            <div>
                <div class="brand-name">E-Teratai</div>

                <div class="brand-description">
                    Sistem Manajemen Menara &<br>
                    Sewa Lahan
                </div>
            </div>
        </div>

        {{-- NAVIGATION --}}
        <nav class="sidebar-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <span class="menu-icon">▦</span>
                Dashboard
            </a>
            {{-- MANAJEMEN JADWAL KUNJUNGAN --}}
                <a href="{{ route('admin.ticket-sessions.index') }}"
                class="menu-link {{ request()->routeIs('admin.ticket-sessions.*') ? 'active' : '' }}">

                    <span class="menu-icon">📅</span>
                    Manajemen Jadwal Kunjungan
                </a>

            {{-- FINANCE MENU --}}
            <div class="menu-heading">
                ▣ &nbsp; Manajemen Keuangan
            </div>

            <div class="submenu">

                {{-- DATA TRANSAKSI --}}
                <a href="{{ route('admin.finance.transactions') }}"
                   class="menu-link {{ request()->routeIs('admin.finance.transactions') ? 'active' : '' }}">
                    Data Transaksi
                </a>

                {{-- REKAP KEUANGAN --}}
                <a href="{{ route('admin.finance.recap') }}"
                   class="menu-link {{ request()->routeIs('admin.finance.recap') ? 'active' : '' }}">
                    Rekap Keuangan
                </a>

                {{-- LAPORAN KEUANGAN --}}
                <a href="{{ route('admin.reports.index') }}"
                   class="menu-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    Laporan Keuangan
                </a>

                {{-- EKSPOR LAPORAN --}}
<a href="{{ route('admin.reports.export') }}"
   class="menu-link {{ request()->routeIs('admin.reports.export') ? 'active' : '' }}">
    Ekspor Laporan
</a>

            </div>

            <div class="sidebar-divider"></div>

            {{-- ADMIN PROFILE --}}
            <a href="{{ route('admin.profile.index') }}"
               class="menu-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">

                <span class="menu-icon">♙</span>
                Profil Admin
            </a>

        </nav>

        {{-- SIDEBAR BOTTOM --}}
        <div class="sidebar-bottom">

            <div class="admin-identity">

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                </div>

                <div>
                    <div class="admin-name">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </div>

                    <div class="admin-role">
                        Admin
                    </div>
                </div>

            </div>

            {{-- LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    ⇥ &nbsp; Logout
                </button>
            </form>

        </div>

    </aside>


    {{-- ==============================
         MAIN CONTENT
    ============================== --}}

    <main class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div class="breadcrumb">
                <span>Panel Admin</span>
                <span>›</span>

                <strong>
                    @yield('breadcrumb', 'Dashboard')
                </strong>
            </div>

            <button type="button"
                    class="notification-button"
                    aria-label="Notifikasi">
                ♧
            </button>

        </header>


        {{-- PAGE CONTENT --}}
        <section class="admin-content">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if($errors->any())
                <div class="alert alert-error">

                    <strong>Periksa kembali input:</strong>

                    <ul style="margin: 8px 0 0 20px;">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>
                </div>
            @endif

            {{-- DYNAMIC PAGE CONTENT --}}
            @yield('content')

        </section>

    </main>

    @stack('scripts')

</body>
</html>     
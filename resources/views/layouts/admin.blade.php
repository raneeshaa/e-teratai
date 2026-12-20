<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') | E-Teratai</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="et-body">

    <div class="et-app-shell">

        <aside class="et-sidebar" id="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="et-sidebar-brand">
                <span class="et-brand-logo">♜</span>
                <span>
                    <strong>E-Teratai</strong>
                    <small>Sistem Manajemen Menara & Sewa Lahan</small>
                </span>
            </a>

            <nav class="et-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('admin.ticket-sessions.index') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.ticket-sessions.*') ? 'active' : '' }}">
                    <span>▣</span> Jadwal Kunjungan
                </a>

                <div class="et-sidebar-heading">Manajemen Keuangan</div>

                <a href="{{ route('admin.finance.transactions') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.finance.transactions') ? 'active' : '' }}">
                    <span>⇄</span> Data Transaksi
                </a>

                <a href="{{ route('admin.finance.recap') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.finance.recap') ? 'active' : '' }}">
                    <span>▤</span> Rekap Keuangan
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                    <span>▧</span> Laporan Keuangan
                </a>

                <a href="{{ route('admin.reports.export') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.reports.export') ? 'active' : '' }}">
                    <span>⇩</span> Ekspor Laporan
                </a>

                <div class="et-sidebar-heading">Akun</div>

                <a href="{{ route('admin.profile.index') }}"
                   class="et-sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <span>♙</span> Profil Admin
                </a>
            </nav>

            <div class="et-sidebar-footer">
                <div class="et-user-identity">
                    <div class="et-user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </div>
                    <div class="et-user-meta">
                        <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                        <small>Administrator</small>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="et-logout-button">
                        ⇥ Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="et-app-main">
            <header class="et-topbar">
                <div class="et-topbar-left">
                    <button type="button"
                            class="et-sidebar-toggle"
                            id="sidebarToggle"
                            aria-label="Buka navigasi">
                        ☰
                    </button>

                    <div class="et-breadcrumb">
                        <span>Panel Admin</span>
                        <span>/</span>
                        <strong>@yield('breadcrumb', 'Dashboard')</strong>
                    </div>
                </div>

                <div class="et-topbar-user">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </div>
            </header>

            <section class="et-content">
                @if(session('success'))
                    <div class="et-alert et-alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="et-alert et-alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="et-alert et-alert-danger">
                        <strong>Periksa kembali input:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>

    <div class="et-sidebar-overlay" id="sidebarOverlay"></div>

    @stack('scripts')
</body>
</html>

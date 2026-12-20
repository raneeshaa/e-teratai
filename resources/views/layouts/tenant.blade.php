
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Tenant') | E-Teratai</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap dipertahankan sementara karena beberapa halaman masih menggunakannya. --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    @stack('styles')
</head>

<body class="tenant-page">

    <div class="tenant-dashboard">

        {{-- SIDEBAR --}}
        <aside class="tenant-sidebar">

            <a href="{{ route('tenant.dashboard') }}" class="tenant-brand">
                <div class="tenant-brand-icon">
                    <i class="fas fa-landmark"></i>
                </div>

                <div class="tenant-brand-text">
                    <strong>E-Teratai</strong>
                    <small>Sistem Manajemen Menara &amp; Sewa Lahan</small>
                </div>
            </a>

            <nav class="tenant-sidebar-nav" aria-label="Navigasi Tenant">

                <a
                    href="{{ route('tenant.dashboard') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.dashboard') ? 'active' : '' }}"
                >
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>

                <div class="tenant-menu-label">LAYANAN MENARA</div>

                <a href="#" class="tenant-sidebar-link">
                    <i class="fas fa-circle-info"></i>
                    <span>Informasi Menara</span>
                </a>

                <a
                    href="{{ route('tenant.ticket-bookings.index') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.ticket-bookings.*') ? 'active' : '' }}"
                >
                    <i class="fas fa-ticket-alt"></i>
                    <span>Pemesanan Tiket</span>
                </a>

                <a
                    href="{{ route('tenant.etickets.index') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.etickets.*') ? 'active' : '' }}"
                >
                    <i class="fas fa-qrcode"></i>
                    <span>E-Ticket Saya</span>
                </a>

                <div class="tenant-menu-label">SEWA LAHAN</div>

                <a
                    href="{{ route('tenant.lands.index') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.lands.*') ? 'active' : '' }}"
                >
                    <i class="fas fa-map"></i>
                    <span>Daftar Lahan</span>
                </a>

                <a
                    href="{{ route('tenant.rentals.create') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.rentals.create') ? 'active' : '' }}"
                >
                    <i class="fas fa-file-signature"></i>
                    <span>Pengajuan Sewa</span>
                </a>

                <a
                    href="{{ route('tenant.rentals.index') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.rentals.index', 'tenant.rentals.show') ? 'active' : '' }}"
                >
                    <i class="fas fa-clipboard-list"></i>
                    <span>Status Pengajuan</span>
                </a>

                <a
                    href="{{ route('tenant.ticket-bookings.history') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.ticket-bookings.history') ? 'active' : '' }}"
                >
                    <i class="fas fa-clock-rotate-left"></i>
                    <span>Riwayat Aktivitas</span>
                </a>

                <a
                    href="{{ route('tenant.profile.index') }}"
                    class="tenant-sidebar-link {{ request()->routeIs('tenant.profile.*') ? 'active' : '' }}"
                >
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span>
                </a>

            </nav>

            {{-- IDENTITAS PENGGUNA DAN LOGOUT --}}
            <div class="tenant-sidebar-bottom">

                <div class="tenant-user-info">
                    <div class="tenant-user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
                    </div>

                    <div class="tenant-user-details">
                        <strong>{{ auth()->user()->name ?? 'Tenant' }}</strong>
                        <small>Penyewa</small>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="tenant-logout-button">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>

            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="tenant-main-content">

            {{-- TOPBAR --}}
            <header class="tenant-topbar">

                <div class="tenant-breadcrumb">
                    Portal Penyewa
                    <span>/</span>
                    <strong>@yield('breadcrumb', 'Dashboard')</strong>
                </div>

                <div class="tenant-topbar-user">

                    <button
                        type="button"
                        class="tenant-notification-button"
                        aria-label="Notifikasi"
                    >
                        <i class="far fa-bell"></i>
                    </button>

                    <div class="tenant-topbar-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
                    </div>

                    <span>{{ auth()->user()->name ?? 'Tenant' }}</span>

                </div>
            </header>

            {{-- PAGE CONTENT --}}
            @yield('content')

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | E-Teratai</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #263238;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #173f35;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar p {
            color: #b8d0c6;
            font-size: 12px;
            margin: 20px 10px 12px;
        }

        .sidebar a {
            display: block;
            color: #e1eee8;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 7px;
            margin-bottom: 5px;
            transition: background 0.2s;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #286b55;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h2 {
            font-size: 24px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #00000008;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #bb2d3b;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #718096;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
        }

        .card p {
            color: #718096;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 30px;
            color: #173f35;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .section h3 {
            margin-bottom: 12px;
        }

        .section p {
            color: #718096;
            line-height: 1.7;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 12px;
            }

            .sidebar p,
            .sidebar a span {
                display: none;
            }

            .main {
                margin-left: 75px;
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar-right {
                flex-wrap: wrap;
            }

            .user,
            .logout-btn {
                padding: 10px 12px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">E-TERATAI</div>

        <p>MENU UTAMA</p>

        <a href="{{ route('admin.dashboard') }}" class="active">
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.transactions.index') }}">
            <span>Manajemen Transaksi</span>
        </a>

        <a href="{{ route('admin.finance.index') }}">
            <span>Manajemen Keuangan</span>
        </a>

        <p>MENU LAINNYA</p>

        <a href="#">
            <span>Manajemen Pengguna</span>
        </a>

        <a href="#">
            <span>Data Properti</span>
        </a>

        <a href="#">
            <span>Pengajuan Sewa</span>
        </a>

        <a href="#">
            <span>Tiket Pengaduan</span>
        </a>

        <a href="{{ route('admin.reports.index') }}">
            <span>Laporan</span>
        </a>

        <a href="{{ route('admin.profile.index') }}">
            <span>Profil Saya</span>
        </a>
    </aside>

    <main class="main">

        <header class="topbar">
            <h2>Dashboard</h2>

            <div class="topbar-right">

                <div class="user">
                    Administrator:
                    <strong>{{ $user->name }}</strong>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="logout-btn"
                        onclick="return confirm('Apakah Anda yakin ingin logout?')">
                        Logout
                    </button>
                </form>

            </div>
        </header>

        <section class="welcome">
            <h1>Selamat Datang, {{ $user->name }}!</h1>
            <p>Berikut ringkasan aktivitas sistem E-Teratai.</p>
        </section>

        <section class="cards">

            <div class="card">
                <p>Total Penyewa</p>
                <h2>{{ $summary['total_tenants'] }}</h2>
            </div>

            <div class="card">
                <p>Total Properti</p>
                <h2>{{ $summary['total_properties'] }}</h2>
            </div>

            <div class="card">
                <p>Pengajuan Aktif</p>
                <h2>{{ $summary['active_applications'] }}</h2>
            </div>

            <div class="card">
                <p>Pembayaran Tertunda</p>
                <h2>{{ $summary['pending_payments'] }}</h2>
            </div>

            <div class="card">
                <p>Tiket Pengaduan Terbuka</p>
                <h2>{{ $summary['open_tickets'] }}</h2>
            </div>

        </section>

        <section class="section">
            <h3>Informasi Sistem</h3>

            <p>
                Anda sedang mengakses panel administrator E-Teratai.
                Gunakan menu navigasi untuk mengelola transaksi,
                keuangan, pengguna, properti, pengajuan sewa,
                pengaduan, laporan, dan profil administrator.
            </p>
        </section>

    </main>

</body>
</html>
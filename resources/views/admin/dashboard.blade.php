<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | E-Teratai</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f5;
            color: #263b32;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            background: #173f35;
            color: white;
            padding: 26px 18px 90px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin: 0 10px 38px;
            letter-spacing: 1px;
        }

        .menu-label {
            color: #a9c6b9;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 10px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: #e1eee8;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 7px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #286b55;
            color: white;
        }

        /* LOGOUT SIDEBAR */
        .sidebar-logout {
            position: absolute;
            bottom: 20px;
            left: 18px;
            right: 18px;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .sidebar-logout button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 13px 12px;
            border: none;
            border-radius: 7px;
            background: #b94747;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-align: left;
            transition: background .2s;
        }

        .sidebar-logout button:hover {
            background: #963838;
        }

        .logout-icon {
            font-size: 18px;
            line-height: 1;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            background: white;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 7px;
        }

        .muted {
            color: #7b8982;
            font-size: 13px;
        }

        /* KPI CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.035);
        }

        .card-label {
            color: #77847d;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .card-value {
            color: #173f35;
            font-size: 25px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        /* CHART AND FINANCE */
        .content-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .chart {
            display: flex;
            align-items: flex-end;
            gap: 15px;
            height: 220px;
            padding: 25px 5px 0;
            border-bottom: 1px solid #e8eee9;
        }

        .chart-item {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
        }

        .bar-area {
            height: 165px;
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .bar {
            width: min(42px, 75%);
            min-height: 3px;
            background: #43866b;
            border-radius: 6px 6px 0 0;
        }

        .bar-label {
            color: #77847d;
            font-size: 11px;
            text-align: center;
        }

        .revenue-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 17px 0;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
        }

        .revenue-item strong {
            color: #173f35;
            text-align: right;
        }

        /* TRANSACTION TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            margin-top: 18px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0ed;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f7f9f7;
            color: #66756c;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff2d4;
            color: #8b651b;
        }

        .status-approved {
            background: #dceefa;
            color: #28618b;
        }

        .status-completed {
            background: #dff2e5;
            color: #287443;
        }

        .status-rejected {
            background: #f8e0e0;
            color: #a13d3d;
        }

        .detail-link {
            color: #286b55;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #87928b;
            padding: 25px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .section-header a {
            color: #286b55;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        /* TABLET */
        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE */
        @media (max-width: 650px) {
            .sidebar {
                width: 72px;
                padding: 20px 8px 80px;
            }

            .brand {
                font-size: 10px;
                margin: 0 2px 30px;
            }

            .menu-label {
                display: none;
            }

            .sidebar a {
                font-size: 0;
                text-align: center;
            }

            .sidebar a::first-letter {
                font-size: 17px;
            }

            .sidebar-logout {
                left: 8px;
                right: 8px;
                bottom: 12px;
            }

            .sidebar-logout button {
                justify-content: center;
                padding: 12px 5px;
            }

            .logout-label {
                display: none;
            }

            .main {
                margin-left: 72px;
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-area {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">E-TERATAI</div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('admin.transactions.index') }}">
            Transaksi
        </a>

        <a href="{{ route('admin.finance.index') }}">
            Keuangan
        </a>

        <div class="menu-label">LAINNYA</div>

        <a href="{{ route('admin.reports.index') }}">
            Laporan
        </a>

        <a href="{{ route('admin.profile.index') }}">
            Profil Saya
        </a>

        <!-- LOGOUT -->
        <div class="sidebar-logout">
            <form
                action="{{ route('logout') }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin logout?')">

                @csrf

                <button type="submit" aria-label="Logout" title="Logout">
                    <span class="logout-icon">↪</span>
                    <span class="logout-label">Logout</span>
                </button>

            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <h1>Dashboard</h1>

            <div class="user-area">
                <div class="user-name">
                    Administrator:
                    <strong>{{ $user->name }}</strong>
                </div>
            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <h2>Selamat datang, {{ $user->name }}!</h2>

            <p class="muted">
                Ringkasan transaksi dan aktivitas keuangan E-Teratai.
            </p>

        </section>

        <!-- KPI CARDS -->
        <section class="cards">

            <div class="card">
                <p class="card-label">Total Transaksi</p>
                <div class="card-value">
                    {{ number_format($summary['total_transactions'], 0, ',', '.') }}
                </div>
            </div>

            <div class="card">
                <p class="card-label">Pendapatan Tiket Tower</p>
                <div class="card-value">
                    Rp {{ number_format($summary['ticket_revenue'], 0, ',', '.') }}
                </div>
            </div>

            <div class="card">
                <p class="card-label">Pendapatan Sewa Lahan</p>
                <div class="card-value">
                    Rp {{ number_format($summary['land_revenue'], 0, ',', '.') }}
                </div>
            </div>

            <div class="card">
                <p class="card-label">Total Pemasukan Tercatat</p>
                <div class="card-value">
                    Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                </div>
            </div>

        </section>

        <!-- CHART AND FINANCE SUMMARY -->
        <section class="content-grid">

            <div class="card">

                <h3 class="section-title">Grafik Pendapatan Mingguan</h3>

                <p class="muted">
                    Perbandingan pendapatan tiket tower dan penyewaan lahan selama minggu berjalan.
                </p>

                <div class="chart">

                    @foreach ($revenueChart as $item)

                        <div class="chart-item">

                            <div class="bar-area">

                                <div
                                    class="bar"
                                    title="Rp {{ number_format($item['total'], 0, ',', '.') }}"
                                    style="height: {{ ($item['total'] / $maxRevenue) * 100 }}%;">
                                </div>

                            </div>

                            <span class="bar-label">
                                {{ $item['label'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

            <div class="card">

                <h3 class="section-title">Ringkasan Keuangan</h3>

                <p class="muted">
                    Status pembayaran saat ini
                </p>

                <div class="revenue-item">
                    <span>Pendapatan Tiket Tower</span>
                    <strong>
                        Rp {{ number_format($summary['ticket_revenue'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="revenue-item">
                    <span>Pendapatan Sewa Lahan</span>
                    <strong>
                        Rp {{ number_format($summary['land_revenue'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="revenue-item">
                    <span>Total Pemasukan</span>
                    <strong>
                        Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="revenue-item">
                    <span>Pembayaran Menunggu Konfirmasi</span>
                    <strong>
                        {{ number_format($summary['pending_payments'], 0, ',', '.') }}
                        pembayaran
                    </strong>
                </div>

                <div class="revenue-item">
                    <span>Nominal Menunggu Konfirmasi</span>
                    <strong>
                        Rp {{ number_format($pendingPaymentAmount, 0, ',', '.') }}
                    </strong>
                </div>

            </div>

        </section>

        <!-- LATEST TRANSACTIONS -->
        <section class="card">

            <div class="section-header">

                <div>
                    <h3 class="section-title">Transaksi Terbaru</h3>

                    <p class="muted">
                        Lima transaksi terakhir yang tercatat
                    </p>
                </div>

                <a href="{{ route('admin.transactions.index') }}">
                    Lihat semua
                </a>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Penyewa</th>
                            <th>Lahan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($latestTransactions as $transaction)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $transaction->transaction_code }}
                                </td>

                                <td>
                                    {{ $transaction->tenant?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->rental?->land?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->created_at?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="status status-{{ $transaction->status }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        class="detail-link"
                                        href="{{ route('admin.transactions.show', $transaction->id) }}">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada transaksi yang tercatat.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>
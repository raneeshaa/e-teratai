<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Keuangan | E-Teratai Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #263238;
        }

        .container {
            padding: 35px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1677c8;
            text-decoration: none;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .summary-card p {
            color: #777;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            font-size: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .card-header {
            margin-bottom: 20px;
        }

        .card-header h2 {
            font-size: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f8f9fb;
            color: #555;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .detail {
            color: #1677c8;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 1000px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Manajemen Keuangan</h1>
        <p>Pantau pendapatan dan aktivitas pembayaran penyewaan E-Teratai.</p>
    </div>

    <div class="summary">

        <div class="summary-card">
            <p>Total Pendapatan</p>
            <h2>Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</h2>
        </div>

        <div class="summary-card">
            <p>Total Transaksi</p>
            <h2>{{ $summary['total_transactions'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Pembayaran Tertunda</p>
            <h2>{{ $summary['pending_payments'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Total Pengeluaran</p>
            <h2>Rp {{ number_format($summary['total_expenses'], 0, ',', '.') }}</h2>
        </div>

    </div>

    <div class="card">

        <div class="card-header">
            <h2>Riwayat Keuangan</h2>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Keuangan</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($finances as $finance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $finance->id }}</td>
                            <td>{{ $finance->description }}</td>
                            <td>{{ $finance->created_at }}</td>
                            <td>
                                Rp {{ number_format($finance->amount, 0, ',', '.') }}
                            </td>
                            <td>{{ $finance->status }}</td>
                            <td>
                                <a
                                    href="{{ route('admin.finance.show', $finance->id) }}"
                                    class="detail"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada riwayat keuangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
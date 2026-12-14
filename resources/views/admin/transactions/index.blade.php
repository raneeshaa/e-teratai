<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi | E-Teratai Admin</title>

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

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header h2 {
            font-size: 18px;
        }

        .search {
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            width: 240px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #fff3cd;
            color: #856404;
        }

        .detail {
            color: #1677c8;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1677c8;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .container {
                padding: 18px;
            }

            .card {
                overflow-x: auto;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .search {
                width: 100%;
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
        <h1>Manajemen Transaksi</h1>
        <p>Kelola dan pantau seluruh transaksi penyewaan E-Teratai.</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Daftar Transaksi</h2>
            <input
                type="text"
                class="search"
                placeholder="Cari transaksi..."
            >
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Transaksi</th>
                    <th>Nama Penyewa</th>
                    <th>Tanggal</th>
                    <th>Total Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $transaction->id }}</td>
                        <td>{{ $transaction->tenant_name }}</td>
                        <td>{{ $transaction->created_at }}</td>
                        <td>
                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="status">
                                {{ $transaction->status }}
                            </span>
                        </td>
                        <td>
                            <a
                                href="{{ route('admin.transactions.show', $transaction->id) }}"
                                class="detail"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
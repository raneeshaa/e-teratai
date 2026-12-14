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
            min-width: 850px;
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

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-verified {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .pagination {
            margin-top: 20px;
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
        Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Manajemen Keuangan</h1>
        <p>Pantau pendapatan dan aktivitas pembayaran penyewaan E-Teratai.</p>
    </div>

    <div class="summary">

        <div class="summary-card">
            <p>Total Pendapatan Terverifikasi</p>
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
            <h2>Riwayat Pembayaran</h2>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pembayaran</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Penyewa</th>
                        <th>Jenis Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($finances as $finance)
                        <tr>
                            <td>{{ $finances->firstItem() + $loop->index }}</td>

                            <td>{{ $finance->id }}</td>

                            <td>
                                {{ $finance->transaction?->transaction_code ?? '-' }}
                            </td>

                            <td>
                                {{ $finance->transaction?->tenant?->name ?? '-' }}
                            </td>

                            <td>
                                @if ($finance->payment_type === 'dp')
                                    Uang Muka (DP)
                                @elseif ($finance->payment_type === 'pelunasan')
                                    Pelunasan
                                @else
                                    {{ ucfirst($finance->payment_type) }}
                                @endif
                            </td>

                            <td>
                                {{ $finance->payment_date?->format('d-m-Y H:i') ?? $finance->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $finance->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status status-{{ $finance->status }}">
                                    {{ ucfirst($finance->status) }}
                                </span>
                            </td>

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
                            <td colspan="9" class="empty">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $finances->links() }}
        </div>

    </div>

</div>

</body>
</html>
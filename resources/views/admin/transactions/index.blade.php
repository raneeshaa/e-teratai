<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi | E-Teratai Admin</title>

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

        .back:hover,
        .detail:hover {
            text-decoration: underline;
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
            gap: 15px;
        }

        .card-header h2 {
            font-size: 18px;
        }

        .search {
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            width: 260px;
            outline: none;
        }

        .search:focus {
            border-color: #1677c8;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .status-approved {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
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

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 18px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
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
        Kembali ke Dashboard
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
                id="searchTransaction"
                class="search"
                placeholder="Cari kode atau nama penyewa..."
            >
        </div>

        <div class="table-wrapper">
            <table id="transactionTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Penyewa</th>
                        <th>Tanggal</th>
                        <th>Total Transaksi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $transaction->transaction_code }}
                            </td>

                            <td>
                                {{ $transaction->tenant?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $transaction->created_at?->format('d-m-Y H:i') ?? '-' }}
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

        <div class="pagination">
            {{ $transactions->links() }}
        </div>

    </div>
</div>

<script>
    document.getElementById('searchTransaction').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#transactionTable tbody tr');

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>
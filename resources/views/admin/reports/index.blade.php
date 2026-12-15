<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Laporan | E-Teratai</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #263238;
            padding: 30px;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
        }

        .header p {
            color: #718096;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back {
            background: #173f35;
            color: white;
        }

        .btn-print {
            background: #286b55;
            color: white;
        }

        .filter, .card, .table-section {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px #00000008;
        }

        .filter h3, .table-section h3 {
            margin-bottom: 18px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: bold;
        }

        .form-group input {
            padding: 10px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
        }

        .btn-filter {
            background: #173f35;
            color: white;
        }

        .btn-reset {
            background: #e9edf2;
            color: #263238;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .card p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .card h2 {
            color: #173f35;
            font-size: 25px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #edf0f3;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f5f7fb;
            color: #52616b;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .verified, .completed {
            background: #d1e7dd;
            color: #0f5132;
        }

        .rejected {
            background: #f8d7da;
            color: #842029;
        }

        .approved {
            background: #cfe2ff;
            color: #084298;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #718096;
        }

        .pagination {
            margin-top: 18px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .pagination nav div {
            margin-top: 10px;
        }

        .pagination a, .pagination span {
            padding: 7px 11px;
            margin-right: 4px;
            border-radius: 5px;
            text-decoration: none;
            color: #173f35;
            background: #edf2ef;
        }

        .pagination [aria-current="page"] span {
            background: #173f35;
            color: white;
        }

        .pagination p {
            color: #718096;
            font-size: 12px;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .filter-form {
                align-items: stretch;
                flex-direction: column;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .filter, .actions, .pagination {
                display: none !important;
            }

            .card, .table-section {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
            }

            th, td {
                font-size: 10px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div>
            <h1>Manajemen Laporan</h1>
            <p>Laporan transaksi dan keuangan E-Teratai</p>
        </div>

        <div class="actions">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-back">
                Kembali
            </a>

            <button onclick="window.print()" class="btn btn-print">
                Cetak Laporan
            </button>
        </div>
    </header>

    <section class="filter">
        <h3>Filter Periode Laporan</h3>

        <form action="{{ route('admin.reports.index') }}"
              method="GET"
              class="filter-form">

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date"
                       name="start_date"
                       value="{{ $startDate }}">

                @error('start_date')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input type="date"
                       name="end_date"
                       value="{{ $endDate }}">

                @error('end_date')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-filter">
                Terapkan Filter
            </button>

            <a href="{{ route('admin.reports.index') }}"
               class="btn btn-reset">
                Reset
            </a>

        </form>
    </section>

    <section class="cards">

        <div class="card">
            <p>Total Transaksi</p>
            <h2>{{ number_format($summary['total_transactions'], 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p>Transaksi Pending</p>
            <h2>{{ number_format($summary['pending_transactions'], 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p>Transaksi Selesai</p>
            <h2>{{ number_format($summary['completed_transactions'], 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p>Total Pendapatan Terverifikasi</p>
            <h2>Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p>Total Pembayaran</p>
            <h2>{{ number_format($summary['total_payments'], 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p>Pembayaran Pending</p>
            <h2>{{ number_format($summary['pending_payments'], 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <p>Pembayaran Ditolak</p>
            <h2>{{ number_format($summary['rejected_payments'], 0, ',', '.') }}</h2>
        </div>

    </section>

    <section class="table-section">
        <h3>Laporan Transaksi</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Tenant</th>
                        <th>Total Tagihan</th>
                        <th>DP</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>
                            <td>{{ $transaction->transaction_code }}</td>
                            <td>{{ $transaction->tenant?->name ?? '-' }}</td>
                            <td>Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $transaction->dp_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $transaction->status }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>{{ $transaction->created_at?->format('d-m-Y') }}</td>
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
    </section>

    <section class="table-section">
        <h3>Laporan Pembayaran</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Tenant</th>
                        <th>Jenis Pembayaran</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payments->firstItem() + $loop->index }}</td>
                            <td>{{ $payment->transaction?->transaction_code ?? '-' }}</td>
                            <td>{{ $payment->transaction?->tenant?->name ?? '-' }}</td>
                            <td>{{ strtoupper($payment->payment_type) }}</td>
                            <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                            <td>{{ $payment->payment_method ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>{{ $payment->payment_date?->format('d-m-Y') ?? $payment->created_at?->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $payments->links() }}
        </div>
    </section>

</div>

</body>
</html>
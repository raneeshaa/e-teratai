<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi | E-Teratai Admin</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f6f9;
            color: #263238;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #777;
        }

        .value {
            font-weight: bold;
            text-align: right;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1677c8;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fb;
        }

        .empty {
            text-align: center;
            color: #888;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('admin.transactions.index') }}" class="back">
        Kembali ke Daftar Transaksi
    </a>

    <div class="card">
        <h1>Detail Transaksi</h1>

        <div class="detail-row">
            <span class="label">Kode Transaksi</span>
            <span class="value">{{ $transaction->transaction_code }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Nama Penyewa</span>
            <span class="value">{{ $transaction->tenant?->name ?? '-' }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Total Transaksi</span>
            <span class="value">
                Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail-row">
            <span class="label">Uang Muka</span>
            <span class="value">
                Rp {{ number_format((float) $transaction->dp_amount, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail-row">
            <span class="label">Status</span>
            <span class="value">{{ ucfirst($transaction->status) }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Tanggal Transaksi</span>
            <span class="value">
                {{ $transaction->created_at?->format('d-m-Y H:i') ?? '-' }}
            </span>
        </div>
    </div>

    <div class="card">
        <h2>Riwayat Pembayaran</h2>

        <table>
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaction->payments as $payment)
                    <tr>
                        <td>{{ ucfirst($payment->payment_type) }}</td>
                        <td>
                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                        </td>
                        <td>{{ $payment->payment_method ?? '-' }}</td>
                        <td>{{ ucfirst($payment->status) }}</td>
                        <td>
                            {{ $payment->payment_date?->format('d-m-Y H:i') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
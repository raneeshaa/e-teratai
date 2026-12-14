<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Keuangan | E-Teratai Admin</title>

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
            max-width: 850px;
            margin: 40px auto;
            padding: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        h1 {
            margin-bottom: 10px;
        }

        .description {
            color: #777;
            margin-bottom: 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 17px 0;
            border-bottom: 1px solid #eee;
            gap: 15px;
        }

        .detail-row span:first-child {
            color: #777;
        }

        .detail-row span:last-child {
            font-weight: bold;
            text-align: right;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1677c8;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.finance.index') }}" class="back">
        ← Kembali ke Keuangan
    </a>

    <div class="card">

        <h1>Detail Keuangan</h1>
        <p class="description">Informasi detail catatan keuangan.</p>

        @if ($finance)

            <div class="detail-row">
                <span>ID Keuangan</span>
                <span>{{ $finance->id }}</span>
            </div>

            <div class="detail-row">
                <span>Keterangan</span>
                <span>{{ $finance->description }}</span>
            </div>

            <div class="detail-row">
                <span>Jumlah</span>
                <span>
                    Rp {{ number_format($finance->amount, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-row">
                <span>Status</span>
                <span>{{ $finance->status }}</span>
            </div>

            <div class="detail-row">
                <span>Tanggal</span>
                <span>{{ $finance->created_at }}</span>
            </div>

        @else

            <p>Data keuangan belum tersedia.</p>

        @endif

    </div>

</div>

</body>
</html>
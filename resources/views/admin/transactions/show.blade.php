<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi | E-Teratai</title>
</head>
<body>

    <h1>Detail Transaksi</h1>

    @if ($transaction)
        <p>ID Transaksi: {{ $transaction->id }}</p>
    @else
        <p>Data transaksi belum tersedia.</p>
    @endif

    <a href="{{ route('admin.transactions.index') }}">
        Kembali ke Daftar Transaksi
    </a>

</body>
</html><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi | E-Teratai</title>
</head>
<body>

    <h1>Detail Transaksi</h1>

    @if ($transaction)
        <p>ID Transaksi: {{ $transaction->id }}</p>
    @else
        <p>Data transaksi belum tersedia.</p>
    @endif

    <a href="{{ route('admin.transactions.index') }}">
        Kembali ke Daftar Transaksi
    </a>

</body>
</html>
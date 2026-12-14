<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran | E-Teratai Admin</title>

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
            font-size: 26px;
        }

        .description {
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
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

        .status {
            display: inline-block;
            padding: 6px 12px;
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

        .proof-link {
            color: #1677c8;
            text-decoration: none;
            font-weight: bold;
        }

        .notes {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fb;
            border-radius: 8px;
        }

        .notes h3 {
            margin-bottom: 10px;
            font-size: 15px;
        }

        .notes p {
            color: #555;
            line-height: 1.6;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        .alert-validation {
            background: #fff3cd;
            color: #856404;
        }

        .action-section {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .action-section h3 {
            margin-bottom: 15px;
            font-size: 17px;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-verify {
            background: #198754;
        }

        .btn-reject {
            background: #dc3545;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .reject-form {
            margin-top: 18px;
        }

        .reject-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .reject-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            resize: vertical;
            font-family: Arial, sans-serif;
            margin-bottom: 12px;
        }

        .processed-info {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fb;
            border-radius: 8px;
            color: #666;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .detail-row {
                flex-direction: column;
                gap: 7px;
            }

            .detail-row span:last-child {
                text-align: left;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.finance.index') }}" class="back">
        Kembali ke Manajemen Keuangan
    </a>

    <div class="card">

        <h1>Detail Pembayaran</h1>
        <p class="description">
            Informasi lengkap pembayaran transaksi penyewaan E-Teratai.
        </p>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Error validasi --}}
        @if ($errors->any())
            <div class="alert alert-validation">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Informasi pembayaran --}}
        <div class="detail-row">
            <span>ID Pembayaran</span>
            <span>{{ $finance->id }}</span>
        </div>

        <div class="detail-row">
            <span>Kode Transaksi</span>
            <span>
                {{ $finance->transaction?->transaction_code ?? '-' }}
            </span>
        </div>

        <div class="detail-row">
            <span>Nama Penyewa</span>
            <span>
                {{ $finance->transaction?->tenant?->name ?? '-' }}
            </span>
        </div>

        <div class="detail-row">
            <span>Email Penyewa</span>
            <span>
                {{ $finance->transaction?->tenant?->email ?? '-' }}
            </span>
        </div>

        <div class="detail-row">
            <span>Jenis Pembayaran</span>
            <span>
                @if ($finance->payment_type === 'dp')
                    Uang Muka (DP)
                @elseif ($finance->payment_type === 'pelunasan')
                    Pelunasan
                @else
                    {{ ucfirst($finance->payment_type) }}
                @endif
            </span>
        </div>

        <div class="detail-row">
            <span>Jumlah Pembayaran</span>
            <span>
                Rp {{ number_format((float) $finance->amount, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail-row">
            <span>Metode Pembayaran</span>
            <span>
                {{ $finance->payment_method ?? 'Belum ditentukan' }}
            </span>
        </div>

        <div class="detail-row">
            <span>Tanggal Pembayaran</span>
            <span>
                {{ $finance->payment_date?->format('d-m-Y H:i') ?? '-' }}
            </span>
        </div>

        <div class="detail-row">
            <span>Status Pembayaran</span>
            <span>
                <span class="status status-{{ $finance->status }}">
                    {{ ucfirst($finance->status) }}
                </span>
            </span>
        </div>

        <div class="detail-row">
            <span>Bukti Pembayaran</span>
            <span>
                @if ($finance->proof_path)
                    <a
                        href="{{ asset('storage/' . $finance->proof_path) }}"
                        target="_blank"
                        class="proof-link"
                    >
                        Lihat Bukti Pembayaran
                    </a>
                @else
                    Belum ada bukti pembayaran
                @endif
            </span>
        </div>

        <div class="detail-row">
            <span>Tanggal Data Dibuat</span>
            <span>
                {{ $finance->created_at?->format('d-m-Y H:i') ?? '-' }}
            </span>
        </div>

        {{-- Catatan pembayaran --}}
        @if ($finance->notes)
            <div class="notes">
                <h3>Catatan Pembayaran</h3>
                <p>{{ $finance->notes }}</p>
            </div>
        @endif

        {{-- Aksi Admin --}}
        @if ($finance->status === 'pending')

            <div class="action-section">

                <h3>Proses Pembayaran</h3>

                <div class="action-buttons">

                    {{-- Tombol verifikasi --}}
                    <form
                        action="{{ route('admin.finance.verify', $finance->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin memverifikasi pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-verify">
                            Verifikasi Pembayaran
                        </button>
                    </form>

                </div>

                {{-- Form penolakan --}}
                <form
                    action="{{ route('admin.finance.reject', $finance->id) }}"
                    method="POST"
                    class="reject-form"
                    onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <label for="notes">
                        Alasan Penolakan
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tuliskan alasan penolakan pembayaran..."
                    >{{ old('notes') }}</textarea>

                    <button type="submit" class="btn btn-reject">
                        Tolak Pembayaran
                    </button>
                </form>

            </div>

        @else

            <div class="processed-info">
                Pembayaran ini sudah diproses dengan status
                <strong>{{ ucfirst($finance->status) }}</strong>.
                Tidak ada tindakan lanjutan yang tersedia.
            </div>

        @endif

    </div>

</div>

</body>
</html>
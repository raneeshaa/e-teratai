@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('breadcrumb')
    <span>Manajemen Keuangan</span>
    <span>/</span>
    <span>Detail Pembayaran</span>
@endsection

@section('content')
@php
    $status = strtolower($finance->status ?? 'pending');

    $statusColors = [
        'pending' => '#d69e16',
        'verified' => '#16834b',
        'rejected' => '#dc3545',
    ];

    $paymentType = match ($finance->payment_type) {
        'dp' => 'Uang Muka (DP)',
        'pelunasan' => 'Pelunasan',
        default => ucfirst($finance->payment_type ?? '-'),
    };
@endphp

<style>
    .finance-detail-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .page-heading h1 {
        margin: 0 0 6px;
        color: #174e3f;
        font-size: 25px;
    }

    .page-heading p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .back-button {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 7px;
        background: #174e3f;
        color: white;
        text-decoration: none;
        font-size: 13px;
    }

    .detail-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .detail-card h2 {
        margin: 0 0 18px;
        color: #174e3f;
        font-size: 18px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 30px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .detail-label {
        color: #777;
        font-size: 13px;
    }

    .detail-value {
        color: #263238;
        font-size: 13px;
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        color: white;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .proof-link {
        color: #174e3f;
        font-weight: 600;
        text-decoration: none;
    }

    .proof-link:hover {
        text-decoration: underline;
    }

    .notes-box {
        margin-top: 20px;
        padding: 16px;
        background: #f8faf9;
        border-radius: 8px;
    }

    .notes-box h3 {
        margin: 0 0 8px;
        color: #174e3f;
        font-size: 14px;
    }

    .notes-box p {
        margin: 0;
        color: #555;
        font-size: 13px;
        line-height: 1.6;
        white-space: pre-line;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 13px;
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
        padding-top: 22px;
        border-top: 1px solid #eee;
    }

    .action-section h3 {
        margin: 0 0 15px;
        color: #174e3f;
        font-size: 17px;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .action-form {
        margin: 0;
    }

    .action-button {
        padding: 11px 17px;
        border: none;
        border-radius: 7px;
        color: white;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .verify-button {
        background: #16834b;
    }

    .reject-button {
        background: #dc3545;
    }

    .action-button:hover {
        opacity: .85;
    }

    .reject-form {
        margin-top: 20px;
    }

    .reject-form label {
        display: block;
        margin-bottom: 8px;
        color: #444;
        font-size: 13px;
        font-weight: 600;
    }

    .reject-form textarea {
        display: block;
        width: 100%;
        max-width: 600px;
        padding: 12px;
        margin-bottom: 12px;
        border: 1px solid #ddd;
        border-radius: 7px;
        font-family: inherit;
        font-size: 13px;
        resize: vertical;
    }

    .processed-info {
        margin-top: 25px;
        padding: 15px;
        background: #f5f8f6;
        border-radius: 8px;
        color: #66736c;
        font-size: 13px;
        line-height: 1.6;
    }

    @media (max-width: 700px) {
        .detail-card {
            padding: 17px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-row {
            flex-direction: column;
            gap: 7px;
        }

        .detail-value {
            text-align: left;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-button {
            width: 100%;
        }
    }
</style>

<div class="finance-detail-page">

    <div class="page-heading">
        <div>
            <h1>Detail Pembayaran</h1>
            <p>Informasi lengkap pembayaran transaksi penyewaan E-Teratai.</p>
        </div>

        <a href="{{ route('admin.finance.index') }}" class="back-button">
            ← Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-validation">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="detail-card">
        <h2>Informasi Pembayaran</h2>

        <div class="detail-grid">

            <div class="detail-row">
                <span class="detail-label">ID Pembayaran</span>
                <span class="detail-value">{{ $finance->id }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Kode Transaksi</span>
                <span class="detail-value">
                    {{ $finance->transaction?->transaction_code ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Nama Penyewa</span>
                <span class="detail-value">
                    {{ $finance->transaction?->tenant?->name ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Email Penyewa</span>
                <span class="detail-value">
                    {{ $finance->transaction?->tenant?->email ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Jenis Pembayaran</span>
                <span class="detail-value">{{ $paymentType }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Jumlah Pembayaran</span>
                <span class="detail-value">
                    Rp {{ number_format((float) $finance->amount, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Metode Pembayaran</span>
                <span class="detail-value">
                    {{ $finance->payment_method ?? 'Belum ditentukan' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Pembayaran</span>
                <span class="detail-value">
                    {{ $finance->payment_date?->format('d-m-Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status Pembayaran</span>
                <span class="detail-value">
                    <span class="status-badge"
                          style="background: {{ $statusColors[$status] ?? '#6b7280' }}">
                        {{ ucfirst($status) }}
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Data Dibuat</span>
                <span class="detail-value">
                    {{ $finance->created_at?->format('d-m-Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Bukti Pembayaran</span>
                <span class="detail-value">
                    @if ($finance->proof_path)
                        <a
                            href="{{ asset('storage/' . $finance->proof_path) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="proof-link"
                        >
                            Lihat Bukti Pembayaran ↗
                        </a>
                    @else
                        Belum ada bukti pembayaran
                    @endif
                </span>
            </div>

        </div>

        @if ($finance->notes)
            <div class="notes-box">
                <h3>Catatan Pembayaran</h3>
                <p>{{ $finance->notes }}</p>
            </div>
        @endif

    </div>

    {{-- AKSI ADMIN --}}
    <div class="detail-card">

        <h2>Proses Pembayaran</h2>

        @if ($status === 'pending')

            <p style="color:#777;font-size:13px;margin-bottom:18px;">
                Pembayaran ini masih menunggu pemeriksaan dan keputusan admin.
            </p>

            <div class="action-buttons">

                <form
                    action="{{ route('admin.finance.verify', $finance->id) }}"
                    method="POST"
                    class="action-form"
                    onsubmit="return confirm('Yakin ingin memverifikasi pembayaran ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="action-button verify-button">
                        Verifikasi Pembayaran
                    </button>
                </form>

            </div>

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
                    required
                >{{ old('notes') }}</textarea>

                <button type="submit"
                        class="action-button reject-button">
                    Tolak Pembayaran
                </button>
            </form>

        @else

            <div class="processed-info">
                Pembayaran ini sudah diproses dengan status
                <strong>{{ ucfirst($status) }}</strong>.

                Tidak ada tindakan lanjutan yang tersedia.
            </div>

        @endif

    </div>

</div>
@endsection
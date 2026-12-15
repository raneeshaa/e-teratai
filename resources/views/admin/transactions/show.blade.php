@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('breadcrumb')
    <span>Transaksi</span>
    <span>/</span>
    <span>Detail Transaksi</span>
@endsection

@section('content')
@php
    $statusColors = [
        'pending' => '#f59e0b',
        'approved' => '#2563eb',
        'completed' => '#16a34a',
        'rejected' => '#dc2626',
        'cancelled' => '#6b7280',
    ];
@endphp

<style>
    .transaction-page {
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
        border-radius: 12px;
        padding: 24px;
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

    .detail-item {
        display: flex;
        justify-content: space-between;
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
        padding: 5px 11px;
        border-radius: 20px;
        color: white;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .payment-table th,
    .payment-table td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }

    .payment-table th {
        background: #f8faf9;
        color: #174e3f;
        font-weight: 600;
    }

    .payment-table td {
        color: #444;
    }

    .empty-row {
        text-align: center !important;
        color: #888 !important;
        padding: 30px !important;
    }

    .action-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 140px;
    }

    .action-form {
        margin: 0;
    }

    .action-button {
        width: 100%;
        border: none;
        border-radius: 6px;
        padding: 8px 10px;
        color: white;
        cursor: pointer;
        font-size: 12px;
    }

    .verify-button {
        background: #16834b;
    }

    .reject-button {
        background: #dc3545;
    }

    .reject-notes {
        width: 100%;
        margin-bottom: 6px;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 12px;
    }

    .payment-note {
        margin-top: 15px;
        padding: 12px 15px;
        border-radius: 7px;
        background: #f5f8f6;
        color: #66736c;
        font-size: 12px;
    }

    @media (max-width: 700px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 17px;
        }
    }
</style>

<div class="transaction-page">

    <div class="page-heading">
        <div>
            <h1>Detail Transaksi</h1>
            <p>Informasi lengkap transaksi penyewaan dan riwayat pembayaran.</p>
        </div>

        <a href="{{ route('admin.transactions.index') }}" class="back-button">
            ← Kembali
        </a>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="detail-card">
        <h2>Informasi Transaksi</h2>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Kode Transaksi</span>
                <span class="detail-value">
                    {{ $transaction->transaction_code ?? '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nama Penyewa</span>
                <span class="detail-value">
                    {{ $transaction->tenant?->name ?? '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Total Transaksi</span>
                <span class="detail-value">
                    Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Uang Muka</span>
                <span class="detail-value">
                    Rp {{ number_format((float) $transaction->dp_amount, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Status Transaksi</span>
                <span class="detail-value">
                    <span class="status-badge"
                          style="background: {{ $statusColors[strtolower($transaction->status ?? '')] ?? '#6b7280' }}">
                        {{ ucfirst($transaction->status ?? 'Tidak diketahui') }}
                    </span>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Transaksi</span>
                <span class="detail-value">
                    {{ $transaction->created_at?->format('d-m-Y H:i') ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="detail-card">
        <h2>Riwayat Pembayaran</h2>

        <div class="table-wrapper">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Pembayaran</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaction->payments as $index => $payment)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ ucfirst($payment->payment_type ?? '-') }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $payment->payment_method ?? '-' }}
                            </td>

                            <td>
                                <span class="status-badge"
                                      style="background: {{ $statusColors[strtolower($payment->status ?? '')] ?? '#6b7280' }}">
                                    {{ ucfirst($payment->status ?? '-') }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->payment_date?->format('d-m-Y H:i')
                                    ?? $payment->created_at?->format('d-m-Y H:i')
                                    ?? '-' }}
                            </td>

                            <td>
                                @if ($payment->status === 'pending')
                                    <div class="action-group">

                                        <form
                                            action="{{ route('admin.finance.verify', $payment->id) }}"
                                            method="POST"
                                            class="action-form"
                                            onsubmit="return confirm('Verifikasi pembayaran ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="action-button verify-button">
                                                Verifikasi
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('admin.finance.reject', $payment->id) }}"
                                            method="POST"
                                            class="action-form"
                                            onsubmit="return confirm('Tolak pembayaran ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <textarea
                                                name="notes"
                                                class="reject-notes"
                                                rows="2"
                                                placeholder="Alasan penolakan..."
                                                required
                                            ></textarea>

                                            <button type="submit"
                                                    class="action-button reject-button">
                                                Tolak Pembayaran
                                            </button>
                                        </form>

                                    </div>
                                @else
                                    <span style="color:#888;font-size:12px;">
                                        Tidak ada tindakan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="payment-note">
            Verifikasi hanya tersedia untuk pembayaran berstatus pending.
            Pembayaran yang sudah diverifikasi atau ditolak tidak dapat diproses ulang melalui halaman ini.
        </div>
    </div>

</div>
@endsection
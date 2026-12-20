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
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="admin-dashboard">

    {{-- Welcome --}}
    <section class="admin-dashboard-welcome">
        <div>
            <span class="admin-dashboard-eyebrow">OVERVIEW</span>
            <h1>Selamat Datang, {{ $user->name }}!</h1>
            <p>
                Berikut ringkasan transaksi dan aktivitas keuangan E-Teratai.
            </p>
        </div>
    </section>

    {{-- KPI Cards --}}
    <section class="admin-dashboard-kpi-grid">

        <article class="admin-dashboard-kpi-card">
            <div class="admin-dashboard-kpi-icon admin-dashboard-icon-green">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="admin-dashboard-kpi-label">Total Transaksi</div>
            <div class="admin-dashboard-kpi-value">
                {{ number_format($summary['total_transactions'], 0, ',', '.') }}
            </div>
            <div class="admin-dashboard-kpi-note">
                Seluruh transaksi tercatat
            </div>
        </article>

        <article class="admin-dashboard-kpi-card">
            <div class="admin-dashboard-kpi-icon admin-dashboard-icon-blue">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div class="admin-dashboard-kpi-label">Pendapatan Tiket Tower</div>
            <div class="admin-dashboard-kpi-value">
                Rp {{ number_format($summary['ticket_revenue'], 0, ',', '.') }}
            </div>
            <div class="admin-dashboard-kpi-note">
                Pendapatan dari layanan tiket
            </div>
        </article>

        <article class="admin-dashboard-kpi-card">
            <div class="admin-dashboard-kpi-icon admin-dashboard-icon-orange">
                <i class="fas fa-store"></i>
            </div>
            <div class="admin-dashboard-kpi-label">Pendapatan Sewa Lahan</div>
            <div class="admin-dashboard-kpi-value">
                Rp {{ number_format($summary['land_revenue'], 0, ',', '.') }}
            </div>
            <div class="admin-dashboard-kpi-note">
                Pendapatan dari penyewaan lahan
            </div>
        </article>

        <article class="admin-dashboard-kpi-card admin-dashboard-kpi-card-highlight">
            <div class="admin-dashboard-kpi-icon admin-dashboard-icon-white">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="admin-dashboard-kpi-label">Total Pemasukan Tercatat</div>
            <div class="admin-dashboard-kpi-value">
                Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
            </div>
            <div class="admin-dashboard-kpi-note">
                Akumulasi pendapatan tercatat
            </div>
        </article>

    </section>

    {{-- Revenue Chart and Finance Summary --}}
    <section class="admin-dashboard-content-grid">

        {{-- Weekly Revenue Chart --}}
        <article class="admin-dashboard-panel">
            <div class="admin-dashboard-panel-heading">
                <div>
                    <h2>Grafik Pendapatan Mingguan</h2>
                    <p>
                        Perbandingan pendapatan tiket tower dan penyewaan lahan
                        selama minggu berjalan.
                    </p>
                </div>
            </div>

            @php
                $chartMaximum = max((float) $maxRevenue, 1);
            @endphp

            <div class="admin-dashboard-chart">
                @forelse ($revenueChart as $item)
                    @php
                        $barPercentage = min(
                            100,
                            max(0, ((float) $item['total'] / $chartMaximum) * 100)
                        );
                    @endphp

                    <div class="admin-dashboard-chart-item">
                        <div class="admin-dashboard-chart-value">
                            {{ number_format((float) $item['total'], 0, ',', '.') }}
                        </div>

                        <div class="admin-dashboard-bar-area">
                            <div
                                class="admin-dashboard-bar"
                                style="--bar-height: {{ $barPercentage }}%;"
                                title="Rp {{ number_format($item['total'], 0, ',', '.') }}"
                            ></div>
                        </div>

                        <span class="admin-dashboard-bar-label">
                            {{ $item['label'] }}
                        </span>
                    </div>
                @empty
                    <div class="admin-dashboard-chart-empty">
                        Belum ada data pendapatan untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </article>

        {{-- Finance Summary --}}
        <article class="admin-dashboard-panel">
            <div class="admin-dashboard-panel-heading">
                <div>
                    <h2>Ringkasan Keuangan</h2>
                    <p>Status pembayaran saat ini.</p>
                </div>
                <span class="admin-dashboard-panel-icon">
                    <i class="fas fa-chart-pie"></i>
                </span>
            </div>

            <div class="admin-dashboard-finance-list">

                <div class="admin-dashboard-finance-item">
                    <span>Pendapatan Tiket Tower</span>
                    <strong>
                        Rp {{ number_format($summary['ticket_revenue'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="admin-dashboard-finance-item">
                    <span>Pendapatan Sewa Lahan</span>
                    <strong>
                        Rp {{ number_format($summary['land_revenue'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="admin-dashboard-finance-item admin-dashboard-finance-total">
                    <span>Total Pemasukan</span>
                    <strong>
                        Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="admin-dashboard-finance-item">
                    <span>Pembayaran Menunggu Konfirmasi</span>
                    <strong>
                        {{ number_format($summary['pending_payments'], 0, ',', '.') }}
                        pembayaran
                    </strong>
                </div>

                <div class="admin-dashboard-finance-item admin-dashboard-finance-pending">
                    <span>Nominal Menunggu Konfirmasi</span>
                    <strong>
                        Rp {{ number_format($pendingPaymentAmount, 0, ',', '.') }}
                    </strong>
                </div>

            </div>
        </article>

    </section>

    {{-- Latest Transactions --}}
    <section class="admin-dashboard-panel admin-dashboard-transactions">

        <div class="admin-dashboard-panel-heading admin-dashboard-table-heading">
            <div>
                <h2>Transaksi Terbaru</h2>
                <p>Lima transaksi terakhir yang tercatat.</p>
            </div>

            <a
                href="{{ route('admin.transactions.index') }}"
                class="admin-dashboard-view-all"
            >
                Lihat Semua
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="admin-dashboard-table-wrapper">
            <table class="admin-dashboard-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Penyewa</th>
                        <th>Lahan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($latestTransactions as $transaction)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="admin-dashboard-transaction-code">
                                {{ $transaction->transaction_code }}
                            </td>

                            <td>
                                {{ $transaction->tenant?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $transaction->rental?->land?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $transaction->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="admin-dashboard-transaction-amount">
                                Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="admin-dashboard-status admin-dashboard-status-{{ $transaction->status }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    class="admin-dashboard-detail-link"
                                    href="{{ route('admin.transactions.show', $transaction->id) }}"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-dashboard-empty">
                                <i class="far fa-folder-open"></i>
                                <span>Belum ada transaksi yang tercatat.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>
@endsection

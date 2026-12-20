@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('breadcrumb', 'Laporan Keuangan')

@section('content')

<style>
    .report-page { color: #26332f; }

    .report-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .report-title {
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -.6px;
    }

    .report-subtitle {
        margin-top: 5px;
        color: #7c867f;
        font-size: 13px;
    }

    .report-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .report-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .report-primary {
        color: #fff;
        background: #174e3f;
    }

    .report-primary:hover { background: #103d31; }

    .report-secondary {
        color: #56615a;
        background: #fff;
        border-color: #e0e5e0;
    }

    .report-secondary:hover { background: #f5f8f5; }

    .report-filter {
        padding: 18px;
        margin-bottom: 25px;
        border: 1px solid #e5e9e5;
        border-radius: 11px;
        background: #fff;
    }

    .report-filter h2,
    .report-section-heading h2,
    .report-table-heading h2 {
        font-size: 14px;
        font-weight: 700;
    }

    .report-filter-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr)) auto;
        align-items: end;
        gap: 13px;
        margin-top: 15px;
    }

    .report-label {
        display: block;
        margin-bottom: 7px;
        color: #59645d;
        font-size: 11px;
        font-weight: 600;
    }

    .report-input {
        width: 100%;
        height: 39px;
        padding: 0 11px;
        border: 1px solid #e0e5e0;
        border-radius: 7px;
        background: #fff;
        font-size: 12px;
        outline: none;
    }

    .report-input:focus {
        border-color: #287e69;
        box-shadow: 0 0 0 2px rgba(40,126,105,.1);
    }

    .report-filter-actions {
        display: flex;
        gap: 8px;
    }

    .report-period {
        margin-top: 13px;
        color: #879189;
        font-size: 11px;
    }

    .report-section { margin-bottom: 24px; }

    .report-section-heading { margin-bottom: 13px; }

    .report-section-heading p,
    .report-table-heading p {
        margin-top: 4px;
        color: #879189;
        font-size: 11px;
    }

    .report-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .report-kpi {
        min-width: 0;
        padding: 19px;
        border: 1px solid #e5e9e5;
        border-radius: 11px;
        background: #fff;
    }

    .report-kpi-label {
        color: #7b857e;
        font-size: 11px;
    }

    .report-kpi-value {
        margin-top: 10px;
        color: #26332f;
        font-size: clamp(18px, 2vw, 25px);
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .report-kpi-value.green { color: #174e3f; }
    .report-kpi-value.yellow { color: #a77924; }
    .report-kpi-value.red { color: #bd5151; }

    .report-kpi-note {
        margin-top: 8px;
        color: #929b94;
        font-size: 10px;
        line-height: 1.5;
    }

    .report-ticket-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .report-ticket-card {
        padding: 16px;
        border: 1px solid #e5e9e5;
        border-radius: 10px;
        background: #fff;
    }

    .report-ticket-card p {
        color: #7b857e;
        font-size: 11px;
    }

    .report-ticket-card strong {
        display: block;
        margin-top: 8px;
        color: #303c34;
        font-size: 23px;
    }

    .report-ticket-card.paid strong { color: #287e69; }
    .report-ticket-card.pending strong { color: #a77924; }

    .report-table-card {
        overflow: hidden;
        margin-bottom: 22px;
        border: 1px solid #e5e9e5;
        border-radius: 11px;
        background: #fff;
    }

    .report-table-heading {
        padding: 17px 19px;
        border-bottom: 1px solid #e9ede9;
    }

    .report-table-wrapper { overflow-x: auto; }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        white-space: nowrap;
    }

    .report-table thead { background: #f7f8f4; }

    .report-table th {
        padding: 14px 16px;
        color: #69736c;
        font-size: 10px;
        font-weight: 700;
    }

    .report-table td {
        padding: 14px 16px;
        border-top: 1px solid #edf0ed;
        color: #59645d;
        font-size: 11px;
    }

    .report-table tbody tr:hover { background: #fafbf9; }

    .report-table .primary-cell,
    .report-table .money-cell {
        color: #303c34;
        font-weight: 650;
    }

    .report-badge {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
    }

    .report-badge.green { color: #176a49; background: #d9f8e8; }
    .report-badge.blue { color: #245c87; background: #e4f1fc; }
    .report-badge.yellow { color: #875b19; background: #fff0d9; }
    .report-badge.red { color: #994343; background: #fdeaea; }

    .report-empty {
        padding: 30px 15px !important;
        text-align: center;
        color: #89928c !important;
        white-space: normal;
    }

    .report-table-footer {
        padding: 13px 17px;
        border-top: 1px solid #e9ede9;
    }

    .report-note {
        padding: 15px 17px;
        border: 1px solid #f0dfb6;
        border-radius: 10px;
        background: #fffaf0;
    }

    .report-note h3 {
        color: #84621f;
        font-size: 12px;
        font-weight: 700;
    }

    .report-note p {
        margin-top: 5px;
        color: #91743b;
        font-size: 11px;
        line-height: 1.6;
    }

    .report-pagination nav {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .report-pagination nav > div:first-child { display: none; }

    .report-pagination nav span,
    .report-pagination nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        border: 1px solid #e4e8e4;
        border-radius: 6px;
        color: #536058;
        font-size: 10px;
        text-decoration: none;
    }

    .report-pagination nav [aria-current="page"] span {
        color: #fff;
        background: #174e3f;
        border-color: #174e3f;
    }

    @media(max-width: 1000px) {
        .report-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media(max-width: 650px) {
        .report-title { font-size: 23px; }
        .report-filter-grid,
        .report-kpis,
        .report-ticket-summary { grid-template-columns: 1fr; }
        .report-filter-actions { flex-wrap: wrap; }
        .report-actions { width: 100%; }
        .report-actions .report-button { flex: 1; }
    }

    @media print {
        .admin-sidebar,
        .admin-topbar,
        .report-actions,
        .report-filter,
        .report-pagination { display: none !important; }

        .admin-main {
            margin-left: 0 !important;
        }

        .admin-content {
            padding: 0 !important;
            max-width: 100% !important;
        }

        body { background: #fff !important; }

        .report-table-card,
        .report-kpi { break-inside: avoid; box-shadow: none; }
    }
</style>

<div class="report-page">

    {{-- HEADER --}}
    <div class="report-header">
        <div>
            <h1 class="report-title">Manajemen Laporan</h1>
            <p class="report-subtitle">
                Kelola dan pantau laporan transaksi keuangan E-Teratai.
            </p>
        </div>

        <div class="report-actions">
            <a href="{{ route('admin.finance.index') }}"
               class="report-button report-secondary">
                Ringkasan Keuangan
            </a>

            <a href="{{ route('admin.reports.export') }}"
               class="report-button report-primary">
                <svg width="15" height="15" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v12m0 0l-4-4m4 4l4-4"/>
                    <path d="M4 17v3h16v-3"/>
                </svg>
                Ekspor Laporan
            </a>

            <button type="button" onclick="window.print()"
                    class="report-button report-secondary">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- FILTER --}}
    <section class="report-filter">
        <h2>Filter Periode Laporan</h2>

        <form action="{{ route('admin.reports.index') }}"
              method="GET" class="report-filter-grid">

            <div>
                <label for="start_date" class="report-label">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date"
                       value="{{ $startDate }}" class="report-input">
                @error('start_date')
                    <p style="color:#c24141;font-size:11px;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="end_date" class="report-label">Tanggal Akhir</label>
                <input type="date" id="end_date" name="end_date"
                       value="{{ $endDate }}" min="{{ $startDate }}"
                       class="report-input">
                @error('end_date')
                    <p style="color:#c24141;font-size:11px;">{{ $message }}</p>
                @enderror
            </div>

            <div class="report-filter-actions">
                <button type="submit" class="report-button report-primary">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.reports.index') }}"
                   class="report-button report-secondary">
                    Reset
                </a>
            </div>
        </form>

        <p class="report-period">
            Periode:
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
            – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </p>
    </section>

    {{-- RINGKASAN KEUANGAN --}}
    <section class="report-section">
        <div class="report-section-heading">
            <h2>Ringkasan Keuangan</h2>
            <p>Rekapitulasi penerimaan berdasarkan status pembayaran.</p>
        </div>

        <div class="report-kpis">
            <div class="report-kpi">
                <p class="report-kpi-label">Total Pendapatan</p>
                <h3 class="report-kpi-value green">
                    Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                </h3>
                <p class="report-kpi-note">Penerimaan terverifikasi dan lunas.</p>
            </div>

            <div class="report-kpi">
                <p class="report-kpi-label">Pendapatan Penyewaan Lahan</p>
                <h3 class="report-kpi-value">
                    Rp {{ number_format($summary['total_land_income'], 0, ',', '.') }}
                </h3>
                <p class="report-kpi-note">Pembayaran berstatus verified.</p>
            </div>

            <div class="report-kpi">
                <p class="report-kpi-label">Pendapatan Tiket Tower</p>
                <h3 class="report-kpi-value">
                    Rp {{ number_format($summary['total_ticket_income'], 0, ',', '.') }}
                </h3>
                <p class="report-kpi-note">Booking berstatus paid.</p>
            </div>

            <div class="report-kpi">
                <p class="report-kpi-label">Total Transaksi Penyewaan</p>
                <h3 class="report-kpi-value">
                    {{ number_format($summary['total_transactions'], 0, ',', '.') }}
                </h3>
                <p class="report-kpi-note">Jumlah transaksi penyewaan lahan.</p>
            </div>
        </div>
    </section>

    {{-- STATUS TRANSAKSI --}}
    <section class="report-section">
        <div class="report-section-heading">
            <h2>Ringkasan Status Transaksi</h2>
        </div>

        <div class="report-kpis">
            <div class="report-kpi">
                <p class="report-kpi-label">Transaksi Pending</p>
                <h3 class="report-kpi-value yellow">
                    {{ number_format($summary['pending_transactions'], 0, ',', '.') }}
                </h3>
            </div>

            <div class="report-kpi">
                <p class="report-kpi-label">Transaksi Selesai</p>
                <h3 class="report-kpi-value green">
                    {{ number_format($summary['completed_transactions'], 0, ',', '.') }}
                </h3>
            </div>

            <div class="report-kpi">
                <p class="report-kpi-label">Pembayaran Pending</p>
                <h3 class="report-kpi-value yellow">
                    {{ number_format($summary['pending_payments'], 0, ',', '.') }}
                </h3>
            </div>

            <div class="report-kpi">
                <p class="report-kpi-label">Pembayaran Ditolak</p>
                <h3 class="report-kpi-value red">
                    {{ number_format($summary['rejected_payments'], 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </section>

    {{-- RINGKASAN TIKET --}}
    <section class="report-section">
        <div class="report-section-heading">
            <h2>Ringkasan Pemesanan Tiket</h2>
        </div>

        <div class="report-ticket-summary">
            <div class="report-ticket-card">
                <p>Total Booking</p>
                <strong>{{ number_format($summary['total_ticket_bookings'], 0, ',', '.') }}</strong>
            </div>

            <div class="report-ticket-card paid">
                <p>Booking Lunas</p>
                <strong>{{ number_format($summary['paid_ticket_bookings'], 0, ',', '.') }}</strong>
            </div>

            <div class="report-ticket-card pending">
                <p>Booking Pending</p>
                <strong>{{ number_format($summary['pending_ticket_bookings'], 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    {{-- REKAP LAYANAN --}}
    <section class="report-table-card">
        <div class="report-table-heading">
            <h2>Rekapitulasi Berdasarkan Layanan</h2>
            <p>Perbandingan penerimaan dari setiap layanan.</p>
        </div>

        <div class="report-table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Jenis Layanan</th>
                        <th style="text-align:center;">Jumlah Transaksi</th>
                        <th style="text-align:right;">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($serviceRecap as $service)
                        <tr>
                            <td class="primary-cell">{{ $service['name'] }}</td>
                            <td style="text-align:center;">
                                {{ number_format($service['transactions'], 0, ',', '.') }}
                            </td>
                            <td class="money-cell" style="text-align:right;">
                                Rp {{ number_format($service['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="report-empty">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="2" style="padding:15px 16px;font-weight:700;">
                            Total Pendapatan
                        </td>
                        <td style="padding:15px 16px;text-align:right;color:#174e3f;font-weight:750;">
                            Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    {{-- LAPORAN TRANSAKSI --}}
    <section class="report-table-card">
        <div class="report-table-heading">
            <h2>Laporan Transaksi Penyewaan</h2>
            <p>Data transaksi penyewaan lahan pada periode terpilih.</p>
        </div>

        <div class="report-table-wrapper">
            <table class="report-table">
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
                        @php
                            $transactionStatus = $transaction->status;
                            $transactionBadge = match ($transactionStatus) {
                                'completed' => 'green',
                                'approved' => 'blue',
                                'rejected' => 'red',
                                default => 'yellow',
                            };
                        @endphp

                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>
                            <td class="primary-cell">{{ $transaction->transaction_code }}</td>
                            <td>{{ $transaction->tenant?->name ?? '-' }}</td>
                            <td class="money-cell">
                                Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                Rp {{ number_format((float) $transaction->dp_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="report-badge {{ $transactionBadge }}">
                                    {{ ucfirst($transactionStatus) }}
                                </span>
                            </td>
                            <td>{{ $transaction->created_at?->format('d-m-Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="report-empty">
                                Belum ada data transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-table-footer report-pagination">
            {{ $transactions->withQueryString()->links() }}
        </div>
    </section>

    {{-- LAPORAN PEMBAYARAN --}}
    <section class="report-table-card">
        <div class="report-table-heading">
            <h2>Laporan Pembayaran Penyewaan</h2>
            <p>Riwayat pembayaran untuk transaksi penyewaan lahan.</p>
        </div>

        <div class="report-table-wrapper">
            <table class="report-table">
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
                        @php
                            $paymentBadge = match ($payment->status) {
                                'verified' => 'green',
                                'rejected' => 'red',
                                default => 'yellow',
                            };
                        @endphp

                        <tr>
                            <td>{{ $payments->firstItem() + $loop->index }}</td>
                            <td class="primary-cell">
                                {{ $payment->transaction?->transaction_code ?? '-' }}
                            </td>
                            <td>{{ $payment->transaction?->tenant?->name ?? '-' }}</td>
                            <td>{{ strtoupper($payment->payment_type ?? '-') }}</td>
                            <td class="money-cell">
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>
                            <td>{{ $payment->payment_method ?? '-' }}</td>
                            <td>
                                <span class="report-badge {{ $paymentBadge }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                {{ $payment->payment_date?->format('d-m-Y')
                                    ?? $payment->created_at?->format('d-m-Y')
                                    ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="report-empty">
                                Belum ada data pembayaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-table-footer report-pagination">
            {{ $payments->withQueryString()->links() }}
        </div>
    </section>

    {{-- LAPORAN BOOKING TIKET --}}
    <section class="report-table-card">
        <div class="report-table-heading">
            <h2>Laporan Pemesanan Tiket Tower</h2>
            <p>Data booking tiket pada periode laporan.</p>
        </div>

        <div class="report-table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Nama Pemesan</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ticketBookings as $booking)
                        @php
                            $ticketBadge = match ($booking->payment_status) {
                                'paid' => 'green',
                                'failed', 'rejected', 'cancelled' => 'red',
                                default => 'yellow',
                            };
                        @endphp

                        <tr>
                            <td>{{ $ticketBookings->firstItem() + $loop->index }}</td>
                            <td class="primary-cell">{{ $booking->order_code }}</td>
                            <td>{{ $booking->buyer_name ?? $booking->user?->name ?? '-' }}</td>
                            <td>{{ $booking->quantity }}</td>
                            <td class="money-cell">
                                Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="report-badge {{ $ticketBadge }}">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </td>
                            <td>
                                {{ $booking->paid_at?->format('d-m-Y')
                                    ?? $booking->created_at?->format('d-m-Y')
                                    ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="report-empty">
                                Belum ada data pemesanan tiket pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-table-footer report-pagination">
            {{ $ticketBookings->withQueryString()->links() }}
        </div>
    </section>

    {{-- CATATAN LAPORAN --}}
    <div class="report-note">
        <h3>Catatan Laporan</h3>
        <p>
            Pendapatan penyewaan lahan dihitung dari pembayaran berstatus
            verified, sedangkan pendapatan tiket dihitung dari booking
            berstatus paid. Data ini merupakan penerimaan tercatat dan
            belum dikurangi koreksi atau pengeluaran karena mekanisme
            pencatatan tersebut belum tersedia.
        </p>
    </div>

</div>
@endsection
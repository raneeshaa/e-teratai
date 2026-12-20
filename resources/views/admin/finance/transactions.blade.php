@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('breadcrumb', 'Data Transaksi')

@section('content')
<style>
    .transaction-page {
        color: #26332f;
    }

    .transaction-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 26px;
    }

    .transaction-title {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -.8px;
        margin-bottom: 5px;
    }

    .transaction-subtitle {
        color: #77817b;
        font-size: 13px;
    }

    .transaction-export {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 16px;
        border: 1px solid #e5e9e5;
        border-radius: 9px;
        background: #fff;
        color: #26332f;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .transaction-export:hover {
        background: #f5f8f5;
    }

    .transaction-filter {
        display: grid;
        grid-template-columns: minmax(220px, 1.7fr) repeat(3, minmax(130px, .8fr));
        gap: 12px;
        padding: 16px;
        background: #fff;
        border: 1px solid #e5e9e5;
        border-radius: 12px;
        margin-bottom: 24px;
        box-shadow: 0 1px 2px rgba(0,0,0,.025);
    }

    .transaction-control {
        width: 100%;
        height: 40px;
        padding: 0 13px;
        border: 1px solid #e0e5e0;
        border-radius: 8px;
        background: #fff;
        color: #39443e;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .transaction-control:focus {
        border-color: #287e69;
        box-shadow: 0 0 0 2px rgba(40,126,105,.1);
    }

    .transaction-search {
        position: relative;
    }

    .transaction-search input {
        padding-left: 38px;
    }

    .transaction-search-icon {
        position: absolute;
        top: 11px;
        left: 13px;
        color: #89928c;
        font-size: 15px;
    }

    .transaction-filter-actions {
        display: flex;
        gap: 8px;
        grid-column: 1 / -1;
        justify-content: flex-end;
    }

    .transaction-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .transaction-button-primary {
        background: #174e3f;
        color: #fff;
    }

    .transaction-button-primary:hover {
        background: #103d31;
    }

    .transaction-button-secondary {
        background: #fff;
        color: #56615a;
        border-color: #e0e5e0;
    }

    .transaction-button-secondary:hover {
        background: #f7f8f6;
    }

    .transaction-table-card {
        overflow: hidden;
        border: 1px solid #e5e9e5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0,0,0,.025);
    }

    .transaction-table-wrapper {
        overflow-x: auto;
    }

    .transaction-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        white-space: nowrap;
    }

    .transaction-table thead {
        background: #f7f8f4;
    }

    .transaction-table th {
        padding: 16px;
        color: #6c766f;
        font-size: 11px;
        font-weight: 600;
    }

    .transaction-table td {
        padding: 16px;
        border-top: 1px solid #edf0ed;
        font-size: 12px;
        color: #4e5952;
    }

    .transaction-table tbody tr {
        transition: background .15s;
    }

    .transaction-table tbody tr:hover {
        background: #f8faf8;
    }

    .transaction-code {
        color: #174e3f;
        font-weight: 700;
    }

    .transaction-customer {
        color: #303b34;
        font-weight: 600;
    }

    .transaction-amount {
        color: #26332f !important;
        font-weight: 700;
    }

    .transaction-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-pending {
        color: #875b19;
        background: #fff0d9;
    }

    .status-verified {
        color: #245c87;
        background: #e4f1fc;
    }

    .status-paid {
        color: #176a49;
        background: #d9f8e8;
    }

    .status-failed {
        color: #994343;
        background: #fdeaea;
    }

    .transaction-detail {
        color: #174e3f;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .transaction-detail:hover {
        text-decoration: underline;
    }

    .transaction-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #89928c !important;
        white-space: normal;
    }

    .transaction-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 18px;
        border-top: 1px solid #e9ede9;
    }

    .transaction-count {
        color: #7c857e;
        font-size: 11px;
    }

    .transaction-pagination nav {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .transaction-pagination nav > div:first-child {
        display: none;
    }

    .transaction-pagination nav span,
    .transaction-pagination nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        border: 1px solid #e4e8e4;
        border-radius: 7px;
        color: #536058;
        font-size: 11px;
        text-decoration: none;
    }

    .transaction-pagination nav [aria-current="page"] span {
        background: #174e3f;
        border-color: #174e3f;
        color: #fff;
    }

    .transaction-pagination nav a:hover {
        background: #f1f6f2;
    }

    .transaction-alert {
        padding: 12px 15px;
        margin-bottom: 16px;
        border-radius: 9px;
        font-size: 12px;
    }

    .transaction-alert-success {
        color: #166534;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    .transaction-alert-error {
        color: #991b1b;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    @media(max-width: 1000px) {
        .transaction-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .transaction-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .transaction-title {
            font-size: 23px;
        }

        .transaction-filter {
            grid-template-columns: 1fr;
        }

        .transaction-filter-actions {
            grid-column: auto;
            justify-content: flex-start;
        }

        .transaction-table-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="transaction-page">

    {{-- HEADER --}}
    <div class="transaction-header">
        <div>
            <h1 class="transaction-title">Manajemen Data Transaksi</h1>
            <p class="transaction-subtitle">
                Kelola dan pantau seluruh transaksi keuangan E-Teratai.
            </p>
        </div>
    </div>

    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="transaction-alert transaction-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="transaction-alert transaction-alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="transaction-filter">
        <form id="transactionFilter"
              action="{{ route('admin.finance.transactions') }}"
              method="GET"
              style="display: contents;">

            <div class="transaction-search">
                <span class="transaction-search-icon">⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari ID transaksi atau nama..."
                    class="transaction-control"
                    aria-label="Cari transaksi"
                >
            </div>

            <select name="service"
                    class="transaction-control"
                    aria-label="Filter layanan">
                <option value="">Semua Layanan</option>
                <option value="land" {{ request('service') === 'land' ? 'selected' : '' }}>
                    Penyewaan Lahan
                </option>
                <option value="ticket" {{ request('service') === 'ticket' ? 'selected' : '' }}>
                    Tiket Tower
                </option>
            </select>

            <select name="status"
                    class="transaction-control"
                    aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>
                    Terverifikasi
                </option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>
                    Lunas
                </option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>
                    Ditolak / Gagal
                </option>
            </select>

            <select name="sort"
                    class="transaction-control"
                    aria-label="Urutkan transaksi">
                <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>
                    Terbaru
                </option>
                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>
                    Terlama
                </option>
                <option value="highest" {{ request('sort') === 'highest' ? 'selected' : '' }}>
                    Nominal Tertinggi
                </option>
                <option value="lowest" {{ request('sort') === 'lowest' ? 'selected' : '' }}>
                    Nominal Terendah
                </option>
            </select>

            <div class="transaction-filter-actions">
                <button type="submit"
                        class="transaction-button transaction-button-primary">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.finance.transactions') }}"
                   class="transaction-button transaction-button-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="transaction-table-card">

        <div class="transaction-table-wrapper">
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Transaksi</th>
                        <th>Pelanggan / Penyewa</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $index => $transaction)

                        @php
                            $status = $transaction->status ?? 'pending';

                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'verified' => 'Terverifikasi',
                                'paid' => 'Lunas',
                                'failed' => 'Gagal',
                            ];

                            $statusClasses = [
                                'pending' => 'status-pending',
                                'verified' => 'status-verified',
                                'paid' => 'status-paid',
                                'failed' => 'status-failed',
                            ];

                            $serviceLabel = ($transaction->service ?? '') === 'ticket'
                                ? 'Tiket Menara'
                                : 'Sewa Lahan';
                        @endphp

                        <tr>
                            <td>{{ $transactions->firstItem() + $index }}</td>

                            <td>
                                <span class="transaction-code">
                                    {{ $transaction->code ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="transaction-customer">
                                    {{ $transaction->customer ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $serviceLabel }}</td>

                            <td>
                                {{ $transaction->date
                                    ? \Carbon\Carbon::parse($transaction->date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td class="transaction-amount">
                                Rp {{ number_format((float) ($transaction->amount ?? 0), 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="transaction-status {{ $statusClasses[$status] ?? 'status-pending' }}">
                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                            <td style="text-align:center;">
                                @if(!empty($transaction->detail_url))
                                    <a href="{{ $transaction->detail_url }}"
                                       class="transaction-detail">
                                        Detail
                                    </a>
                                @else
                                    <span style="color:#9ca39e;font-size:11px;">
                                        Tidak tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="transaction-empty">
                                <strong>Tidak ada transaksi ditemukan.</strong>
                                <p style="margin-top:5px;">
                                    Coba ubah kata kunci atau filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER AND PAGINATION --}}
        <div class="transaction-table-footer">
            <div class="transaction-count">
                Menampilkan {{ $transactions->count() }}
                dari {{ $transactions->total() }} transaksi
            </div>

            @if($transactions->hasPages())
                <div class="transaction-pagination">
                    {{ $transactions->withQueryString()->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
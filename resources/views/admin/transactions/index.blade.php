@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('breadcrumb')
    <span>Manajemen Transaksi</span>
@endsection

@section('content')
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

    .transaction-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .card-header h2 {
        margin: 0;
        color: #174e3f;
        font-size: 18px;
    }

    .search-form {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .search-input {
        width: 280px;
        padding: 10px 13px;
        border: 1px solid #ddd;
        border-radius: 7px;
        outline: none;
        font-size: 13px;
    }

    .search-input:focus {
        border-color: #174e3f;
    }

    .search-button,
    .reset-button {
        padding: 10px 15px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
    }

    .search-button {
        background: #174e3f;
        color: white;
    }

    .reset-button {
        background: #eee;
        color: #444;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .transaction-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    .transaction-table th,
    .transaction-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }

    .transaction-table th {
        background: #f8faf9;
        color: #174e3f;
        font-weight: 600;
    }

    .transaction-table td {
        color: #444;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-approved {
        background: #d1ecf1;
        color: #0c5460;
    }

    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .status-completed {
        background: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background: #e5e7eb;
        color: #4b5563;
    }

    .detail-link {
        color: #174e3f;
        font-weight: 600;
        text-decoration: none;
    }

    .detail-link:hover {
        text-decoration: underline;
    }

    .empty-row {
        text-align: center !important;
        padding: 35px !important;
        color: #888 !important;
    }

    .pagination {
        margin-top: 20px;
    }

    .table-footer {
        margin-top: 14px;
        color: #777;
        font-size: 12px;
    }

    @media (max-width: 700px) {
        .transaction-card {
            padding: 16px;
        }

        .card-header {
            align-items: stretch;
            flex-direction: column;
        }

        .search-form {
            width: 100%;
        }

        .search-input {
            width: 100%;
            flex: 1;
        }
    }
</style>

<div class="transaction-page">

    <div class="page-heading">
        <div>
            <h1>Manajemen Transaksi</h1>
            <p>Kelola dan pantau seluruh transaksi penyewaan E-Teratai.</p>
        </div>
    </div>

    <div class="transaction-card">

        <div class="card-header">
            <h2>Daftar Transaksi</h2>

            <form action="{{ route('admin.transactions.index') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Cari kode atau nama penyewa..."
                    value="{{ request('search') }}"
                >

                <button type="submit" class="search-button">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.transactions.index') }}"
                       class="reset-button">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="table-wrapper">
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Penyewa</th>
                        <th>Tanggal</th>
                        <th>Total Transaksi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $transaction->transaction_code ?? '-' }}
                            </td>

                            <td>
                                {{ $transaction->tenant?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $transaction->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $status = strtolower($transaction->status ?? 'pending');
                                @endphp

                                <span class="status status-{{ $status }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.transactions.show', $transaction->id) }}"
                                    class="detail-link"
                                >
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">
                                @if(request('search'))
                                    Tidak ditemukan transaksi yang sesuai dengan pencarian.
                                @else
                                    Belum ada data transaksi.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            Menampilkan {{ $transactions->firstItem() ?? 0 }}
            - {{ $transactions->lastItem() ?? 0 }}
            dari {{ $transactions->total() }} transaksi.
        </div>

        <div class="pagination">
            {{ $transactions->withQueryString()->links() }}
        </div>

    </div>
</div>
@endsection
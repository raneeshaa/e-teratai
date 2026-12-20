@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('breadcrumb')
    <span>Manajemen Transaksi</span>
@endsection

@section('content')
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
@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('breadcrumb', 'Laporan Keuangan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Laporan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Laporan transaksi dan keuangan E-Teratai.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.finance.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Ringkasan Keuangan
            </a>

            <a href="{{ route('admin.reports.export', [
                'start_date' => $startDate,
                'end_date' => $endDate
            ]) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v3h16v-3" />
                </svg>
                Export Excel
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- FILTER PERIODE --}}
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-semibold text-gray-800">
            Filter Periode Laporan
        </h2>

        <form action="{{ route('admin.reports.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            <div>
                <label for="start_date"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Mulai
                </label>
                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="{{ $startDate }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none">

                @error('start_date')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="end_date"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Akhir
                </label>
                <input type="date"
                       id="end_date"
                       name="end_date"
                       value="{{ $endDate }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none">

                @error('end_date')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit"
                        class="rounded-lg bg-green-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-900">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.reports.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>

        <p class="mt-4 text-xs text-gray-500">
            Periode:
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
            –
            {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </p>
    </section>

    {{-- RINGKASAN KEUANGAN --}}
    <section>
        <div class="mb-4">
            <h2 class="font-semibold text-gray-800">Ringkasan Keuangan</h2>
            <p class="mt-1 text-xs text-gray-500">
                Rekapitulasi penerimaan berdasarkan status pembayaran.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Pendapatan</p>
                <h3 class="mt-3 text-2xl font-bold text-green-800">
                    Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Seluruh penerimaan terverifikasi dan lunas.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pendapatan Penyewaan Lahan</p>
                <h3 class="mt-3 text-2xl font-bold text-gray-800">
                    Rp {{ number_format($summary['total_land_income'], 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Pembayaran berstatus verified.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pendapatan Tiket Tower</p>
                <h3 class="mt-3 text-2xl font-bold text-gray-800">
                    Rp {{ number_format($summary['total_ticket_income'], 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Booking berstatus paid.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <h3 class="mt-3 text-2xl font-bold text-gray-800">
                    {{ number_format($summary['total_transactions'], 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Transaksi penyewaan lahan.
                </p>
            </div>

        </div>
    </section>

    {{-- STATUS TRANSAKSI --}}
    <section>
        <h2 class="mb-4 font-semibold text-gray-800">
            Ringkasan Status Transaksi
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Transaksi Pending</p>
                <h3 class="mt-2 text-2xl font-bold text-yellow-700">
                    {{ number_format($summary['pending_transactions'], 0, ',', '.') }}
                </h3>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Transaksi Selesai</p>
                <h3 class="mt-2 text-2xl font-bold text-green-700">
                    {{ number_format($summary['completed_transactions'], 0, ',', '.') }}
                </h3>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pembayaran Pending</p>
                <h3 class="mt-2 text-2xl font-bold text-yellow-700">
                    {{ number_format($summary['pending_payments'], 0, ',', '.') }}
                </h3>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pembayaran Ditolak</p>
                <h3 class="mt-2 text-2xl font-bold text-red-700">
                    {{ number_format($summary['rejected_payments'], 0, ',', '.') }}
                </h3>
            </div>

        </div>
    </section>

    {{-- RINGKASAN TIKET --}}
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-gray-800">
            Ringkasan Pemesanan Tiket
        </h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-lg bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Total Booking</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">
                    {{ number_format($summary['total_ticket_bookings'], 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-lg bg-green-50 p-4">
                <p class="text-sm text-gray-500">Booking Lunas</p>
                <p class="mt-2 text-2xl font-bold text-green-800">
                    {{ number_format($summary['paid_ticket_bookings'], 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-lg bg-yellow-50 p-4">
                <p class="text-sm text-gray-500">Booking Pending</p>
                <p class="mt-2 text-2xl font-bold text-yellow-800">
                    {{ number_format($summary['pending_ticket_bookings'], 0, ',', '.') }}
                </p>
            </div>

        </div>
    </section>

    {{-- REKAP LAYANAN --}}
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Rekapitulasi Berdasarkan Layanan
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Jenis Layanan</th>
                        <th class="px-5 py-4 text-center">Jumlah Pembayaran</th>
                        <th class="px-5 py-4 text-right">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach($serviceRecap as $service)
                        <tr>
                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $service['name'] }}
                            </td>
                            <td class="px-5 py-4 text-center text-gray-600">
                                {{ number_format($service['transactions'], 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-gray-800">
                                Rp {{ number_format($service['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="2" class="px-5 py-4 font-bold text-gray-800">
                            Total Pendapatan
                        </td>
                        <td class="px-5 py-4 text-right font-bold text-green-800">
                            Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    {{-- TABEL TRANSAKSI --}}
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Laporan Transaksi Penyewaan
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Data transaksi penyewaan lahan pada periode terpilih.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Transaksi</th>
                        <th class="px-5 py-4">Nama Tenant</th>
                        <th class="px-5 py-4">Total Tagihan</th>
                        <th class="px-5 py-4">DP</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $transaction->transaction_code }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                {{ $transaction->tenant?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                Rp {{ number_format((float) $transaction->dp_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $transactionStatus = $transaction->status;
                                    $transactionBadge = match ($transactionStatus) {
                                        'completed' => 'bg-green-100 text-green-800',
                                        'approved' => 'bg-blue-100 text-blue-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                        default => 'bg-yellow-100 text-yellow-800',
                                    };
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $transactionBadge }}">
                                    {{ ucfirst($transactionStatus) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $transaction->created_at?->format('d-m-Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $transactions->links() }}
        </div>
    </section>

    {{-- TABEL PEMBAYARAN --}}
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Laporan Pembayaran Penyewaan
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Riwayat pembayaran untuk transaksi penyewaan lahan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Transaksi</th>
                        <th class="px-5 py-4">Tenant</th>
                        <th class="px-5 py-4">Jenis Pembayaran</th>
                        <th class="px-5 py-4">Nominal</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $payments->firstItem() + $loop->index }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $payment->transaction?->transaction_code ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                {{ $payment->transaction?->tenant?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                {{ strtoupper($payment->payment_type ?? '-') }}
                            </td>
                            <td class="px-5 py-4 font-medium text-gray-800">
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $payment->payment_method ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $paymentBadge = match ($payment->status) {
                                        'verified' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                        default => 'bg-yellow-100 text-yellow-800',
                                    };
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $paymentBadge }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $payment->payment_date?->format('d-m-Y') ?? $payment->created_at?->format('d-m-Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data pembayaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $payments->links() }}
        </div>
    </section>

    {{-- TABEL BOOKING TIKET --}}
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Laporan Pemesanan Tiket Tower
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Data booking tiket pada periode laporan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Booking</th>
                        <th class="px-5 py-4">Nama Pemesan</th>
                        <th class="px-5 py-4">Jumlah Tiket</th>
                        <th class="px-5 py-4">Total Pembayaran</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($ticketBookings as $booking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $ticketBookings->firstItem() + $loop->index }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $booking->order_code }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                {{ $booking->buyer_name ?? $booking->user?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                {{ $booking->quantity }}
                            </td>
                            <td class="px-5 py-4 font-medium text-gray-800">
                                Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $ticketBadge = match ($booking->payment_status) {
                                        'paid' => 'bg-green-100 text-green-800',
                                        'failed', 'rejected', 'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-yellow-100 text-yellow-800',
                                    };
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $ticketBadge }}">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $booking->paid_at?->format('d-m-Y') ?? $booking->created_at?->format('d-m-Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data pemesanan tiket pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $ticketBookings->links() }}
        </div>
    </section>

    {{-- CATATAN LAPORAN --}}
    <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">
        <h3 class="text-sm font-semibold text-yellow-800">
            Catatan Laporan
        </h3>
        <p class="mt-1 text-sm text-yellow-700">
            Pendapatan penyewaan lahan dihitung dari pembayaran berstatus
            verified, sedangkan pendapatan tiket dihitung dari booking
            berstatus paid. Data ini merupakan penerimaan tercatat dan
            belum dikurangi koreksi atau pengeluaran karena mekanisme
            pencatatan tersebut belum tersedia.
        </p>
    </div>

</div>

@endsection

{{-- PRINT STYLE --}}
@push('styles')
<style>
    @media print {
        .admin-sidebar,
        .admin-topbar,
        button,
        form,
        a {
            display: none !important;
        }

        .admin-main {
            margin-left: 0 !important;
        }

        .admin-content {
            padding: 0 !important;
            max-width: 100% !important;
        }

        body {
            background: white !important;
        }

        section {
            break-inside: avoid;
        }

        table {
            font-size: 10px !important;
        }
    }
</style>
@endpush
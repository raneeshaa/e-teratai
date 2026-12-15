@extends('layouts.admin')

@section('title', 'Data Transaksi Keuangan')

@section('content')
<div class="space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Transaksi
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola dan pantau seluruh transaksi keuangan E-Teratai.
            </p>
        </div>

        <a href="{{ route('admin.finance.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Kembali ke Ringkasan
        </a>
    </div>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER SECTION --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.finance.transactions') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- SEARCH --}}
            <div class="xl:col-span-1">
                <label for="search" class="mb-2 block text-sm font-medium text-gray-700">
                    Cari Transaksi
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Kode transaksi / nama tenant"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-1 focus:ring-green-700"
                >
            </div>

            {{-- SERVICE FILTER --}}
            <div>
                <label for="service" class="mb-2 block text-sm font-medium text-gray-700">
                    Jenis Layanan
                </label>

                <select
                    name="service"
                    id="service"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-1 focus:ring-green-700"
                >
                    <option value="">Semua Layanan</option>
                    <option value="land" {{ request('service') === 'land' ? 'selected' : '' }}>
                        Penyewaan Lahan
                    </option>
                    <option value="ticket" {{ request('service') === 'ticket' ? 'selected' : '' }}>
                        Tiket Tower
                    </option>
                </select>
            </div>

            {{-- STATUS FILTER --}}
            <div>
                <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                    Status Pembayaran
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-1 focus:ring-green-700"
                >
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
            </div>

            {{-- SORT --}}
            <div>
                <label for="sort" class="mb-2 block text-sm font-medium text-gray-700">
                    Urutkan
                </label>

                <select
                    name="sort"
                    id="sort"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-1 focus:ring-green-700"
                >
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
            </div>

            {{-- BUTTONS --}}
            <div class="flex gap-2 md:col-span-2 xl:col-span-4">
                <button
                    type="submit"
                    class="rounded-lg bg-green-800 px-5 py-2 text-sm font-semibold text-white hover:bg-green-900"
                >
                    Terapkan Filter
                </button>

                <a
                    href="{{ route('admin.finance.transactions') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TRANSACTION TABLE --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-semibold text-gray-800">
                    Daftar Transaksi
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    Menampilkan {{ $transactions->count() }} dari {{ $transactions->total() }} transaksi.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Transaksi</th>
                        <th class="px-5 py-4">Tenant / Pemesan</th>
                        <th class="px-5 py-4">Jenis Layanan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Nominal</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($transactions as $index => $transaction)

                        @php
                            $status = $transaction->status ?? 'pending';

                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'verified' => 'Terverifikasi',
                                'paid' => 'Lunas',
                                'failed' => 'Ditolak / Gagal',
                            ];

                            $statusClasses = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'verified' => 'bg-blue-100 text-blue-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                            ];

                            $serviceLabel = ($transaction->service ?? '') === 'ticket'
                                ? 'Tiket Tower'
                                : 'Penyewaan Lahan';
                        @endphp

                        <tr class="transition hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $transactions->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $transaction->code ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $transaction->customer ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $serviceLabel }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $transaction->date
                                    ? \Carbon\Carbon::parse($transaction->date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                Rp {{ number_format((float) ($transaction->amount ?? 0), 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if(!empty($transaction->detail_url))
                                    <a
                                        href="{{ $transaction->detail_url }}"
                                        class="inline-flex rounded-lg border border-green-800 px-3 py-1.5 text-xs font-semibold text-green-800 hover:bg-green-50"
                                    >
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Tidak tersedia</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="text-gray-400">
                                    <p class="font-medium text-gray-600">
                                        Tidak ada transaksi ditemukan.
                                    </p>
                                    <p class="mt-1 text-xs">
                                        Coba ubah kata kunci atau filter pencarian.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($transactions->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $transactions->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
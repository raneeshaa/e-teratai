@extends('layouts.admin')

@section('title', 'Rekapitulasi Keuangan')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Rekapitulasi Keuangan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan penerimaan keuangan berdasarkan jenis layanan.
            </p>
        </div>

        <a href="{{ route('admin.finance.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Kembali
        </a>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form method="GET"
              action="{{ route('admin.finance.recap') }}"
              class="flex flex-col gap-4 md:flex-row md:items-end">

            <div class="flex-1">
                <label for="start_date"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none"
                >
            </div>

            <div class="flex-1">
                <label for="end_date"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none"
                >
            </div>

            <button type="submit"
                    class="rounded-lg bg-green-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-900">
                Terapkan
            </button>

            <a href="{{ route('admin.finance.recap') }}"
               class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm text-gray-700 hover:bg-gray-50">
                Reset
            </a>
        </form>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pendapatan Kotor</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                Rp {{ number_format($grossRevenue, 0, ',', '.') }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Total pembayaran yang telah diterima.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Koreksi Keuangan</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                {{ $correctionAvailable
                    ? 'Rp ' . number_format($correctionAmount, 0, ',', '.')
                    : 'Belum tersedia' }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Sistem belum memiliki pencatatan koreksi.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pendapatan Bersih Sementara</p>
            <h2 class="mt-2 text-2xl font-bold text-green-800">
                Rp {{ number_format($netRevenue, 0, ',', '.') }}
            </h2>
            <p class="mt-2 text-xs text-gray-400">
                Berdasarkan penerimaan tercatat, sebelum koreksi.
            </p>
        </div>

    </div>

    {{-- RECAP BY SERVICE --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Rekapitulasi Berdasarkan Layanan
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                sampai {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Jenis Layanan</th>
                        <th class="px-5 py-4 text-center">Jumlah Pembayaran</th>
                        <th class="px-5 py-4 text-right">Total Penerimaan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($serviceRecap as $service)
                        <tr>
                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $service['name'] }}
                            </td>

                            <td class="px-5 py-4 text-center text-gray-600">
                                {{ $service['transactions'] }}
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-gray-800">
                                Rp {{ number_format($service['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="2"
                            class="px-5 py-4 font-bold text-gray-800">
                            Total Penerimaan
                        </td>

                        <td class="px-5 py-4 text-right font-bold text-green-800">
                            Rp {{ number_format($grossRevenue, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>

    {{-- INFORMATION --}}
    <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">
        <div class="flex gap-3">
            <div class="text-yellow-700">ⓘ</div>
            <div>
                <h3 class="text-sm font-semibold text-yellow-800">
                    Catatan Rekapitulasi
                </h3>
                <p class="mt-1 text-sm text-yellow-700">
                    Rekapitulasi ini hanya menghitung pembayaran lahan
                    berstatus verified dan pemesanan tiket berstatus paid.
                    Nilai koreksi belum dapat dihitung karena sistem belum
                    menyediakan pencatatan koreksi keuangan.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
@extends('layouts.admin')

@section('title', 'Rekapitulasi Keuangan')

@section('content')
<style>
    .recap-page {
        color: #26332f;
    }

    .recap-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 25px;
    }

    .recap-title {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -.7px;
    }

    .recap-subtitle {
        margin-top: 5px;
        color: #7b857e;
        font-size: 13px;
    }

    .recap-period {
        padding: 10px 14px;
        border: 1px solid #e1e6e1;
        border-radius: 9px;
        background: #fff;
        color: #5d685f;
        font-size: 12px;
        white-space: nowrap;
    }

    .recap-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 12px;
        margin-bottom: 22px;
        padding: 15px;
        border: 1px solid #e5e9e5;
        border-radius: 11px;
        background: #fff;
    }

    .recap-filter-group {
        flex: 1;
        min-width: 180px;
    }

    .recap-filter label {
        display: block;
        margin-bottom: 7px;
        color: #59645d;
        font-size: 11px;
        font-weight: 600;
    }

    .recap-input {
        width: 100%;
        height: 39px;
        padding: 0 11px;
        border: 1px solid #e0e5e0;
        border-radius: 7px;
        background: #fff;
        color: #39443e;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .recap-input:focus {
        border-color: #287e69;
        box-shadow: 0 0 0 2px rgba(40,126,105,.1);
    }

    .recap-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .recap-button-primary {
        background: #174e3f;
        color: #fff;
    }

    .recap-button-primary:hover {
        background: #103d31;
    }

    .recap-button-secondary {
        border-color: #e0e5e0;
        background: #fff;
        color: #59645d;
    }

    .recap-button-secondary:hover {
        background: #f6f8f6;
    }

    .recap-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .recap-card {
        min-width: 0;
        padding: 21px 20px;
        border: 1px solid #e5e9e5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0,0,0,.025);
    }

    .recap-card-label {
        color: #77817a;
        font-size: 11px;
        font-weight: 500;
    }

    .recap-card-value {
        margin-top: 9px;
        color: #26332e;
        font-size: clamp(19px, 2.2vw, 27px);
        font-weight: 750;
        letter-spacing: -.6px;
        overflow-wrap: anywhere;
    }

    .recap-card-value.negative {
        color: #c45b5b;
    }

    .recap-card-value.positive {
        color: #174e3f;
    }

    .recap-card-note {
        margin-top: 8px;
        color: #929b94;
        font-size: 10px;
        line-height: 1.5;
    }

    .recap-table-card {
        overflow: hidden;
        border: 1px solid #e4e9e4;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0,0,0,.025);
    }

    .recap-table-heading {
        padding: 17px 19px;
        border-bottom: 1px solid #e9ede9;
    }

    .recap-table-heading h2 {
        font-size: 14px;
        font-weight: 700;
        color: #303c34;
    }

    .recap-table-heading p {
        margin-top: 5px;
        font-size: 11px;
        color: #879189;
    }

    .recap-table-wrapper {
        overflow-x: auto;
    }

    .recap-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .recap-table thead {
        background: #f7f8f4;
    }

    .recap-table th {
        padding: 15px 17px;
        color: #69736c;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .recap-table td {
        padding: 17px;
        border-top: 1px solid #edf0ed;
        color: #59645d;
        font-size: 12px;
    }

    .recap-table tbody tr:hover {
        background: #fafbf9;
    }

    .recap-service-name {
        color: #303c34 !important;
        font-weight: 650;
    }

    .recap-number {
        text-align: center;
        font-variant-numeric: tabular-nums;
    }

    .recap-money {
        text-align: right;
        color: #303c34 !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .recap-total-row {
        background: #e8f4ed;
    }

    .recap-total-row td {
        border-top: 0;
        color: #174e3f;
        font-size: 13px;
        font-weight: 750;
    }

    .recap-note {
        display: flex;
        gap: 11px;
        margin-top: 20px;
        padding: 15px 17px;
        border: 1px solid #f0dfb6;
        border-radius: 10px;
        background: #fffaf0;
    }

    .recap-note-icon {
        color: #a77a25;
        font-size: 17px;
    }

    .recap-note h3 {
        color: #84621f;
        font-size: 12px;
        font-weight: 700;
    }

    .recap-note p {
        margin-top: 5px;
        color: #91743b;
        font-size: 11px;
        line-height: 1.6;
    }

    @media(max-width: 850px) {
        .recap-summary {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .recap-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .recap-title {
            font-size: 23px;
        }

        .recap-filter {
            align-items: stretch;
            flex-direction: column;
        }

        .recap-filter-group {
            width: 100%;
        }

        .recap-filter .recap-button {
            width: 100%;
        }
    }
</style>

<div class="recap-page">

    {{-- HEADER --}}
    <div class="recap-header">
        <div>
            <h1 class="recap-title">Rekapitulasi Keuangan</h1>
            <p class="recap-subtitle">
                Ringkasan penerimaan keuangan berdasarkan jenis layanan.
            </p>
        </div>

        <div class="recap-period">
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
            – 
            {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </div>
    </div>

    {{-- FILTER PERIODE --}}
    <form method="GET"
          action="{{ route('admin.finance.recap') }}"
          class="recap-filter">

        <div class="recap-filter-group">
            <label for="start_date">Tanggal Mulai</label>
            <input
                type="date"
                id="start_date"
                name="start_date"
                value="{{ $startDate }}"
                class="recap-input"
            >
        </div>

        <div class="recap-filter-group">
            <label for="end_date">Tanggal Akhir</label>
            <input
                type="date"
                id="end_date"
                name="end_date"
                value="{{ $endDate }}"
                min="{{ $startDate }}"
                class="recap-input"
            >
        </div>

        <button type="submit"
                class="recap-button recap-button-primary">
            Terapkan Filter
        </button>

        <a href="{{ route('admin.finance.recap') }}"
           class="recap-button recap-button-secondary">
            Reset
        </a>
    </form>

    {{-- SUMMARY CARDS --}}
    <div class="recap-summary">

        <div class="recap-card">
            <p class="recap-card-label">Pemasukan Bruto</p>

            <h2 class="recap-card-value">
                Rp {{ number_format($grossRevenue, 0, ',', '.') }}
            </h2>

            <p class="recap-card-note">
                Total pembayaran yang telah diterima dan diverifikasi.
            </p>
        </div>

        <div class="recap-card">
            <p class="recap-card-label">Pembatalan / Koreksi</p>

            <h2 class="recap-card-value negative">
                @if($correctionAvailable)
                    Rp {{ number_format($correctionAmount, 0, ',', '.') }}
                @else
                    Belum tersedia
                @endif
            </h2>

            <p class="recap-card-note">
                @if($correctionAvailable)
                    Nilai koreksi keuangan pada periode terpilih.
                @else
                    Sistem belum memiliki pencatatan koreksi keuangan.
                @endif
            </p>
        </div>

        <div class="recap-card">
            <p class="recap-card-label">Total Pemasukan Neto</p>

            <h2 class="recap-card-value positive">
                Rp {{ number_format($netRevenue, 0, ',', '.') }}
            </h2>

            <p class="recap-card-note">
                Pendapatan tercatat setelah memperhitungkan koreksi yang tersedia.
            </p>
        </div>

    </div>

    {{-- RECAP TABLE --}}
    <div class="recap-table-card">

        <div class="recap-table-heading">
            <h2>Rincian Penerimaan per Unit Layanan</h2>
            <p>
                Periode
                {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
                sampai
                {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            </p>
        </div>

        <div class="recap-table-wrapper">
            <table class="recap-table">

                <thead>
                    <tr>
                        <th>Unit Layanan</th>
                        <th class="recap-number">Jumlah Pembayaran</th>
                        <th class="recap-money">Total Penerimaan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($serviceRecap as $service)
                        <tr>
                            <td class="recap-service-name">
                                {{ $service['name'] }}
                            </td>

                            <td class="recap-number">
                                {{ number_format($service['transactions'], 0, ',', '.') }}
                            </td>

                            <td class="recap-money">
                                Rp {{ number_format($service['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center;padding:30px;">
                                Belum ada penerimaan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr class="recap-total-row">
                        <td>Total Keseluruhan</td>

                        <td class="recap-number">
                            {{ number_format(
                                collect($serviceRecap)->sum('transactions'),
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td class="recap-money">
                            Rp {{ number_format($grossRevenue, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>

    {{-- INFORMATION --}}
    <div class="recap-note">
        <div class="recap-note-icon">ⓘ</div>

        <div>
            <h3>Catatan Rekapitulasi</h3>

            <p>
                Rekapitulasi ini menghitung pembayaran penyewaan lahan
                berstatus verified dan pemesanan tiket berstatus paid.
                @if(!$correctionAvailable)
                    Nilai koreksi belum dapat dihitung karena sistem
                    belum menyediakan pencatatan koreksi keuangan.
                    Dengan demikian, pemasukan neto masih merupakan
                    nilai sementara sebelum koreksi.
                @endif
            </p>
        </div>
    </div>

</div>
@endsection
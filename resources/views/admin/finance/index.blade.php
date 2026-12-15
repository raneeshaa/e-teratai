@extends('layouts.admin')

@section('title', 'Ringkasan Keuangan')
@section('breadcrumb', 'Ringkasan Keuangan')

@section('content')

@php
    $maxRevenue = max(
        1,
        (float) $revenueChart->max('total')
    );
@endphp

<div class="finance-header">
    <h1 class="page-title">Ringkasan Keuangan Terpadu</h1>

    <form method="GET" action="{{ route('admin.finance.index') }}"
          class="period-filter">

        <div class="date-range">
            <input
                type="date"
                name="start_date"
                value="{{ $startDate->format('Y-m-d') }}"
                required
            >

            <span>–</span>

            <input
                type="date"
                name="end_date"
                value="{{ $endDate->format('Y-m-d') }}"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Terapkan
        </button>
    </form>
</div>

<div class="finance-cards">

    <div class="finance-card card-highlight">
        <p>Total Pendapatan Bersih</p>
        <h2>
            Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
        </h2>
        <small>Pendapatan terverifikasi pada periode terpilih</small>
    </div>

    <div class="finance-card">
        <p>Pendapatan Tiket Menara</p>
        <h2>
            Rp {{ number_format($summary['ticket_income'], 0, ',', '.') }}
        </h2>
        <small>
            {{ number_format($summary['ticket_quantity'], 0, ',', '.') }}
            tiket terjual
        </small>
    </div>

    <div class="finance-card">
        <p>Pendapatan Sewa Lahan</p>
        <h2>
            Rp {{ number_format($summary['land_income'], 0, ',', '.') }}
        </h2>
        <small>Pembayaran sewa berstatus terverifikasi</small>
    </div>

    <div class="finance-card card-pending">
        <p>Menunggu Rekonsiliasi</p>
        <h2>
            Rp {{ number_format($summary['pending_amount'], 0, ',', '.') }}
        </h2>
        <small>
            {{ number_format($summary['pending_count'], 0, ',', '.') }}
            pembayaran tertunda
        </small>
    </div>

</div>

<div class="finance-content-grid">

    <section class="finance-panel chart-panel">

        <div class="panel-heading">
            <div>
                <h2>Tren Pemasukan Bulanan</h2>
                <p>Perbandingan pendapatan tiket dan sewa lahan</p>
            </div>
        </div>

        <div class="chart-legend">
            <span>
                <i class="legend-dot ticket-dot"></i>
                Tiket Menara
            </span>

            <span>
                <i class="legend-dot land-dot"></i>
                Sewa Lahan
            </span>
        </div>

        <div class="bar-chart">

            @foreach($revenueChart as $item)
                @php
                    $ticketHeight = ($item['ticket'] / $maxRevenue) * 100;
                    $landHeight = ($item['land'] / $maxRevenue) * 100;
                @endphp

                <div class="chart-column">

                    <div class="bar-group">

                        <div
                            class="chart-bar ticket-bar"
                            style="height: {{ max($ticketHeight, $item['ticket'] > 0 ? 2 : 0) }}%;"
                            title="Tiket: Rp {{ number_format($item['ticket'], 0, ',', '.') }}">
                        </div>

                        <div
                            class="chart-bar land-bar"
                            style="height: {{ max($landHeight, $item['land'] > 0 ? 2 : 0) }}%;"
                            title="Sewa lahan: Rp {{ number_format($item['land'], 0, ',', '.') }}">
                        </div>

                    </div>

                    <span class="chart-label">
                        {{ $item['label'] }}
                    </span>

                </div>
            @endforeach

        </div>

    </section>

    <section class="finance-panel channel-panel">

        <h2>Distribusi Kanal Pembayaran</h2>
        <p class="panel-description">
            Berdasarkan pembayaran sewa lahan yang terverifikasi
        </p>

        @forelse($channels as $channel)
            <div class="channel-item">

                <div class="channel-info">
                    <span>{{ $channel['label'] }}</span>

                    <strong>
                        {{ $channel['percentage'] }}%
                        · Rp {{ number_format($channel['amount'], 0, ',', '.') }}
                    </strong>
                </div>

                <div class="progress-track">
                    <div
                        class="progress-value"
                        style="width: {{ $channel['percentage'] }}%;">
                    </div>
                </div>

            </div>
        @empty
            <div class="empty-channel">
                Belum ada data pembayaran terverifikasi
                dengan kanal pembayaran pada periode ini.
            </div>
        @endforelse

        <div class="panel-actions">
            <a href="{{ route('admin.transactions.index') }}"
               class="btn-primary btn-full">
                Kelola Data Transaksi <span>→</span>
            </a>
        </div>

    </section>

</div>

@endsection

@push('styles')
<style>
    .finance-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 24px;
    }

    .finance-header .page-title {
        margin-bottom: 0;
    }

    .period-filter {
        background: white;
        border: 1px solid #e7e9e3;
        border-radius: 12px;
        padding: 8px;
        min-width: 350px;
    }

    .date-range {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .date-range input {
        min-width: 0;
        width: 50%;
        padding: 9px;
        border: 1px solid #e7e9e3;
        background: #f8f9f6;
        border-radius: 7px;
        font-family: inherit;
        color: #34423b;
        font-size: 12px;
    }

    .date-range span {
        color: #7a817d;
    }

    .btn-primary {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border: none;
        background: #267e69;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        margin-top: 7px;
    }

    .btn-primary:hover {
        background: #195e4c;
    }

    .finance-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .finance-card {
        background: white;
        border: 1px solid #e7e9e3;
        border-radius: 13px;
        padding: 20px;
        min-height: 150px;
        box-shadow: 0 2px 5px rgba(20, 50, 35, .025);
    }

    .finance-card p {
        font-size: 12px;
        font-weight: 600;
        color: #64716a;
        margin-bottom: 13px;
    }

    .finance-card h2 {
        font-size: clamp(18px, 1.7vw, 25px);
        line-height: 1.35;
        letter-spacing: -.5px;
        overflow-wrap: anywhere;
        margin-bottom: 9px;
    }

    .finance-card small {
        display: block;
        font-size: 10px;
        color: #6d8879;
        line-height: 1.5;
    }

    .card-highlight {
        background: #174e3f;
        border-color: #174e3f;
        color: white;
    }

    .card-highlight p,
    .card-highlight small {
        color: #d2e9dd;
    }

    .card-pending h2 {
        color: #77521b;
    }

    .finance-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.8fr) minmax(270px, .9fr);
        gap: 22px;
        align-items: stretch;
    }

    .finance-panel {
        background: white;
        border: 1px solid #e7e9e3;
        border-radius: 13px;
        padding: 23px;
        box-shadow: 0 2px 5px rgba(20, 50, 35, .025);
    }

    .finance-panel h2 {
        font-size: 17px;
        margin-bottom: 6px;
    }

    .panel-heading p,
    .panel-description {
        font-size: 11px;
        color: #87918b;
    }

    .chart-legend {
        display: flex;
        gap: 18px;
        margin-top: 19px;
        font-size: 11px;
        font-weight: 600;
        color: #47554e;
    }

    .chart-legend span {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .legend-dot {
        display: inline-block;
        width: 11px;
        height: 11px;
        border-radius: 4px;
    }

    .ticket-dot {
        background: #174e3f;
    }

    .land-dot {
        background: #d4ad50;
    }

    .bar-chart {
        height: 220px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: 15px;
        padding: 20px 12px 0;
        margin-top: 12px;
        border-bottom: 1px solid #dfe5df;
    }

    .chart-column {
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .bar-group {
        height: calc(100% - 24px);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 5px;
        width: 100%;
    }

    .chart-bar {
        width: min(30px, 35%);
        min-height: 0;
        border-radius: 5px 5px 0 0;
        transition: height .3s ease;
    }

    .ticket-bar {
        background: #174e3f;
    }

    .land-bar {
        background: #d4ad50;
    }

    .chart-label {
        color: #7d8780;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .channel-panel {
        display: flex;
        flex-direction: column;
    }

    .channel-panel h2 {
        margin-bottom: 6px;
    }

    .channel-item {
        margin-top: 23px;
    }

    .channel-info {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .channel-info strong {
        font-size: 10px;
        color: #28614e;
        text-align: right;
    }

    .progress-track {
        height: 9px;
        background: #edf0eb;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-value {
        height: 100%;
        background: #174e3f;
        border-radius: 20px;
    }

    .channel-item:nth-of-type(2) .progress-value {
        background: #348d77;
    }

    .channel-item:nth-of-type(3) .progress-value {
        background: #d4ad50;
    }

    .empty-channel {
        margin-top: 24px;
        padding: 18px;
        border-radius: 8px;
        background: #f7f8f4;
        color: #78837b;
        font-size: 12px;
        line-height: 1.6;
    }

    .panel-actions {
        margin-top: auto;
        padding-top: 25px;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .btn-full {
        width: 100%;
        margin-top: 0;
        min-height: 40px;
    }

    @media(max-width: 1150px) {
        .finance-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .finance-content-grid {
            grid-template-columns: 1fr;
        }

        .channel-panel {
            min-height: 300px;
        }
    }

    @media(max-width: 650px) {
        .finance-header {
            flex-direction: column;
        }

        .period-filter {
            width: 100%;
            min-width: 0;
        }

        .finance-cards {
            grid-template-columns: 1fr;
        }

        .finance-card {
            min-height: 125px;
        }

        .finance-panel {
            padding: 17px;
        }

        .bar-chart {
            height: 180px;
            gap: 5px;
            padding-left: 0;
            padding-right: 0;
        }
    }
</style>
@endpush
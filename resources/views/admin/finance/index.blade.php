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
                value="{{ $startDate }}"
                required
            >

            <span>–</span>

            <input
                type="date"
                name="end_date"
                value="{{ $endDate }}"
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
            Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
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
                        {{ $item['month'] }}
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
@endpush
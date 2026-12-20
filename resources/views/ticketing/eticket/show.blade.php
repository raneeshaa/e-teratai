@extends('layouts.tenant')

@section('title', 'Detail E-Ticket')
@section('breadcrumb', 'Detail E-Ticket')

@section('content')
<div class="ticketing-page">
@php
    $booking = $eTicket->booking;
    $session = $booking?->ticketSession;
    $status = strtolower($eTicket->status ?? 'inactive');
@endphp

<div class="container ticket-container">

    <div class="ticket-card">

        <div class="ticket-header">
            <h3 class="fw-bold">E-Teratai</h3>
            <p class="text-muted mb-3">E-Ticket Kunjungan</p>

            <div class="ticket-code">
                {{ $eTicket->ticket_code }}
            </div>

            <div class="mt-3">
                <span class="status status-{{ $status }}">
                    {{ ucfirst($status) }}
                </span>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Informasi Kunjungan</h5>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="detail-label">Nama Pemesan</div>
                <div class="detail-value">
                    {{ $booking?->buyer_name ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Kode Pemesanan</div>
                <div class="detail-value">
                    {{ $booking?->order_code ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Tanggal Kunjungan</div>
                <div class="detail-value">
                    {{ $session?->visit_date?->format('d-m-Y') ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Waktu Kunjungan</div>
                <div class="detail-value">
                    @if ($session)
                        {{ substr($session->start_time, 0, 5) }}
                        -
                        {{ substr($session->end_time, 0, 5) }}
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Kategori Pengunjung</div>
                <div class="detail-value">
                    {{ $booking?->visitor_category ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Jumlah Tiket dalam Booking</div>
                <div class="detail-value">
                    {{ $booking?->quantity ?? '-' }}
                </div>
            </div>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Informasi E-Ticket</h5>

        <div class="mb-3">
            <div class="detail-label">Kode Tiket</div>
            <div class="detail-value">
                {{ $eTicket->ticket_code }}
            </div>
        </div>

        <div class="mb-3">
            <div class="detail-label">QR Token</div>
            <div class="token-box">
                {{ $eTicket->qr_token }}
            </div>
            <small class="text-muted">
                Simpan token ini dengan aman. Token digunakan untuk proses validasi tiket.
            </small>
        </div>

        <div class="mb-3">
            <div class="detail-label">Tanggal Pembayaran</div>
            <div class="detail-value">
                {{ $booking?->paid_at?->format('d-m-Y H:i') ?? '-' }}
            </div>
        </div>

        <div class="mb-3">
            <div class="detail-label">Waktu Penggunaan Tiket</div>
            <div class="detail-value">
                {{ $eTicket->used_at?->format('d-m-Y H:i') ?? 'Belum digunakan' }}
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between flex-wrap gap-2">
            <a href="{{ route('tenant.etickets.index') }}"
               class="btn btn-outline-secondary">
                Kembali ke E-Ticket
            </a>

            <button onclick="window.print()"
                    class="btn btn-success">
                Cetak E-Ticket
            </button>
        </div>

    </div>
</div>
</div>
@endsection

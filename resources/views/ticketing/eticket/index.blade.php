@extends('layouts.tenant')

@section('title', 'E-Ticket Saya')
@section('breadcrumb', 'E-Ticket Saya')

@section('content')
<div class="ticketing-page">
<div class="container ticket-container">

    <div class="mb-4">
        <h3 class="fw-bold">E-Ticket Saya</h3>
        <p class="text-muted">
            Daftar tiket kunjungan yang sudah diterbitkan setelah pembayaran berhasil.
        </p>
    </div>

    @forelse ($eTickets as $eTicket)

        @php
            $status = strtolower($eTicket->status ?? 'inactive');
            $booking = $eTicket->booking;
            $session = $booking?->ticketSession;
        @endphp

        <div class="ticket-card">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                <div>
                    <div class="detail-label">Kode E-Ticket</div>
                    <div class="ticket-code">
                        {{ $eTicket->ticket_code }}
                    </div>
                    <small class="text-muted">
                        Pemesanan: {{ $booking?->order_code ?? '-' }}
                    </small>
                </div>

                <span class="status status-{{ $status }}">
                    {{ ucfirst($status) }}
                </span>
            </div>

            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <div class="detail-label">Tanggal Kunjungan</div>
                    <div class="detail-value">
                        {{ $session?->visit_date?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="detail-label">Sesi Kunjungan</div>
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

                <div class="col-md-3 col-6">
                    <div class="detail-label">Nama Pemesan</div>
                    <div class="detail-value">
                        {{ $booking?->buyer_name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="detail-label">Tanggal Terbit</div>
                    <div class="detail-value">
                        {{ $eTicket->created_at?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="{{ route('tenant.etickets.show', $eTicket) }}"
                   class="btn btn-outline-success btn-sm">
                    Lihat Detail E-Ticket
                </a>
            </div>
        </div>

    @empty

        <div class="ticket-card text-center py-5">
            <h5 class="fw-bold">Belum Ada E-Ticket</h5>
            <p class="text-muted">
                E-ticket akan tersedia setelah pembayaran berhasil dan tiket diterbitkan.
            </p>

            <a href="{{ route('tenant.ticket-bookings.history') }}"
               class="btn btn-success">
                Lihat Riwayat Pemesanan
            </a>
        </div>

    @endforelse

    @if ($eTickets->hasPages())
        <div class="mt-4">
            {{ $eTickets->links() }}
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('tenant.ticket-bookings.history') }}"
           class="btn btn-outline-secondary">
            Kembali ke Riwayat Pemesanan
        </a>
    </div>

</div>
</div>
@endsection

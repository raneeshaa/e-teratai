@extends('layouts.tenant')

@section('title', 'Pilih Jadwal Tiket')
@section('breadcrumb', 'Pemesanan Tiket')

@section('content')
<div class="ticketing-page">
<div class="container booking-container">

    <div class="mb-4">
        <h3 class="fw-bold">Pemesanan Tiket</h3>
        <p class="text-muted">Pilih tanggal dan sesi kunjungan Anda.</p>
    </div>

    <div class="booking-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Jadwal Kunjungan</h5>
                <small class="text-muted">Pilih sesi yang masih tersedia.</small>
            </div>

            <span class="badge bg-success-subtle text-success">
                Harga Rp25.000 / tiket
            </span>
        </div>

        @forelse ($sessions as $session)
            <div class="mb-4">

                <h6 class="fw-bold mb-3">
                    {{ $session->visit_date->translatedFormat('l, d F Y') }}
                </h6>

                <div class="row g-3">
                    <div class="col-md-6 col-lg-4">
                        <div class="session-card">

                            <div class="session-time mb-2">
                                {{ substr($session->start_time, 0, 5) }}
                                -
                                {{ substr($session->end_time, 0, 5) }}
                            </div>

                            <div class="quota mb-3">
                                Sisa kuota:
                                {{ $session->availableQuota() }} tiket
                            </div>

                            @if ($session->availableQuota() > 0)
                                <a href="{{ route('tenant.ticket-bookings.create', $session) }}"
                                   class="btn btn-success w-100">
                                    Pilih Sesi
                                </a>
                            @else
                                <button class="btn btn-secondary w-100" disabled>
                                    Kuota Habis
                                </button>
                            @endif

                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="text-center py-5">
                <h6 class="text-muted">Belum ada jadwal kunjungan tersedia.</h6>
                <p class="small text-muted mb-0">
                    Silakan periksa kembali nanti.
                </p>
            </div>
        @endforelse

    </div>

    <div class="text-center mt-4">
        <small class="text-muted">
            E-Teratai Ticketing Management
        </small>
    </div>

</div>
</div>
@endsection

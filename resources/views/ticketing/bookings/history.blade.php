<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - E-Teratai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7f5;
            font-family: Arial, sans-serif;
        }

        .history-container {
            max-width: 1100px;
            margin: 45px auto;
        }

        .history-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
            margin-bottom: 20px;
        }

        .order-code {
            color: #198754;
            font-weight: 700;
        }

        .detail-label {
            color: #6c757d;
            font-size: 13px;
        }

        .detail-value {
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-paid {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-expired,
        .status-failed,
        .status-cancelled {
            background: #f8d7da;
            color: #842029;
        }
    </style>
</head>

<body>

<div class="container history-container">

    <div class="mb-4">
        <h3 class="fw-bold">Riwayat Pemesanan Tiket</h3>
        <p class="text-muted">
            Lihat daftar transaksi dan status pemesanan tiket Anda.
        </p>
    </div>

    @forelse ($bookings as $booking)

        <div class="history-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                <div>
                    <div class="detail-label mb-1">Kode Pemesanan</div>
                    <div class="order-code">
                        {{ $booking->order_code }}
                    </div>
                </div>

                @php
                    $status = strtolower($booking->payment_status);
                @endphp

                <span class="status status-{{ $status }}">
                    {{ ucfirst($status) }}
                </span>

            </div>

            <div class="row g-3">

                <div class="col-md-3 col-6">
                    <div class="detail-label">Tanggal Kunjungan</div>
                    <div class="detail-value">
                        {{ $booking->ticketSession->visit_date->format('d-m-Y') }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="detail-label">Sesi Kunjungan</div>
                    <div class="detail-value">
                        {{ substr($booking->ticketSession->start_time, 0, 5) }}
                        -
                        {{ substr($booking->ticketSession->end_time, 0, 5) }}
                    </div>
                </div>

                <div class="col-md-2 col-6">
                    <div class="detail-label">Jumlah Tiket</div>
                    <div class="detail-value">
                        {{ $booking->quantity }} tiket
                    </div>
                </div>

                <div class="col-md-2 col-6">
                    <div class="detail-label">Total Harga</div>
                    <div class="detail-value text-success">
                        Rp{{ number_format($booking->total_amount, 0, ',', '.') }}
                    </div>
                </div>

                <div class="col-md-2 col-12 d-flex align-items-end">
                    <a href="{{ route('tenant.ticket-bookings.show', $booking) }}"
                       class="btn btn-outline-success btn-sm w-100">
                        Detail Pesanan
                    </a>
                </div>

            </div>

        </div>

    @empty

        <div class="history-card text-center py-5">

            <h5 class="fw-bold">Belum Ada Pemesanan</h5>

            <p class="text-muted">
                Anda belum memiliki riwayat pemesanan tiket.
            </p>

            <a href="{{ route('tenant.ticket-bookings.index') }}"
               class="btn btn-success">
                Pesan Tiket Sekarang
            </a>

        </div>

    @endforelse

    @if ($bookings->hasPages())
        <div class="mt-4">
            {{ $bookings->links() }}
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('tenant.ticket-bookings.index') }}"
           class="btn btn-outline-secondary">
            Kembali ke Jadwal
        </a>
    </div>

</div>

</body>
</html>
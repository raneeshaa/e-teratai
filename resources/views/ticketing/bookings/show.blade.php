<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Pemesanan - E-Teratai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7f5;
            font-family: Arial, sans-serif;
        }

        .container-booking {
            max-width: 850px;
            margin: 45px auto;
        }

        .booking-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 18px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-label {
            color: #6c757d;
        }

        .total-box {
            background: #eaf5ee;
            border-radius: 12px;
            padding: 20px;
        }

        .total-price {
            font-size: 25px;
            font-weight: 700;
            color: #198754;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container container-booking">

    <div class="mb-4">
        <h3 class="fw-bold">Ringkasan Pemesanan</h3>
        <p class="text-muted">
            Periksa kembali detail pemesanan tiket Anda.
        </p>
    </div>

    <div class="booking-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Detail Pesanan</h5>
                <small class="text-muted">
                    Kode: {{ $booking->order_code }}
                </small>
            </div>

            <span class="status-pending">
                {{ ucfirst($booking->payment_status) }}
            </span>
        </div>

        <h6 class="section-title">Data Pemesan</h6>

        <div class="detail-row">
            <span class="detail-label">Nama Lengkap</span>
            <strong>{{ $booking->buyer_name }}</strong>
        </div>

        <div class="detail-row">
            <span class="detail-label">Nomor Telepon</span>
            <strong>{{ $booking->buyer_phone }}</strong>
        </div>

        <div class="detail-row">
            <span class="detail-label">Email</span>
            <strong>{{ $booking->buyer_email }}</strong>
        </div>

        <div class="detail-row">
            <span class="detail-label">Kategori</span>
            <strong>{{ $booking->visitor_category }}</strong>
        </div>

        <hr class="my-4">

        <h6 class="section-title">Jadwal Kunjungan</h6>

        <div class="detail-row">
            <span class="detail-label">Tanggal</span>
            <strong>
                {{ $booking->ticketSession->visit_date->format('d-m-Y') }}
            </strong>
        </div>

        <div class="detail-row">
            <span class="detail-label">Sesi</span>
            <strong>
                {{ substr($booking->ticketSession->start_time, 0, 5) }}
                -
                {{ substr($booking->ticketSession->end_time, 0, 5) }}
            </strong>
        </div>

        <div class="detail-row">
            <span class="detail-label">Jumlah Tiket</span>
            <strong>{{ $booking->quantity }} tiket</strong>
        </div>

        <hr class="my-4">

        <h6 class="section-title">Rincian Pembayaran</h6>

        <div class="detail-row">
            <span class="detail-label">Harga per Tiket</span>
            <strong>
                Rp{{ number_format($booking->unit_price, 0, ',', '.') }}
            </strong>
        </div>

        <div class="detail-row">
            <span class="detail-label">Jumlah Tiket</span>
            <strong>{{ $booking->quantity }}</strong>
        </div>

        <div class="total-box mt-4 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Total Pembayaran</span>
                <span class="total-price">
                    Rp{{ number_format($booking->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @if ($booking->payment_status === 'pending')
            @if ($booking->expires_at && now()->lt($booking->expires_at))
                <div class="alert alert-warning">
                    <strong>Booking berhasil dibuat.</strong>
                    <br>
                    Silakan selesaikan pembayaran sebelum:
                    {{ $booking->expires_at->format('d-m-Y H:i') }}
                </div>

                @if ($booking->snap_token)
                    <button type="button"
                            id="pay-button"
                            class="btn btn-success w-100">
                        Bayar Sekarang
                    </button>
                @else
                    <form method="POST"
                        action="{{ route('tenant.ticket-bookings.pay', $booking) }}">
                        @csrf

                        <button type="submit" class="btn btn-success w-100">
                            Lanjutkan Pembayaran
                        </button>
                    </form>
                @endif
            @else
                <div class="alert alert-secondary">
                    Masa berlaku booking telah habis.
                    Silakan hubungi pengelola untuk informasi lebih lanjut.
                </div>
            @endif

        @elseif ($booking->payment_status === 'paid')
            <div class="alert alert-success">
                <strong>Pembayaran berhasil!</strong>
                <br>
                E-Ticket Anda tersedia di bawah ini.
            </div>

        @else
            <div class="alert alert-secondary">
                Status pembayaran: {{ $booking->payment_status }}
            </div>
        @endif

        @if ($booking->payment_status === 'paid' && $booking->eTickets->isNotEmpty())
    <hr class="my-4">

    <h6 class="section-title">E-Ticket Anda</h6>

    <div class="row g-3">
        @foreach ($booking->eTickets as $index => $ticket)
            <div class="col-md-6">
                <div class="border rounded-3 p-3 text-center">
                    <h6 class="fw-bold">Tiket {{ $index + 1 }}</h6>

                    <p class="text-muted mb-2">
                        {{ $ticket->ticket_code }}
                    </p>

                    <div class="my-3">
                        {!! QrCode::format('svg')->size(180)->generate($ticket->qr_token) !!}
                    </div>

                    <span class="badge bg-success">
                        {{ ucfirst($ticket->status) }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
@endif

        <div class="d-flex justify-content-between gap-2 mt-4">
            <a href="{{ route('tenant.ticket-bookings.index') }}"
               class="btn btn-outline-secondary">
                Kembali ke Jadwal
            </a>
        </div>

    </div>

    <div class="text-center mt-4">
        <small class="text-muted">
            E-Teratai Ticketing Management
        </small>
    </div>

</div>

@if ($booking->payment_status === 'pending' && $booking->snap_token && $booking->expires_at && now()->lt($booking->expires_at))

    <script
        src="{{ config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay(@json($booking->snap_token), {
                onSuccess: function () {
                    window.location.reload();
                },
                onPending: function () {
                    window.location.reload();
                },
                onError: function () {
                    alert('Terjadi kesalahan saat memproses pembayaran.');
                },
                onClose: function () {
                    console.log('Halaman pembayaran ditutup.');
                }
            });
        });
    </script>

@endif

</body>
</html>
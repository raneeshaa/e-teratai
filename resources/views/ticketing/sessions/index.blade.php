<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jadwal Tiket - E-Teratai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7f5;
            font-family: Arial, sans-serif;
        }

        .booking-container {
            max-width: 1000px;
            margin: 45px auto;
        }

        .booking-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        }

        .session-card {
            border: 1px solid #dee5df;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
            transition: .2s;
        }

        .session-card:hover {
            border-color: #198754;
            transform: translateY(-2px);
        }

        .session-time {
            font-size: 18px;
            font-weight: 700;
            color: #198754;
        }

        .quota {
            font-size: 13px;
            color: #6c757d;
        }

        .price {
            color: #198754;
            font-weight: 700;
        }
    </style>
</head>
<body>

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

</body>
</html>
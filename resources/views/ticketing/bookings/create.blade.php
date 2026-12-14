<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesan - E-Teratai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7f5;
            font-family: Arial, sans-serif;
        }

        .booking-container {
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

        .form-label {
            font-weight: 600;
        }

        .schedule-info {
            background: #eaf5ee;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 28px;
        }
    </style>
</head>

<body>

<div class="container booking-container">

    <div class="mb-4">
        <h3 class="fw-bold">Data Pemesan</h3>
        <p class="text-muted">
            Lengkapi informasi untuk melanjutkan pemesanan tiket.
        </p>
    </div>

    <div class="booking-card">

        <div class="schedule-info">
            <h6 class="fw-bold text-success mb-3">Jadwal Kunjungan</h6>

            <p class="mb-1">
                <strong>Tanggal:</strong>
                {{ $session->visit_date->format('d-m-Y') }}
            </p>

            <p class="mb-1">
                <strong>Waktu:</strong>
                {{ substr($session->start_time, 0, 5) }}
                -
                {{ substr($session->end_time, 0, 5) }}
            </p>

            <p class="mb-0">
                <strong>Harga:</strong> Rp25.000 / tiket
            </p>
        </div>

        <form action="{{ route('tenant.ticket-bookings.store') }}" method="POST">
            @csrf

            <input
                type="hidden"
                name="ticket_session_id"
                value="{{ $session->id }}"
            >

            <h5 class="section-title">Informasi Pengunjung</h5>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>

                <input
                    type="text"
                    name="buyer_name"
                    class="form-control @error('buyer_name') is-invalid @enderror"
                    value="{{ old('buyer_name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                @error('buyer_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon</label>

                    <input
                        type="tel"
                        name="buyer_phone"
                        class="form-control @error('buyer_phone') is-invalid @enderror"
                        value="{{ old('buyer_phone') }}"
                        placeholder="08xxxxxxxxxx"
                        required
                    >

                    @error('buyer_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="buyer_email"
                        class="form-control @error('buyer_email') is-invalid @enderror"
                        value="{{ old('buyer_email') }}"
                        placeholder="nama@email.com"
                        required
                    >

                    @error('buyer_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Pengunjung</label>

                <select
                    name="visitor_category"
                    class="form-select @error('visitor_category') is-invalid @enderror"
                    required
                >
                    <option value="">Pilih kategori</option>

                    <option value="Dewasa"
                        {{ old('visitor_category') == 'Dewasa' ? 'selected' : '' }}>
                        Dewasa
                    </option>

                    <option value="Anak-anak"
                        {{ old('visitor_category') == 'Anak-anak' ? 'selected' : '' }}>
                        Anak-anak
                    </option>

                    <option value="Pelajar"
                        {{ old('visitor_category') == 'Pelajar' ? 'selected' : '' }}>
                        Pelajar
                    </option>
                </select>

                @error('visitor_category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Tiket</label>

                <input
                    type="number"
                    name="quantity"
                    class="form-control @error('quantity') is-invalid @enderror"
                    value="{{ old('quantity', 1) }}"
                    min="1"
                    max="10"
                    required
                >

                <small class="text-muted">
                    Minimal 1 dan maksimal 10 tiket.
                </small>

                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Catatan (Opsional)</label>

                <textarea
                    name="notes"
                    class="form-control"
                    rows="3"
                    placeholder="Tambahkan catatan jika diperlukan"
                >{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex justify-content-between gap-2">

                <a
                    href="{{ route('tenant.ticket-bookings.index') }}"
                    class="btn btn-outline-secondary"
                >
                    Kembali
                </a>

                <button type="submit" class="btn btn-success px-4">
                    Lanjutkan Pemesanan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>

@extends('layouts.tenant')

@section('title', 'Form Pengajuan Sewa')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Form Pengajuan Sewa</h4>
            <p class="text-muted mb-0">
                Lengkapi informasi untuk mengajukan penyewaan area.
            </p>
        </div>

        <a href="{{ route('tenant.lands.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pengajuan belum dapat diproses.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="rental-form"
        action="{{ route('tenant.rentals.store') }}"
        method="POST"
        data-daily-price="{{ $land->daily_price }}"
        data-minimum-days="{{ $land->min_duration_days }}"
    >
        @csrf

        <input type="hidden" name="land_id" value="{{ $land->id }}">

        <div class="row g-4">

            {{-- INFORMASI AREA --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">Area yang Dipilih</h5>

                        <span class="badge bg-light text-success mb-2">
                            {{ $land->code }}
                        </span>

                        <h4 class="fw-bold">{{ $land->name }}</h4>

                        <p class="text-muted">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            {{ $land->zone }}
                        </p>

                        <hr>

                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted">Luas Area</small>
                                <div class="fw-semibold">
                                    {{ number_format($land->area, 0, ',', '.') }} m²
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-muted">Dimensi</small>
                                <div class="fw-semibold">
                                    {{ $land->dimension ?? '-' }}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-muted">Daya Listrik</small>
                                <div class="fw-semibold">
                                    {{ number_format($land->power_va, 0, ',', '.') }} VA
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-muted">Minimal Sewa</small>
                                <div class="fw-semibold">
                                    {{ $land->min_duration_days }} Hari
                                </div>
                            </div>
                        </div>

                        <hr>

                        <small class="text-muted">
                            Harga Sewa per 24 Jam
                        </small>

                        <h3 class="fw-bold text-success">
                            Rp {{ number_format($land->daily_price, 0, ',', '.') }}
                        </h3>

                        <p class="text-muted small mb-0">
                            {{ $land->description }}
                        </p>

                    </div>
                </div>
            </div>

            {{-- FORM PENGAJUAN --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">Informasi Penyewaan</h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Mulai Sewa
                            </label>
                            <input
                                type="date"
                                name="start_date"
                                class="form-control"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('start_date') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Durasi Sewa
                            </label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    name="duration_days"
                                    id="duration_days"
                                    class="form-control"
                                    min="{{ $land->min_duration_days }}"
                                    value="{{ old('duration_days', $land->min_duration_days) }}"
                                    required
                                >
                                <span class="input-group-text">Hari</span>
                            </div>
                            <small class="text-muted">
                                Minimal {{ $land->min_duration_days }} hari
                                ({{ $land->min_duration_days * 24 }} jam).
                            </small>
                        </div>

                        <div class="alert alert-success">
                            <small class="text-muted">
                                Estimasi Total Biaya
                            </small>
                            <h4 class="fw-bold mb-0" id="estimated_total">
                                Rp {{ number_format($land->daily_price * $land->min_duration_days, 0, ',', '.') }}
                            </h4>
                        </div>

                        <hr>

                        <h5 class="fw-bold mb-3">
                            Informasi Penanggung Jawab
                        </h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Penanggung Jawab
                            </label>
                            <input
                                type="text"
                                name="responsible_name"
                                class="form-control"
                                value="{{ old('responsible_name', auth()->user()->name) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK</label>
                            <input
                                type="text"
                                name="nik"
                                class="form-control"
                                maxlength="16"
                                value="{{ old('nik') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Usaha / Instansi
                            </label>
                            <input
                                type="text"
                                name="business_name"
                                class="form-control"
                                value="{{ old('business_name') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kategori Usaha
                            </label>
                            <input
                                type="text"
                                name="business_category"
                                class="form-control"
                                placeholder="Contoh: Kuliner, UMKM, Komunitas"
                                value="{{ old('business_category') }}"
                                required
                            >
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Nomor Telepon
                                </label>
                                <input
                                    type="tel"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', auth()->user()->email) }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Rencana Penggunaan Area
                            </label>
                            <textarea
                                name="plan_description"
                                class="form-control"
                                rows="4"
                                placeholder="Jelaskan kegiatan yang akan dilaksanakan..."
                            >{{ old('plan_description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-paper-plane me-1"></i>
                            Kirim Pengajuan Sewa
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('rental-form');
    const durationInput = document.getElementById('duration_days');
    const totalElement = document.getElementById('estimated_total');

    const dailyPrice = Number(form.dataset.dailyPrice);
    const minimumDays = Number(form.dataset.minimumDays);

    function calculateTotal() {
        const days = parseInt(durationInput.value, 10);

        if (!Number.isInteger(days) || days < minimumDays) {
            totalElement.textContent =
                'Durasi minimal ' + minimumDays + ' hari';
            return;
        }

        const total = dailyPrice * days;

        totalElement.textContent =
            'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    durationInput.addEventListener('input', calculateTotal);
    calculateTotal();
});
</script>
@endsection

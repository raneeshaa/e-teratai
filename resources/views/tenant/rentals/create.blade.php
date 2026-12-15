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

        <a href="{{ route('tenant.rentals.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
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

    @if ($lands->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-circle me-2"></i>
            Saat ini belum ada area yang tersedia untuk disewa.
        </div>
    @else

    <form
        id="rental-form"
        action="{{ route('tenant.rentals.store') }}"
        method="POST"
    >
        @csrf

        <div class="row g-4">

            {{-- INFORMASI AREA --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-map-marked-alt text-success me-2"></i>
                            Pilihan Area Sewa
                        </h5>

                        <div class="mb-3">
                            <label for="land_id" class="form-label fw-semibold">
                                Pilih Area <span class="text-danger">*</span>
                            </label>

                            <select
                                name="land_id"
                                id="land_id"
                                class="form-select @error('land_id') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Area Sewa --</option>

                                @foreach ($lands as $availableLand)
                                    <option
                                        value="{{ $availableLand->id }}"
                                        data-code="{{ $availableLand->code }}"
                                        data-name="{{ $availableLand->name }}"
                                        data-zone="{{ $availableLand->zone }}"
                                        data-area="{{ $availableLand->area }}"
                                        data-dimension="{{ $availableLand->dimension }}"
                                        data-power="{{ $availableLand->power_va }}"
                                        data-price="{{ $availableLand->daily_price }}"
                                        data-minimum="{{ $availableLand->min_duration_days }}"
                                        data-description="{{ $availableLand->description }}"
                                        @selected(
                                            (string) old('land_id', $land?->id)
                                            === (string) $availableLand->id
                                        )
                                    >
                                        {{ $availableLand->name }}
                                        ({{ $availableLand->code }})
                                    </option>
                                @endforeach
                            </select>

                            @error('land_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div id="land-information">
                            <span class="badge bg-light text-success mb-2"
                                  id="land-code">-</span>

                            <h4 class="fw-bold" id="land-name">
                                Belum Ada Area Dipilih
                            </h4>

                            <p class="text-muted" id="land-zone">
                                Silakan pilih area yang ingin disewa.
                            </p>

                            <hr>

                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted">Luas Area</small>
                                    <div class="fw-semibold" id="land-area">-</div>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted">Dimensi</small>
                                    <div class="fw-semibold" id="land-dimension">-</div>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted">Daya Listrik</small>
                                    <div class="fw-semibold" id="land-power">-</div>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted">Minimal Sewa</small>
                                    <div class="fw-semibold" id="land-minimum">-</div>
                                </div>
                            </div>

                            <hr>

                            <small class="text-muted">
                                Harga Sewa per Hari
                            </small>

                            <h3 class="fw-bold text-success" id="land-price">
                                Rp 0
                            </h3>

                            <p class="text-muted small mb-0"
                               id="land-description">
                                Informasi area akan ditampilkan setelah area dipilih.
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- FORM PENGAJUAN --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-calendar-alt text-success me-2"></i>
                            Informasi Penyewaan
                        </h5>

                        {{-- TANGGAL --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Mulai Sewa
                            </label>

                            <input
                                type="date"
                                name="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('start_date') }}"
                                required
                            >

                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DURASI --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Durasi Sewa
                            </label>

                            <div class="input-group">
                                <input
                                    type="number"
                                    name="duration_days"
                                    id="duration_days"
                                    class="form-control @error('duration_days') is-invalid @enderror"
                                    min="1"
                                    value="{{ old('duration_days', 1) }}"
                                    required
                                >

                                <span class="input-group-text">Hari</span>

                                @error('duration_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <small class="text-muted" id="minimum-information">
                                Pilih area terlebih dahulu.
                            </small>
                        </div>

                        {{-- ESTIMASI BIAYA --}}
                        <div class="alert alert-success">
                            <small class="text-muted">
                                Estimasi Total Biaya
                            </small>

                            <h4 class="fw-bold mb-0" id="estimated_total">
                                Rp 0
                            </h4>

                            <small class="text-muted" id="calculation-information">
                                Pilih area dan durasi untuk menghitung biaya.
                            </small>
                        </div>

                        <hr>

                        {{-- PENANGGUNG JAWAB --}}
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-user text-success me-2"></i>
                            Informasi Penanggung Jawab
                        </h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Penanggung Jawab
                            </label>

                            <input
                                type="text"
                                name="responsible_name"
                                class="form-control @error('responsible_name') is-invalid @enderror"
                                value="{{ old('responsible_name', auth()->user()->name) }}"
                                maxlength="255"
                                required
                            >

                            @error('responsible_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK (16 digit)</label>

                            <input
                                type="text"
                                name="nik"
                                class="form-control @error('nik') is-invalid @enderror"
                                inputmode="numeric"
                                pattern="[0-9]{16}"
                                maxlength="16"
                                placeholder="Contoh: 3302145608920004"
                                value="{{ old('nik') }}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                required
                            >

                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- INFORMASI USAHA --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Usaha / Instansi
                            </label>

                            <input
                                type="text"
                                name="business_name"
                                class="form-control @error('business_name') is-invalid @enderror"
                                value="{{ old('business_name') }}"
                                maxlength="255"
                                required
                            >

                            @error('business_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kategori Usaha
                            </label>

                            <input
                                type="text"
                                name="business_category"
                                class="form-control @error('business_category') is-invalid @enderror"
                                placeholder="Contoh: Kuliner, UMKM, Komunitas"
                                value="{{ old('business_category') }}"
                                maxlength="255"
                                required
                            >

                            @error('business_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Nomor Telepon
                                </label>

                                <input
                                    type="tel"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', auth()->user()->phone) }}"
                                    maxlength="20"
                                    required
                                >

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', auth()->user()->email) }}"
                                    maxlength="255"
                                    required
                                >

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- RENCANA KEGIATAN --}}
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

                        <button
                            type="submit"
                            id="submit-button"
                            class="btn btn-success w-100"
                        >
                            <i class="fas fa-paper-plane me-1"></i>
                            Kirim Pengajuan Sewa
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </form>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const landSelect = document.getElementById('land_id');
    const durationInput = document.getElementById('duration_days');
    const totalElement = document.getElementById('estimated_total');
    const minimumInformation = document.getElementById('minimum-information');
    const calculationInformation = document.getElementById('calculation-information');

    if (!landSelect) return;

    const formatRupiah = (value) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    };

    function updateLandInformation() {
        const selected = landSelect.selectedOptions[0];

        if (!selected || !selected.value) {
            document.getElementById('land-code').textContent = '-';
            document.getElementById('land-name').textContent = 'Belum Ada Area Dipilih';
            document.getElementById('land-zone').textContent = 'Silakan pilih area yang ingin disewa.';
            document.getElementById('land-area').textContent = '-';
            document.getElementById('land-dimension').textContent = '-';
            document.getElementById('land-power').textContent = '-';
            document.getElementById('land-minimum').textContent = '-';
            document.getElementById('land-price').textContent = 'Rp 0';
            document.getElementById('land-description').textContent =
                'Informasi area akan ditampilkan setelah area dipilih.';

            durationInput.min = 1;
            minimumInformation.textContent = 'Pilih area terlebih dahulu.';
            calculateTotal();
            return;
        }

        const minimum = Number(selected.dataset.minimum);
        const price = Number(selected.dataset.price);

        document.getElementById('land-code').textContent = selected.dataset.code || '-';
        document.getElementById('land-name').textContent = selected.dataset.name || '-';
        document.getElementById('land-zone').textContent = selected.dataset.zone || '-';
        document.getElementById('land-area').textContent =
            Number(selected.dataset.area).toLocaleString('id-ID') + ' m²';
        document.getElementById('land-dimension').textContent =
            selected.dataset.dimension || '-';
        document.getElementById('land-power').textContent =
            Number(selected.dataset.power).toLocaleString('id-ID') + ' VA';
        document.getElementById('land-minimum').textContent = minimum + ' Hari';
        document.getElementById('land-price').textContent = formatRupiah(price);
        document.getElementById('land-description').textContent =
            selected.dataset.description || 'Tidak ada deskripsi area.';

        durationInput.min = minimum;

        const currentDuration = Number(durationInput.value);

        if (!currentDuration || currentDuration < minimum) {
            durationInput.value = minimum;
        }

        minimumInformation.textContent =
            'Minimal penyewaan ' + minimum + ' hari (' + (minimum * 24) + ' jam).';

        calculateTotal();
    }

    function calculateTotal() {
        const selected = landSelect.selectedOptions[0];

        if (!selected || !selected.value) {
            totalElement.textContent = 'Rp 0';
            calculationInformation.textContent =
                'Pilih area dan durasi untuk menghitung biaya.';
            return;
        }

        const price = Number(selected.dataset.price);
        const minimum = Number(selected.dataset.minimum);
        const days = Number(durationInput.value);

        if (!Number.isInteger(days) || days < minimum) {
            totalElement.textContent = 'Durasi minimal ' + minimum + ' hari';
            calculationInformation.textContent =
                'Silakan masukkan durasi sesuai ketentuan.';
            return;
        }

        const total = price * days;

        totalElement.textContent = formatRupiah(total);

        calculationInformation.textContent =
            formatRupiah(price) + ' × ' + days + ' hari';
    }

    landSelect.addEventListener('change', updateLandInformation);
    durationInput.addEventListener('input', calculateTotal);

    updateLandInformation();
});
</script>
@endsection
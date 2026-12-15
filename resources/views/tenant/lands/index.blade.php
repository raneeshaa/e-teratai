@extends('layouts.tenant')

@section('title', 'Daftar Lahan')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pilihan Sewa Area</h4>
            <p class="text-muted mb-0">
                Pilih area yang sesuai dengan kebutuhan kegiatan Anda.
            </p>
        </div>
    </div>

    {{-- INFORMASI --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="p-3 rounded-3"
                 style="background:#e8f4ef;color:#176b56;">
                <i class="fas fa-map-marked-alt fa-lg"></i>
            </div>

            <div>
                <small class="text-muted">Pilihan Area Sewa</small>
                <h4 class="fw-bold mb-0">{{ $lands->total() }} Area Tersedia</h4>
            </div>
        </div>
    </div>

    {{-- KATALOG DATABASE --}}
    <div class="row g-4">

        @forelse ($lands as $land)

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-3 h-100 overflow-hidden">

                    @if ($land->code === 'OUT-001')
                        <img src="{{ asset('images/lands/outdoor-lapangan-1.webp') }}"
                             alt="{{ $land->name }}"
                             class="w-100"
                             style="height:260px; object-fit:cover;">
                    @elseif ($land->code === 'IND-001')
                        <img src="{{ asset('images/lands/indoor-gedung-1.webp') }}"
                             alt="{{ $land->name }}"
                             class="w-100"
                             style="height:260px; object-fit:cover;">
                    @endif

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-light text-success">
                                {{ $land->code }}
                            </span>

                            <span class="badge bg-success">
                                {{ ucfirst($land->status) }}
                            </span>
                        </div>

                        <h5 class="fw-bold">{{ $land->name }}</h5>

                        <p class="text-muted">
                            {{ $land->description ?? $land->zone }}
                        </p>

                        <hr>

                        <h6 class="fw-bold mb-3">Spesifikasi Area</h6>

                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted">Luas</small>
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
                                    {{ $land->power_va
                                        ? number_format($land->power_va, 0, ',', '.') . ' VA'
                                        : '-' }}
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

                        <small class="text-muted">Harga Sewa / Hari</small>

                        <h4 class="fw-bold text-success mb-3">
                            Rp {{ number_format($land->daily_price, 0, ',', '.') }}
                        </h4>

                        <a href="{{ route('tenant.lands.show', $land->id) }}"
                           class="btn btn-outline-success w-100 mb-2">
                            Lihat Detail Lahan
                        </a>

                        @if ($land->status === 'tersedia')
                            <a href="{{ route('tenant.rentals.create', ['land_id' => $land->id]) }}"
                               class="btn btn-success w-100">
                                Ajukan Sewa {{ $land->name }}
                                <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        @else
                            <button class="btn btn-secondary w-100" disabled>
                                Lahan Tidak Tersedia
                            </button>
                        @endif

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada lahan yang tersedia untuk disewa.
                </div>
            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $lands->links() }}
    </div>

</div>
@endsection

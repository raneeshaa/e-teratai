
@extends('layouts.tenant')

@section('title', 'Detail Lahan')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Lahan</h4>
            <p class="text-muted mb-0">Informasi lengkap lahan yang akan disewa.</p>
        </div>

        <a href="{{ route('tenant.lands.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div class="row g-4">

        {{-- Informasi utama --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-light text-success mb-2">
                                {{ $land->code }}
                            </span>

                            <h3 class="fw-bold">{{ $land->name }}</h3>

                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                Zona {{ $land->zone }}
                            </p>
                        </div>

                        <span class="badge bg-success">
                            {{ ucfirst($land->status) }}
                        </span>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Informasi Lahan</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted">Luas Lahan</small>
                            <div class="fw-semibold">{{ $land->area }} m²</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Dimensi</small>
                            <div class="fw-semibold">{{ $land->dimension ?? '-' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Daya Listrik</small>
                            <div class="fw-semibold">
                                {{ $land->power_va ? number_format($land->power_va, 0, ',', '.') . ' VA' : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Minimal Durasi Sewa</small>
                            <div class="fw-semibold">
                                {{ $land->min_duration_months }} Bulan
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-2">Deskripsi</h6>

                    <p class="text-muted mb-0">
                        {{ $land->description ?? 'Belum ada deskripsi lahan.' }}
                    </p>

                </div>
            </div>
        </div>

        {{-- Harga dan pengajuan --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">Informasi Harga Sewa</h6>

                    <small class="text-muted">Harga per Bulan</small>

                    <h3 class="fw-bold text-success mb-3">
                        Rp {{ number_format($land->monthly_price, 0, ',', '.') }}
                    </h3>

                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-1"></i>
                        Lahan ini tersedia untuk diajukan penyewaannya.
                    </div>

                    <a href="{{ route('tenant.rentals.create', ['land_id' => $land->id]) }}"
                       class="btn btn-success w-100">
                        <i class="fas fa-file-signature me-1"></i>
                        Ajukan Sewa Lahan Ini
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection

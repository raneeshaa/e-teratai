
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

        <a href="{{ route('tenant.rentals.create') }}"
           class="btn btn-success">
            <i class="fas fa-plus me-1"></i>
            Ajukan Sewa
        </a>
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
                <h4 class="fw-bold mb-0">2 Jenis Area</h4>
            </div>
        </div>
    </div>

    {{-- KARTU LAYANAN --}}
    <div class="row g-4">

        {{-- OUTDOOR --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 overflow-hidden">

                <img src="{{ asset('images/lands/outdoor-lapangan-1.webp') }}"
                     alt="Area Sewa Outdoor"
                     class="w-100"
                     style="height:260px; object-fit:cover;">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-light text-success">
                            AREA OUTDOOR
                        </span>

                        <span class="badge bg-success">
                            Tersedia
                        </span>
                    </div>

                    <h5 class="fw-bold">Sewa Lahan Outdoor</h5>

                    <p class="text-muted">
                        Area lapangan terbuka di kawasan Menara Teratai
                        yang dapat digunakan untuk kegiatan bazar,
                        pameran, festival, dan acara lainnya.
                    </p>

                    <hr>

                    <h6 class="fw-bold mb-3">Spesifikasi Area</h6>

                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted">Estimasi Luas</small>
                            <div class="fw-semibold">500 m²</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Estimasi Dimensi</small>
                            <div class="fw-semibold">20 × 25 m</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Daya Listrik</small>
                            <div class="fw-semibold">5.500 VA</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Minimal Sewa</small>
                            <div class="fw-semibold">24 Jam</div>
                        </div>
                    </div>

                    <hr>

                    <small class="text-muted">Estimasi Harga Sewa / 24 Jam</small>

                    <h4 class="fw-bold text-success mb-3">
                        Rp 1.000.000
                    </h4>

                    <a href="{{ route('tenant.rentals.create') }}"
                       class="btn btn-success w-100">
                        Ajukan Sewa Outdoor
                        <i class="fas fa-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>
        </div>

        {{-- INDOOR --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 overflow-hidden">

                <img src="{{ asset('images/lands/indoor-gedung-1.webp') }}"
                     alt="Gedung Serbaguna"
                     class="w-100"
                     style="height:260px; object-fit:cover;">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-light text-success">
                            AREA INDOOR
                        </span>

                        <span class="badge bg-success">
                            Tersedia
                        </span>
                    </div>

                    <h5 class="fw-bold">Gedung Serbaguna</h5>

                    <p class="text-muted">
                        Gedung serbaguna di kawasan Menara Teratai
                        untuk kegiatan pertemuan, acara komunitas,
                        seminar, dan kegiatan lainnya.
                    </p>

                    <hr>

                    <h6 class="fw-bold mb-3">Spesifikasi Area</h6>

                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted">Estimasi Luas</small>
                            <div class="fw-semibold">200 m²</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Estimasi Dimensi</small>
                            <div class="fw-semibold">10 × 20 m</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Daya Listrik</small>
                            <div class="fw-semibold">5.500 VA</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Minimal Sewa</small>
                            <div class="fw-semibold">24 Jam</div>
                        </div>
                    </div>

                    <hr>

                    <small class="text-muted">Estimasi Harga Sewa / 24 Jam</small>

                    <h4 class="fw-bold text-success mb-3">
                        Rp 3.000.000
                    </h4>

                    <a href="{{ route('tenant.rentals.create') }}"
                       class="btn btn-success w-100">
                        Ajukan Sewa Gedung
                        <i class="fas fa-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection

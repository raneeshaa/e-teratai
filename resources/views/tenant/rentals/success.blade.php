
@extends('layouts.tenant')

@section('title', 'Pengajuan Berhasil')

@section('content')
<div class="container-fluid py-4">

    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">

            <div class="mb-4">
                <i class="fas fa-check-circle text-success"
                   style="font-size: 80px;"></i>
            </div>

            <h3 class="fw-bold mb-2">Pengajuan Berhasil Dikirim!</h3>

            <p class="text-muted mb-4">
                Pengajuan sewa lahan Anda telah berhasil dikirim.
                Silakan tunggu proses verifikasi oleh pengelola E-Teratai.
            </p>

            <div class="bg-light rounded p-4 mb-4 text-start">
                <h5 class="fw-bold mb-3">Informasi Pengajuan</h5>

                <div class="row mb-3">
                    <div class="col-md-5 text-muted">Nomor Registrasi</div>
                    <div class="col-md-7 fw-semibold">
                        {{ $rental->registration_number }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-5 text-muted">Nama Lahan</div>
                    <div class="col-md-7 fw-semibold">
                        {{ $rental->land->name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-5 text-muted">Nama Usaha</div>
                    <div class="col-md-7 fw-semibold">
                        {{ $rental->business_name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-5 text-muted">Tanggal Pengajuan</div>
                    <div class="col-md-7 fw-semibold">
                        {{ $rental->submitted_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-5 text-muted">Status</div>
                    <div class="col-md-7">
                        <span class="badge bg-warning text-dark">
                            Menunggu Verifikasi
                        </span>
                    </div>
                </div>
            </div>

            <div class="alert alert-info text-start">
                <i class="fas fa-info-circle me-2"></i>
                Pengajuan Anda sedang menunggu pemeriksaan pengelola.
                Pantau perkembangan pengajuan melalui menu Status Pengajuan.
            </div>

            <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
                <a href="{{ route('tenant.rentals.show', $rental) }}"
                   class="btn btn-outline-success">
                    Lihat Detail Pengajuan
                </a>

                <a href="{{ route('tenant.rentals.index') }}"
                   class="btn btn-success">
                    Lihat Semua Pengajuan
                </a>
            </div>

        </div>
    </div>

</div>
@endsection

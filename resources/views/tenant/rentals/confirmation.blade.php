@extends('layouts.tenant')

@section('title', 'Konfirmasi Pengajuan')
@section('breadcrumb', 'Konfirmasi Pengajuan')

@section('content')
<div class="container-fluid py-3">
    <div class="tenant-page-heading mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Konfirmasi Pengajuan Sewa</h1>
            <p class="text-muted mb-0">Periksa kembali data dan dokumen sebelum mengirim pengajuan.</p>
        </div>
        <a href="{{ route('tenant.rentals.review', $rental) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="alert alert-info">
                <i class="fas fa-circle-info me-2"></i>
                Pastikan informasi berikut sudah benar. Setelah dikirim, pengajuan akan masuk ke proses verifikasi.
            </div>

            <h2 class="h6 fw-bold mb-3">Informasi Pengajuan</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Nomor Registrasi</div>
                    <strong>{{ $rental->registration_number ?? '-' }}</strong>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Area yang Dipilih</div>
                    <strong>{{ $rental->land?->name ?? '-' }}</strong>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Nama Penanggung Jawab</div>
                    <strong>{{ $rental->responsible_name }}</strong>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Nama Usaha</div>
                    <strong>{{ $rental->business_name }}</strong>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Mulai</div>
                    <strong>{{ $rental->start_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Durasi</div>
                    <strong>{{ $rental->duration_months ? $rental->duration_months.' bulan' : ($rental->duration_days.' hari') }}</strong>
                </div>
            </div>

            <hr class="my-4">
            <h2 class="h6 fw-bold mb-3">Dokumen Terunggah</h2>
            <ul class="list-group list-group-flush mb-4">
                @foreach($rental->documents as $document)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span>{{ strtoupper($document->type) }}</span>
                        <span class="badge text-bg-success"><i class="fas fa-check me-1"></i> Terunggah</span>
                    </li>
                @endforeach
            </ul>

            <form action="{{ route('tenant.rentals.submit', $rental) }}" method="POST"
                  onsubmit="return confirm('Kirim pengajuan sewa ini sekarang?')">
                @csrf
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('tenant.rentals.documents', $rental) }}" class="btn btn-light border">
                        Periksa Dokumen
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

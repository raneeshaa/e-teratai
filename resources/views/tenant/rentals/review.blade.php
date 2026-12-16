@extends('layouts.tenant')

@section('title', 'Tinjauan Pengajuan Sewa')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tinjauan Pengajuan Sewa</h4>
            <p class="text-muted mb-0">Periksa kembali data dan dokumen sebelum melanjutkan.</p>
        </div>
        <a href="{{ route('tenant.rentals.index') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">Tahap 3 dari 5</span>
                <span class="text-muted">Tinjauan Pengajuan</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar" style="width: 60%"></div>
            </div>
        </div>
    </div>

    @php
        $documentTypes = [
            'ktp' => 'Kartu Tanda Penduduk (KTP)',
            'npwp' => 'Nomor Pokok Wajib Pajak (NPWP)',
            'proposal' => 'Proposal Penggunaan Lahan',
            'nib' => 'Nomor Induk Berusaha (NIB)',
        ];

        $uploadedTypes = $rental->documents->pluck('type')->all();
        $allDocumentsUploaded = collect(array_keys($documentTypes))
            ->every(fn ($type) => in_array($type, $uploadedTypes));
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Informasi Registrasi</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Registrasi</small>
                    <div class="fw-semibold">{{ $rental->registration_number }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Status Pengajuan</small>
                    <div><span class="badge bg-secondary">Draft</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Informasi Lahan dan Penyewaan</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Lahan</small>
                    <div class="fw-semibold">{{ $rental->land->name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Kode Lahan</small>
                    <div class="fw-semibold">{{ $rental->land->code }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Mulai</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d-m-Y') }}
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Durasi Sewa</small>
                    <div class="fw-semibold">{{ $rental->duration_days }} Hari</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Harga per Hari</small>
                    <div class="fw-semibold">
                        Rp {{ number_format($rental->land->daily_price, 0, ',', '.') }}
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Estimasi Total</small>
                    <div class="fw-bold text-success">
                        Rp {{ number_format($rental->estimated_total, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Informasi Penanggung Jawab</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Penanggung Jawab</small>
                    <div class="fw-semibold">{{ $rental->responsible_name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">NIK</small>
                    <div class="fw-semibold">{{ $rental->nik }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Usaha / Instansi</small>
                    <div class="fw-semibold">{{ $rental->business_name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Kategori Usaha</small>
                    <div class="fw-semibold">{{ $rental->business_category }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Telepon</small>
                    <div class="fw-semibold">{{ $rental->phone }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Email</small>
                    <div class="fw-semibold">{{ $rental->email }}</div>
                </div>
            </div>

            <hr>

            <small class="text-muted">Rencana Penggunaan Lahan</small>
            <p class="mb-0">{{ $rental->plan_description ?: '-' }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Kelengkapan Dokumen</h5>

            @foreach ($documentTypes as $type => $label)
                @php
                    $document = $rental->documents->firstWhere('type', $type);
                @endphp

                <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                    <div>
                        <div class="fw-semibold">{{ $label }}</div>
                        <small class="text-muted">
                            {{ $document?->original_name ?? 'Belum diunggah' }}
                        </small>
                    </div>

                    @if ($document)
                        <span class="badge bg-success">Lengkap</span>
                    @else
                        <span class="badge bg-danger">Belum diunggah</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if (!$allDocumentsUploaded)
        <div class="alert alert-warning">
            <strong>Dokumen belum lengkap.</strong>
            Lengkapi seluruh dokumen sebelum melanjutkan ke tahap konfirmasi.
        </div>
    @endif

        
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <a href="{{ route('tenant.rentals.documents', $rental) }}"
        class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali ke Upload Dokumen
        </a>

        @if ($allDocumentsUploaded)
            <form action="{{ route('tenant.rentals.submit', $rental) }}"
                method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin mengirim pengajuan sewa ini?')">
                @csrf

                <button type="submit" class="btn btn-success">
                    Kirim Pengajuan
                    <i class="fas fa-paper-plane ms-1"></i>
                </button>
            </form>
        @else
            <a href="{{ route('tenant.rentals.documents', $rental) }}"
            class="btn btn-secondary">
                Lengkapi Dokumen
            </a>
        @endif
    </div>


</div>
@endsection


@extends('layouts.tenant')

@section('title', 'Detail Pengajuan Sewa')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Pengajuan Sewa</h4>
            <p class="text-muted mb-0">
                Informasi lengkap pengajuan penyewaan area Anda.
            </p>
        </div>

        <a href="{{ route('tenant.rentals.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali ke Riwayat
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        {{-- INFORMASI PENGAJUAN --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <small class="text-muted">Nomor Registrasi</small>
                            <h5 class="fw-bold mb-0">
                                {{ $rental->registration_number }}
                            </h5>
                        </div>

                        @php
                            $statusClass = match($rental->status) {
                                'disetujui' => 'bg-success',
                                'ditolak' => 'bg-danger',
                                'perlu_perbaikan' => 'bg-warning text-dark',
                                'menunggu_verifikasi' => 'bg-info text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp

                        <span class="badge {{ $statusClass }}">
                            {{ $rental->status_label }}
                        </span>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Informasi Area</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted">Nama Area</small>
                            <div class="fw-semibold">
                                {{ $rental->land?->name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Kode Area</small>
                            <div class="fw-semibold">
                                {{ $rental->land?->code ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Zona</small>
                            <div class="fw-semibold">
                                {{ $rental->land?->zone ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Luas Area</small>
                            <div class="fw-semibold">
                                {{ $rental->land?->area ?? '-' }} m²
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Informasi Penyewaan</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Mulai</small>
                            <div class="fw-semibold">
                                {{ $rental->start_date?->format('d F Y') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Durasi Sewa</small>
                            <div class="fw-semibold">
                                {{ $rental->duration_days }} Hari
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Harga per 24 Jam</small>
                            <div class="fw-semibold">
                                Rp {{ number_format($rental->land?->daily_price ?? 0, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Estimasi Total</small>
                            <div class="fw-bold text-success">
                                Rp {{ number_format($rental->estimated_total, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Rencana Penggunaan Area</h6>

                    <p class="text-muted mb-0">
                        {{ $rental->plan_description ?: 'Tidak ada keterangan.' }}
                    </p>

                </div>
            </div>
        </div>

        {{-- INFORMASI PENANGGUNG JAWAB --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">
                        Informasi Penanggung Jawab
                    </h6>

                    <div class="mb-3">
                        <small class="text-muted">Nama Penanggung Jawab</small>
                        <div class="fw-semibold">
                            {{ $rental->responsible_name }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">NIK</small>
                        <div class="fw-semibold">
                            {{ $rental->nik }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Nama Usaha / Instansi</small>
                        <div class="fw-semibold">
                            {{ $rental->business_name }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Kategori Usaha</small>
                        <div class="fw-semibold">
                            {{ $rental->business_category }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Nomor Telepon</small>
                        <div class="fw-semibold">
                            {{ $rental->phone }}
                        </div>
                    </div>

                    <div>
                        <small class="text-muted">Email</small>
                        <div class="fw-semibold">
                            {{ $rental->email }}
                        </div>
                    </div>

                </div>
            </div>


            {{-- DOKUMEN PERSYARATAN --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">Dokumen Persyaratan</h6>

                    @php
                        $documentTypes = [
                            'ktp' => 'Kartu Tanda Penduduk (KTP)',
                            'npwp' => 'Nomor Pokok Wajib Pajak (NPWP)',
                            'proposal' => 'Proposal Penggunaan Lahan',
                            'nib' => 'Nomor Induk Berusaha (NIB)',
                        ];
                    @endphp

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
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Belum tersedia</span>
                            @endif
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- CATATAN ADMIN --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">
                        Catatan Verifikasi
                    </h6>

                    @if($rental->manager_note)
                        <p class="text-muted mb-0">
                            {{ $rental->manager_note }}
                        </p>
                    @else
                        <p class="text-muted mb-0">
                            Belum ada catatan dari pengelola.
                        </p>
                    @endif

                    <hr>

                    <small class="text-muted">
                        Tanggal Pengajuan
                    </small>

                    <div class="fw-semibold">
                        {{ $rental->submitted_at?->format('d F Y, H:i') ?? '-' }}
                    </div>

                </div>
            </div>
        </div>

    </div>


{{-- TIMELINE PENGAJUAN --}}
<div class="card border-0 shadow-sm rounded-3 mt-4">
    <div class="card-body p-4">

        <h6 class="fw-bold mb-4">Riwayat Proses Pengajuan</h6>

        @forelse ($rental->statusHistories as $history)
            @php
                $statusInfo = match ($history->new_status) {
                    'draft' => [
                        'label' => 'Pengajuan dibuat',
                        'icon' => 'fa-file-circle-plus',
                        'color' => 'secondary',
                    ],
                    'menunggu_verifikasi' => [
                        'label' => 'Pengajuan berhasil dikirim',
                        'icon' => 'fa-paper-plane',
                        'color' => 'info',
                    ],
                    'perlu_perbaikan' => [
                        'label' => 'Pengajuan perlu diperbaiki',
                        'icon' => 'fa-pen-to-square',
                        'color' => 'warning',
                    ],
                    'disetujui' => [
                        'label' => 'Pengajuan disetujui',
                        'icon' => 'fa-circle-check',
                        'color' => 'success',
                    ],
                    'ditolak' => [
                        'label' => 'Pengajuan ditolak',
                        'icon' => 'fa-circle-xmark',
                        'color' => 'danger',
                    ],
                    default => [
                        'label' => ucfirst(str_replace('_', ' ', $history->new_status)),
                        'icon' => 'fa-clock',
                        'color' => 'secondary',
                    ],
                };
            @endphp

            <div class="d-flex gap-3 mb-4">
                <div class="pt-1">
                    <i class="fas {{ $statusInfo['icon'] }} text-{{ $statusInfo['color'] }} fa-lg"></i>
                </div>

                <div>
                    <div class="fw-semibold">
                        {{ $statusInfo['label'] }}
                    </div>

                    <small class="text-muted">
                        {{ $history->created_at?->format('d F Y, H:i') ?? '-' }}
                    </small>

                    @if ($history->note)
                        <p class="text-muted mb-1 mt-1">
                            {{ $history->note }}
                        </p>
                    @endif

                    <small class="text-muted">
                        Diubah oleh:
                        {{ $history->changedBy?->name ?? 'Sistem' }}
                    </small>
                </div>
            </div>
        @empty
            <p class="text-muted mb-0">
                Belum ada riwayat perubahan status.
            </p>
        @endforelse

    </div>
</div>
</div>
@endsection

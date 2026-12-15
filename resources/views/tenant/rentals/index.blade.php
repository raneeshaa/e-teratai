
@extends('layouts.tenant')

@section('title', 'Riwayat Penyewaan')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Penyewaan</h4>
            <p class="text-muted mb-0">
                Pantau seluruh pengajuan penyewaan area Anda.
            </p>
        </div>

        <a href="{{ route('tenant.lands.index') }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i> Ajukan Sewa
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3 py-3">No. Registrasi</th>
                            <th>Area</th>
                            <th>Tanggal Mulai</th>
                            <th>Durasi</th>
                            <th>Total Estimasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rentals as $rental)
                            <tr>
                                <td class="px-3 fw-semibold">
                                    {{ $rental->registration_number }}
                                </td>

                                <td>
                                    {{ $rental->land?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $rental->start_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $rental->duration_days }} Hari
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format($rental->estimated_total, 0, ',', '.') }}
                                </td>

                                <td>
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
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('tenant.rentals.show', $rental->id) }}"
                                       class="btn btn-sm btn-outline-success">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-3"></i>
                                    <p class="mb-0">
                                        Belum ada riwayat pengajuan sewa.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        @if($rentals->hasPages())
            <div class="card-footer bg-white">
                {{ $rentals->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

@extends('layouts.admin')

@section('title', 'Pengajuan Sewa')

@section('breadcrumb')
    <span>Manajemen Pengajuan</span>
    <span>/</span>
    <span>Data Pengajuan Sewa</span>
@endsection

@section('content')
<div class="rental-index">

    {{-- HEADER --}}
    <div class="rental-heading">
        <div>
            <h1>Pengajuan Sewa</h1>
            <p>Kelola dan periksa pengajuan penyewaan area dari tenant.</p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success mb-0">
            {{ session('success') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="rental-summary">

        <div class="summary-card">
            <small>Total Pengajuan</small>
            <strong>{{ $rentals->total() }}</strong>
        </div>

        <div class="summary-card">
            <small>Menunggu Verifikasi</small>
            <strong style="color:#b7791f">
                {{ $rentals->getCollection()->where('status', 'menunggu_verifikasi')->count() }}
            </strong>
        </div>

        <div class="summary-card">
            <small>Sudah Diproses</small>
            <strong style="color:#16834b">
                {{ $rentals->getCollection()->whereIn('status', ['disetujui', 'ditolak'])->count() }}
            </strong>
        </div>

    </div>

    {{-- TABEL PENGAJUAN --}}
    <div class="rental-table-card">

        <div class="rental-table-header">
            <h2>Daftar Pengajuan Penyewaan</h2>
        </div>

        <div class="rental-table-wrapper">
            <table class="rental-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Registrasi</th>
                        <th>Pemohon</th>
                        <th>Nama Usaha</th>
                        <th>Area</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rentals as $rental)

                        @php
                            $statusClass = match($rental->status) {
                                'menunggu_verifikasi' => 'status-pending',
                                'disetujui' => 'status-approved',
                                'perlu_perbaikan' => 'status-revision',
                                'ditolak' => 'status-rejected',
                                default => 'status-pending',
                            };
                        @endphp

                        <tr>
                            <td>{{ $rentals->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="registration-number">
                                    {{ $rental->registration_number }}
                                </span>
                            </td>

                            <td>
                                <span class="applicant-name">
                                    {{ $rental->responsible_name }}
                                </span>
                            </td>

                            <td>
                                <span class="business-name">
                                    {{ $rental->business_name }}
                                </span>
                            </td>

                            <td>
                                {{ $rental->land?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $rental->submitted_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <span class="rental-status {{ $statusClass }}">
                                    {{ $rental->status_label }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.rentals.show', $rental->id) }}"
                                   class="rental-detail-button">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="rental-empty">
                                Belum ada pengajuan penyewaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rental-pagination">
            {{ $rentals->links() }}
        </div>

    </div>

</div>
@endsection


@extends('layouts.admin')

@section('title', 'Pengajuan Sewa')

@section('breadcrumb')
    <span>Manajemen Pengajuan</span>
    <span>/</span>
    <span>Data Pengajuan Sewa</span>
@endsection

@section('content')

<style>
    .rental-index {
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #26352f;
    }

    .rental-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .rental-heading h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 700;
        color: #26352f;
    }

    .rental-heading p {
        margin: 0;
        color: #7b8580;
        font-size: 14px;
    }

    .rental-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        padding: 20px;
        background: #fff;
        border: 1px solid #e9ece8;
        border-radius: 12px;
    }

    .summary-card small {
        display: block;
        color: #77817b;
        margin-bottom: 9px;
        font-size: 13px;
    }

    .summary-card strong {
        display: block;
        color: #174e3f;
        font-size: 27px;
        font-weight: 700;
    }

    .rental-table-card {
        background: #fff;
        border: 1px solid #e8ebe7;
        border-radius: 12px;
        overflow: hidden;
    }

    .rental-table-header {
        padding: 22px 24px;
        border-bottom: 1px solid #e9ece8;
    }

    .rental-table-header h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #26352f;
    }

    .rental-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .rental-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .rental-table th {
        padding: 15px 18px;
        background: #f7f9f6;
        color: #68746d;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        white-space: nowrap;
    }

    .rental-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #edf0ed;
        font-size: 13px;
        color: #35433c;
        vertical-align: middle;
    }

    .rental-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rental-table tbody tr:hover {
        background: #fafcf9;
    }

    .registration-number {
        color: #174e3f;
        font-weight: 700;
        white-space: nowrap;
    }

    .applicant-name {
        font-weight: 600;
        color: #26352f;
    }

    .business-name {
        color: #68746d;
    }

    .rental-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff2dc;
        color: #99600c;
    }

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-revision {
        background: #fef3c7;
        color: #92400e;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .rental-detail-button {
        display: inline-block;
        padding: 7px 13px;
        border: 1px solid #174e3f;
        border-radius: 6px;
        color: #174e3f;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .rental-detail-button:hover {
        background: #174e3f;
        color: #fff;
    }

    .rental-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #8b9690 !important;
    }

    .rental-pagination {
        padding: 18px 24px;
        border-top: 1px solid #edf0ed;
    }

    @media(max-width: 900px) {
        .rental-summary {
            grid-template-columns: 1fr;
        }
    }
</style>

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


@extends('layouts.tenant')

@section('title', 'Dashboard')

@push('styles')
<style>
    :root {
        --green-dark: #124c3e;
        --green-main: #176b56;
        --green-light: #e9f3ef;
        --text-dark: #263832;
        --text-muted: #84918c;
        --border: #e8ece9;
    }

    body {
        background: #f5f7f6;
        color: var(--text-dark);
        font-family: Arial, sans-serif;
        font-size: 13px;
    }

    .tenant-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: 235px;
        background: var(--green-dark);
        color: white;
        padding: 22px 15px;
        display: flex;
        flex-direction: column;
        z-index: 1000;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 8px 28px;
    }

    .brand-icon {
        background: #d9a94d;
        color: #fff;
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        font-size: 17px;
    }

    .brand strong {
        display: block;
        font-size: 15px;
    }

    .brand small {
        color: #c2d6cf;
        font-size: 9px;
    }

    .menu-label {
        color: #a9c4ba;
        font-size: 9px;
        font-weight: bold;
        margin: 19px 9px 8px;
        letter-spacing: .5px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #d5e4de;
        text-decoration: none;
        padding: 10px 11px;
        border-radius: 6px;
        margin-bottom: 3px;
        font-size: 12px;
    }

    .sidebar-link:hover,
    .sidebar-link.active {
        background: #287b65;
        color: white;
    }

    .sidebar-link i {
        width: 15px;
        text-align: center;
    }

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid #38695b;
        padding-top: 15px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 13px;
    }

    .user-avatar {
        background: #d9a94d;
        color: white;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        font-weight: bold;
    }

    .user-info small {
        display: block;
        color: #c2d6cf;
    }

    .logout-link {
        width: 100%;
        border: 1px solid #477b6c;
        background: transparent;
        color: white;
        border-radius: 5px;
        padding: 8px;
        text-align: left;
    }

    .main-content {
        margin-left: 235px;
        padding: 25px 30px;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        color: var(--text-muted);
    }

    .topbar-user {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--text-dark);
        font-weight: 600;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .page-heading h4 {
        font-size: 21px;
        font-weight: 700;
        margin: 0;
    }

    .btn-green {
        background: var(--green-main);
        color: white;
        border: 0;
    }

    .btn-green:hover {
        background: var(--green-dark);
        color: white;
    }

    .stat-card,
    .service-card,
    .activity-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(20, 60, 45, .035);
    }

    .stat-card {
        padding: 18px;
        height: 100%;
    }

    .stat-label {
        color: var(--text-muted);
        font-size: 11px;
        margin-bottom: 7px;
    }

    .stat-value {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .stat-note {
        font-size: 10px;
        color: var(--text-muted);
    }

    .stat-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: var(--green-light);
        color: var(--green-main);
    }

    .service-card {
        overflow: hidden;
        height: 100%;
    }

    .service-image {
        height: 145px;
        background: linear-gradient(135deg, #dce9df, #a7c6b4);
        display: grid;
        place-items: center;
        color: var(--green-dark);
        font-size: 36px;
    }

    .service-body {
        padding: 16px;
    }

    .service-category {
        color: var(--text-muted);
        font-size: 10px;
        margin-bottom: 7px;
    }

    .service-body h5 {
        font-size: 15px;
        font-weight: 700;
    }

    .service-description {
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
        min-height: 52px;
    }

    .service-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        border-top: 1px solid var(--border);
        padding-top: 13px;
        margin-top: 12px;
        font-size: 11px;
    }

    .activity-card {
        padding: 19px;
        margin-top: 24px;
    }

    .activity-card h5 {
        font-size: 15px;
        font-weight: 700;
    }

    .table {
        font-size: 11px;
        vertical-align: middle;
    }

    .table thead th {
        background: #f7f8f7;
        color: #77847e;
        font-weight: 600;
        border-bottom: 1px solid var(--border);
        padding: 13px 10px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 13px 10px;
        border-color: var(--border);
    }

    .status-badge {
        display: inline-block;
        background: #e8f4eb;
        color: #287a46;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: 10px;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff4df;
        color: #a66b13;
    }

    @media (max-width: 900px) {
        .tenant-sidebar {
            width: 70px;
            padding: 18px 8px;
        }

        .brand {
            justify-content: center;
            padding: 0 0 25px;
        }

        .brand > div:last-child,
        .menu-label,
        .sidebar-link span,
        .sidebar-bottom .user-info > div,
        .logout-text {
            display: none;
        }

        .sidebar-link {
            justify-content: center;
        }

        .main-content {
            margin-left: 70px;
            padding: 20px 15px;
        }
    }

    @media (max-width: 576px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .topbar {
            margin-bottom: 20px;
        }
    }
</style>
@endpush

@section('content')
<aside class="tenant-sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-landmark"></i>
        </div>
        <div>
            <strong>E-Teratai</strong>
            <small>Sistem Manajemen Menara &amp; Sewa Lahan</small>
        </div>
    </div>

    <a href="{{ route('tenant.dashboard') }}" class="sidebar-link active">
        <i class="fas fa-th-large"></i><span>Dashboard</span>
    </a>

    <div class="menu-label">LAYANAN MENARA</div>

    <a href="#" class="sidebar-link">
        <i class="fas fa-circle-info"></i><span>Informasi Menara</span>
    </a>
    <a href="{{ route('tenant.ticket-bookings.index') }}" class="sidebar-link">
        <i class="fas fa-ticket-alt"></i><span>Pemesanan Tiket</span>
    </a>
    <a href="{{ route('tenant.etickets.index') }}" class="sidebar-link">
        <i class="fas fa-qrcode"></i><span>E-Ticket Saya</span>
    </a>

    <div class="menu-label">SEWA LAHAN</div>

    <a href="{{ route('tenant.lands.index') }}" class="sidebar-link">
        <i class="fas fa-map"></i><span>Daftar Lahan</span>
    </a>
    <a href="{{ route('tenant.rentals.create') }}" class="sidebar-link">
        <i class="fas fa-file-signature"></i><span>Pengajuan Sewa</span>
    </a>
    <a href="{{ route('tenant.rentals.index') }}" class="sidebar-link">
        <i class="fas fa-clipboard-list"></i><span>Status Pengajuan</span>
    </a>

  <a href="{{ route('tenant.ticket-bookings.history') }}" class="sidebar-link">
    <i class="fas fa-clock-rotate-left"></i>
    <span>Riwayat Aktivitas</span>
    </a>
    <a href="{{ route('tenant.profile.index') }}" class="sidebar-link">
    <i class="fas fa-user"></i><span>Profil Saya</span>
</a>

    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
            </div>
            <div>
                <strong>{{ auth()->user()->name ?? 'Tenant' }}</strong>
                <small>Penyewa</small>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                <span class="logout-text">Logout</span>
            </button>
        </form>
    </div>
</aside>

<main class="main-content">
    <div class="topbar">
        <div>Portal Penyewa &nbsp; &gt; &nbsp; Dashboard</div>
        <div class="topbar-user">
            <i class="far fa-bell"></i>
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
            </div>
            {{ auth()->user()->name ?? 'Tenant' }}
        </div>
    </div>

    <div class="page-heading">
        <h4>Selamat Datang, {{ auth()->user()->name ?? 'Tenant' }}</h4>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('tenant.rentals.create') }}" class="btn btn-green btn-sm">
                <i class="fas fa-file-circle-plus me-1"></i> Ajukan Sewa Lahan
            </a>
            <a href="{{ route('tenant.ticket-bookings.index') }}">
    Pesan Tiket Menara
</a>
        </div>
    </div>

    {{-- Ringkasan statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">E-Ticket Aktif</div>
                        <div class="stat-value">
                            {{ $summary['active_tickets'] }} Tiket
                        </div>
                        @if($summary['nearest_visit'])
                        <div class="stat-note">
                            Kunjungan terdekat:
                            {{ $summary['nearest_visit']->booking->ticketSession->visit_date->translatedFormat('d M Y') }},
                            {{ substr($summary['nearest_visit']->booking->ticketSession->start_time, 0, 5) }} WIB
                        </div>
                        @else
                        <div class="stat-note">
                            Belum ada jadwal kunjungan mendatang
                        </div>
                        @endif
                    </div>
                    <div class="stat-icon"><i class="fas fa-qrcode"></i></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Pengajuan Sewa Lahan</div>
                        <div class="stat-value">
                            {{ $summary['pending_applications'] }} Pengajuan
                        </div>

                        @if($summary['latest_rental'])
                        <div class="stat-note">
                            Status terakhir: {{ $summary['latest_rental']->status_label }}
                        </div>
                        @else
                        <div class="stat-note">
                            Belum ada pengajuan sewa
                        </div>
                        @endif
                    </div>
                    <div class="stat-icon" style="background:#fff1e5;color:#bd7836">
                        <i class="fas fa-file-lines"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Total Pembayaran Selesai</div>
                        <div class="stat-value">
                              Rp {{ number_format($summary['completed_payments'], 0, ',', '.') }}
                        </div>
                        <div class="stat-note">
                             Total pembayaran terverifikasi
                        </div>
                    </div>
                    <div class="stat-icon" style="background:#e4f6ed;color:#21965d">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


{{-- Kartu layanan --}}
<div class="row g-3">

    {{-- Kartu Tiket Menara --}}
    <div class="col-lg-6">
        <div class="service-card">
            <div class="service-image">
                <i class="fas fa-tower-observation"></i>
            </div>

            <div class="service-body">
                <div class="service-category">Layanan Wisata</div>

                <h5>Tiket Naik Menara Teratai</h5>

                <p class="service-description">
                    Nikmati panorama kota dan taman teratai dari dek observasi.
                    Pilih tanggal, sesi waktu kunjungan, dan terima E-Ticket QR secara langsung.
                </p>

                <div class="service-footer">
                    <span></span>

                    <a href="{{ route('tenant.ticket-bookings.index') }}"
                       class="btn btn-dark btn-sm">
                        Pilih Jadwal
                        <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Sewa Lahan --}}
    <div class="col-lg-6">
        <div class="service-card">
            <div class="service-image">
                <i class="fas fa-store"></i>
            </div>

            <div class="service-body">
                <div class="service-category">Layanan Komersial</div>

                <h5>Pengajuan Sewa Lahan Kawasan</h5>

                <p class="service-description">
                    Telusuri kavling lahan tersedia untuk gerai UMKM, stan acara,
                    atau mitra komersial. Lengkapi formulir dan unggah dokumen persyaratan.
                </p>

                <div class="service-footer">
                    <strong>Luas 36 m² – 150 m²</strong>

                    <a href="{{ route('tenant.lands.index') }}"
                       class="btn btn-dark btn-sm">
                        Lihat Daftar Lahan
                        <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

    {{-- Aktivitas terbaru --}}
    <div class="activity-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Aktivitas &amp; Status Terbaru</h5>
            <a href="{{ route('tenant.ticket-bookings.history') }}"
   class="text-success text-decoration-none fw-semibold">
    Lihat Riwayat
</a>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nomor Referensi</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

<tbody>
    @forelse($recentActivities as $activity)
        <tr>
            <td>{{ $activity['reference'] }}</td>
            <td>{{ $activity['service'] }}</td>
            <td>
                {{ $activity['date']?->translatedFormat('d M Y') ?? '-' }}
            </td>
            <td>
                @if(in_array($activity['status'], ['Aktif', 'Disetujui']))
                    <span class="status-badge">
                        {{ $activity['status'] }}
                    </span>
                @else
                    <span class="status-badge status-pending">
                        {{ $activity['status'] }}
                    </span>
                @endif
            </td>
            <td class="text-end">
                @if($activity['type'] === 'ticket')
                    <a href="{{ route('tenant.etickets.index') }}" class="text-dark">
                        Buka E-Ticket
                    </a>
                @else
                    <a href="{{ route('tenant.rentals.index') }}" class="text-dark">
                        Lihat Status
                    </a>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-muted py-4">
                Belum ada aktivitas.
            </td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
</main>
@endsection
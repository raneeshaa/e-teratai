@extends('layouts.tenant')

@section('title', 'Dashboard')

@section('breadcrumb', 'Dashboard')

@section('content')

    {{-- =========================================
        DASHBOARD HEADER
    ========================================== --}}
    <section class="tenant-page-heading">
        <div>
            <h1>Selamat Datang, {{ auth()->user()->name ?? 'Tenant' }}</h1>
            <p>
                Kelola aktivitas kunjungan menara dan pengajuan sewa lahan Anda.
            </p>
        </div>

        <div class="tenant-page-actions">
            <a href="{{ route('tenant.rentals.create') }}"
               class="tenant-button tenant-button-primary">
                <i class="fas fa-file-circle-plus"></i>
                Ajukan Sewa Lahan
            </a>

            <a href="{{ route('tenant.ticket-bookings.index') }}"
               class="tenant-button tenant-button-outline">
                <i class="fas fa-ticket-alt"></i>
                Pesan Tiket Menara
            </a>
        </div>
    </section>


    {{-- =========================================
        RINGKASAN STATISTIK
    ========================================== --}}
    <section class="tenant-stats-grid">

        {{-- E-TICKET AKTIF --}}
        <article class="tenant-stat-card">
            <div class="tenant-stat-content">
                <div class="tenant-stat-label">
                    E-Ticket Aktif
                </div>

                <div class="tenant-stat-value">
                    {{ $summary['active_tickets'] }} Tiket
                </div>

                @if($summary['nearest_visit'])
                    <div class="tenant-stat-note">
                        Kunjungan terdekat:
                        {{ $summary['nearest_visit']->booking?->ticketSession?->visit_date?->translatedFormat('d M Y') ?? '-' }},
                        {{ substr($summary['nearest_visit']->booking?->ticketSession?->start_time ?? '', 0, 5) }}
                        WIB
                    </div>
                @else
                    <div class="tenant-stat-note">
                        Belum ada jadwal kunjungan mendatang
                    </div>
                @endif
            </div>

            <div class="tenant-stat-icon tenant-stat-icon-green">
                <i class="fas fa-qrcode"></i>
            </div>
        </article>


        {{-- PENGAJUAN SEWA --}}
        <article class="tenant-stat-card">
            <div class="tenant-stat-content">
                <div class="tenant-stat-label">
                    Pengajuan Sewa Lahan
                </div>

                <div class="tenant-stat-value">
                    {{ $summary['pending_applications'] }} Pengajuan
                </div>

                @if($summary['latest_rental'])
                    <div class="tenant-stat-note">
                        Status terakhir:
                        {{ $summary['latest_rental']->status_label }}
                    </div>
                @else
                    <div class="tenant-stat-note">
                        Belum ada pengajuan sewa
                    </div>
                @endif
            </div>

            <div class="tenant-stat-icon tenant-stat-icon-orange">
                <i class="fas fa-file-lines"></i>
            </div>
        </article>


        {{-- TOTAL PEMBAYARAN --}}
        <article class="tenant-stat-card">
            <div class="tenant-stat-content">
                <div class="tenant-stat-label">
                    Total Pembayaran Selesai
                </div>

                <div class="tenant-stat-value">
                    Rp {{ number_format($summary['completed_payments'], 0, ',', '.') }}
                </div>

                <div class="tenant-stat-note">
                    Total pembayaran terverifikasi
                </div>
            </div>

            <div class="tenant-stat-icon tenant-stat-icon-emerald">
                <i class="fas fa-wallet"></i>
            </div>
        </article>

    </section>


    {{-- =========================================
        KARTU LAYANAN
    ========================================== --}}
    <section class="tenant-service-grid">

        {{-- LAYANAN TIKET MENARA --}}
        <article class="tenant-service-card">

            <div class="tenant-service-image tenant-service-image-tower">
                <img src="{{ asset('images/Menara.jpeg') }}"
                    alt="Menara Teratai dengan dek observasi berbentuk kelopak bunga">
                <span class="tenant-image-caption">
                    <i class="fas fa-camera"></i> Menara Teratai
                </span>
            </div>
            <div class="tenant-service-body">

                <div class="tenant-service-category">
                    LAYANAN WISATA
                </div>

                <h2>
                    Tiket Naik Menara Teratai
                </h2>

                <p class="tenant-service-description">
                    Nikmati panorama kota dan taman teratai dari dek observasi.
                    Pilih tanggal, sesi waktu kunjungan, dan terima E-Ticket QR
                    secara langsung.
                </p>

                <div class="tenant-service-footer">
                    <span></span>

                    <a href="{{ route('tenant.ticket-bookings.index') }}"
                       class="tenant-service-link">
                        Pilih Jadwal
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </article>


        {{-- LAYANAN SEWA LAHAN --}}
        <article class="tenant-service-card">

           <div class="tenant-service-image">
                <img src="{{ asset('images/lands/indoor-gedung-2.webp') }}"
                    alt="Gedung kawasan Menara Teratai">
                <span class="tenant-image-caption">
                    <i class="fas fa-building"></i> Gedung Kawasan
                </span>
            </div>

            <div class="tenant-service-body">

                <div class="tenant-service-category">
                    LAYANAN KOMERSIAL
                </div>

                <h2>
                    Pengajuan Sewa Lahan Kawasan
                </h2>

                <p class="tenant-service-description">
                    Telusuri kavling lahan tersedia untuk gerai UMKM, stan acara,
                    atau mitra komersial. Lengkapi formulir dan unggah dokumen
                    persyaratan.
                </p>

                <div class="tenant-service-footer">
                    <strong>
                        Luas 36 m² – 150 m²
                    </strong>

                    <a href="{{ route('tenant.lands.index') }}"
                       class="tenant-service-link">
                        Lihat Daftar Lahan
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </article>

    </section>


    {{-- =========================================
        AKTIVITAS DAN STATUS TERBARU
    ========================================== --}}
    <section class="tenant-activity-card">

        <div class="tenant-section-heading">
            <div>
                <h2>Aktivitas &amp; Status Terbaru</h2>
                <p>Ringkasan aktivitas layanan yang pernah Anda lakukan.</p>
            </div>

            <a href="{{ route('tenant.ticket-bookings.history') }}">
                Lihat Riwayat
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>


        <div class="table-responsive">
            <table class="tenant-activity-table">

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
                            <td class="tenant-reference">
                                {{ $activity['reference'] }}
                            </td>

                            <td>
                                {{ $activity['service'] }}
                            </td>

                            <td>
                                {{ $activity['date']?->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td>
                                @if(in_array($activity['status'], ['Aktif', 'Disetujui']))
                                    <span class="tenant-status-badge tenant-status-success">
                                        {{ $activity['status'] }}
                                    </span>
                                @else
                                    <span class="tenant-status-badge tenant-status-pending">
                                        {{ $activity['status'] }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                @if($activity['type'] === 'ticket')
                                    <a href="{{ route('tenant.etickets.index') }}"
                                       class="tenant-table-action">
                                        Buka E-Ticket
                                    </a>
                                @else
                                    <a href="{{ route('tenant.rentals.index') }}"
                                       class="tenant-table-action">
                                        Lihat Status
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="tenant-empty-state">
                                <i class="far fa-folder-open"></i>
                                <span>Belum ada aktivitas.</span>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

@endsection
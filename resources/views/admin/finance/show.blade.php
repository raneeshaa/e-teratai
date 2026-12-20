@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('breadcrumb')
    <span>Manajemen Keuangan</span>
    <span>/</span>
    <span>Detail Pembayaran</span>
@endsection

@section('content')
@php
    $status = strtolower($finance->status ?? 'pending');

    $statusColors = [
        'pending' => '#d69e16',
        'verified' => '#16834b',
        'rejected' => '#dc3545',
    ];

    $paymentType = match ($finance->payment_type) {
        'dp' => 'Uang Muka (DP)',
        'pelunasan' => 'Pelunasan',
        default => ucfirst($finance->payment_type ?? '-'),
    };
@endphp
<div class="finance-detail-page">

    <div class="page-heading">
        <div>
            <h1>Detail Pembayaran</h1>
            <p>Informasi lengkap pembayaran transaksi penyewaan E-Teratai.</p>
        </div>

        <a href="{{ route('admin.finance.index') }}" class="back-button">
            ← Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-validation">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="detail-card">
        <h2>Informasi Pembayaran</h2>

        <div class="detail-grid">

            <div class="detail-row">
                <span class="detail-label">ID Pembayaran</span>
                <span class="detail-value">{{ $finance->id }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Kode Transaksi</span>
                <span class="detail-value">
                    {{ $finance->transaction?->transaction_code ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Nama Penyewa</span>
                <span class="detail-value">
                    {{ $finance->transaction?->tenant?->name ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Email Penyewa</span>
                <span class="detail-value">
                    {{ $finance->transaction?->tenant?->email ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Jenis Pembayaran</span>
                <span class="detail-value">{{ $paymentType }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Jumlah Pembayaran</span>
                <span class="detail-value">
                    Rp {{ number_format((float) $finance->amount, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Metode Pembayaran</span>
                <span class="detail-value">
                    {{ $finance->payment_method ?? 'Belum ditentukan' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Pembayaran</span>
                <span class="detail-value">
                    {{ $finance->payment_date?->format('d-m-Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status Pembayaran</span>
                <span class="detail-value">
                    <span class="status-badge"
                          style="background: {{ $statusColors[$status] ?? '#6b7280' }}">
                        {{ ucfirst($status) }}
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Data Dibuat</span>
                <span class="detail-value">
                    {{ $finance->created_at?->format('d-m-Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Bukti Pembayaran</span>
                <span class="detail-value">
                    @if ($finance->proof_path)
                        <a
                            href="{{ asset('storage/' . $finance->proof_path) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="proof-link"
                        >
                            Lihat Bukti Pembayaran ↗
                        </a>
                    @else
                        Belum ada bukti pembayaran
                    @endif
                </span>
            </div>

        </div>

        @if ($finance->notes)
            <div class="notes-box">
                <h3>Catatan Pembayaran</h3>
                <p>{{ $finance->notes }}</p>
            </div>
        @endif

    </div>

    {{-- AKSI ADMIN --}}
    <div class="detail-card">

        <h2>Proses Pembayaran</h2>

        @if ($status === 'pending')

            <p style="color:#777;font-size:13px;margin-bottom:18px;">
                Pembayaran ini masih menunggu pemeriksaan dan keputusan admin.
            </p>

            <div class="action-buttons">

                <form
                    action="{{ route('admin.finance.verify', $finance->id) }}"
                    method="POST"
                    class="action-form"
                    onsubmit="return confirm('Yakin ingin memverifikasi pembayaran ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="action-button verify-button">
                        Verifikasi Pembayaran
                    </button>
                </form>

            </div>

            <form
                action="{{ route('admin.finance.reject', $finance->id) }}"
                method="POST"
                class="reject-form"
                onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
            >
                @csrf
                @method('PATCH')

                <label for="notes">
                    Alasan Penolakan
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="3"
                    maxlength="1000"
                    placeholder="Tuliskan alasan penolakan pembayaran..."
                    required
                >{{ old('notes') }}</textarea>

                <button type="submit"
                        class="action-button reject-button">
                    Tolak Pembayaran
                </button>
            </form>

        @else

            <div class="processed-info">
                Pembayaran ini sudah diproses dengan status
                <strong>{{ ucfirst($status) }}</strong>.

                Tidak ada tindakan lanjutan yang tersedia.
            </div>

        @endif

    </div>

</div>
@endsection
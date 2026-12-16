
@extends('layouts.tenant')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('tenant.payments.index') }}"
           class="text-decoration-none">
            &larr; Kembali ke Riwayat Pembayaran
        </a>
        <h2 class="fw-bold mt-3">Detail Pembayaran</h2>
        <p class="text-muted mb-0">
            Informasi pembayaran dan hasil verifikasi Admin.
        </p>
    </div>

    @if($payment->status === 'verified')
        <div class="alert alert-success">
            Pembayaran telah diverifikasi oleh Admin.
        </div>
    @elseif($payment->status === 'rejected')
        <div class="alert alert-danger">
            Pembayaran ditolak. Periksa catatan Admin sebelum mengajukan ulang.
        </div>
    @else
        <div class="alert alert-warning">
            Pembayaran sedang menunggu pemeriksaan Admin.
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informasi Pembayaran</h5>

                    <table class="table table-borderless align-middle">
                        <tr>
                            <th width="40%">Kode Transaksi</th>
                            <td>{{ $payment->transaction?->transaction_code ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Registrasi</th>
                            <td>{{ $payment->transaction?->rental?->registration_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Pembayaran</th>
                            <td>{{ $payment->payment_type === 'dp' ? 'DP (30%)' : 'Pelunasan' }}</td>
                        </tr>
                        <tr>
                            <th>Nominal</th>
                            <td class="fw-bold text-success">
                                Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>{{ $payment->payment_method ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <td>{{ $payment->created_at?->format('d F Y, H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($payment->status === 'verified')
                                    <span class="badge bg-success">Terverifikasi</span>
                                @elseif($payment->status === 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Catatan Admin</th>
                            <td>{{ $payment->notes ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Bukti Pembayaran</h5>

                    @if($payment->proof_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payment->proof_path) }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payment->proof_path) }}"
                                alt="Bukti pembayaran"
                                class="img-fluid rounded border">
                        </a>
                        <p class="small text-muted mt-2 mb-0">
                            Klik gambar untuk melihat ukuran penuh.
                        </p>
                    @else
                        <p class="text-muted mb-0">Bukti pembayaran tidak tersedia.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($payment->status === 'rejected' && $payment->transaction?->rental)
        <div class="mt-4">
            <a href="{{ route('tenant.payments.create', $payment->transaction->rental->id) }}"
               class="btn btn-success">
                Ajukan Ulang Pembayaran
            </a>
        </div>
    @endif
</div>
@endsection

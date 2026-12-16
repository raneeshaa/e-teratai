
@extends('layouts.tenant')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold">Riwayat Pembayaran</h2>
        <p class="text-muted">
            Pantau seluruh pengajuan pembayaran penyewaan lahan Anda.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3 py-3">No.</th>
                            <th>Kode Transaksi</th>
                            <th>Jenis Pembayaran</th>
                            <th>Nominal</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td class="px-3">
                                    {{ $payments->firstItem() + $loop->index }}
                                </td>
                                <td>
                                    <strong>
                                        {{ $payment->transaction?->transaction_code ?? '-' }}
                                    </strong>
                                    <div class="small text-muted">
                                        {{ $payment->transaction?->rental?->registration_number ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    {{ $payment->payment_type === 'dp' ? 'DP' : 'Pelunasan' }}
                                </td>
                                <td class="fw-semibold">
                                    Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    {{ $payment->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td>
                                    @if($payment->status === 'verified')
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @elseif($payment->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('tenant.payments.show', $payment->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    Belum ada riwayat pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($payments->hasPages())
            <div class="card-footer bg-white">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

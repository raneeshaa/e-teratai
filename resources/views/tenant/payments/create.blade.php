@extends('layouts.tenant')

@section('title', 'Pengajuan Pembayaran')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('tenant.rentals.show', $rental->id) }}"
           class="text-decoration-none">
            &larr; Kembali ke Detail Penyewaan
        </a>
        <h2 class="fw-bold mt-3">Pengajuan Pembayaran</h2>
        <p class="text-muted">Kirim bukti pembayaran untuk penyewaan lahan Anda.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Pembayaran gagal dikirim.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Tagihan</h5>

                    <div class="mb-3">
                        <small class="text-muted d-block">Kode Transaksi</small>
                        <strong>{{ $transaction->transaction_code }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Nomor Registrasi</small>
                        <strong>{{ $rental->registration_number }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Area / Lahan</small>
                        <strong>{{ $rental->land?->name ?? '-' }}</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Biaya Sewa</span>
                        <strong>Rp{{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>DP yang ditetapkan (30%)</span>
                        <span>Rp{{ number_format((float) $transaction->dp_amount, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Pembayaran terverifikasi</span>
                        <span>Rp{{ number_format($verifiedAmount, 0, ',', '.') }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Tagihan Saat Ini</span>
                        <strong class="text-success fs-4">
                            Rp{{ number_format($paymentAmount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="mt-3">
                        <span class="badge bg-primary">
                            {{ $paymentType === 'dp' ? 'Pembayaran DP' : 'Pelunasan' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Form Pembayaran</h5>

                    <form action="{{ route('tenant.payments.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <input type="hidden"
                               name="rental_id"
                               value="{{ $rental->id }}">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jenis Pembayaran
                            </label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $paymentType === 'dp' ? 'DP (30%)' : 'Pelunasan' }}"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nominal Pembayaran
                            </label>
                            <input type="text"
                                   class="form-control"
                                   value="Rp{{ number_format($paymentAmount, 0, ',', '.') }}"
                                   readonly>
                            <small class="text-muted">
                                Nominal dihitung otomatis oleh sistem.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label fw-semibold">
                                Metode Pembayaran
                            </label>
                            <input type="text"
                                   name="payment_method"
                                   id="payment_method"
                                   class="form-control @error('payment_method') is-invalid @enderror"
                                   value="{{ old('payment_method') }}"
                                   placeholder="Contoh: Transfer Bank BRI"
                                   maxlength="50"
                                   required>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="proof" class="form-label fw-semibold">
                                Bukti Pembayaran
                            </label>
                            <input type="file"
                                   name="proof"
                                   id="proof"
                                   class="form-control @error('proof') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png"
                                   required>
                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                            @error('proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-warning">
                            Setelah dikirim, bukti pembayaran akan diperiksa oleh Admin.
                            Pembayaran belum dianggap terverifikasi sebelum disetujui.
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('tenant.payments.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                Kirim Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('transaction.rental')
            ->whereHas('transaction', function ($query) {
                $query->where('tenant_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('tenant.payments.index', compact('payments'));
    }

    public function create(Rental $rental)
    {
        abort_unless($rental->user_id === Auth::id(), 403);
        abort_unless($rental->status === 'disetujui', 403);

        $transaction = $rental->transaction;

        if (!$transaction) {
        return redirect()
            ->route('tenant.rentals.show', $rental->id)
            ->with('error', 'Transaksi penyewaan belum tersedia. Silakan hubungi Admin.');
        }

        $verifiedAmount = (float) $transaction->payments()
            ->where('status', 'verified')
            ->sum('amount');

        $pendingPayment = $transaction->payments()
            ->where('status', 'pending')
            ->exists();

        if ($pendingPayment) {
            return redirect()
                ->route('tenant.payments.index')
                ->with('error', 'Pembayaran sedang menunggu verifikasi admin.');
        }

        if ($verifiedAmount <= 0) {
            $paymentType = 'dp';
            $paymentAmount = (float) $transaction->dp_amount;
        } else {
            $paymentAmount = max(
                0,
                (float) $transaction->total_amount - $verifiedAmount
            );

            $paymentType = 'pelunasan';
        }

        if ($paymentAmount <= 0) {
            return redirect()
                ->route('tenant.payments.index')
                ->with('success', 'Seluruh pembayaran transaksi sudah lunas.');
        }

        return view('tenant.payments.create', compact(
            'rental',
            'transaction',
            'paymentType',
            'paymentAmount',
            'verifiedAmount'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rental_id' => ['required', 'integer', 'exists:rentals,id'],
            'payment_method' => ['required', 'string', 'max:50'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = null;

        try {
            DB::transaction(function () use ($validated, $request, &$path) {
                $rental = Rental::whereKey($validated['rental_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless($rental->user_id === Auth::id(), 403);
                abort_unless($rental->status === 'disetujui', 403);

                $transaction = Transaction::where('rental_id', $rental->id)
                    ->lockForUpdate()
                    ->first();

                if (!$transaction) {
                    throw ValidationException::withMessages([
                        'rental_id' => 'Transaksi penyewaan belum tersedia.',
                    ]);
                }
                if ($transaction->status === 'completed') {
                    throw ValidationException::withMessages([
                        'proof' => 'Transaksi sudah lunas. Tidak dapat mengajukan pembayaran lagi.',
                    ]);
                }

                $pendingExists = $transaction->payments()
                    ->where('status', 'pending')
                    ->exists();

                if ($pendingExists) {
                    throw ValidationException::withMessages([
                        'proof' => 'Masih ada pembayaran yang menunggu verifikasi.',
                    ]);
                }

                $verifiedAmount = (float) $transaction->payments()
                    ->where('status', 'verified')
                    ->sum('amount');

                $totalAmount = (float) $transaction->total_amount;
                $dpAmount = (float) $transaction->dp_amount;

                if ($verifiedAmount < 0 || $verifiedAmount > $totalAmount) {
                    throw ValidationException::withMessages([
                        'proof' => 'Data pembayaran transaksi tidak valid.',
                    ]);
                }

                if ($verifiedAmount == 0) {
                    $paymentType = 'dp';
                    $amount = $dpAmount;

                    if ($amount <= 0 || $amount > $totalAmount) {
                        throw ValidationException::withMessages([
                            'proof' => 'Nominal DP transaksi tidak valid.',
                        ]);
                    }
                } else {
                    $paymentType = 'pelunasan';
                    $amount = $totalAmount - $verifiedAmount;
                }

                if ($amount <= 0) {
                    throw ValidationException::withMessages([
                        'proof' => 'Transaksi sudah lunas.',
                    ]);
                }

                if ($amount <= 0) {
                    throw ValidationException::withMessages([
                        'proof' => 'Transaksi sudah lunas.',
                    ]);
                }

                $path = $request->file('proof')
                    ->store('payment-proofs', 'public');

                $transaction->payments()->create([
                    'payment_type' => $paymentType,
                    'amount' => $amount,
                    'payment_method' => $validated['payment_method'],
                    'payment_date' => null,
                    'proof_path' => $path,
                    'status' => 'pending',
                ]);
            });
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('tenant.payments.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');
    }

    public function show(Payment $payment)
    {
        $payment->load('transaction.rental');

        abort_unless(
            $payment->transaction &&
            $payment->transaction->tenant_id === Auth::id(),
            403
        );

        return view('tenant.payments.show', compact('payment'));
    }
}

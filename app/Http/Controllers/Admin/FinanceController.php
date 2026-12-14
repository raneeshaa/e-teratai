<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FinanceController extends Controller
{
    /**
     * Menampilkan ringkasan dan riwayat keuangan.
     */
    public function index(): View
    {
        $summary = [
            'total_income' => Payment::where('status', 'verified')
                ->sum('amount'),

            'total_transactions' => Transaction::count(),

            'pending_payments' => Payment::where('status', 'pending')
                ->count(),

            // Belum tersedia modul pencatatan pengeluaran.
            'total_expenses' => 0,
        ];

        $finances = Payment::with('transaction.tenant')
            ->latest()
            ->paginate(10);

        return view('admin.finance.index', [
            'summary' => $summary,
            'finances' => $finances,
        ]);
    }

    /**
     * Menampilkan detail pembayaran.
     */
    public function show(string $id): View
    {
        $finance = Payment::with('transaction.tenant')
            ->findOrFail($id);

        return view('admin.finance.show', [
            'finance' => $finance,
        ]);
    }

    /**
     * Memverifikasi pembayaran.
     */
    public function verify(string $id): RedirectResponse
    {
        DB::transaction(function () use ($id) {
            $payment = Payment::with('transaction')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($payment->status !== 'pending') {
                throw new \RuntimeException(
                    'Pembayaran ini sudah pernah diproses.'
                );
            }

            $transaction = Transaction::whereKey($payment->transaction_id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment->update([
                'status' => 'verified',
            ]);

            $verifiedTotal = $transaction->payments()
                ->where('status', 'verified')
                ->sum('amount');

            if ($verifiedTotal >= (float) $transaction->total_amount) {
                $transaction->update([
                    'status' => 'completed',
                ]);
            } elseif ($verifiedTotal > 0) {
                $transaction->update([
                    'status' => 'approved',
                ]);
            }
        });

        return redirect()
            ->route('admin.finance.show', $id)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Menolak pembayaran.
     */
    public function reject(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'pending') {
                throw new \RuntimeException(
                    'Pembayaran ini sudah pernah diproses.'
                );
            }

            $payment->update([
                'status' => 'rejected',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.finance.show', $id)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
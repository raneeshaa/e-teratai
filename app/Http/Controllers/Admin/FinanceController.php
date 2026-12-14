<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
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
}

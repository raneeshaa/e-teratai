<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan transaksi dan keuangan.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        // Query transaksi berdasarkan periode.
        $transactionQuery = Transaction::with('tenant');

        if ($startDate) {
            $transactionQuery->whereDate(
                'created_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $transactionQuery->whereDate(
                'created_at',
                '<=',
                $endDate
            );
        }

        // Query pembayaran berdasarkan periode.
        $paymentQuery = Payment::with('transaction.tenant');

        if ($startDate) {
            $paymentQuery->whereDate(
                'created_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $paymentQuery->whereDate(
                'created_at',
                '<=',
                $endDate
            );
        }

        // Ringkasan transaksi.
        $totalTransactions = (clone $transactionQuery)->count();

        $pendingTransactions = (clone $transactionQuery)
            ->where('status', 'pending')
            ->count();

        $completedTransactions = (clone $transactionQuery)
            ->where('status', 'completed')
            ->count();

        // Ringkasan pembayaran.
        $totalPayments = (clone $paymentQuery)->count();

        $verifiedPayments = (clone $paymentQuery)
            ->where('status', 'verified');

        $totalIncome = (clone $verifiedPayments)
            ->sum('amount');

        $pendingPayments = (clone $paymentQuery)
            ->where('status', 'pending')
            ->count();

        $rejectedPayments = (clone $paymentQuery)
            ->where('status', 'rejected')
            ->count();

        $summary = [
            'total_transactions' => $totalTransactions,
            'pending_transactions' => $pendingTransactions,
            'completed_transactions' => $completedTransactions,
            'total_payments' => $totalPayments,
            'total_income' => $totalIncome,
            'pending_payments' => $pendingPayments,
            'rejected_payments' => $rejectedPayments,
        ];

        // Daftar transaksi.
        $transactions = $transactionQuery
            ->latest()
            ->paginate(10, ['*'], 'transaction_page')
            ->withQueryString();

        // Daftar pembayaran.
        $payments = $paymentQuery
            ->latest()
            ->paginate(10, ['*'], 'payment_page')
            ->withQueryString();

        return view('admin.reports.index', compact(
            'summary',
            'transactions',
            'payments',
            'startDate',
            'endDate'
        ));
    }
}
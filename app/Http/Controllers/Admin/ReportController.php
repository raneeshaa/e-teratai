<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\TicketBooking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->endOfMonth()->toDateString();

        $transactionQuery = Transaction::with(['tenant', 'payments'])
            ->whereBetween(DB::raw('DATE(created_at)'), [
                $startDate,
                $endDate,
            ]);

        $paymentQuery = Payment::with(['transaction.tenant'])
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$startDate, $endDate]
            );

        $ticketBookingQuery = TicketBooking::with(['user', 'ticketSession'])
            ->whereBetween(
                DB::raw('DATE(COALESCE(paid_at, created_at))'),
                [$startDate, $endDate]
            );

        // Ringkasan transaksi
        $totalTransactions = (clone $transactionQuery)->count();

        $pendingTransactions = (clone $transactionQuery)
            ->where('status', 'pending')
            ->count();

        $completedTransactions = (clone $transactionQuery)
            ->where('status', 'completed')
            ->count();

        // Ringkasan pembayaran penyewaan
        $totalPayments = (clone $paymentQuery)->count();

        $verifiedPayments = (clone $paymentQuery)
            ->where('status', 'verified');

        $totalLandIncome = (float) (clone $verifiedPayments)
            ->sum('amount');

        $pendingPayments = (clone $paymentQuery)
            ->where('status', 'pending')
            ->count();

        $rejectedPayments = (clone $paymentQuery)
            ->where('status', 'rejected')
            ->count();

        // Ringkasan booking tiket
        $paidTicketBookings = (clone $ticketBookingQuery)
            ->where('payment_status', 'paid');

        $totalTicketBookings = (clone $ticketBookingQuery)->count();

        $paidTicketCount = (clone $paidTicketBookings)->count();

        $pendingTicketCount = (clone $ticketBookingQuery)
            ->where('payment_status', 'pending')
            ->count();

        $totalTicketIncome = (float) (clone $paidTicketBookings)
            ->sum('total_amount');

        // Total pendapatan
        $totalIncome = $totalLandIncome + $totalTicketIncome;

        $summary = [
            'total_transactions' => $totalTransactions,
            'pending_transactions' => $pendingTransactions,
            'completed_transactions' => $completedTransactions,
            'total_payments' => $totalPayments,
            'total_income' => $totalIncome,
            'total_land_income' => $totalLandIncome,
            'total_ticket_income' => $totalTicketIncome,
            'pending_payments' => $pendingPayments,
            'rejected_payments' => $rejectedPayments,
            'total_ticket_bookings' => $totalTicketBookings,
            'paid_ticket_bookings' => $paidTicketCount,
            'pending_ticket_bookings' => $pendingTicketCount,
        ];

        // Data tabel laporan
        $transactions = $transactionQuery
            ->latest()
            ->paginate(10, ['*'], 'transaction_page')
            ->withQueryString();

        $payments = $paymentQuery
            ->latest()
            ->paginate(10, ['*'], 'payment_page')
            ->withQueryString();

        $ticketBookings = $ticketBookingQuery
            ->latest()
            ->paginate(10, ['*'], 'ticket_page')
            ->withQueryString();

        // Rekap berdasarkan layanan
        $serviceRecap = [
            [
                'name' => 'Penyewaan Lahan',
                'transactions' => (clone $verifiedPayments)->count(),
                'revenue' => $totalLandIncome,
            ],
            [
                'name' => 'Tiket Tower',
                'transactions' => $paidTicketCount,
                'revenue' => $totalTicketIncome,
            ],
        ];

        return view('admin.reports.index', compact(
            'summary',
            'transactions',
            'payments',
            'ticketBookings',
            'serviceRecap',
            'startDate',
            'endDate',
            'totalIncome',
            'totalLandIncome',
            'totalTicketIncome'
        ));
    }

    /**
     * Export laporan ke format Excel.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->endOfMonth()->toDateString();

        $fileName = 'laporan-e-teratai-'
            . $startDate . '-'
            . $endDate . '.xlsx';

        return Excel::download(
            new ReportExport($startDate, $endDate),
            $fileName
        );
    }
}
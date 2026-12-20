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
    /**
     * Menampilkan laporan keuangan admin.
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

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->endOfMonth()->toDateString();

        /*
         * 1. QUERY TRANSAKSI PENYEWAAN LAHAN
         *
         * Hanya transaksi yang memiliki rental_id.
         * Periode berdasarkan tanggal pembuatan transaksi.
         */
        $transactionQuery = Transaction::with([
            'tenant',
            'payments',
        ])
            ->whereNotNull('rental_id')
            ->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

        /*
         * 2. QUERY PEMBAYARAN PENYEWAAN LAHAN
         *
         * Hanya pembayaran yang berhubungan dengan
         * transaksi penyewaan lahan.
         *
         * Periode pembayaran menggunakan payment_date
         * atau created_at jika payment_date belum tersedia.
         */
        $paymentQuery = Payment::with([
            'transaction.tenant',
        ])
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            })
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$startDate, $endDate]
            );

        /*
         * 3. QUERY BOOKING TIKET
         *
         * Semua status ditampilkan untuk kebutuhan laporan.
         */
        $ticketBookingQuery = TicketBooking::with([
            'user',
            'ticketSession',
        ])
            ->whereBetween(
                DB::raw('DATE(COALESCE(paid_at, created_at))'),
                [$startDate, $endDate]
            );

        /*
         * 4. RINGKASAN TRANSAKSI PENYEWAAN
         */
        $totalTransactions = (clone $transactionQuery)->count();

        $pendingTransactions = (clone $transactionQuery)
            ->where('status', 'pending')
            ->count();

        $completedTransactions = (clone $transactionQuery)
            ->where('status', 'completed')
            ->count();

        /*
         * 5. RINGKASAN PEMBAYARAN PENYEWAAN
         *
         * Total pembayaran mencakup seluruh status:
         * pending, verified, dan rejected.
         */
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

        /*
         * 6. RINGKASAN BOOKING TIKET
         */
        $paidTicketBookings = (clone $ticketBookingQuery)
            ->where('payment_status', 'paid');

        $totalTicketBookings = (clone $ticketBookingQuery)
            ->count();

        $paidTicketCount = (clone $paidTicketBookings)
            ->count();

        $pendingTicketCount = (clone $ticketBookingQuery)
            ->where('payment_status', 'pending')
            ->count();

        $totalTicketIncome = (float) (clone $paidTicketBookings)
            ->sum('total_amount');

        /*
         * 7. TOTAL PENDAPATAN
         *
         * Pendapatan lahan:
         * hanya pembayaran berstatus verified.
         *
         * Pendapatan tiket:
         * hanya booking berstatus paid.
         */
        $totalIncome = $totalLandIncome + $totalTicketIncome;

        /*
         * 8. DATA SUMMARY UNTUK BLADE
         *
         * Nama key dipertahankan agar kompatibel
         * dengan tampilan laporan yang sudah ada.
         */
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

        /*
         * 9. DATA TABEL LAPORAN
         */
        $transactions = (clone $transactionQuery)
            ->latest()
            ->paginate(10, ['*'], 'transaction_page')
            ->withQueryString();

        $payments = (clone $paymentQuery)
            ->latest()
            ->paginate(10, ['*'], 'payment_page')
            ->withQueryString();

        $ticketBookings = (clone $ticketBookingQuery)
            ->latest()
            ->paginate(10, ['*'], 'ticket_page')
            ->withQueryString();

        /*
         * 10. REKAP BERDASARKAN LAYANAN
         *
         * Penyewaan dihitung berdasarkan transaction_id unik,
         * bukan jumlah pembayaran DP dan pelunasan.
         */
        $landTransactionCount = (clone $verifiedPayments)
            ->distinct()
            ->count('transaction_id');

        $serviceRecap = [
            [
                'name' => 'Penyewaan Lahan',
                'transactions' => $landTransactionCount,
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
 * Menampilkan halaman pilihan ekspor laporan.
 */
public function exportPage(): View
{
    return view('admin.reports.export');
}

/**
 * Export laporan ke format Excel.
 */
public function export(Request $request): BinaryFileResponse
{
    // Isi method export lama tetap di sini.
    public function export(Request $request): BinaryFileResponse
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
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

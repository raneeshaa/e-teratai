<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\TicketBooking;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Pendapatan penyewaan lahan.
        $verifiedPayments = Payment::query()
            ->where('status', 'verified')
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            });

        $landRevenue = (float) (clone $verifiedPayments)
            ->sum('amount');

        // Pendapatan tiket yang sudah dibayar.
        $paidBookings = TicketBooking::query()
            ->where('payment_status', 'paid');

        $ticketRevenue = (float) (clone $paidBookings)
            ->sum('total_amount');

        $totalIncome = $landRevenue + $ticketRevenue;

        // Jumlah transaksi yang sudah menghasilkan pendapatan.
        $totalTransactions =
            (clone $verifiedPayments)
                ->distinct()
                ->count('transaction_id')
            + (clone $paidBookings)->count();

        // Pembayaran yang masih menunggu konfirmasi.
        $pendingPayments = Payment::query()
            ->where('status', 'pending')
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            });

        $pendingTicketBookings = TicketBooking::query()
            ->where('payment_status', 'pending');

        $pendingPaymentCount =
            (clone $pendingPayments)->count()
            + (clone $pendingTicketBookings)->count();

        $pendingPaymentAmount =
            (float) (clone $pendingPayments)->sum('amount')
            + (float) (clone $pendingTicketBookings)->sum('total_amount');

        $activeApplications = Rental::whereIn('status', [
            'menunggu_verifikasi',
            'perlu_perbaikan',
        ])->count();

        $summary = [
            'total_transactions' => $totalTransactions,
            'land_revenue' => $landRevenue,
            'ticket_revenue' => $ticketRevenue,
            'total_income' => $totalIncome,
            'pending_payments' => $pendingPaymentCount,
            'active_applications' => $activeApplications,
        ];

        // Grafik pendapatan tujuh hari terakhir.
        $weekStart = Carbon::now()->startOfWeek();
        $weeklyRevenueChart = collect();

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $dateKey = $date->toDateString();

            $dailyLandRevenue = Payment::query()
                ->where('status', 'verified')
                ->whereHas('transaction', function ($query) {
                    $query->whereNotNull('rental_id');
                })
                ->whereDate(
                    DB::raw('COALESCE(payment_date, created_at)'),
                    $dateKey
                )
                ->sum('amount');

            $dailyTicketRevenue = TicketBooking::query()
                ->where('payment_status', 'paid')
                ->whereDate(
                    DB::raw('COALESCE(paid_at, created_at)'),
                    $dateKey
                )
                ->sum('total_amount');

            $weeklyRevenueChart->push([
                'date' => $dateKey,
                'label' => $date->translatedFormat('D'),
                'land' => (float) $dailyLandRevenue,
                'ticket' => (float) $dailyTicketRevenue,
                'total' => (float) $dailyLandRevenue
                    + (float) $dailyTicketRevenue,
            ]);
        }

        $maxWeeklyRevenue = max(
            1,
            (float) $weeklyRevenueChart->max('total')
        );

        // Data kompatibilitas untuk grafik dashboard lama.
        $revenueChart = $weeklyRevenueChart->map(function ($item) {
            return [
                'label' => $item['label'],
                'total' => $item['total'],
            ];
        });

        $maxRevenue = $maxWeeklyRevenue;

        // Lima transaksi penyewaan terbaru.
        $latestTransactions = Transaction::with([
            'tenant',
            'rental.land',
            'payments',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'summary',
            'landRevenue',
            'ticketRevenue',
            'totalIncome',
            'weeklyRevenueChart',
            'maxWeeklyRevenue',
            'revenueChart',
            'maxRevenue',
            'latestTransactions',
            'pendingPaymentAmount'
        ));
    }
}

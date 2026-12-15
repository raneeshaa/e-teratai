<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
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

        // Ringkasan transaksi dan pembayaran.
        $summary = [
            'total_transactions' => Transaction::count(),

            'total_income' => Payment::where('status', 'verified')
                ->sum('amount'),

            'pending_payments' => Payment::where('status', 'pending')
                ->count(),

            'active_applications' => Rental::whereIn('status', [
                'menunggu_verifikasi',
                'perlu_perbaikan',
            ])->count(),
        ];

        // Pendapatan terverifikasi selama enam bulan terakhir.
        $startMonth = Carbon::now()
            ->startOfMonth()
            ->subMonths(5);

        $revenueQuery = Payment::query()
            ->selectRaw("
                DATE_FORMAT(
                    COALESCE(payment_date, created_at),
                    '%Y-%m'
                ) as month_key,
                SUM(amount) as total
            ")
            ->where('status', 'verified')
            ->whereRaw(
                'COALESCE(payment_date, created_at) >= ?',
                [$startMonth]
            )
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        $revenueChart = collect();

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $key = $month->format('Y-m');

            $revenueChart->push([
                'label' => $month->format('M Y'),
                'total' => (float) ($revenueQuery[$key] ?? 0),
            ]);
        }

        $maxRevenue = max(
            1,
            (float) $revenueChart->max('total')
        );

        // Lima transaksi terbaru.
        $latestTransactions = Transaction::with([
            'tenant',
            'rental.land',
        ])
            ->latest()
            ->take(5)
            ->get();

        // Ringkasan pembayaran yang menunggu verifikasi.
        $pendingPaymentAmount = Payment::where('status', 'pending')
            ->sum('amount');

        return view('admin.dashboard', compact(
            'user',
            'summary',
            'revenueChart',
            'maxRevenue',
            'latestTransactions',
            'pendingPaymentAmount'
        ));
    }
}
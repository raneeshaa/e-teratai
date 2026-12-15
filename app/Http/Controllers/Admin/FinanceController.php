<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\TicketBooking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FinanceController extends Controller
{
    /**
     * =========================================================
     * 1. RINGKASAN KEUANGAN
     * =========================================================
     */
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

        // Pembayaran lahan yang telah diverifikasi.
        $verifiedPayments = Payment::query()
            ->where('status', 'verified')
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$startDate, $endDate]
            );

        // Booking tiket yang sudah dibayar.
        $paidBookings = TicketBooking::query()
            ->where('payment_status', 'paid')
            ->whereBetween(
                DB::raw('DATE(COALESCE(paid_at, created_at))'),
                [$startDate, $endDate]
            );

        $landRevenue = (float) (clone $verifiedPayments)->sum('amount');

        $ticketRevenue = (float) (clone $paidBookings)->sum('total_amount');

        $totalRevenue = $landRevenue + $ticketRevenue;

        // Pembayaran lahan yang masih menunggu verifikasi.
        $pendingPayments = Payment::query()
            ->where('status', 'pending')
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$startDate, $endDate]
            );

        $pendingAmount = (float) (clone $pendingPayments)->sum('amount');
        $pendingCount = (clone $pendingPayments)->count();

        $totalTransactions =
            (clone $verifiedPayments)->count()
            + (clone $paidBookings)->count();

        // Pendapatan enam bulan terakhir.
        $monthlyRevenue = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);

            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $monthlyLandRevenue = Payment::query()
                ->where('status', 'verified')
                ->whereBetween(
                    DB::raw('DATE(COALESCE(payment_date, created_at))'),
                    [
                        $monthStart->toDateString(),
                        $monthEnd->toDateString(),
                    ]
                )
                ->sum('amount');

            $monthlyTicketRevenue = TicketBooking::query()
                ->where('payment_status', 'paid')
                ->whereBetween(
                    DB::raw('DATE(COALESCE(paid_at, created_at))'),
                    [
                        $monthStart->toDateString(),
                        $monthEnd->toDateString(),
                    ]
                )
                ->sum('total_amount');

            $monthlyRevenue[] = [
                'month' => $month->translatedFormat('M Y'),
                'land' => (float) $monthlyLandRevenue,
                'ticket' => (float) $monthlyTicketRevenue,
                'total' => (float) $monthlyLandRevenue
                    + (float) $monthlyTicketRevenue,
            ];
        }

        // Distribusi metode pembayaran lahan.
        $paymentMethods = (clone $verifiedPayments)
            ->selectRaw("
                COALESCE(payment_method, 'Tidak diketahui') as method,
                COUNT(*) as total_transactions,
                SUM(amount) as total_amount
            ")
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();

        $summary = [
            'total_revenue' => $totalRevenue,
            'land_revenue' => $landRevenue,
            'ticket_revenue' => $ticketRevenue,
            'pending_amount' => $pendingAmount,
            'pending_count' => $pendingCount,
            'total_transactions' => $totalTransactions,
        ];

        return view('admin.finance.index', compact(
            'startDate',
            'endDate',
            'summary',
            'totalRevenue',
            'landRevenue',
            'ticketRevenue',
            'pendingAmount',
            'pendingCount',
            'totalTransactions',
            'monthlyRevenue',
            'paymentMethods'
        ));
    }

    /**
     * =========================================================
     * 2. DATA TRANSAKSI KEUANGAN
     * =========================================================
     */
    public function transactions(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'in:land,ticket'],
            'status' => ['nullable', 'in:pending,verified,paid,failed'],
            'sort' => ['nullable', 'in:latest,oldest,highest,lowest'],
        ]);

        $search = $validated['search'] ?? null;
        $serviceFilter = $validated['service'] ?? null;
        $statusFilter = $validated['status'] ?? null;
        $sort = $validated['sort'] ?? 'latest';

        $transactions = collect();

        /*
         * TRANSAKSI PENYEWAAN LAHAN
         */
        if (!$serviceFilter || $serviceFilter === 'land') {
            $landTransactions = Transaction::with([
                'tenant',
                'payments',
            ])->get();

            foreach ($landTransactions as $transaction) {
                $payments = $transaction->payments;

                $verifiedAmount = (float) $payments
                    ->where('status', 'verified')
                    ->sum('amount');

                $hasPending = $payments
                    ->contains('status', 'pending');

                $hasRejected = $payments
                    ->contains('status', 'rejected');

                if (
                    $verifiedAmount >= (float) $transaction->total_amount
                    && (float) $transaction->total_amount > 0
                ) {
                    $status = 'paid';
                } elseif ($hasPending) {
                    $status = 'pending';
                } elseif ($verifiedAmount > 0) {
                    $status = 'verified';
                } elseif ($hasRejected) {
                    $status = 'failed';
                } elseif ($transaction->status === 'rejected') {
                    $status = 'failed';
                } else {
                    $status = 'pending';
                }

                $latestPayment = $payments
                    ->sortByDesc('created_at')
                    ->first();

                $transactions->push((object) [
                    'code' => $transaction->transaction_code,
                    'customer' => $transaction->tenant->name
                        ?? 'Tenant tidak ditemukan',
                    'service' => 'land',
                    'date' => $latestPayment?->payment_date
                        ?? $latestPayment?->created_at
                        ?? $transaction->created_at,
                    'amount' => (float) $transaction->total_amount,
                    'status' => $status,
                    'detail_url' => $latestPayment
                        ? route('admin.finance.show', $latestPayment->id)
                        : null,
                    'source' => 'land',
                    'source_id' => $transaction->id,
                ]);
            }
        }

        /*
         * TRANSAKSI PEMESANAN TIKET
         */
        if (!$serviceFilter || $serviceFilter === 'ticket') {
            $ticketBookings = TicketBooking::with([
                'user',
                'ticketSession',
            ])->get();

            foreach ($ticketBookings as $booking) {
                $paymentStatus = $booking->payment_status;

                if ($paymentStatus === 'paid') {
                    $status = 'paid';
                } elseif ($paymentStatus === 'pending') {
                    $status = 'pending';
                } elseif (in_array(
                    $paymentStatus,
                    ['failed', 'rejected', 'cancelled']
                )) {
                    $status = 'failed';
                } else {
                    $status = $paymentStatus;
                }

                $transactions->push((object) [
                    'code' => $booking->order_code,
                    'customer' => $booking->buyer_name
                        ?? $booking->user->name
                        ?? 'Pemesan tidak ditemukan',
                    'service' => 'ticket',
                    'date' => $booking->paid_at
                        ?? $booking->created_at,
                    'amount' => (float) $booking->total_amount,
                    'status' => $status,
                    'detail_url' => null,
                    'source' => 'ticket',
                    'source_id' => $booking->id,
                ]);
            }
        }

        // PENCARIAN
        if ($search) {
            $transactions = $transactions->filter(
                function ($transaction) use ($search) {
                    return str_contains(
                        strtolower((string) $transaction->code),
                        strtolower($search)
                    ) || str_contains(
                        strtolower((string) $transaction->customer),
                        strtolower($search)
                    );
                }
            );
        }

        // FILTER STATUS
        if ($statusFilter) {
            $transactions = $transactions->filter(
                fn ($transaction) =>
                    $transaction->status === $statusFilter
            );
        }

        // PENGURUTAN
        switch ($sort) {
            case 'oldest':
                $transactions = $transactions->sortBy(
                    fn ($item) => $item->date
                );
                break;

            case 'highest':
                $transactions = $transactions->sortByDesc(
                    fn ($item) => $item->amount
                );
                break;

            case 'lowest':
                $transactions = $transactions->sortBy(
                    fn ($item) => $item->amount
                );
                break;

            default:
                $transactions = $transactions->sortByDesc(
                    fn ($item) => $item->date
                );
                break;
        }

        $transactions = $transactions->values();

        // PAGINATION MANUAL
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $transactions
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $paginatedTransactions = new LengthAwarePaginator(
            $currentItems,
            $transactions->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('admin.finance.transactions', [
            'transactions' => $paginatedTransactions,
        ]);
    }

    /**
     * =========================================================
     * 3. REKAPITULASI KEUANGAN
     * =========================================================
     */
    public function recap(Request $request): View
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

        // Pembayaran lahan terverifikasi.
        $landPayments = Payment::with([
            'transaction.tenant',
        ])
            ->where('status', 'verified')
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$startDate, $endDate]
            )
            ->get();

        // Booking tiket yang sudah dibayar.
        $ticketBookings = TicketBooking::with([
            'user',
            'ticketSession',
        ])
            ->where('payment_status', 'paid')
            ->whereBetween(
                DB::raw('DATE(COALESCE(paid_at, created_at))'),
                [$startDate, $endDate]
            )
            ->get();

        $landRevenue = (float) $landPayments->sum('amount');
        $ticketRevenue = (float) $ticketBookings->sum('total_amount');

        $grossRevenue = $landRevenue + $ticketRevenue;

        // Belum tersedia tabel atau mekanisme koreksi keuangan.
        $correctionAvailable = false;
        $correctionAmount = null;

        // Nilai sementara sebelum koreksi dicatat.
        $netRevenue = $grossRevenue;

        $serviceRecap = [
            [
                'name' => 'Penyewaan Lahan',
                'transactions' => $landPayments->count(),
                'revenue' => $landRevenue,
            ],
            [
                'name' => 'Tiket Tower',
                'transactions' => $ticketBookings->count(),
                'revenue' => $ticketRevenue,
            ],
        ];

        return view('admin.finance.recap', compact(
            'startDate',
            'endDate',
            'landRevenue',
            'ticketRevenue',
            'grossRevenue',
            'correctionAvailable',
            'correctionAmount',
            'netRevenue',
            'serviceRecap',
            'landPayments',
            'ticketBookings'
        ));
    }

    /**
     * =========================================================
     * 4. DETAIL PEMBAYARAN
     * =========================================================
     */
    public function show(string $id): View
    {
        $finance = Payment::with([
            'transaction.tenant',
            'transaction.rental',
        ])->findOrFail($id);

        return view('admin.finance.show', compact('finance'));
    }

    /**
     * =========================================================
     * 5. VERIFIKASI PEMBAYARAN
     * =========================================================
     */
    public function verify(string $id): RedirectResponse
    {
        DB::transaction(function () use ($id) {
            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.',
                ]);
            }

            $payment->update([
                'status' => 'verified',
            ]);

            $transaction = Transaction::whereKey($payment->transaction_id)
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                return;
            }

            $payments = Payment::where('transaction_id', $transaction->id)
                ->lockForUpdate()
                ->get();

            $verifiedTotal = (float) $payments
                ->where('status', 'verified')
                ->sum('amount');

            $hasPending = $payments
                ->contains('status', 'pending');

            if (
                $verifiedTotal >= (float) $transaction->total_amount
                && (float) $transaction->total_amount > 0
            ) {
                $status = 'completed';
            } elseif ($verifiedTotal > 0) {
                $status = 'approved';
            } elseif ($hasPending) {
                $status = 'pending';
            } else {
                $status = 'rejected';
            }

            $transaction->update([
                'status' => $status,
            ]);
        });

        return redirect()
            ->route('admin.finance.show', $id)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * =========================================================
     * 6. PENOLAKAN PEMBAYARAN
     * =========================================================
     */
    public function reject(
        Request $request,
        string $id
    ): RedirectResponse {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
            'notes.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.',
                ]);
            }

            $payment->update([
                'status' => 'rejected',
                'notes' => $validated['notes'],
            ]);

            $transaction = Transaction::whereKey($payment->transaction_id)
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                return;
            }

            $payments = Payment::where('transaction_id', $transaction->id)
                ->lockForUpdate()
                ->get();

            $verifiedTotal = (float) $payments
                ->where('status', 'verified')
                ->sum('amount');

            $hasPending = $payments
                ->contains('status', 'pending');

            if (
                $verifiedTotal >= (float) $transaction->total_amount
                && (float) $transaction->total_amount > 0
            ) {
                $status = 'completed';
            } elseif ($verifiedTotal > 0) {
                $status = 'approved';
            } elseif ($hasPending) {
                $status = 'pending';
            } else {
                $status = 'rejected';
            }

            $transaction->update([
                'status' => $status,
            ]);
        });

        return redirect()
            ->route('admin.finance.show', $id)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
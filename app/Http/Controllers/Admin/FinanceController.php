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
     * 1. RINGKASAN KEUANGAN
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

        // Pembayaran lahan yang sudah diverifikasi.
        $verifiedPayments = Payment::query()
            ->where('status', 'verified')
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            })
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

        $landRevenue = (float) (clone $verifiedPayments)
            ->sum('amount');

        $ticketRevenue = (float) (clone $paidBookings)
            ->sum('total_amount');

        $totalRevenue = $landRevenue + $ticketRevenue;

        // Pembayaran lahan yang menunggu verifikasi.
        // Gunakan created_at karena payment_date baru diisi saat diverifikasi.
        $pendingPayments = Payment::query()
            ->where('status', 'pending')
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            })
            ->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

        $pendingAmount = (float) (clone $pendingPayments)
            ->sum('amount');

        $pendingCount = (clone $pendingPayments)->count();

        // Booking tiket yang masih menunggu pembayaran.
        $pendingTicketCount = TicketBooking::query()
            ->where('payment_status', 'pending')
            ->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            )
            ->count();

        $pendingCount += $pendingTicketCount;

        // Jumlah transaksi unik yang menghasilkan pendapatan.
        $totalTransactions =
            (clone $verifiedPayments)
                ->distinct()
                ->count('transaction_id')
            + (clone $paidBookings)->count();

        // Pendapatan enam bulan terakhir.
        $monthlyRevenue = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);

            $monthStart = $month->copy()->startOfMonth()->toDateString();
            $monthEnd = $month->copy()->endOfMonth()->toDateString();

            $monthlyLandRevenue = Payment::query()
                ->where('status', 'verified')
                ->whereHas('transaction', function ($query) {
                    $query->whereNotNull('rental_id');
                })
                ->whereBetween(
                    DB::raw('DATE(COALESCE(payment_date, created_at))'),
                    [$monthStart, $monthEnd]
                )
                ->sum('amount');

            $monthlyTicketRevenue = TicketBooking::query()
                ->where('payment_status', 'paid')
                ->whereBetween(
                    DB::raw('DATE(COALESCE(paid_at, created_at))'),
                    [$monthStart, $monthEnd]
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
                COUNT(DISTINCT transaction_id) as total_transactions,
                SUM(amount) as total_amount
            ")
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();
        
        // Data grafik pendapatan bulanan untuk Blade.
        $revenueChart = collect($monthlyRevenue)->map(function ($item) {
            return [
                'label' => $item['month'],
                'ticket' => $item['ticket'],
                'land' => $item['land'],
                'total' => $item['total'],
            ];
        });

        // Total pendapatan lahan sebagai dasar persentase kanal.
        $channelTotal = (float) $landRevenue;

        // Ubah distribusi metode pembayaran menjadi format yang dibutuhkan Blade.
        $channels = $paymentMethods->map(function ($item) use ($channelTotal) {
            $amount = (float) $item->total_amount;

            return [
                'label' => $item->method,
                'amount' => $amount,
                'percentage' => $channelTotal > 0
                    ? round(($amount / $channelTotal) * 100, 1)
                    : 0,
            ];
        });

        $summary = [
            'total_revenue' => $totalRevenue,
            'ticket_income' => $ticketRevenue,
            'ticket_quantity' => (int) (clone $paidBookings)->sum('quantity'),
            'land_income' => $landRevenue,
            'pending_amount' => $pendingAmount,
            'pending_count' => $pendingCount,
            'total_transactions' => $totalTransactions,
        ];
        $revenueChart = collect($monthlyRevenue);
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
            'revenueChart',
            'paymentMethods',
            'channels'
        ));
    }
    /**
     * 2. DATA TRANSAKSI KEUANGAN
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
                'rental',
                'payments',
            ])
                ->whereNotNull('rental_id')
                ->get();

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
                } elseif (
                    $hasRejected ||
                    $transaction->status === 'rejected'
                ) {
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
                    ['failed', 'rejected', 'cancelled', 'expired'],
                    true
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
     * 3. REKAPITULASI KEUANGAN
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

        // Pembayaran lahan yang sudah diverifikasi.
        $landPayments = Payment::with([
            'transaction.tenant',
        ])
            ->where('status', 'verified')
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            })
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

        // Jumlah transaksi sewa unik, bukan jumlah pembayaran DP/pelunasan.
        $landTransactionCount = $landPayments
            ->pluck('transaction_id')
            ->unique()
            ->count();

        $correctionAvailable = false;
        $correctionAmount = null;
        $netRevenue = $grossRevenue;

        $serviceRecap = [
            [
                'name' => 'Penyewaan Lahan',
                'transactions' => $landTransactionCount,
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
     * 4. DETAIL PEMBAYARAN
     */
    public function show(string $id): View
    {
        $finance = Payment::with([
            'transaction.tenant',
            'transaction.rental',
        ])
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            })
            ->findOrFail($id);

        return view('admin.finance.show', compact('finance'));
    }

    /**
     * 5. VERIFIKASI PEMBAYARAN
     */
    public function verify(string $id): RedirectResponse
    {
        DB::transaction(function () use ($id) {
            // Ambil relasi transaksi terlebih dahulu.
            $transactionId = Payment::whereKey($id)
                ->value('transaction_id');

            if (!$transactionId) {
                throw ValidationException::withMessages([
                    'payment' => 'Transaksi pembayaran tidak ditemukan.',
                ]);
            }

            // Kunci transaksi terlebih dahulu untuk konsistensi.
            $transaction = Transaction::whereKey($transactionId)
                ->whereNotNull('rental_id')
                ->lockForUpdate()
                ->firstOrFail();

            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.',
                ]);
            }

            $verifiedBefore = (float) Payment::where(
                'transaction_id',
                $transaction->id
            )
                ->where('status', 'verified')
                ->sum('amount');

            $paymentAmount = (float) $payment->amount;
            $transactionAmount = (float) $transaction->total_amount;

            if ($transactionAmount <= 0) {
                throw ValidationException::withMessages([
                    'payment' => 'Total transaksi tidak valid.',
                ]);
            }

            if ($verifiedBefore + $paymentAmount > $transactionAmount) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ditolak karena total pembayaran akan melebihi nilai transaksi.',
                ]);
            }

            $payment->update([
                'status' => 'verified',
                'payment_date' => now(),
            ]);

            $this->syncTransactionStatus($transaction);
        });

        return redirect()
            ->route('admin.finance.show', $id)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * 6. PENOLAKAN PEMBAYARAN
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
            $transactionId = Payment::whereKey($id)
                ->value('transaction_id');

            if (!$transactionId) {
                throw ValidationException::withMessages([
                    'payment' => 'Transaksi pembayaran tidak ditemukan.',
                ]);
            }

            // Urutan penguncian sama dengan proses verifikasi.
            $transaction = Transaction::whereKey($transactionId)
                ->whereNotNull('rental_id')
                ->lockForUpdate()
                ->firstOrFail();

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

            $this->syncTransactionStatus($transaction);
        });

        return redirect()
            ->route('admin.finance.show', $id)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }

    /**
     * 7. SINKRONISASI STATUS TRANSAKSI
     *
     * Dipanggil setelah transaksi dikunci oleh verify/reject.
     */
    private function syncTransactionStatus(Transaction $transaction): void
    {
        $payments = Payment::where('transaction_id', $transaction->id)
            ->lockForUpdate()
            ->get();

        $verifiedTotal = (float) $payments
            ->where('status', 'verified')
            ->sum('amount');

        $hasPending = $payments->contains('status', 'pending');

        $totalAmount = (float) $transaction->total_amount;

        if ($totalAmount > 0 && $verifiedTotal >= $totalAmount) {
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
    }
}

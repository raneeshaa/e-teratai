<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\TicketBooking;
use App\Models\TicketSession;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketBookingController extends Controller
{
    // Harga satu tiket. Nantinya dapat diatur melalui .env.
    private const TICKET_PRICE = 25000;

    // Menampilkan daftar jadwal kunjungan.
    public function index()
    {
        $sessions = TicketSession::where('is_active', true)
            ->whereDate('visit_date', '>=', now()->toDateString())
            ->orderBy('visit_date')
            ->orderBy('start_time')
            ->get();

        return view('ticketing.sessions.index', compact('sessions'));
    }

    // Menampilkan form pemesanan.
    public function create(TicketSession $session)
    {
        abort_unless($this->isSessionBookable($session), 404);

        return view('ticketing.bookings.create', compact('session'));
    }

    // Menyimpan booking dan mengunci kuota.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_session_id' => 'required|exists:ticket_sessions,id',
            'buyer_name' => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:25',
            'buyer_email' => 'required|email|max:255',
            'visitor_category' => 'required|string|max:50',
            'quantity' => 'required|integer|min:1|max:10',
            'notes' => 'nullable|string|max:1000',
        ]);

        $booking = DB::transaction(function () use ($validated) {
            $session = TicketSession::whereKey(
                $validated['ticket_session_id']
            )->lockForUpdate()->firstOrFail();

            if (!$this->isSessionBookable($session)) {
                throw ValidationException::withMessages([
                    'ticket_session_id' => 'Sesi kunjungan tidak tersedia.',
                ]);
            }

            if ($session->availableQuota() < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Kuota tiket tidak mencukupi.',
                ]);
            }

            $unitPrice = (int) config('ticketing.price', 25000);
            $total = $unitPrice * (int) $validated['quantity'];

            $booking = TicketBooking::create([
                'order_code' => 'TRT-' . strtoupper(Str::random(12)),
                'user_id' => Auth::id(),
                'ticket_session_id' => $session->id,
                'buyer_name' => $validated['buyer_name'],
                'buyer_phone' => $validated['buyer_phone'],
                'buyer_email' => $validated['buyer_email'],
                'visitor_category' => $validated['visitor_category'],
                'notes' => $validated['notes'] ?? null,
                'quantity' => $validated['quantity'],
                'unit_price' => $unitPrice,
                'total_amount' => $total,
                'payment_status' => 'pending',
                'expires_at' => now()->addMinutes(
                config('ticketing.booking_expiry_minutes', 15)
                 ),
            ]);

            $session->increment(
                'booked_quota',
                $validated['quantity']
            );

            return $booking;
        });

        return redirect()
            ->route('tenant.ticket-bookings.show', $booking)
            ->with('success', 'Pemesanan tiket berhasil dibuat.');
    }

    // Detail booking milik pengguna.
    public function show(TicketBooking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        $booking->load(['ticketSession', 'eTickets']);

        return view('ticketing.bookings.show', compact('booking'));
    }

    // Tambahkan method history di sini
    public function history()
    {
        $bookings = TicketBooking::with('ticketSession')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

         return view('ticketing.bookings.history', compact('bookings'));
    }
    

    private function isSessionBookable(TicketSession $session): bool
    {
        if (!$session->is_active) {
            return false;
        }

        $sessionStart = \Illuminate\Support\Carbon::parse(
            $session->visit_date->toDateString() . ' ' . $session->start_time
        );

        return $sessionStart->isFuture();
    }


    public function pay(
        TicketBooking $booking,
        MidtransService $midtrans
    ) {
        abort_unless($booking->user_id === Auth::id(), 403);

        $snapToken = DB::transaction(function () use ($booking, $midtrans) {
            $lockedBooking = TicketBooking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->payment_status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment_status' => 'Booking ini tidak dapat dibayar.',
                ]);
            }

            if (
                !$lockedBooking->expires_at ||
                now()->greaterThanOrEqualTo($lockedBooking->expires_at)
            ) {
                throw ValidationException::withMessages([
                    'expires_at' => 'Masa berlaku booking telah habis.',
                ]);
            }

            // Gunakan token yang sudah tersimpan jika tersedia.
            if ($lockedBooking->snap_token) {
                return $lockedBooking->snap_token;
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $lockedBooking->order_code,
                    'gross_amount' => (int) $lockedBooking->total_amount,
                ],

                'item_details' => [
                    [
                        'id' => 'TICKET-' . $lockedBooking->ticket_session_id,
                        'price' => (int) $lockedBooking->unit_price,
                        'quantity' => (int) $lockedBooking->quantity,
                        'name' => 'Tiket Kunjungan E-Teratai',
                    ],
                ],

                'customer_details' => [
                    'first_name' => $lockedBooking->buyer_name,
                    'email' => $lockedBooking->buyer_email,
                    'phone' => $lockedBooking->buyer_phone,
                ],

                'expiry' => [
                    'start_time' => $lockedBooking->created_at
                        ->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => (int) config(
                        'ticketing.booking_expiry_minutes',
                        15
                    ),
                ],
            ];

            $token = $midtrans->createTransaction($params);

            $lockedBooking->update([
                'snap_token' => $token,
            ]);

            return $token;
        });

        return redirect()
            ->route('tenant.ticket-bookings.show', $booking)
            ->with('success', 'Token pembayaran berhasil disiapkan.');
    }
}
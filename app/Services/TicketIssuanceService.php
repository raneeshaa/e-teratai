<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\TicketBooking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketIssuanceService
{
    /**
     * Menerbitkan E-Ticket individual setelah pembayaran berhasil.
     */
    public function issue(TicketBooking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking = TicketBooking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->payment_status !== 'paid') {
                throw ValidationException::withMessages([
                    'payment_status' => 'E-Ticket hanya dapat diterbitkan setelah pembayaran berhasil.',
                ]);
            }

            // Mencegah penerbitan ulang.
            if ($booking->eTickets()->exists()) {
                return;
            }

            for ($i = 1; $i <= $booking->quantity; $i++) {
                ETicket::create([
                    'ticket_booking_id' => $booking->id,
                    'ticket_code' => 'TKT-' . strtoupper(Str::random(12)),
                    'qr_token' => (string) Str::uuid(),
                    'status' => 'active',
                ]);
            }
        });
    }
}
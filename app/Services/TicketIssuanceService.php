<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\TicketBooking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TicketIssuanceService
{
    /**
     * Menerbitkan e-ticket individual setelah pembayaran berhasil.
     * Aman dipanggil berulang kali (idempotent).
     */
    public function issue(TicketBooking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking = TicketBooking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->payment_status !== 'paid') {
                throw ValidationException::withMessages([
                    'payment_status' =>
                        'E-Ticket hanya dapat diterbitkan setelah pembayaran berhasil.',
                ]);
            }

            $requiredQuantity = (int) $booking->quantity;

            $existingQuantity = $booking->eTickets()->count();

            // Jangan menghapus tiket yang sudah diterbitkan.
            if ($existingQuantity > $requiredQuantity) {
                throw new RuntimeException(
                    'Jumlah e-ticket melebihi kuantitas booking.'
                );
            }

            // Hanya buat tiket yang belum tersedia.
            $missingQuantity = $requiredQuantity - $existingQuantity;

            for ($i = 0; $i < $missingQuantity; $i++) {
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

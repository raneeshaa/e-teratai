<?php

namespace App\Services;

use App\Models\TicketBooking;
use App\Models\TicketSession;
use Illuminate\Support\Facades\DB;

class ExpirePendingTicketBookings
{
    public function handle(): int
    {
        $expiredCount = 0;

        TicketBooking::where('payment_status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->select('id')
            ->chunkById(100, function ($bookings) use (&$expiredCount) {
                foreach ($bookings as $item) {
                    $expired = DB::transaction(function () use ($item) {
                        $booking = TicketBooking::whereKey($item->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            !$booking ||
                            $booking->payment_status !== 'pending' ||
                            !$booking->expires_at ||
                            $booking->expires_at->isFuture()
                        ) {
                            return false;
                        }

                        $session = TicketSession::whereKey(
                            $booking->ticket_session_id
                        )->lockForUpdate()->first();

                        if (!$session) {
                            return false;
                        }

                        $session->decrement(
                            'booked_quota',
                            $booking->quantity
                        );

                        $booking->update([
                            'payment_status' => 'expired',
                        ]);

                        return true;
                    });

                    if ($expired) {
                        $expiredCount++;
                    }
                }
            });

        return $expiredCount;
    }
}
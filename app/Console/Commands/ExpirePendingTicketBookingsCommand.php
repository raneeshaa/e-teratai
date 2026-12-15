<?php

namespace App\Console\Commands;

use App\Services\ExpirePendingTicketBookings;
use Illuminate\Console\Command;

class ExpirePendingTicketBookingsCommand extends Command
{
    protected $signature = 'ticket-bookings:expire';

    protected $description = 'Expire pending ticket bookings and release reserved quota';

    public function handle(ExpirePendingTicketBookings $service): int
    {
        $count = $service->handle();

        $this->info("Expired {$count} ticket booking(s).");

        return self::SUCCESS;
    }
}
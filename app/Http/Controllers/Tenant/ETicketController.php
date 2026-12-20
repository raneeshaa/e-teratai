<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Support\Facades\Auth;

class ETicketController extends Controller
{
    public function index()
    {
        $eTickets = ETicket::whereHas('booking', function ($query) {
                $query->where('user_id', Auth::id())
                    ->where('payment_status', 'paid');
            })
            ->with('booking.ticketSession')
            ->latest()
            ->paginate(10);

        return view('ticketing.eticket.index', compact('eTickets'));
    }

    public function show(ETicket $eticket)
    {
        abort_unless(
            $eticket->booking()
                ->where('user_id', Auth::id())
                ->where('payment_status', 'paid')
                ->exists(),
            403
        );

        $eticket->load('booking.ticketSession');

        return view('ticketing.eticket.show', [
            'eTicket' => $eticket,
        ]);
    }
}

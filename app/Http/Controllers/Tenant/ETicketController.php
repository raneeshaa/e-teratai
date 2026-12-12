<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Support\Facades\Auth;

class ETicketController extends Controller
{
    // Menampilkan semua e-ticket milik tenant
    public function index()
    {
        $eTickets = ETicket::where('user_id', Auth::id())
            ->with('rental.land')
            ->latest()
            ->paginate(10);

        return view('tenant.etickets.index', compact('eTickets'));
    }

    // Detail e-ticket
    public function show(ETicket $eTicket)
    {
        abort_unless($eTicket->user_id == Auth::id(), 403);

        $eTicket->load('rental.land');

        return view('tenant.etickets.show', compact('eTicket'));
    }
}

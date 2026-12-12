<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // Menampilkan daftar tiket pengaduan
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('tenant.tickets.index', compact('tickets'));
    }

    // Menampilkan form pengaduan
    public function create()
    {
        return view('tenant.tickets.create');
    }

    // Menyimpan pengaduan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Ticket::create([
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => 'open',
        ]);

        return redirect()
            ->route('tenant.tickets.index')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    // Detail pengaduan
    public function show(Ticket $ticket)
    {
        abort_unless($ticket->user_id == Auth::id(), 403);

        return view('tenant.tickets.show', compact('ticket'));
    }
}

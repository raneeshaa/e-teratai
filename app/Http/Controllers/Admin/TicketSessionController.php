<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketSessionController extends Controller
{
    public function index()
    {
        $sessions = TicketSession::withCount('bookings')
            ->orderByDesc('visit_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('admin.ticket-sessions.index', compact('sessions'));
    }

    public function create()
    {
        return view('admin.ticket-sessions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'quota' => 'required|integer|min:1|max:10000',
            'is_active' => 'nullable|boolean',
        ]);

        TicketSession::create([
            'visit_date' => $validated['visit_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'quota' => $validated['quota'],
            'booked_quota' => 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.ticket-sessions.index')
            ->with('success', 'Jadwal kunjungan berhasil ditambahkan.');
    }

    public function edit(TicketSession $session)
    {
        return view('admin.ticket-sessions.edit', compact('session'));
    }

    public function update(Request $request, TicketSession $session)
    {
        $validated = $request->validate([
            'visit_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'quota' => 'required|integer|min:1|max:10000',
            'is_active' => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($session, $validated, $request) {
            $locked = TicketSession::whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['quota'] < $locked->booked_quota) {
                throw ValidationException::withMessages([
                    'quota' => 'Kuota tidak boleh lebih kecil dari jumlah tiket yang telah dipesan.',
                ]);
            }

            if ($locked->bookings()->exists()) {
                if (
                    $locked->visit_date->toDateString() !== $validated['visit_date'] ||
                    substr($locked->start_time, 0, 5) !== $validated['start_time'] ||
                    substr($locked->end_time, 0, 5) !== $validated['end_time']
                ) {
                    throw ValidationException::withMessages([
                        'visit_date' => 'Tanggal dan jam tidak dapat diubah karena jadwal sudah memiliki booking.',
                    ]);
                }
            }

            $locked->update([
                'visit_date' => $validated['visit_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'quota' => $validated['quota'],
                'is_active' => $request->boolean('is_active'),
            ]);
        });

        return redirect()
            ->route('admin.ticket-sessions.index')
            ->with('success', 'Jadwal kunjungan berhasil diperbarui.');
    }

    public function toggle(TicketSession $session)
    {
        $session->update([
            'is_active' => !$session->is_active,
        ]);

        return back()->with(
            'success',
            'Status jadwal berhasil diperbarui.'
        );
    }

    public function destroy(TicketSession $session)
    {
        if ($session->bookings()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah memiliki booking.'
            );
        }

        $session->delete();

        return redirect()
            ->route('admin.ticket-sessions.index')
            ->with('success', 'Jadwal kunjungan berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // E-Ticket aktif milik tenant yang sedang login.
        $activeETickets = ETicket::query()
            ->where('status', 'active')
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['booking.ticketSession'])
            ->get();

        // Pengajuan sewa milik tenant.
        $rentals = Rental::query()
            ->where('user_id', $user->id)
            ->with('land')
            ->latest()
            ->get();

        // Total pembayaran terverifikasi dari transaksi tenant.
        $completedPayments = Payment::query()
            ->where('status', 'verified')
            ->whereHas('transaction', function ($query) use ($user) {
                $query->where('tenant_id', $user->id);
            })
            ->sum('amount');

        // Kunjungan terdekat dari E-Ticket aktif.
        $nearestVisit = $activeETickets
            ->filter(function ($ticket) {
                return $ticket->booking?->ticketSession?->visit_date
                    && $ticket->booking->ticketSession->visit_date->toDateString()
                        >= now()->toDateString();
            })
            ->sortBy(function ($ticket) {
                return $ticket->booking->ticketSession->visit_date
                    ->format('Y-m-d') . ' ' .
                    $ticket->booking->ticketSession->start_time;
            })
            ->first();

        // Gabungkan aktivitas tiket dan pengajuan sewa.
        $ticketActivities = $activeETickets->map(function ($ticket) {
            $booking = $ticket->booking;

            return [
                'reference' => $ticket->ticket_code,
                'service' => 'Tiket Naik Menara · ' .
                    ($booking?->quantity ?? 0) . ' Orang',
                'date' => $booking?->created_at,
                'status' => 'Aktif',
                'type' => 'ticket',
            ];
        });

        $rentalActivities = $rentals->map(function ($rental) {
            return [
                'reference' => $rental->registration_number,
                'service' => 'Pengajuan Sewa Lahan · ' .
                    ($rental->land?->name ?? 'Lahan'),
                'date' => $rental->created_at,
                'status' => $rental->status_label,
                'type' => 'rental',
            ];
        });

        $recentActivities = $ticketActivities
            ->concat($rentalActivities)
            ->sortByDesc('date')
            ->take(5)
            ->values();

        $latestRental = $rentals->first();

        $summary = [
            'active_tickets' => $activeETickets->count(),
            'pending_applications' => $rentals
                ->where('status', 'menunggu_verifikasi')
                ->count(),
            'completed_payments' => $completedPayments,
            'nearest_visit' => $nearestVisit,
            'latest_rental' => $latestRental,
        ];

        return view('tenant.dashboard', [
            'user' => $user,
            'summary' => $summary,
            'recentActivities' => $recentActivities,
        ]);
    }
}

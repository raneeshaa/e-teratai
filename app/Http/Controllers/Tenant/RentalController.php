<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Land;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class RentalController extends Controller
{
    // Menampilkan riwayat penyewaan
    public function index()
    {
        $rentals = Rental::where('user_id', Auth::id())
            ->with('land')
            ->latest()
            ->paginate(10);

        return view('tenant.rentals.index', compact('rentals'));
    }

    // Form penyewaan
    public function create(Land $land)
    {
        abort_unless($land->status === 'available', 404);

        return view('tenant.rentals.create', compact('land'));
    }

    // Menyimpan pengajuan penyewaan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'land_id' => 'required|exists:lands,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $rental = DB::transaction(function () use ($validated) {

            $land = Land::whereKey($validated['land_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($land->status !== 'available') {
                throw ValidationException::withMessages([
                    'land_id' => 'Lahan sudah tidak tersedia.',
                ]);
            }

            $start = Carbon::parse($validated['start_date']);
            $end = Carbon::parse($validated['end_date']);

            // Asumsi harga sewa dihitung per bulan.
            $months = max(1, (int) ceil($start->diffInDays($end) / 30));

            $rental = Rental::create([
                'user_id' => Auth::id(),
                'land_id' => $land->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'total_price' => $land->price_per_month * $months,
                'status' => 'pending',
            ]);

            // Status lahan diubah setelah pengajuan dibuat.
            // Admin perlu mengembalikannya jika pengajuan ditolak.
            $land->update(['status' => 'reserved']);

            return $rental;
        });

        return redirect()
            ->route('tenant.rentals.show', $rental->id)
            ->with('success', 'Pengajuan sewa berhasil dibuat.');
    }

    // Detail penyewaan
    public function show(Rental $rental)
    {
        abort_unless($rental->user_id == Auth::id(), 403);

        $rental->load('land');

        return view('tenant.rentals.show', compact('rental'));
    }
}

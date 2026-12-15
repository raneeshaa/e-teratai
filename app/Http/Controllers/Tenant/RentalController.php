<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    // Riwayat pengajuan sewa tenant
    public function index()
    {
        $rentals = Rental::where('user_id', Auth::id())
            ->with('land')
            ->latest()
            ->paginate(10);

        return view('tenant.rentals.index', compact('rentals'));
    }

    // Form pengajuan sewa
    public function create(Request $request)
    {
        $land = Land::whereKey($request->query('land_id'))
            ->where('status', 'tersedia')
            ->firstOrFail();

        return view('tenant.rentals.create', compact('land'));
    }

    // Menyimpan pengajuan sewa
    public function store(Request $request)
    {


        $validated = $request->validate([
            'land_id' => ['required', 'exists:lands,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'responsible_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:16'],
            'business_name' => ['required', 'string', 'max:255'],
            'business_category' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'plan_description' => ['nullable', 'string'],
        ]);

        $rental = DB::transaction(function () use ($validated) {
            $land = Land::whereKey($validated['land_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($land->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'land_id' => 'Area yang dipilih sudah tidak tersedia.',
                ]);
            }

            if ($validated['duration_days'] < $land->min_duration_days) {
                throw ValidationException::withMessages([
                    'duration_days' => 'Durasi sewa kurang dari batas minimal.',
                ]);
            }

            $estimatedTotal = $land->daily_price * $validated['duration_days'];

            $rental = Rental::create([
                'user_id' => Auth::id(),
                'land_id' => $land->id,
                'registration_number' => 'SWL-' . now()->format('YmdHis'),
                'responsible_name' => $validated['responsible_name'],
                'nik' => $validated['nik'],
                'business_name' => $validated['business_name'],
                'business_category' => $validated['business_category'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'start_date' => $validated['start_date'],
                'duration_months' => 1,
                'duration_days' => $validated['duration_days'],
                'estimated_total' => $estimatedTotal,
                'plan_description' => $validated['plan_description'] ?? null,
                'status' => 'menunggu_verifikasi',
                'submitted_at' => now(),
            ]);

            return $rental;
        });

        return redirect()
            ->route('tenant.rentals.show', $rental->id)
            ->with('success', 'Pengajuan sewa berhasil dikirim.');
    }

    // Detail pengajuan sewa
    public function show(Rental $rental)
    {
        abort_unless($rental->user_id === Auth::id(), 403);

        $rental->load('land');

        return view('tenant.rentals.show', compact('rental'));
    }
}

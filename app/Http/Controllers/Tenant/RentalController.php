<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    /**
     * Menampilkan riwayat pengajuan sewa tenant.
     */
    public function index()
    {
        $rentals = Rental::where('user_id', Auth::id())
            ->with('land')
            ->latest()
            ->paginate(10);

        return view('tenant.rentals.index', compact('rentals'));
    }

    /**
     * Menampilkan form pengajuan sewa.
     */
    public function create(Request $request)
    {
        // Ambil semua lahan yang masih tersedia.
        $lands = Land::where('status', 'tersedia')
            ->orderBy('name')
            ->get();

        // Pilihan lahan otomatis jika pengguna datang dari katalog,
        // jika tidak, pakai area tersedia pertama.
        $selectedLandId = $request->query('land_id');

        $land = ($selectedLandId
            ? $lands->firstWhere('id', (int) $selectedLandId)
            : null) ?? $lands->first();

        return view('tenant.rentals.create', compact('lands', 'land'));
    }

    /**
     * Menyimpan pengajuan sewa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'land_id' => ['required', 'integer', 'exists:lands,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'responsible_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16'],
            'business_name' => ['required', 'string', 'max:255'],
            'business_category' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'plan_description' => ['nullable', 'string'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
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

            // Cek bentrok jadwal dengan pengajuan lain pada area yang sama.
            $start = \Carbon\Carbon::parse($validated['start_date'])->startOfDay();
            $end = $start->copy()->addDays((int) $validated['duration_days']);

            $conflict = Rental::where('land_id', $land->id)
                ->whereIn('status', ['menunggu_verifikasi', 'disetujui'])
                ->where('start_date', '<', $end->toDateString())
                ->whereRaw('DATE_ADD(start_date, INTERVAL duration_days DAY) > ?', [$start->toDateString()])
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_date' => 'Area ini sudah diajukan atau disewa pada tanggal tersebut. Pilih tanggal lain.',
                ]);
            }

            $estimatedTotal = $land->daily_price * $validated['duration_days'];

            return Rental::create([
                'user_id' => Auth::id(),
                'land_id' => $land->id,
                'registration_number' => 'SWL-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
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
        });

        return redirect()
            ->route('tenant.rentals.show', $rental->id)
            ->with('success', 'Pengajuan sewa berhasil dikirim.');
    }

    /**
     * Menampilkan detail pengajuan sewa.
     */
    public function show(Rental $rental)
    {
        abort_unless($rental->user_id === Auth::id(), 403);

        $rental->load('land');

        return view('tenant.rentals.show', compact('rental'));
    }
}
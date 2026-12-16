<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\RentalStatusHistory;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    /**
     * Menampilkan daftar pengajuan penyewaan.
     */
    public function index()
    {
        $rentals = Rental::with(['user', 'land'])
            ->whereIn('status', [
                'menunggu_verifikasi',
                'perlu_perbaikan',
                'disetujui',
                'ditolak',
            ])
            ->latest('submitted_at')
            ->paginate(10);

        return view('admin.rentals.index', compact('rentals'));
    }

    /**
     * Menampilkan detail pengajuan untuk diverifikasi admin.
     */
    public function show(Rental $rental)
    {
        $rental->load([
            'user',
            'land',
            'documents',
            'statusHistories.changedBy',
        ]);

        return view('admin.rentals.show', compact('rental'));
    }

    /**
     * Memproses keputusan verifikasi pengajuan.
     */
    public function verify(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'disetujui',
                    'perlu_perbaikan',
                    'ditolak',
                ]),
            ],
            'manager_note' => [
                'nullable',
                'string',
                'max:2000',
                'required_if:status,perlu_perbaikan,ditolak',
            ],
        ], [
            'status.required' => 'Keputusan verifikasi wajib dipilih.',
            'status.in' => 'Keputusan verifikasi tidak valid.',
            'manager_note.required_if' => 'Catatan wajib diisi untuk permintaan perbaikan atau penolakan.',
            'manager_note.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($rental, $validated) {

            // Kunci data rental untuk mencegah proses bersamaan.
            $lockedRental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pengajuan yang menunggu verifikasi
            // yang boleh diproses.
            if ($lockedRental->status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses atau tidak dapat diverifikasi.',
                ]);
            }

            $oldStatus = $lockedRental->status;
            $newStatus = $validated['status'];
            $note = $validated['manager_note'] ?? null;

            // Perbarui status dan catatan admin.
            $lockedRental->update([
                'status' => $newStatus,
                'manager_note' => $note,
            ]);

            if ($newStatus === 'disetujui') {
            Transaction::firstOrCreate(
                ['rental_id' => $lockedRental->id],
                [
                    'transaction_code' => 'TRT-' . strtoupper(Str::random(12)),
                    'tenant_id' => $lockedRental->user_id,
                    'total_amount' => $lockedRental->estimated_total,
                    'dp_amount' => round(
                        (float) $lockedRental->estimated_total * 0.30,
                        2
                    ),
                    'status' => 'pending',
                ]
            );
}
            // Simpan histori perubahan status.
            RentalStatusHistory::create([
                'rental_id' => $lockedRental->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $note,
                'changed_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('admin.rentals.show', $rental->id)
            ->with('success', 'Keputusan verifikasi berhasil disimpan.');
    }
}

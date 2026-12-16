<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Rental;
use App\Models\RentalStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class RentalController extends Controller
{
    /**
     * Memastikan rental adalah milik tenant yang sedang login.
     */
    private function ownedRental(Rental $rental): Rental
    {
        abort_unless($rental->user_id === Auth::id(), 403);

        return $rental;
    }

    /**
     * Memastikan rental masih berupa draft.
     */
    private function ensureDraft(Rental $rental): void
    {
        abort_unless($rental->status === 'draft', 403);
    }

    /**
     * Daftar pengajuan dan status penyewaan.
     */
    public function index()
    {
        $rentals = Rental::where('user_id', Auth::id())
            ->with(['land', 'documents'])
            ->latest()
            ->paginate(10);

        return view('tenant.rentals.index', compact('rentals'));
    }

    /**
     * Form data pemohon dan usaha.
     */
    public function create(Request $request)
    {
        $lands = Land::where('status', 'tersedia')
            ->orderBy('name')
            ->get();

        $selectedLandId = $request->query('land_id');

        $land = ($selectedLandId
            ? $lands->firstWhere('id', (int) $selectedLandId)
            : null) ?? $lands->first();

        return view('tenant.rentals.create', compact('lands', 'land'));
    }

    /**
     * Menyimpan data pemohon sebagai draft.
     * Belum mengirim pengajuan dan belum mengunggah dokumen.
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

        $estimatedTotal = $land->daily_price
            * $validated['duration_days'];

        $rental = Rental::create([
            'user_id' => Auth::id(),
            'land_id' => $land->id,
            'registration_number' => 'SWL-'
                . now()->format('YmdHis')
                . '-'
                . strtoupper(Str::random(4)),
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
            'status' => 'draft',
            'submitted_at' => null,
        ]);

        RentalStatusHistory::create([
            'rental_id' => $rental->id,
            'old_status' => null,
            'new_status' => 'draft',
            'note' => 'Draft pengajuan dibuat oleh tenant.',
            'changed_by' => Auth::id(),
        ]);

        return $rental;
    });

    return redirect()
        ->route('tenant.rentals.documents', $rental->id)
        ->with('success', 'Data pemohon berhasil disimpan. Silakan unggah dokumen.');
}

    /**
     * Halaman upload dokumen.
     */
    public function documents(Rental $rental)
    {
        $this->ownedRental($rental);
        $this->ensureDraft($rental);

        $rental->load(['land', 'documents']);

        return view('tenant.rentals.documents', compact('rental'));
    }

    /**
     * Menyimpan atau mengganti dokumen persyaratan.
     */
    public function storeDocuments(Request $request, Rental $rental)
    {
        $this->ownedRental($rental);
        $this->ensureDraft($rental);

        $validated = $request->validate([
            'documents' => ['required', 'array:ktp,npwp,proposal,nib'],
            'documents.ktp' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'documents.npwp' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'documents.proposal' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'documents.nib' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'documents.*.mimes' => 'Dokumen harus berformat PDF, JPG, JPEG, atau PNG.',
            'documents.*.max' => 'Ukuran setiap dokumen maksimal 5 MB.',
        ]);

        $storedPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $rental,
                &$storedPaths,
                &$oldPaths
            ) {
                foreach (['ktp', 'npwp', 'proposal', 'nib'] as $type) {
                    if (!$request->hasFile("documents.$type")) {
                        continue;
                    }

                    $file = $request->file("documents.$type");

                    $path = $file->store(
                        "rental-documents/{$rental->id}",
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            "Gagal menyimpan dokumen {$type}."
                        );
                    }

                    $storedPaths[] = $path;

                    $existing = $rental->documents()
                        ->where('type', $type)
                        ->first();

                    if ($existing) {
                        $oldPaths[] = $existing->path;
                    }

                    $rental->documents()->updateOrCreate(
                        ['type' => $type],
                        [
                            'path' => $path,
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                        ]
                    );
                }
            });
        } catch (Throwable $exception) {
            if ($storedPaths) {
                Storage::disk('local')->delete($storedPaths);
            }

            throw $exception;
        }

        if ($oldPaths) {
            Storage::disk('local')->delete($oldPaths);
        }

        return redirect()
            ->route('tenant.rentals.documents', $rental->id)
            ->with('success', 'Dokumen berhasil disimpan.');
    }

    /**
     * Halaman tinjau ringkasan pengajuan.
     */
    public function review(Rental $rental)
    {
        $this->ownedRental($rental);
        $this->ensureDraft($rental);

        $rental->load(['land', 'documents']);

        return view('tenant.rentals.review', compact('rental'));
    }

    /**
     * Halaman konfirmasi akhir.
     */
    public function confirmation(Rental $rental)
    {
        $this->ownedRental($rental);
        $this->ensureDraft($rental);

        $rental->load(['land', 'documents']);

        $requiredDocuments = ['ktp', 'npwp', 'proposal', 'nib'];

        $uploadedTypes = $rental->documents
            ->pluck('type')
            ->all();

        $missingDocuments = array_diff(
            $requiredDocuments,
            $uploadedTypes
        );

        if (!empty($missingDocuments)) {
            return redirect()
                ->route('tenant.rentals.documents', $rental->id)
                ->with('error', 'Lengkapi seluruh dokumen sebelum melanjutkan.');
        }

        return view('tenant.rentals.confirmation', compact('rental'));
    }

    /**
     * Mengirim pengajuan secara final.
     */
    public function submit(Rental $rental)
    {
        $this->ownedRental($rental);
        $this->ensureDraft($rental);

        DB::transaction(function () use ($rental) {
            $land = Land::whereKey($rental->land_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($land->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'land_id' => 'Area sudah tidak tersedia.',
                ]);
            }

            if ($rental->duration_days < $land->min_duration_days) {
                throw ValidationException::withMessages([
                    'duration_days' => 'Durasi sewa kurang dari batas minimal.',
                ]);
            }

            $requiredDocuments = ['ktp', 'npwp', 'proposal', 'nib'];

            $uploadedTypes = $rental->documents()
                ->pluck('type')
                ->all();

            $missingDocuments = array_diff(
                $requiredDocuments,
                $uploadedTypes
            );

            if (!empty($missingDocuments)) {
                throw ValidationException::withMessages([
                    'documents' => 'Seluruh dokumen persyaratan wajib diunggah.',
                ]);
            }

            $start = \Carbon\Carbon::parse($rental->start_date)
                ->startOfDay();

            $end = $start->copy()
                ->addDays((int) $rental->duration_days);

            $conflict = Rental::where('land_id', $land->id)
                ->where('id', '!=', $rental->id)
                ->whereIn('status', [
                    'menunggu_verifikasi',
                    'perlu_perbaikan',
                    'disetujui',
                ])
                ->where('start_date', '<', $end->toDateString())
                ->whereRaw(
                    'DATE_ADD(start_date, INTERVAL duration_days DAY) > ?',
                    [$start->toDateString()]
                )
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_date' => 'Jadwal lahan bertabrakan dengan pengajuan atau penyewaan lain.',
                ]);
            }

            $oldStatus = $rental->status;

            $rental->update([
                'status' => 'menunggu_verifikasi',
                'submitted_at' => now(),
            ]);

            RentalStatusHistory::create([
                'rental_id' => $rental->id,
                'old_status' => $oldStatus,
                'new_status' => 'menunggu_verifikasi',
                'note' => 'Pengajuan berhasil dikirim dan menunggu verifikasi admin.',
                'changed_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('tenant.rentals.success', $rental->id);
    }

    /**
     * Halaman berhasil mengirim pengajuan.
     */
    public function success(Rental $rental)
    {
        $this->ownedRental($rental);

        abort_unless(
            $rental->status === 'menunggu_verifikasi',
            404
        );

        $rental->load('land');

        return view('tenant.rentals.success', compact('rental'));
    }

    /**
     * Detail dan linimasa status pengajuan.
     */
    public function show(Rental $rental)
    {
        $this->ownedRental($rental);

        $rental->load([
            'land',
            'documents',
            'statusHistories.changedBy',
        ]);

        return view('tenant.rentals.show', compact('rental'));
    }
}

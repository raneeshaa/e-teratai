<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan riwayat pembayaran
    public function index()
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('rental')
            ->latest()
            ->paginate(10);

        return view('tenant.payments.index', compact('payments'));
    }

    // Form pembayaran
    public function create(Rental $rental)
    {
        abort_unless($rental->user_id == Auth::id(), 403);

        abort_unless($rental->status === 'approved', 403);

        return view('tenant.payments.create', compact('rental'));
    }

    // Simpan pembayaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'payment_method' => 'required|string|max:50',
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $rental = Rental::findOrFail($validated['rental_id']);

        abort_unless($rental->user_id == Auth::id(), 403);
        abort_unless($rental->status === 'approved', 403);

        $existingPayment = Payment::where('rental_id', $rental->id)
            ->whereIn('status', ['pending', 'verified'])
            ->exists();

        if ($existingPayment) {
            return back()->withErrors([
                'rental_id' => 'Pembayaran untuk penyewaan ini sudah diajukan.',
            ]);
        }

        $path = $request->file('proof')
            ->store('payment-proofs', 'public');

        Payment::create([
            'user_id' => Auth::id(),
            'rental_id' => $rental->id,
            'amount' => $rental->total_price,
            'payment_method' => $validated['payment_method'],
            'proof' => $path,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('tenant.payments.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    // Detail pembayaran
    public function show(Payment $payment)
    {
        abort_unless($payment->user_id == Auth::id(), 403);

        $payment->load('rental');

        return view('tenant.payments.show', compact('payment'));
    }
}

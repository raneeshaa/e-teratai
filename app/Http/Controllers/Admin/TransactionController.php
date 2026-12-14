
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Menampilkan seluruh transaksi penyewaan.
     */
    public function index(): View
    {
        $transactions = Transaction::with([
                'tenant',
                'payments',
            ])
            ->latest()
            ->paginate(10);

        return view('admin.transactions.index', [
            'transactions' => $transactions,
        ]);
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(string $id): View
    {
        $transaction = Transaction::with([
                'tenant',
                'payments',
            ])
            ->findOrFail($id);

        return view('admin.transactions.show', [
            'transaction' => $transaction,
        ]);
    }
}

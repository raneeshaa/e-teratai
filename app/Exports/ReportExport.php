<?php

namespace App\Exports;

use App\Models\Payment;
use App\Models\TicketBooking;
use App\Models\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected string $startDate;
    protected string $endDate;

    public function __construct(string $startDate, string $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Jenis Nilai',
            'Kode Referensi',
            'Nama',
            'Detail',
            'Nominal (Rp)',
            'Status',
            'Tanggal',
        ];
    }

    public function collection(): Collection
    {
        $rows = collect();

        /*
         * 1. DATA TRANSAKSI PENYEWAAN LAHAN
         *
         * Nominal pada bagian ini merupakan nilai kontrak,
         * bukan uang yang sudah diterima.
         */
        $transactions = Transaction::with('tenant')
            ->whereNotNull('rental_id')
            ->whereBetween(
                DB::raw('DATE(created_at)'),
                [$this->startDate, $this->endDate]
            )
            ->latest()
            ->get();

        foreach ($transactions as $transaction) {
            $rows->push([
                'Kategori' => 'Transaksi Penyewaan',
                'Jenis Nilai' => 'Nilai Kontrak',
                'Kode Referensi' => $transaction->transaction_code,
                'Nama' => $transaction->tenant?->name ?? '-',
                'Detail' => 'Total tagihan: Rp'
                    . number_format((float) $transaction->total_amount, 0, ',', '.')
                    . ' | DP: Rp'
                    . number_format((float) $transaction->dp_amount, 0, ',', '.'),
                'Nominal (Rp)' => (float) $transaction->total_amount,
                'Status' => $transaction->status,
                'Tanggal' => $transaction->created_at?->format('d-m-Y H:i') ?? '-',
            ]);
        }

        /*
         * 2. DATA PEMBAYARAN PENYEWAAN LAHAN
         *
         * Hanya pembayaran dari transaksi penyewaan.
         * Semua status tetap ditampilkan untuk kebutuhan audit.
         */
        $payments = Payment::with('transaction.tenant')
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('rental_id');
            })
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$this->startDate, $this->endDate]
            )
            ->latest()
            ->get();

        foreach ($payments as $payment) {
            $transaction = $payment->transaction;

            $date = $payment->payment_date ?? $payment->created_at;

            $paymentType = match ($payment->payment_type) {
                'dp' => 'DP',
                'pelunasan' => 'Pelunasan',
                default => ucfirst((string) $payment->payment_type),
            };

            $rows->push([
                'Kategori' => 'Pembayaran Penyewaan',
                'Jenis Nilai' => 'Penerimaan Pembayaran - ' . $paymentType,
                'Kode Referensi' => $transaction?->transaction_code ?? '-',
                'Nama' => $transaction?->tenant?->name ?? '-',
                'Detail' => $paymentType
                    . ' | Metode: ' . ($payment->payment_method ?? '-'),
                'Nominal (Rp)' => (float) $payment->amount,
                'Status' => $payment->status,
                'Tanggal' => $date?->format('d-m-Y H:i') ?? '-',
            ]);
        }

        /*
         * 3. DATA BOOKING TIKET MENARA
         *
         * Booking tetap ditampilkan untuk seluruh status.
         * Hanya booking berstatus paid yang merupakan pendapatan.
         */
        $ticketBookings = TicketBooking::with([
            'user',
            'ticketSession',
        ])
            ->whereBetween(
                DB::raw('DATE(COALESCE(paid_at, created_at))'),
                [$this->startDate, $this->endDate]
            )
            ->latest()
            ->get();

        foreach ($ticketBookings as $booking) {
            $date = $booking->paid_at ?? $booking->created_at;

            $isPaid = $booking->payment_status === 'paid';

            $rows->push([
                'Kategori' => 'Booking Tiket',
                'Jenis Nilai' => $isPaid
                    ? 'Penerimaan Tiket'
                    : 'Nilai Booking - Belum Dibayar',
                'Kode Referensi' => $booking->order_code,
                'Nama' => $booking->buyer_name
                    ?? $booking->user?->name
                    ?? '-',
                'Detail' => $booking->quantity . ' tiket'
                    . ' | Kategori: ' . ($booking->visitor_category ?? '-'),
                'Nominal (Rp)' => (float) $booking->total_amount,
                'Status' => $booking->payment_status,
                'Tanggal' => $date?->format('d-m-Y H:i') ?? '-',
            ]);
        }

        return $rows;
    }
}

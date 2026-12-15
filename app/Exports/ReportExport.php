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
            'Kode',
            'Nama',
            'Detail',
            'Nominal',
            'Status',
            'Tanggal',
        ];
    }

    public function collection(): Collection
    {
        $rows = collect();

        // Data transaksi penyewaan lahan
        $transactions = Transaction::with('tenant')
            ->whereBetween(DB::raw('DATE(created_at)'), [
                $this->startDate,
                $this->endDate,
            ])
            ->latest()
            ->get();

        foreach ($transactions as $transaction) {
            $rows->push([
                'Transaksi Penyewaan',
                $transaction->transaction_code,
                $transaction->tenant?->name ?? '-',
                'Total tagihan: ' . $transaction->total_amount
                    . ' | DP: ' . $transaction->dp_amount,
                $transaction->total_amount,
                $transaction->status,
                $transaction->created_at?->format('d-m-Y H:i') ?? '-',
            ]);
        }

        // Data pembayaran penyewaan lahan
        $payments = Payment::with('transaction.tenant')
            ->whereBetween(
                DB::raw('DATE(COALESCE(payment_date, created_at))'),
                [$this->startDate, $this->endDate]
            )
            ->latest()
            ->get();

        foreach ($payments as $payment) {
            $transaction = $payment->transaction;
            $date = $payment->payment_date ?? $payment->created_at;

            $rows->push([
                'Pembayaran Penyewaan',
                $transaction?->transaction_code ?? '-',
                $transaction?->tenant?->name ?? '-',
                $payment->payment_type
                    . ' | Metode: ' . ($payment->payment_method ?? '-'),
                $payment->amount,
                $payment->status,
                $date?->format('d-m-Y H:i') ?? '-',
            ]);
        }

        // Data booking tiket
        $ticketBookings = TicketBooking::with(['user', 'ticketSession'])
            ->whereBetween(
                DB::raw('DATE(COALESCE(paid_at, created_at))'),
                [$this->startDate, $this->endDate]
            )
            ->latest()
            ->get();

        foreach ($ticketBookings as $booking) {
            $date = $booking->paid_at ?? $booking->created_at;

            $rows->push([
                'Booking Tiket',
                $booking->order_code,
                $booking->buyer_name
                    ?? $booking->user?->name
                    ?? '-',
                $booking->quantity . ' tiket'
                    . ' | Kategori: ' . ($booking->visitor_category ?? '-'),
                $booking->total_amount,
                $booking->payment_status,
                $date?->format('d-m-Y H:i') ?? '-',
            ]);
        }

        return $rows;
    }
}
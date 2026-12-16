<?php

namespace App\Http\Controllers;

use App\Models\TicketBooking;
use App\Services\TicketIssuanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(
        Request $request,
        TicketIssuanceService $ticketIssuance
    ) {
        $notification = $request->all();

        // 1. Validasi field wajib.
        $required = [
            'order_id',
            'status_code',
            'gross_amount',
            'signature_key',
            'transaction_status',
        ];

        foreach ($required as $field) {
            if (
                !isset($notification[$field]) ||
                $notification[$field] === ''
            ) {
                return response()->json([
                    'message' => "Missing field: {$field}",
                ], 422);
            }
        }

        // 2. Validasi signature.
        $signatureSecret = config(
            'services.midtrans.signature_key'
        );

        if (!$signatureSecret) {
            Log::error(
                'Midtrans signature secret key belum dikonfigurasi.'
            );

            return response()->json([
                'message' => 'Payment notification configuration error.',
            ], 500);
        }

        $expectedSignature = hash(
            'sha512',
            $notification['order_id'] .
            $notification['status_code'] .
            $notification['gross_amount'] .
            $signatureSecret
        );

        if (!hash_equals(
            $expectedSignature,
            $notification['signature_key']
        )) {
            Log::warning('Midtrans webhook signature tidak valid.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Invalid signature.',
            ], 403);
        }

        // 3. Validasi booking.
        $booking = TicketBooking::where(
            'order_code',
            $notification['order_id']
        )->first();

        if (!$booking) {
            Log::warning('Booking tidak ditemukan.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Booking tidak ditemukan.',
            ], 404);
        }

        // 4. Validasi nominal pembayaran.
        if (
            $this->amountToCents($notification['gross_amount']) !==
            $this->amountToCents($booking->total_amount)
        ) {
            Log::warning('Nominal Midtrans tidak sesuai booking.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Transaction amount mismatch.',
            ], 422);
        }

        // 5. Validasi merchant ID.
        $merchantId = config('services.midtrans.merchant_id');

        if (
            $merchantId &&
            (
                !isset($notification['merchant_id']) ||
                !hash_equals(
                    (string) $merchantId,
                    (string) $notification['merchant_id']
                )
            )
        ) {
            Log::warning('Merchant ID tidak valid.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Merchant ID mismatch.',
            ], 403);
        }

        // 6. Identifikasi status transaksi Midtrans.
        $status = $notification['transaction_status'];
        $fraudStatus = $notification['fraud_status'] ?? null;

        $isPaid = (string) $notification['status_code'] === '200'
            && (
                $status === 'settlement'
                || (
                    $status === 'capture'
                    && $fraudStatus === 'accept'
                )
            );

        $terminalStatus = match ($status) {
            'expire' => 'expired',
            'cancel' => 'cancelled',
            'deny', 'failure' => 'failed',
            default => null,
        };

        $shouldIssueTickets = false;
        $reconciliationRequired = false;

        // 7. Proses perubahan status dengan row locking.
        DB::transaction(function () use (
            $notification,
            $isPaid,
            $terminalStatus,
            &$shouldIssueTickets,
            &$reconciliationRequired
        ) {
            $lockedBooking = TicketBooking::where(
                'order_code',
                $notification['order_id']
            )->lockForUpdate()->firstOrFail();

            $currentStatus = $lockedBooking->payment_status;

            // Booking yang sudah dibayar tidak diproses ulang.
            if ($currentStatus === 'paid') {
                if ($isPaid) {
                    $shouldIssueTickets = true;
                    return;
                }

                // Status deny setelah paid dapat mengindikasikan reversal.
                if (
                    in_array(
                        $notification['transaction_status'],
                        ['deny', 'cancel', 'refund', 'partial_refund'],
                        true
                    )
                ) {
                    $reconciliationRequired = true;

                    Log::warning(
                        'Perubahan status transaksi setelah pembayaran berhasil.',
                        [
                            'order_id' => $notification['order_id'],
                            'midtrans_status' => $notification['transaction_status'],
                        ]
                    );
                }

                return;
            }

            // Booking terminal tidak boleh otomatis menjadi paid.
            if (in_array(
                $currentStatus,
                ['expired', 'cancelled', 'failed'],
                true
            )) {
                if ($isPaid) {
                    $reconciliationRequired = true;

                    Log::critical(
                        'Late payment terdeteksi. Perlu rekonsiliasi.',
                        [
                            'order_id' => $notification['order_id'],
                            'booking_status' => $currentStatus,
                            'midtrans_status' => $notification['transaction_status'],
                        ]
                    );
                }

                return;
            }

            // 8. Pembayaran berhasil.
            if ($isPaid && $currentStatus === 'pending') {
                $lockedBooking->update([
                    'payment_status' => 'paid',
                    'payment_reference' =>
                        $notification['transaction_id'] ?? null,
                    'paid_at' => now(),
                ]);

                $shouldIssueTickets = true;

                return;
            }

            // 9. Pembayaran belum berhasil / terminal.
            if (
                $terminalStatus &&
                $currentStatus === 'pending'
            ) {
                $session = $lockedBooking->ticketSession()
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $session->booked_quota <
                    $lockedBooking->quantity
                ) {
                    throw new \RuntimeException(
                        'Booked quota tidak konsisten dengan jumlah booking.'
                    );
                }

                $session->decrement(
                    'booked_quota',
                    $lockedBooking->quantity
                );

                $lockedBooking->update([
                    'payment_status' => $terminalStatus,
                    'payment_reference' =>
                        $notification['transaction_id'] ?? null,
                ]);
            }
        });

        // 10. Penerbitan tiket.
        if ($shouldIssueTickets) {
            $ticketIssuance->issue(
                TicketBooking::where(
                    'order_code',
                    $notification['order_id']
                )->firstOrFail()
            );
        }

        // 11. Respons webhook.
        if ($reconciliationRequired) {
            return response()->json([
                'message' => 'Payment requires manual reconciliation.',
            ], 200);
        }

        return response()->json([
            'message' => 'Notification processed.',
        ], 200);
    }

    /**
     * Konversi nominal ke satuan terkecil untuk perbandingan.
     */
    private function amountToCents(string|int|float $amount): int
    {
        $amount = (string) $amount;

        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new \InvalidArgumentException(
                'Format nominal transaksi tidak valid.'
            );
        }

        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            '0'
        );

        $fraction = str_pad($fraction, 2, '0');

        return ((int) $whole * 100) + (int) $fraction;
    }
}

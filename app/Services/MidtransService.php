<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;
use InvalidArgumentException;

class MidtransService
{
    public function __construct()
    {
        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');

        if (empty($serverKey)) {
            throw new RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        Config::$serverKey = $serverKey;
        Config::$clientKey = $clientKey;

        Config::$isProduction = (bool) config(
            'services.midtrans.is_production'
        );

        Config::$isSanitized = (bool) config(
            'services.midtrans.is_sanitized'
        );

        Config::$is3ds = (bool) config(
            'services.midtrans.is_3ds'
        );
    }

    /**
     * Membuat Snap Token untuk transaksi pembayaran.
     */
    public function createTransaction(array $params): string
    {
        return Snap::getSnapToken($params);
    }

    /**
     * Mengambil status transaksi terbaru dari Midtrans.
     */
    public function getTransactionStatus(string $orderId): mixed
    {
        if (trim($orderId) === '') {
            throw new InvalidArgumentException(
                'Order ID tidak boleh kosong.'
            );
        }

        return Transaction::status($orderId);
    }
}

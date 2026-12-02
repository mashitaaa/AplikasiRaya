<?php

namespace App\Libraries;

use App\Models\PaymentModel;

/**
 * Simulasi payment gateway (sandbox).
 * Pada sistem nyata bagian ini diganti SDK Midtrans/Xendit; alurnya sama:
 *   1) aplikasi membuat charge -> gateway mengembalikan kode bayar (VA / QRIS / deeplink),
 *   2) customer membayar,
 *   3) gateway mengirim notifikasi (webhook) bertanda tangan HMAC ke aplikasi,
 *   4) aplikasi memverifikasi signature lalu menerbitkan e-ticket.
 */
class PaymentGateway
{
    public static function serverKey(): string
    {
        return (string) (env('payment.serverKey') ?: 'RAYA-SANDBOX-SERVER-KEY');
    }

    /** Buat charge baru untuk sebuah pesanan. */
    public function charge(array $order, string $method): array
    {
        $prefix = ['va_bca' => '12608', 'va_mandiri' => '88908', 'transfer' => '1410'];
        $payCode = match ($method) {
            'qris'    => 'QRIS-' . strtoupper(bin2hex(random_bytes(6))),
            'ewallet' => 'EW-' . strtoupper(bin2hex(random_bytes(5))),
            default   => ($prefix[$method] ?? '9000') . substr(preg_replace('/\D/', '', $order['buyer_phone']) . '0000000000', 0, 10),
        };

        $data = [
            'order_id'  => $order['id'],
            'method'    => $method,
            'reference' => 'PAY-' . $order['code'] . '-' . strtoupper(bin2hex(random_bytes(2))),
            'pay_code'  => $payCode,
            'amount'    => $order['total'],
            'status'    => 'pending',
        ];
        model(PaymentModel::class)->insert($data);
        $data['id'] = model(PaymentModel::class)->getInsertID();

        return $data;
    }

    public static function sign(string $reference, string $status, string $amount): string
    {
        return hash_hmac('sha256', $reference . '|' . $status . '|' . number_format((float) $amount, 2, '.', ''), self::serverKey());
    }

    public static function verify(string $reference, string $status, string $amount, string $signature): bool
    {
        return hash_equals(self::sign($reference, $status, $amount), $signature);
    }
}

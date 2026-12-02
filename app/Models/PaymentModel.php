<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['order_id', 'method', 'reference', 'pay_code', 'amount', 'status', 'paid_at'];
    protected $useTimestamps = true;

    public const METHODS = [
        'va_bca'     => ['label' => 'Virtual Account BCA',     'icon' => 'bi-bank',            'group' => 'Virtual Account'],
        'va_mandiri' => ['label' => 'Virtual Account Mandiri', 'icon' => 'bi-bank2',           'group' => 'Virtual Account'],
        'qris'       => ['label' => 'QRIS',                    'icon' => 'bi-qr-code',         'group' => 'QRIS'],
        'ewallet'    => ['label' => 'E-Wallet (GoPay/OVO/DANA)', 'icon' => 'bi-wallet2',       'group' => 'E-Wallet'],
        'transfer'   => ['label' => 'Transfer Bank',           'icon' => 'bi-arrow-left-right', 'group' => 'Transfer Bank'],
    ];

    public static function label(string $m): string
    {
        return self::METHODS[$m]['label'] ?? strtoupper($m);
    }
}

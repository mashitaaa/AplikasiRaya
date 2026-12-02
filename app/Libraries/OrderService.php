<?php

namespace App\Libraries;

use App\Models\EventModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\TicketModel;
use App\Models\TicketTypeModel;
use RuntimeException;

/**
 * Logika bisnis pemesanan tiket:
 *  - membuat pesanan + mengunci (reserve) kuota secara atomik,
 *  - melepas kuota saat pesanan kedaluwarsa/dibatalkan,
 *  - menandai lunas & menerbitkan e-ticket (QR code) setelah pembayaran terverifikasi.
 */
class OrderService
{
    public const PAYMENT_WINDOW = 1800; // 30 menit batas bayar
    public const SERVICE_FEE    = 2500; // biaya layanan per transaksi

    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /**
     * @param array $items [ticket_type_id => qty]
     * @param array $buyer ['name','email','phone']
     */
    public function create(int $userId, int $eventId, array $items, array $buyer): array
    {
        $event = model(EventModel::class)->find($eventId);
        if (! $event || $event['status'] !== 'published' || strtotime($event['start_at']) < time()) {
            throw new RuntimeException('Event tidak tersedia untuk dipesan.');
        }

        $items = array_filter(array_map('intval', $items), static fn ($q) => $q > 0);
        if ($items === []) {
            throw new RuntimeException('Pilih minimal satu tiket.');
        }

        $ttModel = model(TicketTypeModel::class);
        $lines   = [];
        $subtotal = 0;
        foreach ($items as $ttId => $qty) {
            $tt = $ttModel->where('event_id', $eventId)->find((int) $ttId);
            if (! $tt) {
                throw new RuntimeException('Jenis tiket tidak valid.');
            }
            if ($qty > (int) $tt['max_per_order']) {
                throw new RuntimeException("Maksimal {$tt['max_per_order']} tiket {$tt['name']} per transaksi.");
            }
            $lines[]   = ['tt' => $tt, 'qty' => $qty, 'subtotal' => $tt['price'] * $qty];
            $subtotal += $tt['price'] * $qty;
        }

        $fee   = $subtotal > 0 ? self::SERVICE_FEE : 0;
        $this->db->transBegin();
        try {
            // Reserve kuota secara atomik: hanya berhasil bila sisa kuota mencukupi.
            foreach ($lines as $l) {
                $this->db->query(
                    'UPDATE ticket_types SET sold = sold + ? WHERE id = ? AND sold + ? <= quota',
                    [$l['qty'], $l['tt']['id'], $l['qty']]
                );
                if ($this->db->affectedRows() !== 1) {
                    throw new RuntimeException("Kuota tiket {$l['tt']['name']} tidak mencukupi.");
                }
            }

            $orders = model(OrderModel::class);
            $code   = $this->generateCode();
            $orders->insert([
                'code'        => $code,
                'user_id'     => $userId,
                'event_id'    => $eventId,
                'buyer_name'  => $buyer['name'],
                'buyer_email' => $buyer['email'],
                'buyer_phone' => $buyer['phone'],
                'subtotal'    => $subtotal,
                'service_fee' => $fee,
                'total'       => $subtotal + $fee,
                'status'      => 'pending',
                'expires_at'  => date('Y-m-d H:i:s', time() + self::PAYMENT_WINDOW),
            ]);
            $orderId = $orders->getInsertID();

            foreach ($lines as $l) {
                model(OrderItemModel::class)->insert([
                    'order_id' => $orderId, 'ticket_type_id' => $l['tt']['id'], 'qty' => $l['qty'],
                    'price' => $l['tt']['price'], 'subtotal' => $l['subtotal'],
                ]);
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e instanceof RuntimeException ? $e : new RuntimeException('Gagal membuat pesanan: ' . $e->getMessage());
        }

        $order = $orders->find($orderId);
        // Tiket gratis langsung diterbitkan tanpa pembayaran.
        if ((float) $order['total'] === 0.0) {
            $this->markPaid($orderId, 'free', 'FREE-' . $code);
            $order = $orders->find($orderId);
        }

        return $order;
    }

    /** Tandai pesanan lunas lalu terbitkan e-ticket (idempoten). */
    public function markPaid(int $orderId, ?string $method = null, ?string $reference = null): void
    {
        $orders = model(OrderModel::class);
        $order  = $orders->find($orderId);
        if (! $order || $order['status'] === 'paid') {
            return;
        }
        if ($order['status'] !== 'pending') {
            throw new RuntimeException('Pesanan sudah tidak aktif (' . $order['status'] . ').');
        }

        $this->db->transBegin();
        try {
            $now = date('Y-m-d H:i:s');
            $orders->update($orderId, ['status' => 'paid', 'paid_at' => $now]);

            if ($method === 'free') {
                model(PaymentModel::class)->insert([
                    'order_id' => $orderId, 'method' => 'free', 'reference' => $reference, 'amount' => 0,
                    'status' => 'success', 'paid_at' => $now,
                ]);
            }

            $items   = model(OrderItemModel::class)->where('order_id', $orderId)->findAll();
            $tickets = model(TicketModel::class);
            foreach ($items as $it) {
                for ($i = 0; $i < (int) $it['qty']; $i++) {
                    $tickets->insert([
                        'code'           => 'ET-' . strtoupper(bin2hex(random_bytes(5))),
                        'order_id'       => $orderId,
                        'event_id'       => $order['event_id'],
                        'ticket_type_id' => $it['ticket_type_id'],
                        'holder_name'    => $order['buyer_name'],
                        'status'         => 'valid',
                    ]);
                }
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }

    /** Batalkan/kedaluwarsakan pesanan pending dan kembalikan kuota. */
    public function release(int $orderId, string $status = 'expired'): void
    {
        $order = model(OrderModel::class)->find($orderId);
        if (! $order || $order['status'] !== 'pending') {
            return;
        }
        $this->db->transStart();
        model(OrderModel::class)->update($orderId, ['status' => $status]);
        foreach (model(OrderItemModel::class)->where('order_id', $orderId)->findAll() as $it) {
            $this->db->query('UPDATE ticket_types SET sold = sold - ? WHERE id = ? AND sold >= ?', [$it['qty'], $it['ticket_type_id'], $it['qty']]);
        }
        $this->db->table('payments')->where('order_id', $orderId)->where('status', 'pending')
            ->update(['status' => $status === 'cancelled' ? 'failed' : 'expired', 'updated_at' => date('Y-m-d H:i:s')]);
        $this->db->transComplete();
    }

    /** Lepas semua pesanan pending yang sudah melewati batas waktu bayar. */
    public function expireOverdue(): int
    {
        $rows = model(OrderModel::class)->where('status', 'pending')->where('expires_at <', date('Y-m-d H:i:s'))->findAll();
        foreach ($rows as $r) {
            $this->release((int) $r['id']);
        }

        return count($rows);
    }

    protected function generateCode(): string
    {
        do {
            $code = 'RYA' . date('ymd') . strtoupper(bin2hex(random_bytes(2)));
        } while (model(OrderModel::class)->where('code', $code)->countAllResults() > 0);

        return $code;
    }
}

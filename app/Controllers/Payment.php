<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Libraries\PaymentGateway;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\TicketModel;
use RuntimeException;

class Payment extends BaseController
{
    /** Ambil pesanan milik customer yang sedang login */
    protected function ownOrder(string $code): array
    {
        $order = model(OrderModel::class)->withEvent()->where('orders.code', $code)
            ->where('orders.user_id', $this->user()['id'])->first();
        if (! $order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $order;
    }

    protected function items(int $orderId): array
    {
        return model(OrderItemModel::class)->select('order_items.*, ticket_types.name')
            ->join('ticket_types', 'ticket_types.id = order_items.ticket_type_id')
            ->where('order_id', $orderId)->findAll();
    }

    /** Langkah 4a: pilih metode pembayaran */
    public function choose(string $code)
    {
        $order = $this->ownOrder($code);
        if ($order['status'] !== 'pending') {
            return redirect()->to($order['status'] === 'paid' ? "/order/{$code}/success" : '/my/orders');
        }

        return view('customer/pay_choose', [
            'title' => 'Pembayaran | Raya', 'order' => $order, 'items' => $this->items((int) $order['id']),
            'methods' => PaymentModel::METHODS,
        ]);
    }

    /** Langkah 4b: buat charge ke payment gateway */
    public function charge(string $code)
    {
        $order  = $this->ownOrder($code);
        $method = (string) $this->request->getPost('method');
        if ($order['status'] !== 'pending' || ! isset(PaymentModel::METHODS[$method])) {
            return redirect()->back()->with('error', 'Metode pembayaran tidak valid.');
        }
        // Satu pesanan hanya punya satu tagihan aktif.
        db_connect()->table('payments')->where(['order_id' => $order['id'], 'status' => 'pending'])
            ->update(['status' => 'failed', 'updated_at' => date('Y-m-d H:i:s')]);
        (new PaymentGateway())->charge($order, $method);

        return redirect()->to("/order/{$code}/instruction");
    }

    /** Instruksi bayar (nomor VA / QRIS) + hitung mundur */
    public function instruction(string $code)
    {
        $order   = $this->ownOrder($code);
        $payment = model(PaymentModel::class)->where('order_id', $order['id'])->orderBy('id', 'DESC')->first();
        if ($order['status'] === 'paid') {
            return redirect()->to("/order/{$code}/success");
        }
        if (! $payment || $order['status'] !== 'pending') {
            return redirect()->to("/order/{$code}/pay");
        }

        return view('customer/pay_instruction', [
            'title' => 'Selesaikan Pembayaran | Raya', 'order' => $order, 'payment' => $payment,
            'items' => $this->items((int) $order['id']),
        ]);
    }

    /**
     * Tombol "Simulasikan Pembayaran" di sandbox: meniru gateway yang
     * mengirim notifikasi bertanda tangan ke endpoint webhook.
     */
    public function simulate(string $reference)
    {
        $payment = model(PaymentModel::class)->where('reference', $reference)->first();
        $order   = $payment ? $this->ownOrder(model(OrderModel::class)->find($payment['order_id'])['code']) : null;
        if (! $payment || ! $order) {
            return redirect()->to('/my/orders');
        }
        $payload = [
            'reference' => $payment['reference'],
            'status'    => 'success',
            'amount'    => number_format((float) $payment['amount'], 2, '.', ''),
        ];
        $payload['signature'] = PaymentGateway::sign($payload['reference'], $payload['status'], $payload['amount']);

        try {
            $this->processNotification($payload);
        } catch (RuntimeException $e) {
            return redirect()->to('/my/orders')->with('error', $e->getMessage());
        }

        return redirect()->to('/order/' . $order['code'] . '/success');
    }

    /** Endpoint notifikasi (webhook) dari payment gateway */
    public function webhook()
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        try {
            $result = $this->processNotification((array) $payload);
        } catch (RuntimeException $e) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => $e->getMessage()]);
        }

        return $this->response->setJSON(['ok' => true, 'order_status' => $result]);
    }

    /** Langkah 5: verifikasi pembayaran -> terbitkan e-ticket */
    protected function processNotification(array $p): string
    {
        foreach (['reference', 'status', 'amount', 'signature'] as $k) {
            if (empty($p[$k])) {
                throw new RuntimeException("Field {$k} wajib diisi.");
            }
        }
        if (! PaymentGateway::verify($p['reference'], $p['status'], $p['amount'], $p['signature'])) {
            throw new RuntimeException('Signature tidak valid.');
        }
        $payments = model(PaymentModel::class);
        $payment  = $payments->where('reference', $p['reference'])->first();
        if (! $payment) {
            throw new RuntimeException('Referensi pembayaran tidak ditemukan.');
        }
        if (abs((float) $payment['amount'] - (float) $p['amount']) > 0.001) {
            throw new RuntimeException('Nominal pembayaran tidak sesuai.');
        }
        if ($payment['status'] === 'success') {
            return 'paid'; // idempoten: notifikasi ganda diabaikan
        }
        $order = model(OrderModel::class)->find($payment['order_id']);
        if ($order['status'] !== 'pending') {
            throw new RuntimeException('Pesanan sudah ' . $order['status'] . '.');
        }

        if ($p['status'] === 'success') {
            $payments->update($payment['id'], ['status' => 'success', 'paid_at' => date('Y-m-d H:i:s')]);
            (new OrderService())->markPaid((int) $order['id']);

            return 'paid';
        }
        $payments->update($payment['id'], ['status' => 'failed']);

        return 'pending';
    }

    /** Langkah 6: e-ticket diterima */
    public function success(string $code)
    {
        $order = $this->ownOrder($code);
        if ($order['status'] !== 'paid') {
            return redirect()->to("/order/{$code}/pay");
        }

        return view('customer/success', [
            'title'   => 'Pembayaran Berhasil | Raya', 'order' => $order,
            'payment' => model(PaymentModel::class)->where(['order_id' => $order['id'], 'status' => 'success'])->first(),
            'tickets' => model(TicketModel::class)->detailed()->where('tickets.order_id', $order['id'])->findAll(),
        ]);
    }

    public function cancel(string $code)
    {
        $order = $this->ownOrder($code);
        (new OrderService())->release((int) $order['id'], 'cancelled');

        return redirect()->to('/my/orders')->with('success', 'Pesanan ' . $code . ' dibatalkan.');
    }
}

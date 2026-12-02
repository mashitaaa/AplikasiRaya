<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Libraries\OrderService;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\TicketModel;

class Orders extends BaseController
{
    public function index()
    {
        $m = model(OrderModel::class)->withEvent()->orderBy('orders.created_at', 'DESC');
        if (! $this->isAdmin()) {
            $m->where('events.organizer_id', $this->user()['id']);
        }
        $status = (string) $this->request->getGet('status');
        $q      = trim((string) $this->request->getGet('q'));
        if ($status !== '') {
            $m->where('orders.status', $status);
        }
        if ($q !== '') {
            $m->groupStart()->like('orders.code', $q)->orLike('orders.buyer_name', $q)->orLike('orders.buyer_email', $q)->groupEnd();
        }

        return view('panel/orders/index', ['title' => 'Transaksi', 'orders' => $m->paginate(15), 'pager' => $m->pager, 'status' => $status, 'q' => $q]);
    }

    protected function find(string $code): ?array
    {
        $o = model(OrderModel::class)->withEvent()->where('orders.code', $code)->first();

        return $o && $this->canManageEvent($o) ? $o : null;
    }

    public function show(string $code)
    {
        $order = $this->find($code);
        if (! $order) {
            return redirect()->to('/panel/orders')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('panel/orders/show', [
            'title'    => 'Transaksi ' . $code, 'order' => $order,
            'items'    => model(OrderItemModel::class)->select('order_items.*, ticket_types.name')->join('ticket_types', 'ticket_types.id=order_items.ticket_type_id')->where('order_id', $order['id'])->findAll(),
            'payments' => model(PaymentModel::class)->where('order_id', $order['id'])->orderBy('id', 'DESC')->findAll(),
            'tickets'  => model(TicketModel::class)->where('order_id', $order['id'])->findAll(),
        ]);
    }

    public function cancel(string $code)
    {
        if ($order = $this->find($code)) {
            (new OrderService())->release((int) $order['id'], 'cancelled');
        }

        return redirect()->back()->with('success', 'Transaksi dibatalkan dan kuota dikembalikan.');
    }

    /** Konfirmasi manual (mis. transfer bank yang dicek admin) */
    public function confirm(string $code)
    {
        $order = $this->find($code);
        if (! $order || ! $this->isAdmin()) {
            return redirect()->back()->with('error', 'Hanya admin yang dapat mengonfirmasi pembayaran manual.');
        }
        $pay = model(PaymentModel::class)->where(['order_id' => $order['id'], 'status' => 'pending'])->first();
        if ($pay) {
            model(PaymentModel::class)->update($pay['id'], ['status' => 'success', 'paid_at' => date('Y-m-d H:i:s')]);
        }
        try {
            (new OrderService())->markPaid((int) $order['id']);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pembayaran dikonfirmasi, e-ticket diterbitkan.');
    }
}

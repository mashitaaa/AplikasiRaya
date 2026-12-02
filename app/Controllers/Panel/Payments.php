<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\PaymentModel;

class Payments extends BaseController
{
    public function index()
    {
        $m = model(PaymentModel::class)->select('payments.*, orders.code AS order_code, orders.buyer_name, events.title AS event_title')
            ->join('orders', 'orders.id = payments.order_id')->join('events', 'events.id = orders.event_id')
            ->orderBy('payments.created_at', 'DESC');
        if (! $this->isAdmin()) {
            $m->where('events.organizer_id', $this->user()['id']);
        }
        if ($s = $this->request->getGet('status')) {
            $m->where('payments.status', $s);
        }
        if ($me = $this->request->getGet('method')) {
            $m->where('payments.method', $me);
        }

        $db  = db_connect();
        $own = $this->isAdmin() ? '' : ' AND e.organizer_id=' . (int) $this->user()['id'];
        $byMethod = $db->query("SELECT p.method, COUNT(*) n, SUM(p.amount) total FROM payments p JOIN orders o ON o.id=p.order_id JOIN events e ON e.id=o.event_id
            WHERE p.status='success' {$own} GROUP BY p.method ORDER BY total DESC")->getResultArray();

        return view('panel/payments', ['title' => 'Pembayaran', 'payments' => $m->paginate(15), 'pager' => $m->pager, 'byMethod' => $byMethod]);
    }
}

<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\TicketModel;

class Account extends BaseController
{
    public function orders()
    {
        $orders = model(OrderModel::class)->withEvent()->where('orders.user_id', $this->user()['id'])
            ->orderBy('orders.created_at', 'DESC')->findAll();

        return view('customer/orders', ['title' => 'Pesanan Saya | Raya', 'orders' => $orders]);
    }

    public function tickets()
    {
        $tickets = model(TicketModel::class)->detailed()->where('orders.user_id', $this->user()['id'])
            ->orderBy('events.start_at', 'ASC')->findAll();

        return view('customer/tickets', ['title' => 'Tiket Saya | Raya', 'tickets' => $tickets]);
    }

    public function ticket(string $code)
    {
        $ticket = model(TicketModel::class)->detailed()->where('tickets.code', $code)
            ->where('orders.user_id', $this->user()['id'])->first();
        if (! $ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('customer/eticket', ['title' => 'E-Ticket ' . $code, 'ticket' => $ticket]);
    }
}

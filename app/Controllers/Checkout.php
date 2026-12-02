<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use App\Models\EventModel;
use App\Models\TicketTypeModel;
use RuntimeException;

class Checkout extends BaseController
{
    /** Langkah 2: simpan pilihan tiket dari halaman detail event */
    public function start()
    {
        $eventId = (int) $this->request->getPost('event_id');
        $qty     = array_filter(array_map('intval', (array) $this->request->getPost('qty')), static fn ($q) => $q > 0);
        $event   = model(EventModel::class)->find($eventId);
        if (! $event) {
            return redirect()->to('/event');
        }
        if ($qty === []) {
            return redirect()->back()->with('error', 'Pilih minimal satu tiket terlebih dahulu.');
        }
        session()->set('cart', ['event_id' => $eventId, 'qty' => $qty]);

        return redirect()->to('/checkout');
    }

    /** Langkah 3: isi data pemesan & ringkasan */
    public function index()
    {
        $cart = session('cart');
        if (! $cart) {
            return redirect()->to('/event');
        }
        $event = model(EventModel::class)->withSummary()->where('events.id', $cart['event_id'])->first();
        $lines = [];
        $sub   = 0;
        foreach ($cart['qty'] as $ttId => $q) {
            $tt = model(TicketTypeModel::class)->find($ttId);
            if ($tt) {
                $lines[] = ['tt' => $tt, 'qty' => $q, 'subtotal' => $tt['price'] * $q];
                $sub += $tt['price'] * $q;
            }
        }

        return view('customer/checkout', [
            'title' => 'Checkout | Raya', 'event' => $event, 'lines' => $lines, 'subtotal' => $sub,
            'fee'   => $sub > 0 ? OrderService::SERVICE_FEE : 0, 'user' => $this->user(),
        ]);
    }

    public function place()
    {
        $cart = session('cart');
        if (! $cart) {
            return redirect()->to('/event');
        }
        $rules = [
            'buyer_name'  => 'required|min_length[3]',
            'buyer_email' => 'required|valid_email',
            'buyer_phone' => 'required|numeric|min_length[10]',
            'agree'       => 'required',
        ];
        if (! $this->validate($rules, ['agree' => ['required' => 'Setujui syarat & ketentuan terlebih dahulu.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $order = (new OrderService())->create((int) $this->user()['id'], (int) $cart['event_id'], $cart['qty'], [
                'name'  => $this->request->getPost('buyer_name'),
                'email' => $this->request->getPost('buyer_email'),
                'phone' => $this->request->getPost('buyer_phone'),
            ]);
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        session()->remove('cart');

        if ($order['status'] === 'paid') {
            return redirect()->to('/order/' . $order['code'] . '/success');
        }

        return redirect()->to('/order/' . $order['code'] . '/pay');
    }
}

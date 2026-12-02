<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\EventModel;

class Home extends BaseController
{
    public function index()
    {
        $events = model(EventModel::class);

        return view('public/home', [
            'title'      => 'Raya | Temukan, Pesan, dan Nikmati Event Favoritmu',
            'categories' => model(CategoryModel::class)->findAll(),
            'popular'    => $events->published()->where('events.start_at >=', date('Y-m-d H:i:s'))
                ->orderBy('(SELECT SUM(sold) FROM ticket_types t2 WHERE t2.event_id = events.id)', 'DESC', false)
                ->findAll(8),
            'stats'      => [
                'events'  => model(EventModel::class)->where('status', 'published')->countAllResults(),
                'tickets' => db_connect()->table('tickets')->countAllResults(),
                'users'   => db_connect()->table('users')->where('role', 'customer')->countAllResults(),
            ],
        ]);
    }

    public function howto()
    {
        return view('public/howto', ['title' => 'Cara Beli Tiket | Raya']);
    }
}

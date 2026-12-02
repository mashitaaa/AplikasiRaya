<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class Events extends BaseController
{
    public function index()
    {
        $q    = trim((string) $this->request->getGet('q'));
        $cat  = (string) $this->request->getGet('kategori');
        $sort = (string) $this->request->getGet('urut');

        $m = model(EventModel::class)->published()->where('events.start_at >=', date('Y-m-d H:i:s'));
        if ($q !== '') {
            $m->groupStart()->like('events.title', $q)->orLike('events.venue', $q)->orLike('events.city', $q)->groupEnd();
        }
        if ($cat !== '') {
            $m->where('categories.slug', $cat);
        }
        match ($sort) {
            'termurah' => $m->orderBy('min_price', 'ASC'),
            'termahal' => $m->orderBy('min_price', 'DESC'),
            default    => $m->orderBy('events.start_at', 'ASC'),
        };

        return view('public/events', [
            'title'      => 'Jelajahi Event | Raya',
            'events'     => $m->paginate(9),
            'pager'      => $m->pager,
            'categories' => model(CategoryModel::class)->findAll(),
            'q' => $q, 'cat' => $cat, 'sort' => $sort,
        ]);
    }

    public function show(string $slug)
    {
        $event = model(EventModel::class)->withSummary()->where('events.slug', $slug)->first();
        if (! $event || ! in_array($event['status'], ['published', 'finished'], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('public/event_detail', [
            'title'   => $event['title'] . ' | Raya',
            'event'   => $event,
            'types'   => model(TicketTypeModel::class)->where('event_id', $event['id'])->orderBy('price')->findAll(),
            'related' => model(EventModel::class)->published()->where('events.category_id', $event['category_id'])
                ->where('events.id !=', $event['id'])->where('events.start_at >=', date('Y-m-d H:i:s'))->findAll(3),
            'open'    => $event['status'] === 'published' && strtotime($event['start_at']) > time(),
        ]);
    }
}

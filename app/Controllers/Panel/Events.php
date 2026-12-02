<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\TicketModel;
use App\Models\TicketTypeModel;
use App\Models\UserModel;

class Events extends BaseController
{
    public function index()
    {
        $m = model(EventModel::class)->withSummary()
            ->select('(SELECT SUM(sold) FROM ticket_types t3 WHERE t3.event_id = events.id) AS sold, (SELECT SUM(quota) FROM ticket_types t4 WHERE t4.event_id = events.id) AS quota')
            ->orderBy('events.start_at', 'DESC');
        if (! $this->isAdmin()) {
            $m->where('events.organizer_id', $this->user()['id']);
        }
        if ($s = $this->request->getGet('status')) {
            $m->where('events.status', $s);
        }

        return view('panel/events/index', ['title' => 'Kelola Event', 'events' => $m->findAll(), 'status' => $s]);
    }

    public function new()
    {
        return view('panel/events/form', $this->formData(null, []));
    }

    public function edit(int $id)
    {
        $event = model(EventModel::class)->find($id);
        if (! $this->canManageEvent($event)) {
            return redirect()->to('/panel/events')->with('error', 'Event tidak ditemukan.');
        }

        return view('panel/events/form', $this->formData($event, model(TicketTypeModel::class)->where('event_id', $id)->findAll()));
    }

    protected function formData(?array $event, array $types): array
    {
        return [
            'title'      => $event ? 'Edit Event' : 'Tambah Event',
            'event'      => $event, 'types' => $types,
            'categories' => model(CategoryModel::class)->findAll(),
            'organizers' => $this->isAdmin() ? model(UserModel::class)->where('role', 'organizer')->findAll() : [],
        ];
    }

    public function show(int $id)
    {
        $event = model(EventModel::class)->withSummary()->where('events.id', $id)->first();
        if (! $this->canManageEvent($event)) {
            return redirect()->to('/panel/events')->with('error', 'Event tidak ditemukan.');
        }

        return view('panel/events/show', [
            'title'     => $event['title'], 'event' => $event,
            'types'     => model(TicketTypeModel::class)->where('event_id', $id)->findAll(),
            'attendees' => model(TicketModel::class)->detailed()->where('tickets.event_id', $id)->orderBy('tickets.id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        $event = model(EventModel::class)->find($id);
        if (! $this->canManageEvent($event)) {
            return redirect()->to('/panel/events');
        }

        return $this->save($event);
    }

    protected function save(?array $event)
    {
        $rules = [
            'title'       => 'required|min_length[5]|max_length[150]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'venue'       => 'required', 'city' => 'required',
            'start_at'    => 'required|valid_date',
            'end_at'      => 'permit_empty|valid_date',
            'status'      => 'required|in_list[draft,published,finished,cancelled]',
            'banner'      => 'permit_empty|is_image[banner]|max_size[banner,2048]',
            'tt_name.*'   => 'required',
            'tt_price.*'  => 'required|numeric|greater_than_equal_to[0]',
            'tt_quota.*'  => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules, ['tt_name.*' => ['required' => 'Nama jenis tiket wajib diisi.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $names = (array) $this->request->getPost('tt_name');
        if ($names === []) {
            return redirect()->back()->withInput()->with('error', 'Tambahkan minimal satu jenis tiket.');
        }

        $p    = $this->request->getPost();
        $data = [
            'title' => $p['title'], 'category_id' => $p['category_id'], 'description' => $p['description'] ?? '',
            'venue' => $p['venue'], 'city' => $p['city'], 'status' => $p['status'],
            'start_at' => date('Y-m-d H:i:s', strtotime($p['start_at'])),
            'end_at'   => ! empty($p['end_at']) ? date('Y-m-d H:i:s', strtotime($p['end_at'])) : null,
            'organizer_id' => $this->isAdmin() && ! empty($p['organizer_id']) ? $p['organizer_id'] : ($event['organizer_id'] ?? $this->user()['id']),
        ];
        $file = $this->request->getFile('banner');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'uploads/events', $name);
            $data['banner'] = 'uploads/events/' . $name;
        }

        $events = model(EventModel::class);
        $db     = db_connect();
        $db->transStart();
        if ($event) {
            $events->update($event['id'], $data);
            $eventId = (int) $event['id'];
        } else {
            $data['slug'] = url_title(strtolower($p['title']), '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $events->insert($data);
            $eventId = (int) $events->getInsertID();
        }

        // Sinkronisasi jenis tiket
        $tt   = model(TicketTypeModel::class);
        $ids  = (array) ($p['tt_id'] ?? []);
        $keep = [];
        foreach ($names as $i => $name) {
            $row = [
                'event_id' => $eventId, 'name' => $name, 'description' => $p['tt_desc'][$i] ?? null,
                'price' => $p['tt_price'][$i], 'quota' => $p['tt_quota'][$i], 'max_per_order' => $p['tt_max'][$i] ?? 5,
            ];
            $existing = ! empty($ids[$i]) ? $tt->where('event_id', $eventId)->find((int) $ids[$i]) : null;
            if ($existing) {
                $row['quota'] = max((int) $row['quota'], (int) $existing['sold']); // kuota tak boleh < terjual
                $tt->update($existing['id'], $row);
                $keep[] = (int) $existing['id'];
            } else {
                $tt->insert($row);
                $keep[] = (int) $tt->getInsertID();
            }
        }
        // Hapus jenis tiket yang dibuang (hanya bila belum terjual)
        foreach ($tt->where('event_id', $eventId)->findAll() as $old) {
            if (! in_array((int) $old['id'], $keep, true) && (int) $old['sold'] === 0) {
                $tt->delete($old['id']);
            }
        }
        $db->transComplete();

        return redirect()->to('/panel/events/' . $eventId)->with('success', 'Event berhasil disimpan.');
    }

    public function delete(int $id)
    {
        $event = model(EventModel::class)->find($id);
        if (! $this->canManageEvent($event)) {
            return redirect()->to('/panel/events');
        }
        if (db_connect()->table('orders')->where('event_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Event sudah memiliki transaksi, ubah status menjadi "cancelled" alih-alih menghapus.');
        }
        model(EventModel::class)->delete($id);

        return redirect()->to('/panel/events')->with('success', 'Event dihapus.');
    }
}

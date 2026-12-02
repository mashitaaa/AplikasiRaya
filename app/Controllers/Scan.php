<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketModel;

/**
 * Validasi e-ticket di lokasi acara oleh petugas (Ticket Officer).
 */
class Scan extends BaseController
{
    public function index()
    {
        $events = model(EventModel::class)->withSummary()->whereIn('events.status', ['published', 'finished'])
            ->orderBy('events.start_at', 'ASC');
        if (($this->user()['role'] ?? '') === 'organizer') {
            $events->where('events.organizer_id', $this->user()['id']);
        }
        $recent = model(TicketModel::class)->detailed()->where('tickets.status', 'used')
            ->orderBy('tickets.checked_in_at', 'DESC')->findAll(8);

        return view('officer/scan', ['title' => 'Validasi Tiket | Raya', 'events' => $events->findAll(), 'recent' => $recent]);
    }

    protected function lookup(): array
    {
        $code    = strtoupper(trim((string) $this->request->getPost('code')));
        $eventId = (int) $this->request->getPost('event_id');
        $ticket  = model(TicketModel::class)->detailed()->where('tickets.code', $code)->first();

        if (! $ticket) {
            return ['ok' => false, 'state' => 'invalid', 'message' => 'Kode tiket tidak ditemukan.'];
        }
        if (($this->user()['role'] ?? '') === 'organizer' && (int) $ticket['organizer_id'] !== (int) $this->user()['id']) {
            return ['ok' => false, 'state' => 'invalid', 'message' => 'Tiket bukan milik event Anda.'];
        }
        $info = [
            'code' => $ticket['code'], 'holder' => $ticket['holder_name'], 'event' => $ticket['event_title'],
            'type' => $ticket['type_name'], 'order' => $ticket['order_code'],
            'checked_in_at' => $ticket['checked_in_at'] ? tgl($ticket['checked_in_at'], true) : null,
        ];
        if ($eventId && (int) $ticket['event_id'] !== $eventId) {
            return ['ok' => false, 'state' => 'wrong_event', 'message' => 'Tiket untuk event lain: ' . $ticket['event_title'], 'ticket' => $info, 'row' => $ticket];
        }
        if ($ticket['status'] === 'used') {
            return ['ok' => false, 'state' => 'used', 'message' => 'Tiket SUDAH DIPAKAI pada ' . $info['checked_in_at'], 'ticket' => $info, 'row' => $ticket];
        }
        if ($ticket['status'] !== 'valid') {
            return ['ok' => false, 'state' => 'invalid', 'message' => 'Tiket tidak aktif (' . $ticket['status'] . ').', 'ticket' => $info, 'row' => $ticket];
        }

        return ['ok' => true, 'state' => 'valid', 'message' => 'Tiket VALID. Silakan check-in.', 'ticket' => $info, 'row' => $ticket];
    }

    /** Langkah 8: validasi kode tiket */
    public function check()
    {
        $r = $this->lookup();
        unset($r['row']);

        return $this->response->setJSON($r + ['csrf' => csrf_hash()]);
    }

    /** Langkah 9: check-in -> status tiket menjadi "used" */
    public function checkin()
    {
        $r = $this->lookup();
        if (! $r['ok']) {
            unset($r['row']);

            return $this->response->setJSON($r + ['csrf' => csrf_hash()]);
        }
        // Update bersyarat agar satu tiket tidak bisa dipakai dua kali walau di-scan bersamaan.
        $db = db_connect();
        $db->table('tickets')->where('id', $r['row']['id'])->where('status', 'valid')->update([
            'status' => 'used', 'checked_in_at' => date('Y-m-d H:i:s'), 'checked_in_by' => $this->user()['id'],
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if ($db->affectedRows() !== 1) {
            return $this->response->setJSON(['ok' => false, 'state' => 'used', 'message' => 'Tiket sudah dipakai.', 'csrf' => csrf_hash()]);
        }
        $r['ticket']['checked_in_at'] = tgl(date('Y-m-d H:i:s'), true);

        return $this->response->setJSON(['ok' => true, 'state' => 'checked_in', 'message' => 'Check-in berhasil! Selamat menikmati acara.', 'ticket' => $r['ticket'], 'csrf' => csrf_hash()]);
    }
}

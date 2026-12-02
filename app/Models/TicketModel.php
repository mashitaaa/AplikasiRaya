<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table         = 'tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['code', 'order_id', 'event_id', 'ticket_type_id', 'holder_name', 'status', 'checked_in_at', 'checked_in_by'];
    protected $useTimestamps = true;

    public function detailed()
    {
        return $this->select('tickets.*, events.title AS event_title, events.start_at, events.end_at, events.venue, events.city, events.organizer_id,
                ticket_types.name AS type_name, orders.code AS order_code, orders.buyer_email')
            ->join('events', 'events.id = tickets.event_id')
            ->join('ticket_types', 'ticket_types.id = tickets.ticket_type_id')
            ->join('orders', 'orders.id = tickets.order_id');
    }
}

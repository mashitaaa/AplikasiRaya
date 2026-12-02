<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['code', 'user_id', 'event_id', 'buyer_name', 'buyer_email', 'buyer_phone', 'subtotal', 'service_fee', 'total', 'status', 'expires_at', 'paid_at'];
    protected $useTimestamps = true;

    public function withEvent()
    {
        return $this->select('orders.*, events.title AS event_title, events.slug AS event_slug, events.start_at, events.venue, events.city, events.organizer_id')
            ->join('events', 'events.id = orders.event_id');
    }
}

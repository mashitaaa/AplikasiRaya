<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketTypeModel extends Model
{
    protected $table         = 'ticket_types';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['event_id', 'name', 'description', 'price', 'quota', 'sold', 'max_per_order'];
    protected $useTimestamps = true;

    /** Sisa kuota tiket */
    public static function remaining(array $t): int
    {
        return max(0, (int) $t['quota'] - (int) $t['sold']);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['organizer_id', 'category_id', 'title', 'slug', 'description', 'venue', 'city', 'start_at', 'end_at', 'banner', 'status'];
    protected $useTimestamps = true;

    /**
     * Query dasar event + kategori + harga termurah + sisa kuota.
     */
    public function withSummary()
    {
        return $this->select('events.*, categories.name AS category_name, categories.slug AS category_slug, categories.icon AS category_icon, users.name AS organizer_name,
                (SELECT MIN(price) FROM ticket_types tt WHERE tt.event_id = events.id) AS min_price,
                (SELECT SUM(quota - sold) FROM ticket_types tt WHERE tt.event_id = events.id) AS remaining')
            ->join('categories', 'categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id');
    }

    /** Event yang tampil ke publik */
    public function published()
    {
        return $this->withSummary()->where('events.status', 'published');
    }
}

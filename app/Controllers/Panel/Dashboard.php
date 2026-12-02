<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db  = db_connect();
        $own = $this->isAdmin() ? '' : ' AND e.organizer_id = ' . (int) $this->user()['id'];

        $sum = $db->query("SELECT
                COALESCE(SUM(CASE WHEN o.status='paid' THEN o.total END),0) AS revenue,
                COUNT(CASE WHEN o.status='paid' THEN 1 END) AS paid_orders,
                COUNT(CASE WHEN o.status='pending' THEN 1 END) AS pending_orders
            FROM orders o JOIN events e ON e.id=o.event_id WHERE 1=1 {$own}")->getRowArray();
        $tix = $db->query("SELECT COUNT(*) AS sold, COUNT(CASE WHEN t.status='used' THEN 1 END) AS used
            FROM tickets t JOIN events e ON e.id=t.event_id WHERE 1=1 {$own}")->getRowArray();
        $evt = $db->query("SELECT COUNT(*) AS n FROM events e WHERE e.status='published' {$own}")->getRowArray();

        // Penjualan 14 hari terakhir
        $from  = date('Y-m-d', strtotime('-13 days'));
        $rows  = $db->query("SELECT DATE(o.paid_at) AS d, SUM(o.total) AS total, COUNT(*) AS n
            FROM orders o JOIN events e ON e.id=o.event_id
            WHERE o.status='paid' AND o.paid_at >= ? {$own} GROUP BY DATE(o.paid_at)", [$from])->getResultArray();
        $byDay = array_column($rows, 'total', 'd');
        $chart = [];
        for ($i = 13; $i >= 0; $i--) {
            $d       = date('Y-m-d', strtotime("-{$i} days"));
            $chart[] = ['d' => $d, 'label' => date('d/m', strtotime($d)), 'total' => (float) ($byDay[$d] ?? 0)];
        }

        $topEvents = $db->query("SELECT e.title, e.slug, SUM(tt.sold) AS sold, SUM(tt.quota) AS quota
            FROM events e JOIN ticket_types tt ON tt.event_id=e.id WHERE e.status='published' {$own}
            GROUP BY e.id, e.title, e.slug ORDER BY sold DESC LIMIT 5")->getResultArray();
        $recent = $db->query("SELECT o.code, o.buyer_name, o.total, o.status, o.created_at, e.title
            FROM orders o JOIN events e ON e.id=o.event_id WHERE 1=1 {$own} ORDER BY o.created_at DESC LIMIT 6")->getResultArray();

        return view('panel/dashboard', [
            'title' => 'Dashboard, Panel Raya', 'sum' => $sum, 'tix' => $tix, 'evt' => $evt,
            'chart' => $chart, 'topEvents' => $topEvents, 'recent' => $recent,
        ]);
    }
}

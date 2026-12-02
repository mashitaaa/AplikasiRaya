<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;

class Reports extends BaseController
{
    protected function range(): array
    {
        $from = $this->request->getGet('from') ?: date('Y-m-d', strtotime('-60 days'));
        $to   = $this->request->getGet('to') ?: date('Y-m-d');

        return [$from, $to];
    }

    protected function byEvent(string $from, string $to): array
    {
        $own = $this->isAdmin() ? '' : ' AND e.organizer_id=' . (int) $this->user()['id'];

        return db_connect()->query("SELECT e.id, e.title, c.name AS category, e.start_at,
                COUNT(DISTINCT o.id) AS orders,
                COALESCE(SUM(oi.qty),0) AS tickets,
                COALESCE(SUM(oi.subtotal),0) AS gross
            FROM events e
            JOIN categories c ON c.id=e.category_id
            LEFT JOIN orders o ON o.event_id=e.id AND o.status='paid' AND DATE(o.paid_at) BETWEEN ? AND ?
            LEFT JOIN order_items oi ON oi.order_id=o.id
            WHERE 1=1 {$own}
            GROUP BY e.id, e.title, c.name, e.start_at ORDER BY gross DESC", [$from, $to])->getResultArray();
    }

    public function index()
    {
        [$from, $to] = $this->range();
        $own = $this->isAdmin() ? '' : ' AND e.organizer_id=' . (int) $this->user()['id'];
        $byCategory = db_connect()->query("SELECT c.name, COALESCE(SUM(oi.subtotal),0) AS gross, COALESCE(SUM(oi.qty),0) AS tickets
            FROM categories c LEFT JOIN events e ON e.category_id=c.id {$own}
            LEFT JOIN orders o ON o.event_id=e.id AND o.status='paid' AND DATE(o.paid_at) BETWEEN ? AND ?
            LEFT JOIN order_items oi ON oi.order_id=o.id
            GROUP BY c.id, c.name ORDER BY gross DESC", [$from, $to])->getResultArray();

        return view('panel/reports', ['title' => 'Laporan Penjualan', 'rows' => $this->byEvent($from, $to), 'byCategory' => $byCategory, 'from' => $from, 'to' => $to]);
    }

    public function export()
    {
        [$from, $to] = $this->range();
        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
        fputcsv($fh, ['Event', 'Kategori', 'Tanggal Event', 'Jumlah Transaksi', 'Tiket Terjual', 'Pendapatan Kotor (Rp)']);
        foreach ($this->byEvent($from, $to) as $r) {
            fputcsv($fh, [$r['title'], $r['category'], $r['start_at'], $r['orders'], $r['tickets'], $r['gross']]);
        }
        rewind($fh);

        return $this->response->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', "attachment; filename=laporan-penjualan-{$from}_{$to}.csv")
            ->setBody(stream_get_contents($fh));
    }
}

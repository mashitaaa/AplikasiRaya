<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top"><div><div class="crumb">Panel / Laporan</div><h1>Laporan Penjualan</h1></div>
  <a class="btn btn-pink" href="<?= base_url('panel/reports/export?from=' . $from . '&to=' . $to) ?>"><i class="bi bi-filetype-csv"></i> Ekspor CSV</a></div>
<form class="toolbar card" style="padding:14px" method="get">
  <span class="label">Periode pembayaran</span><input class="input" type="date" name="from" value="<?= esc($from) ?>"><span>s.d.</span><input class="input" type="date" name="to" value="<?= esc($to) ?>"><button class="btn btn-pool btn-sm">Tampilkan</button>
</form>
<?php $gross = array_sum(array_column($rows, 'gross')); $tickets = array_sum(array_column($rows, 'tickets')); $orders = array_sum(array_column($rows, 'orders')); ?>
<div class="grid g-3">
  <div class="kpi"><span class="ic ic-pink"><i class="bi bi-cash-coin"></i></span><div><b><?= rupiah($gross) ?></b><span>Pendapatan tiket (kotor)</span></div></div>
  <div class="kpi"><span class="ic ic-pool"><i class="bi bi-ticket-perforated"></i></span><div><b><?= number_format($tickets) ?></b><span>Tiket terjual</span></div></div>
  <div class="kpi"><span class="ic ic-lb"><i class="bi bi-receipt"></i></span><div><b><?= number_format($orders) ?></b><span>Transaksi lunas</span></div></div>
</div>
<div class="grid mt-3" style="grid-template-columns:1.6fr 1fr;align-items:start">
  <div class="card"><h3>Per Event</h3>
    <div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Kategori</th><th class="num">Transaksi</th><th class="num">Tiket</th><th class="num">Pendapatan</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?><tr><td><b><?= esc($r['title']) ?></b><div class="tiny muted"><?= tgl($r['start_at']) ?></div></td><td class="small"><?= esc($r['category']) ?></td><td class="num"><?= $r['orders'] ?></td><td class="num"><?= $r['tickets'] ?></td><td class="num"><b><?= rupiah($r['gross']) ?></b></td></tr><?php endforeach ?>
    </tbody></table></div></div>
  <div class="card"><h3>Per Kategori</h3>
    <?php $max = max(1, max(array_column($byCategory, 'gross') ?: [1])); foreach ($byCategory as $c): ?>
      <div class="mb-2"><div class="flex between small"><b><?= esc($c['name']) ?></b><span><?= rupiah($c['gross']) ?></span></div><div class="progress mt-1"><i style="width:<?= max(2, round($c['gross'] / $max * 100)) ?>%"></i></div><div class="tiny muted"><?= (int) $c['tickets'] ?> tiket</div></div>
    <?php endforeach ?>
  </div>
</div>
<?= $this->endSection() ?>

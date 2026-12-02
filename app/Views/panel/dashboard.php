<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top">
  <div><div class="crumb">Panel <?= auth_user()['role'] === 'admin' ? 'Admin' : 'Organizer' ?></div><h1>Halo, <?= esc(explode(' ', auth_user()['name'])[0]) ?></h1></div>
  <div class="flex"><a class="btn btn-ghost" href="<?= base_url('panel/reports') ?>"><i class="bi bi-download"></i> Laporan</a><a class="btn btn-pink" href="<?= base_url('panel/events/new') ?>"><i class="bi bi-plus-lg"></i> Event Baru</a></div>
</div>
<div class="grid g-4">
  <div class="kpi"><span class="ic ic-pink"><i class="bi bi-cash-stack"></i></span><div><b><?= rupiah($sum['revenue']) ?></b><span>Total pendapatan</span></div></div>
  <div class="kpi"><span class="ic ic-pool"><i class="bi bi-ticket-perforated"></i></span><div><b><?= number_format($tix['sold']) ?></b><span>Tiket terjual</span></div></div>
  <div class="kpi"><span class="ic ic-lb"><i class="bi bi-receipt"></i></span><div><b><?= number_format($sum['paid_orders']) ?></b><span>Transaksi lunas · <?= (int) $sum['pending_orders'] ?> pending</span></div></div>
  <div class="kpi"><span class="ic ic-mix"><i class="bi bi-calendar-check"></i></span><div><b><?= (int) $evt['n'] ?></b><span>Event tayang · <?= (int) $tix['used'] ?> check-in</span></div></div>
</div>
<div class="grid mt-3" style="grid-template-columns:1.6fr 1fr">
  <div class="card">
    <div class="card-title"><h3>Penjualan 14 hari terakhir</h3><span class="badge badge-pink"><?= rupiah(array_sum(array_column($chart, 'total'))) ?></span></div>
    <?php $max = max(1, max(array_column($chart, 'total'))); ?>
    <div class="bars">
      <?php foreach ($chart as $c): ?>
        <div class="bar"><i style="height:<?= round($c['total'] / $max * 100, 1) ?>%" data-v="<?= rupiah($c['total']) ?>"></i><small><?= $c['label'] ?></small></div>
      <?php endforeach ?>
    </div>
  </div>
  <div class="card">
    <div class="card-title"><h3>Event terlaris</h3></div>
    <?php foreach ($topEvents as $e): $p = $e['quota'] ? $e['sold'] / $e['quota'] * 100 : 0; ?>
      <div class="mb-2"><div class="flex between small"><b><?= esc($e['title']) ?></b><span class="muted"><?= (int) $e['sold'] ?>/<?= (int) $e['quota'] ?></span></div><div class="progress mt-1"><i style="width:<?= max(2, round($p, 1)) ?>%"></i></div></div>
    <?php endforeach ?>
  </div>
</div>
<div class="card mt-3">
  <div class="card-title"><h3>Transaksi terbaru</h3><a href="<?= base_url('panel/orders') ?>" class="small">Lihat semua →</a></div>
  <div class="table-wrap"><table class="table"><thead><tr><th>Kode</th><th>Pemesan</th><th>Event</th><th>Waktu</th><th class="num">Total</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($recent as $o): ?><tr><td><a href="<?= base_url('panel/orders/' . $o['code']) ?>"><b><?= esc($o['code']) ?></b></a></td><td><?= esc($o['buyer_name']) ?></td><td><?= esc($o['title']) ?></td><td class="small"><?= tgl($o['created_at'], true) ?></td><td class="num"><?= rupiah($o['total']) ?></td><td><?= status_badge($o['status']) ?></td></tr><?php endforeach ?>
  </tbody></table></div>
</div>
<?= $this->endSection() ?>

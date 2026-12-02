<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top"><div><div class="crumb">Panel / Transaksi</div><h1>Transaksi</h1></div></div>
<form class="toolbar" method="get">
  <div class="input-icon"><i class="bi bi-search"></i><input class="input" name="q" value="<?= esc($q) ?>" placeholder="Kode / nama / email"></div>
  <select class="input" name="status"><option value="">Semua status</option><?php foreach (['pending' => 'Menunggu Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan'] as $k => $l): ?><option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
  <button class="btn btn-pool btn-sm"><i class="bi bi-funnel"></i> Filter</button>
</form>
<div class="table-wrap"><table class="table">
  <thead><tr><th>Kode</th><th>Pemesan</th><th>Event</th><th>Waktu Pesan</th><th class="num">Total</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($orders as $o): ?>
    <tr><td><a href="<?= base_url('panel/orders/' . $o['code']) ?>"><b><?= esc($o['code']) ?></b></a></td><td><?= esc($o['buyer_name']) ?><div class="tiny muted"><?= esc($o['buyer_email']) ?></div></td><td><?= esc($o['event_title']) ?></td><td class="small"><?= tgl($o['created_at'], true) ?></td><td class="num"><?= rupiah($o['total']) ?></td><td><?= status_badge($o['status']) ?></td></tr>
  <?php endforeach ?>
  <?php if (! $orders): ?><tr><td colspan="6" class="empty">Tidak ada transaksi.</td></tr><?php endif ?>
  </tbody></table></div>
<div class="pager"><?= $pager->links() ?></div>
<?= $this->endSection() ?>

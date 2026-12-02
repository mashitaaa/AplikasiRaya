<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<?php use App\Models\PaymentModel; ?>
<div class="panel-top"><div><div class="crumb">Panel / Transaksi</div><h1><?= esc($order['code']) ?> <?= status_badge($order['status']) ?></h1></div>
  <div class="flex">
    <?php if ($order['status'] === 'pending'): ?>
      <?php if (auth_user()['role'] === 'admin'): ?><form method="post" action="<?= base_url('panel/orders/' . $order['code'] . '/confirm') ?>"><?= csrf_field() ?><button class="btn btn-pool"><i class="bi bi-check2-circle"></i> Konfirmasi Manual</button></form><?php endif ?>
      <form method="post" action="<?= base_url('panel/orders/' . $order['code'] . '/cancel') ?>" onsubmit="return confirm('Batalkan transaksi?')"><?= csrf_field() ?><button class="btn btn-danger"><i class="bi bi-x-circle"></i> Batalkan</button></form>
    <?php endif ?>
  </div></div>
<div class="grid g-2" style="align-items:start">
  <div class="card"><h3>Pemesan</h3>
    <div class="summary-line"><span class="muted">Nama</span><b><?= esc($order['buyer_name']) ?></b></div>
    <div class="summary-line"><span class="muted">Email</span><span><?= esc($order['buyer_email']) ?></span></div>
    <div class="summary-line"><span class="muted">No. HP</span><span><?= esc($order['buyer_phone']) ?></span></div>
    <div class="summary-line"><span class="muted">Event</span><span><?= esc($order['event_title']) ?></span></div>
    <div class="summary-line"><span class="muted">Dipesan</span><span><?= tgl($order['created_at'], true) ?></span></div>
    <div class="summary-line"><span class="muted">Batas bayar</span><span><?= tgl($order['expires_at'], true) ?></span></div>
    <div class="summary-line"><span class="muted">Dibayar</span><span><?= tgl($order['paid_at'], true) ?></span></div>
  </div>
  <div class="card"><h3>Rincian</h3>
    <?php foreach ($items as $i): ?><div class="summary-line"><span><?= esc($i['name']) ?> × <?= $i['qty'] ?></span><span><?= rupiah($i['subtotal']) ?></span></div><?php endforeach ?>
    <div class="summary-line"><span class="muted">Biaya layanan</span><span><?= rupiah($order['service_fee']) ?></span></div>
    <div class="summary-line total"><span>Total</span><span><?= rupiah($order['total']) ?></span></div>
  </div>
</div>
<div class="grid g-2 mt-3" style="align-items:start">
  <div class="card"><h3>Riwayat Pembayaran</h3>
    <div class="table-wrap"><table class="table"><thead><tr><th>Referensi</th><th>Metode</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($payments as $p): ?><tr><td><code class="small"><?= esc($p['reference']) ?></code></td><td><?= esc(PaymentModel::label($p['method'])) ?></td><td><?= status_badge($p['status']) ?></td></tr><?php endforeach ?>
    <?php if (! $payments): ?><tr><td colspan="3" class="muted">Belum memilih metode bayar.</td></tr><?php endif ?>
    </tbody></table></div></div>
  <div class="card"><h3>E-Ticket Terbit</h3>
    <?php foreach ($tickets as $t): ?><div class="summary-line"><code><?= esc($t['code']) ?></code><?= status_badge($t['status']) ?></div><?php endforeach ?>
    <?php if (! $tickets): ?><p class="muted">E-ticket terbit setelah pembayaran terverifikasi.</p><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>

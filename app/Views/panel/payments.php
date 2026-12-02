<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<?php use App\Models\PaymentModel; ?>
<div class="panel-top"><div><div class="crumb">Panel / Pembayaran</div><h1>Pembayaran</h1></div></div>
<div class="grid g-<?= max(2, min(5, count($byMethod))) ?> mb-3">
  <?php foreach ($byMethod as $i => $m): ?>
    <div class="kpi"><span class="ic <?= ['ic-pink', 'ic-pool', 'ic-lb', 'ic-mix', 'ic-pink'][$i % 5] ?>"><i class="bi <?= PaymentModel::METHODS[$m['method']]['icon'] ?? 'bi-gift' ?>"></i></span><div><b style="font-size:1.15rem"><?= rupiah($m['total']) ?></b><span><?= esc(PaymentModel::label($m['method'])) ?> · <?= $m['n'] ?>×</span></div></div>
  <?php endforeach ?>
</div>
<form class="toolbar" method="get">
  <select class="input" name="method"><option value="">Semua metode</option><?php foreach (PaymentModel::METHODS as $k => $m): ?><option value="<?= $k ?>" <?= service('request')->getGet('method') === $k ? 'selected' : '' ?>><?= $m['label'] ?></option><?php endforeach ?></select>
  <select class="input" name="status"><option value="">Semua status</option><?php foreach (['pending', 'success', 'failed', 'expired'] as $s): ?><option <?= service('request')->getGet('status') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select>
  <button class="btn btn-pool btn-sm"><i class="bi bi-funnel"></i> Filter</button>
</form>
<div class="table-wrap"><table class="table"><thead><tr><th>Referensi</th><th>Pesanan</th><th>Event</th><th>Metode</th><th>Kode Bayar</th><th class="num">Nominal</th><th>Status</th><th>Dibayar</th></tr></thead><tbody>
<?php foreach ($payments as $p): ?><tr><td><code class="small"><?= esc($p['reference']) ?></code></td><td><a href="<?= base_url('panel/orders/' . $p['order_code']) ?>"><?= esc($p['order_code']) ?></a><div class="tiny muted"><?= esc($p['buyer_name']) ?></div></td><td class="small"><?= esc($p['event_title']) ?></td><td><?= esc(PaymentModel::label($p['method'])) ?></td><td class="small"><?= esc((string) $p['pay_code']) ?></td><td class="num"><?= rupiah($p['amount']) ?></td><td><?= status_badge($p['status']) ?></td><td class="small"><?= tgl($p['paid_at'], true) ?></td></tr><?php endforeach ?>
</tbody></table></div>
<div class="pager"><?= $pager->links() ?></div>
<?= $this->endSection() ?>

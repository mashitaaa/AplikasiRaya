<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container">
  <?= view('partials/stepper', ['now' => 3]) ?>
  <form method="post" action="<?= base_url('order/' . $order['code'] . '/pay') ?>" class="two-col">
    <?= csrf_field() ?>
    <div class="card">
      <div class="card-title"><h2 class="mb-0">Pilih Metode Pembayaran</h2><span class="countdown" data-deadline="<?= strtotime($order['expires_at']) ?>"><i class="bi bi-hourglass-split"></i><span>--:--</span></span></div>
      <?php $grp = null; foreach ($methods as $k => $m): if ($grp !== $m['group']): $grp = $m['group']; ?><div class="label mt-2 mb-1"><?= esc($grp) ?></div><?php endif ?>
        <label class="pay-opt"><input type="radio" name="method" value="<?= $k ?>" <?= $k === 'va_bca' ? 'checked' : '' ?>><span class="ic"><i class="bi <?= $m['icon'] ?>"></i></span><span class="grow"><b><?= esc($m['label']) ?></b><div class="tiny muted">Verifikasi otomatis</div></span></label>
      <?php endforeach ?>
      <button class="btn btn-pink btn-lg btn-block mt-2"><i class="bi bi-credit-card"></i> Bayar <?= rupiah($order['total']) ?></button>
    </div>
    <div>
      <?= view('partials/order_summary', [
        'eventTitle' => $order['event_title'], 'startAt' => $order['start_at'], 'venue' => $order['venue'] . ', ' . $order['city'],
        'lines' => array_map(static fn ($i) => ['name' => $i['name'], 'qty' => $i['qty'], 'subtotal' => $i['subtotal']], $items),
        'fee' => $order['service_fee'], 'total' => $order['total'], 'code' => $order['code'],
      ]) ?>
    </div>
  </form>
  <form method="post" action="<?= base_url('order/' . $order['code'] . '/cancel') ?>" class="mt-2" onsubmit="return confirm('Batalkan pesanan ini?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm"><i class="bi bi-x-circle"></i> Batalkan pesanan</button></form>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?><?= view('partials/countdown_js') ?><?= $this->endSection() ?>

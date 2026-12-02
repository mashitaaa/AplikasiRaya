<?= $this->extend('layouts/main') ?>
<?= $this->section('head') ?><script src="<?= base_url('assets/js/qrcode.js') ?>"></script><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php use App\Models\PaymentModel; $m = $payment['method']; ?>
<div class="container">
  <?= view('partials/stepper', ['now' => 4]) ?>
  <div class="two-col">
    <div class="card">
      <div class="card-title"><h2 class="mb-0">Selesaikan Pembayaran</h2><span class="countdown" data-deadline="<?= strtotime($order['expires_at']) ?>"><i class="bi bi-hourglass-split"></i><span>--:--</span></span></div>
      <p class="muted">Metode: <b><?= esc(PaymentModel::label($m)) ?></b> · Ref. <code><?= esc($payment['reference']) ?></code></p>
      <div class="va-box">
        <?php if ($m === 'qris'): ?>
          <div class="small muted">Pindai QRIS berikut dengan aplikasi bank / e-wallet</div>
          <div class="qris-box mt-1" id="qris"></div>
        <?php elseif ($m === 'ewallet'): ?>
          <div class="small muted">Kode pembayaran e-wallet</div>
          <div class="va-number"><?= esc($payment['pay_code']) ?></div>
          <div class="small muted">Buka aplikasi GoPay / OVO / DANA → Bayar → masukkan kode.</div>
        <?php else: ?>
          <div class="small muted"><?= $m === 'transfer' ? 'Transfer ke rekening virtual' : 'Nomor Virtual Account' ?></div>
          <div class="va-number" id="va"><?= esc(trim(chunk_split($payment['pay_code'], 4, ' '))) ?></div>
          <button type="button" class="btn btn-ghost btn-sm" onclick="navigator.clipboard.writeText('<?= esc($payment['pay_code']) ?>');this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin'"><i class="bi bi-copy"></i> Salin nomor</button>
        <?php endif ?>
        <div class="mt-2">Total tagihan</div>
        <div class="price" style="font-size:1.8rem"><?= rupiah($payment['amount']) ?></div>
      </div>
      <ol class="small muted mt-2" style="padding-left:18px">
        <li>Lakukan pembayaran sesuai nominal sebelum waktu habis.</li>
        <li>Payment gateway akan mengirim notifikasi ke Raya secara otomatis.</li>
        <li>Setelah terverifikasi, e-ticket QR code langsung terbit di menu <b>Tiket Saya</b>.</li>
      </ol>
      <div class="sandbox-note mt-2"><i class="bi bi-cone-striped"></i> <b>Mode sandbox.</b> Klik tombol di bawah untuk mensimulasikan pembayaran berhasil (gateway mengirim webhook bertanda tangan HMAC-SHA256).</div>
      <div class="flex wrap mt-2">
        <form method="post" action="<?= base_url('payment/simulate/' . $payment['reference']) ?>"><?= csrf_field() ?><button class="btn btn-pink btn-lg"><i class="bi bi-lightning-charge"></i> Simulasikan Pembayaran Berhasil</button></form>
        <a class="btn btn-ghost" href="<?= base_url('order/' . $order['code'] . '/pay') ?>">Ganti metode</a>
      </div>
    </div>
    <div>
      <?= view('partials/order_summary', [
        'eventTitle' => $order['event_title'], 'startAt' => $order['start_at'], 'venue' => $order['venue'] . ', ' . $order['city'],
        'lines' => array_map(static fn ($i) => ['name' => $i['name'], 'qty' => $i['qty'], 'subtotal' => $i['subtotal']], $items),
        'fee' => $order['service_fee'], 'total' => $order['total'], 'code' => $order['code'],
      ]) ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<?= view('partials/countdown_js') ?>
<?php if ($m === 'qris'): ?>
<script>
const q = qrcode(0, 'M'); q.addData('<?= esc($payment['pay_code'], 'js') ?>|<?= (int) $payment['amount'] ?>'); q.make();
document.getElementById('qris').innerHTML = q.createSvgTag({cellSize: 5, margin: 2, scalable: true});
</script>
<?php endif ?>
<?= $this->endSection() ?>

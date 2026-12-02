<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container">
  <?= view('partials/stepper', ['now' => 6]) ?>
  <div class="success-hero">
    <div class="success-icon"><i class="bi bi-check-lg"></i></div>
    <h1 style="font-size:2.2rem">Pembayaran berhasil</h1>
    <p class="muted">Pesanan <b><?= esc($order['code']) ?></b> telah terverifikasi<?= $payment ? ' via ' . esc(\App\Models\PaymentModel::label($payment['method'])) : '' ?>. <?= count($tickets) ?> e-ticket sudah terbit.</p>
  </div>
  <div class="grid" style="max-width:860px;margin:20px auto 0">
    <?php foreach ($tickets as $t): ?><?= view('partials/eticket', ['t' => $t]) ?><?php endforeach ?>
  </div>
  <div class="flex wrap mt-3" style="justify-content:center">
    <a class="btn btn-pink" href="<?= base_url('my/tickets') ?>"><i class="bi bi-ticket-detailed"></i> Lihat Tiket Saya</a>
    <button class="btn btn-ghost no-print" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?><?= view('partials/qr_js') ?><?= $this->endSection() ?>

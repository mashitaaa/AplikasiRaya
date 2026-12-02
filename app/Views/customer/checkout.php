<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container">
  <?= view('partials/stepper', ['now' => 2]) ?>
  <form method="post" action="<?= base_url('checkout') ?>" class="two-col">
    <?= csrf_field() ?>
    <div class="card">
      <h2>Data Pemesan</h2>
      <p class="muted">E-ticket akan dikirim dan diterbitkan atas nama data berikut.</p>
      <div class="field"><label>Nama lengkap</label><input class="input" name="buyer_name" value="<?= old('buyer_name', $user['name']) ?>" required></div>
      <div class="grid g-2" style="gap:14px">
        <div class="field"><label>Email</label><input class="input" type="email" name="buyer_email" value="<?= old('buyer_email', $user['email']) ?>" required></div>
        <div class="field"><label>No. HP / WhatsApp</label><input class="input" name="buyer_phone" value="<?= old('buyer_phone', $user['phone']) ?>" required></div>
      </div>
      <label class="check mt-1"><input type="checkbox" name="agree" value="1" <?= old('agree') ? 'checked' : '' ?>> Saya menyetujui syarat &amp; ketentuan pembelian tiket, dan memahami batas waktu pembayaran 30 menit.</label>
      <div class="flex mt-3"><a class="btn btn-ghost" href="<?= base_url('event/' . $event['slug']) ?>"><i class="bi bi-arrow-left"></i> Ubah tiket</a><button class="btn btn-pink btn-lg grow"><i class="bi bi-lock"></i> Konfirmasi &amp; Lanjut Bayar</button></div>
    </div>
    <div>
      <?= view('partials/order_summary', [
        'eventTitle' => $event['title'], 'startAt' => $event['start_at'], 'venue' => $event['venue'] . ', ' . $event['city'],
        'lines' => array_map(static fn ($l) => ['name' => $l['tt']['name'], 'qty' => $l['qty'], 'subtotal' => $l['subtotal']], $lines),
        'fee' => $fee, 'total' => $subtotal + $fee,
      ]) ?>
      <p class="tiny muted mt-2"><i class="bi bi-shield-lock"></i> Kuota tiket dikunci untukmu setelah konfirmasi.</p>
    </div>
  </form>
</div>
<?= $this->endSection() ?>

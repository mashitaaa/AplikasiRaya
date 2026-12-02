<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container" style="padding-top:30px">
  <div class="section-head"><div><div class="kicker">Akun saya</div><h1 style="font-size:2rem">Tiket Saya</h1></div><a class="btn btn-ghost" href="<?= base_url('my/orders') ?>"><i class="bi bi-receipt"></i> Riwayat Pesanan</a></div>
  <?php if (! $tickets): ?>
    <div class="card empty"><i class="bi bi-ticket"></i><h3 class="mt-2">Belum ada tiket</h3><a class="btn btn-pink mt-1" href="<?= base_url('event') ?>">Cari Event</a></div>
  <?php endif ?>
  <?php $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  foreach ($tickets as $i => $t): $ts = strtotime($t['start_at']); ?>
    <div class="ticket-list-item">
      <div class="dt <?= $i % 2 ? 'ic-pink' : 'ic-pool' ?>"><b><?= date('j', $ts) ?></b><small><?= $bulan[(int) date('n', $ts)] ?> <?= date('y', $ts) ?></small></div>
      <div><b style="font-family:var(--font-display);font-weight:400;font-size:1.08rem"><?= esc($t['event_title']) ?></b>
        <div class="small muted"><?= esc($t['type_name']) ?> · <?= esc($t['venue']) ?> · <code><?= esc($t['code']) ?></code></div><?= status_badge($t['status']) ?></div>
      <a class="btn btn-pink btn-sm" href="<?= base_url('ticket/' . $t['code']) ?>"><i class="bi bi-qr-code"></i> Lihat E-Ticket</a>
    </div>
  <?php endforeach ?>
</div>
<?= $this->endSection() ?>

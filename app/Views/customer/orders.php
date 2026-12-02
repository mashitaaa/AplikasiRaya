<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container" style="padding-top:30px">
  <div class="section-head"><div><div class="kicker">Akun saya</div><h1 style="font-size:2rem">Pesanan Saya</h1></div><a class="btn btn-ghost" href="<?= base_url('my/tickets') ?>"><i class="bi bi-ticket-detailed"></i> Tiket Saya</a></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Kode</th><th>Event</th><th>Tanggal Pesan</th><th class="num">Total</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><b><?= esc($o['code']) ?></b></td><td><?= esc($o['event_title']) ?></td><td class="small"><?= tgl($o['created_at'], true) ?></td>
          <td class="num"><?= rupiah($o['total']) ?></td><td><?= status_badge($o['status']) ?></td>
          <td><?php if ($o['status'] === 'pending'): ?><a class="btn btn-pink btn-sm" href="<?= base_url('order/' . $o['code'] . '/pay') ?>">Bayar</a>
              <?php elseif ($o['status'] === 'paid'): ?><a class="btn btn-ghost btn-sm" href="<?= base_url('order/' . $o['code'] . '/success') ?>">E-Ticket</a><?php endif ?></td>
        </tr>
      <?php endforeach ?>
      <?php if (! $orders): ?><tr><td colspan="6" class="empty">Belum ada pesanan.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top"><div><div class="crumb">Panel / Event</div><h1><?= esc($event['title']) ?></h1><div class="small muted"><?= tgl($event['start_at'], true) ?> · <?= esc($event['venue']) ?> · <?= status_badge($event['status']) ?></div></div>
  <div class="flex"><a class="btn btn-ghost" href="<?= base_url('event/' . $event['slug']) ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Halaman publik</a><a class="btn btn-pink" href="<?= base_url('panel/events/' . $event['id'] . '/edit') ?>"><i class="bi bi-pencil"></i> Edit</a></div></div>
<div class="grid g-<?= min(4, max(2, count($types))) ?>">
  <?php foreach ($types as $i => $t): $p = $t['quota'] ? $t['sold'] / $t['quota'] * 100 : 0; ?>
    <div class="kpi" style="flex-direction:column;align-items:stretch">
      <div class="flex between"><b style="font-size:1.05rem"><?= esc($t['name']) ?></b><span class="price" style="font-size:1rem"><?= rupiah($t['price']) ?></span></div>
      <div class="small muted"><?= (int) $t['sold'] ?> terjual dari <?= (int) $t['quota'] ?> · pendapatan <?= rupiah($t['sold'] * $t['price']) ?></div>
      <div class="progress"><i style="width:<?= max(2, round($p)) ?>%"></i></div>
    </div>
  <?php endforeach ?>
</div>
<div class="card mt-3">
  <div class="card-title"><h3>Daftar Peserta (<?= count($attendees) ?> e-ticket)</h3><span class="small muted"><?= count(array_filter($attendees, static fn ($a) => $a['status'] === 'used')) ?> sudah check-in</span></div>
  <div class="table-wrap"><table class="table"><thead><tr><th>Kode Tiket</th><th>Nama</th><th>Jenis</th><th>Pesanan</th><th>Status</th><th>Check-in</th></tr></thead><tbody>
  <?php foreach ($attendees as $a): ?><tr><td><code><?= esc($a['code']) ?></code></td><td><?= esc($a['holder_name']) ?></td><td><?= esc($a['type_name']) ?></td><td><a href="<?= base_url('panel/orders/' . $a['order_code']) ?>"><?= esc($a['order_code']) ?></a></td><td><?= status_badge($a['status']) ?></td><td class="small"><?= $a['checked_in_at'] ? tgl($a['checked_in_at'], true) : '-' ?></td></tr><?php endforeach ?>
  <?php if (! $attendees): ?><tr><td colspan="6" class="empty">Belum ada peserta.</td></tr><?php endif ?>
  </tbody></table></div>
</div>
<?= $this->endSection() ?>

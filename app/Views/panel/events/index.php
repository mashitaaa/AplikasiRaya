<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top"><div><div class="crumb">Panel / Event</div><h1>Event &amp; Tiket</h1></div><a class="btn btn-pink" href="<?= base_url('panel/events/new') ?>"><i class="bi bi-plus-lg"></i> Tambah Event</a></div>
<div class="toolbar">
  <?php foreach (['' => 'Semua', 'published' => 'Tayang', 'draft' => 'Draft', 'finished' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $l): ?>
    <a class="chip <?= ($status ?? '') === $k ? 'active' : '' ?>" href="<?= base_url('panel/events' . ($k ? '?status=' . $k : '')) ?>"><?= $l ?></a>
  <?php endforeach ?>
</div>
<div class="table-wrap"><table class="table">
  <thead><tr><th>Event</th><th>Kategori</th><th>Tanggal</th><th>Terjual</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($events as $e): $p = $e['quota'] ? $e['sold'] / $e['quota'] * 100 : 0; ?>
    <tr>
      <td><a href="<?= base_url('panel/events/' . $e['id']) ?>"><b><?= esc($e['title']) ?></b></a><div class="tiny muted"><?= esc($e['venue']) ?> · <?= esc($e['organizer_name']) ?></div></td>
      <td><span class="badge badge-info"><i class="bi <?= esc($e['category_icon']) ?>"></i><?= esc($e['category_name']) ?></span></td>
      <td class="small"><?= tgl($e['start_at'], true) ?></td>
      <td style="min-width:140px"><div class="small"><b><?= (int) $e['sold'] ?></b> / <?= (int) $e['quota'] ?></div><div class="progress"><i style="width:<?= max(2, round($p)) ?>%"></i></div></td>
      <td><?= status_badge($e['status']) ?></td>
      <td><div class="flex"><a class="btn btn-ghost btn-sm" href="<?= base_url('panel/events/' . $e['id'] . '/edit') ?>"><i class="bi bi-pencil"></i></a><a class="btn btn-soft btn-sm" href="<?= base_url('panel/events/' . $e['id']) ?>"><i class="bi bi-eye"></i></a></div></td>
    </tr>
  <?php endforeach ?>
  <?php if (! $events): ?><tr><td colspan="6" class="empty">Belum ada event.</td></tr><?php endif ?>
  </tbody>
</table></div>
<?= $this->endSection() ?>

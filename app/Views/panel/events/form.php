<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<?php $e = $event ?? []; $v = static fn ($k, $d = '') => old($k, $e[$k] ?? $d);
$dt = static fn ($x) => $x ? date('Y-m-d\TH:i', strtotime($x)) : ''; ?>
<div class="panel-top"><div><div class="crumb">Panel / Event / <?= $event ? 'Edit' : 'Baru' ?></div><h1><?= esc($title) ?></h1></div></div>
<form method="post" enctype="multipart/form-data" action="<?= base_url($event ? 'panel/events/' . $event['id'] : 'panel/events') ?>">
  <?= csrf_field() ?>
  <div class="grid" style="grid-template-columns:1.5fr 1fr;align-items:start">
    <div class="card">
      <h3>Informasi Event</h3>
      <div class="field"><label>Judul event</label><input class="input" name="title" value="<?= esc($v('title')) ?>" required></div>
      <div class="field"><label>Deskripsi</label><textarea class="input" name="description"><?= esc($v('description')) ?></textarea></div>
      <div class="grid g-2" style="gap:14px">
        <div class="field"><label>Venue</label><input class="input" name="venue" value="<?= esc($v('venue')) ?>" required></div>
        <div class="field"><label>Kota</label><input class="input" name="city" value="<?= esc($v('city', 'Surabaya')) ?>" required></div>
        <div class="field"><label>Mulai</label><input class="input" type="datetime-local" name="start_at" value="<?= esc(old('start_at', $dt($e['start_at'] ?? null))) ?>" required></div>
        <div class="field"><label>Selesai</label><input class="input" type="datetime-local" name="end_at" value="<?= esc(old('end_at', $dt($e['end_at'] ?? null))) ?>"></div>
      </div>
    </div>
    <div class="card">
      <h3>Pengaturan</h3>
      <div class="field"><label>Kategori tiket</label><select class="input" name="category_id"><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (string) $v('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?></select></div>
      <?php if ($organizers): ?><div class="field"><label>Organizer</label><select class="input" name="organizer_id"><?php foreach ($organizers as $o): ?><option value="<?= $o['id'] ?>" <?= (string) $v('organizer_id') === (string) $o['id'] ? 'selected' : '' ?>><?= esc($o['name']) ?></option><?php endforeach ?></select></div><?php endif ?>
      <div class="field"><label>Status</label><select class="input" name="status"><?php foreach (['draft' => 'Draft', 'published' => 'Tayang (published)', 'finished' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $l): ?><option value="<?= $k ?>" <?= $v('status', 'draft') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
      <div class="field"><label>Banner (opsional, maks 2MB)</label><input class="input" type="file" name="banner" accept="image/*"><span class="tiny muted">Tanpa banner, kartu event memakai gradien warna kategori.</span></div>
    </div>
  </div>
  <div class="card mt-3 tt-editor">
    <div class="card-title"><h3>Jenis &amp; Kuota Tiket</h3><button type="button" class="btn btn-soft btn-sm" id="addTt"><i class="bi bi-plus-lg"></i> Tambah jenis tiket</button></div>
    <div id="ttList">
      <?php $rows = $types ?: [['id' => '', 'name' => '', 'price' => '', 'quota' => '', 'max_per_order' => 5, 'description' => '', 'sold' => 0]];
      foreach ($rows as $t): ?>
        <div class="tt-line">
          <input type="hidden" name="tt_id[]" value="<?= esc($t['id']) ?>">
          <div class="field"><label>Nama</label><input class="input" name="tt_name[]" value="<?= esc($t['name']) ?>" placeholder="Reguler" required></div>
          <div class="field"><label>Harga (Rp)</label><input class="input" type="number" min="0" name="tt_price[]" value="<?= esc((string) (int) $t['price']) ?>" required></div>
          <div class="field"><label>Kuota<?= ! empty($t['sold']) ? ' (terjual ' . (int) $t['sold'] . ')' : '' ?></label><input class="input" type="number" min="1" name="tt_quota[]" value="<?= esc((string) $t['quota']) ?>" required></div>
          <div class="field"><label>Maks/order</label><input class="input" type="number" min="1" name="tt_max[]" value="<?= esc((string) $t['max_per_order']) ?>"></div>
          <div class="field"><label>Keterangan</label><input class="input" name="tt_desc[]" value="<?= esc((string) $t['description']) ?>"></div>
          <button type="button" class="btn btn-danger btn-sm rm" title="Hapus" <?= ! empty($t['sold']) ? 'disabled' : '' ?>><i class="bi bi-trash"></i></button>
        </div>
      <?php endforeach ?>
    </div>
  </div>
  <div class="flex mt-3"><a class="btn btn-ghost" href="<?= base_url('panel/events') ?>">Batal</a><button class="btn btn-pink"><i class="bi bi-save"></i> Simpan Event</button></div>
</form>
<?php if ($event): ?>
<form method="post" action="<?= base_url('panel/events/' . $event['id'] . '/delete') ?>" class="mt-2" onsubmit="return confirm('Hapus event ini?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus event</button></form>
<?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const list = document.getElementById('ttList');
document.getElementById('addTt').onclick = () => {
  const n = list.querySelector('.tt-line').cloneNode(true);
  n.querySelectorAll('input').forEach(i => i.value = i.name === 'tt_max[]' ? 5 : '');
  n.querySelector('.rm').disabled = false; n.querySelectorAll('label')[2].textContent = 'Kuota';
  list.appendChild(n);
};
list.addEventListener('click', e => { const b = e.target.closest('.rm'); if (b && list.children.length > 1) b.closest('.tt-line').remove(); });
</script>
<?= $this->endSection() ?>

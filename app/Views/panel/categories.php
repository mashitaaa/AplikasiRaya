<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top"><div><div class="crumb">Panel / Master Data</div><h1>Kategori Tiket</h1></div><a class="btn btn-pink" href="#catNew"><i class="bi bi-plus-lg"></i> Kategori Baru</a></div>
<div class="grid g-3">
  <?php foreach ($categories as $i => $c): ?>
    <div class="card">
      <div class="flex"><span class="kpi" style="padding:0;border:0;box-shadow:none"><span class="ic <?= ['ic-pool', 'ic-pink', 'ic-lb', 'ic-mix'][$i % 4] ?>"><i class="bi <?= esc($c['icon']) ?>"></i></span></span><div><h3 class="mb-0"><?= esc($c['name']) ?></h3><span class="small muted"><?= (int) $c['events'] ?> event</span></div></div>
      <p class="small muted mt-2"><?= esc($c['description']) ?></p>
      <details><summary class="small" style="cursor:pointer;color:var(--pool);font-weight:600">Edit</summary>
        <form method="post" action="<?= base_url('panel/categories/' . $c['id']) ?>" class="mt-2"><?= csrf_field() ?>
          <div class="field"><input class="input" name="name" value="<?= esc($c['name']) ?>"></div>
          <div class="field"><input class="input" name="icon" value="<?= esc($c['icon']) ?>" placeholder="bi-…"></div>
          <div class="field"><input class="input" name="description" value="<?= esc($c['description']) ?>"></div>
          <div class="flex"><button class="btn btn-pool btn-sm">Simpan</button></div>
        </form>
        <form method="post" action="<?= base_url('panel/categories/' . $c['id'] . '/delete') ?>" class="mt-1" onsubmit="return confirm('Hapus kategori?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm">Hapus</button></form>
      </details>
    </div>
  <?php endforeach ?>
</div>
<div class="modal" id="catNew"><form class="card" method="post" action="<?= base_url('panel/categories') ?>"><?= csrf_field() ?>
  <div class="card-title"><h3>Kategori Baru</h3><a href="#" class="muted"><i class="bi bi-x-lg"></i></a></div>
  <div class="field"><label>Nama</label><input class="input" name="name" required></div>
  <div class="field"><label>Ikon (Bootstrap Icons)</label><input class="input" name="icon" placeholder="bi-ticket-perforated"></div>
  <div class="field"><label>Deskripsi</label><input class="input" name="description"></div>
  <button class="btn btn-pink">Simpan</button></form></div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero" style="padding:46px 0 110px">
  <span class="ball" style="width:80px;height:80px;right:8%;top:30px"></span>
  <div class="container" style="position:relative;z-index:2">
    <h1 style="font-size:2.4rem">Jelajahi Event</h1>
    <p class="lead">Temukan acara seru di sekitarmu dan amankan tiketnya sebelum kehabisan.</p>
  </div>
</section>
<div class="container">
  <form class="search-panel" method="get">
    <div class="input-icon"><i class="bi bi-search"></i><input class="input" name="q" value="<?= esc($q) ?>" placeholder="Cari nama event, venue, atau kota…"></div>
    <select class="input" name="urut">
      <option value="">Urutkan: Tanggal terdekat</option>
      <option value="termurah" <?= $sort === 'termurah' ? 'selected' : '' ?>>Harga termurah</option>
      <option value="termahal" <?= $sort === 'termahal' ? 'selected' : '' ?>>Harga termahal</option>
    </select>
    <?php if ($cat): ?><input type="hidden" name="kategori" value="<?= esc($cat) ?>"><?php endif ?>
    <button class="btn btn-pink"><i class="bi bi-funnel"></i> Terapkan</button>
  </form>
  <div class="flex wrap mt-3">
    <a class="chip <?= $cat === '' ? 'active' : '' ?>" href="<?= base_url('event?q=' . urlencode($q)) ?>"><i class="bi bi-grid"></i>Semua</a>
    <?php foreach ($categories as $c): ?>
      <a class="chip <?= $cat === $c['slug'] ? 'active' : '' ?>" href="<?= base_url('event?kategori=' . $c['slug'] . '&q=' . urlencode($q)) ?>"><i class="bi <?= esc($c['icon']) ?>"></i><?= esc($c['name']) ?></a>
    <?php endforeach ?>
  </div>
  <div class="section" style="padding-top:28px">
    <?php if (! $events): ?>
      <div class="empty card"><i class="bi bi-emoji-frown"></i><h3 class="mt-2">Event tidak ditemukan</h3><p>Coba kata kunci atau kategori lain.</p></div>
    <?php else: ?>
      <div class="grid g-3">
        <?php foreach ($events as $e): ?><?= view('partials/event_card', ['e' => $e]) ?><?php endforeach ?>
      </div>
      <div class="pager"><?= $pager->links() ?></div>
    <?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>

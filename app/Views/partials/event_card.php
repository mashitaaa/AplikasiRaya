<?php
$t = strtotime($e['start_at']);
$bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$bg = $e['banner'] ? "url('" . base_url($e['banner']) . "')" : event_gradient($e['category_slug']);
?>
<a class="event-card" href="<?= base_url('event/' . $e['slug']) ?>">
  <div class="event-cover" style="background:<?= $bg ?>;background-size:cover;background-position:center">
    <?php if (! $e['banner']): ?><i class="bi <?= esc($e['category_icon']) ?> cover-ic"></i><?php endif ?>
    <span class="badge"><i class="bi <?= esc($e['category_icon']) ?>"></i><?= esc($e['category_name']) ?></span>
    <span class="date-pill"><b><?= date('j', $t) ?></b><small><?= $bulan[(int) date('n', $t)] ?> <?= date('Y', $t) ?></small></span>
    <?php if (! $e['banner']): ?><span class="cover-title"><?= esc($e['title']) ?></span><?php endif ?>
  </div>
  <div class="event-body">
    <h3><?= esc($e['title']) ?></h3>
    <span class="meta"><i class="bi bi-geo-alt"></i><?= esc($e['venue']) ?>, <?= esc($e['city']) ?></span>
    <span class="meta"><i class="bi bi-clock"></i><?= tgl($e['start_at'], true) ?></span>
    <div class="event-foot">
      <span class="price"><small>Mulai dari</small><?= rupiah($e['min_price']) ?></span>
      <?php if ((int) $e['remaining'] <= 0): ?><span class="badge badge-danger">Habis</span>
      <?php else: ?><span class="btn btn-pink btn-sm">Beli Tiket</span><?php endif ?>
    </div>
  </div>
</a>

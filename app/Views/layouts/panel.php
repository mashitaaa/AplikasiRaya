<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Panel') ?>, Panel Raya</title>
  <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?php $u = auth_user(); $s = service('uri')->getSegment(2); $isAdmin = $u['role'] === 'admin';
$link = static fn ($href, $icon, $label, $key) => '<a href="' . base_url($href) . '" class="' . ($s === $key ? 'active' : '') . '"><i class="bi ' . $icon . '"></i>' . $label . '</a>'; ?>
<div class="panel">
  <aside class="sidebar">
    <a class="brand" href="<?= base_url('/') ?>"><span class="brand-mark"><i class="bi bi-ticket-perforated-fill"></i></span><span>Raya</span></a>
    <div class="grp">Utama</div>
    <?= $link('panel', 'bi-speedometer2', 'Dashboard', '') ?>
    <?= $link('panel/events', 'bi-calendar-event', 'Event &amp; Tiket', 'events') ?>
    <?= $link('panel/orders', 'bi-receipt', 'Transaksi', 'orders') ?>
    <?= $link('panel/payments', 'bi-credit-card', 'Pembayaran', 'payments') ?>
    <?= $link('panel/reports', 'bi-bar-chart-line', 'Laporan Penjualan', 'reports') ?>
    <?php if ($isAdmin): ?>
      <div class="grp">Master Data</div>
      <?= $link('panel/categories', 'bi-tags', 'Kategori Tiket', 'categories') ?>
      <?= $link('panel/users', 'bi-people', 'Pengguna', 'users') ?>
    <?php endif ?>
    <div class="grp">Operasional</div>
    <a href="<?= base_url('scan') ?>"><i class="bi bi-qr-code-scan"></i>Validasi Tiket</a>
    <a href="<?= base_url('/') ?>"><i class="bi bi-globe2"></i>Lihat Situs</a>
    <div class="me"><span class="avatar"><?= esc(strtoupper(substr($u['name'], 0, 1))) ?></span><div class="grow"><b style="color:#fff"><?= esc($u['name']) ?></b><div class="tiny" style="text-transform:capitalize"><?= esc($u['role']) ?></div></div><a href="<?= base_url('logout') ?>" title="Keluar" style="padding:6px"><i class="bi bi-box-arrow-right"></i></a></div>
  </aside>
  <main class="panel-main">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
  </main>
</div>
<?= $this->renderSection('scripts') ?>
</body>
</html>

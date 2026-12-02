<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Raya') ?></title>
  <meta name="description" content="Raya adalah platform pemesanan tiket event: seminar, konser, pendidikan, festival, dan komunitas.">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <?= $this->renderSection('head') ?>
</head>
<body>
<?php $u = auth_user(); $seg = service('uri')->getSegment(1); ?>
<header class="nav">
  <div class="container">
    <a class="brand" href="<?= base_url('/') ?>"><span class="brand-mark"><i class="bi bi-ticket-perforated-fill"></i></span><span>Raya</span></a>
    <nav class="nav-links">
      <a href="<?= base_url('/') ?>" class="<?= $seg === '' ? 'active' : '' ?>">Beranda</a>
      <a href="<?= base_url('event') ?>" class="<?= $seg === 'event' ? 'active' : '' ?>">Event</a>
      <a href="<?= base_url('cara-beli') ?>" class="<?= $seg === 'cara-beli' ? 'active' : '' ?>">Cara Beli</a>
      <?php if ($u && $u['role'] === 'customer'): ?>
        <a href="<?= base_url('my/tickets') ?>" class="<?= $seg === 'my' ? 'active' : '' ?>">Tiket Saya</a>
      <?php endif ?>
    </nav>
    <div class="nav-user">
      <?php if (! $u): ?>
        <a class="btn btn-ghost btn-sm" href="<?= base_url('login') ?>">Masuk</a>
        <a class="btn btn-pink btn-sm" href="<?= base_url('register') ?>">Daftar</a>
      <?php else: ?>
        <div class="dropdown">
          <button class="flex" style="background:none;border:0;cursor:pointer;font:inherit;color:inherit" aria-haspopup="true">
            <span class="avatar"><?= esc(strtoupper(substr($u['name'], 0, 1))) ?></span>
            <span class="small" style="font-weight:600"><?= esc(explode(' ', $u['name'])[0]) ?></span><i class="bi bi-chevron-down tiny"></i>
          </button>
          <div class="dropdown-menu">
            <?php if ($u['role'] === 'customer'): ?>
              <a href="<?= base_url('my/tickets') ?>"><i class="bi bi-ticket-detailed"></i>Tiket Saya</a>
              <a href="<?= base_url('my/orders') ?>"><i class="bi bi-receipt"></i>Pesanan Saya</a>
            <?php elseif ($u['role'] === 'officer'): ?>
              <a href="<?= base_url('scan') ?>"><i class="bi bi-qr-code-scan"></i>Validasi Tiket</a>
            <?php else: ?>
              <a href="<?= base_url('panel') ?>"><i class="bi bi-speedometer2"></i>Panel Pengelola</a>
            <?php endif ?>
            <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i>Keluar</a>
          </div>
        </div>
      <?php endif ?>
    </div>
  </div>
</header>

<main>
  <?= $this->include('partials/flash') ?>
  <?= $this->renderSection('content') ?>
</main>

<?php if (empty($noFooter)): ?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="brand" href="<?= base_url('/') ?>"><span class="brand-mark"><i class="bi bi-ticket-perforated-fill"></i></span><span>Raya</span></a>
        <p class="small mt-2">Platform pemesanan &amp; manajemen tiket event online, cepat, aman, dan 100% digital dengan e-ticket QR code.</p>
      </div>
      <div><h4>Jelajahi</h4><ul><li><a href="<?= base_url('event') ?>">Semua Event</a></li><li><a href="<?= base_url('event?kategori=konser-pertunjukan') ?>">Konser</a></li><li><a href="<?= base_url('event?kategori=seminar-workshop') ?>">Seminar &amp; Workshop</a></li></ul></div>
      <div><h4>Bantuan</h4><ul><li><a href="<?= base_url('cara-beli') ?>">Cara Beli Tiket</a></li><li><a href="<?= base_url('my/orders') ?>">Cek Pesanan</a></li></ul></div>
      <div><h4>Pembayaran</h4><ul><li>Virtual Account</li><li>QRIS</li><li>E-Wallet</li><li>Transfer Bank</li></ul></div>
    </div>
    <div class="footer-bottom"><span>© <?= date('Y') ?> Raya · Dibangun dengan CodeIgniter 4 &amp; MySQL</span><span>Surabaya, Indonesia</span></div>
  </div>
</footer>
<?php endif ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>

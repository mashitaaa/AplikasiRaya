<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero">
  <span class="ball" style="width:120px;height:120px;left:-30px;top:40px"></span>
  <span class="ball" style="width:70px;height:70px;left:46%;bottom:120px;animation-delay:-2s"></span>
  <span class="ball" style="width:90px;height:90px;right:4%;bottom:90px;animation-delay:-4s"></span>
  <div class="container hero-grid">
    <div>
      <span class="eyebrow"><i class="bi bi-stars"></i> Platform Tiket Event Terpercaya</span>
      <h1>Temukan, Pesan, dan Nikmati Berbagai <span class="hl">Event Favoritmu</span></h1>
      <p class="lead">Konser, seminar, workshop, festival, try out, hingga kegiatan komunitas, semuanya bisa kamu pesan di sini, bayar online, dan langsung dapat e-ticket QR code.</p>
      <div class="hero-actions">
        <a class="btn btn-pink btn-lg" href="<?= base_url('event') ?>"><i class="bi bi-search-heart"></i> Cari Event Sekarang</a>
        <a class="btn btn-white btn-lg" href="<?= base_url('cara-beli') ?>"><i class="bi bi-play-circle"></i> Cara Beli Tiket</a>
      </div>
      <div class="hero-feats">
        <span><i class="bi bi-lightning-charge-fill"></i>Cepat &amp; Mudah</span>
        <span><i class="bi bi-shield-check"></i>Aman &amp; Terpercaya</span>
        <span><i class="bi bi-qr-code"></i>E-Ticket QR Code</span>
      </div>
    </div>
    <div class="hero-card" aria-hidden="true">
      <div class="poster" style="background:linear-gradient(180deg,rgba(18,59,74,0) 35%,rgba(18,59,74,.7)),url('<?= base_url('uploads/events/music-fest.jpg') ?>') center/cover">Music Fest 2027</div>
      <div class="row">
        <div><div class="tiny muted">VIP FRONT STAGE · 14 MAR 2027</div><div style="font:700 1.2rem var(--font-display)">Nadia Putri</div><span class="badge badge-ok"><i class="bi bi-patch-check-fill"></i>E-Ticket Valid</span></div>
        <div class="qr-mini"><i class="bi bi-qr-code"></i></div>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <form class="search-panel" action="<?= base_url('event') ?>" method="get">
    <div class="input-icon"><i class="bi bi-search"></i><input class="input" name="q" placeholder="Cari konser, seminar, festival, atau lokasi…"></div>
    <select class="input" name="kategori"><option value="">Semua Kategori</option>
      <?php foreach ($categories as $c): ?><option value="<?= esc($c['slug']) ?>"><?= esc($c['name']) ?></option><?php endforeach ?></select>
    <button class="btn btn-pink"><i class="bi bi-search"></i> Cari</button>
  </form>
</div>

<section class="section">
  <div class="container">
    <div class="section-head"><div><div class="kicker">Kategori</div><h2>Mau ke acara apa hari ini?</h2></div></div>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">
      <?php $ics = ['ic-pool', 'ic-pink', 'ic-lb', 'ic-mix', 'ic-pink']; foreach ($categories as $i => $c): ?>
        <a class="cat-tile" href="<?= base_url('event?kategori=' . $c['slug']) ?>">
          <span class="ic <?= $ics[$i % 5] ?>"><i class="bi <?= esc($c['icon']) ?>"></i></span>
          <b><?= esc($c['name']) ?></b><span class="small muted"><?= esc($c['description']) ?></span>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section wave-bg">
  <div class="container">
    <div class="section-head">
      <div><div class="kicker">Paling Diminati</div><h2>Event Populer</h2></div>
      <a class="btn btn-ghost" href="<?= base_url('event') ?>">Lihat Semua Event <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="grid g-4">
      <?php foreach ($popular as $e): ?><?= view('partials/event_card', ['e' => $e]) ?><?php endforeach ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head"><div><div class="kicker">Alur Pemesanan</div><h2>6 langkah sampai tiket di tangan</h2></div></div>
    <div class="steps">
      <div class="step"><i class="bi bi-search"></i><b>Cari Event</b><span class="small muted">Jelajahi event yang kamu suka</span></div>
      <div class="step"><i class="bi bi-ticket"></i><b>Pilih Tiket</b><span class="small muted">Tentukan kategori &amp; jumlah</span></div>
      <div class="step"><i class="bi bi-person-vcard"></i><b>Isi Data</b><span class="small muted">Data pemesan &amp; konfirmasi</span></div>
      <div class="step"><i class="bi bi-credit-card"></i><b>Bayar</b><span class="small muted">VA, QRIS, e-wallet, transfer</span></div>
      <div class="step"><i class="bi bi-patch-check"></i><b>Verifikasi</b><span class="small muted">Pembayaran diverifikasi otomatis</span></div>
      <div class="step"><i class="bi bi-qr-code"></i><b>E-Ticket</b><span class="small muted">QR code siap dipindai</span></div>
    </div>
    <div class="stat-band mt-4">
      <div><b><?= number_format($stats['events']) ?>+</b>Event aktif</div>
      <div><b><?= number_format($stats['tickets']) ?>+</b>E-ticket terbit</div>
      <div><b><?= number_format($stats['users']) ?>+</b>Pengguna terdaftar</div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

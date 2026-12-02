<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero" style="padding:46px 0 110px"><div class="container" style="position:relative;z-index:2"><h1 style="font-size:2.4rem">Cara Beli Tiket di Raya</h1><p class="lead">Dari mencari event sampai masuk venue, semuanya digital.</p></div></section>
<div class="container">
  <div class="grid g-2" style="margin-top:-60px;position:relative;z-index:3">
    <?php $steps = [
      ['bi-search', 'Cari event', 'Gunakan kolom pencarian atau filter kategori di halaman Event.'],
      ['bi-ticket-perforated', 'Pilih kategori & jumlah tiket', 'Atur jumlah tiket di halaman detail. Sistem menampilkan sisa kuota secara real-time.'],
      ['bi-person-vcard', 'Isi data pemesan', 'Lengkapi nama, email, dan nomor HP. Kuota tiket langsung dikunci untukmu selama 30 menit.'],
      ['bi-wallet2', 'Pilih metode pembayaran', 'Virtual Account, QRIS, E-Wallet, atau Transfer Bank melalui payment gateway.'],
      ['bi-patch-check', 'Verifikasi otomatis', 'Payment gateway mengirim notifikasi ke sistem; pembayaran diverifikasi lewat signature.'],
      ['bi-qr-code', 'Terima e-ticket', 'E-ticket ber-QR code muncul di menu Tiket Saya. Tunjukkan ke petugas saat check-in.'],
    ]; foreach ($steps as $i => $s): ?>
      <div class="card flex" style="align-items:flex-start;gap:18px">
        <span class="kpi" style="padding:0;border:0;box-shadow:none"><span class="ic <?= $i % 2 ? 'ic-pink' : 'ic-pool' ?>"><i class="bi <?= $s[0] ?>"></i></span></span>
        <div><div class="kicker text-pink tiny" style="font-weight:700">LANGKAH <?= $i + 1 ?></div><h3><?= $s[1] ?></h3><p class="muted mb-0"><?= $s[2] ?></p></div>
      </div>
    <?php endforeach ?>
  </div>
  <div class="card mt-4" style="text-align:center"><h3>Siap berburu tiket?</h3><a class="btn btn-pink btn-lg mt-1" href="<?= base_url('event') ?>">Jelajahi Event</a></div>
</div>
<?= $this->endSection() ?>

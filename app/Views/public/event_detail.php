<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $bg = $event['banner'] ? "url('" . base_url($event['banner']) . "')" : event_gradient($event['category_slug']); $u = auth_user(); ?>
<div class="container">
  <div class="detail-hero" style="background:<?= $bg ?>;background-size:cover;background-position:center">
    <?php if (! $event['banner']): ?><i class="bi <?= esc($event['category_icon']) ?> cover-ic"></i><?php endif ?>
    <div>
      <span class="badge badge-pink" style="background:#fff"><i class="bi <?= esc($event['category_icon']) ?>"></i><?= esc($event['category_name']) ?></span>
      <h1 class="mt-1" style="color:#fff;font-size:clamp(1.8rem,3.6vw,2.8rem)"><?= esc($event['title']) ?></h1>
      <div class="flex wrap" style="font-weight:600"><span><i class="bi bi-calendar-event"></i> <?= tgl($event['start_at'], true) ?></span><span><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></span></div>
    </div>
  </div>

  <div class="detail-layout">
    <div>
      <div class="card">
        <h3>Tentang Event</h3>
        <p class="muted"><?= nl2br(esc($event['description'])) ?></p>
        <div class="info-list mt-3">
          <div class="it"><span class="ic"><i class="bi bi-calendar2-week"></i></span><div><b>Tanggal &amp; Waktu</b><div class="small muted"><?= tgl($event['start_at'], true) ?><?= $event['end_at'] ? ' - ' . date('H.i', strtotime($event['end_at'])) . ' WIB' : '' ?></div></div></div>
          <div class="it"><span class="ic"><i class="bi bi-geo-alt"></i></span><div><b><?= esc($event['venue']) ?></b><div class="small muted"><?= esc($event['city']) ?></div></div></div>
          <div class="it"><span class="ic"><i class="bi bi-person-badge"></i></span><div><b>Penyelenggara</b><div class="small muted"><?= esc($event['organizer_name']) ?></div></div></div>
        </div>
      </div>
      <div class="card mt-3">
        <h3>Syarat &amp; Ketentuan</h3>
        <ul class="muted small" style="padding-left:18px;margin:0">
          <li>E-ticket berlaku untuk 1 (satu) orang dan hanya dapat dipindai satu kali.</li>
          <li>Tunjukkan QR code e-ticket kepada petugas di pintu masuk.</li>
          <li>Pembayaran wajib diselesaikan maksimal 30 menit setelah pesanan dibuat.</li>
          <li>Tiket yang sudah dibeli tidak dapat dikembalikan kecuali acara dibatalkan.</li>
        </ul>
      </div>
    </div>

    <aside class="sticky">
      <form class="card" method="post" action="<?= base_url('checkout/start') ?>" id="ticketForm">
        <?= csrf_field() ?>
        <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
        <div class="card-title"><h3>Pilih Tiket</h3><span class="badge badge-info"><?= (int) $event['remaining'] ?> tersisa</span></div>
        <?php foreach ($types as $t): $rem = \App\Models\TicketTypeModel::remaining($t); ?>
          <div class="tt-row" data-price="<?= (float) $t['price'] ?>">
            <div>
              <div class="name"><?= esc($t['name']) ?></div>
              <div class="price" style="font-size:1rem"><?= rupiah($t['price']) ?></div>
              <div class="tiny muted"><?= $rem > 0 ? "Sisa {$rem} tiket" : 'Habis terjual' ?></div>
            </div>
            <?php if ($open && $rem > 0): ?>
            <div class="qty">
              <button type="button" data-d="-1" aria-label="Kurangi">−</button>
              <input name="qty[<?= $t['id'] ?>]" value="0" readonly data-max="<?= min($rem, (int) $t['max_per_order']) ?>">
              <button type="button" data-d="1" aria-label="Tambah">+</button>
            </div>
            <?php else: ?><span class="badge badge-muted">Tidak tersedia</span><?php endif ?>
          </div>
        <?php endforeach ?>
        <div class="total-bar"><span class="muted">Total <span id="cnt">0</span> tiket</span><b id="total">Rp0</b></div>
        <?php if (! $open): ?>
          <button class="btn btn-block" disabled>Penjualan ditutup</button>
        <?php elseif ($u && $u['role'] !== 'customer'): ?>
          <button class="btn btn-block" disabled>Masuk sebagai customer untuk membeli</button>
        <?php else: ?>
          <button class="btn btn-pink btn-block btn-lg" id="buyBtn" disabled><i class="bi bi-bag-heart"></i> Pesan Sekarang</button>
          <?php if (! $u): ?><p class="tiny muted mt-1" style="text-align:center">Kamu akan diminta masuk terlebih dahulu.</p><?php endif ?>
        <?php endif ?>
      </form>
    </aside>
  </div>

  <?php if ($related): ?>
  <section class="section">
    <h2>Event serupa</h2>
    <div class="grid g-3"><?php foreach ($related as $e): ?><?= view('partials/event_card', ['e' => $e]) ?><?php endforeach ?></div>
  </section>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(() => {
  const fmt = n => n === 0 ? 'Rp0' : 'Rp' + n.toLocaleString('id-ID');
  const rows = document.querySelectorAll('.tt-row');
  function recalc(){
    let total = 0, cnt = 0;
    rows.forEach(r => { const i = r.querySelector('input'); if(!i) return; const q = +i.value; cnt += q; total += q * +r.dataset.price; r.classList.toggle('on', q > 0); });
    document.getElementById('total').textContent = fmt(total);
    document.getElementById('cnt').textContent = cnt;
    const b = document.getElementById('buyBtn'); if (b) b.disabled = cnt === 0;
  }
  rows.forEach(r => r.querySelectorAll('button[data-d]').forEach(btn => btn.addEventListener('click', () => {
    const i = r.querySelector('input'); const v = Math.min(+i.dataset.max, Math.max(0, +i.value + +btn.dataset.d)); i.value = v; recalc();
  })));
})();
</script>
<?= $this->endSection() ?>

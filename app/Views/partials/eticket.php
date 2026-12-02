<div class="eticket <?= $t['status'] === 'used' ? 'used' : '' ?>">
  <div class="eticket-main">
    <div class="flex between"><span class="brand"><span class="brand-mark" style="width:30px;height:30px;font-size:.9rem"><i class="bi bi-ticket-perforated-fill"></i></span><span>Raya</span></span><?= status_badge($t['status']) ?></div>
    <h2 class="mt-2 mb-0"><?= esc($t['event_title']) ?></h2>
    <span class="badge badge-pink mt-1"><?= esc($t['type_name']) ?></span>
    <dl>
      <div><dt>Nama Pemegang</dt><dd><?= esc($t['holder_name']) ?></dd></div>
      <div><dt>Kode Pesanan</dt><dd><?= esc($t['order_code']) ?></dd></div>
      <div><dt>Tanggal</dt><dd><?= tgl($t['start_at']) ?></dd></div>
      <div><dt>Jam</dt><dd><?= date('H.i', strtotime($t['start_at'])) ?> WIB</dd></div>
      <div style="grid-column:1/-1"><dt>Lokasi</dt><dd><?= esc($t['venue']) ?>, <?= esc($t['city']) ?></dd></div>
    </dl>
  </div>
  <div class="eticket-stub">
    <div class="qr" data-qr="<?= esc($t['code']) ?>"></div>
    <div class="code"><?= esc($t['code']) ?></div>
    <div class="tiny muted" style="text-align:center"><?= $t['status'] === 'used' ? 'Check-in ' . tgl($t['checked_in_at'], true) : 'Tunjukkan QR ini ke petugas' ?></div>
  </div>
</div>

<div class="card">
  <div class="flex" style="align-items:flex-start">
    <span class="kpi" style="padding:0;border:0;box-shadow:none"><span class="ic ic-pink"><i class="bi bi-ticket-perforated"></i></span></span>
    <div><b style="font-family:var(--font-display);font-weight:400;font-size:1.1rem"><?= esc($eventTitle) ?></b><div class="small muted"><?= tgl($startAt, true) ?></div><div class="small muted"><?= esc($venue) ?></div></div>
  </div>
  <hr style="border:0;border-top:1px dashed var(--line);margin:16px 0">
  <?php foreach ($lines as $l): ?>
    <div class="summary-line"><span><?= esc($l['name']) ?> × <?= (int) $l['qty'] ?></span><span><?= rupiah($l['subtotal']) ?></span></div>
  <?php endforeach ?>
  <div class="summary-line"><span class="muted">Biaya layanan</span><span><?= rupiah($fee) ?></span></div>
  <div class="summary-line total"><span>Total</span><span><?= rupiah($total) ?></span></div>
  <?php if (! empty($code)): ?><div class="tiny muted mt-1">Kode pesanan <b><?= esc($code) ?></b></div><?php endif ?>
</div>

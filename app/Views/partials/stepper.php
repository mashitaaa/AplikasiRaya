<?php $labels = ['Pilih Tiket', 'Isi Data', 'Pembayaran', 'Verifikasi', 'E-Ticket']; ?>
<div class="stepper">
  <?php foreach ($labels as $i => $l): $n = $i + 1; ?>
    <div class="<?= $n < $now ? 'done' : ($n === $now ? 'now' : '') ?>"><span><?= $n < $now ? '<i class="bi bi-check"></i>' : $n ?></span><?= $l ?></div>
  <?php endforeach ?>
</div>

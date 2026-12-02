<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container" style="max-width:900px;padding-top:30px">
  <a class="small no-print" href="<?= base_url('my/tickets') ?>"><i class="bi bi-arrow-left"></i> Kembali ke Tiket Saya</a>
  <div class="mt-2"><?= view('partials/eticket', ['t' => $ticket]) ?></div>
  <div class="flex mt-3 no-print" style="justify-content:center"><button class="btn btn-pink" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?><?= view('partials/qr_js') ?><?= $this->endSection() ?>

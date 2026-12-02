<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $this->setData(['noFooter' => true]) ?>
<div class="auth-wrap">
  <div class="auth-art">
    <span class="ball" style="width:120px;height:120px;right:14%;top:16%"></span>
    <h2>Gabung Raya,<br>jangan sampai ketinggalan.</h2>
    <p style="opacity:.9">Daftar sekali, pesan tiket kapan saja dengan pembayaran online.</p>
  </div>
  <div class="auth-form">
    <form class="card" method="post" action="<?= base_url('register') ?>">
      <?= csrf_field() ?>
      <h2>Buat akun</h2>
      <div class="field"><label>Nama lengkap</label><input class="input" name="name" value="<?= old('name') ?>" required></div>
      <div class="field"><label>Email</label><input class="input" type="email" name="email" value="<?= old('email') ?>" required></div>
      <div class="field"><label>No. HP</label><input class="input" name="phone" value="<?= old('phone') ?>" inputmode="numeric" required></div>
      <div class="grid g-2" style="gap:12px">
        <div class="field"><label>Kata sandi</label><input class="input" type="password" name="password" minlength="8" required></div>
        <div class="field"><label>Ulangi sandi</label><input class="input" type="password" name="password_confirm" required></div>
      </div>
      <button class="btn btn-pink btn-block btn-lg">Daftar</button>
      <p class="small muted mt-2" style="text-align:center">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

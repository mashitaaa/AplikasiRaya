<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $this->setData(['noFooter' => true]) ?>
<div class="auth-wrap">
  <div class="auth-art">
    <span class="ball" style="width:140px;height:140px;right:12%;top:12%"></span>
    <span class="ball" style="width:70px;height:70px;left:14%;top:40%;animation-delay:-3s"></span>
    <h2>Masuk dan amankan<br>tiket event favoritmu.</h2>
    <p style="opacity:.9">Satu akun untuk semua tiket: konser, seminar, festival, sampai fun run.</p>
  </div>
  <div class="auth-form">
    <form class="card" method="post" action="<?= base_url('login') ?>">
      <?= csrf_field() ?>
      <h2>Masuk ke akunmu</h2>
      <p class="muted">Pakai email yang terdaftar di Raya.</p>
      <div class="field"><label for="email">Email</label><div class="input-icon"><i class="bi bi-envelope"></i><input class="input" type="email" id="email" name="email" value="<?= old('email') ?>" required></div></div>
      <div class="field"><label for="password">Kata sandi</label><div class="input-icon"><i class="bi bi-lock"></i><input class="input" type="password" id="password" name="password" required></div></div>
      <button class="btn btn-pink btn-block btn-lg">Masuk</button>
      <p class="small muted mt-2" style="text-align:center">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar gratis</a></p>
      <div class="demo-accounts"><b>Akun demo</b> (sandi <code>password123</code>):<br>
        Customer <code>customer@raya.id</code> · Organizer <code>organizer@raya.id</code><br>
        Admin <code>admin@raya.id</code> · Petugas <code>petugas@raya.id</code></div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

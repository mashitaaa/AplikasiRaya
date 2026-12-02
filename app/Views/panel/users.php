<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>
<div class="panel-top"><div><div class="crumb">Panel / Master Data</div><h1>Pengguna</h1></div><a class="btn btn-pink" href="#userNew"><i class="bi bi-person-plus"></i> Tambah Pengguna</a></div>
<div class="toolbar"><?php foreach (['' => 'Semua', 'customer' => 'Customer', 'organizer' => 'Organizer', 'officer' => 'Petugas', 'admin' => 'Admin'] as $k => $l): ?><a class="chip <?= ($role ?? '') === $k ? 'active' : '' ?>" href="<?= base_url('panel/users' . ($k ? '?role=' . $k : '')) ?>"><?= $l ?></a><?php endforeach ?></div>
<div class="table-wrap"><table class="table"><thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Peran</th><th class="num">Pesanan</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($users as $u): ?>
  <tr><td><div class="flex"><span class="avatar"><?= esc(strtoupper(substr($u['name'], 0, 1))) ?></span><b><?= esc($u['name']) ?></b></div></td><td><?= esc($u['email']) ?></td><td><?= esc((string) $u['phone']) ?></td>
  <td><span class="badge <?= ['admin' => 'badge-pink', 'organizer' => 'badge-info', 'officer' => 'badge-warn'][$u['role']] ?? 'badge-muted' ?>"><?= esc($u['role']) ?></span></td><td class="num"><?= (int) $u['orders'] ?></td>
  <td><?= $u['is_active'] ? '<span class="badge badge-ok">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' ?></td>
  <td><form method="post" action="<?= base_url('panel/users/' . $u['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="btn btn-ghost btn-sm"><?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form></td></tr>
<?php endforeach ?>
</tbody></table></div>
<div class="modal" id="userNew"><form class="card" method="post" action="<?= base_url('panel/users') ?>"><?= csrf_field() ?>
  <div class="card-title"><h3>Tambah Pengguna</h3><a href="#" class="muted"><i class="bi bi-x-lg"></i></a></div>
  <div class="field"><label>Nama</label><input class="input" name="name" required></div>
  <div class="grid g-2" style="gap:12px"><div class="field"><label>Email</label><input class="input" type="email" name="email" required></div><div class="field"><label>No. HP</label><input class="input" name="phone"></div></div>
  <div class="grid g-2" style="gap:12px"><div class="field"><label>Peran</label><select class="input" name="role"><option value="organizer">Organizer</option><option value="officer">Petugas Tiket</option><option value="admin">Admin</option><option value="customer">Customer</option></select></div><div class="field"><label>Kata sandi</label><input class="input" type="password" name="password" minlength="8" required></div></div>
  <button class="btn btn-pink">Simpan</button></form></div>
<?= $this->endSection() ?>

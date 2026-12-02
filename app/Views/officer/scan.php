<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $this->setData(['noFooter' => true]) ?>
<section class="scan-officer-top">
  <div class="container"><div class="kicker" style="color:var(--cotton);font-weight:700;letter-spacing:.12em;font-size:.8rem">TICKET OFFICER</div><h1 style="font-size:2rem">Validasi Tiket di Lokasi</h1><p style="opacity:.9;margin:0">Pindai QR code e-ticket peserta atau ketik kodenya secara manual.</p></div>
</section>
<div class="container" style="margin-top:-46px">
  <div class="scan-layout">
    <div class="card">
      <div class="field"><label>Event yang sedang divalidasi</label>
        <select class="input" id="eventSel"><option value="">- Semua event -</option><?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['title']) ?> (<?= tgl($e['start_at']) ?>)</option><?php endforeach ?></select></div>
      <div id="reader"></div>
      <div class="flex mt-2"><button class="btn btn-pool" id="camBtn"><i class="bi bi-camera"></i> Aktifkan Kamera</button><span class="tiny muted">Kamera butuh HTTPS atau localhost.</span></div>
      <form class="flex mt-2" id="manual"><div class="input-icon grow"><i class="bi bi-keyboard"></i><input class="input" id="code" placeholder="ET-XXXXXXXXXX" autocomplete="off"></div><button class="btn btn-pink">Cek</button></form>
    </div>
    <div>
      <div class="scan-result card" id="result"><i class="bi bi-qr-code-scan big" style="color:var(--lifeboat)"></i><b>Menunggu pemindaian…</b><span class="small muted">Hasil validasi tampil di sini.</span></div>
      <div class="card mt-3"><h3>Check-in terakhir</h3>
        <?php foreach ($recent as $r): ?><div class="summary-line small"><span><b><?= esc($r['holder_name']) ?></b> · <?= esc($r['type_name']) ?><div class="tiny muted"><?= esc($r['event_title']) ?></div></span><span class="tiny muted"><?= date('d/m H.i', strtotime($r['checked_in_at'])) ?></span></div><?php endforeach ?>
        <?php if (! $recent): ?><p class="muted small">Belum ada check-in.</p><?php endif ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/html5-qrcode.min.js') ?>"></script>
<script>
let csrf = {name: '<?= csrf_token() ?>', hash: '<?= csrf_hash() ?>'}, busy = false, last = '';
const box = document.getElementById('result');
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function post(url, code){
  const fd = new FormData(); fd.append(csrf.name, csrf.hash); fd.append('code', code); fd.append('event_id', document.getElementById('eventSel').value);
  const r = await fetch(url, {method: 'POST', body: fd, headers: {'X-Requested-With': 'XMLHttpRequest'}}); const j = await r.json(); if (j.csrf) csrf.hash = j.csrf; return j;
}
function render(j){
  const icons = {valid: 'bi-patch-check-fill', checked_in: 'bi-door-open-fill', used: 'bi-exclamation-octagon-fill', wrong_event: 'bi-signpost-split-fill', invalid: 'bi-x-octagon-fill'};
  const t = j.ticket || {};
  box.className = 'scan-result card ' + j.state;
  box.innerHTML = `<i class="bi ${icons[j.state]} big"></i><b style="font-size:1.2rem">${esc(j.message)}</b>` +
    (t.code ? `<div class="small"><b>${esc(t.holder)}</b> · ${esc(t.type)}<br>${esc(t.event)}<br><code>${esc(t.code)}</code></div>` : '') +
    (j.state === 'valid' ? `<button class="btn btn-pink btn-lg mt-1" id="ciBtn"><i class="bi bi-door-open"></i> Check-in Sekarang</button>` : '');
  const b = document.getElementById('ciBtn'); if (b) b.onclick = async () => { b.disabled = true; render(await post('<?= base_url('scan/checkin') ?>', t.code)); };
}
async function check(code){ if (busy || !code) return; busy = true; try { render(await post('<?= base_url('scan/check') ?>', code.trim())); } finally { busy = false; } }
document.getElementById('manual').onsubmit = e => { e.preventDefault(); check(document.getElementById('code').value); };
document.getElementById('camBtn').onclick = () => {
  const s = new Html5Qrcode('reader');
  s.start({facingMode: 'environment'}, {fps: 10, qrbox: 230}, txt => { if (txt !== last) { last = txt; check(txt); setTimeout(() => last = '', 4000); } })
   .catch(err => alert('Kamera tidak dapat diakses: ' + err));
};
</script>
<?= $this->endSection() ?>

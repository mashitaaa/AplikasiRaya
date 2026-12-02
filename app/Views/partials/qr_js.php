<script src="<?= base_url('assets/js/qrcode.js') ?>"></script>
<script>
document.querySelectorAll('[data-qr]').forEach(el => {
  const q = qrcode(0, 'H'); q.addData(el.dataset.qr); q.make();
  el.innerHTML = q.createSvgTag({cellSize: 6, margin: 1, scalable: true});
});
</script>

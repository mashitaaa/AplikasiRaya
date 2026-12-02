<script>
document.querySelectorAll('[data-deadline]').forEach(el => {
  const end = +el.dataset.deadline * 1000, out = el.querySelector('span');
  const tick = () => { const s = Math.max(0, Math.floor((end - Date.now()) / 1000));
    out.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
    if (s === 0) { clearInterval(t); location.reload(); } };
  tick(); const t = setInterval(tick, 1000);
});
</script>

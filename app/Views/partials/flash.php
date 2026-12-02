<?php if (session('success') || session('error') || session('errors')): ?>
<div class="container">
  <?php if (session('success')): ?><div class="flash flash-success"><i class="bi bi-check-circle-fill"></i><div><?= esc(session('success')) ?></div></div><?php endif ?>
  <?php if (session('error')): ?><div class="flash flash-error"><i class="bi bi-exclamation-triangle-fill"></i><div><?= esc(session('error')) ?></div></div><?php endif ?>
  <?php if (session('errors')): ?><div class="flash flash-error"><i class="bi bi-exclamation-triangle-fill"></i><ul><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div><?php endif ?>
</div>
<?php endif ?>

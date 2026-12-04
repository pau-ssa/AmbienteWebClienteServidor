<?php
$links = [['inicio', 'Inicio', 1], ['pacientes', 'Pacientes', 1],
          ['mediciones', 'Mediciones', 3], ['plan', 'Plan diario', 4],
          ['consumos', 'Consumos', 5], ['historial', 'Historial', 6]];
?>
<div class="nav-heading"><span>Secciones</span></div>
<?php foreach ($links as [$action, $label, $minStage]): ?>
  <?php if (STAGE >= $minStage): ?>
  <button class="nav-link js-route" type="button" data-route="<?= e($action) ?>">
    <?= e($label) ?>
  </button>
  <?php endif; ?>
<?php endforeach; ?>

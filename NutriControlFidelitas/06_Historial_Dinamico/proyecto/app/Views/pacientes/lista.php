<section class="page-title">
  <p class="eyebrow">Datos persistentes</p>
  <h2>Pacientes registrados</h2>
  <p>Registros de demostraci&oacute;n consultados por PHP desde MySQL.</p>
</section>
<div class="card-grid">
<?php foreach ($patients as $patient): ?>
  <article class="patient-card">
    <div class="avatar" aria-hidden="true"><?= e(strtoupper(substr($patient['nombre'], 0, 1))) ?></div>
    <div>
      <h3><?= e($patient['nombre']) ?></h3>
      <p><?= e($patient['objetivo']) ?></p>
      <?php if (STAGE >= 2): ?>
      <button class="btn btn-outline js-route" type="button" data-route="ficha"
              data-paciente-id="<?= (int) $patient['id'] ?>">Ver expediente</button>
      <?php endif; ?>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php if (!$patients): ?><p class="empty-state">No hay pacientes registrados.</p><?php endif; ?>

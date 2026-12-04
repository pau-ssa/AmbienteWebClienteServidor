<section class="page-title">
  <p class="eyebrow">Expediente de demostraci&oacute;n</p>
  <h2><?= e($patient['nombre']) ?></h2>
  <p>Ficha obtenida desde un controlador PHP, sin sustituir el documento principal.</p>
</section>
<div class="stats-row">
  <article class="stat"><span>Paciente</span><strong>#<?= (int) $patient['id'] ?></strong></article>
  <article class="stat"><span>Nacimiento</span><strong class="tiny"><?= e(date_label($patient['fecha_nacimiento'])) ?></strong></article>
  <article class="stat"><span>Estado</span><strong>Activo</strong></article>
</div>
<section class="panel">
  <h3>Objetivo de seguimiento</h3>
  <p><?= e($patient['objetivo']) ?></p>
  <div class="form-actions">
    <?php if (STAGE >= 3): ?>
    <button class="btn btn-primary js-route" data-route="mediciones"
      data-paciente-id="<?= (int) $patient['id'] ?>" type="button">Ver mediciones</button>
    <?php endif; ?>
    <?php if (STAGE >= 4): ?>
    <button class="btn btn-outline js-route" data-route="plan"
      data-paciente-id="<?= (int) $patient['id'] ?>" type="button">Ver plan</button>
    <?php endif; ?>
    <?php if (App\Core\Auth::isProfessional()): ?>
    <button class="btn btn-outline js-route" data-route="pacientes" type="button">Regresar al listado</button>
    <?php else: ?>
    <button class="btn btn-outline js-route" data-route="inicio" type="button">Regresar al panel</button>
    <?php endif; ?>
  </div>
</section>

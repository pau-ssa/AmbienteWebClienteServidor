<section class="page-title">
  <p class="eyebrow">Consulta de men&uacute;</p>
  <h2>Plan diario de <?= e($patient['nombre']) ?></h2>
  <p>Men&uacute; ficticio asignado y consultado desde MySQL mediante PHP.</p>
</section>
<form class="js-filter-form inline-form" data-route="plan">
  <div class="form-field"><label for="paciente-plan">Paciente</label>
  <select name="paciente_id" id="paciente-plan">
    <?php foreach ($patients as $option): ?>
    <option value="<?= (int) $option['id'] ?>" <?= $option['id'] == $patient['id'] ? 'selected' : '' ?>><?= e($option['nombre']) ?></option>
    <?php endforeach; ?>
  </select></div>
  <div class="form-field"><label for="fecha-plan">D&iacute;a</label><input type="date" name="fecha" id="fecha-plan" required value="<?= e($date) ?>"></div>
  <button type="submit" class="btn btn-outline">Consultar</button>
</form>
<div class="two-columns">
  <section class="panel">
    <h3>Plan para <?= e(date_label($date)) ?></h3>
    <?php if ($plan): ?>
      <div class="meal-list">
      <?php foreach ($plan['comidas'] as $meal): ?>
        <article class="meal-card"><strong><?= e($meal['momento']) ?></strong><p><?= e($meal['descripcion']) ?></p></article>
      <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="empty-state">No existe un plan para la fecha seleccionada.</p>
    <?php endif; ?>
  </section>
  <?php if (STAGE < 8 || App\Core\Auth::isProfessional()): ?>
  <section class="panel">
    <h3>Asignar o actualizar el plan</h3>
    <form class="js-ajax-form" data-action="plan_guardar">
      <input type="hidden" name="paciente_id" value="<?= (int) $patient['id'] ?>">
      <input type="hidden" name="fecha" value="<?= e($date) ?>">
      <div class="form-grid">
      <?php
      $existing = [];
      foreach ($plan['comidas'] ?? [] as $meal) {
          $existing[$meal['momento']] = $meal['descripcion'];
      }
      foreach (App\Models\Plan::MOMENTS as $i => $moment):
      ?>
        <div class="form-field full"><label for="comida-<?= $i ?>"><?= e($moment) ?></label>
        <input id="comida-<?= $i ?>" name="comidas[<?= e($moment) ?>]" maxlength="250" required
               value="<?= e($existing[$moment] ?? '') ?>" placeholder="Descripci&oacute;n de ejemplo"></div>
      <?php endforeach; ?>
      </div>
      <div class="form-actions"><button type="submit" class="btn btn-primary">Guardar plan</button></div>
    </form>
  </section>
  <?php endif; ?>
</div>
<p class="alert-note">Men&uacute;s inventados exclusivamente para practicar almacenamiento y consulta; no son indicaciones diet&eacute;ticas.</p>

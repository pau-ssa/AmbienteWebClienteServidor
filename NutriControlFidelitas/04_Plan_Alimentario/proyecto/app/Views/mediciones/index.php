<section class="page-title">
  <p class="eyebrow">Seguimiento persistente</p>
  <h2>Mediciones de <?= e($patient['nombre']) ?></h2>
  <p>Los registros son creados por PHP y almacenados en MySQL.</p>
</section>
<form class="js-filter-form inline-form" data-route="mediciones">
  <div class="form-field"><label for="paciente-m">Paciente</label>
    <select id="paciente-m" name="paciente_id">
    <?php foreach ($patients as $option): ?>
      <option value="<?= (int) $option['id'] ?>" <?= $option['id'] == $patient['id'] ? 'selected' : '' ?>><?= e($option['nombre']) ?></option>
    <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-outline" type="submit">Consultar</button>
</form>
<div class="two-columns">
  <section class="panel">
    <h3>Historial (<?= (int) $count ?>)</h3>
    <?php if (STAGE >= 7): ?>
    <p class="help">Progreso visual de registro (0 a 10 fichas, sin valor clinico).</p>
    <div class="progress-track"><div id="progreso-medicion" class="progress-fill" data-percent="<?= (int) min(100, $count * 10) ?>"></div></div>
    <?php endif; ?>
    <?php if (!$items): ?><p class="empty-state">No hay mediciones.</p><?php endif; ?>
    <ol class="list-stack" id="mediciones-lista">
    <?php foreach ($items as $item): ?>
      <li class="measurement-card" data-medicion-id="<?= (int) $item['id'] ?>">
        <div class="record-title"><strong><?= e(date_label($item['fecha'])) ?></strong>
          <span class="chip">#<?= (int) $item['id'] ?></span></div>
        <p><strong><?= e((string) $item['peso_kg']) ?> kg</strong> &middot;
        <?= e((string) $item['cintura_cm']) ?> cm de cintura</p>
        <p class="muted tiny"><?= e($item['observacion']) ?></p>
        <?php if (STAGE >= 7 && (STAGE < 8 || App\Core\Auth::isProfessional())): ?>
        <div class="form-actions">
          <button type="button" class="btn btn-outline js-edit-medicion" data-id="<?= (int) $item['id'] ?>"
            data-paciente-id="<?= (int) $patient['id'] ?>">Editar</button>
          <button type="button" class="btn btn-outline js-highlight-measure" aria-pressed="false">Resaltar</button>
        </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
    </ol>
  </section>
  <?php if (STAGE < 8 || App\Core\Auth::isProfessional()): ?>
  <section class="panel">
    <h3>Registrar medici&oacute;n</h3>
    <form class="js-ajax-form" data-action="medicion_guardar">
      <input type="hidden" name="paciente_id" value="<?= (int) $patient['id'] ?>">
      <div class="form-grid">
        <div class="form-field"><label for="fecha-m">Fecha</label><input id="fecha-m" required type="date" name="fecha" value="<?= e(today()) ?>"></div>
        <div class="form-field"><label for="peso-m">Peso (kg)</label><input id="peso-m" required type="number" min="20" max="300" step="0.01" name="peso_kg" placeholder="Ej. 70.50"></div>
        <div class="form-field"><label for="cintura-m">Cintura (cm)</label><input id="cintura-m" required type="number" min="30" max="250" step="0.01" name="cintura_cm" placeholder="Ej. 82.0"></div>
        <div class="form-field full"><label for="obs-m">Observaci&oacute;n opcional</label><textarea id="obs-m" name="observacion" maxlength="200" rows="3"></textarea></div>
      </div>
      <div class="form-actions"><button type="submit" class="btn btn-primary">Guardar en MySQL</button></div>
    </form>
  </section>
  <?php endif; ?>
</div>
<p class="alert-note">Ejemplo acad&eacute;mico, no constituye un expediente cl&iacute;nico.</p>

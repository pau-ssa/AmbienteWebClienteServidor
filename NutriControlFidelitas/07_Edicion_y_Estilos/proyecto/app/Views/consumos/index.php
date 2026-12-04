<section class="page-title">
  <p class="eyebrow">Registro de consumo</p>
  <h2>Alimentos consumidos por <?= e($patient['nombre']) ?></h2>
  <p>Se guarda lo consumido realmente, no se modifica el plan alimentario original.</p>
</section>
<form class="js-filter-form inline-form" data-route="consumos">
  <div class="form-field"><label for="paciente-c">Paciente</label>
    <select name="paciente_id" id="paciente-c">
    <?php foreach ($patients as $option): ?>
    <option value="<?= (int) $option['id'] ?>" <?= $option['id'] == $patient['id'] ? 'selected' : '' ?>><?= e($option['nombre']) ?></option>
    <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-outline" type="submit">Consultar</button>
</form>
<div class="two-columns">
  <?php if (STAGE < 8 || App\Core\Auth::isPatient()): ?>
  <section class="panel">
    <h3>Registrar consumo</h3>
    <form class="js-ajax-form" data-action="consumo_guardar">
      <input type="hidden" name="paciente_id" value="<?= (int) $patient['id'] ?>">
      <div class="form-grid">
        <div class="form-field"><label for="fecha-c">Fecha</label><input id="fecha-c" type="date" name="fecha" required value="<?= e(today()) ?>"></div>
        <div class="form-field"><label for="momento-c">Momento</label><select id="momento-c" name="momento">
          <option>Desayuno</option><option>Merienda</option><option>Almuerzo</option><option>Cena</option>
        </select></div>
        <div class="form-field full"><label for="alimento-c">Alimento consumido</label><input id="alimento-c" name="alimento" required maxlength="120" placeholder="Ej. merienda registrada"><small id="contador-alimento" class="help">0 caracteres</small></div>
        <div class="form-field"><label for="cantidad-c">Cantidad</label><input id="cantidad-c" name="cantidad" required maxlength="50" placeholder="Ej. 1 porcion"></div>
        <div class="form-field full"><label for="notas-c">Notas</label><textarea id="notas-c" name="notas" maxlength="200" rows="2"></textarea></div>
      </div>
      <?php if (STAGE >= 6): ?><p class="help">En P06 puede observar c&oacute;mo el servidor crea el HTML de cada registro insertado.</p><?php endif; ?>
      <div class="form-actions"><button type="submit" class="btn btn-primary">Registrar</button>
      <button type="button" class="btn btn-outline js-clear-food">Limpiar alimento</button></div>
    </form>
  </section>
  <?php endif; ?>
  <section class="panel">
    <h3>Consumo de hoy</h3>
    <?php if (STAGE >= 6): ?>
    <div class="form-field"><label for="orden-consumos">Orden al agregar</label>
      <select id="orden-consumos"><option value="desc">M&aacute;s recientes arriba (prepend)</option>
        <option value="asc">M&aacute;s recientes abajo (append)</option></select>
    </div>
    <?php endif; ?>
    <?php if (!$items): ?><p id="consumos-vacio" class="empty-state">A&uacute;n no se registraron consumos hoy.</p><?php endif; ?>
    <ol id="consumo-lista" class="list-stack">
      <?php foreach ($items as $item) { echo App\Core\View::html('consumos/item', ['item' => $item]); } ?>
    </ol>
  </section>
</div>
<p class="alert-note">Ejercicio inform&aacute;tico con datos ficticios: no calcula calor&iacute;as ni emite recomendaciones m&eacute;dicas.</p>

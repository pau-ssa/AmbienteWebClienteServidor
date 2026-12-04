<div class="modal-backdrop" role="presentation">
  <section class="modal-box" role="dialog" aria-modal="true" aria-labelledby="titulo-editar">
    <div class="modal-heading">
      <h2 id="titulo-editar">Editar medici&oacute;n #<?= (int) $item['id'] ?></h2>
      <button class="btn btn-outline js-modal-close" type="button" aria-label="Cerrar">Cerrar</button>
    </div>
    <p class="help">Esta ventana es un fragmento HTML obtenido desde PHP mediante AJAX.</p>
    <form class="js-ajax-form" data-action="medicion_actualizar">
      <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
      <input type="hidden" name="paciente_id" value="<?= (int) $item['paciente_id'] ?>">
      <div class="form-grid">
        <div class="form-field"><label for="fecha-e">Fecha</label><input id="fecha-e" type="date" name="fecha" required value="<?= e($item['fecha']) ?>"></div>
        <div class="form-field"><label for="peso-e">Peso (kg)</label><input id="peso-e" type="number" min="20" max="300" step="0.01" name="peso_kg" required value="<?= e((string) $item['peso_kg']) ?>"></div>
        <div class="form-field"><label for="cintura-e">Cintura (cm)</label><input id="cintura-e" type="number" min="30" max="250" step="0.01" name="cintura_cm" required value="<?= e((string) $item['cintura_cm']) ?>"></div>
        <div class="form-field full"><label for="nota-e">Observaci&oacute;n</label><textarea id="nota-e" name="observacion" maxlength="200" rows="3"><?= e($item['observacion']) ?></textarea></div>
      </div>
      <div class="form-actions"><button type="submit" class="btn btn-primary">Guardar cambios</button></div>
    </form>
  </section>
</div>

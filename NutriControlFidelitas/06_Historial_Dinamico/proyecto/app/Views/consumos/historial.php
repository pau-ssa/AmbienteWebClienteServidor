<section class="page-title">
  <p class="eyebrow">Consulta y filtros en servidor</p>
  <h2>Historial de consumo</h2>
  <p>La b&uacute;squeda se ejecuta en MySQL, el controlador renderiza el HTML y AJAX lo muestra.</p>
</section>
<form class="js-filter-form inline-form" data-route="historial">
  <div class="form-field"><label for="paciente-h">Paciente</label><select name="paciente_id" id="paciente-h">
    <?php foreach ($patients as $option): ?>
    <option value="<?= (int) $option['id'] ?>" <?= $option['id'] == $patient['id'] ? 'selected' : '' ?>><?= e($option['nombre']) ?></option>
    <?php endforeach; ?>
  </select></div>
  <div class="form-field"><label for="fecha-h">Fecha</label>
    <input type="date" id="fecha-h" name="fecha" value="<?= e($date) ?>" required></div>
  <div class="form-field"><label for="orden-h">Orden</label><select id="orden-h" name="orden">
    <option value="desc" <?= $order === 'desc' ? 'selected' : '' ?>>M&aacute;s recientes primero</option>
    <option value="asc" <?= $order === 'asc' ? 'selected' : '' ?>>M&aacute;s antiguos primero</option>
  </select></div>
  <button class="btn btn-primary" type="submit">Filtrar</button>
</form>
<section class="panel">
  <h3><?= e($patient['nombre']) ?> &middot; <?= e(date_label($date)) ?></h3>
  <?php if (!$items): ?><p class="empty-state">No hay registros para ese d&iacute;a.</p><?php endif; ?>
  <ol class="list-stack">
    <?php foreach ($items as $item) { echo App\Core\View::html('consumos/item', ['item' => $item]); } ?>
  </ol>
</section>

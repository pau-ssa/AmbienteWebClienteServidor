<li class="consumo-item" data-consumo-id="<?= (int) $item['id'] ?>">
  <div class="record-title"><strong><?= e($item['alimento']) ?></strong><span class="chip"><?= e($item['momento']) ?></span></div>
  <p class="muted tiny"><?= e(date_label($item['fecha'])) ?> &middot; <?= e($item['cantidad']) ?></p>
  <?php if (trim((string) $item['notas']) !== ''): ?><p class="tiny"><?= e($item['notas']) ?></p><?php endif; ?>
  <?php if (STAGE >= 6 && (STAGE < 8 || App\Core\Auth::isPatient())): ?>
  <button class="btn btn-outline js-delete-consumo" type="button" data-id="<?= (int) $item['id'] ?>"
    data-paciente-id="<?= (int) $item['paciente_id'] ?>">Eliminar registro</button>
  <?php endif; ?>
</li>

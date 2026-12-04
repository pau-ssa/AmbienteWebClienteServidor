<?php $user = App\Core\Auth::user(); ?>
<div class="nav-heading"><span><?= $user ? 'Cuenta activa' : 'Acceso' ?></span></div>
<?php if (!$user): ?>
<button class="nav-link js-route" type="button" data-route="entrar_form">Iniciar sesi&oacute;n</button>
<?php else: ?>
<div class="user-indicator"><strong><?= e($user['nombre']) ?></strong>
  <small><?= e($user['rol']) ?></small></div>
<button class="nav-link js-route" type="button" data-route="inicio">Inicio</button>
<?php if ($user['rol'] === 'nutricionista'): ?>
<button class="nav-link js-route" type="button" data-route="pacientes">Pacientes</button>
<?php else: ?>
<button class="nav-link js-route" type="button" data-route="ficha">Mi expediente</button>
<?php endif; ?>
<button class="nav-link js-route" type="button" data-route="mediciones">Mediciones</button>
<button class="nav-link js-route" type="button" data-route="plan">Plan diario</button>
<button class="nav-link js-route" type="button" data-route="consumos">Consumos</button>
<button class="nav-link js-route" type="button" data-route="historial">Historial</button>
<form class="js-ajax-form" data-action="salir" style="margin-top:.8rem">
  <button type="submit" class="btn btn-outline">Cerrar sesi&oacute;n</button>
</form>
<?php endif; ?>

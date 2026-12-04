<section class="page-title">
  <p class="eyebrow">Panel principal</p>
  <h2>Seguimiento nutricional de laboratorio</h2>
  <p>Este entorno utiliza datos ficticios y un backend PHP con MySQL desde P01.</p>
</section>
<div class="stats-row">
  <article class="stat"><span>Pacientes registrados</span><strong><?= (int) $count ?></strong></article>
  <article class="stat"><span>Datos</span><strong>MySQL</strong></article>
  <article class="stat"><span>Interfaz</span><strong>AJAX</strong></article>
</div>
<section class="panel">
  <h3>Flujo que se demuestra</h3>
  <p>El navegador carga una vez <code>index.php</code>. Cada opci&oacute;n solicita a PHP un
  fragmento HTML, generado desde el modelo, que jQuery coloca en el contenedor central.</p>
  <p>Comience con el listado y observe la pesta&ntilde;a Red de las herramientas del navegador.</p>
  <?php if (App\Core\Auth::isProfessional()): ?>
  <button class="btn btn-primary js-route" data-route="pacientes" type="button">Ver pacientes</button>
  <?php else: ?>
  <button class="btn btn-primary js-route" data-route="ficha" type="button">Mi expediente</button>
  <?php endif; ?>
</section>

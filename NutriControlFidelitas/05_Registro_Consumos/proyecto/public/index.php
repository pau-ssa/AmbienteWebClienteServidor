<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

use App\Core\Csrf;
use App\Core\HttpError;
use App\Core\Response;
use App\Core\Router;
use App\Core\View;

try {
    if (($_GET['ajax'] ?? '') === '1') {
        Router::dispatch();
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new HttpError(405, 'Metodo HTTP no permitido.');
    }
    $navHtml = View::html('shared/nav');
    $defaultAction = STAGE >= 8 ? 'entrar_form' : 'inicio';
    if (STAGE >= 8 && App\Core\Auth::user()) {
        $defaultAction = 'inicio';
    }
} catch (HttpError $error) {
    http_response_code($error->status);
    $problem = $error->getMessage();
} catch (Throwable $error) {
    error_log('NutriControl: ' . $error->getMessage());
    http_response_code(500);
    $problem = 'Error interno. Consulte el registro del servidor.';
}
if (isset($problem)) {
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="es"><meta charset="utf-8"><title>Error</title>';
    echo '<body><h1>No se puede iniciar NutriControl</h1><p>' . e($problem) . '</p></body></html>';
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
  <title>NutriControl P<?= str_pad((string) STAGE, 2, '0', STR_PAD_LEFT) ?> | SC-502</title>
  <link rel="stylesheet" href="assets/css/ort-fidelitas.css">
  <link rel="stylesheet" href="assets/css/nutricontrol.css">
</head>
<body data-stage="<?= STAGE ?>" data-default-route="<?= e($defaultAction) ?>">
  <header class="site-top">
    <div class="site-top-inner">
      <div class="brand-block">
        <span class="brand-overline">Universidad Fid&eacute;litas &middot; SC-502</span>
        <strong>NutriControl <span>LAB</span></strong>
        <small>PHP MVC + MySQL + jQuery/AJAX</small>
      </div>
      <div class="stage-pill">P<?= str_pad((string) STAGE, 2, '0', STR_PAD_LEFT) ?> &middot; <?= e(STAGE_TITLE) ?></div>
    </div>
  </header>
  <div class="app-shell">
    <aside class="app-sidebar" aria-label="Navegaci&oacute;n">
      <nav id="app-nav" class="side-nav" aria-label="Men&uacute; principal"><?= $navHtml ?></nav>
      <div class="sidebar-foot">Laboratorio con datos ficticios.<br>Uso exclusivo en localhost.</div>
    </aside>
    <main id="contenido" class="app-content" aria-live="polite" aria-busy="true">
      <section class="panel"><h2>Cargando contenido...</h2></section>
    </main>
  </div>
  <div id="modal-root"></div>
  <div id="avisos" class="toast-host" role="status" aria-live="polite"></div>
  <footer class="app-footer">SC-502 &middot; Ambiente Web Cliente/Servidor &middot; Ejemplo acad&eacute;mico ficticio</footer>
  <script src="assets/js/jquery-3.7.1.min.js"></script>
  <script src="assets/js/app.js"></script>
  <noscript><p class="no-script">Esta demostraci&oacute;n requiere JavaScript para cargar vistas parciales.</p></noscript>
</body>
</html>

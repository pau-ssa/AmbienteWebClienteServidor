<?php
$active = $data['active'] ?? '';
$usuario = Auth::user();
?>
<!doctype html>
<html lang="es-CR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($usuario): ?>
        <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <?php endif; ?>
    <title><?= e($data['title'] ?? 'Federación Galáctica') ?> | SC-502</title>
    <link rel="stylesheet" href="assets/css/ort-fidelitas.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <script src="assets/js/app.js" defer></script>
    <!-- <script src="assets/js/consulta-naves.js" defer></script> 
    <script src="assets/js/asignacion-naves.js" defer></script>-->
    <?php foreach ($data['scripts'] ?? [] as $script): ?>
        <script src="assets/js/<?= e($script) ?>" defer></script>
    <?php endforeach; ?>
</head>

<body class="app-shell">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="site-header">
        <div class="container navbar app-navbar">
            <a class="app-brand" href="index.php?route=dashboard">
                <span class="brand-mark" aria-hidden="true">FG</span>
                <span>
                    <strong>Federación Galáctica</strong>
                    <small>Administración de naves</small>
                </span>
            </a>
            <?php if (($data['showMenu'] ?? false) && $usuario): ?>
                <nav aria-label="Menú principal">
                    <ul class="nav">
                        <li><a class="nav-link<?= $active === 'inicio' ? ' active' : '' ?>"
                               <?= $active === 'inicio' ? 'aria-current="page"' : '' ?>
                               href="index.php?route=dashboard">Inicio</a>
                        </li>
                        <li>
                            <a class="nav-link<?= $active === 'consulta' ? ' active' : '' ?>"
                               <?= $active === 'consulta' ? 'aria-current="page"' : '' ?>
                               href="index.php?route=naves">Consulta de naves</a>
                        </li>
                        <!-- <li><a class="nav-link active" aria-current="page" href="index.php?route=dashboard">Inicio</a></li>
                        El estudiante incorpora aquí las opciones de los nuevos módulos.  
                        <li><a class="nav-link" aria-current="page" href="index.php?route=naves">Consultas</a></li>  -->
                        <li><a class="nav-link" aria-current="page" href="index.php?route=naves/asignacion">Asignaciones</a></li>
                        <li>
                            <form action="index.php?route=logout" method="post" class="nav-logout">
                                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                                <button type="submit" class="btn btn-outline">Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </nav>
            <?php else: ?>
                <span class="app-course">SC-502 · Caso de estudio 2</span>
            <?php endif; ?>
        </div>
    </header>
    <main id="contenido" class="container app-main">
        <?php require $viewPath; ?>
    </main>
    <footer class="app-footer">
        <div class="container footer-inner">
            <span>Universidad Fidélitas · Ambiente Web Cliente/Servidor</span>
            <span>Laboratorio local · Caso de estudio 2 · Maria Paula Salas Soto</span>
        </div>
    </footer>
</body>

</html>
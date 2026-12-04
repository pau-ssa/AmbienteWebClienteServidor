<!doctype html>
<html lang="es-CR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($data['title'] ?? 'Federación Galáctica') ?> | SC-502</title>
    <link rel="stylesheet" href="assets/css/ort-fidelitas.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body class="app-shell">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="site-header">
        <div class="container navbar app-navbar">
            <a class="app-brand" href="index.php"><span class="brand-mark" aria-hidden="true">FG</span><span><strong>Federación Galáctica</strong><small>Administración de naves</small></span></a>
            <?php if ($data['showMenu'] ?? false): ?>
            <nav aria-label="Menú principal">
                <ul class="nav">
                    <li><a class="nav-link active" aria-current="page" href="index.php?route=dashboard">Inicio</a></li>
                    <!-- El estudiante incorpora aquí las opciones de los nuevos módulos. -->
                    <li><a class="nav-link" href="index.php?route=login">Volver al login</a></li>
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
            <span>Laboratorio local · Proyecto base</span>
        </div>
    </footer>
</body>
</html>

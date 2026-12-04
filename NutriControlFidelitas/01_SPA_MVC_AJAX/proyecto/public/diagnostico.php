<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

use App\Core\Db;

$phpVersion = PHP_VERSION;
$extension = extension_loaded('pdo_mysql');
$mysql = false;
$details = 'MySQL no comprobado';
try {
    if (!$extension) {
        $details = 'Falta habilitar la extension pdo_mysql de PHP en XAMPP.';
    } else {
        $row = Db::pdo()->query('SELECT DATABASE() AS name, VERSION() AS version')->fetch();
        $mysql = true;
        $details = 'Base: ' . $row['name'] . ' | Servidor: ' . $row['version'];
    }
} catch (Throwable $error) {
    $details = 'Fallo de conexion. Revise SQL, usuario, puerto y servicio MySQL.';
}
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diagnostico NutriControl</title>
    <style>
        body {
            font: 16px/1.6 Arial;
            max-width: 780px;
            margin: 40px auto;
            padding: 16px
        }

        .ok {
            color: #287650
        }

        .bad {
            color: #a22
        }

        code {
            background: #eff4f9;
            padding: 4px
        }
    </style>
</head>

<body>
    <h1>Diagn&oacute;stico de P<?= STAGE ?></h1>
    <p>PHP: <strong><?= e($phpVersion) ?></strong></p>
    <p>pdo_mysql: <strong class="<?= $extension ? 'ok' : 'bad' ?>"><?= $extension ? 'Disponible' : 'No disponible' ?></strong></p>
    <p>Base de datos: <strong class="<?= $mysql ? 'ok' : 'bad' ?>"><?= $mysql ? 'Conectada' : 'No conectada' ?></strong></p>
    <p><?= e($details) ?></p>
    <p>Base esperada: <code><?= e(DB_NAME) ?></code></p>
    <p>Ruta: <a href="index.php">Abrir aplicaci&oacute;n</a></p>
</body>

</html>
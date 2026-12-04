<?php
// Herramienta auxiliar de instalación. Disponible únicamente desde localhost.
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Diagnóstico disponible únicamente desde localhost.');
}
require_once __DIR__ . '/../app/bootstrap.php';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');

$checks = [];
$checks[] = ['PHP', version_compare(PHP_VERSION, '8.0.0', '>='), 'Versión detectada: ' . PHP_VERSION . '. Se requiere PHP 8.0 o superior.'];
$hasPdo = class_exists('PDO');
$hasMysql = $hasPdo && in_array('mysql', PDO::getAvailableDrivers(), true);
$checks[] = ['PDO MySQL', $hasMysql, $hasMysql ? 'Controlador disponible.' : 'Habilite pdo_mysql en php.ini y reinicie Apache.'];
$connected = false;
$found = false;
$verified = false;
if ($hasMysql) {
    try {
        $pdo = Database::connect();
        $connected = true;
        $statement = $pdo->prepare('SELECT password_hash FROM Usuarios WHERE usuario = :usuario LIMIT 1');
        $statement->execute(['usuario' => 'estudiante']);
        $row = $statement->fetch();
        $found = $row !== false;
        $verified = $found && password_verify('Fidelitas2026!', $row['password_hash']);
    } catch (Throwable $exception) {
        error_log('Diagnóstico SC-502: ' . $exception->getMessage());
    }
}
$checks[] = ['Conexión MySQL', $connected, $connected ? 'Conexión a la base de autenticación establecida.' : 'Revise MySQL, el puerto, las credenciales y la importación SQL.'];
$checks[] = ['Tabla y usuario de prueba', $found, $found ? 'Se encontró el registro del usuario de laboratorio.' : 'Importe el script SQL y revise la tabla Usuarios.'];
$checks[] = ['Credencial inicial', $verified, $verified ? 'La contraseña de laboratorio coincide con su hash.' : 'No se pudo validar la contraseña inicial. Consulte la guía.'];
$allOk = !in_array(false, array_column($checks, 1), true);
?>
<!doctype html>
<html lang="es-CR">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diagnóstico local | SC-502</title>
    <link rel="stylesheet" href="assets/css/ort-fidelitas.css"><link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="app-shell">
<header class="course-header"><div class="container"><p class="course-kicker">SC-502 · Instalación local</p><h1>Diagnóstico del proyecto base</h1><p class="mb-0">Verificación de PHP, PDO y la autenticación de laboratorio.</p></div></header>
<main class="container app-main">
    <div class="alert <?= $allOk ? 'alert-success' : 'alert-warning' ?>" role="status"><?= $allOk ? 'Entorno de autenticación listo.' : 'Existen comprobaciones pendientes. Revise los detalles.' ?></div>
    <div class="table-responsive"><table class="table table-striped diag-list"><thead><tr><th>Componente</th><th>Resultado</th><th>Detalle</th></tr></thead><tbody>
    <?php foreach ($checks as [$name, $ok, $detail]): ?>
        <tr><td><?= e($name) ?></td><td class="<?= $ok ? 'diag-ok' : 'diag-fail' ?>"><?= $ok ? 'Correcto' : 'Pendiente' ?></td><td><?= e($detail) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <p class="mt-4">Este diagnóstico no comprueba los módulos que el estudiante debe desarrollar.</p>
    <a class="btn btn-primary" href="index.php?route=login">Ir al login</a>
</main>
<footer class="app-footer"><div class="container">Universidad Fidélitas · Laboratorio local</div></footer>
</body></html>

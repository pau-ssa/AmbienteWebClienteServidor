<?php

require_once __DIR__ . '/../app/bootstrap.php';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');

$router = new Router();
$router->add('GET', 'login', LoginController::class, 'index');
$router->add('POST', 'login', LoginController::class, 'authenticate');
$router->add('GET', 'dashboard', DashboardController::class, 'index');

// Las rutas de los nuevos módulos se agregarán en esta sección.
$route = $_GET['route'] ?? 'login';
try {
    if (!is_string($route)) {
        http_response_code(400);
        View::render('errors/error', ['title' => 'Solicitud inválida', 'message' => 'La ruta debe ser un valor de texto.']);
    } else {
        $router->dispatch($_SERVER['REQUEST_METHOD'], $route);
    }
} catch (Throwable $exception) {
    // Evitar mostrar credenciales, consultas o detalles internos al usuario.
    error_log('CasoEstudioNavesMVC: ' . $exception->getMessage());
    http_response_code(500);
    View::render('errors/error', [
        'title' => 'No fue posible procesar la solicitud',
        'message' => 'Revise los servicios de XAMPP y ejecute el diagnóstico local.'
    ]);
}

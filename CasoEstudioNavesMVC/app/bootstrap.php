<?php
declare(strict_types=1);

// Carga de componentes comunes y manejo de sesión.
date_default_timezone_set('America/Costa_Rica');
require_once __DIR__ . '/Core/helpers.php';
require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/View.php';
require_once __DIR__ . '/Core/Router.php';
require_once __DIR__ . '/Core/Response.php';
require_once __DIR__ . '/Core/Csrf.php';
require_once __DIR__ . '/Core/Auth.php';
require_once __DIR__ . '/Models/LoginModel.php';
require_once __DIR__ . '/Models/NavesModel.php';
require_once __DIR__ . '/Controllers/LoginController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';
require_once __DIR__ . '/Controllers/NavesController.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.use_strict_mode', '1');
    session_name('CASO_NAVES_SESS');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}


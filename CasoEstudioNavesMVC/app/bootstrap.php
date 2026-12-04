<?php

// Carga de componentes comunes. Agregue aquí las dependencias de nuevos módulos.
date_default_timezone_set('America/Costa_Rica');
require_once __DIR__ . '/Core/helpers.php';
require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/View.php';
require_once __DIR__ . '/Core/Router.php';
require_once __DIR__ . '/Models/LoginModel.php';
require_once __DIR__ . '/Controllers/LoginController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';

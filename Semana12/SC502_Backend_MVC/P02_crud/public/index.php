<?php
declare(strict_types=1);
// Front controller: unico punto de entrada de la API.
ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');
require __DIR__.'/../app/views/JsonView.php';
require __DIR__.'/../app/Http.php';
require __DIR__.'/../app/models/Categoria.php';
require __DIR__.'/../app/controllers/CategoriaController.php';
require __DIR__.'/../app/JsonStore.php';
$config = require __DIR__.'/../config.php';
try {
    $method = $_SERVER['REQUEST_METHOD'];
    cors($config['origins'], ['GET','POST','PUT','DELETE','OPTIONS'], $config['cors']);
    $path = rtrim($_SERVER['PATH_INFO'] ?? '', '/');
    if ($path === '' && $method === 'GET') JsonView::send(200, ['servicio'=>'Categorias MVC','prototipo'=>2]);
    if (!preg_match('~^/categorias(?:/([1-9][0-9]{0,9}))?$~D', $path, $m)) throw new ApiError(404, 'Ruta no encontrada');
    $id = isset($m[1]) ? (int)$m[1] : null;
    (new CategoriaController(new Categoria($config)))->handle($method, $id);
} catch (ApiError $e) {
    JsonView::send($e->status, ['error'=>$e->getMessage()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    JsonView::send(500, ['error'=>'Error interno del servidor']);
}

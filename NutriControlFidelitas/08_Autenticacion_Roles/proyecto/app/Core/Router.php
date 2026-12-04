<?php
declare(strict_types=1);
namespace App\Core;

use Throwable;

final class Router
{
    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $action = (string) ($_GET['action'] ?? 'inicio');
        $routesGet = [
            'inicio' => [\App\Controllers\InicioController::class, 'index'],
            'pacientes' => [\App\Controllers\PacienteController::class, 'index'],
            'ficha' => [\App\Controllers\PacienteController::class, 'ficha'],
            'mediciones' => [\App\Controllers\MedicionController::class, 'index'],
            'plan' => [\App\Controllers\PlanController::class, 'index'],
            'consumos' => [\App\Controllers\ConsumoController::class, 'index'],
            'historial' => [\App\Controllers\HistorialController::class, 'index'],
            'medicion_editar' => [\App\Controllers\MedicionController::class, 'edit'],
            'entrar_form' => [\App\Controllers\AuthController::class, 'form'],
        ];
        $routesPost = [
            'medicion_guardar' => [\App\Controllers\MedicionController::class, 'save'],
            'plan_guardar' => [\App\Controllers\PlanController::class, 'save'],
            'consumo_guardar' => [\App\Controllers\ConsumoController::class, 'save'],
            'consumo_eliminar' => [\App\Controllers\ConsumoController::class, 'delete'],
            'medicion_actualizar' => [\App\Controllers\MedicionController::class, 'update'],
            'entrar' => [\App\Controllers\AuthController::class, 'login'],
            'salir' => [\App\Controllers\AuthController::class, 'logout'],
        ];
        try {
            if (!in_array($method, ['GET', 'POST'], true)) {
                throw new HttpError(405, 'Metodo HTTP no permitido.');
            }
            if ($method === 'POST') {
                Csrf::verify();
            }

            if (STAGE >= 8 && !in_array($action, ['entrar', 'entrar_form'], true)
                && !Auth::user()) {
                throw new HttpError(401, 'Debe iniciar sesion.');
            }

            $routes = $method === 'GET' ? $routesGet : $routesPost;
            if (!isset($routes[$action])) {
                throw new HttpError(404, 'Ruta no encontrada para este prototipo.');
            }
            [$class, $handler] = $routes[$action];
            (new $class())->$handler();
        } catch (HttpError $error) {
            http_response_code($error->status);
            header('X-Nutri-Error: ' . rawurlencode($error->getMessage()));
            if ($method === 'POST') {
                Response::json(['ok' => false, 'error' => $error->getMessage()], $error->status);
            } else {
                Response::fragment('shared/error', ['message' => $error->getMessage()]);
            }
        } catch (Throwable $error) {
            error_log('NutriControl unhandled: ' . $error->getMessage());
            http_response_code(500);
            header('X-Nutri-Error: Error%20interno%20del%20servidor');
            if ($method === 'POST') {
                Response::json(['ok' => false, 'error' => 'Error interno del servidor.'], 500);
            } else {
                Response::fragment('shared/error', ['message' => 'Error interno del servidor.']);
            }
        }
    }
}

<?php
declare(strict_types=1);

final class Router
{
    // ACCESOS X RUTA--  PUBLIC:sin sesión (login) // VIEW:necesita sesión; sin ella redirige al login //JSON:necesita sesión; sino da 401 en JSON (fetch)
    private const ACCESS = ['public', 'view', 'json'];
    private array $routes = [];

    public function add(string $method, string $route, string $controller, string $action, string $access = 'view'): void
    {
        if (!in_array($access, self::ACCESS, true)) {
            throw new InvalidArgumentException('Acceso no válido.');
        }
        $this->routes[$route][$method] = [$controller, $action, $access];
    }

    public function dispatch(string $method, string $route): void
    {
        if (!isset($this->routes[$route])) {
            http_response_code(404);
            View::render('errors/error', [
                'title' => 'Ruta no encontrada', 'message' => 'La opción solicitada no existe.'
            ]);
            return;
        }
        if (!isset($this->routes[$route][$method])) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_keys($this->routes[$route])));
            View::render('errors/error', [
                'title' => 'Método no permitido', 'message' => 'La solicitud utiliza un método HTTP no admitido.'
            ]);
            return;
        }
        [$controller, $action, $access] = $this->routes[$route][$method];

        // Control de acceso central
        if ($access === 'view') {
            Auth::requireView();
        } elseif ($access === 'json') {
            Auth::requireJson();
        }

        // Todo POST tiene que traer un token CSRF válido.
        if ($method === 'POST' && !Csrf::verify()) {
            if ($access === 'json') {
                Response::json(['ok' => false, 'mensaje' => 'Solicitud rechazada: token CSRF ausente o incorrecto.'], 403);
            } else {
                http_response_code(403);
                View::render('errors/error', [
                    'title' => 'Solicitud no válida', 'message' => 'El formulario expiró. Recargue la página e intente de nuevo.'
                ]);
            }
            return;
        }
        (new $controller())->$action();
    }
}
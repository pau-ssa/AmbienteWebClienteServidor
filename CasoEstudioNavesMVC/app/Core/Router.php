<?php

final class Router
{
    private array $routes = [];

    public function add(string $method, string $route, string $controller, string $action): void
    {
        $this->routes[$route][$method] = [$controller, $action];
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
        [$controller, $action] = $this->routes[$route][$method];
        (new $controller())->$action();
    }
}

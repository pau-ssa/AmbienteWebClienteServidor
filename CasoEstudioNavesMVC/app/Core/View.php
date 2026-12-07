<?php
declare(strict_types=1);

final class View
{
    public static function render(string $view, array $data = []): void
    {
        // La ruta de vista se define en el controlador, no en la solicitud HTTP.
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!is_file($viewPath)) {
            throw new RuntimeException('Vista no disponible.');
        }
        require __DIR__ . '/../Views/layouts/layout.php';
    }
}

<?php
declare(strict_types=1);
namespace App\Core;

final class View
{
    public static function html(string $template, array $data = []): string
    {
        if (!preg_match('~^[a-z0-9/_-]+$~i', $template)) {
            throw new HttpError(500, 'Plantilla no valida.');
        }
        $path = __DIR__ . '/../Views/' . $template . '.php';
        if (!is_file($path)) {
            throw new HttpError(500, 'No se encontro una vista solicitada.');
        }
        ob_start();
        try {
            extract($data, EXTR_SKIP);
            require $path;
            return (string) ob_get_clean();
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }
}

<?php
declare(strict_types=1);
namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verify(): void
    {
        $provided = $_POST['_token'] ?? '';
        if (!is_string($provided) || !hash_equals(self::token(), $provided)) {
            throw new HttpError(403, 'Solicitud rechazada: token CSRF ausente o incorrecto.');
        }
    }

    public static function rotate(): string
    {
        unset($_SESSION['csrf']);
        return self::token();
    }
}

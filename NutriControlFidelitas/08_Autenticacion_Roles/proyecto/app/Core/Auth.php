<?php
declare(strict_types=1);
namespace App\Core;

use App\Models\Usuario;

final class Auth
{
    private static ?array $cached = null;
    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (self::$loaded) {
            return self::$cached;
        }
        self::$loaded = true;
        $id = (int) ($_SESSION['user_id'] ?? 0);
        self::$cached = $id > 0 ? Usuario::byId($id) : null;
        if (!self::$cached) {
            unset($_SESSION['user_id']);
        }
        return self::$cached;
    }

    public static function login(string $username, string $password): bool
    {
        $user = Usuario::byUsername($username);
        if (!$user || !password_verify($password, $user['clave_hash'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        self::$cached = $user;
        self::$loaded = true;
        Csrf::rotate();
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id']);
        session_regenerate_id(true);
        self::$cached = null;
        self::$loaded = true;
        Csrf::rotate();
    }

    public static function isProfessional(): bool
    {
        return (self::user()['rol'] ?? '') === 'nutricionista';
    }

    public static function isPatient(): bool
    {
        return (self::user()['rol'] ?? '') === 'paciente';
    }
}

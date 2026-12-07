<?php
declare(strict_types=1);

final class Auth
{
    private const SESSION_KEY = 'usuario';

    public static function user(): ?array
    {
        $user = $_SESSION[self::SESSION_KEY] ?? null;
        if (
            !is_array($user)
            || !isset($user['id'], $user['usuario'])
            || !is_int($user['id'])
            || $user['id'] < 1
            || !is_string($user['usuario'])
            || $user['usuario'] === ''
        ) {
            unset($_SESSION[self::SESSION_KEY]);// Datos de sesión ausentes o alterados: se descartan.
            return null;
        }

        return $user;
    }

  
    //Indica si existe una sesión válida.
    public static function check(): bool
    {
        return self::user() !== null;
    }

    //Recibe array que viene de LoginModel::authenticate() [id y usuario; sin password_hash]
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = [
            'id'=>(int) $user['id'],
            'usuario'=>(string) $user['usuario'],
        ];
        Csrf::rotate();
    }

    //Cierra la sesión por completo: datos, cookie y archivo de sesión.
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
    
    public static function requireView(): array
    {
        $user = self::user();
        if ($user === null) {
            header('Location: index.php?route=login', true, 302);
            exit;
        }
        return $user;
    }

     //Sin sesión: responde 401 en JSON (sin datos) y detiene la ejecución.
    public static function requireJson(): array
    {
        $user = self::user();
        if ($user === null) {
            Response::json([
                'ok'=> false,
                'mensaje'=>'La sesión no es válida o expiró. Inicie sesión nuevamente.',
            ], 401);
            exit;
        } return $user;
    }
}
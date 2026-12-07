<?php
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verify(): bool
    {
        $provided = $_POST['_token'] ?? '';
        return is_string($provided) && hash_equals(self::token(), $provided);
    }

    public static function rotate(): string
    {
        unset($_SESSION['csrf']);
        return self::token();
    }
}
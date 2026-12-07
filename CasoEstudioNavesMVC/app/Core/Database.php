<?php
declare(strict_types=1);

final class Database
{
    // Si otro módulo necesita su propia BD, puede indicar su nombre aquí.
    // El nombre debe provenir del código/configuración, nunca de una petición HTTP.
    public static function connect(?string $database = null): PDO
    {
        $config = require __DIR__ . '/../../config/database.php';
        $database = $database ?? $config['database'];

        if (!preg_match('/^[A-Za-z0-9_]+$/D', $database)) {
            throw new InvalidArgumentException('Nombre de base de datos no válido.');
        }

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'], $config['port'], $database, $config['charset']);

        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}

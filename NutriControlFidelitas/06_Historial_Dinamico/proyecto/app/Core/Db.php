<?php
declare(strict_types=1);
namespace App\Core;

use PDO;
use PDOException;

final class Db
{
    private static ?PDO $connection = null;

    public static function pdo(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }
        $settings = require PROJECT_ROOT . '/config/database.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $settings['host'],
            $settings['port'],
            $settings['database']
        );
        try {
            self::$connection = new PDO($dsn, $settings['user'], $settings['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            error_log('NutriControl database connection error: ' . $exception->getMessage());
            throw new HttpError(503, 'La base de datos no esta disponible. Revise el diagnostico.');
        }
        return self::$connection;
    }
}

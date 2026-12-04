<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Db;

final class Usuario
{
    public static function byUsername(string $username): ?array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT id, usuario, nombre, clave_hash, rol, paciente_id FROM usuarios '
            . 'WHERE usuario = ? AND activo = 1'
        );
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }

    public static function byId(int $id): ?array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT id, usuario, nombre, clave_hash, rol, paciente_id FROM usuarios '
            . 'WHERE id = ? AND activo = 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}

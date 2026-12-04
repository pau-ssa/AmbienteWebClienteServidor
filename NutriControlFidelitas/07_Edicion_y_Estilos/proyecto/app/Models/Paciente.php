<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Db;

final class Paciente
{
    public static function all(): array
    {
        return Db::pdo()->query(
            'SELECT id, nombre, fecha_nacimiento, objetivo FROM pacientes WHERE activo = 1 ORDER BY nombre'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT id, nombre, fecha_nacimiento, objetivo FROM pacientes WHERE id = ? AND activo = 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function exists(int $id): bool
    {
        return self::find($id) !== null;
    }
}

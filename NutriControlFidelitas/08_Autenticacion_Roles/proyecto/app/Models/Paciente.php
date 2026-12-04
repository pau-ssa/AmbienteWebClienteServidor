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

    public static function assignedTo(int $patientId, int $professionalId): bool
    {
        $stmt = Db::pdo()->prepare(
            'SELECT 1 FROM asignaciones WHERE paciente_id = ? AND nutricionista_id = ?'
        );
        $stmt->execute([$patientId, $professionalId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function allForProfessional(int $professionalId): array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT p.id, p.nombre, p.fecha_nacimiento, p.objetivo FROM pacientes p '
            . 'INNER JOIN asignaciones a ON a.paciente_id = p.id '
            . 'WHERE a.nutricionista_id = ? AND p.activo = 1 ORDER BY p.nombre'
        );
        $stmt->execute([$professionalId]);
        return $stmt->fetchAll();
    }
}

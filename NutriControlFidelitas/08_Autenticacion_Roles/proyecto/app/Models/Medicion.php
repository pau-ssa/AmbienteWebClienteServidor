<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Db;

final class Medicion
{
    public static function listFor(int $patientId): array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT id, paciente_id, fecha, peso_kg, cintura_cm, observacion '
            . 'FROM mediciones WHERE paciente_id = ? ORDER BY fecha DESC, id DESC LIMIT 30'
        );
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public static function countFor(int $patientId): int
    {
        $stmt = Db::pdo()->prepare('SELECT COUNT(*) FROM mediciones WHERE paciente_id = ?');
        $stmt->execute([$patientId]);
        return (int) $stmt->fetchColumn();
    }

    public static function create(int $patientId, string $fecha, float $peso, float $cintura, string $note): void
    {
        $stmt = Db::pdo()->prepare(
            'INSERT INTO mediciones (paciente_id, fecha, peso_kg, cintura_cm, observacion) '
            . 'VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$patientId, $fecha, $peso, $cintura, $note]);
    }

    public static function findFor(int $id, int $patientId): ?array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT id, paciente_id, fecha, peso_kg, cintura_cm, observacion '
            . 'FROM mediciones WHERE id = ? AND paciente_id = ?'
        );
        $stmt->execute([$id, $patientId]);
        return $stmt->fetch() ?: null;
    }

    public static function update(int $id, int $patientId, string $fecha, float $peso, float $cintura, string $note): bool
    {
        $stmt = Db::pdo()->prepare(
            'UPDATE mediciones SET fecha = ?, peso_kg = ?, cintura_cm = ?, observacion = ? '
            . 'WHERE id = ? AND paciente_id = ?'
        );
        $stmt->execute([$fecha, $peso, $cintura, $note, $id, $patientId]);
        return $stmt->rowCount() > 0;
    }
}

<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Db;

final class Consumo
{
    public static function listFor(int $patientId, ?string $date = null, string $order = 'desc'): array
    {
        $sql = 'SELECT id, paciente_id, fecha, momento, alimento, cantidad, notas, creado_en '
            . 'FROM consumos WHERE paciente_id = ?';
        $args = [$patientId];
        if ($date !== null) {
            $sql .= ' AND fecha = ?';
            $args[] = $date;
        }
        $sql .= $order === 'asc' ? ' ORDER BY id ASC LIMIT 80' : ' ORDER BY id DESC LIMIT 80';
        $stmt = Db::pdo()->prepare($sql);
        $stmt->execute($args);
        return $stmt->fetchAll();
    }

    public static function countFor(int $patientId): int
    {
        $stmt = Db::pdo()->prepare('SELECT COUNT(*) FROM consumos WHERE paciente_id = ?');
        $stmt->execute([$patientId]);
        return (int) $stmt->fetchColumn();
    }

    public static function create(int $id, string $date, string $moment, string $food, string $amount, string $notes): int
    {
        $stmt = Db::pdo()->prepare(
            'INSERT INTO consumos (paciente_id, fecha, momento, alimento, cantidad, notas) '
            . 'VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$id, $date, $moment, $food, $amount, $notes]);
        return (int) Db::pdo()->lastInsertId();
    }

    public static function findFor(int $recordId, int $patientId): ?array
    {
        $stmt = Db::pdo()->prepare(
            'SELECT id, paciente_id, fecha, momento, alimento, cantidad, notas, creado_en '
            . 'FROM consumos WHERE id = ? AND paciente_id = ?'
        );
        $stmt->execute([$recordId, $patientId]);
        return $stmt->fetch() ?: null;
    }

    public static function delete(int $id, int $patientId): bool
    {
        $stmt = Db::pdo()->prepare('DELETE FROM consumos WHERE id = ? AND paciente_id = ?');
        $stmt->execute([$id, $patientId]);
        return $stmt->rowCount() > 0;
    }
}

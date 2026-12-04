<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Db;
use PDO;
use Throwable;

final class Plan
{
    public const MOMENTS = ['Desayuno', 'Merienda', 'Almuerzo', 'Cena'];

    public static function forDate(int $patientId, string $date): ?array
    {
        $stmt = Db::pdo()->prepare('SELECT id, titulo FROM planes WHERE paciente_id = ? AND fecha = ?');
        $stmt->execute([$patientId, $date]);
        $plan = $stmt->fetch();
        if (!$plan) {
            return null;
        }
        $stmt = Db::pdo()->prepare('SELECT momento, descripcion FROM plan_comidas WHERE plan_id = ? ORDER BY orden');
        $stmt->execute([$plan['id']]);
        $plan['comidas'] = $stmt->fetchAll();
        return $plan;
    }

    public static function save(int $patientId, string $date, array $meals): void
    {
        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO planes (paciente_id, fecha, titulo) VALUES (?, ?, ?) '
                . 'ON DUPLICATE KEY UPDATE titulo = VALUES(titulo)'
            );
            $stmt->execute([$patientId, $date, 'Ejemplo educativo registrado por el profesional']);
            $find = $pdo->prepare('SELECT id FROM planes WHERE paciente_id = ? AND fecha = ?');
            $find->execute([$patientId, $date]);
            $planId = (int) $find->fetchColumn();
            $delete = $pdo->prepare('DELETE FROM plan_comidas WHERE plan_id = ?');
            $delete->execute([$planId]);
            $insert = $pdo->prepare(
                'INSERT INTO plan_comidas (plan_id, momento, descripcion, orden) VALUES (?, ?, ?, ?)'
            );
            foreach (self::MOMENTS as $order => $moment) {
                $insert->execute([$planId, $moment, $meals[$moment], $order + 1]);
            }
            $pdo->commit();
        } catch (Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }
}

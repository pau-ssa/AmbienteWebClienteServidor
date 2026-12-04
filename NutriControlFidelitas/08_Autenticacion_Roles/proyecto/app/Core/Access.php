<?php
declare(strict_types=1);
namespace App\Core;

use App\Models\Paciente;

final class Access
{
    public static function user(): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new HttpError(401, 'Debe iniciar sesion para continuar.');
        }
        return $user;
    }

    public static function professional(): void
    {
        if (!Auth::isProfessional()) {
            throw new HttpError(403, 'Esta operacion pertenece al profesional de nutricion.');
        }
    }

    public static function patientId(mixed $raw = null): int
    {
        $user = self::user();
        if ($raw === null || $raw === '') {
            if ($user['rol'] === 'paciente') {
                $raw = $user['paciente_id'];
            } else {
                $available = self::patients();
                $raw = $available[0]['id'] ?? 0;
            }
        }
        $id = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || !Paciente::exists((int) $id)) {
            throw new HttpError(404, 'Paciente inexistente o identificador invalido.');
        }
        if ($user['rol'] === 'paciente' && (int) $user['paciente_id'] !== (int) $id) {
            throw new HttpError(403, 'No puede consultar el expediente de otro paciente.');
        }
        if ($user['rol'] === 'nutricionista' && !Paciente::assignedTo((int) $id, (int) $user['id'])) {
            throw new HttpError(403, 'Paciente no asignado a su cuenta profesional.');
        }
        return (int) $id;
    }

    public static function patients(): array
    {
        $user = self::user();
        if ($user['rol'] === 'paciente') {
            $patient = Paciente::find((int) $user['paciente_id']);
            return $patient ? [$patient] : [];
        }
        return Paciente::allForProfessional((int) $user['id']);
    }

    public static function canLog(int $patientId): void
    {
        self::patientId($patientId);
        if (!Auth::isPatient()) {
            throw new HttpError(403, 'Solo la cuenta del paciente registra su consumo.');
        }
    }
}

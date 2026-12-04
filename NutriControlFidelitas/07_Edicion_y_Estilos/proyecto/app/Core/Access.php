<?php
declare(strict_types=1);
namespace App\Core;

use App\Models\Paciente;

// P01-P07: fictitious local demo data. P08 replaces this class with real rules.
final class Access
{
    public static function patientId(mixed $raw = null): int
    {
        if ($raw === null || $raw === '') {
            return 1;
        }
        $id = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            throw new HttpError(422, 'Identificador de paciente no valido.');
        }
        if (!Paciente::exists((int) $id)) {
            throw new HttpError(404, 'No se encontro el paciente.');
        }
        return (int) $id;
    }

    public static function patients(): array
    {
        return Paciente::all();
    }

    public static function professional(): void
    {
        // No authentication before P08. Use localhost and fabricated information.
    }

    public static function canLog(int $patientId): void
    {
        self::patientId($patientId);
    }
}

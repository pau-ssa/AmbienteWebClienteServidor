<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Access;
use App\Core\HttpError;
use App\Core\Response;
use App\Models\Paciente;

final class PacienteController
{
    public function index(): void
    {
        Access::professional();
        Response::fragment('pacientes/lista', ['patients' => Access::patients()]);
    }

    public function ficha(): void
    {
        $id = Access::patientId($_GET['paciente_id'] ?? null);
        $patient = Paciente::find($id);
        if (!$patient) {
            throw new HttpError(404, 'Paciente no encontrado.');
        }
        Response::fragment('pacientes/ficha', ['patient' => $patient]);
    }
}

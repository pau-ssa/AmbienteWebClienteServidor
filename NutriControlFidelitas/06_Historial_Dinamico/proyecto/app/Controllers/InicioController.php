<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Access;
use App\Core\Response;
use App\Models\Paciente;

final class InicioController
{
    public function index(): void
    {
        $patients = Access::patients();
        Response::fragment('shared/inicio', [
            'patients' => $patients,
            'count' => count($patients),
        ]);
    }
}

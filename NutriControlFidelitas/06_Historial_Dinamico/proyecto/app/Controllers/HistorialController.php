<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Access;
use App\Core\Response;
use App\Models\Consumo;
use App\Models\Paciente;

final class HistorialController
{
    public function index(): void
    {
        $id = Access::patientId($_GET['paciente_id'] ?? null);
        $date = date_input($_GET['fecha'] ?? today());
        $order = ($_GET['orden'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        Response::fragment('consumos/historial', [
            'patient' => Paciente::find($id),
            'patients' => Access::patients(),
            'items' => Consumo::listFor($id, $date, $order),
            'date' => $date, 'order' => $order,
        ]);
    }
}

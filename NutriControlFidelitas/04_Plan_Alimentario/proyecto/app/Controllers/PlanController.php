<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Access;
use App\Core\HttpError;
use App\Core\Response;
use App\Core\View;
use App\Models\Paciente;
use App\Models\Plan;

final class PlanController
{
    public function index(): void
    {
        $id = Access::patientId($_GET['paciente_id'] ?? null);
        $date = date_input($_GET['fecha'] ?? today());
        Response::fragment('planes/index', self::viewData($id, $date));
    }

    public function save(): void
    {
        Access::professional();
        $id = Access::patientId($_POST['paciente_id'] ?? null);
        $date = date_input($_POST['fecha'] ?? '');
        $rawMeals = $_POST['comidas'] ?? null;
        if (!is_array($rawMeals)) {
            throw new HttpError(422, 'Debe enviar las cuatro comidas del plan.');
        }
        $meals = [];
        foreach (Plan::MOMENTS as $moment) {
            $value = $rawMeals[$moment] ?? '';
            if (!is_string($value)) {
                throw new HttpError(422, 'Las comidas deben enviarse como texto.');
            }
            $value = trim($value);
            if ($value === '' || strlen($value) > 250) {
                throw new HttpError(422, 'Cada comida debe tener una descripcion de hasta 250 bytes.');
            }
            $meals[$moment] = $value;
        }
        Plan::save($id, $date, $meals);
        Response::json([
            'ok' => true, 'notice' => 'Plan almacenado en MySQL.',
            'view_html' => View::html('planes/index', self::viewData($id, $date)),
            'next_action' => 'plan',
        ]);
    }

    private static function viewData(int $patientId, string $date): array
    {
        return [
            'patient' => Paciente::find($patientId),
            'patients' => Access::patients(),
            'date' => $date,
            'plan' => Plan::forDate($patientId, $date),
        ];
    }
}

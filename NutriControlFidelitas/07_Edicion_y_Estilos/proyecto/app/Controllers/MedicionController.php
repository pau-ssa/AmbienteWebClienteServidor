<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Access;
use App\Core\HttpError;
use App\Core\Response;
use App\Core\View;
use App\Models\Medicion;
use App\Models\Paciente;

final class MedicionController
{
    public function index(): void
    {
        $patientId = Access::patientId($_GET['paciente_id'] ?? null);
        Response::fragment('mediciones/index', self::viewData($patientId));
    }

    public function save(): void
    {
        Access::professional();
        $patientId = Access::patientId($_POST['paciente_id'] ?? null);
        [$date, $weight, $waist, $note] = self::validatedInput();
        Medicion::create($patientId, $date, $weight, $waist, $note);
        Response::json([
            'ok' => true,
            'notice' => 'Medicion guardada correctamente en MySQL.',
            'view_html' => View::html('mediciones/index', self::viewData($patientId)),
            'next_action' => 'mediciones',
        ]);
    }

    private static function viewData(int $patientId): array
    {
        return [
            'patient' => Paciente::find($patientId),
            'patients' => Access::patients(),
            'items' => Medicion::listFor($patientId),
            'count' => Medicion::countFor($patientId),
        ];
    }

    private static function validatedInput(): array
    {
        $date = date_input($_POST['fecha'] ?? '');
        $weight = filter_var($_POST['peso_kg'] ?? null, FILTER_VALIDATE_FLOAT);
        $waist = filter_var($_POST['cintura_cm'] ?? null, FILTER_VALIDATE_FLOAT);
        $note = post_text('observacion');
        if ($weight === false || $weight < 20 || $weight > 300) {
            throw new HttpError(422, 'Peso fuera del intervalo de prueba (20 a 300 kg).');
        }
        if ($waist === false || $waist < 30 || $waist > 250) {
            throw new HttpError(422, 'Cintura fuera del intervalo de prueba (30 a 250 cm).');
        }
        if (strlen($note) > 200) {
            throw new HttpError(422, 'La observacion no debe superar 200 bytes.');
        }
        return [$date, (float) $weight, (float) $waist, $note];
    }

    public function edit(): void
    {
        Access::professional();
        $patientId = Access::patientId($_GET['paciente_id'] ?? null);
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            throw new HttpError(422, 'Identificador de medicion invalido.');
        }
        $item = Medicion::findFor((int) $id, $patientId);
        if (!$item) {
            throw new HttpError(404, 'Medicion no encontrada.');
        }
        Response::fragment('mediciones/editar', ['item' => $item]);
    }

    public function update(): void
    {
        Access::professional();
        $patientId = Access::patientId($_POST['paciente_id'] ?? null);
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || !Medicion::findFor((int) $id, $patientId)) {
            throw new HttpError(404, 'Medicion no encontrada para el paciente indicado.');
        }
        [$date, $weight, $waist, $note] = self::validatedInput();
        Medicion::update((int) $id, $patientId, $date, $weight, $waist, $note);
        Response::json([
            'ok' => true,
            'notice' => 'Medicion actualizada sin recargar index.php.',
            'view_html' => View::html('mediciones/index', self::viewData($patientId)),
            'next_action' => 'mediciones',
        ]);
    }
}

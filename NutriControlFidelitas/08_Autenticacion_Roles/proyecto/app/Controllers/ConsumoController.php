<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Access;
use App\Core\HttpError;
use App\Core\Response;
use App\Core\View;
use App\Models\Consumo;
use App\Models\Paciente;

final class ConsumoController
{
    public function index(): void
    {
        $id = Access::patientId($_GET['paciente_id'] ?? null);
        Response::fragment('consumos/index', self::viewData($id));
    }


    public function save(): void
    {
        $id = Access::patientId($_POST['paciente_id'] ?? null);
        Access::canLog($id);
        [$date, $moment, $food, $amount, $note] = self::validatedInput();
        $recordId = Consumo::create($id, $date, $moment, $food, $amount, $note);
        $result = [
            'ok' => true,
            'notice' => 'Consumo guardado en MySQL; HTML construido en PHP.',
            'next_action' => 'consumos',
        ];
        if ($date === today()) {
            $item = Consumo::findFor($recordId, $id);
            $result['new_item_html'] = View::html('consumos/item', ['item' => $item]);
        } else {
            $result['view_html'] = View::html('consumos/index', self::viewData($id));
        }
        Response::json($result);
    }

    private static function viewData(int $patientId): array
    {
        return [
            'patient' => Paciente::find($patientId),
            'patients' => Access::patients(),
            'items' => Consumo::listFor($patientId, today()),
            'count' => Consumo::countFor($patientId),
            'date' => today(),
            'order' => 'desc',
        ];
    }

    private static function validatedInput(): array
    {
        $date = date_input($_POST['fecha'] ?? '');
        $moment = post_text('momento');
        $food = post_text('alimento');
        $amount = post_text('cantidad');
        $note = post_text('notas');
        if (!in_array($moment, ['Desayuno', 'Merienda', 'Almuerzo', 'Cena'], true)) {
            throw new HttpError(422, 'El momento de comida no es valido.');
        }
        if ($food === '' || strlen($food) > 120 || $amount === '' || strlen($amount) > 50) {
            throw new HttpError(422, 'Alimento y cantidad son obligatorios y deben ser breves.');
        }
        if (strlen($note) > 200) {
            throw new HttpError(422, 'La nota es demasiado extensa.');
        }
        return [$date, $moment, $food, $amount, $note];
    }

    public function delete(): void
    {
        $patientId = Access::patientId($_POST['paciente_id'] ?? null);
        Access::canLog($patientId);
        $recordId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($recordId === false || !Consumo::delete((int) $recordId, $patientId)) {
            throw new HttpError(404, 'Registro no encontrado o no corresponde al paciente.');
        }
        Response::json(['ok' => true, 'notice' => 'Registro eliminado en MySQL.']);
    }
}

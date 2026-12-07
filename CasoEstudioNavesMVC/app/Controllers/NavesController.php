<?php

final class NavesController
{
    private const ESTADOS = ['Disponible', 'En misión', 'Mantenimiento'];
    private const MAX_TEXTO = 50; // VARCHAR(50)

    public function consulta(): void
    {
        View::render('naves/consulta', [
            'title'    => 'Consulta de naves',
            'showMenu' => true,
            'active'   => 'consulta',
            'estados'  => self::ESTADOS,
            'scripts'  => ['consulta-naves.js'],
        ]);
    }

    public function asignacion(): void
    {
        View::render('naves/asignacion', [
            'title'    => 'Asignación de misión',
            'showMenu' => true,
            'active'   => 'asignacion',
            'scripts'  => ['asignacion-mision.js'],
        ]);
    }

//asincronas-json
    public function listar(): void
    {
        $estado = $_GET['estado'] ?? '';
        $nombre = $_GET['nombre'] ?? '';

        if (!is_string($estado) || !is_string($nombre)) {
            Response::json(['ok' => false, 'mensaje' => 'Parámetros de búsqueda no válidos.'], 400);
            return;
        }

        $estado = trim($estado);
        $nombre = trim($nombre);

        // '' = todos los estados; cualquier otro valor debe estar en la lista.
        if ($estado !== '' && !in_array($estado, self::ESTADOS, true)) {
            Response::json(['ok' => false, 'mensaje' => 'El estado seleccionado no es válido.'], 400);
            return;
        }

        // '' = todos los nombres; si se indica, máximo 50 caracteres permitidos.
        if (mb_strlen($nombre) > self::MAX_TEXTO) {
            Response::json(['ok' => false, 'mensaje' => 'El nombre a buscar admite máximo 50 caracteres.'], 400);
            return;
        }
        if ($nombre !== '' && !preg_match('/^[\p{L}\p{N} .\-]+$/u', $nombre)) {
            Response::json(['ok' => false, 'mensaje' => 'El nombre solo puede contener letras, números, espacios, punto y guion.'], 400);
            return;
        }

        try {
            $naves = (new NavesModel())->consultar($estado, $nombre);
        } catch (Throwable $exception) {
            $this->errorInterno($exception);
            return;
        }

        Response::json([
            'ok'    => true,
            'total' => count($naves),
            'naves' => $naves,
        ]);
    }

    // GET index.php?route=naves/disponibles
    public function disponibles(): void
    {
        try {
            $naves = (new NavesModel())->disponibles();
        } catch (Throwable $exception) {
            $this->errorInterno($exception);
            return;
        }

        Response::json([
            'ok'    => true,
            'total' => count($naves),
            'naves' => $naves,
        ]);
    }

    public function asignar(): void
    {
        $idNave  = filter_var($_POST['idnave'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $piloto  = $_POST['piloto'] ?? '';
        $destino = $_POST['destino'] ?? '';

        $errores = [];

        if ($idNave === false) {
            $errores['idnave'] = 'Seleccione una nave disponible.';
        }

        $piloto = is_string($piloto) ? trim($piloto) : '';
        $errorPiloto = $this->validarTexto($piloto, 'piloto');
        if ($errorPiloto !== null) {
            $errores['piloto'] = $errorPiloto;
        }

        $destino = is_string($destino) ? trim($destino) : '';
        $errorDestino = $this->validarTexto($destino, 'destino');
        if ($errorDestino !== null) {
            $errores['destino'] = $errorDestino;
        }

        if ($errores !== []) {
            Response::json([
                'ok'      => false,
                'mensaje' => 'Revise los datos de la misión.',
                'errores' => $errores,
            ], 422);
            return;
        }

        try {
            $actualizada = (new NavesModel())->asignarMision((int) $idNave, $piloto, $destino);
        } catch (Throwable $exception) {
            $this->errorInterno($exception);
            return;
        }

        if (!$actualizada) {
            Response::json([
                'ok'      => false,
                'mensaje' => 'La nave seleccionada no existe o ya no está disponible.',
            ], 409);
            return;
        }

        Response::json([
            'ok'       => true,
            'mensaje'  => 'Misión asignada correctamente.',
            'redirect' => 'index.php?route=naves',
        ]);
    }


    private function validarTexto(string $valor, string $campo): ?string
    {
        if ($valor === '') {
            return "El {$campo} es obligatorio.";
        }
        if (mb_strlen($valor) > self::MAX_TEXTO) {
            return "El {$campo} admite máximo 50 caracteres.";
        }
        if (!preg_match('/^[\p{L}\p{N} .,\'\-]+$/u', $valor)) {
            return "El {$campo} contiene caracteres no permitidos.";
        }
        return null;
    }

    // Error, responde JSON/ catch de public/index.php da el HTML, que fetch carga
    private function errorInterno(Throwable $exception): void
    {
        error_log('CasoEstudioNavesMVC NavesController: ' . $exception->getMessage());
        Response::json([
            'ok'      => false,
            'mensaje' => 'No fue posible procesar la solicitud. Intente de nuevo.',
        ], 500);
    }
}
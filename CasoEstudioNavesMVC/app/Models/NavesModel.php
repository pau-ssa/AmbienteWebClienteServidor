<?php
declare(strict_types=1);

final class NavesModel
{
    private const DATABASE = 'CasoEstudioNaves';
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect(self::DATABASE);
    }


    public function consultar(string $estado, string $nombre): array
    {
        return $this->filas('SP_ConsultarNaves', [$estado, $nombre]);
    }

    public function disponibles(): array
    {
        return $this->filas('SP_ConsultarNavesDisponibles');
    }


    public function asignarMision(int $idNave, string $piloto, string $destino): bool
    {
        $resultado = $this->filas('SP_AsignarMision', [$idNave, $piloto, $destino]);
        return (int) ($resultado[0]['FILASAFECTADAS'] ?? 0) === 1;
    }

    private function filas(string $procedimiento, array $parametros = []): array
    {
        // El nombre del procedimiento no es un parámetro SQL
        if (!preg_match('/\ASP_[A-Za-z]+\z/D', $procedimiento)) {
            throw new InvalidArgumentException('Procedimiento no permitido.');
        }

        $marcas = implode(',', array_fill(0, count($parametros), '?'));
        $consulta = $this->db->prepare('CALL ' . $procedimiento . '(' . $marcas . ')');

        foreach (array_values($parametros) as $posicion => $valor) {
            $tipo = is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $consulta->bindValue($posicion + 1, $valor, $tipo);
        }

        $consulta->execute();
        try {
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } finally {
            $consulta->closeCursor();
        }
    }
}

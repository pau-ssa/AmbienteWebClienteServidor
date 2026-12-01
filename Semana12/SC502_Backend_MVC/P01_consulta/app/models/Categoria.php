<?php
declare(strict_types=1);
// Modelo de solo lectura: datos de ejemplo sin persistencia.
final class Categoria {
    public function listar(): array {
        return json_decode(file_get_contents(__DIR__.'/../../storage/seed.json'), true, 32, JSON_THROW_ON_ERROR)['items'];
    }
    public function buscar(int $id): ?array {
        foreach ($this->listar() as $row) if ($row['id'] === $id) return $row;
        return null;
    }
}

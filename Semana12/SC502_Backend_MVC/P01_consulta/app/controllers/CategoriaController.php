<?php
declare(strict_types=1);
final class CategoriaController {
    public function __construct(private Categoria $model) {}
    public function handle(string $method, ?int $id): never {
        if ($method !== 'GET') { header('Allow: GET, OPTIONS'); throw new ApiError(405, 'Solo lectura'); }
        if ($id === null) JsonView::send(200, ['data'=>$this->model->listar()]);
        $row = $this->model->buscar($id);
        if (!$row) throw new ApiError(404, 'Categoria no encontrada');
        JsonView::send(200, ['data'=>$row]);
    }
}

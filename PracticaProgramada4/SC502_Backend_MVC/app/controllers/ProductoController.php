<?php
declare(strict_types=1);
// Controlador: traduce metodo HTTP y datos en operaciones del modelo.
final class ProductoController {
    public function __construct(private Producto $model) {}
    public function handle(string $method, ?int $id): never {
        if ($method === 'GET') {
            if ($id === null) JsonView::send(200, ['data'=>$this->model->listar()]);
            $row = $this->model->buscar($id);
            if (!$row) throw new ApiError(404, 'Producto no encontrado');
            JsonView::send(200, ['data'=>$row]);
        }
        if ($method === 'POST' && $id === null) {
            $row = $this->model->crear($this->validate(jsonBody()));
            JsonView::send(201, ['data'=>$row]);
        }
        if ($method === 'PUT' && $id !== null) {
            $row = $this->model->actualizar($id, $this->validate(jsonBody()));
            if (!$row) throw new ApiError(404, 'Producto no encontrado');
            JsonView::send(200, ['data'=>$row]);
        }
        if ($method === 'DELETE' && $id !== null) {
            if (!$this->model->eliminar($id)) throw new ApiError(404, 'Producto no encontrado');
            JsonView::send(204);
        }
        header('Allow: '.($id === null ? 'GET, POST, OPTIONS' : 'GET, PUT, DELETE, OPTIONS'));
        throw new ApiError(405, 'Metodo no permitido para este recurso');
    }
    private function validate(array $input): array {
        // Nombre: obligatorio, 1-100 caracteres
        $name = is_string($input['nombre'] ?? null) ? trim($input['nombre']) : '';
        if (!preg_match('/^.{1,100}$/us', $name)) {
            throw new ApiError(422, 'Nombre requerido (1-100 caracteres)');
        }
        // Precio: numero no negativo, hasta dos decimales
        $price = $input['precio'] ?? null;
        if (!is_int($price) && !is_float($price)) throw new ApiError(422, 'El precio debe ser un numero');
        if ($price < 0) throw new ApiError(422, 'El precio no puede ser negativo');
        if (abs($price * 100 - round($price * 100)) > 1e-6) throw new ApiError(422, 'El precio admite hasta dos decimales');
        if ($price > 9999999999.99) throw new ApiError(422, 'El precio es demasiado alto');
        // Existencias: entero no negativo
        $stock = $input['existencias'] ?? null;
        if (!is_int($stock) || $stock < 0 || $stock > 2147483647) {
            throw new ApiError(422, 'Las existencias deben ser un numero entero no negativo');
        }
        // Categoria: obligatoria y debe existir
        $categoryId = $input['categoriaId'] ?? null;
        if (!is_int($categoryId) || $categoryId < 1) throw new ApiError(422, 'Seleccione una categoria valida');
        if (!$this->model->categoriaExiste($categoryId)) throw new ApiError(422, 'La categoria no existe');
        return ['nombre'=>$name, 'precio'=>round((float)$price, 2), 'existencias'=>$stock, 'categoriaId'=>$categoryId];
    }
}
<?php
declare(strict_types=1);
// Modelo: acceso a datos. El controlador no conoce SQL ni archivos.
final class Producto {
    private PDO $pdo;
    private const SELECT = 'SELECT p.idProducto AS id, p.nombreProd AS nombre, p.precio, p.existencias,
                                   p.categoriaId, c.nombreCat AS categoria_nombre
                            FROM productos p INNER JOIN categorias c ON c.idCategoria = p.categoriaId';
    public function __construct(array $config) {
        if ($config['driver'] !== 'mysql') throw new ApiError(500, 'Productos requiere MySQL: cambie driver a mysql en config.php');
        $this->pdo = new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    // DECIMAL llega como texto desde PDO: se convierte a numero para el JSON.
    private function formato(array $row): array {
        $row['id'] = (int)$row['id'];
        $row['precio'] = (float)$row['precio'];
        $row['existencias'] = (int)$row['existencias'];
        $row['categoriaId'] = (int)$row['categoriaId'];
        return $row;
    }
    public function listar(): array {
        $rows = $this->pdo->query(self::SELECT.' ORDER BY p.idProducto')->fetchAll();
        return array_map(fn($r) => $this->formato($r), $rows);
    }
    public function buscar(int $id): ?array {
        $q = $this->pdo->prepare(self::SELECT.' WHERE p.idProducto = ?');
        $q->execute([$id]);
        $row = $q->fetch();
        return $row ? $this->formato($row) : null;
    }
    public function categoriaExiste(int $categoriaId): bool {
        $q = $this->pdo->prepare('SELECT 1 FROM categorias WHERE idCategoria = ?');
        $q->execute([$categoriaId]);
        return (bool)$q->fetchColumn();
    }
    public function crear(array $data): array {
        $q = $this->pdo->prepare('INSERT INTO productos (nombreProd, precio, existencias, categoriaId) VALUES (?, ?, ?, ?)');
        $q->execute([$data['nombre'], $data['precio'], $data['existencias'], $data['categoriaId']]);
        return $this->buscar((int)$this->pdo->lastInsertId());
    }
    public function actualizar(int $id, array $data): ?array {
        if (!$this->buscar($id)) return null;
        $q = $this->pdo->prepare('UPDATE productos SET nombreProd = ?, precio = ?, existencias = ?, categoriaId = ? WHERE idProducto = ?');
        $q->execute([$data['nombre'], $data['precio'], $data['existencias'], $data['categoriaId'], $id]);
        return $this->buscar($id);
    }
    public function eliminar(int $id): bool {
        $q = $this->pdo->prepare('DELETE FROM productos WHERE idProducto = ?');
        $q->execute([$id]);
        return $q->rowCount() > 0;
    }
}
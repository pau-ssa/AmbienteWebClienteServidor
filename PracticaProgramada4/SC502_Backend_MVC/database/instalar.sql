CREATE DATABASE IF NOT EXISTS sc502_Practica4
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sc502_Practica4;

--  CATEGORIAS 
CREATE TABLE IF NOT EXISTS categorias (
    idCategoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombreCat      VARCHAR(80)  NOT NULL UNIQUE,
    descripcion VARCHAR(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

--  PRODUCTOS 
-- categorias (1) — (N) productos
CREATE TABLE IF NOT EXISTS productos (
    idProducto   INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    nombreProd       VARCHAR(100)  NOT NULL,
    precio       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    existencias  INT           NOT NULL DEFAULT 0,
    categoriaId INT UNSIGNED  NOT NULL,

    CONSTRAINT chk_productos_nombre      CHECK (CHAR_LENGTH(TRIM(nombreProd)) > 0),
    CONSTRAINT chk_productos_precio      CHECK (precio >= 0),
    CONSTRAINT chk_productos_existencias CHECK (existencias >= 0),

    CONSTRAINT fk_productos_categoria
        FOREIGN KEY (categoriaId) REFERENCES categorias (idCategoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_productos_categoria (categoriaId)
) ENGINE=InnoDB;

--  Datos de prueba 
INSERT IGNORE INTO categorias (idCategoria, nombreCat, descripcion) VALUES
    (1, 'Papeleria',  'Material de oficina'),
    (2, 'Tecnologia', 'Equipo y accesorios'),
    (3, 'Limpieza',   'Insumos de mantenimiento'),
    (4, 'Mobiliario', 'Categoria sin productos (para probar eliminar)');

INSERT IGNORE INTO productos (idProducto, nombreProd, precio, existencias, categoriaId) VALUES
    (1, 'Cuaderno rayado 100 hojas', 1250.00, 40, 1),
    (2, 'Lapicero azul',             350.00, 120, 1),
    (3, 'Mouse inalambrico',         8990.50, 15, 2),
    (4, 'Teclado USB',              12500.00, 8,  2),
    (5, 'Desinfectante 1 L',         1890.00, 25, 3),
    (6, 'Papel higienico 10 rollos', 3890.00, 30, 3);
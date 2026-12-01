CREATE DATABASE IF NOT EXISTS sc502_categorias_p03 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sc502_categorias_p03;
CREATE TABLE IF NOT EXISTS categorias (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(80) NOT NULL UNIQUE,
 descripcion VARCHAR(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
INSERT IGNORE INTO categorias (id, nombre, descripcion) VALUES
 (1,'Papeleria','Material de oficina'),
 (2,'Tecnologia','Equipo y accesorios'),
 (3,'Limpieza','Insumos de mantenimiento');

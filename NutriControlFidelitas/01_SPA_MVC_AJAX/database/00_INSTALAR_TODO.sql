-- ATENCION: reinicia las tablas del prototipo. NO USAR CON DATOS REALES.
-- NutriControl P01. Solo uso local con datos ficticios.
CREATE DATABASE IF NOT EXISTS `nutricontrol_p01`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nutricontrol_p01`;

USE `nutricontrol_p01`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS asignaciones;

DROP TABLE IF EXISTS usuarios;

DROP TABLE IF EXISTS consumos;

DROP TABLE IF EXISTS plan_comidas;

DROP TABLE IF EXISTS planes;

DROP TABLE IF EXISTS mediciones;

DROP TABLE IF EXISTS pacientes;

SET FOREIGN_KEY_CHECKS = 1;



CREATE TABLE pacientes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(90) NOT NULL,
  fecha_nacimiento DATE NOT NULL,
  objetivo VARCHAR(140) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

USE `nutricontrol_p01`;

INSERT INTO pacientes (id, nombre, fecha_nacimiento, objetivo, activo) VALUES
  (1, 'Ana Morales', '1992-04-12', 'Registro de habitos diarios', 1),
  (2, 'Carlos Vega', '1987-09-23', 'Seguimiento de mediciones', 1),
  (3, 'Laura Solis', '1999-02-07', 'Organizacion del registro alimentario', 1);

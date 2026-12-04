-- ATENCION: reinicia las tablas del prototipo. NO USAR CON DATOS REALES.
-- NutriControl P08. Solo uso local con datos ficticios.
CREATE DATABASE IF NOT EXISTS `nutricontrol_p08`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nutricontrol_p08`;

USE `nutricontrol_p08`;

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

CREATE TABLE mediciones (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  paciente_id INT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  peso_kg DECIMAL(5,2) NOT NULL,
  cintura_cm DECIMAL(5,2) NOT NULL,
  observacion VARCHAR(200) NOT NULL DEFAULT '',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_mediciones_paciente_fecha (paciente_id, fecha),
  CONSTRAINT fk_mediciones_paciente FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE planes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  paciente_id INT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  titulo VARCHAR(130) NOT NULL,
  UNIQUE KEY uq_plan_paciente_fecha (paciente_id, fecha),
  CONSTRAINT fk_planes_paciente FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE plan_comidas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan_id INT UNSIGNED NOT NULL,
  momento ENUM('Desayuno','Merienda','Almuerzo','Cena') NOT NULL,
  descripcion VARCHAR(250) NOT NULL,
  orden TINYINT UNSIGNED NOT NULL,
  UNIQUE KEY uq_plan_momento (plan_id, momento),
  CONSTRAINT fk_comidas_plan FOREIGN KEY (plan_id)
    REFERENCES planes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE consumos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  paciente_id INT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  momento ENUM('Desayuno','Merienda','Almuerzo','Cena') NOT NULL,
  alimento VARCHAR(120) NOT NULL,
  cantidad VARCHAR(50) NOT NULL,
  notas VARCHAR(200) NOT NULL DEFAULT '',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_consumo_paciente_fecha (paciente_id, fecha),
  CONSTRAINT fk_consumos_paciente FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(90) NOT NULL UNIQUE,
  nombre VARCHAR(90) NOT NULL,
  clave_hash VARCHAR(255) NOT NULL,
  rol ENUM('nutricionista','paciente') NOT NULL,
  paciente_id INT UNSIGNED NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_usuario_paciente FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE asignaciones (
  nutricionista_id INT UNSIGNED NOT NULL,
  paciente_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (nutricionista_id, paciente_id),
  CONSTRAINT fk_asigna_usuario FOREIGN KEY (nutricionista_id)
    REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_asigna_paciente FOREIGN KEY (paciente_id)
    REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

USE `nutricontrol_p08`;

INSERT INTO pacientes (id, nombre, fecha_nacimiento, objetivo, activo) VALUES
  (1, 'Ana Morales', '1992-04-12', 'Registro de habitos diarios', 1),
  (2, 'Carlos Vega', '1987-09-23', 'Seguimiento de mediciones', 1),
  (3, 'Laura Solis', '1999-02-07', 'Organizacion del registro alimentario', 1);

INSERT INTO mediciones (paciente_id, fecha, peso_kg, cintura_cm, observacion) VALUES
  (1, DATE_SUB(CURDATE(), INTERVAL 14 DAY), 71.20, 82.00, 'Medicion inicial ficticia'),
  (1, DATE_SUB(CURDATE(), INTERVAL 7 DAY), 70.80, 81.50, 'Segunda medicion ficticia'),
  (2, DATE_SUB(CURDATE(), INTERVAL 7 DAY), 85.40, 92.10, 'Medicion inicial ficticia');

INSERT INTO planes (id, paciente_id, fecha, titulo) VALUES
  (1, 1, CURDATE(), 'Menu diario de demostracion'),
  (2, 2, CURDATE(), 'Menu diario de demostracion'),
  (3, 3, CURDATE(), 'Menu diario de demostracion'),
  (4, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Menu de demostracion para manana');

INSERT INTO plan_comidas (plan_id, momento, descripcion, orden) VALUES
  (1,'Desayuno','Ejemplo ilustrativo: cereal y fruta',1),
  (1,'Merienda','Ejemplo ilustrativo: producto de prueba',2),
  (1,'Almuerzo','Ejemplo ilustrativo: plato registrado',3),
  (1,'Cena','Ejemplo ilustrativo: preparacion de muestra',4),
  (2,'Desayuno','Comida ficticia A',1),
  (2,'Merienda','Comida ficticia B',2),
  (2,'Almuerzo','Comida ficticia C',3),
  (2,'Cena','Comida ficticia D',4),
  (3,'Desayuno','Comida ficticia A',1),
  (3,'Merienda','Comida ficticia B',2),
  (3,'Almuerzo','Comida ficticia C',3),
  (3,'Cena','Comida ficticia D',4),
  (4,'Desayuno','Ejemplo del dia siguiente A',1),
  (4,'Merienda','Ejemplo del dia siguiente B',2),
  (4,'Almuerzo','Ejemplo del dia siguiente C',3),
  (4,'Cena','Ejemplo del dia siguiente D',4);

INSERT INTO consumos (paciente_id, fecha, momento, alimento, cantidad, notas) VALUES
  (1,CURDATE(),'Desayuno','Alimento de muestra A','1 porcion','Registro inicial de laboratorio'),
  (1,CURDATE(),'Almuerzo','Alimento de muestra B','1 plato','Sin indicacion medica'),
  (2,CURDATE(),'Merienda','Alimento de muestra C','1 unidad',''),
  (3,DATE_SUB(CURDATE(), INTERVAL 1 DAY),'Cena','Alimento de muestra D','1 plato','');

INSERT INTO usuarios (id, usuario, nombre, clave_hash, rol, paciente_id) VALUES
  (1,'nutri.demo','Profesional de demostracion','$2y$12$WrpBB0V61g2O5FPZRmchVOtgkcOoHM9.Gu42rbOgpx8371hUfwqVi','nutricionista',NULL),
  (2,'paciente.demo','Ana Morales','$2y$12$WrpBB0V61g2O5FPZRmchVOtgkcOoHM9.Gu42rbOgpx8371hUfwqVi','paciente',1);
INSERT INTO asignaciones (nutricionista_id, paciente_id) VALUES (1,1),(1,2),(1,3);

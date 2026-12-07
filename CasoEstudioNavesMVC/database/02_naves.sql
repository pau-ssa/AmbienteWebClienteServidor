-- Importar DESPUÉS de 01_autenticacion_base.sql.

DROP DATABASE IF EXISTS CasoEstudioNaves;

CREATE DATABASE CasoEstudioNaves
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE CasoEstudioNaves;

-- Tabla NavesSistema
CREATE TABLE NavesSistema (
    IDNAVE          BIGINT       NOT NULL AUTO_INCREMENT,
    NOMBRENAVE      VARCHAR(50)  NOT NULL,
    MODELO          VARCHAR(50)  NOT NULL,
    CAPACIDAD       INT          NOT NULL,
    ESTADO          VARCHAR(20)  NOT NULL,
    PILOTOASIGNADO  VARCHAR(50)  NULL,
    DESTINO         VARCHAR(50)  NULL,
    FECHASALIDA     DATETIME     NULL,
    PRIMARY KEY (IDNAVE),
    CONSTRAINT chk_naves_estado
        CHECK (ESTADO IN ('Disponible', 'En misión', 'Mantenimiento'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Procedimientos almacenados
DELIMITER $$


CREATE PROCEDURE SP_ConsultarNaves(
    IN p_estado VARCHAR(20),
    IN p_nombre VARCHAR(50)
)
BEGIN
    SELECT IDNAVE,
           NOMBRENAVE,
           MODELO,
           CAPACIDAD,
           ESTADO,
           PILOTOASIGNADO,
           DESTINO,
           FECHASALIDA
      FROM NavesSistema
     WHERE (p_estado IS NULL OR p_estado = '' OR ESTADO = p_estado)
       AND (p_nombre IS NULL OR p_nombre = ''
            OR NOMBRENAVE LIKE CONCAT('%', p_nombre, '%'))
     ORDER BY CASE WHEN ESTADO = 'Disponible' THEN 0 ELSE 1 END,
              NOMBRENAVE;
END$$

-- Naves que se pueden seleccionar para asignar una misión.
CREATE PROCEDURE SP_ConsultarNavesDisponibles()
BEGIN
    SELECT IDNAVE,
           NOMBRENAVE,
           MODELO,
           CAPACIDAD
      FROM NavesSistema
     WHERE ESTADO = 'Disponible'
     ORDER BY NOMBRENAVE;
END$$


CREATE PROCEDURE SP_AsignarMision(
    IN p_idnave  BIGINT,
    IN p_piloto  VARCHAR(50),
    IN p_destino VARCHAR(50)
)
BEGIN
    DECLARE v_filas INT DEFAULT 0;

    IF p_idnave IS NOT NULL
       AND TRIM(IFNULL(p_piloto, ''))  <> ''
       AND TRIM(IFNULL(p_destino, '')) <> '' THEN

        UPDATE NavesSistema
           SET ESTADO         = 'En misión',
               PILOTOASIGNADO = TRIM(p_piloto),
               DESTINO        = TRIM(p_destino),
               FECHASALIDA    = NOW()
         WHERE IDNAVE = p_idnave
           AND ESTADO = 'Disponible';

        SET v_filas = ROW_COUNT();
    END IF;

    SELECT v_filas AS FILASAFECTADAS;
END$$

DELIMITER ;


-- Datos iniciales obligatorios
INSERT INTO NavesSistema
    (NOMBRENAVE, MODELO, CAPACIDAD, ESTADO, PILOTOASIGNADO, DESTINO, FECHASALIDA)
VALUES
    ('Nebula X1', 'Exploradora',  8, 'Disponible',    NULL, NULL, NULL),
    ('Titan Z4',  'Carga',       20, 'Mantenimiento', NULL, NULL, NULL),
    ('Orion V2',  'Combate',      5, 'Disponible',    NULL, NULL, NULL);

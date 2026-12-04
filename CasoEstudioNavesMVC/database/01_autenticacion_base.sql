-- SC-502 / Caso de Estudio 2: únicamente autenticación del proyecto base.
-- No crea la base de datos de naves ni las estructuras evaluadas.
-- Importación repetible: conserva los datos existentes.
CREATE DATABASE IF NOT EXISTS CasoEstudioNavesAuth
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE CasoEstudioNavesAuth;

CREATE TABLE IF NOT EXISTS Usuarios (
    id BIGINT NOT NULL AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_usuario (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario de laboratorio: estudiante / Fidelitas2026!
-- Hash bcrypt generado mediante password_hash() de PHP.
INSERT INTO Usuarios (usuario, password_hash)
SELECT 'estudiante', '$2y$12$vEJIgs1aSleaTMQ1T/3TBOUC89hHbOZBgoieQOV9mdHtQqsmH9cja'
WHERE NOT EXISTS (SELECT 1 FROM Usuarios WHERE usuario = 'estudiante');

-- ============================================================
-- Última Burbuja · TP4 ABM · Base de datos
-- Importar desde phpMyAdmin (pestaña "Importar") o por consola:
--   mysql -u root -p < database.sql
-- ============================================================
CREATE DATABASE IF NOT EXISTS ultima_burbuja
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ultima_burbuja;

DROP TABLE IF EXISTS puntajes;
DROP TABLE IF EXISTS jugadores;

-- Tabla padre: quién juega
CREATE TABLE jugadores (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(40) NOT NULL UNIQUE,
  fecha_alta  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla hija (entidad del ABM): cada partida jugada.
-- id_jugador es clave foránea -> relación 1 jugador : N puntajes
CREATE TABLE puntajes (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_jugador      INT UNSIGNED NOT NULL,
  puntaje         INT UNSIGNED NOT NULL,
  burbujas        INT UNSIGNED NOT NULL DEFAULT 0,
  sala_alcanzada  TINYINT UNSIGNED NOT NULL DEFAULT 1,
  resultado       ENUM('victoria','derrota') NOT NULL,
  fecha           DATE NOT NULL,
  CONSTRAINT fk_puntajes_jugador
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Datos de prueba
INSERT INTO jugadores (nombre) VALUES
  ('Camilo'), ('Lucía'), ('Mateo'), ('Sofía'), ('Tomás');

INSERT INTO puntajes (id_jugador, puntaje, burbujas, sala_alcanzada, resultado, fecha) VALUES
  (1, 480, 38, 6, 'victoria', '2026-10-12'),
  (2, 355, 27, 6, 'victoria', '2026-10-14'),
  (3, 210, 16, 4, 'derrota',  '2026-10-15'),
  (4,  95,  7, 2, 'derrota',  '2026-10-18'),
  (5, 310, 24, 5, 'derrota',  '2026-10-20'),
  (1, 265, 20, 5, 'derrota',  '2026-10-22'),
  (2, 140, 11, 3, 'derrota',  '2026-10-25'),
  (3, 420, 33, 6, 'victoria', '2026-11-02');

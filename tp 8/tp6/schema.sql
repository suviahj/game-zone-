-- ============================================================
-- GameZone — Script DDL de Creación del Esquema en MySQL
-- TP N° 6: Diseño y Creación del Esquema Relacional
-- Motor objetivo: MySQL / MariaDB (XAMPP / Laragon)
-- ============================================================

CREATE DATABASE IF NOT EXISTS gamezone_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gamezone_db;

-- ------------------------------------------------------------
-- 1. Tabla de Usuarios (autenticación, roles y datos personales)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  rol        VARCHAR(20)  NOT NULL DEFAULT 'usuario',
  biografia  VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. Tabla Maestra Secundaria: Categorías de videojuegos
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(60)  NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. Tabla Principal de Negocio: Juegos / Reseñas del portal
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS juegos (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  titulo            VARCHAR(120) NOT NULL,
  descripcion       TEXT         NOT NULL,
  puntuacion        DECIMAL(3,1) NOT NULL DEFAULT 0.0,
  fecha_lanzamiento VARCHAR(30)  NOT NULL,
  imagen_url        VARCHAR(500) NULL,
  estado            VARCHAR(20)  NOT NULL DEFAULT 'publicado',
  categoria_id      INT          NOT NULL,
  autor_id          INT          NOT NULL,
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_juegos_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_juegos_autor
    FOREIGN KEY (autor_id) REFERENCES usuarios(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. Tabla Maestra Secundaria: Etiquetas temáticas
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS etiquetas (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(50) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. Tabla de Relación N:M: juego_etiqueta
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS juego_etiqueta (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  juego_id    INT NOT NULL,
  etiqueta_id INT NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_juego_etiqueta UNIQUE (juego_id, etiqueta_id),
  CONSTRAINT fk_je_juego
    FOREIGN KEY (juego_id) REFERENCES juegos(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_je_etiqueta
    FOREIGN KEY (etiqueta_id) REFERENCES etiquetas(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. Tabla de Consultas del Formulario de Contacto
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS consultas_contacto (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(50)      NOT NULL,
  correo      VARCHAR(150)     NOT NULL,
  edad        TINYINT UNSIGNED NULL,
  pais        VARCHAR(60)      NOT NULL,
  comentarios TEXT             NOT NULL,
  estado      VARCHAR(20)      NOT NULL DEFAULT 'pendiente',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. Índices explícitos para optimizar búsquedas frecuentes
-- ------------------------------------------------------------
CREATE INDEX idx_usuarios_email ON usuarios (email);
CREATE INDEX idx_juegos_categoria_estado ON juegos (categoria_id, estado);
CREATE INDEX idx_juegos_puntuacion ON juegos (puntuacion);
CREATE INDEX idx_consultas_estado ON consultas_contacto (estado);

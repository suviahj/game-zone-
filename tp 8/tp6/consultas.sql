-- ============================================================
-- GameZone — Consultas DML de Prueba CRUD
-- TP N° 6: Validación del esquema relacional en MySQL
-- Ejecutar después de schema.sql sobre gamezone_db
-- ============================================================

USE gamezone_db;

-- ------------------------------------------------------------
-- 1. CREATE — Inserciones iniciales en tablas maestras y principal
-- ------------------------------------------------------------

-- Inserción en tabla usuarios (contraseñas de ejemplo hasheadas con BCRYPT)
INSERT INTO usuarios (nombre, email, password, rol, biografia) VALUES
  ('Alejandro Martínez', 'alejandro.martinez@gamezone.com', '$2y$10$EjemploHashSeguroAdminGameZone1234567890123456789012', 'admin', 'Editor en Jefe especializado en RPG y aventura.'),
  ('Sofía Ramírez', 'sofia.ramirez@gamezone.com', '$2y$10$EjemploHashSeguroRedactorGameZone1234567890123456789', 'usuario', 'Redactora Senior de esports y competitivo.');

-- Inserción en tabla maestra secundaria: categorias (>= 2 registros)
INSERT INTO categorias (nombre, descripcion) VALUES
  ('RPG', 'Juegos de rol, progresión de personaje y narrativa profunda.'),
  ('Carreras', 'Simulación y arcade de conducción automovilística.'),
  ('Terror', 'Survival horror y experiencias de suspenso psicológico.'),
  ('Acción', 'Combate dinámico en tiempo real y disparos.');

-- Inserción en tabla maestra secundaria: etiquetas
INSERT INTO etiquetas (nombre) VALUES
  ('Mundo Abierto'),
  ('Sci-Fi'),
  ('Multijugador'),
  ('Fantasía');

-- Inserción en tabla principal de negocio: juegos (>= 2 registros vinculando FKs)
INSERT INTO juegos (titulo, descripcion, puntuacion, fecha_lanzamiento, imagen_url, estado, categoria_id, autor_id) VALUES
  ('Cyberpunk Chronicles', 'Una obra maestra del RPG de ciencia ficción con mundo vivo y detallado.', 9.2, '2026', 'https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?w=1080', 'publicado', 1, 1),
  ('Fantasy Realm', 'El mejor RPG de fantasía de la última década, mundo abierto masivo.', 9.5, '2025', 'https://images.unsplash.com/photo-1759688168277-185a0c623968?w=1080', 'publicado', 1, 1),
  ('Racing Legends', 'Simulador de carreras con física realista y multijugador sólido.', 8.8, '2026', 'https://images.unsplash.com/photo-1723360480597-d21deccaf3d0?w=1080', 'publicado', 2, 2),
  ('Shadows of Fear', 'Survival horror opresivo con atmósfera inmersiva.', 9.0, '2026', 'https://images.unsplash.com/photo-1762219214303-7e198a76d18e?w=1080', 'publicado', 3, 2),
  ('Juego de Prueba Temporal', 'Registro de prueba para validar actualización y borrado.', 7.0, '2026', NULL, 'borrador', 4, 2);

-- Inserción en tabla de relación N:M: juego_etiqueta
INSERT INTO juego_etiqueta (juego_id, etiqueta_id) VALUES
  (1, 1),
  (1, 2),
  (2, 1),
  (2, 4),
  (3, 3);

-- Inserción de ejemplo en consultas_contacto
INSERT INTO consultas_contacto (nombre, correo, edad, pais, comentarios, estado) VALUES
  ('Juan Pérez', 'juan@ejemplo.com', 24, 'Argentina', 'Me gustaría colaborar enviando reseñas de juegos indie.', 'pendiente');

-- ------------------------------------------------------------
-- 2. READ — Consultas SELECT con WHERE, ORDER BY e INNER JOIN
-- ------------------------------------------------------------

-- Juegos publicados con puntuación >= 9.0 ordenados de mayor a menor
SELECT id, titulo, puntuacion, fecha_lanzamiento, estado
FROM juegos
WHERE estado = 'publicado' AND puntuacion >= 9.0
ORDER BY puntuacion DESC, titulo ASC;

-- INNER JOIN uniendo juegos, categorias y usuarios (autor)
SELECT
  j.id,
  j.titulo,
  j.puntuacion,
  c.nombre AS categoria,
  u.nombre AS autor,
  j.created_at
FROM juegos j
INNER JOIN categorias c ON j.categoria_id = c.id
INNER JOIN usuarios u   ON j.autor_id = u.id
WHERE j.estado = 'publicado'
ORDER BY j.puntuacion DESC;

-- INNER JOIN sobre relación N:M (juegos con sus etiquetas)
SELECT
  j.titulo,
  e.nombre AS etiqueta
FROM juegos j
INNER JOIN juego_etiqueta je ON j.id = je.juego_id
INNER JOIN etiquetas e       ON je.etiqueta_id = e.id
ORDER BY j.titulo ASC, e.nombre ASC;

-- ------------------------------------------------------------
-- 3. UPDATE — Actualización estricta con WHERE (usando PK para compatibilidad con Safe Update Mode)
-- ------------------------------------------------------------

-- Actualizar puntuación y estado de un juego específico (id = 3: Racing Legends)
UPDATE juegos
SET puntuacion = 9.4, estado = 'publicado'
WHERE id = 3;

-- Marcar como respondida una consulta de contacto específica (id = 1)
UPDATE consultas_contacto
SET estado = 'respondida'
WHERE id = 1;

-- ------------------------------------------------------------
-- 4. DELETE — Eliminación controlada con WHERE
-- ------------------------------------------------------------

-- Eliminar el registro de prueba temporal (id = 5)
DELETE FROM juegos
WHERE id = 5;

# Parte 1: Normalización Aplicada al Proyecto Integrador — GameZone

## 1. Entidad / Tabla Principal sin Normalizar

En **GameZone** gestionamos videojuegos destacados, reseñas, categorías, etiquetas temáticas y redactores/usuarios que publican contenido. Si guardáramos todo en una única tabla sin normalizar (`publicaciones_sin_normalizar`), tendríamos registros como el siguiente:

| id | titulo | puntuacion | lanzamiento | categoria_nombre | categoria_desc | etiquetas | autor_nombre | autor_email | autor_rol |
|---|---|---|---|---|---|---|---|---|---|
| 1 | Cyberpunk Chronicles | 9.2 | 2026 | RPG | Juegos de rol y narrativa | Mundo Abierto, Sci-Fi, Historia | Alejandro Martínez | alejandro@gamezone.com | admin |
| 2 | Fantasy Realm | 9.5 | 2025 | RPG | Juegos de rol y narrativa | Mundo Abierto, Fantasía | Alejandro Martínez | alejandro@gamezone.com | admin |

### Problemas detectados en la tabla sin normalizar
- **Campos multivalorados (grupos repetitivos):** la columna `etiquetas` almacena múltiples valores separados por coma en una sola celda (`"Mundo Abierto, Sci-Fi, Historia"`).
- **Redundancia de datos:** si 100 juegos son de categoría `RPG` o los publica `Alejandro Martínez`, se repiten su descripción, email y rol en cada fila.
- **Anomalías de inserción, actualización y borrado:** si un redactor cambia su email, habría que actualizarlo en todas sus filas; si se borra el último juego de una categoría, se pierde la categoría.

---

## 2. Proceso de Normalización Paso a Paso

### Primera Forma Normal (1FN) — Atomicidad y eliminación de grupos repetitivos
**Regla:** Cada atributo debe contener un único valor atómico (sin listas ni valores separados por comas) y cada fila debe ser identificable por una clave primaria.

Separamos la columna multivalorada `etiquetas` creando una entidad `etiquetas` y una tabla puente `juego_etiqueta` (relación muchos a muchos).

- **`juegos_1fn`** (`id` [PK], `titulo`, `descripcion`, `puntuacion`, `fecha_lanzamiento`, `imagen_url`, `estado`, `categoria_id`, `categoria_nombre`, `categoria_desc`, `autor_id`, `autor_nombre`, `autor_email`, `autor_rol`)
- **`etiquetas`** (`id` [PK], `nombre`)
- **`juego_etiqueta`** (`juego_id` [PK, FK], `etiqueta_id` [PK, FK], `orden_relevancia`)

---

### Segunda Forma Normal (2FN) — Eliminación de dependencias parciales
**Regla:** La tabla debe estar en 1FN y todo atributo no-clave debe depender de la **clave primaria completa** (aplica especialmente cuando hay claves primarias compuestas).

En la relación `juego_etiqueta`, si mantuviéramos atributos del juego (como `titulo` o `puntuacion`) o atributos de la etiqueta (como `etiqueta_nombre`) dentro de la tabla intermedia con clave compuesta `(juego_id, etiqueta_id)`:
- `titulo` y `puntuacion` dependerían **parcialmente** solo de `juego_id`.
- `etiqueta_nombre` dependería **parcialmente** solo de `etiqueta_id`.

Al descomponer correctamente:
- `juegos` conserva únicamente atributos que dependen de `juegos.id`.
- `etiquetas` conserva únicamente atributos que dependen de `etiquetas.id`.
- `juego_etiqueta` conserva únicamente la relación `(juego_id, etiqueta_id)` (junto con su PK autoincremental `id` y restricción `UNIQUE(juego_id, etiqueta_id)`).

---

### Tercera Forma Normal (3FN) — Eliminación de dependencias transitivas
**Regla:** La tabla debe estar en 2FN y ningún atributo no-clave debe depender transitivamente de otro atributo no-clave.

En `juegos_2fn`, observamos dos dependencias transitivas claras:
1. `categoria_nombre` y `categoria_desc` no dependen directamente del juego (`juegos.id`), sino de `categoria_id`.
2. `autor_nombre`, `autor_email` y `autor_rol` no dependen del juego, sino de `autor_id`.

Extraemos ambos grupos a sus propias tablas maestras/entidades independientes (`categorias` y `usuarios`), dejando únicamente las claves foráneas `categoria_id` y `autor_id` en `juegos`. Además, modelamos `consultas_contacto` como entidad independiente para persistir los envíos del formulario de contacto.

---

## 3. Diagrama / Listado de Tablas Resultante (3FN)

```text
usuarios (1) ──────< (N) juegos (N) >────── (1) categorias
                           │
                           │ (N)
                           ▼
                    juego_etiqueta
                           ▲
                           │ (N)
                       etiquetas (1)

consultas_contacto (independiente — registro de mensajes de contacto)
```

### Detalle de tablas normalizadas (PK y FK)

1. **`usuarios`**
   - **PK:** `id` (`INT AUTO_INCREMENT`)
   - **Campos:** `nombre`, `email` (`UNIQUE`), `password` (`VARCHAR(255)`), `rol` (`'admin'` / `'usuario'`), `biografia`, `created_at`, `updated_at`

2. **`categorias`** *(Entidad secundaria / maestra)*
   - **PK:** `id` (`INT AUTO_INCREMENT`)
   - **Campos:** `nombre` (`UNIQUE`), `descripcion`, `created_at`, `updated_at`

3. **`juegos`** *(Tabla principal de negocio)*
   - **PK:** `id` (`INT AUTO_INCREMENT`)
   - **FK:** `categoria_id` → `categorias(id)`
   - **FK:** `autor_id` → `usuarios(id)`
   - **Campos:** `titulo`, `descripcion`, `puntuacion`, `fecha_lanzamiento`, `imagen_url`, `estado`, `created_at`, `updated_at`

4. **`etiquetas`** *(Tabla maestra secundaria)*
   - **PK:** `id` (`INT AUTO_INCREMENT`)
   - **Campos:** `nombre` (`UNIQUE`), `created_at`, `updated_at`

5. **`juego_etiqueta`** *(Tabla de relación N:M entre `juegos` y `etiquetas`)*
   - **PK:** `id` (`INT AUTO_INCREMENT`)
   - **FK:** `juego_id` → `juegos(id)`
   - **FK:** `etiqueta_id` → `etiquetas(id)`
   - **Restricción:** `UNIQUE (juego_id, etiqueta_id)`

6. **`consultas_contacto`** *(Tabla secundaria de negocio — mensajes del formulario)*
   - **PK:** `id` (`INT AUTO_INCREMENT`)
   - **Campos:** `nombre`, `correo`, `edad`, `pais`, `comentarios`, `estado`, `created_at`, `updated_at`

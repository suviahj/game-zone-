# GameZone — Portal de Videojuegos

**GameZone** es un sitio web sobre videojuegos (noticias, reseñas, lanzamientos, guías, galería y blog) que vengo armando para **Adaptación al Ambiente de Trabajo (AAT 2026)**.

## Prototipo en Figma

- **Link de Figma:** _(Suvia, poné tu link de Figma acá antes de subirlo)_

## Tecnologías que usé

- HTML5
- CSS3 (`CSS/styles.css`, con modo oscuro y modo claro)
- JavaScript (`js/main.js`)
- PHP 8 (`PDO`, Consultas Preparadas, `password_hash`, `$_SESSION`)
- MySQL 8.0 / MariaDB
- XAMPP / Laragon

---

## TP N° 4 — Migración a PHP, Modularización (SSI) y SSR

- Separación de `header.php`, `nav.php` y `footer.php` en `includes/`.
- Lectura de variables de entorno desde `.env` mediante `config/env.php` (con `.env.example` en el repo y `.env` ignorado en `.gitignore`).
- Títulos dinámicos (`$titulo_pagina`) y enlace activo en el menú (`$pagina_activa`).

### Capturas de funcionamiento (TP N° 4)

1. **Sitio corriendo en localhost (`http://localhost/gamezone/index.php`):**

   ![Alerta de bienvenida en localhost](capturas/inicio.png)

   ![Página de inicio de GameZone en localhost](capturas/inicio2.png)

2. **Carpeta `includes/` y código modular:**

   ![Carpeta includes con header.php, nav.php y footer.php](capturas/includes.png)

   ![Variables dinámicas y require_once en index.php](capturas/includes2.png)

3. **Título dinámico y estructura renderizada (`noticias.php`):**

   ![Pestaña dinámica y head SSR en noticias.php](capturas/navegacion.png)

   ![Vista completa de noticias.php junto al inspector HTML](capturas/navegacion2.png)

4. **Archivo `.env.example` y `.gitignore` en el proyecto:**

   ![Archivos .env, .env.example y .gitignore](capturas/env.png)

---

## Clase 5 — Seguridad Web: Procesamiento de Formularios (POST y GET)

- Formulario `POST` en `contacto.php` (y `blog.php`) con validación en servidor, sanitización `htmlspecialchars()` (`gz_e()`) y persistencia de campos ante error.
- Formulario `GET` en `guias.php` con filtro por palabra clave y categoría sanitizado contra XSS reflejado.

### Capturas de pantalla — Clase 5

1. **Aplicación funcionando (`GET` en `guias.php`):**

   ![Buscador GET funcionando en guias.php](capturas/get.png)

2. **Correcto procesamiento de los datos (`POST` en `contacto.php`):**

   ![Procesamiento POST válido y sanitizado en contacto.php](capturas/post.png)

3. **Mensajes de validación en pantalla y persistencia de datos (`contacto.php`):**

   ![Errores de validación y persistencia de campos en contacto.php](capturas/persistencia%20de%20datos.png)

---

## TP N° 6 — Esquema Relacional en MySQL

- [`tp6/NORMALIZACION.md`](tp6/NORMALIZACION.md): normalización paso a paso (**1FN → 2FN → 3FN**).
- [`tp6/schema.sql`](tp6/schema.sql): base `gamezone_db` con tablas `usuarios`, `categorias`, `juegos`, `etiquetas`, `juego_etiqueta` y `consultas_contacto`.
- [`tp6/consultas.sql`](tp6/consultas.sql): datos iniciales y consultas de prueba `SELECT`, `INNER JOIN`, `UPDATE` y `DELETE`.

---

## TP N° 7 — Persistencia y Conexión PHP–MySQL Segura (PDO)

- [`config/conexion.php`](config/conexion.php): conexión PDO con `try-catch (\PDOException $e)`.
- CRUD integrado en `admin/` (`index.php`, `crear.php`, `editar.php`, `eliminar.php`) con Consultas Preparadas y sanitización XSS.
- `top-games.php` y `contacto.php` conectados a `gamezone_db`.

---

## TP N° 8 — Manejo de Estado, Sesiones y Autenticación

Se integró el sistema completo de autenticación, sesiones seguras y control de acceso por roles sobre la tabla `usuarios` de `gamezone_db`:

- **[`registro.php`](registro.php):** valida campos y verifica que el email no exista en MySQL; encripta la contraseña con `password_hash($password, PASSWORD_BCRYPT)` e inserta con consulta preparada (`rol = 'usuario'`).
- **[`login.php`](login.php):** verifica el hash con `password_verify()`, ejecuta `session_regenerate_id(true)` contra fijación de sesión y guarda `$_SESSION['usuario_id']`, `$_SESSION['usuario_nombre']` y `$_SESSION['rol']`.
- **[`auth_guard.php`](auth_guard.php):** protege vistas privadas redirigiendo a `login.php?error=acceso_denegado` si no hay sesión, y restringe acceso por rol (`admin`) en **`admin_panel.php`** y el CRUD de **`admin/`**.
- **[`perfil.php`](perfil.php):** vista privada para cualquier usuario autenticado.
- **[`admin_panel.php`](admin_panel.php):** panel protegido exclusivamente para el rol `admin`.
- **[`logout.php`](logout.php):** limpia `$_SESSION`, elimina la cookie de sesión y ejecuta `session_destroy()`.

### Cómo probar roles (`usuario` vs `admin`)

1. Creá un usuario nuevo desde `registro.php` (se guarda automáticamente con rol `usuario` y contraseña BCRYPT).
2. Si querés probar el rol `admin` sobre esa cuenta en MySQL Workbench:
   ```sql
   USE gamezone_db;
   UPDATE usuarios SET rol = 'admin' WHERE email = 'tu_correo@ejemplo.com';
   ```
   *(Después cerrá sesión y volvé a iniciar sesión para cargar `$_SESSION['rol'] = 'admin'`).*

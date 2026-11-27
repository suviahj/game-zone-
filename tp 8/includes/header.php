<?php
/**
 * GameZone — Encabezado global SSR y metadatos (SSI)
 * includes/header.php
 */

require_once __DIR__ . '/../config/env.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$base_url = $base_url ?? '';
$titulo_pagina = $titulo_pagina ?? 'Noticias y reseñas de videojuegos';
$descripcion_pagina = $descripcion_pagina
    ?? APP_NAME . ': noticias de videojuegos, reseñas, lanzamientos, guías y recomendaciones de los mejores videojuegos para PC.';
$pagina_activa = $pagina_activa ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');
$body_page = $body_page ?? '';
$fullTitle = $titulo_pagina !== '' ? $titulo_pagina . ' | ' . APP_NAME : APP_NAME . ' | Noticias y reseñas de videojuegos';

$usuarioLogueado = isset($_SESSION['usuario_id']);
$usuarioNombre   = (string) ($_SESSION['usuario_nombre'] ?? '');
$usuarioRol      = (string) ($_SESSION['rol'] ?? '');
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= gz_e($fullTitle) ?></title>
    <meta name="description" content="<?= gz_e($descripcion_pagina) ?>" />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="<?= gz_e(APP_NAME) ?>" />
    <meta name="keywords" content="videojuegos, noticias de videojuegos, reseñas de videojuegos, mejores videojuegos para PC, guías de videojuegos, lanzamientos de videojuegos" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?= gz_e($fullTitle) ?>" />
    <meta property="og:description" content="<?= gz_e($descripcion_pagina) ?>" />
    <meta property="og:locale" content="es_AR" />
    <link rel="icon" type="image/svg+xml" href="<?= gz_e($base_url) ?>imagenes/gamezone-logo.svg" />
    <link rel="stylesheet" href="<?= gz_e($base_url) ?>CSS/styles.css" />
  </head>
  <body<?= $body_page !== '' ? ' data-page="' . gz_e($body_page) . '"' : '' ?>>

    <!-- ==================== RELOJ EN TIEMPO REAL (Ejercicio 3) ==================== -->
    <div class="gz-clock-bar">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
      </svg>
      <span id="gz-clock-text">Fecha y hora actual: cargando...</span>
    </div>

    <!-- ==================== HEADER / NAV (SSI) ==================== -->
    <header class="gz-header">
      <div class="gz-container">
        <div class="gz-header-row">
          <a href="<?= gz_e($base_url) ?>index.php" class="gz-logo">
            <img src="<?= gz_e($base_url) ?>imagenes/gamezone-logo.svg" alt="Logo de <?= gz_e(APP_NAME) ?>" width="120" height="40" />
          </a>

          <?php require __DIR__ . '/nav.php'; ?>

          <button
            type="button"
            id="gz-theme-toggle"
            class="gz-theme-btn"
            title="Cambiar a modo claro"
          >
            ☀️ Modo claro
          </button>

          <button
            type="button"
            id="gz-mobile-btn"
            class="gz-hamburger"
            aria-label="Abrir menú"
            aria-expanded="false"
            aria-controls="gz-mobile-menu"
          >
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
          </button>
        </div>

        <nav id="gz-mobile-menu" class="gz-mobile-nav hidden" aria-label="Menú móvil">
          <p class="gz-mobile-label">Secciones principales</p>
          <?php foreach ($primaryNav as $item): ?>
            <a
              href="<?= gz_e($base_url . $item['href']) ?>"
              class="gz-mobile-link<?= $item['href'] === $pagina_activa ? ' active' : '' ?>"
            ><?= gz_e($item['label']) ?></a>
          <?php endforeach; ?>
          <p class="gz-mobile-label">Más contenido</p>
          <?php foreach ($secondaryNav as $item): ?>
            <a
              href="<?= gz_e($base_url . $item['href']) ?>"
              class="gz-mobile-link<?= $item['href'] === $pagina_activa ? ' active' : '' ?>"
            ><?= gz_e($item['label']) ?></a>
          <?php endforeach; ?>
          <p class="gz-mobile-label">Cuenta</p>
          <?php if ($usuarioLogueado): ?>
            <a href="<?= gz_e($base_url) ?>perfil.php" class="gz-mobile-link<?= $pagina_activa === 'perfil.php' ? ' active' : '' ?>">Mi Perfil (<?= gz_e($usuarioNombre) ?>)</a>
            <?php if ($usuarioRol === 'admin'): ?>
              <a href="<?= gz_e($base_url) ?>admin_panel.php" class="gz-mobile-link<?= $pagina_activa === 'admin_panel.php' ? ' active' : '' ?>">Panel Admin</a>
            <?php endif; ?>
            <a href="<?= gz_e($base_url) ?>logout.php" class="gz-mobile-link">Cerrar Sesión</a>
          <?php else: ?>
            <a href="<?= gz_e($base_url) ?>login.php" class="gz-mobile-link<?= $pagina_activa === 'login.php' ? ' active' : '' ?>">Ingresar</a>
            <a href="<?= gz_e($base_url) ?>registro.php" class="gz-mobile-link<?= $pagina_activa === 'registro.php' ? ' active' : '' ?>">Registrarse</a>
          <?php endif; ?>
          <button type="button" id="gz-theme-toggle-mobile" class="gz-mobile-theme-btn">
            ☀️ Cambiar a modo claro
          </button>
        </nav>
      </div>
    </header>

    <!-- ==================== CONTENIDO PRINCIPAL ==================== -->
    <main class="gz-main">

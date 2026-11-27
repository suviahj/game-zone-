<?php
/**
 * GameZone — Barra de navegación reutilizable (SSI)
 * includes/nav.php
 */

$base_url = $base_url ?? '';
$pagina_activa = $pagina_activa ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');
$usuarioLogueado = $usuarioLogueado ?? isset($_SESSION['usuario_id']);
$usuarioNombre   = $usuarioNombre ?? (string) ($_SESSION['usuario_nombre'] ?? '');
$usuarioRol      = $usuarioRol ?? (string) ($_SESSION['rol'] ?? '');

$primaryNav = [
    ['href' => 'index.php',        'label' => 'Inicio'],
    ['href' => 'noticias.php',     'label' => 'Noticias'],
    ['href' => 'resenas.php',      'label' => 'Reseñas'],
    ['href' => 'top-games.php',    'label' => 'Top Games'],
    ['href' => 'lanzamientos.php', 'label' => 'Lanzamientos'],
    ['href' => 'guias.php',        'label' => 'Guías'],
    ['href' => 'categorias.php',   'label' => 'Categorías'],
];

$secondaryNav = [
    ['href' => 'galeria.php',       'label' => 'Galería'],
    ['href' => 'curso.php',         'label' => 'Curso'],
    ['href' => 'blog.php',          'label' => 'Blog'],
    ['href' => 'cv.php',            'label' => 'CV'],
    ['href' => 'faq.php',           'label' => 'Preguntas Frecuentes'],
    ['href' => 'quienes-somos.php', 'label' => 'Quiénes Somos'],
    ['href' => 'contacto.php',      'label' => 'Contacto'],
];

if ($usuarioLogueado && $usuarioRol === 'admin') {
    array_unshift($secondaryNav, ['href' => 'admin/index.php', 'label' => 'Admin Juegos (CRUD)']);
}

$isSecondaryActive = false;
foreach ($secondaryNav as $item) {
    if ($item['href'] === $pagina_activa) {
        $isSecondaryActive = true;
        break;
    }
}
?>
<nav class="gz-nav" aria-label="Navegación principal">
  <?php foreach ($primaryNav as $item): ?>
    <a
      href="<?= gz_e($base_url . $item['href']) ?>"
      class="gz-nav-link<?= $item['href'] === $pagina_activa ? ' active' : '' ?>"
    ><?= gz_e($item['label']) ?></a>
  <?php endforeach; ?>

  <div class="gz-dropdown">
    <button
      type="button"
      id="gz-more-btn"
      aria-expanded="false"
      aria-controls="gz-more-menu"
      class="gz-dropdown-trigger<?= $isSecondaryActive ? ' active' : '' ?>"
    >
      Más
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <polyline points="6 9 12 15 18 9"/>
      </svg>
    </button>
    <div id="gz-more-menu" class="gz-dropdown-menu hidden">
      <?php foreach ($secondaryNav as $item): ?>
        <a
          href="<?= gz_e($base_url . $item['href']) ?>"
          class="gz-dropdown-item<?= $item['href'] === $pagina_activa ? ' active' : '' ?>"
        ><?= gz_e($item['label']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($usuarioLogueado): ?>
    <a
      href="<?= gz_e($base_url) ?>perfil.php"
      class="gz-nav-link<?= $pagina_activa === 'perfil.php' ? ' active' : '' ?>"
    >Mi Perfil (<?= gz_e($usuarioNombre) ?>)</a>
    <?php if ($usuarioRol === 'admin'): ?>
      <a
        href="<?= gz_e($base_url) ?>admin_panel.php"
        class="gz-nav-link<?= $pagina_activa === 'admin_panel.php' ? ' active' : '' ?>"
      >Panel Admin</a>
    <?php endif; ?>
    <a href="<?= gz_e($base_url) ?>logout.php" class="gz-nav-link">Salir</a>
  <?php else: ?>
    <a
      href="<?= gz_e($base_url) ?>login.php"
      class="gz-nav-link<?= $pagina_activa === 'login.php' ? ' active' : '' ?>"
    >Ingresar</a>
    <a
      href="<?= gz_e($base_url) ?>registro.php"
      class="gz-nav-link<?= $pagina_activa === 'registro.php' ? ' active' : '' ?>"
    >Registrarse</a>
  <?php endif; ?>
</nav>

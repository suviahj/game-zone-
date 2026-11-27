<?php
$titulo_pagina = 'Guías de videojuegos';
$descripcion_pagina = 'Guías de videojuegos, trucos, builds y estrategias para mejorar en tus juegos favoritos para PC y consolas.';
$pagina_activa = 'guias.php';
require_once __DIR__ . '/includes/header.php';

$guidesData = [
    [
        'title'       => 'Guía completa de inicio - Cyberpunk Chronicles',
        'description' => 'Todo lo que necesitas saber para comenzar tu aventura en Night City.',
        'image'       => 'https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080',
        'category'    => 'Principiantes',
    ],
    [
        'title'       => 'Mejores builds para PvP - Fantasy Realm',
        'description' => 'Descubre las combinaciones más poderosas para dominar en combate jugador contra jugador.',
        'image'       => 'https://images.unsplash.com/photo-1759688168277-185a0c623968?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW50YXN5JTIwcnBnJTIwZ2FtZSUyMGFydHxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080',
        'category'    => 'Avanzado',
    ],
    [
        'title'       => 'Trucos para mejorar tu tiempo - Racing Legends',
        'description' => 'Técnicas profesionales para reducir tus tiempos de vuelta en cada circuito.',
        'image'       => 'https://images.unsplash.com/photo-1723360480597-d21deccaf3d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyYWNpbmclMjBnYW1lJTIwY2FyfGVufDF8fHx8MTc3NjM2NTM4OHww&ixlib=rb-4.1.0&q=80&w=1080',
        'category'    => 'Tips',
    ],
    [
        'title'       => 'Cómo sobrevivir - Shadows of Fear',
        'description' => 'Consejos esenciales para mantenerte vivo en este aterrador juego de supervivencia.',
        'image'       => 'https://images.unsplash.com/photo-1762219214303-7e198a76d18e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBnYW1lJTIwYXRtb3NwaGVyZXxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080',
        'category'    => 'Supervivencia',
    ],
];

$categoriasValidas = ['Principiantes', 'Avanzado', 'Tips', 'Supervivencia'];

// Captura y sanitización estricta de parámetros $_GET (anti-XSS reflejado)
$busqueda = trim((string) (filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW) ?? ''));
$categoria = trim((string) (filter_input(INPUT_GET, 'categoria', FILTER_UNSAFE_RAW) ?? ''));

$errorGet = '';
if (mb_strlen($busqueda) > 80) {
    $errorGet = 'La búsqueda no puede superar los 80 caracteres.';
    $busqueda = mb_substr($busqueda, 0, 80);
}
if ($categoria !== '' && !in_array($categoria, $categoriasValidas, true)) {
    $errorGet = 'La categoría seleccionada no es válida.';
    $categoria = '';
}

$resultados = array_values(array_filter($guidesData, static function (array $g) use ($busqueda, $categoria): bool {
    if ($categoria !== '' && $g['category'] !== $categoria) {
        return false;
    }
    if ($busqueda !== '') {
        $haystack = $g['title'] . ' ' . $g['description'] . ' ' . $g['category'];
        return mb_stripos($haystack, $busqueda) !== false;
    }
    return true;
}));

$hayFiltroActivo = ($busqueda !== '' || $categoria !== '');
?>
<div class="gz-container">
  <div class="gz-page-header">
    <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
    <h1>Guías de videojuegos</h1>
  </div>
  <p class="gz-lead">Consejos, trucos y estrategias para mejorar en tus juegos favoritos</p>

  <!-- Formulario de búsqueda y filtro por método GET -->
  <form method="get" action="guias.php" class="gz-card gz-card-padded" style="margin-bottom:2rem;">
    <div class="gz-grid-2" style="margin-bottom:1rem;">
      <div>
        <label for="guides-search" class="gz-label">Buscar guías por palabra clave</label>
        <input
          type="search"
          id="guides-search"
          name="q"
          maxlength="80"
          class="gz-input"
          value="<?= gz_e($busqueda) ?>"
          placeholder="Ej: Cyberpunk, PvP, Supervivencia..."
        />
      </div>
      <div>
        <label for="guides-cat" class="gz-label">Filtrar por categoría</label>
        <select id="guides-cat" name="categoria" class="gz-select">
          <option value="">Todas las categorías</option>
          <?php foreach ($categoriasValidas as $cat): ?>
            <option value="<?= gz_e($cat) ?>" <?= $categoria === $cat ? 'selected' : '' ?>>
              <?= gz_e($cat) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="gz-btn-row">
      <button type="submit" class="gz-btn gz-btn-primary">Buscar guías</button>
      <?php if ($hayFiltroActivo): ?>
        <a href="guias.php" class="gz-btn gz-btn-secondary">Limpiar filtros</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($errorGet !== ''): ?>
    <div class="gz-alert-error" role="alert">
      <p class="gz-alert-error-title" style="margin:0; font-weight:600;">⚠ <?= gz_e($errorGet) ?></p>
    </div>
  <?php elseif ($hayFiltroActivo): ?>
    <div class="gz-banner" style="margin-bottom:1.5rem;">
      <p>
        Mostrando <strong><?= count($resultados) ?></strong> guía(s)
        <?php if ($busqueda !== ''): ?>
          para «<strong><?= gz_e($busqueda) ?></strong>»
        <?php endif; ?>
        <?php if ($categoria !== ''): ?>
          en la categoría <strong><?= gz_e($categoria) ?></strong>
        <?php endif; ?>.
      </p>
      <a href="guias.php">Ver todas →</a>
    </div>
  <?php endif; ?>

  <?php if (count($resultados) > 0): ?>
    <div class="gz-grid-2" id="guides-grid">
      <?php foreach ($resultados as $g): ?>
        <article class="gz-card gz-card-hover gz-split-card">
          <div class="gz-split-media">
            <img src="<?= gz_e($g['image']) ?>" alt="Guía de videojuego: <?= gz_e($g['title']) ?>" />
          </div>
          <div class="gz-split-content">
            <span class="gz-badge" style="margin-bottom:0.75rem;"><?= gz_e($g['category']) ?></span>
            <h3><?= gz_e($g['title']) ?></h3>
            <p class="gz-text-sm"><?= gz_e($g['description']) ?></p>
            <a href="curso.php" class="gz-text-sm" style="font-weight:600;">Ver guía de estudio →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="gz-card gz-card-padded" style="text-align:center;">
      <p style="margin-bottom:0.75rem;">No se encontraron guías que coincidan con tu búsqueda.</p>
      <a href="guias.php" class="gz-btn gz-btn-secondary">Mostrar todas las guías</a>
    </div>
  <?php endif; ?>

  <section style="margin-top:3rem;">
    <h2 class="gz-section-title">Temas Populares (Filtros GET)</h2>
    <div class="gz-btn-row">
      <?php foreach (['Principiantes', 'Avanzado', 'Tips', 'Supervivencia'] as $cat): ?>
        <a
          href="guias.php?categoria=<?= urlencode($cat) ?>"
          class="gz-chip<?= $categoria === $cat ? ' active' : '' ?>"
        ><?= gz_e($cat) ?></a>
      <?php endforeach; ?>
      <?php foreach (['PvP', 'Cyberpunk', 'Racing'] as $tag): ?>
        <a
          href="guias.php?q=<?= urlencode($tag) ?>"
          class="gz-chip<?= mb_strtolower($busqueda) === mb_strtolower($tag) ? ' active' : '' ?>"
        ><?= gz_e($tag) ?></a>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$titulo_pagina = 'Categorías de videojuegos';
$descripcion_pagina = 'Explorá videojuegos por género: RPG, acción, deportes, terror, carreras, estrategia y más.';
$pagina_activa = 'categorias.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
      <div class="gz-page-header">
        <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <h1>Categorías de videojuegos</h1>
      </div>
      <p class="gz-lead">Explora juegos por género y encuentra tu próxima aventura</p>

      <div class="gz-grid-4" style="margin-bottom:3rem;">
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Acción</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">145</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">RPG</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">98</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Deportes</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">76</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Carreras</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">54</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Terror</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">43</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Estrategia</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">67</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Aventura</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">89</span> juegos</p>
        </a>
        <a href="top-games.php" class="gz-card gz-card-hover gz-cat-card">
          <div class="gz-cat-top">
            <h2 style="font-size:1.35rem; margin:0;">Puzzle</h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <p style="margin:0;"><span class="gz-cat-count">32</span> juegos</p>
        </a>
      </div>

      <section>
        <h2 class="gz-section-title">Destacados por Categoría</h2>
        <div class="gz-card gz-card-padded">
          <div class="gz-grid-2">
            <div>
              <h3 class="gz-text-cyan">🔥 Tendencias en RPG</h3>
              <ul class="gz-plain-list">
                <li>1. Fantasy Realm - 9.5★</li>
                <li>2. Cyberpunk Chronicles - 9.2★</li>
                <li>3. Dragon's Quest - 8.9★</li>
              </ul>
            </div>
            <div>
              <h3 class="gz-text-purple">⚡ Top Acción</h3>
              <ul class="gz-plain-list">
                <li>1. Battle Royale Elite - 9.0★</li>
                <li>2. Neon Warriors - 8.8★</li>
                <li>3. Combat Arena - 8.7★</li>
              </ul>
            </div>
          </div>
        </div>
      </section>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$titulo_pagina = 'Mejores videojuegos';
$descripcion_pagina = 'Ranking con los mejores videojuegos para PC y consolas, valorados por crítica y usuarios. Descubrí los títulos más recomendados.';
$pagina_activa = 'top-games.php';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->prepare(
    "SELECT j.id, j.titulo, j.puntuacion, j.fecha_lanzamiento, j.imagen_url, c.nombre AS categoria
     FROM juegos j
     INNER JOIN categorias c ON j.categoria_id = c.id
     WHERE j.estado = :estado
     ORDER BY j.puntuacion DESC, j.id ASC"
);
$stmt->execute([':estado' => 'publicado']);
$juegos = $stmt->fetchAll();

$defaultImg = 'https://images.unsplash.com/photo-1616093700899-dddbfc0fe7d4?w=1080';
$podio = array_slice($juegos, 0, 3);
$resto = array_slice($juegos, 3);
?>
<div class="gz-container">
  <div class="gz-section-header" style="flex-wrap:wrap; margin-bottom:0.75rem;">
    <div class="gz-page-header" style="margin-bottom:0;">
      <svg class="gz-page-icon gz-page-icon-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
      <h1>Mejores videojuegos</h1>
    </div>
    <a href="admin/index.php" class="gz-btn gz-btn-secondary gz-btn-sm">Gestionar catálogo (CRUD) →</a>
  </div>
  <p class="gz-lead">Ranking dinámico cargado desde MySQL (<code>gamezone_db</code>) ordenado por puntuación.</p>

  <?php if (count($juegos) === 0): ?>
    <div class="gz-card gz-card-padded" style="text-align:center;">
      <p>Todavía no hay juegos publicados en la base de datos.</p>
      <a href="admin/crear.php" class="gz-btn gz-btn-primary">Agregar el primer juego</a>
    </div>
  <?php else: ?>
    <section style="margin-bottom:3rem;">
      <h2 class="gz-section-title">Podio Top 3</h2>
      <div class="gz-grid-3">
        <?php foreach ($podio as $index => $g):
          $medalCls = $index === 0 ? 'gz-medal-gold' : ($index === 1 ? 'gz-medal-silver' : 'gz-medal-bronze');
          $img = !empty($g['imagen_url']) ? $g['imagen_url'] : $defaultImg;
        ?>
          <div class="gz-podium-wrap">
            <div class="gz-podium-medal <?= $medalCls ?>" aria-label="Puesto <?= $index + 1 ?>">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
            </div>
            <article class="gz-card gz-card-hover">
              <div class="gz-thumb-16x9">
                <img src="<?= gz_e($img) ?>" alt="Portada del videojuego <?= gz_e($g['titulo']) ?> – género <?= gz_e($g['categoria']) ?>" />
              </div>
              <div class="gz-card-body">
                <div class="gz-rating">
                  <svg class="gz-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  <span><?= gz_e((string) $g['puntuacion']) ?></span>
                </div>
                <h3><?= gz_e($g['titulo']) ?></h3>
                <div class="gz-card-meta">
                  <span><?= gz_e($g['categoria']) ?></span>
                  <span><?= gz_e($g['fecha_lanzamiento']) ?></span>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <?php if (count($resto) > 0): ?>
      <section>
        <h2 class="gz-section-title">Ranking Completo</h2>
        <div class="gz-grid-4">
          <?php foreach ($resto as $index => $g):
            $img = !empty($g['imagen_url']) ? $g['imagen_url'] : $defaultImg;
          ?>
            <div class="gz-rank-wrap">
              <div class="gz-rank-badge">#<?= $index + 4 ?></div>
              <article class="gz-card gz-card-hover">
                <div class="gz-thumb-16x9">
                  <img src="<?= gz_e($img) ?>" alt="Portada del videojuego <?= gz_e($g['titulo']) ?> – género <?= gz_e($g['categoria']) ?>" />
                </div>
                <div class="gz-card-body">
                  <div class="gz-rating">
                    <svg class="gz-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span><?= gz_e((string) $g['puntuacion']) ?></span>
                  </div>
                  <h3><?= gz_e($g['titulo']) ?></h3>
                  <div class="gz-card-meta">
                    <span><?= gz_e($g['categoria']) ?></span>
                    <span><?= gz_e($g['fecha_lanzamiento']) ?></span>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

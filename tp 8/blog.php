<?php
$titulo_pagina = 'Blog de videojuegos';
$descripcion_pagina = 'Blog de videojuegos de GameZone: artículos de opinión, análisis, tendencias del gaming y novedades de la industria.';
$pagina_activa = 'blog.php';
require_once __DIR__ . '/includes/header.php';

$comments = [
    ['user' => 'Gamer_Pro99',    'meta' => 'sobre «El futuro de los RPGs» · 29 Jul 2026', 'text' => 'Totalmente de acuerdo con el análisis de los NPCs con IA. Jugué la demo de Dragon\'s Legacy y la diferencia es brutal.'],
    ['user' => 'NightOwlGamer',  'meta' => 'sobre «Esports» · 22 Jul 2026',                'text' => 'Excelente guía para principiantes. El trabajo en equipo define al jugador competitivo.'],
    ['user' => 'RetroPixel',     'meta' => 'sobre «IA en videojuegos» · 15 Jul 2026',      'text' => 'Interesante artículo aunque me preocupa perder el arte del diseño manual en los niveles clásicos.'],
];

$blogValores = ['autor' => '', 'comentario' => ''];
$blogErrores = [];
$blogPublicado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blogValores['autor']      = trim((string) (filter_input(INPUT_POST, 'autor', FILTER_UNSAFE_RAW) ?? ''));
    $blogValores['comentario'] = trim((string) (filter_input(INPUT_POST, 'comentario', FILTER_UNSAFE_RAW) ?? ''));

    if (empty($blogValores['autor'])) {
        $blogErrores['autor'] = 'El nombre o alias es obligatorio.';
    } elseif (mb_strlen($blogValores['autor']) < 2 || mb_strlen($blogValores['autor']) > 40) {
        $blogErrores['autor'] = 'El alias debe tener entre 2 y 40 caracteres.';
    }

    if (empty($blogValores['comentario'])) {
        $blogErrores['comentario'] = 'El comentario no puede estar vacío.';
    } elseif (mb_strlen($blogValores['comentario']) < 5 || mb_strlen($blogValores['comentario']) > 300) {
        $blogErrores['comentario'] = 'El comentario debe tener entre 5 y 300 caracteres.';
    }

    if ($blogErrores === []) {
        array_unshift($comments, [
            'user' => $blogValores['autor'],
            'meta' => 'Publicado ahora · ' . date('d/m/Y H:i'),
            'text' => $blogValores['comentario'],
        ]);
        $blogPublicado = true;
        $blogValores = ['autor' => '', 'comentario' => ''];
    }
}
?>
<div class="gz-container">
  <div class="gz-page-header">
    <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
    <h1>Blog de videojuegos</h1>
  </div>
  <p class="gz-lead">Opiniones, análisis y reflexiones del equipo editorial sobre el mundo de los videojuegos.</p>

  <section class="gz-stack" style="margin-bottom:3.5rem;">
    <article class="gz-card gz-card-padded">
      <h2>El futuro de los RPGs en 2026</h2>
      <p class="gz-text-xs">28 Jul 2026 · Por Martín Gómez</p>
      <p class="gz-text-body">El género RPG lleva décadas evolucionando y 2026 promete ser uno de los años más ricos en lanzamientos. Desde mundos procedurales generados por IA hasta narrativas ramificadas con cientos de finales posibles, el rol vive su mejor momento.</p>
      <div class="gz-blog-subtopics">
        <div>
          <h3 class="gz-text-cyan">Tendencias actuales</h3>
          <p class="gz-text-sm" style="margin:0;">La integración de inteligencia artificial generativa en los diálogos de los NPCs está cambiando radicalmente la experiencia. Ya no se trata de árboles de diálogo predefinidos: los personajes responden de forma única a cada jugador.</p>
        </div>
        <div>
          <h3 class="gz-text-cyan">Juegos que marcarán el año</h3>
          <p class="gz-text-sm" style="margin:0;">Títulos como Dragon's Legacy y Cyberpunk Chronicles DLC encabezan la lista de los más esperados, con campañas superiores a las 60 horas.</p>
        </div>
      </div>
    </article>

    <article class="gz-card gz-card-padded">
      <h2>Guía para empezar en los esports</h2>
      <p class="gz-text-xs">21 Jul 2026 · Por Sofía Ramírez</p>
      <p class="gz-text-body">Los esports dejaron de ser un hobby de nicho para convertirse en una industria multimillonaria con ligas profesionales y sponsors globales.</p>
      <div class="gz-blog-subtopics">
        <div>
          <h3 class="gz-text-cyan">¿Qué necesitás para competir?</h3>
          <p class="gz-text-sm" style="margin:0;">Dominar un juego a nivel avanzado, contar con equipamiento adecuado (buena conexión y periféricos sin lag) y analizar tus partidas con constancia.</p>
        </div>
        <div>
          <h3 class="gz-text-cyan">Los mejores torneos del mundo</h3>
          <p class="gz-text-sm" style="margin:0;">The International (Dota 2), League of Legends World Championship, ESL Pro League (CS2) y los circuitos de Fortnite ofrecen clasificatorias abiertas.</p>
        </div>
      </div>
    </article>

    <article class="gz-card gz-card-padded">
      <h2>El impacto de la IA en los videojuegos modernos</h2>
      <p class="gz-text-xs">14 Jul 2026 · Por Lucas Herrera</p>
      <p class="gz-text-body">La inteligencia artificial siempre estuvo presente en los videojuegos, desde los fantasmas de Pac-Man hasta los shooters modernos, pero la IA generativa abre nuevas posibilidades.</p>
      <div class="gz-blog-subtopics">
        <div>
          <h3 class="gz-text-cyan">NPCs más inteligentes</h3>
          <p class="gz-text-sm" style="margin:0;">Los personajes no jugables pueden mantener conversaciones coherentes y recordar decisiones pasadas del jugador.</p>
        </div>
        <div>
          <h3 class="gz-text-cyan">Generación de mundos procedural</h3>
          <p class="gz-text-sm" style="margin:0;">Algoritmos que generan mapas, misiones y bandas sonoras adaptadas a cada partida extienden la rejugabilidad.</p>
        </div>
      </div>
    </article>
  </section>

  <section id="comentarios">
    <h2 class="gz-section-title">Comentarios de la comunidad</h2>

    <?php if ($blogPublicado): ?>
      <div class="gz-alert-success" role="alert" style="margin-bottom:1.25rem;">
        <div>
          <p class="gz-alert-title" style="font-weight:700; margin:0;">¡Comentario publicado y sanitizado correctamente!</p>
        </div>
      </div>
    <?php elseif ($blogErrores !== []): ?>
      <div class="gz-alert-error" role="alert">
        <div>
          <p class="gz-alert-error-title" style="font-weight:700; margin:0;">No pudimos publicar tu comentario. Revisá los campos marcados.</p>
        </div>
      </div>
    <?php endif; ?>

    <div class="gz-stack" id="blog-comments-list" style="margin-bottom:2rem;">
      <?php foreach ($comments as $c): ?>
        <div class="gz-card gz-card-padded">
          <h3 class="gz-text-purple" style="font-size:1rem;">
            <?= gz_e($c['user']) ?>
            <span class="gz-text-muted gz-text-sm" style="font-weight:400;"><?= gz_e($c['meta']) ?></span>
          </h3>
          <p class="gz-text-sm" style="margin:0;"><?= gz_e($c['text']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <form id="blog-comment-form" method="post" action="blog.php#comentarios" data-server-post="true" class="gz-card gz-card-padded" novalidate>
      <h3>Dejá tu comentario</h3>
      <div class="gz-stack" style="gap:0.85rem;">
        <div>
          <label for="blog-author" class="gz-label">Nombre o alias</label>
          <input
            id="blog-author"
            name="autor"
            type="text"
            class="gz-input<?= isset($blogErrores['autor']) ? ' is-invalid' : '' ?>"
            placeholder="Tu nombre o alias"
            value="<?= gz_e($blogValores['autor']) ?>"
            required
          />
          <?php if (isset($blogErrores['autor'])): ?>
            <p class="gz-error-msg" role="alert">⚠ <?= gz_e($blogErrores['autor']) ?></p>
          <?php endif; ?>
        </div>
        <div>
          <label for="blog-text" class="gz-label">Comentario</label>
          <textarea
            id="blog-text"
            name="comentario"
            rows="4"
            class="gz-textarea<?= isset($blogErrores['comentario']) ? ' is-invalid' : '' ?>"
            placeholder="Escribí tu comentario aquí..."
            required
          ><?= gz_e($blogValores['comentario']) ?></textarea>
          <?php if (isset($blogErrores['comentario'])): ?>
            <p class="gz-error-msg" role="alert">⚠ <?= gz_e($blogErrores['comentario']) ?></p>
          <?php endif; ?>
        </div>
        <div>
          <button type="submit" class="gz-btn gz-btn-primary">Publicar comentario</button>
        </div>
      </div>
    </form>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

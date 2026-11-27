<?php
$titulo_pagina = 'Preguntas frecuentes sobre videojuegos';
$descripcion_pagina = 'Preguntas frecuentes sobre GameZone: cómo funcionan nuestras reseñas de videojuegos, el ranking Top Games, la frecuencia de publicación y más.';
$pagina_activa = 'faq.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
      <div class="gz-page-header">
        <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <h1>Preguntas frecuentes sobre videojuegos</h1>
      </div>
      <p class="gz-lead">Todo lo que necesitás saber sobre GameZone, nuestro contenido y cómo trabajamos. Hacé clic en cada pregunta para ver la respuesta.</p>

      <div class="gz-stack" style="gap:0.85rem; margin-bottom:2.5rem;">
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-0">
            <h2>¿Qué es GameZone?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-0" class="gz-faq-panel hidden">
            <h3>Nuestra identidad</h3>
            <p>GameZone es un portal de videojuegos independiente especializado en noticias, reseñas, guías y análisis de la industria. Nacimos con el objetivo de ofrecer contenido de calidad, sin publicidad invasiva y con opiniones honestas.</p>
          </div>
        </section>
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-1">
            <h2>¿Con qué frecuencia se actualiza el contenido?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-1" class="gz-faq-panel hidden">
            <h3>Ritmo de publicación</h3>
            <p>Publicamos contenido de forma diaria. Las reseñas se publican los martes y jueves. Las guías y los artículos del blog aparecen los lunes, miércoles y viernes. El Top Games se recalcula los domingos a medianoche.</p>
          </div>
        </section>
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-2">
            <h2>¿Cómo se calculan las puntuaciones de las reseñas?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-2" class="gz-faq-panel hidden">
            <h3>Metodología de puntuación</h3>
            <p>Cada reseña es evaluada por al menos dos redactores sobre una escala del 0 al 10 considerando jugabilidad, historia, apartado técnico, duración y propuesta de valor.</p>
          </div>
        </section>
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-3">
            <h2>¿Puedo sugerir un juego para reseña?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-3" class="gz-faq-panel hidden">
            <h3>Proceso de sugerencias</h3>
            <p>¡Claro que sí! Podés enviarnos tu sugerencia a través de la sección de contacto del sitio. Priorizamos los juegos más solicitados por la comunidad y los títulos indie argentinos y latinoamericanos.</p>
          </div>
        </section>
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-4">
            <h2>¿Cómo funciona el ranking Top Games?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-4" class="gz-faq-panel hidden">
            <h3>Algoritmo de ranking</h3>
            <p>El Top Games combina tres fuentes: puntuación editorial interna (50%), valoración de la comunidad (30%) y promedio de publicaciones especializadas (20%).</p>
          </div>
        </section>
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-5">
            <h2>¿GameZone recibe juegos gratis de las desarrolladoras?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-5" class="gz-faq-panel hidden">
            <h3>Transparencia editorial</h3>
            <p>Sí, a veces recibimos copias de revisión (review keys) antes del lanzamiento, pero nuestra política editorial garantiza que estos acuerdos nunca influyen en las puntuaciones ni en el veredicto.</p>
          </div>
        </section>
        <section class="gz-card">
          <button type="button" class="gz-faq-btn" aria-expanded="false" aria-controls="faq-panel-6">
            <h2>¿Puedo contribuir como redactor en GameZone?</h2>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="faq-panel-6" class="gz-faq-panel hidden">
            <h3>Únete al equipo</h3>
            <p>Estamos abiertos a colaboradores externos con experiencia en escritura y pasión por los videojuegos. Podés enviarnos una muestra de tu trabajo desde el formulario de Contacto.</p>
          </div>
        </section>
      </div>

      <div class="gz-banner-gradient" style="text-align:center;">
        <h2>¿No encontraste lo que buscabas?</h2>
        <h3 class="gz-text-cyan">Contactanos directamente</h3>
        <p class="gz-text-sm" style="margin:0;">Si tu pregunta no está en esta lista, podés escribirnos a <strong>contacto@gamezone.com</strong> y te responderemos en un plazo máximo de 48 horas hábiles.</p>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$titulo_pagina = 'Quiénes Somos';
$descripcion_pagina = 'Conocé al equipo de GameZone: nuestra historia, misión y visión como portal de noticias y reseñas de videojuegos independiente.';
$pagina_activa = 'quienes-somos.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
      <div class="gz-page-header">
        <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <h1>Quiénes Somos</h1>
      </div>
      <p class="gz-lead">Conocé el equipo, los valores y la historia detrás de GameZone.</p>

      <div class="gz-stack">
        <section class="gz-card gz-card-padded">
          <h2>Nuestra Historia</h2>
          <p class="gz-text-body">GameZone nació en 2021 como un proyecto personal de un grupo de amigos apasionados por los videojuegos que buscaban un medio sin publicidad invasiva y con reseñas honestas.</p>
          <p class="gz-text-body" style="margin:0;">Lo que empezó con tres redactores creció hasta convertirse en un portal de referencia en habla hispana, sumando en 2025 nuestra sección de cursos de game design.</p>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Nuestra Misión</h2>
          <p class="gz-text-body" style="margin:0;">Brindar información de calidad, honesta e independiente sobre el mundo de los videojuegos, libre de conflictos de interés, para ayudar a los jugadores a tomar mejores decisiones.</p>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Nuestra Visión</h2>
          <p class="gz-text-body" style="margin:0;">Aspiramos a ser el portal de videojuegos en español más confiable de América Latina, reconocido por la profundidad de sus análisis y el respeto por su comunidad.</p>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Qué Ofrecemos</h2>
          <div class="gz-grid-2">
            <div class="gz-subcard"><h3 class="gz-text-cyan">Noticias</h3><p class="gz-text-sm" style="margin:0;">Cobertura diaria de anuncios, lanzamientos y novedades sin clickbait.</p></div>
            <div class="gz-subcard"><h3 class="gz-text-purple">Reseñas</h3><p class="gz-text-sm" style="margin:0;">Análisis en profundidad con metodología clara y puntuaciones honestas.</p></div>
            <div class="gz-subcard"><h3 class="gz-text-cyan">Guías y Trucos</h3><p class="gz-text-sm" style="margin:0;">Walkthroughs, builds óptimos y consejos estratégicos paso a paso.</p></div>
            <div class="gz-subcard"><h3 class="gz-text-yellow">Top Games y Rankings</h3><p class="gz-text-sm" style="margin:0;">Ranking semanal basado en crítica editorial y valoración de usuarios.</p></div>
          </div>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Nuestro Equipo</h2>
          <h3 class="gz-text-cyan">Redactores y Analistas</h3>
          <div class="gz-grid-4" style="margin-bottom:1.5rem;">
            <div class="gz-subcard"><p class="gz-text-strong" style="margin:0; font-weight:600;">Alejandro Martínez</p><p class="gz-text-cyan gz-text-xs" style="margin:0.15rem 0;">Editor en Jefe</p><p class="gz-text-xs" style="margin:0;">RPG · Aventura</p></div>
            <div class="gz-subcard"><p class="gz-text-strong" style="margin:0; font-weight:600;">Sofía Ramírez</p><p class="gz-text-cyan gz-text-xs" style="margin:0.15rem 0;">Redactora Senior</p><p class="gz-text-xs" style="margin:0;">Esports · Competitivo</p></div>
            <div class="gz-subcard"><p class="gz-text-strong" style="margin:0; font-weight:600;">Lucas Herrera</p><p class="gz-text-cyan gz-text-xs" style="margin:0.15rem 0;">Analista Técnico</p><p class="gz-text-xs" style="margin:0;">Tecnología · Indie</p></div>
            <div class="gz-subcard"><p class="gz-text-strong" style="margin:0; font-weight:600;">Martín Gómez</p><p class="gz-text-cyan gz-text-xs" style="margin:0.15rem 0;">Redactor</p><p class="gz-text-xs" style="margin:0;">Acción · Terror</p></div>
          </div>
          <h3 class="gz-text-purple">Comunidad y Tecnología</h3>
          <div class="gz-grid-2">
            <div class="gz-subcard"><p class="gz-text-strong" style="margin:0; font-weight:600;">Valentina Cruz</p><p class="gz-text-purple gz-text-xs" style="margin:0.15rem 0;">Community Manager</p><p class="gz-text-xs" style="margin:0;">Comunidad · Redes</p></div>
            <div class="gz-subcard"><p class="gz-text-strong" style="margin:0; font-weight:600;">Camila Torres</p><p class="gz-text-purple gz-text-xs" style="margin:0.15rem 0;">Diseñadora Web</p><p class="gz-text-xs" style="margin:0;">UX · Visual</p></div>
          </div>
        </section>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

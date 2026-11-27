<?php
$titulo_pagina = 'Noticias y reseñas de videojuegos';
$descripcion_pagina = 'GameZone: noticias de videojuegos, reseñas, lanzamientos, guías y recomendaciones de los mejores videojuegos para PC.';
$pagina_activa = 'index.php';
$body_page = 'home';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
      <section class="gz-hero">
        <h1>GameZone: noticias y videojuegos</h1>
        <p>Tu portal de noticias, reseñas y guías de videojuegos</p>
      </section>

      <section class="gz-banner" aria-label="Enlaces externos recomendados">
        <p>¿Buscás más información sobre los últimos lanzamientos?</p>
        <div class="gz-banner-links">
          <a href="https://www.ign.com" target="_blank" rel="noopener noreferrer">IGN →</a>
          <a href="https://store.steampowered.com" target="_blank" rel="noopener noreferrer">Steam →</a>
          <a href="https://www.metacritic.com/game/" target="_blank" rel="noopener noreferrer">Metacritic →</a>
        </div>
      </section>

      <section style="margin-bottom:3rem;">
        <div class="gz-section-header">
          <h2>Juegos Destacados</h2>
          <a href="top-games.php">Ver todos →</a>
        </div>
        <div class="gz-grid-4">
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080" alt="Portada del videojuego Cyberpunk Chronicles – género RPG" />
    </div>
    <div class="gz-card-body">
      <div class="gz-rating"><svg class="gz-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><span>9.2</span></div>
      <h3>Cyberpunk Chronicles</h3>
      <div class="gz-card-meta">
        <span>RPG</span>
        <span>2026</span>
      </div>
    </div>
  </article>
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1723360480597-d21deccaf3d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyYWNpbmclMjBnYW1lJTIwY2FyfGVufDF8fHx8MTc3NjM2NTM4OHww&ixlib=rb-4.1.0&q=80&w=1080" alt="Portada del videojuego Racing Legends – género Carreras" />
    </div>
    <div class="gz-card-body">
      <div class="gz-rating"><svg class="gz-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><span>8.8</span></div>
      <h3>Racing Legends</h3>
      <div class="gz-card-meta">
        <span>Carreras</span>
        <span>2026</span>
      </div>
    </div>
  </article>
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1762219214303-7e198a76d18e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBnYW1lJTIwYXRtb3NwaGVyZXxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Portada del videojuego Shadows of Fear – género Terror" />
    </div>
    <div class="gz-card-body">
      <div class="gz-rating"><svg class="gz-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><span>9</span></div>
      <h3>Shadows of Fear</h3>
      <div class="gz-card-meta">
        <span>Terror</span>
        <span>2026</span>
      </div>
    </div>
  </article>
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1759688168277-185a0c623968?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW50YXN5JTIwcnBnJTIwZ2FtZSUyMGFydHxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Portada del videojuego Fantasy Realm – género RPG" />
    </div>
    <div class="gz-card-body">
      <div class="gz-rating"><svg class="gz-star" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><span>9.5</span></div>
      <h3>Fantasy Realm</h3>
      <div class="gz-card-meta">
        <span>RPG</span>
        <span>2025</span>
      </div>
    </div>
  </article>
        </div>
      </section>

      <section>
        <div class="gz-section-header">
          <h2>Últimas Noticias</h2>
          <a href="noticias.php">Ver todas →</a>
        </div>
        <div class="gz-grid-3">
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080" alt="Noticia de videojuegos: Anunciado el nuevo DLC de Cyberpunk Chronicles" />
    </div>
    <div class="gz-card-body">
      <span class="gz-badge">Noticias</span>
      <h3 style="margin-top:0.65rem;">Anunciado el nuevo DLC de Cyberpunk Chronicles</h3>
      <p class="gz-text-sm">Los desarrolladores revelan una expansión masiva que añadirá 20 horas de contenido nuevo y una región completamente explorable.</p>
      <div class="gz-meta-row">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>15 Abr 2026</span>
        <span>·</span>
        <span>5 min</span>
      </div>
    </div>
  </article>
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1702834000621-76c4a9d15868?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlc3BvcnRzJTIwcGxheWVyJTIwa2V5Ym9hcmR8ZW58MXx8fHwxNzc2MzcxNjAyfDA&ixlib=rb-4.1.0&q=80&w=1080" alt="Noticia de videojuegos: Torneo mundial de esports bate récord de audiencia" />
    </div>
    <div class="gz-card-body">
      <span class="gz-badge">Esports</span>
      <h3 style="margin-top:0.65rem;">Torneo mundial de esports bate récord de audiencia</h3>
      <p class="gz-text-sm">Más de 10 millones de espectadores siguieron la final del campeonato mundial, estableciendo un nuevo hito en la industria.</p>
      <div class="gz-meta-row">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>14 Abr 2026</span>
        <span>·</span>
        <span>4 min</span>
      </div>
    </div>
  </article>
          <article class="gz-card gz-card-hover">
    <div class="gz-thumb-16x9">
      <img src="https://images.unsplash.com/photo-1759688168277-185a0c623968?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW50YXN5JTIwcnBnJTIwZ2FtZSUyMGFydHxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Noticia de videojuegos: Primer vistazo a Fantasy Realm 2" />
    </div>
    <div class="gz-card-body">
      <span class="gz-badge">Avances</span>
      <h3 style="margin-top:0.65rem;">Primer vistazo a Fantasy Realm 2</h3>
      <p class="gz-text-sm">El estudio comparte nuevas imágenes y detalles sobre la secuela del aclamado RPG de mundo abierto.</p>
      <div class="gz-meta-row">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>13 Abr 2026</span>
        <span>·</span>
        <span>6 min</span>
      </div>
    </div>
  </article>
        </div>
      </section>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$titulo_pagina = 'Galería de videojuegos';
$descripcion_pagina = 'Galería de imágenes de los mejores videojuegos de GameZone: RPG, acción, carreras, terror y más.';
$pagina_activa = 'galeria.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container-md">
      <div class="gz-page-header">
        <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
        <h1>Galería de videojuegos</h1>
      </div>
      <p class="gz-lead">Explorá las imágenes de los mejores títulos del momento. Usá los botones o hacé clic en una miniatura para cambiar de imagen.</p>

      <div class="gz-gallery-stage">
        <img id="gz-gallery-img" src="https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080" alt="Portada del videojuego Cyberpunk Chronicles – género RPG" />
        <div class="gz-gallery-overlay">
          <h2 id="gz-gallery-title">Cyberpunk Chronicles</h2>
          <p id="gz-gallery-meta">RPG · ★ 9.5</p>
        </div>
        <button type="button" class="gz-gallery-arrow gz-gallery-prev" data-gallery-prev aria-label="Imagen anterior"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg></button>
        <button type="button" class="gz-gallery-arrow gz-gallery-next" data-gallery-next aria-label="Imagen siguiente"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></button>
      </div>

      <p id="gz-gallery-counter" class="gz-text-xs" style="text-align:center; margin-bottom:1.25rem;">1 / 8</p>

      <div class="gz-thumb-grid">
        <button type="button" class="gz-thumb-btn active" aria-label="Ver Cyberpunk Chronicles">
          <img src="https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Cyberpunk Chronicles" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Fantasy Realm">
          <img src="https://images.unsplash.com/photo-1759688168277-185a0c623968?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW50YXN5JTIwcnBnJTIwZ2FtZSUyMGFydHxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Fantasy Realm" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Shadows of Fear">
          <img src="https://images.unsplash.com/photo-1762219214303-7e198a76d18e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBnYW1lJTIwYXRtb3NwaGVyZXxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Shadows of Fear" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Racing Legends">
          <img src="https://images.unsplash.com/photo-1723360480597-d21deccaf3d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyYWNpbmclMjBnYW1lJTIwY2FyfGVufDF8fHx8MTc3NjM2NTM4OHww&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Racing Legends" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Battle Royale Elite">
          <img src="https://images.unsplash.com/photo-1749069747831-782bda8853ad?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhY3Rpb24lMjBnYW1lJTIwc2NyZWVuc2hvdHxlbnwxfHx8fDE3NzYzNzE2MDN8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Battle Royale Elite" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Sports Arena 2026">
          <img src="https://images.unsplash.com/photo-1633499737221-5e3406d4d952?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxwbGF5c3RhdGlvbiUyMGNvbnRyb2xsZXIlMjBkYXJrfGVufDF8fHx8MTc3NjM3MTYwM3ww&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Sports Arena 2026" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Strategy Master">
          <img src="https://images.unsplash.com/photo-1616093700899-dddbfc0fe7d4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxnYW1pbmclMjBzZXR1cCUyMG5lb24lMjBsaWdodHN8ZW58MXx8fHwxNzc2MjcyNjMxfDA&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Strategy Master" />
        </button>
        <button type="button" class="gz-thumb-btn" aria-label="Ver Esports Arena">
          <img src="https://images.unsplash.com/photo-1702834000621-76c4a9d15868?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlc3BvcnRzJTIwcGxheWVyJTIwa2V5Ym9hcmR8ZW58MXx8fHwxNzc2MzcxNjAyfDA&ixlib=rb-4.1.0&q=80&w=1080" alt="Miniatura de Esports Arena" />
        </button>
      </div>

      <div class="gz-btn-row" style="justify-content:space-between;">
        <button type="button" class="gz-btn gz-btn-secondary" data-gallery-prev><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg> Anterior</button>
        <button type="button" class="gz-btn gz-btn-secondary" data-gallery-next>Siguiente <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></button>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$titulo_pagina = 'Reseñas de videojuegos';
$descripcion_pagina = 'Reseñas de videojuegos con análisis detallados, puntuaciones y veredictos honestos sobre los mejores videojuegos para PC y consolas.';
$pagina_activa = 'resenas.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
      <div class="gz-page-header">
        <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <h1>Reseñas de videojuegos</h1>
      </div>
      <p class="gz-lead">Análisis detallados de los mejores juegos del momento</p>
      <div class="gz-stack">
        <article class="gz-card gz-card-hover gz-split-card">
          <div class="gz-split-media">
            <img src="https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080" alt="Reseña del videojuego Cyberpunk Chronicles" />
            <div class="gz-score-box gz-score-high">9.2</div>
          </div>
          <div class="gz-split-content">
            <h2>Cyberpunk Chronicles</h2>
            <p>Una obra maestra del RPG de ciencia ficción que establece un nuevo estándar para el género.</p>
            <div class="gz-grid-2">
              <div>
                <h3 class="gz-pros-title">👍 Lo Mejor</h3>
                <ul class="gz-plain-list">
                  <li>• Historia increíble</li><li>• Mundo vivo y detallado</li><li>• Gráficos impresionantes</li>
                </ul>
              </div>
              <div>
                <h3 class="gz-cons-title">👎 Lo Peor</h3>
                <ul class="gz-plain-list">
                  <li>• Algunos bugs menores</li><li>• Optimización en consolas antiguas</li>
                </ul>
              </div>
            </div>
          </div>
        </article>
        <article class="gz-card gz-card-hover gz-split-card">
          <div class="gz-split-media">
            <img src="https://images.unsplash.com/photo-1759688168277-185a0c623968?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW50YXN5JTIwcnBnJTIwZ2FtZSUyMGFydHxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Reseña del videojuego Fantasy Realm" />
            <div class="gz-score-box gz-score-high">9.5</div>
          </div>
          <div class="gz-split-content">
            <h2>Fantasy Realm</h2>
            <p>El mejor RPG de fantasía de la última década. Un viaje épico que no te puedes perder.</p>
            <div class="gz-grid-2">
              <div>
                <h3 class="gz-pros-title">👍 Lo Mejor</h3>
                <ul class="gz-plain-list">
                  <li>• Mundo abierto masivo</li><li>• Combate satisfactorio</li><li>• Banda sonora épica</li>
                </ul>
              </div>
              <div>
                <h3 class="gz-cons-title">👎 Lo Peor</h3>
                <ul class="gz-plain-list">
                  <li>• Curva de aprendizaje empinada</li><li>• Algunas misiones repetitivas</li>
                </ul>
              </div>
            </div>
          </div>
        </article>
        <article class="gz-card gz-card-hover gz-split-card">
          <div class="gz-split-media">
            <img src="https://images.unsplash.com/photo-1723360480597-d21deccaf3d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyYWNpbmclMjBnYW1lJTIwY2FyfGVufDF8fHx8MTc3NjM2NTM4OHww&ixlib=rb-4.1.0&q=80&w=1080" alt="Reseña del videojuego Racing Legends" />
            <div class="gz-score-box gz-score-good">8.8</div>
          </div>
          <div class="gz-split-content">
            <h2>Racing Legends</h2>
            <p>Un simulador de carreras excelente que satisfará tanto a casuales como a hardcore racers.</p>
            <div class="gz-grid-2">
              <div>
                <h3 class="gz-pros-title">👍 Lo Mejor</h3>
                <ul class="gz-plain-list">
                  <li>• Física de conducción realista</li><li>• Gran variedad de autos</li><li>• Multijugador sólido</li>
                </ul>
              </div>
              <div>
                <h3 class="gz-cons-title">👎 Lo Peor</h3>
                <ul class="gz-plain-list">
                  <li>• Modo historia corto</li><li>• Microtransacciones presentes</li>
                </ul>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

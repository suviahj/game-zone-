<?php
$titulo_pagina = 'Curso de desarrollo de videojuegos';
$descripcion_pagina = 'Guía de estudio en línea: aprendé los fundamentos del desarrollo de videojuegos, géneros, game design y la industria del gaming.';
$pagina_activa = 'curso.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
      <div class="gz-page-header">
        <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        <h1>Curso: Introducción al Desarrollo de Videojuegos</h1>
      </div>
      <p class="gz-lead" style="margin-bottom:0.35rem;">Guía de estudio en línea elaborada por el equipo de GameZone.</p>
      <p class="gz-text-sm" style="margin-bottom:2rem;">Nivel: Principiante — Duración estimada: 40 horas — Modalidad: Autoestudio</p>

      <div class="gz-stack">
        <section class="gz-card gz-card-padded">
          <h2 class="gz-text-cyan">Descripción del curso</h2>
          <p class="gz-text-body">Este curso está diseñado para cualquier persona apasionada por los videojuegos que quiera comprender cómo se crean, desde la idea inicial hasta el producto final lanzado al mercado. Recorreremos los fundamentos del game design, los géneros más importantes, las herramientas de la industria y las mecánicas que hacen que un juego sea memorable.</p>
          <p class="gz-text-body" style="margin-bottom:0;">No se requieren conocimientos previos de programación. Sí es útil tener curiosidad, ganas de aprender y, sobre todo, amor por los videojuegos.</p>
        </section>

        <section class="gz-card gz-card-padded">
          <h2 class="gz-text-purple">Objetivos del curso</h2>
          <ul>
            <li>Comprender el ciclo de vida completo del desarrollo de un videojuego.</li>
            <li>Identificar los diferentes géneros y sus mecánicas características.</li>
            <li>Conocer las herramientas más utilizadas en la industria (Unity, Unreal, Godot).</li>
            <li>Entender los conceptos de game design: reglas, bucles de juego y economía.</li>
            <li>Analizar críticamente un videojuego desde la perspectiva del desarrollador.</li>
            <li>Descubrir cómo funciona el mercado global de videojuegos.</li>
          </ul>
        </section>

        <section>
          <h2 class="gz-section-title">Módulo 1: Fundamentos del Gaming</h2>
          <div class="gz-grid-2">
            <div class="gz-card gz-card-padded">
              <h3 class="gz-text-cyan">¿Qué es un videojuego?</h3>
              <p class="gz-text-sm">Un videojuego es un programa interactivo diseñado para entretener, desafiar o transmitir una experiencia al jugador mediante una interfaz visual y de control.</p>
              <p class="gz-text-sm" style="margin:0;">A diferencia del cine o la literatura, el videojuego le otorga agencia al espectador: el jugador toma decisiones que impactan en el desarrollo de la experiencia.</p>
            </div>
            <div class="gz-card gz-card-padded">
              <h3 class="gz-text-cyan">Historia del gaming</h3>
              <p class="gz-text-sm">Desde <em>Pong</em> (1972) hasta los mundos abiertos de última generación, la industria recorrió más de 50 años de evolución tecnológica y creativa.</p>
              <p class="gz-text-sm" style="margin:0;">Hitos clave: las consolas de Atari y Nintendo en los 80, el salto al 3D con PlayStation en los 90, los mundos en línea de los 2000 y la era del gaming móvil y los esports actuales.</p>
            </div>
          </div>
        </section>

        <section>
          <h2 class="gz-section-title">Módulo 2: Game Design</h2>
          <div class="gz-stack">
            <div class="gz-card gz-card-padded">
              <h3 class="gz-text-cyan">Mecánicas de juego</h3>
              <p class="gz-text-sm">Las mecánicas son las reglas y sistemas que definen cómo interactúa el jugador con el mundo del juego. Incluyen movimiento, combate, economía, crafteo, diálogo y puntaje.</p>
              <p class="gz-text-sm">Un buen diseño de mecánicas logra que el juego sea <strong>fácil de aprender y difícil de dominar</strong>, generando satisfacción progresiva.</p>
              <h4>Ejemplo: bucle de juego básico en pseudocódigo</h4>
              <pre><code>// Game Loop — estructura fundamental de todo videojuego
while (juegoActivo) {
  procesarEntradaJugador();   // leer teclado / gamepad
  actualizarEstadoDelJuego(); // física, IA, colisiones
  renderizarPantalla();       // dibujar el frame actual
  esperarSiguienteFrame();    // controlar los FPS
}</code></pre>
              <p class="gz-text-xs" style="margin:0;">Este bucle se ejecuta decenas de veces por segundo en cada videojuego moderno.</p>
            </div>
            <div class="gz-card gz-card-padded">
              <h3 class="gz-text-cyan">Diseño de niveles</h3>
              <p class="gz-text-sm">El level design define la disposición del espacio de juego: cómo guía al jugador, dónde coloca los obstáculos, los recursos y los puntos de interés.</p>
              <p class="gz-text-sm" style="margin:0;">Un buen nivel enseña sus propias reglas sin necesidad de texto: el entorno comunica qué se puede hacer y qué está prohibido.</p>
            </div>
          </div>
        </section>

        <section>
          <h2 class="gz-section-title">Módulo 3: Géneros de videojuegos</h2>
          <div class="gz-grid-3">
            <div class="gz-card gz-card-padded"><h3 class="gz-text-purple">RPG (Rol)</h3><p class="gz-text-sm" style="margin:0;">El jugador asume un personaje con estadísticas propias, toma decisiones narrativas y sube de nivel. Ejemplos: Final Fantasy, The Witcher, Cyberpunk 2077.</p></div>
            <div class="gz-card gz-card-padded"><h3 class="gz-text-purple">Acción / Aventura</h3><p class="gz-text-sm" style="margin:0;">Combina combate en tiempo real con exploración. Requiere reflejos y estrategia. Ejemplos: God of War, Zelda: Breath of the Wild, Devil May Cry.</p></div>
            <div class="gz-card gz-card-padded"><h3 class="gz-text-purple">Estrategia</h3><p class="gz-text-sm" style="margin:0;">El jugador gestiona recursos, unidades y territorios para superar al oponente. Ejemplos: Age of Empires, StarCraft, Civilization.</p></div>
            <div class="gz-card gz-card-padded"><h3 class="gz-text-purple">Carreras</h3><p class="gz-text-sm" style="margin:0;">Simulación o arcade de vehículos. Va desde el realismo de Gran Turismo hasta la fantasía de Mario Kart.</p></div>
            <div class="gz-card gz-card-padded"><h3 class="gz-text-purple">Terror / Survival</h3><p class="gz-text-sm" style="margin:0;">Genera tensión y miedo mediante recursos escasos, enemigos impredecibles y narrativas opresivas. Ejemplos: Resident Evil, Outlast.</p></div>
            <div class="gz-card gz-card-padded"><h3 class="gz-text-purple">Battle Royale</h3><p class="gz-text-sm" style="margin:0;">Decenas de jugadores compiten hasta que solo queda uno. Ejemplos: Fortnite, PUBG, Apex Legends.</p></div>
          </div>
        </section>

        <section>
          <h2 class="gz-section-title">Módulo 4: La industria del videojuego</h2>
          <div class="gz-grid-2">
            <div class="gz-card gz-card-padded">
              <h3 class="gz-text-cyan">Principales estudios</h3>
              <p class="gz-text-sm">La industria cuenta con grandes publishers (EA, Ubisoft, Activision, Sony, Xbox Game Studios) y estudios independientes que generan propuestas muy innovadoras.</p>
              <p class="gz-text-sm" style="margin:0;">El fenómeno indie demostró que un equipo pequeño puede competir globalmente: <em>Stardew Valley</em> fue desarrollado por una sola persona.</p>
            </div>
            <div class="gz-card gz-card-padded">
              <h3 class="gz-text-cyan">Modelos de negocio</h3>
              <p class="gz-text-sm">Los modelos actuales incluyen: compra única, free-to-play con microtransacciones, suscripción (Game Pass, PS Plus) y early access.</p>
              <p class="gz-text-sm" style="margin:0;">Cada modelo tiene ventajas y controversias. Como consumidor, entender cómo se financia un juego ayuda a tomar mejores decisiones de compra.</p>
            </div>
          </div>
        </section>

        <section class="gz-banner-gradient">
          <h2>Recomendaciones para estudiar</h2>
          <p class="gz-text-body">Para aprovechar al máximo este curso te sugerimos las siguientes prácticas:</p>
          <ul style="margin:0;">
            <li>Jugá los juegos mencionados como ejemplos mientras estudiás cada módulo.</li>
            <li>Llevá un diario de diseño: anotá qué mecánicas encontrás interesantes y por qué.</li>
            <li>Completá los ejercicios prácticos de cada módulo antes de pasar al siguiente.</li>
            <li>Participá en foros de game design como Reddit (r/gamedesign) para discutir conceptos.</li>
            <li>Revisá postmortems (análisis retrospectivos) de juegos publicados en la GDC Vault.</li>
          </ul>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Conclusión</h2>
          <p class="gz-text-body">Desarrollar videojuegos es una disciplina que combina arte, tecnología, narrativa y psicología. No existe una única fórmula para hacer un gran juego, pero sí existen principios fundamentales que todos los grandes títulos comparten: claridad en sus reglas, progresión satisfactoria y una propuesta de experiencia coherente.</p>
          <p class="gz-text-body" style="margin:0;">Al finalizar este curso tendrás la base conceptual para analizar cualquier videojuego con ojo crítico, comunicarte con desarrolladores y dar tus primeros pasos en la creación de tu propio juego.</p>
        </section>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

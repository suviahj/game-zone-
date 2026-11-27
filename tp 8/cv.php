<?php
$titulo_pagina = 'Currículum Vitae';
$descripcion_pagina = 'CV de Alejandro Martínez, editor y redactor especializado en videojuegos con experiencia en medios digitales gaming.';
$pagina_activa = 'cv.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container-md">
      <div class="gz-card gz-card-padded" style="text-align:center; margin-bottom:2rem;">
        <div class="gz-avatar-circle"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
        <h1>Currículum Vitae</h1>
        <p class="gz-text-cyan" style="font-size:1.125rem; margin-bottom:0.25rem;">Alejandro Martínez</p>
        <p class="gz-text-sm" style="margin:0;">Redactor y Analista de Videojuegos</p>
      </div>

      <div class="gz-stack">
        <section class="gz-card gz-card-padded">
          <h2>Datos Personales</h2>
          <p class="gz-text-body gz-text-sm" style="margin:0;">
            <strong>Nombre completo:</strong> Alejandro Martínez García<br />
            <strong>Fecha de nacimiento:</strong> 12 de marzo de 1998<br />
            <strong>Nacionalidad:</strong> Argentina<br />
            <strong>Localidad:</strong> Buenos Aires, Argentina<br />
            <strong>Teléfono:</strong> +54 11 4567-8901<br />
            <strong>Correo electrónico:</strong> alejandro.martinez@gamezone.com
          </p>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Perfil Profesional</h2>
          <p class="gz-text-body gz-text-sm">Redactor y crítico de videojuegos con más de 5 años de experiencia en medios digitales especializados. Apasionado por los géneros RPG, estrategia y esports. Capacidad demostrada para generar contenido editorial de alta calidad y analizar mecánicas de juego con profundidad técnica.</p>
          <p class="gz-text-body gz-text-sm" style="margin:0;">Experiencia en cobertura de eventos internacionales como la Gamescom, la PAX West y la Buenos Aires Gaming Week.</p>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Educación</h2>
          <div class="gz-stack">
            <div class="gz-timeline">
              <h3 class="gz-text-cyan">Licenciatura en Comunicación Social</h3>
              <p class="gz-text-sm" style="margin-bottom:0.2rem;">Universidad de Buenos Aires (UBA)</p>
              <p class="gz-text-xs" style="margin-bottom:0.35rem;">2016 – 2021 · Graduado con promedio 8,4</p>
              <p class="gz-text-sm" style="margin:0;">Orientación en periodismo digital. Tesis: <em>"El videojuego como narrativa contemporánea"</em>.</p>
            </div>
            <div class="gz-timeline gz-timeline-purple">
              <h3 class="gz-text-purple">Bachillerato en Humanidades y Ciencias Sociales</h3>
              <p class="gz-text-sm" style="margin-bottom:0.2rem;">Colegio Nacional de Buenos Aires</p>
              <p class="gz-text-xs" style="margin:0;">2011 – 2015</p>
            </div>
          </div>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Experiencia Laboral</h2>
          <div class="gz-stack">
            <div class="gz-timeline">
              <h3 class="gz-text-cyan">Editor de Contenidos — GameZone</h3>
              <p class="gz-text-xs" style="margin-bottom:0.35rem;">Enero 2023 – Presente · Buenos Aires</p>
              <p class="gz-text-sm" style="margin:0;">Responsable de la sección de reseñas y noticias del portal. Supervisión del calendario editorial y gestión del equipo de redacción.</p>
            </div>
            <div class="gz-timeline gz-timeline-purple">
              <h3 class="gz-text-purple">Redactor Junior — PixelMag Argentina</h3>
              <p class="gz-text-xs" style="margin-bottom:0.35rem;">Marzo 2021 – Diciembre 2022 · Remoto</p>
              <p class="gz-text-sm" style="margin:0;">Producción de 3 a 5 artículos semanales sobre lanzamientos, noticias de la industria y guías de juego.</p>
            </div>
            <div class="gz-timeline gz-timeline-slate">
              <h3>Community Manager — Indie Game Studio BA</h3>
              <p class="gz-text-xs" style="margin-bottom:0.35rem;">Julio 2019 – Febrero 2021 · Buenos Aires</p>
              <p class="gz-text-sm" style="margin:0;">Gestión de redes sociales, moderación de comunidad en Discord y soporte al jugador.</p>
            </div>
          </div>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Habilidades</h2>
          <div class="gz-grid-2">
            <div>
              <h3 class="gz-text-cyan" style="font-size:0.95rem;">Editoriales</h3>
              <ul class="gz-plain-list">
                <li>• Redacción periodística y crítica</li>
                <li>• SEO para medios digitales</li>
                <li>• Edición y corrección de estilo</li>
                <li>• Gestión de calendarios editoriales</li>
              </ul>
            </div>
            <div>
              <h3 class="gz-text-purple" style="font-size:0.95rem;">Técnicas</h3>
              <ul class="gz-plain-list">
                <li>• WordPress, Ghost CMS</li>
                <li>• Adobe Premiere (edición de video)</li>
                <li>• OBS Studio (streaming)</li>
                <li>• Google Analytics y Search Console</li>
              </ul>
            </div>
          </div>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Idiomas</h2>
          <div class="gz-grid-3">
            <div class="gz-subcard gz-lang-cyan" style="text-align:center;">
              <h3 class="gz-text-cyan" style="font-size:1rem;">Español</h3>
              <p class="gz-text-xs" style="margin:0;">Nativo</p>
            </div>
            <div class="gz-subcard gz-lang-purple" style="text-align:center;">
              <h3 class="gz-text-purple" style="font-size:1rem;">Inglés</h3>
              <p class="gz-text-xs" style="margin:0;">Avanzado (C1)</p>
            </div>
            <div class="gz-subcard gz-lang-slate" style="text-align:center;">
              <h3 style="font-size:1rem;">Portugués</h3>
              <p class="gz-text-xs" style="margin:0;">Intermedio (B1)</p>
            </div>
          </div>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Cursos y Certificaciones</h2>
          <div class="gz-summary-row" style="justify-content:space-between;">
            <h3 style="font-size:0.95rem; margin:0;">Google Analytics 4 — Certificación oficial</h3>
            <span class="gz-text-cyan gz-text-xs">2024</span>
          </div>
          <div class="gz-summary-row" style="justify-content:space-between;">
            <h3 style="font-size:0.95rem; margin:0;">Game Criticism &amp; Analysis — Coursera (Michigan State University)</h3>
            <span class="gz-text-cyan gz-text-xs">2023</span>
          </div>
          <div class="gz-summary-row" style="justify-content:space-between;">
            <h3 style="font-size:0.95rem; margin:0;">Periodismo Digital — Escuela de Periodismo TEA</h3>
            <span class="gz-text-cyan gz-text-xs">2021</span>
          </div>
          <div class="gz-summary-row" style="justify-content:space-between;">
            <h3 style="font-size:0.95rem; margin:0;">Introducción al Game Design — Udemy</h3>
            <span class="gz-text-cyan gz-text-xs">2020</span>
          </div>
        </section>

        <section class="gz-card gz-card-padded">
          <h2>Contacto</h2>
          <p class="gz-text-body gz-text-sm">Para consultas profesionales, colaboraciones o propuestas editoriales podés contactarme por cualquiera de los siguientes medios:</p>
          <p class="gz-text-body gz-text-sm" style="margin:0;">
            <strong>Email:</strong> alejandro.martinez@gamezone.com<br />
            <strong>LinkedIn:</strong> linkedin.com/in/alejandromartinez<br />
            <strong>Twitter/X:</strong> @AlejandroGaming<br />
            <strong>Disponibilidad:</strong> Lunes a viernes, 9:00 – 18:00 (UTC-3)
          </p>
        </section>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

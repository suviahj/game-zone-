<?php
/**
 * GameZone — Pie de página reutilizable (SSI)
 * includes/footer.php
 */

$base_url = $base_url ?? '';
?>
    </main>

    <!-- ==================== SEPARADOR Y FOOTER (SSI) ==================== -->
    <hr class="gz-footer-divider" />
    <footer class="gz-footer">
      <div class="gz-container">
        <div class="gz-footer-grid">
          <div>
            <h3><?= gz_e(APP_NAME) ?></h3>
            <p class="gz-text-sm">Tu portal de noticias, reseñas y guías de videojuegos.</p>
            <p class="gz-text-xs">
              Contacto: <a href="mailto:<?= gz_e(CONTACT_EMAIL) ?>"><?= gz_e(CONTACT_EMAIL) ?></a>
            </p>
          </div>
          <div>
            <h3>Secciones</h3>
            <ul class="gz-footer-list">
              <li><a href="<?= gz_e($base_url) ?>noticias.php">Noticias</a></li>
              <li><a href="<?= gz_e($base_url) ?>resenas.php">Reseñas</a></li>
              <li><a href="<?= gz_e($base_url) ?>top-games.php">Top Games</a></li>
              <li><a href="<?= gz_e($base_url) ?>guias.php">Guías</a></li>
              <li><a href="<?= gz_e($base_url) ?>lanzamientos.php">Lanzamientos</a></li>
              <li><a href="<?= gz_e($base_url) ?>categorias.php">Categorías</a></li>
            </ul>
          </div>
          <div>
            <h3>Más contenido</h3>
            <ul class="gz-footer-list">
              <li><a href="<?= gz_e($base_url) ?>login.php">Ingresar</a></li>
              <li><a href="<?= gz_e($base_url) ?>registro.php">Registrarse</a></li>
              <li><a href="<?= gz_e($base_url) ?>perfil.php">Mi Perfil</a></li>
              <li><a href="<?= gz_e($base_url) ?>admin_panel.php">Panel Admin</a></li>
              <li><a href="<?= gz_e($base_url) ?>galeria.php">Galería</a></li>
              <li><a href="<?= gz_e($base_url) ?>curso.php">Curso</a></li>
              <li><a href="<?= gz_e($base_url) ?>blog.php">Blog</a></li>
              <li><a href="<?= gz_e($base_url) ?>cv.php">CV</a></li>
              <li><a href="<?= gz_e($base_url) ?>faq.php">Preguntas Frecuentes</a></li>
              <li><a href="<?= gz_e($base_url) ?>quienes-somos.php">Quiénes Somos</a></li>
              <li><a href="<?= gz_e($base_url) ?>contacto.php">Contacto</a></li>
            </ul>
          </div>
          <div>
            <h3>Sitios de Referencia</h3>
            <ul class="gz-footer-list">
              <li><a href="https://www.ign.com" target="_blank" rel="noopener noreferrer">IGN</a></li>
              <li><a href="https://www.gamespot.com" target="_blank" rel="noopener noreferrer">GameSpot</a></li>
              <li><a href="https://www.metacritic.com" target="_blank" rel="noopener noreferrer">Metacritic</a></li>
              <li><a href="https://store.steampowered.com" target="_blank" rel="noopener noreferrer">Steam</a></li>
            </ul>
          </div>
        </div>
        <div class="gz-footer-bottom">
          <p>© 2026 <?= gz_e(APP_NAME) ?>. Todos los derechos reservados.</p>
        </div>
      </div>
    </footer>

    <script src="<?= gz_e($base_url) ?>js/main.js"></script>
  </body>
</html>

<?php
$titulo_pagina = 'Página no encontrada';
$descripcion_pagina = 'La página solicitada no existe en GameZone.';
$pagina_activa = '404.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container-sm" style="text-align:center; padding:3rem 1rem;">
      <h1 style="font-size:5rem; margin-bottom:0.5rem;" class="gz-text-cyan">404</h1>
      <h2>Página no encontrada</h2>
      <p class="gz-lead">Lo sentimos, la página que buscas no existe o ha sido movida.</p>
      <div class="gz-btn-row" style="justify-content:center;">
        <a href="index.php" class="gz-btn gz-btn-primary">Volver al Inicio</a>
        <a href="categorias.php" class="gz-btn gz-btn-secondary">Explorar Categorías</a>
      </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

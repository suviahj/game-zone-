<?php
require_once __DIR__ . '/auth_guard.php';
require_once __DIR__ . '/config/conexion.php';

$titulo_pagina = 'Mi Perfil';
$descripcion_pagina = 'Área privada de usuario autenticado en GameZone.';
$pagina_activa = 'perfil.php';

$stmtUser = $pdo->prepare('SELECT id, nombre, email, rol, biografia, created_at FROM usuarios WHERE id = :id LIMIT 1');
$stmtUser->execute([':id' => (int) $_SESSION['usuario_id']]);
$usuario = $stmtUser->fetch();

$sinPermisos = filter_input(INPUT_GET, 'error', FILTER_UNSAFE_RAW) === 'sin_permisos';

require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container-md">
  <div class="gz-section-header" style="flex-wrap:wrap; margin-bottom:0.75rem;">
    <div class="gz-page-header" style="margin-bottom:0;">
      <h1>Mi Perfil</h1>
    </div>
    <a href="logout.php" class="gz-btn gz-btn-danger gz-btn-sm">Cerrar Sesión</a>
  </div>
  <p class="gz-lead">Página protegida mediante <code>auth_guard.php</code> y sesión PHP activa.</p>

  <?php if ($sinPermisos): ?>
    <div class="gz-alert-error" role="alert">
      <p class="gz-alert-error-title" style="font-weight:700; margin:0;">
        Acceso restringido: esa sección requiere rol de administrador (<code>admin</code>).
      </p>
    </div>
  <?php endif; ?>

  <section class="gz-card gz-card-padded" style="margin-bottom:1.5rem;">
    <h2>Datos de la sesión activa</h2>
    <div class="gz-summary-row"><span class="gz-summary-label">ID Usuario</span><span class="gz-summary-value"><?= gz_e((string) $_SESSION['usuario_id']) ?></span></div>
    <div class="gz-summary-row"><span class="gz-summary-label">Nombre</span><span class="gz-summary-value"><?= gz_e((string) $_SESSION['usuario_nombre']) ?></span></div>
    <div class="gz-summary-row"><span class="gz-summary-label">Correo</span><span class="gz-summary-value"><?= gz_e((string) ($usuario['email'] ?? '—')) ?></span></div>
    <div class="gz-summary-row"><span class="gz-summary-label">Rol</span><span class="gz-summary-value"><span class="gz-badge"><?= gz_e((string) $_SESSION['rol']) ?></span></span></div>
    <div class="gz-summary-row"><span class="gz-summary-label">Miembro desde</span><span class="gz-summary-value"><?= gz_e((string) ($usuario['created_at'] ?? '—')) ?></span></div>
  </section>

  <div class="gz-btn-row">
    <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>
      <a href="admin_panel.php" class="gz-btn gz-btn-primary">Ir al Panel de Administrador →</a>
      <a href="admin/index.php" class="gz-btn gz-btn-secondary">Gestionar Juegos (CRUD)</a>
    <?php else: ?>
      <a href="top-games.php" class="gz-btn gz-btn-primary">Ver Top Games</a>
      <a href="noticias.php" class="gz-btn gz-btn-secondary">Ir a Noticias</a>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$rol_requerido = 'admin';
require_once __DIR__ . '/auth_guard.php';
require_once __DIR__ . '/config/conexion.php';

$titulo_pagina = 'Panel de Administración';
$descripcion_pagina = 'Panel exclusivo para administradores de GameZone protegido por sesión y control de rol.';
$pagina_activa = 'admin_panel.php';

$totalJuegos    = (int) $pdo->query('SELECT COUNT(*) FROM juegos')->fetchColumn();
$totalUsuarios  = (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$totalConsultas = (int) $pdo->query('SELECT COUNT(*) FROM consultas_contacto')->fetchColumn();

$ultimasConsultas = $pdo->query(
    'SELECT id, nombre, correo, pais, estado, created_at FROM consultas_contacto ORDER BY id DESC LIMIT 5'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container">
  <div class="gz-section-header" style="flex-wrap:wrap; margin-bottom:0.75rem;">
    <div class="gz-page-header" style="margin-bottom:0;">
      <h1>Panel de Administración</h1>
    </div>
    <div class="gz-btn-row">
      <a href="admin/index.php" class="gz-btn gz-btn-primary gz-btn-sm">Abrir CRUD de Juegos</a>
      <a href="logout.php" class="gz-btn gz-btn-danger gz-btn-sm">Cerrar Sesión</a>
    </div>
  </div>
  <p class="gz-lead">
    Bienvenido, <strong><?= gz_e((string) $_SESSION['usuario_nombre']) ?></strong>.
    Esta vista está protegida por <code>auth_guard.php</code> exclusivamente para el rol <code>admin</code>.
  </p>

  <div class="gz-grid-3" style="margin-bottom:2rem;">
    <div class="gz-card gz-card-padded">
      <p class="gz-text-xs" style="text-transform:uppercase; margin-bottom:0.35rem;">Juegos registrados</p>
      <p style="font-size:2rem; font-weight:800; color:var(--gz-accent); margin:0;"><?= $totalJuegos ?></p>
    </div>
    <div class="gz-card gz-card-padded">
      <p class="gz-text-xs" style="text-transform:uppercase; margin-bottom:0.35rem;">Usuarios registrados</p>
      <p style="font-size:2rem; font-weight:800; color:var(--gz-purple); margin:0;"><?= $totalUsuarios ?></p>
    </div>
    <div class="gz-card gz-card-padded">
      <p class="gz-text-xs" style="text-transform:uppercase; margin-bottom:0.35rem;">Consultas de contacto</p>
      <p style="font-size:2rem; font-weight:800; color:var(--gz-green); margin:0;"><?= $totalConsultas ?></p>
    </div>
  </div>

  <section class="gz-card">
    <div class="gz-card-padded" style="padding-bottom:0.5rem;">
      <h2>Últimas consultas recibidas</h2>
    </div>
    <div class="gz-table-wrap">
      <table class="gz-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>País</th>
            <th>Estado</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($ultimasConsultas) === 0): ?>
            <tr><td colspan="6" style="text-align:center; padding:1.5rem;">Sin consultas registradas todavía.</td></tr>
          <?php else: ?>
            <?php foreach ($ultimasConsultas as $c): ?>
              <tr>
                <td><?= gz_e((string) $c['id']) ?></td>
                <td><?= gz_e($c['nombre']) ?></td>
                <td><?= gz_e($c['correo']) ?></td>
                <td><?= gz_e($c['pais']) ?></td>
                <td><span class="gz-badge"><?= gz_e($c['estado']) ?></span></td>
                <td><?= gz_e($c['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

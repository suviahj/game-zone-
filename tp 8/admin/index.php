<?php
$base_url = '../';
$rol_requerido = 'admin';
require_once __DIR__ . '/../auth_guard.php';

$titulo_pagina = 'Administración de Juegos (CRUD)';
$descripcion_pagina = 'Panel CRUD conectado a MySQL mediante PDO y sentencias preparadas para gestionar el catálogo de GameZone.';
$pagina_activa = 'admin/index.php';

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$status = trim((string) (filter_input(INPUT_GET, 'status', FILTER_UNSAFE_RAW) ?? ''));
$filtro = trim((string) (filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW) ?? ''));

$sql = "SELECT
            j.id,
            j.titulo,
            j.puntuacion,
            j.fecha_lanzamiento,
            j.estado,
            j.created_at,
            c.nombre AS categoria,
            u.nombre AS autor
        FROM juegos j
        INNER JOIN categorias c ON j.categoria_id = c.id
        INNER JOIN usuarios u   ON j.autor_id = u.id";

$params = [];
if ($filtro !== '') {
    $sql .= " WHERE j.titulo LIKE :q1 OR c.nombre LIKE :q2";
    $like = '%' . $filtro . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
}
$sql .= " ORDER BY j.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$juegos = $stmt->fetchAll();

$statusMessages = [
    'created'   => '¡Juego agregado correctamente en MySQL!',
    'updated'   => '¡Juego actualizado correctamente en MySQL!',
    'deleted'   => '¡Registro eliminado correctamente de MySQL!',
    'not_found' => 'No se encontró el registro solicitado.',
];
?>
<div class="gz-container">
  <div class="gz-section-header" style="flex-wrap:wrap; margin-bottom:0.75rem;">
    <div class="gz-page-header" style="margin-bottom:0;">
      <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
      <h1>Administración de Juegos (CRUD PDO)</h1>
    </div>
    <a href="crear.php" class="gz-btn gz-btn-primary">+ Agregar Nuevo Juego</a>
  </div>
  <p class="gz-lead">Módulo conectado a <code>gamezone_db</code> (MySQL) mediante <strong>PDO</strong> y <strong>Consultas Preparadas</strong>.</p>

  <?php if (isset($statusMessages[$status])): ?>
    <div class="<?= $status === 'not_found' ? 'gz-alert-error' : 'gz-alert-success' ?>" role="alert" style="margin-bottom:1.5rem;">
      <p class="<?= $status === 'not_found' ? 'gz-alert-error-title' : 'gz-alert-title' ?>" style="font-weight:700; margin:0;">
        <?= gz_e($statusMessages[$status]) ?>
      </p>
    </div>
  <?php endif; ?>

  <form method="get" action="index.php" class="gz-card gz-card-padded" style="margin-bottom:1.5rem;">
    <div class="gz-btn-row" style="align-items:flex-end;">
      <div style="flex:1; min-width:220px;">
        <label for="q" class="gz-label">Buscar en el catálogo (GET + LIKE preparado)</label>
        <input id="q" name="q" type="search" class="gz-input" value="<?= gz_e($filtro) ?>" placeholder="Título o categoría..." />
      </div>
      <button type="submit" class="gz-btn gz-btn-primary">Buscar</button>
      <?php if ($filtro !== ''): ?>
        <a href="index.php" class="gz-btn gz-btn-secondary">Limpiar</a>
      <?php endif; ?>
    </div>
  </form>

  <section class="gz-card">
    <div class="gz-table-wrap">
      <table class="gz-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Categoría</th>
            <th>Puntuación</th>
            <th>Lanzamiento</th>
            <th>Estado</th>
            <th>Autor</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($juegos) === 0): ?>
            <tr>
              <td colspan="8" style="text-align:center; padding:2rem;">
                No hay juegos cargados que coincidan con la búsqueda.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($juegos as $j): ?>
              <tr>
                <td><?= gz_e((string) $j['id']) ?></td>
                <td><strong><?= gz_e($j['titulo']) ?></strong></td>
                <td><span class="gz-badge"><?= gz_e($j['categoria']) ?></span></td>
                <td class="gz-text-yellow" style="font-weight:700;">★ <?= gz_e((string) $j['puntuacion']) ?></td>
                <td><?= gz_e($j['fecha_lanzamiento']) ?></td>
                <td><?= gz_e($j['estado']) ?></td>
                <td><?= gz_e($j['autor']) ?></td>
                <td>
                  <div class="gz-btn-row" style="gap:0.45rem;">
                    <a href="editar.php?id=<?= gz_e((string) $j['id']) ?>" class="gz-btn gz-btn-sm gz-btn-warning">Editar</a>
                    <form method="post" action="eliminar.php" style="margin:0;" onsubmit="return confirm('¿Seguro que querés eliminar «<?= gz_e($j['titulo']) ?>»?');">
                      <input type="hidden" name="id" value="<?= gz_e((string) $j['id']) ?>" />
                      <button type="submit" class="gz-btn gz-btn-sm gz-btn-danger">Eliminar</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

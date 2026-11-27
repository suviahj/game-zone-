<?php
$base_url = '../';
$rol_requerido = 'admin';
require_once __DIR__ . '/../auth_guard.php';

$titulo_pagina = 'Eliminar Juego';
$descripcion_pagina = 'Eliminación segura de registros en MySQL mediante PDO y consultas preparadas.';
$pagina_activa = 'admin/index.php';

require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        header('Location: index.php?status=not_found');
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM juegos WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $status = $stmt->rowCount() > 0 ? 'deleted' : 'not_found';
    header('Location: index.php?status=' . $status);
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: index.php?status=not_found');
    exit;
}

$stmt = $pdo->prepare('SELECT id, titulo FROM juegos WHERE id = :id');
$stmt->execute([':id' => $id]);
$juego = $stmt->fetch();

if (!$juego) {
    header('Location: index.php?status=not_found');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="gz-container-sm">
  <div class="gz-page-header">
    <h1>Confirmar Eliminación</h1>
  </div>
  <section class="gz-card gz-card-padded">
    <p class="gz-text-body">
      ¿Confirmás que querés eliminar el juego <strong><?= gz_e($juego['titulo']) ?></strong> (ID #<?= gz_e((string) $juego['id']) ?>)?
    </p>
    <form method="post" action="eliminar.php" class="gz-btn-row">
      <input type="hidden" name="id" value="<?= gz_e((string) $juego['id']) ?>" />
      <button type="submit" class="gz-btn gz-btn-danger">Sí, eliminar registro</button>
      <a href="index.php" class="gz-btn gz-btn-secondary">Cancelar</a>
    </form>
  </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

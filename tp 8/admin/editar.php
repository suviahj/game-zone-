<?php
$base_url = '../';
$rol_requerido = 'admin';
require_once __DIR__ . '/../auth_guard.php';

$titulo_pagina = 'Editar Juego';
$descripcion_pagina = 'Edición de videojuegos existentes en MySQL con PDO y consultas preparadas.';
$pagina_activa = 'admin/index.php';

require_once __DIR__ . '/../config/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: index.php?status=not_found');
    exit;
}

$stmtJuego = $pdo->prepare('SELECT * FROM juegos WHERE id = :id');
$stmtJuego->execute([':id' => $id]);
$juego = $stmtJuego->fetch();

if (!$juego) {
    header('Location: index.php?status=not_found');
    exit;
}

$categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre ASC')->fetchAll();
$usuarios   = $pdo->query('SELECT id, nombre FROM usuarios ORDER BY nombre ASC')->fetchAll();
$estadosValidos = ['publicado', 'proximamente', 'borrador'];

$valores = [
    'titulo'            => (string) $juego['titulo'],
    'descripcion'       => (string) $juego['descripcion'],
    'puntuacion'        => (string) $juego['puntuacion'],
    'fecha_lanzamiento' => (string) $juego['fecha_lanzamiento'],
    'imagen_url'        => (string) ($juego['imagen_url'] ?? ''),
    'estado'            => (string) $juego['estado'],
    'categoria_id'      => (string) $juego['categoria_id'],
    'autor_id'          => (string) $juego['autor_id'],
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['titulo']            = trim((string) (filter_input(INPUT_POST, 'titulo', FILTER_UNSAFE_RAW) ?? ''));
    $valores['descripcion']       = trim((string) (filter_input(INPUT_POST, 'descripcion', FILTER_UNSAFE_RAW) ?? ''));
    $valores['puntuacion']        = trim((string) (filter_input(INPUT_POST, 'puntuacion', FILTER_UNSAFE_RAW) ?? ''));
    $valores['fecha_lanzamiento'] = trim((string) (filter_input(INPUT_POST, 'fecha_lanzamiento', FILTER_UNSAFE_RAW) ?? ''));
    $valores['imagen_url']        = trim((string) (filter_input(INPUT_POST, 'imagen_url', FILTER_UNSAFE_RAW) ?? ''));
    $valores['estado']            = trim((string) (filter_input(INPUT_POST, 'estado', FILTER_UNSAFE_RAW) ?? ''));
    $valores['categoria_id']      = trim((string) (filter_input(INPUT_POST, 'categoria_id', FILTER_UNSAFE_RAW) ?? ''));
    $valores['autor_id']          = trim((string) (filter_input(INPUT_POST, 'autor_id', FILTER_UNSAFE_RAW) ?? ''));

    if (empty($valores['titulo']) || mb_strlen($valores['titulo']) < 2 || mb_strlen($valores['titulo']) > 120) {
        $errores['titulo'] = 'El título es obligatorio (2 a 120 caracteres).';
    }
    if (empty($valores['descripcion']) || mb_strlen($valores['descripcion']) < 10) {
        $errores['descripcion'] = 'La descripción debe tener al menos 10 caracteres.';
    }

    $punt = filter_var($valores['puntuacion'], FILTER_VALIDATE_FLOAT);
    if ($punt === false || $punt < 0 || $punt > 10) {
        $errores['puntuacion'] = 'La puntuación debe ser un número entre 0 y 10.';
    }

    if (empty($valores['fecha_lanzamiento']) || mb_strlen($valores['fecha_lanzamiento']) > 30) {
        $errores['fecha_lanzamiento'] = 'Ingresá el año o fecha estimada (máx. 30 caracteres).';
    }

    if ($valores['imagen_url'] !== '' && !filter_var($valores['imagen_url'], FILTER_VALIDATE_URL)) {
        $errores['imagen_url'] = 'Si cargás una imagen, ingresá una URL válida (https://...).';
    }

    if (!in_array($valores['estado'], $estadosValidos, true)) {
        $errores['estado'] = 'Seleccioná un estado válido.';
    }

    $catIds = array_map(static fn ($c) => (string) $c['id'], $categorias);
    if (!in_array($valores['categoria_id'], $catIds, true)) {
        $errores['categoria_id'] = 'Seleccioná una categoría válida.';
    }

    $userIds = array_map(static fn ($u) => (string) $u['id'], $usuarios);
    if (!in_array($valores['autor_id'], $userIds, true)) {
        $errores['autor_id'] = 'Seleccioná un autor válido.';
    }

    if ($errores === []) {
        $sql = "UPDATE juegos
                SET titulo = :titulo,
                    descripcion = :descripcion,
                    puntuacion = :puntuacion,
                    fecha_lanzamiento = :fecha_lanzamiento,
                    imagen_url = :imagen_url,
                    estado = :estado,
                    categoria_id = :categoria_id,
                    autor_id = :autor_id
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titulo'            => $valores['titulo'],
            ':descripcion'       => $valores['descripcion'],
            ':puntuacion'        => round((float) $punt, 1),
            ':fecha_lanzamiento' => $valores['fecha_lanzamiento'],
            ':imagen_url'        => $valores['imagen_url'] !== '' ? $valores['imagen_url'] : null,
            ':estado'            => $valores['estado'],
            ':categoria_id'      => (int) $valores['categoria_id'],
            ':autor_id'          => (int) $valores['autor_id'],
            ':id'                => $id,
        ]);

        header('Location: index.php?status=updated');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="gz-container-sm">
  <div class="gz-page-header">
    <h1>Editar Juego #<?= gz_e((string) $id) ?></h1>
  </div>
  <p class="gz-lead">Modificá los datos de <strong><?= gz_e($valores['titulo']) ?></strong> y guardá los cambios en MySQL.</p>

  <?php if ($errores !== []): ?>
    <div class="gz-alert-error" role="alert">
      <p class="gz-alert-error-title" style="font-weight:700; margin:0;">Revisá los errores marcados antes de actualizar.</p>
    </div>
  <?php endif; ?>

  <section class="gz-card gz-card-padded">
    <form method="post" action="editar.php?id=<?= gz_e((string) $id) ?>" novalidate>
      <div class="gz-grid-2" style="margin-bottom:1.25rem;">
        <div>
          <label for="titulo" class="gz-label">Título <span class="gz-text-cyan">*</span></label>
          <input id="titulo" name="titulo" type="text" class="gz-input<?= isset($errores['titulo']) ? ' is-invalid' : '' ?>" value="<?= gz_e($valores['titulo']) ?>" required />
          <?php if (isset($errores['titulo'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['titulo']) ?></p><?php endif; ?>
        </div>

        <div>
          <label for="categoria_id" class="gz-label">Categoría <span class="gz-text-cyan">*</span></label>
          <select id="categoria_id" name="categoria_id" class="gz-select<?= isset($errores['categoria_id']) ? ' is-invalid' : '' ?>">
            <?php foreach ($categorias as $c): ?>
              <option value="<?= gz_e((string) $c['id']) ?>" <?= $valores['categoria_id'] === (string) $c['id'] ? 'selected' : '' ?>>
                <?= gz_e($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errores['categoria_id'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['categoria_id']) ?></p><?php endif; ?>
        </div>

        <div>
          <label for="puntuacion" class="gz-label">Puntuación (0 – 10) <span class="gz-text-cyan">*</span></label>
          <input id="puntuacion" name="puntuacion" type="number" step="0.1" min="0" max="10" class="gz-input<?= isset($errores['puntuacion']) ? ' is-invalid' : '' ?>" value="<?= gz_e($valores['puntuacion']) ?>" required />
          <?php if (isset($errores['puntuacion'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['puntuacion']) ?></p><?php endif; ?>
        </div>

        <div>
          <label for="fecha_lanzamiento" class="gz-label">Lanzamiento <span class="gz-text-cyan">*</span></label>
          <input id="fecha_lanzamiento" name="fecha_lanzamiento" type="text" class="gz-input<?= isset($errores['fecha_lanzamiento']) ? ' is-invalid' : '' ?>" value="<?= gz_e($valores['fecha_lanzamiento']) ?>" required />
          <?php if (isset($errores['fecha_lanzamiento'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['fecha_lanzamiento']) ?></p><?php endif; ?>
        </div>

        <div>
          <label for="estado" class="gz-label">Estado <span class="gz-text-cyan">*</span></label>
          <select id="estado" name="estado" class="gz-select<?= isset($errores['estado']) ? ' is-invalid' : '' ?>">
            <?php foreach ($estadosValidos as $est): ?>
              <option value="<?= gz_e($est) ?>" <?= $valores['estado'] === $est ? 'selected' : '' ?>><?= gz_e(ucfirst($est)) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errores['estado'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['estado']) ?></p><?php endif; ?>
        </div>

        <div>
          <label for="autor_id" class="gz-label">Autor / Redactor <span class="gz-text-cyan">*</span></label>
          <select id="autor_id" name="autor_id" class="gz-select<?= isset($errores['autor_id']) ? ' is-invalid' : '' ?>">
            <?php foreach ($usuarios as $u): ?>
              <option value="<?= gz_e((string) $u['id']) ?>" <?= $valores['autor_id'] === (string) $u['id'] ? 'selected' : '' ?>>
                <?= gz_e($u['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errores['autor_id'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['autor_id']) ?></p><?php endif; ?>
        </div>
      </div>

      <div style="margin-bottom:1.25rem;">
        <label for="imagen_url" class="gz-label">URL de portada (opcional)</label>
        <input id="imagen_url" name="imagen_url" type="url" class="gz-input<?= isset($errores['imagen_url']) ? ' is-invalid' : '' ?>" value="<?= gz_e($valores['imagen_url']) ?>" />
        <?php if (isset($errores['imagen_url'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['imagen_url']) ?></p><?php endif; ?>
      </div>

      <div style="margin-bottom:1.5rem;">
        <label for="descripcion" class="gz-label">Descripción / Reseña breve <span class="gz-text-cyan">*</span></label>
        <textarea id="descripcion" name="descripcion" rows="4" class="gz-textarea<?= isset($errores['descripcion']) ? ' is-invalid' : '' ?>" required><?= gz_e($valores['descripcion']) ?></textarea>
        <?php if (isset($errores['descripcion'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['descripcion']) ?></p><?php endif; ?>
      </div>

      <div class="gz-btn-row">
        <button type="submit" class="gz-btn gz-btn-primary">Guardar Cambios</button>
        <a href="index.php" class="gz-btn gz-btn-secondary">Cancelar</a>
      </div>
    </form>
  </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

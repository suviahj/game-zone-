<?php
$titulo_pagina = 'Contacto de GameZone';
$descripcion_pagina = 'Contactá al equipo de GameZone para consultas, sugerencias o colaboraciones relacionadas con noticias y reseñas de videojuegos.';
$pagina_activa = 'contacto.php';
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/header.php';

$countries = [
    'Argentina', 'Bolivia', 'Brasil', 'Chile', 'Colombia', 'Costa Rica',
    'Cuba', 'Ecuador', 'El Salvador', 'España', 'Estados Unidos', 'Guatemala',
    'Honduras', 'México', 'Nicaragua', 'Panamá', 'Paraguay', 'Perú',
    'Puerto Rico', 'República Dominicana', 'Uruguay', 'Venezuela', 'Otro',
];

$valores = [
    'nombre'      => '',
    'correo'      => '',
    'edad'        => '',
    'pais'        => '',
    'comentarios' => '',
];
$errores = [];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Captura y sanitización inicial de entradas $_POST
    $valores['nombre']      = trim((string) (filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW) ?? ''));
    $valores['correo']      = trim((string) (filter_input(INPUT_POST, 'correo', FILTER_SANITIZE_EMAIL) ?? ''));
    $valores['edad']        = trim((string) (filter_input(INPUT_POST, 'edad', FILTER_UNSAFE_RAW) ?? ''));
    $valores['pais']        = trim((string) (filter_input(INPUT_POST, 'pais', FILTER_UNSAFE_RAW) ?? ''));
    $valores['comentarios'] = trim((string) (filter_input(INPUT_POST, 'comentarios', FILTER_UNSAFE_RAW) ?? ''));

    // 2. Validación en servidor (obligatorios y formatos)
    if (empty($valores['nombre'])) {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($valores['nombre']) < 3) {
        $errores['nombre'] = 'El nombre debe tener al menos 3 caracteres.';
    } elseif (mb_strlen($valores['nombre']) > 50) {
        $errores['nombre'] = 'El nombre no puede superar los 50 caracteres.';
    }

    if (empty($valores['correo'])) {
        $errores['correo'] = 'El correo electrónico es obligatorio.';
    } elseif (!filter_var($valores['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'Ingresá un correo electrónico válido (ej: usuario@dominio.com).';
    }

    if ($valores['edad'] !== '') {
        $edadValidada = filter_var($valores['edad'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 13, 'max_range' => 100],
        ]);
        if ($edadValidada === false) {
            $errores['edad'] = 'La edad debe ser un número entero entre 13 y 100 años.';
        }
    }

    if (empty($valores['pais']) || !in_array($valores['pais'], $countries, true)) {
        $errores['pais'] = 'Seleccioná un país válido de la lista.';
    }

    if (empty($valores['comentarios'])) {
        $errores['comentarios'] = 'El comentario es obligatorio.';
    } elseif (mb_strlen($valores['comentarios']) < 10) {
        $errores['comentarios'] = 'El comentario debe tener al menos 10 caracteres.';
    } elseif (mb_strlen($valores['comentarios']) > 300) {
        $errores['comentarios'] = 'El comentario no puede superar los 300 caracteres.';
    }

    if ($errores === []) {
        $stmt = $pdo->prepare(
            "INSERT INTO consultas_contacto (nombre, correo, edad, pais, comentarios)
             VALUES (:nombre, :correo, :edad, :pais, :comentarios)"
        );
        $stmt->execute([
            ':nombre'      => $valores['nombre'],
            ':correo'      => $valores['correo'],
            ':edad'        => $valores['edad'] !== '' ? (int) $valores['edad'] : null,
            ':pais'        => $valores['pais'],
            ':comentarios' => $valores['comentarios'],
        ]);
        $enviado = true;
    }
}
?>
<div class="gz-container-sm">

  <div class="gz-page-header">
    <svg class="gz-page-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
    <h1>Contacto de GameZone</h1>
  </div>
  <p class="gz-lead">¿Tenés preguntas, sugerencias o querés colaborar con GameZone? Completá el formulario y nos ponemos en contacto a la brevedad.</p>

  <?php if ($enviado): ?>
    <div class="gz-alert-success" role="alert" style="margin-bottom:1.5rem;">
      <div>
        <p class="gz-alert-title" style="font-weight:700; margin-bottom:0.35rem;">¡Mensaje enviado y validado en servidor correctamente!</p>
        <p class="gz-text-sm" style="margin:0;">
          Gracias, <strong><?= gz_e($valores['nombre']) ?></strong>. Te responderemos a
          <strong><?= gz_e($valores['correo']) ?></strong> en un plazo máximo de 48 horas hábiles.
        </p>
      </div>
    </div>

    <section class="gz-card gz-card-padded" style="margin-bottom:1.5rem;">
      <h2>Datos recibidos (sanitizados anti-XSS)</h2>
      <div class="gz-summary-row"><span class="gz-summary-label">Nombre</span><span class="gz-summary-value"><?= gz_e($valores['nombre']) ?></span></div>
      <div class="gz-summary-row"><span class="gz-summary-label">Correo</span><span class="gz-summary-value"><?= gz_e($valores['correo']) ?></span></div>
      <div class="gz-summary-row"><span class="gz-summary-label">Edad</span><span class="gz-summary-value"><?= $valores['edad'] !== '' ? gz_e($valores['edad']) : 'No especificada' ?></span></div>
      <div class="gz-summary-row"><span class="gz-summary-label">País</span><span class="gz-summary-value"><?= gz_e($valores['pais']) ?></span></div>
      <div class="gz-summary-row"><span class="gz-summary-label">Comentarios</span><span class="gz-summary-value"><?= gz_e($valores['comentarios']) ?></span></div>
    </section>

    <a href="contacto.php" class="gz-btn gz-btn-secondary">Enviar otro mensaje</a>
  <?php else: ?>

    <?php if ($errores !== []): ?>
      <div class="gz-alert-error" role="alert">
        <div>
          <p class="gz-alert-error-title" style="font-weight:700; margin-bottom:0.25rem;">Revisá los errores antes de continuar</p>
          <p class="gz-text-sm" style="margin:0;">Conservamos los datos que ya completaste para que no tengas que volver a escribirlos.</p>
        </div>
      </div>
    <?php endif; ?>

    <section class="gz-card gz-card-padded">
      <h2>Envianos un mensaje</h2>
      <form id="gz-contact-form" method="post" action="contacto.php" data-server-post="true" novalidate>
        <div class="gz-grid-2" style="margin-bottom:1.25rem;">
          <div>
            <label for="nombre" class="gz-label">Nombre <span class="gz-text-cyan">*</span></label>
            <input
              id="nombre"
              name="nombre"
              type="text"
              required
              minlength="3"
              maxlength="50"
              placeholder="Tu nombre completo"
              value="<?= gz_e($valores['nombre']) ?>"
              class="gz-input<?= isset($errores['nombre']) ? ' is-invalid' : '' ?>"
              aria-describedby="nombre-error"
              aria-invalid="<?= isset($errores['nombre']) ? 'true' : 'false' ?>"
            />
            <p id="nombre-error" class="gz-error-msg<?= isset($errores['nombre']) ? '' : ' hidden' ?>" role="alert">
              <?= isset($errores['nombre']) ? '⚠ ' . gz_e($errores['nombre']) : '' ?>
            </p>
          </div>

          <div>
            <label for="correo" class="gz-label">Correo electrónico <span class="gz-text-cyan">*</span></label>
            <input
              id="correo"
              name="correo"
              type="email"
              required
              placeholder="tucorreo@ejemplo.com"
              value="<?= gz_e($valores['correo']) ?>"
              class="gz-input<?= isset($errores['correo']) ? ' is-invalid' : '' ?>"
              aria-describedby="correo-error"
              aria-invalid="<?= isset($errores['correo']) ? 'true' : 'false' ?>"
            />
            <p id="correo-error" class="gz-error-msg<?= isset($errores['correo']) ? '' : ' hidden' ?>" role="alert">
              <?= isset($errores['correo']) ? '⚠ ' . gz_e($errores['correo']) : '' ?>
            </p>
          </div>

          <div>
            <label for="edad" class="gz-label">Edad <span class="gz-text-xs gz-text-muted">(13 – 100)</span></label>
            <input
              id="edad"
              name="edad"
              type="number"
              min="13"
              max="100"
              placeholder="Ej: 25"
              value="<?= gz_e($valores['edad']) ?>"
              class="gz-input<?= isset($errores['edad']) ? ' is-invalid' : '' ?>"
              aria-describedby="edad-error"
              aria-invalid="<?= isset($errores['edad']) ? 'true' : 'false' ?>"
            />
            <p id="edad-error" class="gz-error-msg<?= isset($errores['edad']) ? '' : ' hidden' ?>" role="alert">
              <?= isset($errores['edad']) ? '⚠ ' . gz_e($errores['edad']) : '' ?>
            </p>
          </div>

          <div>
            <label for="pais" class="gz-label">País <span class="gz-text-cyan">*</span></label>
            <select
              id="pais"
              name="pais"
              required
              class="gz-select<?= isset($errores['pais']) ? ' is-invalid' : '' ?>"
              aria-describedby="pais-error"
              aria-invalid="<?= isset($errores['pais']) ? 'true' : 'false' ?>"
            >
              <option value="" disabled <?= $valores['pais'] === '' ? 'selected' : '' ?>>Seleccioná tu país</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?= gz_e($c) ?>" <?= $valores['pais'] === $c ? 'selected' : '' ?>>
                  <?= gz_e($c) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <p id="pais-error" class="gz-error-msg<?= isset($errores['pais']) ? '' : ' hidden' ?>" role="alert">
              <?= isset($errores['pais']) ? '⚠ ' . gz_e($errores['pais']) : '' ?>
            </p>
          </div>
        </div>

        <div style="margin-bottom:0.5rem;">
          <label for="comentarios" class="gz-label">Comentarios <span class="gz-text-cyan">*</span></label>
          <textarea
            id="comentarios"
            name="comentarios"
            required
            minlength="10"
            maxlength="300"
            rows="5"
            placeholder="Escribí tu mensaje aquí..."
            class="gz-textarea<?= isset($errores['comentarios']) ? ' is-invalid' : '' ?>"
            aria-describedby="comentarios-error"
            aria-invalid="<?= isset($errores['comentarios']) ? 'true' : 'false' ?>"
          ><?= gz_e($valores['comentarios']) ?></textarea>
          <p id="comentarios-error" class="gz-error-msg<?= isset($errores['comentarios']) ? '' : ' hidden' ?>" role="alert">
            <?= isset($errores['comentarios']) ? '⚠ ' . gz_e($errores['comentarios']) : '' ?>
          </p>
        </div>
        <p id="comentarios-count" class="gz-text-xs" style="text-align:right; margin-bottom:1.5rem;">
          <?= mb_strlen($valores['comentarios']) ?> / 300 caracteres
        </p>

        <div class="gz-btn-row">
          <button type="submit" class="gz-btn gz-btn-primary">Enviar mensaje</button>
          <a href="contacto.php" class="gz-btn gz-btn-secondary">Borrar</a>
        </div>
      </form>
    </section>

    <div class="gz-grid-2" style="margin-top:2rem;">
      <div class="gz-card gz-card-padded">
        <h3 class="gz-text-cyan">Tiempo de respuesta</h3>
        <p class="gz-text-sm" style="margin:0;">Respondemos todos los mensajes en un plazo máximo de 48 horas hábiles de lunes a viernes.</p>
      </div>
      <div class="gz-card gz-card-padded">
        <h3 class="gz-text-purple">¿Querés colaborar?</h3>
        <p class="gz-text-sm" style="margin:0;">Si te interesa escribir reseñas o guías para GameZone, indicalo en tu mensaje y adjuntá una muestra de tu trabajo.</p>
      </div>
    </div>

  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
$titulo_pagina = 'Registro de Usuario';
$descripcion_pagina = 'Creá tu cuenta en GameZone con almacenamiento seguro de contraseñas y protección XSS/SQL Injection.';
$pagina_activa = 'registro.php';

require_once __DIR__ . '/config/conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
    exit;
}

$valores = ['nombre' => '', 'email' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['nombre'] = trim((string) (filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW) ?? ''));
    $valores['email']  = trim((string) (filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? ''));
    $password          = (string) ($_POST['password'] ?? '');
    $confirmar         = (string) ($_POST['confirmar_password'] ?? '');

    if (empty($valores['nombre']) || mb_strlen($valores['nombre']) < 3 || mb_strlen($valores['nombre']) > 100) {
        $errores['nombre'] = 'El nombre es obligatorio (3 a 100 caracteres).';
    }

    if (empty($valores['email']) || !filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Ingresá un correo electrónico válido.';
    }

    if (strlen($password) < 6) {
        $errores['password'] = 'La contraseña debe tener al menos 6 caracteres.';
    }

    if ($password !== $confirmar) {
        $errores['confirmar_password'] = 'Las contraseñas no coinciden.';
    }

    if ($errores === []) {
        $stmtCheck = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $stmtCheck->execute([':email' => $valores['email']]);

        if ($stmtCheck->fetch()) {
            $errores['email'] = 'Ya existe una cuenta registrada con ese correo electrónico.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $stmtInsert = $pdo->prepare(
                "INSERT INTO usuarios (nombre, email, password, rol)
                 VALUES (:nombre, :email, :password, 'usuario')"
            );
            $stmtInsert->execute([
                ':nombre'   => $valores['nombre'],
                ':email'    => $valores['email'],
                ':password' => $passwordHash,
            ]);

            header('Location: login.php?registrado=1');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container-sm">
  <div class="gz-page-header">
    <h1>Crear Cuenta en GameZone</h1>
  </div>
  <p class="gz-lead">Registrate para acceder a tu perfil y funciones protegidas por sesión.</p>

  <?php if ($errores !== []): ?>
    <div class="gz-alert-error" role="alert">
      <p class="gz-alert-error-title" style="font-weight:700; margin:0;">Revisá los errores antes de registrarte.</p>
    </div>
  <?php endif; ?>

  <section class="gz-card gz-card-padded">
    <form method="post" action="registro.php" novalidate>
      <div class="gz-stack" style="gap:1.1rem; margin-bottom:1.5rem;">
        <div>
          <label for="nombre" class="gz-label">Nombre completo <span class="gz-text-cyan">*</span></label>
          <input id="nombre" name="nombre" type="text" class="gz-input<?= isset($errores['nombre']) ? ' is-invalid' : '' ?>" value="<?= gz_e($valores['nombre']) ?>" placeholder="Tu nombre" required />
          <?php if (isset($errores['nombre'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['nombre']) ?></p><?php endif; ?>
        </div>

        <div>
          <label for="email" class="gz-label">Correo electrónico <span class="gz-text-cyan">*</span></label>
          <input id="email" name="email" type="email" class="gz-input<?= isset($errores['email']) ? ' is-invalid' : '' ?>" value="<?= gz_e($valores['email']) ?>" placeholder="usuario@ejemplo.com" required />
          <?php if (isset($errores['email'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['email']) ?></p><?php endif; ?>
        </div>

        <div class="gz-grid-2">
          <div>
            <label for="password" class="gz-label">Contraseña <span class="gz-text-cyan">*</span></label>
            <input id="password" name="password" type="password" minlength="6" class="gz-input<?= isset($errores['password']) ? ' is-invalid' : '' ?>" placeholder="Mínimo 6 caracteres" required />
            <?php if (isset($errores['password'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['password']) ?></p><?php endif; ?>
          </div>

          <div>
            <label for="confirmar_password" class="gz-label">Repetir contraseña <span class="gz-text-cyan">*</span></label>
            <input id="confirmar_password" name="confirmar_password" type="password" minlength="6" class="gz-input<?= isset($errores['confirmar_password']) ? ' is-invalid' : '' ?>" placeholder="Repetí tu contraseña" required />
            <?php if (isset($errores['confirmar_password'])): ?><p class="gz-error-msg" role="alert">⚠ <?= gz_e($errores['confirmar_password']) ?></p><?php endif; ?>
          </div>
        </div>
      </div>

      <div class="gz-btn-row" style="justify-content:space-between;">
        <button type="submit" class="gz-btn gz-btn-primary">Registrarse</button>
        <a href="login.php" class="gz-text-sm">¿Ya tenés cuenta? Iniciá sesión →</a>
      </div>
    </form>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

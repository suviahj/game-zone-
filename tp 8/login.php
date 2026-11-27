<?php
$titulo_pagina = 'Iniciar Sesión';
$descripcion_pagina = 'Acceso de usuarios a GameZone mediante autenticación segura, password_verify y sesiones PHP.';
$pagina_activa = 'login.php';

require_once __DIR__ . '/config/conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
    exit;
}

$errorParam = trim((string) (filter_input(INPUT_GET, 'error', FILTER_UNSAFE_RAW) ?? ''));
$registrado = filter_input(INPUT_GET, 'registrado', FILTER_UNSAFE_RAW) === '1';
$logoutOk   = filter_input(INPUT_GET, 'logout', FILTER_UNSAFE_RAW) === '1';

$email = '';
$errorLogin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) (filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errorLogin = 'Completá tu correo electrónico y contraseña.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = (int) $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['rol']            = $usuario['rol'];

            if ($usuario['rol'] === 'admin') {
                header('Location: admin_panel.php');
            } else {
                header('Location: perfil.php');
            }
            exit;
        }

        $errorLogin = 'Correo o contraseña incorrectos.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="gz-container-sm">
  <div class="gz-page-header">
    <h1>Iniciar Sesión</h1>
  </div>
  <p class="gz-lead">Ingresá con tu cuenta para acceder a tu perfil y secciones privadas de GameZone.</p>

  <?php if ($registrado): ?>
    <div class="gz-alert-success" role="alert" style="margin-bottom:1.25rem;">
      <p class="gz-alert-title" style="font-weight:700; margin:0;">¡Cuenta creada! Ya podés iniciar sesión con tu correo y contraseña.</p>
    </div>
  <?php elseif ($logoutOk): ?>
    <div class="gz-alert-success" role="alert" style="margin-bottom:1.25rem;">
      <p class="gz-alert-title" style="font-weight:700; margin:0;">Sesión cerrada correctamente.</p>
    </div>
  <?php endif; ?>

  <?php if ($errorParam === 'acceso_denegado'): ?>
    <div class="gz-alert-error" role="alert">
      <p class="gz-alert-error-title" style="font-weight:700; margin:0;">Acceso denegado: debés iniciar sesión para ver esa página.</p>
    </div>
  <?php elseif ($errorLogin !== ''): ?>
    <div class="gz-alert-error" role="alert">
      <p class="gz-alert-error-title" style="font-weight:700; margin:0;">⚠ <?= gz_e($errorLogin) ?></p>
    </div>
  <?php endif; ?>

  <section class="gz-card gz-card-padded">
    <form method="post" action="login.php" novalidate>
      <div class="gz-stack" style="gap:1.1rem; margin-bottom:1.5rem;">
        <div>
          <label for="email" class="gz-label">Correo electrónico</label>
          <input id="email" name="email" type="email" class="gz-input" value="<?= gz_e($email) ?>" placeholder="usuario@ejemplo.com" required />
        </div>
        <div>
          <label for="password" class="gz-label">Contraseña</label>
          <input id="password" name="password" type="password" class="gz-input" placeholder="Tu contraseña" required />
        </div>
      </div>

      <div class="gz-btn-row" style="justify-content:space-between;">
        <button type="submit" class="gz-btn gz-btn-primary">Ingresar</button>
        <a href="registro.php" class="gz-text-sm">¿No tenés cuenta? Registrate acá →</a>
      </div>
    </form>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

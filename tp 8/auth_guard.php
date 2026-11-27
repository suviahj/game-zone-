<?php
/**
 * GameZone — Guardián de rutas y control de acceso por sesión y roles
 * auth_guard.php (TP N° 8)
 */

if (!function_exists('gz_iniciar_sesion')) {
    function gz_iniciar_sesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }
}

if (!function_exists('gz_requerir_rol')) {
    function gz_requerir_rol(string $rolRequerido): void
    {
        $base = $GLOBALS['base_url'] ?? '';
        if (($_SESSION['rol'] ?? '') !== $rolRequerido) {
            header('Location: ' . $base . 'perfil.php?error=sin_permisos');
            exit;
        }
    }
}

gz_iniciar_sesion();

$base = $base_url ?? '';
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . $base . 'login.php?error=acceso_denegado');
    exit;
}

if (isset($rol_requerido) && is_string($rol_requerido) && $rol_requerido !== '') {
    gz_requerir_rol($rol_requerido);
}

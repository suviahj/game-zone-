<?php
/**
 * GameZone — Configuración global y carga de variables de entorno (.env)
 * config/env.php
 */

function gz_load_env(string $envPath): array
{
    $vars = [];
    if (!is_file($envPath) || !is_readable($envPath)) {
        return $vars;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $vars;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $pos = strpos($trimmed, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $pos));
        $val = trim(substr($trimmed, $pos + 1));
        $val = trim($val, "\"'");
        if ($key !== '') {
            $vars[$key] = $val;
        }
    }

    return $vars;
}

if (!function_exists('gz_e')) {
    function gz_e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$rootDir = dirname(__DIR__);
$envVars = gz_load_env($rootDir . DIRECTORY_SEPARATOR . '.env');
if ($envVars === []) {
    $envVars = gz_load_env($rootDir . DIRECTORY_SEPARATOR . '.env.example');
}

if (!defined('APP_NAME'))      define('APP_NAME', $envVars['APP_NAME'] ?? 'GameZone');
if (!defined('APP_ENV'))       define('APP_ENV', $envVars['APP_ENV'] ?? 'local');
if (!defined('CONTACT_EMAIL')) define('CONTACT_EMAIL', $envVars['CONTACT_EMAIL'] ?? 'contacto@gamezone.com');
if (!defined('APP_URL'))       define('APP_URL', $envVars['APP_URL'] ?? 'http://localhost/gamezone');

if (!defined('DB_HOST'))       define('DB_HOST', $envVars['DB_HOST'] ?? '127.0.0.1');
if (!defined('DB_PORT'))       define('DB_PORT', $envVars['DB_PORT'] ?? '3306');
if (!defined('DB_NAME'))       define('DB_NAME', $envVars['DB_NAME'] ?? 'gamezone_db');
if (!defined('DB_USER'))       define('DB_USER', $envVars['DB_USER'] ?? 'root');
if (!defined('DB_PASS'))       define('DB_PASS', $envVars['DB_PASS'] ?? '');
if (!defined('DB_CHARSET'))    define('DB_CHARSET', $envVars['DB_CHARSET'] ?? 'utf8mb4');

$nombre_sitio = APP_NAME;

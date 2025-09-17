<?php


define('ENVIRONMENT', 'development'); 
define('APP_NAME', 'Sistema de Administración - Edificio Inteligente');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost');

define('SESSION_LIFETIME', 1800);
define('CAPTCHA_ENABLED', true);
define('MAX_LOGIN_ATTEMPTS', 3);


define('DB_HOST', 'localhost');
define('DB_NAME', 'edificio_inteligente');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');


define('LOG_ENABLED', true);
define('LOG_LEVEL', 'INFO');


date_default_timezone_set('America/Mexico_City');


if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

$roles = [
    'admin' => [
        'name' => 'Administrador',
        'permissions' => ['users', 'config', 'reports', 'all'],
        'redirect' => 'dashboard?section=admin'
    ],
    'security' => [
        'name' => 'Seguridad',
        'permissions' => ['cameras', 'alarms', 'access'],
        'redirect' => 'dashboard?section=security'
    ],
    'maintenance' => [
        'name' => 'Mantenimiento',
        'permissions' => ['electrical', 'water', 'hvac'],
        'redirect' => 'dashboard?section=maintenance'
    ],
    'resident' => [
        'name' => 'Residente',
        'permissions' => ['announcements', 'reservations', 'payments'],
        'redirect' => 'dashboard'
    ]
];


function getRoleConfig($role)
{
    global $roles;
    return isset($roles[$role]) ? $roles[$role] : null;
}


function hasPermission($userRole, $permission)
{
    $roleConfig = getRoleConfig($userRole);
    if (!$roleConfig) return false;

    return in_array($permission, $roleConfig['permissions']) ||
        in_array('all', $roleConfig['permissions']);
}


$messages = [
    'login_success' => 'Inicio de sesión exitoso',
    'login_failed' => 'Credenciales incorrectas',
    'captcha_failed' => 'Respuesta del CAPTCHA incorrecta',
    'session_expired' => 'Su sesión ha expirado',
    'access_denied' => 'No tiene permisos para acceder a esta sección',
    'logout_success' => 'Sesión cerrada correctamente'
];


function getMessage($key)
{
    global $messages;
    return isset($messages[$key]) ? $messages[$key] : 'Mensaje no encontrado';
}


$validations = [
    'email' => [
        'required' => true,
        'format' => 'email',
        'max_length' => 100
    ],
    'password' => [
        'required' => true,
        'min_length' => 3,
        'max_length' => 50
    ],
    'captcha' => [
        'required' => true,
        'type' => 'numeric'
    ]
];


function logMessage($level, $message)
{
    if (!LOG_ENABLED) return;

    $logFile = ROOT_PATH . '/logs/' . date('Y-m-d') . '.log';
    $logDir = dirname($logFile);


    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [$level] $message" . PHP_EOL;

    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}


function generateCSRFToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}


function validateCSRFToken($token)
{
    return isset($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token);
}

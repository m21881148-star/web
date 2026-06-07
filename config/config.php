<?php
require_once __DIR__ . '/database.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_name('clinicdesk_session');
    session_start();
}

$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$basePath = rtrim($basePath, '/') . '/';

define('BASE_URL', $basePath);
define('ITEMS_PER_PAGE', 10);           // ← مفقود
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
define('PRESCRIPTION_UPLOAD_DIR', UPLOAD_DIR . 'prescriptions/');
define('MAX_PRESCRIPTION_SIZE', 3 * 1024 * 1024);
define('DEV_MODE', false); // Set to true only during local development // للتطوير
define('APP_NAME', 'ClinicDesk');

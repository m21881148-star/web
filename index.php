<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';
require_once __DIR__ . '/core/helpers.php';

// Autoload Models & Controllers
spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

function seedDefaultAccounts(): void
{
    $db = Database::getInstance();
    $userModel = new UserModel();
    $specializationModel = new SpecializationModel();

    $adminHash   = password_hash('admin123', PASSWORD_DEFAULT);
    $doctorHash  = password_hash('doctor123', PASSWORD_DEFAULT);
    $patientHash = password_hash('patient123', PASSWORD_DEFAULT);

    // 1. Admin Account
    if (!$userModel->findByEmail('admin@clinic.local')) {
        $userModel->create('Admin', $adminHash, 'admin@clinic.local', 'admin');
    } else {
        $db->query(
            'UPDATE users SET password=?, role="admin", is_active=1, name="Admin" WHERE email=?',
            'ss',
            [$adminHash, 'admin@clinic.local']
        );
    }

    // 2. Doctor Account
    if (!$userModel->findByEmail('doctor@clinic.local')) {
        $userModel->create('Dr. Smith', $doctorHash, 'doctor@clinic.local', 'doctor');
    } else {
        $db->query(
            'UPDATE users SET password=?, role="doctor", is_active=1, name="Dr. Smith" WHERE email=?',
            'ss',
            [$doctorHash, 'doctor@clinic.local']
        );
    }

    // 3. Patient Account
    if (!$userModel->findByEmail('patient@clinic.local')) {
        $userModel->create('Patient One', $patientHash, 'patient@clinic.local', 'patient');
    } else {
        $db->query(
            'UPDATE users SET password=?, role="patient", is_active=1, name="Patient One" WHERE email=?',
            'ss',
            [$patientHash, 'patient@clinic.local']
        );
    }

    // Ensure specialization exists
    $generalPractice = $db->fetchOne(
        'SELECT id FROM specializations WHERE name = ?',
        's',
        ['General Practice']
    );

    $specializationId = $generalPractice ? (int)$generalPractice['id'] : null;

    if (!$specializationId) {
        $specializationId = $specializationModel->create('General Practice');
    }

    // Create doctor record if not exists
    $doctorUser = $userModel->findByEmail('doctor@clinic.local');

    if ($doctorUser) {
        $doctorUserId = (int)$doctorUser['id'];

        $exists = $db->fetchOne(
            'SELECT id FROM doctors WHERE user_id = ?',
            'i',
            [$doctorUserId]
        );

        if (!$exists && $specializationId > 0) {
            $db->query(
                'INSERT INTO doctors (user_id, specialization_id, consultation_fee, available_days) 
                 VALUES (?, ?, 50.00, "Sun,Mon,Tue,Wed,Thu")',
                'ii',
                [$doctorUserId, $specializationId]
            );
        }
    }
}

// ✅ تشغيل seed مرة واحدة فقط
if (!file_exists(__DIR__ . '/.seeded')) {
    seedDefaultAccounts();
    file_put_contents(__DIR__ . '/.seeded', 'done');
}

// ====================== ROUTING ======================
$page   = $_GET['page']   ?? (method_exists('Auth', 'isLoggedIn') && Auth::isLoggedIn() ? 'dashboard' : 'auth');
$action = $_GET['action'] ?? 'index';

$page = trim((string)$page, '/');
$parts = explode('/', $page);

$controllerKey = $parts[0] ?? 'auth';
$controllerName = ucfirst($controllerKey) . 'Controller';
$methodName = $action;

// Handle legacy dashboard routes
if (isset($parts[1]) && $parts[1] === 'dashboard') {
    $controllerName = 'DashboardController';
    $methodName = 'index';
}

// CSRF Protection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
}

// Authentication Gate
$isAuthArea = ($controllerKey === 'auth');
if (!$isAuthArea) {
    Auth::requireLogin();
}

// Load and execute controller
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(404);
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

$controller = new $controllerName();

if (!method_exists($controller, $methodName)) {
    http_response_code(404);
    require_once __DIR__ . '/views/errors/404.php';
    exit;
}

$controller->$methodName();
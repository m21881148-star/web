<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();

$rows = $db->fetchAll(
    'SELECT id, name, email, role, is_active, created_at FROM users ORDER BY id ASC'
);

header('Content-Type: text/plain; charset=utf-8');

echo 'users count: ' . count($rows) . PHP_EOL;

foreach ($rows as $r) {
    echo sprintf(
        "- id=%d name=%s email=%s role=%s is_active=%s created_at=%s",
        (int)($r['id'] ?? 0),
        (string)($r['name'] ?? ''),
        (string)($r['email'] ?? ''),
        (string)($r['role'] ?? ''),
        (string)($r['is_active'] ?? ''),
        (string)($r['created_at'] ?? '')
    ) . PHP_EOL;
}


echo PHP_EOL;
echo 'If login still fails, the existing password hashes in DB do not match admin123/doctor123/patient123 or the users are not active.' . PHP_EOL;



<?php

declare(strict_types=1);

final class CSRF
{
    public static function generateToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }

    public static function validateToken(string $token): void
    {
        $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
        if ($sessionToken === '' || !hash_equals($sessionToken, $token)) {
            http_response_code(403);
            die('CSRF validation failed');
        }
    }

    // Call on every POST
    public static function check(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return;
        }
        $token = (string)($_POST['csrf_token'] ?? '');
        self::validateToken($token);
    }
}


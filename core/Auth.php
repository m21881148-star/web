<?php

declare(strict_types=1);

final class Auth
{
    /**
     * Login with user array (as per spec)
     */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)($user['id'] ?? 0),
            'name' => (string)($user['name'] ?? ''),
            'role' => (string)($user['role'] ?? 'patient'),
            'email' => (string)($user['email'] ?? ''),
        ];
    }

    /**
     * Logout and destroy session
     */
    public static function logout(): void
    {
        session_unset();
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)($params['secure'] ?? false), (bool)($params['httponly'] ?? true));
        }
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php?page=auth&action=login');
        exit;
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    /**
     * Backward compatibility - isLoggedIn is alias for check()
     */
    public static function isLoggedIn(): bool
    {
        return self::check();
    }

    /**
     * Get current user data
     */
    public static function currentUser(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    /**
     * Get current user role
     */
    public static function role(): string
    {
        return (string)(self::currentUser()['role'] ?? '');
    }

    /**
     * Require login - redirects to login if not authenticated
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . 'index.php?page=auth&action=login');
            exit;
        }
    }

    /**
     * Require specific role(s) - redirects to 403 if unauthorized
     */
    public static function requireRole(...$roles): void
    {
        self::requireLogin();
        $userRole = self::role();
        
        if (!in_array($userRole, $roles, true)) {
            http_response_code(403);
            include __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}


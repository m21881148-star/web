<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';

final class AuthController
{
    public function index(): void
    {
        $this->loginForm();
    }

    public function loginForm(): void
    {
        if (Auth::isLoggedIn()) {
            $this->redirectByRole();
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        CSRF::check();

        $email = (string)($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (
            $user &&
            (int)($user['is_active'] ?? 0) === 1 &&
            password_verify($password, (string)$user['password'])
        ) {
            // Pass full user array to Auth::login()
            Auth::login($user);
            $this->redirectByRole();
            return;
        }

        // Debug: تساعد في معرفة سبب فشل الدخول (هل المستخدم موجود؟ هل is_active=1؟ هل password hash غير متطابق؟)
        if (defined('DEV_MODE') && DEV_MODE === true) {
            $dbRow = $user;
            $error = 'Invalid credentials';
            if ($dbRow) {
                $debugInfo = [
                    'email' => (string)($dbRow['email'] ?? ''),
                    'name' => (string)($dbRow['name'] ?? ''),
                    'role' => (string)($dbRow['role'] ?? ''),
                    'is_active' => (int)($dbRow['is_active'] ?? 0),
                    'pw_len' => isset($dbRow['password']) ? strlen((string)$dbRow['password']) : null,
                ];
                // يطبع debug داخل الصفحة.
                $GLOBALS['__AUTH_DEBUG__'] = $debugInfo;
            } else {
                $GLOBALS['__AUTH_DEBUG__'] = ['user_found' => false];
            }
        } else {
            $error = 'Invalid credentials';
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?page=dashboard&action=index');
            exit;
        }

        Auth::logout();
    }

    private function redirectByRole(): void
    {
        header('Location: ' . BASE_URL . 'index.php?page=dashboard');
        exit;
    }
}

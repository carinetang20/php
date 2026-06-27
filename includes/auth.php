<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('requireLogin')) {
    function requireLogin(string $redirect = '../auth/login.php'): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . $redirect);
            exit();
        }
    }
}

if (!function_exists('requireAdmin')) {
    function requireAdmin(string $redirect = '../auth/login.php'): void
    {
        requireLogin($redirect);

        if (($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: ' . $redirect);
            exit();
        }
    }
}

if (!function_exists('csrfToken')) {
    function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verifyCsrf')) {
    function verifyCsrf(?string $token): bool
    {
        if (!isset($_SESSION['csrf_token']) || $token === null) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

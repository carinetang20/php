<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('syncSessionUser')) {
    /** Keep session data aligned with the database; return false if the account no longer exists. */
    function syncSessionUser(mysqli $conn): bool
    {
        if (empty($_SESSION['user_id'])) {
            return false;
        }

        $userId = (int) $_SESSION['user_id'];
        $stmt   = $conn->prepare('
            SELECT id, role, firstName, lastName, email
            FROM users
            WHERE id = ?
            LIMIT 1
        ');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user) {
            $_SESSION = [];

            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }

            return false;
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role']    = (string) ($user['role'] ?? 'user');
        $_SESSION['name']    = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
        $_SESSION['email']   = (string) ($user['email'] ?? '');

        return true;
    }
}

if (!function_exists('requireLogin')) {
    function requireLogin(string $redirect = '../auth/login.php'): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . $redirect);
            exit();
        }

        global $conn;

        if (!($conn instanceof mysqli) || !syncSessionUser($conn)) {
            header('Location: ' . $redirect . '?msg=session_expired');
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

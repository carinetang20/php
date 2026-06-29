<?php
session_start();
include '../db.php';
require_once '../includes/password_reset.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forgot_password.php');
    exit();
}

$viaSession = isset($_POST['via_session']) && $_POST['via_session'] === '1';
$token      = trim($_POST['token'] ?? '');
$password   = $_POST['password'] ?? '';
$confirm    = $_POST['confirm_password'] ?? '';

if ($password === '' || $confirm === '') {
    if ($viaSession) {
        header('Location: reset_password.php?error=empty');
    } else {
        header('Location: reset_password.php?token=' . urlencode($token) . '&error=empty');
    }
    exit();
}

if (strlen($password) < 6) {
    if ($viaSession) {
        header('Location: reset_password.php?error=short');
    } else {
        header('Location: reset_password.php?token=' . urlencode($token) . '&error=short');
    }
    exit();
}

if ($password !== $confirm) {
    if ($viaSession) {
        header('Location: reset_password.php?error=mismatch');
    } else {
        header('Location: reset_password.php?token=' . urlencode($token) . '&error=mismatch');
    }
    exit();
}

$result = $viaSession
    ? completePasswordResetForSession($conn, $password, $confirm)
    : completePasswordReset($conn, $token, $password, $confirm);

if (!$result['ok']) {
    $errorKey = str_contains($result['message'], 'expired') ? 'expired' : 'failed';

    if ($viaSession) {
        header('Location: verify_reset_code.php');
    } else {
        header('Location: reset_password.php?token=' . urlencode($token) . '&error=' . $errorKey);
    }
    exit();
}

header('Location: login.php?reset=success');
exit();

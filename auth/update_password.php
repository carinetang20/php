<?php
session_start();
include '../db.php';
require_once '../includes/password_reset.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forgot_password.php');
    exit();
}

$token   = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if ($token === '' || $password === '' || $confirm === '') {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=empty');
    exit();
}

if (strlen($password) < 6) {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=short');
    exit();
}

if ($password !== $confirm) {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=mismatch');
    exit();
}

$result = completePasswordReset($conn, $token, $password, $confirm);

if (!$result['ok']) {
    $errorKey = str_contains($result['message'], 'expired') ? 'expired' : 'failed';
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=' . $errorKey);
    exit();
}

header('Location: login.php?reset=success');
exit();

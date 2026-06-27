<?php
session_start();
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forgot_password.php');
    exit();
}

$token = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($token === '' || $password === '' || $confirm === '') {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=empty');
    exit();
}

if ($password !== $confirm) {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=mismatch');
    exit();
}

$stmt = $conn->prepare('SELECT email FROM password_resets WHERE token=? AND expires_at > NOW()');
$stmt->bind_param('s', $token);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header('Location: forgot_password.php?error=expired');
    exit();
}

$email = $row['email'];
$newPassword = password_hash($password, PASSWORD_DEFAULT);

$update = $conn->prepare('UPDATE users SET password=? WHERE email=?');
$update->bind_param('ss', $newPassword, $email);
$update->execute();

$delete = $conn->prepare('DELETE FROM password_resets WHERE email=?');
$delete->bind_param('s', $email);
$delete->execute();

header('Location: login.php?reset=success');
exit();

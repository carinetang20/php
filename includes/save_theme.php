<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$raw     = trim($_POST['value'] ?? 'dark');

if ($raw === 'light-theme') {
    $value = 'light';
} elseif ($raw === 'dark-theme') {
    $value = 'dark';
} elseif (in_array($raw, ['light', 'dark'], true)) {
    $value = $raw;
} else {
    $value = 'dark';
}

$stmt = $conn->prepare("
    INSERT INTO user_settings (user_id, setting_group, setting_key, setting_value)
    VALUES (?, 'appearance', 'theme', ?)
    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
");

$stmt->bind_param('is', $user_id, $value);
$stmt->execute();

echo 'ok';

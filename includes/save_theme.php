<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];
$value = $_POST['value'] ?? 'dark';

$stmt = $conn->prepare("
    INSERT INTO user_settings (user_id, setting_group, setting_key, setting_value)
    VALUES (?, 'appearance', 'theme', ?)
    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
");

$stmt->bind_param("is", $user_id, $value);
$stmt->execute();

echo "ok";
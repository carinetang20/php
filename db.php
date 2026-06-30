<?php

require_once __DIR__ . '/includes/config.php';

$conn = null;

try {
    $conn = new mysqli('localhost', 'root', '', 'communityconnect');
    if ($conn instanceof mysqli) {
        require_once __DIR__ . '/includes/db_migrate.php';
        runDbMigrations($conn);

        if (
            session_status() === PHP_SESSION_ACTIVE
            && !empty($_SESSION['user_id'])
            && ($_SESSION['role'] ?? 'user') === 'user'
        ) {
            require_once __DIR__ . '/includes/request_notifications.php';
            bootstrapUserRequestNotifications($conn, (int) $_SESSION['user_id']);
        }
    }
} catch (mysqli_sql_exception) {
    $conn = null;
    echo 'Could not connect !';
}
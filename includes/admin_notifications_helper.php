<?php

declare(strict_types=1);

function systemNotificationEnabled(mysqli $conn, string $key): bool
{
    $group = 'notifications';
    $stmt  = $conn->prepare('
        SELECT setting_value FROM system_settings
        WHERE setting_group = ? AND setting_key = ?
        LIMIT 1
    ');
    $stmt->bind_param('ss', $group, $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return true;
    }

    return ($row['setting_value'] ?? '1') === '1';
}

function createAdminNotification(
    mysqli $conn,
    string $title,
    string $message,
    string $type = 'info'
): void {
    $allowed = ['info', 'success', 'warning', 'danger'];
    if (!in_array($type, $allowed, true)) {
        $type = 'info';
    }

    $stmt = $conn->prepare('
        INSERT INTO admin_notifications (title, message, type, is_read)
        VALUES (?, ?, ?, 0)
    ');
    $stmt->bind_param('sss', $title, $message, $type);
    $stmt->execute();
}

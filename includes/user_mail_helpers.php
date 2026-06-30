<?php

declare(strict_types=1);

/**
 * Resolve where outbound system emails should be delivered for a user.
 * Admin mail uses system_settings.admin_email when configured; otherwise the login email.
 */

function getSystemNotificationEmail(mysqli $conn): string
{
    $group = 'general';
    $key   = 'admin_email';

    $stmt = $conn->prepare('
        SELECT setting_value
        FROM system_settings
        WHERE setting_group = ?
        AND setting_key = ?
        LIMIT 1
    ');
    $stmt->bind_param('ss', $group, $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return strtolower(trim((string) ($row['setting_value'] ?? '')));
}

/**
 * Email used for login and display on the account profile.
 */
function getUserLoginEmail(mysqli $conn, int $userId): string
{
    $stmt = $conn->prepare('SELECT email FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return strtolower(trim((string) ($row['email'] ?? '')));
}

/**
 * Email used to deliver verification codes, resets, and other outbound mail.
 */
function resolveUserOutboundEmail(mysqli $conn, int $userId, ?array $user = null): string
{
    if ($user === null) {
        $stmt = $conn->prepare('SELECT id, email, role FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc() ?: [];
    }

    $loginEmail = strtolower(trim((string) ($user['email'] ?? '')));

    if (($user['role'] ?? '') === 'admin') {
        $notificationEmail = getSystemNotificationEmail($conn);

        if ($notificationEmail !== '' && filter_var($notificationEmail, FILTER_VALIDATE_EMAIL)) {
            return $notificationEmail;
        }
    }

    return $loginEmail;
}

<?php

declare(strict_types=1);

/**
 * Validate and update a user's password.
 *
 * @return array{ok: bool, message: string}
 */
function processPasswordChange(mysqli $conn, int $userId, string $currentPassword, string $newPassword, string $confirmPassword): array
{
    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        return ['ok' => false, 'message' => 'All password fields are required.'];
    }

    if (strlen($newPassword) < 6) {
        return ['ok' => false, 'message' => 'New password must be at least 6 characters.'];
    }

    if ($newPassword !== $confirmPassword) {
        return ['ok' => false, 'message' => 'New passwords do not match.'];
    }

    $stmt = $conn->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['ok' => false, 'message' => 'Current password is incorrect.'];
    }

    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
    $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
    $update->bind_param('si', $hashed, $userId);

    if (!$update->execute()) {
        return ['ok' => false, 'message' => 'Update failed. Please try again.'];
    }

    return ['ok' => true, 'message' => 'Password updated successfully!'];
}

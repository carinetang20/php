<?php

declare(strict_types=1);

/**
 * Build a display name from session and database values.
 */
function resolveProfileName(array $session, array $user, string $fallback = 'User'): string
{
    $name = trim($session['name'] ?? (($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? '')));

    return $name !== '' ? $name : $fallback;
}

/**
 * Build initials from a display name.
 */
function profileInitials(string $name, string $fallback = 'U'): string
{
    $parts = preg_split('/\s+/', trim($name));

    return strtoupper(substr($parts[0] ?? $fallback, 0, 1) . substr($parts[1] ?? '', 0, 1));
}

/**
 * Resolve avatar source for a user (user_avatars table, then legacy profile_picture).
 *
 * @return array{src: string, has_avatar: bool}
 */
function resolveUserAvatar(mysqli $conn, int $userId, array $user = [], string $uploadPrefix = '../uploads/'): array
{
    $avatarStmt = $conn->prepare('SELECT avatar FROM user_avatars WHERE user_id = ? LIMIT 1');
    $avatarStmt->bind_param('i', $userId);
    $avatarStmt->execute();
    $avatarRow = $avatarStmt->get_result()->fetch_assoc();
    $avatarSrc = trim((string) ($avatarRow['avatar'] ?? ''));

    if ($avatarSrc === '') {
        $oldPic = $user['profile_picture'] ?? '';
        if (is_string($oldPic) && str_starts_with($oldPic, 'data:')) {
            $avatarSrc = $oldPic;
        } elseif ($oldPic !== '') {
            $avatarSrc = $uploadPrefix . ltrim((string) $oldPic, '/');
        }
    }

    return [
        'src'         => $avatarSrc,
        'has_avatar'  => $avatarSrc !== '',
    ];
}

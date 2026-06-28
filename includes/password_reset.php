<?php

declare(strict_types=1);

/**
 * Password reset helpers — token storage, email, and completion.
 */

function ensurePasswordResetsTable(mysqli $conn): void
{
    $conn->query("
        CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_password_resets_token (token),
            INDEX idx_password_resets_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    migratePasswordResetsTable($conn);
}

function migratePasswordResetsTable(mysqli $conn): void
{
    $tableCheck = $conn->query("SHOW TABLES LIKE 'password_resets'");

    if (!$tableCheck || $tableCheck->num_rows === 0) {
        return;
    }

    $columnResult = $conn->query("SHOW COLUMNS FROM password_resets WHERE Field = 'id'");
    $idColumn     = $columnResult ? $columnResult->fetch_assoc() : null;

    if ($idColumn && stripos((string) ($idColumn['Extra'] ?? ''), 'auto_increment') === false) {
        $conn->query('DELETE FROM password_resets');
        $conn->query('ALTER TABLE password_resets MODIFY id INT NOT NULL AUTO_INCREMENT PRIMARY KEY');
    }

    $tokenResult = $conn->query("SHOW COLUMNS FROM password_resets WHERE Field = 'token'");
    $tokenColumn = $tokenResult ? $tokenResult->fetch_assoc() : null;

    if ($tokenColumn && (int) ($tokenColumn['Character_maximum_length'] ?? 0) > 64) {
        $conn->query('DELETE FROM password_resets');
        $conn->query('ALTER TABLE password_resets MODIFY token VARCHAR(64) NOT NULL');
    }
}

function hashResetToken(string $token): string
{
    return hash('sha256', $token);
}

function findUserByEmail(mysqli $conn, string $email): ?array
{
    $stmt = $conn->prepare('SELECT id, email, firstName FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    return $user ?: null;
}

function buildPasswordResetLink(string $token): string
{
    return rtrim(BASE_URL, '/') . '/auth/reset_password.php?token=' . urlencode($token);
}

function sendPasswordResetEmail(string $email, string $firstName, string $resetLink): bool
{
    $displayName = trim($firstName) !== '' ? trim($firstName) : 'there';

    $subject = 'Community Connect — Password Reset';

    $message = "Hello {$displayName},\r\n\r\n"
        . "We received a request to reset your Community Connect password.\r\n\r\n"
        . "Reset your password using this link (valid for 1 hour):\r\n"
        . "{$resetLink}\r\n\r\n"
        . "If you did not request this, you can ignore this email.\r\n\r\n"
        . "— Community Connect\r\n";

    $headers = implode("\r\n", [
        'From: Community Connect <noreply@communityconnect.local>',
        'Reply-To: noreply@communityconnect.local',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ]);

    return @mail($email, $subject, $message, $headers);
}

function shouldShowDevResetLink(): bool
{
    if (defined('PASSWORD_RESET_DEV_FALLBACK') && PASSWORD_RESET_DEV_FALLBACK) {
        return true;
    }

    $baseUrl = defined('BASE_URL') ? BASE_URL : '';

    return str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1');
}

/**
 * @return array{ok: bool, message: string, dev_link?: string}
 */
function requestPasswordReset(mysqli $conn, string $email): array
{
    ensurePasswordResetsTable($conn);

    $email = strtolower(trim($email));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'Please enter a valid email address.'];
    }

    $user = findUserByEmail($conn, $email);

    if (!$user) {
        return [
            'ok' => true,
            'message' => 'If that email is registered, a reset link has been sent.',
        ];
    }

    $plainToken = bin2hex(random_bytes(32));
    $tokenHash  = hashResetToken($plainToken);
    $expiresAt  = date('Y-m-d H:i:s', strtotime('+1 hour'));
    $resetLink  = buildPasswordResetLink($plainToken);

    $delete = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
    $delete->bind_param('s', $email);
    $delete->execute();

    $insert = $conn->prepare('
        INSERT INTO password_resets (email, token, expires_at)
        VALUES (?, ?, ?)
    ');
    $insert->bind_param('sss', $email, $tokenHash, $expiresAt);

    if (!$insert->execute()) {
        return ['ok' => false, 'message' => 'Could not create reset request. Please try again.'];
    }

    $firstName = (string) ($user['firstName'] ?? '');
    $mailSent  = sendPasswordResetEmail($email, $firstName, $resetLink);

    $response = [
        'ok'      => true,
        'message' => 'If that email is registered, a reset link has been sent.',
    ];

    if (!$mailSent && shouldShowDevResetLink()) {
        $response['dev_link'] = $resetLink;
        $response['message'] = 'Reset link created. Email is not configured on this server — use the link below.';
    }

    return $response;
}

function findValidResetEmail(mysqli $conn, string $plainToken): ?string
{
    ensurePasswordResetsTable($conn);

    $plainToken = trim($plainToken);

    if ($plainToken === '') {
        return null;
    }

    $tokenHash = hashResetToken($plainToken);

    $stmt = $conn->prepare('
        SELECT email
        FROM password_resets
        WHERE token = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('s', $tokenHash);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    return $row['email'] ?? null;
}

/**
 * @return array{ok: bool, message: string}
 */
function completePasswordReset(mysqli $conn, string $plainToken, string $password, string $confirmPassword): array
{
    if (strlen($password) < 6) {
        return ['ok' => false, 'message' => 'Password must be at least 6 characters.'];
    }

    if ($password !== $confirmPassword) {
        return ['ok' => false, 'message' => 'Passwords do not match.'];
    }

    $email = findValidResetEmail($conn, $plainToken);

    if ($email === null) {
        return ['ok' => false, 'message' => 'Invalid or expired reset link.'];
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $update = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
    $update->bind_param('ss', $hashed, $email);

    if (!$update->execute() || $update->affected_rows === 0) {
        return ['ok' => false, 'message' => 'Could not update password. Please try again.'];
    }

    $delete = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
    $delete->bind_param('s', $email);
    $delete->execute();

    return ['ok' => true, 'message' => 'Password updated successfully.'];
}

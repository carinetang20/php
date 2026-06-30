<?php

declare(strict_types=1);

require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/user_mail_helpers.php';

/**
 * Password reset helpers — token storage, email, verification code, and completion.
 */

function ensurePasswordResetsTable(mysqli $conn): void
{
    $conn->query("
        CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL,
            token VARCHAR(64) NOT NULL,
            verification_code VARCHAR(64) DEFAULT NULL,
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

    $codeResult = $conn->query("SHOW COLUMNS FROM password_resets WHERE Field = 'verification_code'");
    if (!$codeResult || $codeResult->num_rows === 0) {
        $conn->query('ALTER TABLE password_resets ADD COLUMN verification_code VARCHAR(64) DEFAULT NULL AFTER token');
    }
}

function hashResetToken(string $token): string
{
    return hash('sha256', $token);
}

function hashVerificationCode(string $code): string
{
    return hash('sha256', $code);
}

function generateVerificationCode(): string
{
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

function findUserByEmail(mysqli $conn, string $email): ?array
{
    $stmt = $conn->prepare('SELECT id, email, firstName FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    return $user ?: null;
}

function buildPasswordResetLink(string $token): string
{
    return rtrim(BASE_URL, '/') . '/auth/reset_password.php?token=' . urlencode($token);
}

function buildVerifyCodeLink(): string
{
    return rtrim(BASE_URL, '/') . '/auth/verify_reset_code.php';
}

function buildPasswordResetEmailHtml(string $displayName, string $resetLink, string $verificationCode, string $verifyCodeLink): string
{
    $safeName = htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8');
    $safeLink = htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8');
    $safeCode = htmlspecialchars($verificationCode, ENT_QUOTES, 'UTF-8');
    $safeVerifyLink = htmlspecialchars($verifyCodeLink, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>
<body style="margin:0;padding:0;background:#ecfdf5;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#ecfdf5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 12px 30px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#22c55e,#14b8a6);padding:28px 32px;color:#ffffff;">
                            <h1 style="margin:0;font-size:24px;">Community Connect</h1>
                            <p style="margin:8px 0 0;font-size:14px;opacity:0.95;">Password reset request</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;">Hello {$safeName},</p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#334155;">
                                We received a request to reset your password. Use the button below or enter the verification code on the reset page.
                                This link and code expire in <strong>1 hour</strong>.
                            </p>
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 0 24px;">
                                <tr>
                                    <td style="border-radius:10px;background:#22c55e;">
                                        <a href="{$safeLink}" style="display:inline-block;padding:14px 24px;color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:18px 20px;margin-bottom:24px;text-align:center;">
                                <p style="margin:0 0 8px;font-size:13px;color:#166534;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Verification code</p>
                                <p style="margin:0;font-size:32px;font-weight:800;letter-spacing:0.25em;color:#15803d;">{$safeCode}</p>
                            </div>
                            <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#475569;">
                                Prefer to enter the code manually? Visit
                                <a href="{$safeVerifyLink}" style="color:#16a34a;">{$safeVerifyLink}</a>
                            </p>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                If you did not request a password reset, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
}

function buildPasswordResetEmailText(string $displayName, string $resetLink, string $verificationCode, string $verifyCodeLink): string
{
    return "Hello {$displayName},\r\n\r\n"
        . "We received a request to reset your Community Connect password.\r\n\r\n"
        . "Reset link (valid for 1 hour):\r\n"
        . "{$resetLink}\r\n\r\n"
        . "Verification code (valid for 1 hour):\r\n"
        . "{$verificationCode}\r\n\r\n"
        . "Enter your code here:\r\n"
        . "{$verifyCodeLink}\r\n\r\n"
        . "If you did not request this, you can ignore this email.\r\n\r\n"
        . "— Community Connect\r\n";
}

function sendPasswordResetEmail(
    string $email,
    string $firstName,
    string $resetLink,
    string $verificationCode
): bool {
    $displayName    = trim($firstName) !== '' ? trim($firstName) : 'there';
    $verifyCodeLink = buildVerifyCodeLink();
    $subject        = 'Community Connect — Password Reset';
    $htmlBody       = buildPasswordResetEmailHtml($displayName, $resetLink, $verificationCode, $verifyCodeLink);
    $textBody       = buildPasswordResetEmailText($displayName, $resetLink, $verificationCode, $verifyCodeLink);

    return sendMailMessage($email, $displayName, $subject, $htmlBody, $textBody);
}

function insertPasswordReset(
    mysqli $conn,
    string $email,
    string $tokenHash,
    string $codeHash
): bool {
    $delete = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
    $delete->bind_param('s', $email);
    $delete->execute();

    $insert = $conn->prepare('
        INSERT INTO password_resets (email, token, verification_code, expires_at)
        VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))
    ');
    $insert->bind_param('sss', $email, $tokenHash, $codeHash);

    return (bool) $insert->execute();
}

/**
 * @return array{ok: bool, message: string, email?: string}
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
            'ok' => false,
            'message' => 'No account found with that email address.',
        ];
    }

    $email = strtolower((string) ($user['email'] ?? $email));
    $userId = (int) ($user['id'] ?? 0);
    $deliveryEmail = $userId > 0
        ? resolveUserOutboundEmail($conn, $userId, $user)
        : $email;

    if ($deliveryEmail === '' || !filter_var($deliveryEmail, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'No valid delivery email is configured for this account.'];
    }

    $plainToken       = bin2hex(random_bytes(32));
    $tokenHash        = hashResetToken($plainToken);
    $verificationCode = generateVerificationCode();
    $codeHash         = hashVerificationCode($verificationCode);
    $resetLink        = buildPasswordResetLink($plainToken);

    if (!insertPasswordReset($conn, $email, $tokenHash, $codeHash)) {
        return ['ok' => false, 'message' => 'Could not create reset request. Please try again.'];
    }

    $firstName = (string) ($user['firstName'] ?? '');
    $mailSent  = sendPasswordResetEmail($deliveryEmail, $firstName, $resetLink, $verificationCode);

    if (!$mailSent) {
        return [
            'ok'      => false,
            'message' => 'Could not send the reset email. Please try again later.',
        ];
    }

    $message = 'A reset email has been sent. Check your inbox for the verification code.';

    if (wasLastMailDevLogged()) {
        $message = 'Reset code saved for local development. Open '
            . getDevMailLogRelativePath()
            . ' to read the 6-digit code.';
    }

    return [
        'ok'      => true,
        'message' => $message,
        'email'   => $deliveryEmail,
    ];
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
function verifyPasswordResetCode(mysqli $conn, string $email, string $code): array
{
    ensurePasswordResetsTable($conn);

    $email = strtolower(trim($email));
    $code  = trim($code);

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'Please enter a valid email address.'];
    }

    if (!preg_match('/^\d{6}$/', $code)) {
        return ['ok' => false, 'message' => 'Please enter the 6-digit verification code from your email.'];
    }

    $codeHash = hashVerificationCode($code);

    $stmt = $conn->prepare('
        SELECT email
        FROM password_resets
        WHERE email = ? AND verification_code = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('ss', $email, $codeHash);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return ['ok' => false, 'message' => 'Invalid or expired verification code.'];
    }

    $_SESSION['password_reset_email'] = $email;
    $_SESSION['password_reset_verified_at'] = time();
    unset($_SESSION['password_reset_pending_email']);

    return ['ok' => true, 'message' => 'Verification successful. You can now set a new password.'];
}

function getSessionPasswordResetEmail(): ?string
{
    $email = $_SESSION['password_reset_email'] ?? null;
    $verifiedAt = (int) ($_SESSION['password_reset_verified_at'] ?? 0);

    if (!is_string($email) || $email === '' || $verifiedAt <= 0) {
        return null;
    }

    if (time() - $verifiedAt > 3600) {
        unset($_SESSION['password_reset_email'], $_SESSION['password_reset_verified_at']);

        return null;
    }

    return $email;
}

function clearPasswordResetSession(): void
{
    unset($_SESSION['password_reset_email'], $_SESSION['password_reset_verified_at']);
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

    return finalizePasswordReset($conn, $email, $password);
}

/**
 * @return array{ok: bool, message: string}
 */
function completePasswordResetForSession(mysqli $conn, string $password, string $confirmPassword): array
{
    if (strlen($password) < 6) {
        return ['ok' => false, 'message' => 'Password must be at least 6 characters.'];
    }

    if ($password !== $confirmPassword) {
        return ['ok' => false, 'message' => 'Passwords do not match.'];
    }

    $email = getSessionPasswordResetEmail();

    if ($email === null) {
        return ['ok' => false, 'message' => 'Your verification session expired. Please request a new code.'];
    }

    ensurePasswordResetsTable($conn);

    $stmt = $conn->prepare('
        SELECT email
        FROM password_resets
        WHERE email = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        clearPasswordResetSession();

        return ['ok' => false, 'message' => 'Invalid or expired verification code.'];
    }

    return finalizePasswordReset($conn, $email, $password);
}

/**
 * @return array{ok: bool, message: string}
 */
function finalizePasswordReset(mysqli $conn, string $email, string $password): array
{
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $update = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
    $update->bind_param('ss', $hashed, $email);

    if (!$update->execute() || $update->affected_rows === 0) {
        return ['ok' => false, 'message' => 'Could not update password. Please try again.'];
    }

    $delete = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
    $delete->bind_param('s', $email);
    $delete->execute();

    clearPasswordResetSession();

    return ['ok' => true, 'message' => 'Password updated successfully.'];
}

function isValidSessionPasswordReset(mysqli $conn): bool
{
    $email = getSessionPasswordResetEmail();

    if ($email === null) {
        return false;
    }

    ensurePasswordResetsTable($conn);

    $stmt = $conn->prepare('
        SELECT email
        FROM password_resets
        WHERE email = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return $row !== null;
}

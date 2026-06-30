<?php

declare(strict_types=1);

require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/password_reset.php';
require_once __DIR__ . '/user_mail_helpers.php';

/**
 * Email verification codes for logged-in password changes.
 */

function ensureChangePasswordVerificationSchema(mysqli $conn): void
{
    $conn->query("
        CREATE TABLE IF NOT EXISTS password_change_verifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            email VARCHAR(255) NOT NULL,
            verification_code VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uk_password_change_verifications_user (user_id),
            INDEX idx_password_change_verifications_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");
}

function maskEmailAddress(string $email): string
{
    $email = trim($email);

    if ($email === '' || !str_contains($email, '@')) {
        return $email;
    }

    [$local, $domain] = explode('@', $email, 2);
    $localLength      = strlen($local);

    if ($localLength <= 2) {
        $maskedLocal = substr($local, 0, 1) . '*';
    } else {
        $maskedLocal = substr($local, 0, 2) . str_repeat('*', max(1, $localLength - 3)) . substr($local, -1);
    }

    return $maskedLocal . '@' . $domain;
}

function buildChangePasswordVerificationEmailHtml(string $displayName, string $verificationCode): string
{
    $safeName = htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8');
    $safeCode = htmlspecialchars($verificationCode, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Change Verification</title>
</head>
<body style="margin:0;padding:0;background:#ecfdf5;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#ecfdf5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 12px 30px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#22c55e,#14b8a6);padding:28px 32px;color:#ffffff;">
                            <h1 style="margin:0;font-size:24px;">Community Connect</h1>
                            <p style="margin:8px 0 0;font-size:14px;opacity:0.95;">Password change verification</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;">Hello {$safeName},</p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#334155;">
                                You requested to change your account password. Enter this verification code on the change password page.
                                The code expires in <strong>1 hour</strong>.
                            </p>
                            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:18px 20px;margin-bottom:24px;text-align:center;">
                                <p style="margin:0 0 8px;font-size:13px;color:#166534;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Verification code</p>
                                <p style="margin:0;font-size:32px;font-weight:800;letter-spacing:0.25em;color:#15803d;">{$safeCode}</p>
                            </div>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                If you did not request this change, please secure your account and ignore this email.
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

function buildChangePasswordVerificationEmailText(string $displayName, string $verificationCode): string
{
    return "Hello {$displayName},\r\n\r\n"
        . "You requested to change your Community Connect password.\r\n\r\n"
        . "Your verification code (valid for 1 hour):\r\n"
        . "{$verificationCode}\r\n\r\n"
        . "If you did not request this, please secure your account.\r\n\r\n"
        . "— Community Connect\r\n";
}

function sendChangePasswordVerificationEmail(
    string $email,
    string $firstName,
    string $verificationCode
): bool {
    $displayName = trim($firstName) !== '' ? trim($firstName) : 'there';
    $subject     = 'Community Connect — Password Change Verification';
    $htmlBody    = buildChangePasswordVerificationEmailHtml($displayName, $verificationCode);
    $textBody    = buildChangePasswordVerificationEmailText($displayName, $verificationCode);

    return sendMailMessage($email, $displayName, $subject, $htmlBody, $textBody);
}

function upsertChangePasswordVerification(mysqli $conn, int $userId, string $email, string $codeHash): bool
{
    $delete = $conn->prepare('DELETE FROM password_change_verifications WHERE user_id = ?');
    $delete->bind_param('i', $userId);
    $delete->execute();

    $insert = $conn->prepare('
        INSERT INTO password_change_verifications (user_id, email, verification_code, expires_at)
        VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))
    ');
    $insert->bind_param('iss', $userId, $email, $codeHash);

    return (bool) $insert->execute();
}

/**
 * @return array{ok: bool, message: string, email?: string}
 */
function sendChangePasswordVerificationCode(mysqli $conn, int $userId): array
{
    ensureChangePasswordVerificationSchema($conn);

    $stmt = $conn->prepare('SELECT id, email, firstName, role FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        return [
            'ok'      => false,
            'message' => 'Account not found. Please log out and sign in again.',
        ];
    }

    $email = resolveUserOutboundEmail($conn, $userId, $user);

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'No valid email address is linked to your account.'];
    }

    $verificationCode = generateVerificationCode();
    $codeHash         = hashVerificationCode($verificationCode);

    if (!upsertChangePasswordVerification($conn, $userId, $email, $codeHash)) {
        return ['ok' => false, 'message' => 'Could not create verification code. Please try again.'];
    }

    $firstName = (string) ($user['firstName'] ?? '');
    $mailSent  = sendChangePasswordVerificationEmail($email, $firstName, $verificationCode);

    if (!$mailSent) {
        return ['ok' => false, 'message' => 'Could not send verification email. Please try again later.'];
    }

    $message = 'A verification code has been sent to ' . maskEmailAddress($email) . '.';

    if (wasLastMailDevLogged()) {
        $message = 'Verification code saved for local development. Open '
            . getDevMailLogRelativePath()
            . ' to read the 6-digit code.';
    }

    return [
        'ok'      => true,
        'message' => $message,
        'email'   => $email,
    ];
}

/**
 * @return array{ok: bool, message: string}
 */
function verifyChangePasswordCode(mysqli $conn, int $userId, string $code): array
{
    ensureChangePasswordVerificationSchema($conn);

    $code = trim($code);

    if (!preg_match('/^\d{6}$/', $code)) {
        return ['ok' => false, 'message' => 'Please enter the 6-digit verification code from your email.'];
    }

    $codeHash = hashVerificationCode($code);

    $stmt = $conn->prepare('
        SELECT user_id
        FROM password_change_verifications
        WHERE user_id = ? AND verification_code = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('is', $userId, $codeHash);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return ['ok' => false, 'message' => 'Invalid or expired verification code. Request a new code.'];
    }

    return ['ok' => true, 'message' => 'Verification code accepted.'];
}

function clearChangePasswordVerification(mysqli $conn, int $userId): void
{
    ensureChangePasswordVerificationSchema($conn);

    $delete = $conn->prepare('DELETE FROM password_change_verifications WHERE user_id = ?');
    $delete->bind_param('i', $userId);
    $delete->execute();
}

function getChangePasswordAccountEmail(mysqli $conn, int $userId): string
{
    return resolveUserOutboundEmail($conn, $userId);
}

function hasActiveChangePasswordVerification(mysqli $conn, int $userId): bool
{
    ensureChangePasswordVerificationSchema($conn);

    $stmt = $conn->prepare('
        SELECT user_id
        FROM password_change_verifications
        WHERE user_id = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('i', $userId);
    $stmt->execute();

    return (bool) $stmt->get_result()->fetch_assoc();
}

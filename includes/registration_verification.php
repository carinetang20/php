<?php

declare(strict_types=1);

require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/password_reset.php';

/**
 * Registration email verification — 6-digit code sent after sign-up.
 */

function ensureRegistrationVerificationSchema(mysqli $conn): void
{
    $verifiedCol = $conn->query("SHOW COLUMNS FROM users WHERE Field = 'email_verified'");
    if (!$verifiedCol || $verifiedCol->num_rows === 0) {
        $conn->query('ALTER TABLE users ADD COLUMN email_verified TINYINT(1) NOT NULL DEFAULT 0 AFTER email');
    }

    $conn->query("
        CREATE TABLE IF NOT EXISTS registration_verifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            email VARCHAR(255) NOT NULL,
            verification_code VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uk_registration_verifications_user (user_id),
            INDEX idx_registration_verifications_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $conn->query('UPDATE users SET email_verified = 1 WHERE password IS NOT NULL AND password <> ""');
}

function buildRegistrationVerifyLink(int $userId): string
{
    return rtrim(BASE_URL, '/') . '/auth/verify_registration.php?id=' . $userId;
}

function buildRegistrationVerificationEmailHtml(string $displayName, string $verificationCode, string $verifyLink): string
{
    $safeName = htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8');
    $safeCode = htmlspecialchars($verificationCode, ENT_QUOTES, 'UTF-8');
    $safeLink = htmlspecialchars($verifyLink, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
</head>
<body style="margin:0;padding:0;background:#ecfdf5;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#ecfdf5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 12px 30px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#22c55e,#14b8a6);padding:28px 32px;color:#ffffff;">
                            <h1 style="margin:0;font-size:24px;">Community Connect</h1>
                            <p style="margin:8px 0 0;font-size:14px;opacity:0.95;">Verify your email address</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;">Hello {$safeName},</p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#334155;">
                                Thanks for registering. Enter this verification code to activate your account.
                                The code expires in <strong>1 hour</strong>.
                            </p>
                            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:18px 20px;margin-bottom:24px;text-align:center;">
                                <p style="margin:0 0 8px;font-size:13px;color:#166534;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Verification code</p>
                                <p style="margin:0;font-size:32px;font-weight:800;letter-spacing:0.25em;color:#15803d;">{$safeCode}</p>
                            </div>
                            <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#475569;">
                                Or open
                                <a href="{$safeLink}" style="color:#16a34a;">{$safeLink}</a>
                                to enter your code.
                            </p>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                If you did not create this account, you can ignore this email.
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

function buildRegistrationVerificationEmailText(string $displayName, string $verificationCode, string $verifyLink): string
{
    return "Hello {$displayName},\r\n\r\n"
        . "Thanks for registering with Community Connect.\r\n\r\n"
        . "Your verification code (valid for 1 hour):\r\n"
        . "{$verificationCode}\r\n\r\n"
        . "Enter your code here:\r\n"
        . "{$verifyLink}\r\n\r\n"
        . "If you did not create this account, you can ignore this email.\r\n\r\n"
        . "— Community Connect\r\n";
}

function sendRegistrationVerificationEmail(
    string $email,
    string $firstName,
    string $verificationCode,
    int $userId
): bool {
    $displayName = trim($firstName) !== '' ? trim($firstName) : 'there';
    $verifyLink  = buildRegistrationVerifyLink($userId);
    $subject     = 'Community Connect — Verify Your Email';
    $htmlBody    = buildRegistrationVerificationEmailHtml($displayName, $verificationCode, $verifyLink);
    $textBody    = buildRegistrationVerificationEmailText($displayName, $verificationCode, $verifyLink);

    return sendMailMessage($email, $displayName, $subject, $htmlBody, $textBody);
}

function upsertRegistrationVerification(mysqli $conn, int $userId, string $email, string $codeHash): bool
{
    $delete = $conn->prepare('DELETE FROM registration_verifications WHERE user_id = ?');
    $delete->bind_param('i', $userId);
    $delete->execute();

    $insert = $conn->prepare('
        INSERT INTO registration_verifications (user_id, email, verification_code, expires_at)
        VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))
    ');
    $insert->bind_param('iss', $userId, $email, $codeHash);

    return (bool) $insert->execute();
}

/**
 * @return array{ok: bool, message: string, code?: string}
 */
function createRegistrationVerification(mysqli $conn, int $userId): array
{
    ensureRegistrationVerificationSchema($conn);

    $stmt = $conn->prepare('SELECT id, email, firstName, email_verified FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        return ['ok' => false, 'message' => 'Account not found.'];
    }

    if ((int) ($user['email_verified'] ?? 0) === 1) {
        return ['ok' => false, 'message' => 'This email is already verified.'];
    }

    $email            = strtolower(trim((string) ($user['email'] ?? '')));
    $verificationCode = generateVerificationCode();
    $codeHash         = hashVerificationCode($verificationCode);

    if (!upsertRegistrationVerification($conn, $userId, $email, $codeHash)) {
        return ['ok' => false, 'message' => 'Could not create verification code. Please try again.'];
    }

    $firstName = (string) ($user['firstName'] ?? '');
    $mailSent  = sendRegistrationVerificationEmail($email, $firstName, $verificationCode, $userId);

    if (!$mailSent) {
        return ['ok' => false, 'message' => 'Could not send verification email. Please try again later.'];
    }

    $message = 'A verification code has been sent to your email.';

    if (wasLastMailDevLogged()) {
        $message = 'Verification code saved for local development. Open '
            . getDevMailLogRelativePath()
            . ' to read the 6-digit code.';
    }

    return [
        'ok'      => true,
        'message' => $message,
        'code'    => $verificationCode,
    ];
}

/**
 * @return array{ok: bool, message: string}
 */
function verifyRegistrationCode(mysqli $conn, int $userId, string $code): array
{
    ensureRegistrationVerificationSchema($conn);

    $code = trim($code);

    if (!preg_match('/^\d{6}$/', $code)) {
        return ['ok' => false, 'message' => 'Please enter the 6-digit verification code from your email.'];
    }

    $userStmt = $conn->prepare('SELECT id, email_verified FROM users WHERE id = ? LIMIT 1');
    $userStmt->bind_param('i', $userId);
    $userStmt->execute();
    $user = $userStmt->get_result()->fetch_assoc();

    if (!$user) {
        return ['ok' => false, 'message' => 'Account not found.'];
    }

    if ((int) ($user['email_verified'] ?? 0) === 1) {
        return ['ok' => true, 'message' => 'Email already verified.'];
    }

    $codeHash = hashVerificationCode($code);

    $stmt = $conn->prepare('
        SELECT user_id
        FROM registration_verifications
        WHERE user_id = ? AND verification_code = ? AND expires_at > NOW()
        LIMIT 1
    ');
    $stmt->bind_param('is', $userId, $codeHash);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return ['ok' => false, 'message' => 'Invalid or expired verification code.'];
    }

    $update = $conn->prepare('UPDATE users SET email_verified = 1 WHERE id = ?');
    $update->bind_param('i', $userId);
    $update->execute();

    $delete = $conn->prepare('DELETE FROM registration_verifications WHERE user_id = ?');
    $delete->bind_param('i', $userId);
    $delete->execute();

    return ['ok' => true, 'message' => 'Email verified successfully. You can now create your password.'];
}

function isUserEmailVerified(mysqli $conn, int $userId): bool
{
    ensureRegistrationVerificationSchema($conn);

    $stmt = $conn->prepare('SELECT email_verified FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return (int) ($row['email_verified'] ?? 0) === 1;
}

function getRegistrationUserSummary(mysqli $conn, int $userId): ?array
{
    ensureRegistrationVerificationSchema($conn);

    $stmt = $conn->prepare('
        SELECT id, email, firstName, lastName, email_verified, password
        FROM users
        WHERE id = ?
        LIMIT 1
    ');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    return $user ?: null;
}

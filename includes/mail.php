<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config.php';

$localMailConfig = __DIR__ . '/../mail.local.php';

if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', (string) (getenv('SMTP_HOST') ?: 'smtp.gmail.com'));
}

if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', (int) (getenv('SMTP_PORT') ?: 587));
}

if (!defined('SMTP_USER')) {
    define('SMTP_USER', (string) (getenv('SMTP_USER') ?: ''));
}

if (!defined('SMTP_PASS')) {
    define('SMTP_PASS', (string) (getenv('SMTP_PASS') ?: ''));
}

if (is_file($localMailConfig) && SMTP_USER === '' && SMTP_PASS === '') {
    require_once $localMailConfig;
}

if (!defined('SMTP_USER')) {
    define('SMTP_USER', '');
}

if (!defined('SMTP_PASS')) {
    define('SMTP_PASS', '');
}

if (!defined('MAIL_FROM_ADDRESS')) {
    $fromAddress = getenv('MAIL_FROM_ADDRESS');
    define('MAIL_FROM_ADDRESS', (string) (($fromAddress !== false && $fromAddress !== '') ? $fromAddress : (SMTP_USER !== '' ? SMTP_USER : 'noreply@communityconnect.local')));
}

if (!defined('MAIL_FROM_NAME')) {
    define('MAIL_FROM_NAME', (string) (getenv('MAIL_FROM_NAME') ?: 'Community Connect'));
}

/** @var string|null Last SMTP error message (for diagnostics). */
$GLOBALS['_mail_last_error'] = null;
/** @var bool Whether the last send was written to the local dev log instead of SMTP. */
$GLOBALS['_mail_dev_logged'] = false;

function getLastMailError(): ?string
{
    return $GLOBALS['_mail_last_error'] ?? null;
}

function setLastMailError(?string $message): void
{
    $GLOBALS['_mail_last_error'] = $message;
}

function wasLastMailDevLogged(): bool
{
    return (bool) ($GLOBALS['_mail_dev_logged'] ?? false);
}

function setLastMailDevLogged(bool $logged): void
{
    $GLOBALS['_mail_dev_logged'] = $logged;
}

function isTruthyEnv(string $name): bool
{
    $value = getenv($name);

    if ($value === false || $value === '') {
        return false;
    }

    $normalized = strtolower(trim($value));

    return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
}

function isLocalDevEnvironment(): bool
{
    $baseUrl = defined('BASE_URL') ? (string) BASE_URL : '';
    $host    = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));

    if ($host !== '') {
        return str_contains($host, 'localhost')
            || str_contains($host, '127.0.0.1')
            || str_ends_with($host, '.local');
    }

    return str_contains(strtolower($baseUrl), 'localhost')
        || str_contains(strtolower($baseUrl), '127.0.0.1');
}

function isMailDevLogEnabled(): bool
{
    if (isTruthyEnv('MAIL_DEV_LOG')) {
        return true;
    }

    return !isSmtpConfigured() && isLocalDevEnvironment();
}

function getDevMailLogPath(): string
{
    return dirname(__DIR__) . '/storage/dev_mail.log';
}

function getDevMailLogRelativePath(): string
{
    return 'storage/dev_mail.log';
}

function getMailDevLogHint(): string
{
    if (!isMailDevLogEnabled()) {
        return '';
    }

    return 'Dev mode: verification codes are written to ' . getDevMailLogRelativePath() . '.';
}

function ensureDevMailStorage(): bool
{
    $storageDir = dirname(getDevMailLogPath());

    if (is_dir($storageDir)) {
        return is_writable($storageDir);
    }

    return mkdir($storageDir, 0755, true);
}

function writeDevMailLog(
    string $toEmail,
    string $subject,
    string $htmlBody,
    string $textBody
): bool {
    setLastMailDevLogged(false);

    if (!ensureDevMailStorage()) {
        setLastMailError('Could not create storage directory for dev mail log.');

        return false;
    }

    $body = trim($textBody) !== '' ? trim($textBody) : trim(strip_tags($htmlBody));
    $entry = str_repeat('-', 72) . PHP_EOL
        . 'Time: ' . date('Y-m-d H:i:s') . PHP_EOL
        . 'To: ' . $toEmail . PHP_EOL
        . 'Subject: ' . $subject . PHP_EOL
        . PHP_EOL
        . $body
        . PHP_EOL
        . PHP_EOL;

    $written = file_put_contents(getDevMailLogPath(), $entry, FILE_APPEND | LOCK_EX);

    if ($written === false) {
        setLastMailError('Could not write to ' . getDevMailLogRelativePath() . '.');

        return false;
    }

    setLastMailDevLogged(true);
    setLastMailError(null);

    return true;
}

function normalizeSmtpPassword(string $password): string
{
    return str_replace(' ', '', trim($password));
}

function isSmtpConfigured(): bool
{
    return SMTP_USER !== '' && normalizeSmtpPassword(SMTP_PASS) !== '';
}

/**
 * @return list<array{port: int, secure: string}>
 */
function getSmtpConnectionProfiles(): array
{
    $preferredPort = (int) SMTP_PORT;

    $profiles = [
        ['port' => 587, 'secure' => PHPMailer::ENCRYPTION_STARTTLS],
        ['port' => 465, 'secure' => PHPMailer::ENCRYPTION_SMTPS],
    ];

    if ($preferredPort === 465) {
        $profiles = array_reverse($profiles);
    }

    return $profiles;
}

function createMailer(int $port, string $secure): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->AuthType   = 'LOGIN';
    $mail->Username   = SMTP_USER;
    $mail->Password   = normalizeSmtpPassword(SMTP_PASS);
    $mail->CharSet    = PHPMailer::CHARSET_UTF8;
    $mail->Timeout    = 30;
    $mail->Port       = $port;
    $mail->SMTPSecure = $secure;
    $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);

    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];

    return $mail;
}

function sendMailMessage(
    string $toEmail,
    string $toName,
    string $subject,
    string $htmlBody,
    string $textBody = ''
): bool {
    setLastMailError(null);
    setLastMailDevLogged(false);

    if ($textBody === '') {
        $textBody = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody)));
    }

    if (!isSmtpConfigured()) {
        if (isMailDevLogEnabled()) {
            return writeDevMailLog($toEmail, $subject, $htmlBody, $textBody);
        }

        setLastMailError('SMTP is not configured in mail.local.php.');

        return false;
    }

    $lastError = 'Unknown mail error.';

    foreach (getSmtpConnectionProfiles() as $profile) {
        try {
            $mail = createMailer($profile['port'], $profile['secure']);
            $mail->addAddress($toEmail, $toName);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body    = $htmlBody;
            $mail->AltBody = $textBody;

            if ($mail->send()) {
                return true;
            }

            $lastError = $mail->ErrorInfo ?: $lastError;
        } catch (MailException $exception) {
            $lastError = $exception->getMessage();
        }
    }

    if (isMailDevLogEnabled()) {
        return writeDevMailLog($toEmail, $subject, $htmlBody, $textBody);
    }

    setLastMailError($lastError);
    error_log('Community Connect mail error: ' . $lastError);

    return false;
}

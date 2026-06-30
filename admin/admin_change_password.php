<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";
require_once '../includes/change_password_handler.php';

$user_id = (int) $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$errorMessage = '';
$successMessage = '';
$accountEmail = getChangePasswordAccountEmail($conn, $user_id);
$maskedEmail = maskEmailAddress($accountEmail);
$codeSent = hasActiveChangePasswordVerification($conn, $user_id);
$mailDevHint = getMailDevLogHint();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_code'])) {
    $sendResult = sendChangePasswordVerificationCode($conn, $user_id);

    if ($sendResult['ok']) {
        $successMessage = $sendResult['message'];
        $codeSent = true;
    } else {
        $errorMessage = $sendResult['message'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $result = processPasswordChange(
        $conn,
        $user_id,
        trim($_POST['current_password'] ?? ''),
        trim($_POST['new_password'] ?? ''),
        trim($_POST['confirm_password'] ?? ''),
        trim($_POST['verification_code'] ?? '')
    );

    if ($result['ok']) {
        $_SESSION['success'] = $result['message'];
        header('Location: admin_profile.php');
        exit();
    }

    $errorMessage = $result['message'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.form-card {
    border-radius: 20px;
    padding: 1.5rem;
}

.dark-theme .form-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
}

.alert-error {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.22);
    color: #dc2626;
}

.alert-success {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.22);
    color: #16a34a;
}

.verify-panel {
    border-radius: 14px;
    padding: 1rem 1.1rem;
    margin-bottom: 1.1rem;
}

.dark-theme .verify-panel {
    background: rgba(59, 130, 246, 0.08);
    border: 1px solid rgba(59, 130, 246, 0.18);
}

.light-theme .verify-panel {
    background: rgba(239, 246, 255, 0.9);
    border: 1px solid rgba(59, 130, 246, 0.15);
}

.verify-panel p {
    margin: 0 0 0.85rem;
    font-size: 0.86rem;
    line-height: 1.5;
}

.dark-theme .verify-panel p { color: #cbd5e1; }
.light-theme .verify-panel p { color: #475569; }

.verify-panel strong { color: #22c55e; }

.dev-mail-note {
    margin-top: 0.85rem;
    padding: 0.75rem 0.85rem;
    border-radius: 10px;
    font-size: 0.8rem;
    line-height: 1.45;
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid rgba(245, 158, 11, 0.22);
    color: #b45309;
}

.dark-theme .dev-mail-note { color: #fbbf24; }

.btn-send-code {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 14px;
    border-radius: 10px;
    font-size: 0.84rem;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    border: 1px solid rgba(34, 197, 94, 0.35);
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    transition: 0.2s ease;
}

.btn-send-code:hover {
    background: rgba(34, 197, 94, 0.18);
}

.code-input {
    letter-spacing: 0.25em;
    font-weight: 700;
    text-align: center;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.dark-theme .form-group label { color: #cbd5e1; }
.light-theme .form-group label { color: #475569; }

.input-wrap {
    position: relative;
}

.input-wrap > i.field-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #22c55e;
    pointer-events: none;
}

.input-wrap > i.toggle-eye {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    cursor: pointer;
}

.input-wrap > i.toggle-eye:hover { color: #22c55e; }

.form-control-custom {
    width: 100%;
    border-radius: 12px;
    padding: 12px 44px;
    font-size: 0.9rem;
    font-family: inherit;
    border: 1px solid rgba(34, 197, 94, 0.22);
    outline: none;
    transition: 0.2s ease;
}

.dark-theme .form-control-custom {
    background: rgba(255, 255, 255, 0.04);
    color: #f1f5f9;
    border-color: rgba(255, 255, 255, 0.1);
}

.light-theme .form-control-custom {
    background: #f8fafc;
    color: #0f172a;
}

.form-control-custom:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.form-hint {
    font-size: 0.78rem;
    margin-top: 0.5rem;
}

.dark-theme .form-hint { color: #64748b; }
.light-theme .form-hint { color: #94a3b8; }

.btn-save {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    border: none;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
    margin-top: 0.25rem;
}

.btn-save:hover { filter: brightness(1.05); }
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar">

<a href="admin_profile.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrap narrow">

        <div class="page-head">
            <div>
                <h1>Change Password</h1>
                <p>Verify your email, then update your admin account password.</p>
            </div>
        </div>

        <div class="form-card">

            <?php if ($errorMessage !== ''): ?>
                <div class="alert-error"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>

            <div class="verify-panel">
                <p>
                    <i class="bi bi-envelope-check"></i>
                    For security, we will send a 6-digit verification code to
                    <strong><?= htmlspecialchars($maskedEmail !== '' ? $maskedEmail : 'your email') ?></strong>.
                </p>
                <form method="POST" style="margin:0;">
                    <button type="submit" name="send_code" value="1" class="btn-send-code">
                        <i class="bi bi-send"></i>
                        <?= $codeSent ? 'Resend verification code' : 'Send verification code' ?>
                    </button>
                </form>
                <?php if ($mailDevHint !== ''): ?>
                    <div class="dev-mail-note">
                        <i class="bi bi-terminal"></i>
                        <?= htmlspecialchars($mailDevHint) ?>
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST">

                <div class="form-group">
                    <label for="verification_code">Email Verification Code</label>
                    <div class="input-wrap">
                        <i class="bi bi-shield-check field-icon"></i>
                        <input type="text"
                               id="verification_code"
                               name="verification_code"
                               class="form-control-custom code-input"
                               inputmode="numeric"
                               pattern="\d{6}"
                               maxlength="6"
                               placeholder="000000"
                               autocomplete="one-time-code"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock field-icon"></i>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="form-control-custom"
                               placeholder="Enter current password"
                               autocomplete="new-password"
                               required>
                        <i class="bi bi-eye toggle-eye" onclick="togglePassword('current_password', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-key field-icon"></i>
                        <input type="password"
                               id="new_password"
                               name="new_password"
                               class="form-control-custom"
                               placeholder="Enter new password"
                               autocomplete="new-password"
                               required>
                        <i class="bi bi-eye toggle-eye" onclick="togglePassword('new_password', this)"></i>
                    </div>
                    <p class="form-hint">Must be at least 6 characters.</p>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-shield-lock field-icon"></i>
                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               class="form-control-custom"
                               placeholder="Confirm new password"
                               autocomplete="new-password"
                               required>
                        <i class="bi bi-eye toggle-eye" onclick="togglePassword('confirm_password', this)"></i>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i> Update Password
                </button>

            </form>

        </div>

    </div>

<script src="../includes/form-utils.js"></script>

</body>
</html>

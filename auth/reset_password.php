<?php
session_start();
include '../db.php';
require_once '../includes/password_reset.php';

$error = '';
$token = trim($_GET['token'] ?? '');
$usingSession = false;

$errorMessages = [
    'empty'    => 'Please fill in both password fields.',
    'mismatch' => 'Passwords do not match.',
    'short'    => 'Password must be at least 6 characters.',
    'failed'   => 'Could not update password. Please try again.',
    'expired'  => 'Invalid or expired reset link.',
];

if (isset($_GET['error']) && isset($errorMessages[$_GET['error']])) {
    $error = $errorMessages[$_GET['error']];
}

if ($token === '' && isValidSessionPasswordReset($conn)) {
    $usingSession = true;
} elseif ($token === '') {
    $error = $error !== '' ? $error : 'Invalid or missing reset token.';
} elseif ($error === '' && findValidResetEmail($conn, $token) === null) {
    $error = 'Invalid or expired reset link.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php include __DIR__ . '/includes/reset_styles.inc.php'; ?>
</head>
<body>

<a href="login.php" class="back-btn" aria-label="Back to login">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="glow1"></div>
<div class="glow2"></div>

<div class="reset-card">
    <h3 class="text-center mb-2">Reset Password</h3>
    <?php if (!$error): ?>
        <p class="subtitle text-center mb-4">Choose a new password for your account.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle-fill me-2"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <div class="text-center">
            <a href="forgot_password.php">Request a new link</a>
            <span class="text-muted mx-2">|</span>
            <a href="verify_reset_code.php">Enter verification code</a>
        </div>
    <?php else: ?>
        <?php if ($usingSession): ?>
            <div class="alert alert-success py-2 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                Verification code accepted. Choose your new password below.
            </div>
        <?php endif; ?>

        <form method="POST" action="update_password.php">
            <?php if (!$usingSession): ?>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <?php else: ?>
                <input type="hidden" name="via_session" value="1">
            <?php endif; ?>

            <div class="mb-3 position-relative">
                <label class="form-label">New Password</label>
                <i class="bi bi-lock input-icon position-absolute top-50 start-0 translate-middle-y ms-3" style="margin-top:14px;"></i>
                <input type="password"
                       name="password"
                       class="form-control ps-5"
                       required
                       minlength="6"
                       autocomplete="new-password"
                       placeholder="Enter new password">
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">Confirm Password</label>
                <i class="bi bi-shield-lock input-icon position-absolute top-50 start-0 translate-middle-y ms-3" style="margin-top:14px;"></i>
                <input type="password"
                       name="confirm_password"
                       class="form-control ps-5"
                       required
                       minlength="6"
                       autocomplete="new-password"
                       placeholder="Confirm new password">
            </div>

            <button type="submit" class="btn btn-success w-100">Update Password</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>

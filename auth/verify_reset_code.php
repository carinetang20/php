<?php
session_start();
include '../db.php';
require_once '../includes/password_reset.php';

$error = '';
$success = '';
$emailValue = trim($_POST['email'] ?? '');

if ($emailValue === '' && !empty($_SESSION['password_reset_pending_email'])) {
    $emailValue = (string) $_SESSION['password_reset_pending_email'];
}

if (isset($_SESSION['password_reset_flash_message'])) {
    $success = (string) $_SESSION['password_reset_flash_message'];
    unset($_SESSION['password_reset_flash_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = verifyPasswordResetCode(
        $conn,
        $emailValue,
        trim($_POST['verification_code'] ?? '')
    );

    if ($result['ok']) {
        header('Location: reset_password.php');
        exit();
    }

    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify Reset Code | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php include __DIR__ . '/includes/reset_styles.inc.php'; ?>
</head>
<body>

<a href="forgot_password.php" class="back-btn" aria-label="Back">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="glow1"></div>
<div class="glow2"></div>

<div class="reset-card">
    <h3 class="text-center mb-2">Enter Verification Code</h3>
    <p class="subtitle text-center mb-4">Use the 6-digit code sent to your email.</p>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle-fill me-2"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($emailValue) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Verification Code</label>
            <input type="text"
                   name="verification_code"
                   class="form-control code-input"
                   inputmode="numeric"
                   pattern="\d{6}"
                   maxlength="6"
                   placeholder="000000"
                   required>
        </div>
        <button type="submit" class="btn btn-success w-100 mb-3">Verify Code</button>
    </form>

    <div class="text-center">
        <a href="forgot_password.php">Request a new code</a>
        <span class="text-muted mx-2">|</span>
        <a href="login.php">Back to login</a>
    </div>
</div>

</body>
</html>

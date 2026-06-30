<?php
session_start();
include '../db.php';
require_once '../includes/registration_verification.php';

$error = '';
$success = '';
$userId = (int) ($_GET['id'] ?? $_POST['user_id'] ?? $_SESSION['pending_verification_user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: register.php');
    exit();
}

$user = getRegistrationUserSummary($conn, $userId);

if (!$user) {
    header('Location: register.php');
    exit();
}

if ((int) ($user['email_verified'] ?? 0) === 1 && empty($user['password'])) {
    $_SESSION['pending_password_user_id'] = $userId;
    header('Location: create_password.php?id=' . $userId);
    exit();
}

if ((int) ($user['email_verified'] ?? 0) === 1) {
    header('Location: login.php');
    exit();
}

$_SESSION['pending_verification_user_id'] = $userId;

if (isset($_POST['resend'])) {
    $result = createRegistrationVerification($conn, $userId);
    $success = $result['ok'] ? $result['message'] : '';
    $error = $result['ok'] ? '' : $result['message'];
}

if (isset($_POST['verify'])) {
    $result = verifyRegistrationCode($conn, $userId, trim($_POST['verification_code'] ?? ''));

    if ($result['ok']) {
        unset($_SESSION['pending_verification_user_id']);
        $_SESSION['pending_password_user_id'] = $userId;
        header('Location: create_password.php?id=' . $userId);
        exit();
    }

    $error = $result['message'];
}

$emailValue = (string) ($user['email'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify Email | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/form-validation.css">
<?php include __DIR__ . '/includes/reset_styles.inc.php'; ?>
</head>
<body>

<a href="register.php" class="back-btn" aria-label="Back to registration">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="glow1"></div>
<div class="glow2"></div>

<div class="reset-card">
    <h3 class="text-center mb-2">Verify Your Email</h3>
    <p class="subtitle text-center mb-4">Enter the 6-digit code sent to your email to continue registration.</p>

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

    <form method="POST" data-cc-validate novalidate>
        <input type="hidden" name="user_id" value="<?= (int) $userId ?>">

        <div class="mb-3 cc-field-wrap">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($emailValue) ?>" readonly>
        </div>

        <div class="mb-3 cc-field-wrap">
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

        <button type="submit" name="verify" value="1" class="btn btn-success w-100 mb-3">
            Verify Email
        </button>
    </form>

    <form method="POST" class="text-center">
        <input type="hidden" name="user_id" value="<?= (int) $userId ?>">
        <button type="submit" name="resend" value="1" class="btn btn-link p-0">
            Resend verification code
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php">Back to login</a>
    </div>
</div>

<script src="../includes/form-validation.js"></script>
</body>
</html>

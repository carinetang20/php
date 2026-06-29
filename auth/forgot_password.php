<?php
session_start();
include '../db.php';
require_once '../includes/password_reset.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = requestPasswordReset($conn, trim($_POST['email'] ?? ''));

    if ($result['ok']) {
        $_SESSION['password_reset_pending_email'] = $result['email'] ?? trim($_POST['email'] ?? '');
        $_SESSION['password_reset_flash_message'] = $result['message'];
        header('Location: verify_reset_code.php');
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
<title>Forgot Password | Community Connect</title>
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
    <h3 class="text-center mb-2">Forgot Password</h3>
    <p class="subtitle text-center mb-4">Enter your email and we will send you a verification code.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="bi bi-x-circle-fill me-2"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3 position-relative">
            <i class="bi bi-envelope input-icon position-absolute top-50 start-0 translate-middle-y ms-3"></i>
            <input type="email"
                   name="email"
                   class="form-control ps-5"
                   placeholder="Enter your email"
                   required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Send Reset Email
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="verify_reset_code.php">Already have a verification code?</a>
    </div>
</div>

</body>
</html>

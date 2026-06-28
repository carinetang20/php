<?php
session_start();
include '../db.php';
require_once '../includes/password_reset.php';

$error = '';
$token = trim($_GET['token'] ?? '');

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

if ($token === '') {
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
<style>
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ecfdf5,#f0fdf4);
    font-family:'Plus Jakarta Sans',sans-serif;
}
.card{
    width:90%;
    max-width:430px;
    padding:38px;
    border-radius:24px;
    background:white;
    box-shadow:0 20px 50px rgba(15,23,42,0.08);
}
h3{font-family:'Outfit',sans-serif;color:#0f172a;}
.btn-success{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    border:none;
    font-weight:700;
    padding:12px;
}
.btn-success:hover{filter:brightness(1.05);}
a{color:#22c55e;}
</style>
</head>
<body>
<div class="card">
    <h3 class="text-center mb-4">Reset Password</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <div class="text-center"><a href="forgot_password.php">Request a new link</a></div>
    <?php else: ?>
        <form method="POST" action="update_password.php">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" required minlength="6" autocomplete="new-password">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-success w-100">Update Password</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>

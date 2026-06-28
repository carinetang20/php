<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $currentPassword = trim($_POST['current_password'] ?? '');
    $newPassword     = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errorMessage = 'Please fill in all password fields.';
    } elseif (strlen($newPassword) < 6) {
        $errorMessage = 'New password must be at least 6 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $errorMessage = 'New passwords do not match.';
    } else {
        $stmt = $conn->prepare('SELECT password FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($currentPassword, $user['password'])) {
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
            $update->bind_param('si', $hashed, $user_id);

            if ($update->execute()) {
                $_SESSION['success'] = 'Password updated successfully!';
                header('Location: admin_profile.php');
                exit();
            }

            $errorMessage = 'Update failed. Please try again.';
        } else {
            $errorMessage = 'Current password is incorrect.';
        }
    }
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
                <p>Update your admin account password.</p>
            </div>
        </div>

        <div class="form-card">

            <?php if ($errorMessage !== ''): ?>
                <div class="alert-error"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <form method="POST">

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

<script>
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>

</body>
</html>

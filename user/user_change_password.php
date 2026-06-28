<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = trim($_POST['current_password'] ?? '');
    $newPassword     = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errorMessage = 'All password fields are required.';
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
                $successMessage = 'Password updated successfully!';
            } else {
                $errorMessage = 'Update failed. Please try again.';
            }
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
<title>Change Password | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.settings-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 2rem;
}

.settings-hero {
    border-radius: 24px;
    padding: 2rem 1.75rem;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .settings-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .settings-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.settings-hero::before {
    content: "";
    position: absolute;
    top: -70px;
    right: -70px;
    width: 200px;
    height: 200px;
    background: rgba(34, 197, 94, 0.12);
    filter: blur(80px);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
    margin-bottom: 0.75rem;
    position: relative;
}

.settings-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.35rem;
    position: relative;
}

.dark-theme .settings-hero h1 { color: #f8fafc; }
.light-theme .settings-hero h1 { color: #0f172a; }

.settings-hero p {
    font-size: 0.9rem;
    line-height: 1.6;
    position: relative;
    margin: 0;
}

.dark-theme .settings-hero p { color: #94a3b8; }
.light-theme .settings-hero p { color: #64748b; }

.settings-stack {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}

.panel {
    border-radius: 20px;
    padding: 1.35rem 1.4rem;
}

.dark-theme .panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.panel-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 1.1rem;
}

.panel-head i {
    color: #22c55e;
    font-size: 1.15rem;
}

.panel-head h2 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #22c55e;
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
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

.form-control-custom {
    width: 100%;
    border-radius: 12px;
    padding: 12px 14px;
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

.form-footer {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.85rem;
}

.dark-theme .form-footer { color: #94a3b8; }
.light-theme .form-footer { color: #64748b; }

.form-footer a {
    color: #22c55e;
    text-decoration: none;
    font-weight: 600;
}

.form-footer a:hover { text-decoration: underline; }

@media (max-width: 640px) {
    .settings-hero h1 { font-size: 1.65rem; }
    .form-row { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_profile.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="settings-page">

    <section class="settings-hero">
        <span class="hero-badge"><i class="bi bi-shield-lock"></i> Security</span>
        <h1>Change Password</h1>
        <p>Update your account password.</p>
    </section>

    <div class="settings-stack">

        <div class="panel">

            <div class="panel-head">
                <i class="bi bi-key"></i>
                <h2>Update Password</h2>
            </div>

            <?php if ($errorMessage !== ''): ?>
                <div class="alert-error"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           class="form-control-custom"
                           required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password"
                               id="new_password"
                               name="new_password"
                               class="form-control-custom"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               class="form-control-custom"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>

            </form>

            <p class="form-footer">
                Need to update your details?
                <a href="user_edit_profile.php">Edit profile</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>

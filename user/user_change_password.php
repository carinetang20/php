<?php
session_start();
include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = strtolower(trim(getTheme($conn, $user_id)));

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $currentPassword = trim($_POST['current_password']);
    $newPassword     = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if ($newPassword !== $confirmPassword) {
        $error = "New passwords do not match.";
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($currentPassword, $user['password'])) {

            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update->bind_param("si", $hashed, $user_id);

            if ($update->execute()) {
                $success = "Password updated successfully!";
            } else {
                $error = "Update failed. Please try again.";
            }

        } else {
            $error = "Current password is incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root {
    --primary: #22c55e;
    --secondary: #14b8a6;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        linear-gradient(
            135deg,
            rgba(236,253,245,0.70),
            rgba(220,252,231,0.60)
        ),
        url(../images/welcome.png);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 40px 20px;
    animation: pageIn 0.8s ease;
}

@keyframes pageIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.main-wrapper {
    width: 1000px;
    max-width: 100%;
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);
    border-radius: 35px;
    overflow: hidden;
    position: relative;
    border: 1px solid rgba(255,255,255,0.35);
    box-shadow:
        0 25px 70px rgba(0,0,0,0.10),
        inset 0 1px 0 rgba(255,255,255,0.4),
        0 0 35px rgba(34,197,94,0.18);
    animation: floatGlass 6s ease-in-out infinite;
}

.main-wrapper::after {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 35px;
    background: radial-gradient(
        circle at top left,
        rgba(34,197,94,0.20),
        transparent 60%
    );
    pointer-events: none;
    opacity: 0.6;
}

@keyframes floatGlass {
    0%   { transform: translateY(0px); }
    50%  { transform: translateY(-8px); }
    100% { transform: translateY(0px); }
}

/* ── Left Panel ── */
.left-panel {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    padding: 70px 50px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.left-panel::before {
    content: '';
    position: absolute;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    top: -120px;
    right: -120px;
}

.left-panel::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
    bottom: -80px;
    left: -60px;
}

.brand {
    font-size: 2.4rem;
    font-weight: 700;
    margin-bottom: 10px;
    font-family: 'Pacifico', cursive;
}

.tagline {
    font-size: 1rem;
    opacity: 0.92;
    margin-bottom: 40px;
    line-height: 1.6;
}

.feature {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
    font-size: 1rem;
}

.feature i {
    font-size: 1.3rem;
}

/* ── Form Section ── */
.form-section {
    padding: 55px 45px;
}

.form-title {
    font-size: 2rem;
    font-weight: 700;
    font-family: 'Pacifico', cursive;
    margin-bottom: 6px;
}

.dark-theme .form-title {
    color: #e2e8f0;
}

.light-theme .form-title {
    color: #0f172a;
}

.form-subtitle {
    color: #64748b;
    margin-bottom: 30px;
    font-size: 0.95rem;
}

.dark-theme .form-subtitle {
    color: #94a3b8;
}

/* Input groups */
.form-group {
    margin-bottom: 18px;
    position: relative;
}

.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.7;
    z-index: 2;
    font-size: 1rem;
}

.dark-theme .input-icon {
    color: #94a3b8;
}

.light-theme .input-icon {
    color: #64748b;
}

.toggle-icon {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    opacity: 0.7;
    z-index: 2;
    font-size: 1rem;
    transition: opacity 0.2s;
}

.toggle-icon:hover {
    opacity: 1;
}

.dark-theme .toggle-icon {
    color: #94a3b8;
}

.light-theme .toggle-icon {
    color: #64748b;
}

.form-control {
    height: 54px;
    border-radius: 14px;
    padding: 14px 46px;
    background: transparent;
    border: 1px solid #22c55e;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    font-size: 0.95rem;
    width: 100%;
}

.dark-theme .form-control {
    background: rgba(255,255,255,0.05);
    border-color: rgba(34,197,94,0.5);
    color: #e2e8f0;
}

.dark-theme .form-control::placeholder {
    color: #64748b;
}

.light-theme .form-control {
    background: rgba(255,255,255,0.9);
    border-color: #22c55e;
    color: #0f172a;
}

.form-control:focus {
    box-shadow: 0 0 0 4px rgba(34,197,94,0.15);
    transform: translateY(-2px);
    outline: none;
    border-color: #22c55e;
}

/* Alerts */
.alert-error {
    background: rgba(239,68,68,0.12);
    border: 1px solid rgba(239,68,68,0.25);
    color: #f87171;
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

.alert-success {
    background: rgba(34,197,94,0.12);
    border: 1px solid rgba(34,197,94,0.25);
    color: #22c55e;
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}

/* Button */
.btn-save {
    width: 100%;
    height: 56px;
    border: none;
    border-radius: 16px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-weight: 700;
    font-size: 1rem;
    margin-top: 8px;
    transition: 0.3s;
    cursor: pointer;
}

.btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(34,197,94,0.3);
}

.back-link {
    text-align: center;
    margin-top: 18px;
}

.back-link a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.back-link a:hover {
    text-decoration: underline;
}

@media (max-width: 992px) {
    .main-wrapper {
        grid-template-columns: 1fr;
    }
    .left-panel {
        display: none;
    }
    .form-section {
        padding: 35px 25px;
    }
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="main-wrapper">

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="brand">Community Connect</div>
        <div class="tagline">
            Keep your account secure with a strong, unique password.
        </div>
        <div class="feature">
            <i class="bi bi-shield-lock"></i> Account Security
        </div>
        <div class="feature">
            <i class="bi bi-key"></i> Strong Password
        </div>
        <div class="feature">
            <i class="bi bi-lock"></i> Private & Protected
        </div>
        <div class="feature">
            <i class="bi bi-person-check"></i> Stay in Control
        </div>
    </div>

    <!-- Form Section -->
    <div class="form-section">

        <div class="form-title">Change Password</div>
        <div class="form-subtitle">Update your account security below.</div>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert-success">
                <i class="bi bi-check-circle me-2"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <i class="bi bi-lock input-icon"></i>
                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    class="form-control"
                    placeholder="Current Password"
                    autocomplete="new-password"
                    required
                >
                <i class="bi bi-eye toggle-icon"
                   onclick="togglePassword('current_password', this)"></i>
            </div>

            <div class="form-group">
                <i class="bi bi-key input-icon"></i>
                <input
                    type="password"
                    name="new_password"
                    id="new_password"
                    class="form-control"
                    placeholder="New Password"
                    autocomplete="new-password"
                    required
                >
                <i class="bi bi-eye toggle-icon"
                   onclick="togglePassword('new_password', this)"></i>
            </div>

            <div class="form-group">
                <i class="bi bi-shield-lock input-icon"></i>
                <input
                    type="password"
                    name="confirm_password"
                    id="confirm_password"
                    class="form-control"
                    placeholder="Confirm New Password"
                    autocomplete="new-password"
                    required
                >
                <i class="bi bi-eye toggle-icon"
                   onclick="togglePassword('confirm_password', this)"></i>
            </div>

            <button type="submit" class="btn-save">
                <i class="bi bi-shield-check me-2"></i>
                Update Password
            </button>

            <div class="back-link">
                <a href="user_profile.php">
                    <i class="bi bi-arrow-left me-1"></i> Back to Profile
                </a>
            </div>

        </form>
    </div>

</div>

<script src="../includes/theme-toggle.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

</body>
</html>
<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";
$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$userResult = $conn->query("SELECT firstName, lastName, email, profile_picture FROM users WHERE id='$user_id' LIMIT 1");
$user = $userResult ? $userResult->fetch_assoc() : [];

$name = trim($_SESSION['name'] ?? (($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? '')));
$name = $name !== '' ? $name : 'Admin';
$email = $_SESSION['email'] ?? $user['email'] ?? 'No email found';

$pic = $user['profile_picture'] ?? '';
if (is_string($pic) && strpos($pic, 'data:') === 0) {
    $avatarSrc = $pic;
    $hasAvatar = true;
} elseif (!empty($pic)) {
    $avatarSrc = '../uploads/' . $pic;
    $hasAvatar = true;
} else {
    $avatarSrc = '';
    $hasAvatar = false;
}

$nameParts = preg_split('/\s+/', trim($name));
$initials = strtoupper(substr($nameParts[0] ?? 'A', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Profile</title>

<style>
.profile-card {
    width: 100%;
    max-width: 1000px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
}

.dark-theme .profile-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .profile-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.profile-top {
    padding: 2rem 1.5rem 1.5rem;
    text-align: center;
}

.profile-avatar {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #22c55e;
}

.profile-avatar-fallback {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #fff;
    font-size: 2rem;
    font-weight: 700;
}

.profile-name {
    margin: 1rem 0 0.25rem;
    font-size: 1.5rem;
    font-weight: 700;
}

.profile-email {
    margin: 0;
    font-size: 0.9rem;
}

.dark-theme .profile-email {
    color: #94a3b8;
}

.light-theme .profile-email {
    color: #64748b;
}

.profile-badge {
    display: inline-block;
    margin-top: 0.75rem;
    padding: 0.3rem 0.85rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.02em;
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
}

.dark-theme .profile-badge {
    color: #4ade80;
}

.profile-actions {
    padding: 0.5rem 0;
}

.dark-theme .profile-actions {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .profile-actions {
    border-top: 1px solid #f1f5f9;
}

.action-link {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    padding: 0.9rem 1.25rem;
    text-decoration: none;
    color: inherit;
    transition: background 0.15s ease;
}

.dark-theme .action-link:hover {
    background: rgba(255, 255, 255, 0.04);
}

.light-theme .action-link:hover {
    background: #f8fafc;
}

.action-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
}

.action-label {
    flex: 1;
    font-weight: 600;
    font-size: 0.95rem;
    text-align: left;
}

.action-chevron {
    font-size: 0.85rem;
    color: #94a3b8;
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include "admin_sidebar.php"; ?>
<div class="main-content">
<div class="profile-wrap">

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success mb-3"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="profile-card">

        <div class="profile-top">
            <?php if ($hasAvatar): ?>
                <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Profile" class="profile-avatar">
            <?php else: ?>
                <div class="profile-avatar-fallback"><?= htmlspecialchars($initials) ?></div>
            <?php endif; ?>

            <h1 class="profile-name"><?= htmlspecialchars($name) ?></h1>
            <p class="profile-email"><?= htmlspecialchars($email) ?></p>
            <span class="profile-badge">Administrator</span>
        </div>

        <nav class="profile-actions">
            <a href="admin_edit_profile.php" class="action-link">
                <span class="action-icon"><i class="bi bi-pencil-square"></i></span>
                <span class="action-label">Edit Profile</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>

            <a href="admin_change_password.php" class="action-link">
                <span class="action-icon"><i class="bi bi-lock"></i></span>
                <span class="action-label">Change Password</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>

            <a href="admin_update_profile.php" class="action-link">
                <span class="action-icon"><i class="bi bi-camera"></i></span>
                <span class="action-label">Update Photo</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>

            <a href="admin_settings.php" class="action-link">
                <span class="action-icon"><i class="bi bi-gear"></i></span>
                <span class="action-label">Settings</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>
        </nav>

    </div>

</div>
</div>

</body>
</html>

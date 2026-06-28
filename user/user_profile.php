<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'] ?? 0;
$theme = getTheme($conn, $user_id);

$userStmt = $conn->prepare('SELECT firstName, lastName, email, profile_picture FROM users WHERE id = ? LIMIT 1');
$userStmt->bind_param('i', $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc() ?: [];

$name = trim($_SESSION['name'] ?? (($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? '')));
$name = $name !== '' ? $name : 'User';
$email = $_SESSION['email'] ?? $user['email'] ?? 'No email found';

$avatarStmt = $conn->prepare('SELECT avatar FROM user_avatars WHERE user_id = ? LIMIT 1');
$avatarStmt->bind_param('i', $user_id);
$avatarStmt->execute();
$avatarRow = $avatarStmt->get_result()->fetch_assoc();
$avatarSrc = $avatarRow['avatar'] ?? null;

if (!$avatarSrc) {
    $oldPic = $user['profile_picture'] ?? '';
    if (is_string($oldPic) && strpos($oldPic, 'data:') === 0) {
        $avatarSrc = $oldPic;
    } elseif (!empty($oldPic)) {
        $avatarSrc = '../uploads/' . $oldPic;
    }
}

$hasAvatar = !empty($avatarSrc);

$nameParts = preg_split('/\s+/', trim($name));
$initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.profile-page {
    min-height: 100vh;
    padding: 2.5rem 0 3rem;
    position: relative;
    overflow: hidden;
}

/* Full-bleed background — no side gap from .main-content padding */
.main-content.profile-main {
    padding: 0;
}

.main-content.profile-main .profile-wrap {
    padding: 0 1.25rem;
}

/* Full-page background layer */
.profile-bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
}

.dark-theme .profile-bg {
    background:
        radial-gradient(ellipse 80% 60% at 50% -10%, rgba(34, 197, 94, 0.18) 0%, transparent 55%),
        radial-gradient(ellipse 50% 40% at 100% 50%, rgba(20, 184, 166, 0.1) 0%, transparent 50%),
        radial-gradient(ellipse 45% 35% at 0% 80%, rgba(34, 197, 94, 0.08) 0%, transparent 45%);
}

.light-theme .profile-bg {
    background:
        radial-gradient(ellipse 80% 60% at 50% -10%, rgba(34, 197, 94, 0.2) 0%, transparent 55%),
        radial-gradient(ellipse 50% 40% at 100% 40%, rgba(20, 184, 166, 0.12) 0%, transparent 50%),
        radial-gradient(ellipse 45% 35% at 0% 75%, rgba(187, 247, 208, 0.5) 0%, transparent 45%),
        linear-gradient(180deg, rgba(236, 253, 245, 0.6) 0%, transparent 40%);
}

.profile-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
}

.profile-orb--1 {
    width: 340px;
    height: 340px;
    top: -80px;
    left: -60px;
    background: rgba(34, 197, 94, 0.22);
}

.profile-orb--2 {
    width: 280px;
    height: 280px;
    top: 20%;
    right: -80px;
    background: rgba(20, 184, 166, 0.18);
}

.profile-orb--3 {
    width: 220px;
    height: 220px;
    bottom: 10%;
    left: 15%;
    background: rgba(34, 197, 94, 0.12);
}

.light-theme .profile-orb--1 { background: rgba(34, 197, 94, 0.25); }
.light-theme .profile-orb--2 { background: rgba(20, 184, 166, 0.2); }
.light-theme .profile-orb--3 { background: rgba(134, 239, 172, 0.35); }

.profile-grid {
    position: absolute;
    inset: 0;
    opacity: 0.35;
    background-image:
        linear-gradient(rgba(34, 197, 94, 0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(34, 197, 94, 0.07) 1px, transparent 1px);
    background-size: 40px 40px;
    mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, black 20%, transparent 75%);
    -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, black 20%, transparent 75%);
}

.dark-theme .profile-grid {
    opacity: 0.2;
    background-image:
        linear-gradient(rgba(34, 197, 94, 0.12) 1px, transparent 1px),
        linear-gradient(90deg, rgba(34, 197, 94, 0.12) 1px, transparent 1px);
}

.profile-wrap {
    max-width: 640px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

.profile-card {
    border-radius: 24px;
    overflow: hidden;
    position: relative;
}

.dark-theme .profile-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
}

.light-theme .profile-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 16px 48px rgba(15, 23, 42, 0.08);
}

.profile-banner {
    height: 148px;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #22c55e 0%, #14b8a6 50%, #0d9488 100%);
}

.profile-banner::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 15% 80%, rgba(255, 255, 255, 0.18) 0%, transparent 45%),
        radial-gradient(circle at 85% 20%, rgba(255, 255, 255, 0.12) 0%, transparent 40%);
}

.profile-banner::after {
    content: "";
    position: absolute;
    bottom: -40px;
    right: -20px;
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}

.banner-pattern {
    position: absolute;
    inset: 0;
    opacity: 0.15;
    background-image:
        linear-gradient(30deg, rgba(255, 255, 255, 0.12) 12%, transparent 12.5%, transparent 87%, rgba(255, 255, 255, 0.12) 87.5%),
        linear-gradient(150deg, rgba(255, 255, 255, 0.12) 12%, transparent 12.5%, transparent 87%, rgba(255, 255, 255, 0.12) 87.5%);
    background-size: 48px 84px;
}

.banner-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.28);
    backdrop-filter: blur(8px);
    z-index: 1;
}

.profile-top {
    padding: 0 1.5rem 1.25rem;
    text-align: center;
    margin-top: -52px;
    position: relative;
    z-index: 2;
}

.profile-avatar-wrap {
    display: inline-block;
    position: relative;
    margin-bottom: 0.75rem;
}

.profile-avatar {
    width: 104px;
    height: 104px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #22c55e;
    box-shadow: 0 8px 24px rgba(34, 197, 94, 0.35);
    display: block;
}

.dark-theme .profile-avatar {
    outline: 4px solid rgba(15, 23, 42, 0.9);
}

.light-theme .profile-avatar {
    outline: 4px solid #ffffff;
}

.profile-avatar-fallback {
    width: 104px;
    height: 104px;
    border-radius: 50%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #fff;
    font-family: 'Outfit', sans-serif;
    font-size: 2.1rem;
    font-weight: 700;
    border: 4px solid #22c55e;
    box-shadow: 0 8px 24px rgba(34, 197, 94, 0.35);
}

.dark-theme .profile-avatar-fallback {
    outline: 4px solid rgba(15, 23, 42, 0.9);
}

.light-theme .profile-avatar-fallback {
    outline: 4px solid #ffffff;
}

.avatar-status {
    position: absolute;
    bottom: 6px;
    right: 6px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #22c55e;
    border: 3px solid white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.55rem;
    color: white;
}

.profile-name {
    font-family: 'Outfit', sans-serif;
    margin: 0 0 0.25rem;
    font-size: 1.55rem;
    font-weight: 700;
}

.dark-theme .profile-name { color: #f8fafc; }
.light-theme .profile-name { color: #0f172a; }

.profile-email {
    margin: 0 0 0.5rem;
    font-size: 0.9rem;
}

.dark-theme .profile-email { color: #94a3b8; }
.light-theme .profile-email { color: #64748b; }

.profile-tagline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.profile-actions {
    padding: 0.35rem 0 0.5rem;
}

.dark-theme .profile-actions {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .profile-actions {
    border-top: 1px solid #f1f5f9;
}

.actions-label {
    padding: 0.85rem 1.25rem 0.35rem;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #22c55e;
}

.action-link {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    padding: 0.9rem 1.25rem;
    text-decoration: none;
    color: inherit;
    transition: background 0.15s ease, transform 0.15s ease;
}

.action-link:hover {
    transform: translateX(3px);
}

.dark-theme .action-link:hover {
    background: rgba(255, 255, 255, 0.04);
}

.light-theme .action-link:hover {
    background: #f8fafc;
}

.action-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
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
    transition: color 0.15s ease;
}

.action-link:hover .action-chevron {
    color: #22c55e;
}

@media (max-width: 576px) {
    .profile-page { padding: 1.75rem 0 2.5rem; }
    .main-content.profile-main .profile-wrap { padding: 0 1rem; }
    .profile-banner { height: 128px; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'user_sidebar.php'; ?>
<div class="main-content profile-main">
<div class="profile-page">

    <div class="profile-bg" aria-hidden="true">
        <span class="profile-orb profile-orb--1"></span>
        <span class="profile-orb profile-orb--2"></span>
        <span class="profile-orb profile-orb--3"></span>
        <div class="profile-grid"></div>
    </div>

<div class="profile-wrap">

    <div class="profile-card">

        <div class="profile-banner">
            <div class="banner-pattern" aria-hidden="true"></div>
            <span class="banner-badge"><i class="bi bi-person-check"></i> Community Member</span>
        </div>

        <div class="profile-top">
            <div class="profile-avatar-wrap">
                <?php if ($hasAvatar): ?>
                    <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Profile" class="profile-avatar">
                <?php else: ?>
                    <div class="profile-avatar-fallback"><?= htmlspecialchars($initials) ?></div>
                <?php endif; ?>
                <span class="avatar-status" title="Active member"><i class="bi bi-check-lg"></i></span>
            </div>

            <h1 class="profile-name"><?= htmlspecialchars($name) ?></h1>
            <p class="profile-email"><?= htmlspecialchars($email) ?></p>
            <span class="profile-tagline"><i class="bi bi-buildings"></i> SDG 11 · Community Connect</span>
        </div>

        <nav class="profile-actions" aria-label="Profile options">
            <div class="actions-label">Account</div>

            <a href="user_edit_profile.php" class="action-link">
                <span class="action-icon"><i class="bi bi-pencil-square"></i></span>
                <span class="action-label">Edit Profile</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>

            <a href="user_change_password.php" class="action-link">
                <span class="action-icon"><i class="bi bi-lock"></i></span>
                <span class="action-label">Change Password</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>

            <a href="user_update_profile.php" class="action-link">
                <span class="action-icon"><i class="bi bi-camera"></i></span>
                <span class="action-label">Update Photo</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>

            <a href="user_settings.php" class="action-link">
                <span class="action-icon"><i class="bi bi-gear"></i></span>
                <span class="action-label">Settings</span>
                <i class="bi bi-chevron-right action-chevron"></i>
            </a>
        </nav>

    </div>

</div>
</div>
</div>

</body>
</html>

<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$userStmt = $conn->prepare('SELECT firstName, lastName, email FROM users WHERE id = ? LIMIT 1');
$userStmt->bind_param('i', $user_id);
$userStmt->execute();
$admin = $userStmt->get_result()->fetch_assoc() ?: [];

$adminName  = trim(($admin['firstName'] ?? '') . ' ' . ($admin['lastName'] ?? ''));
$adminEmail = $admin['email'] ?? '';

function systemSetting($conn, $group, $key)
{
    $stmt = $conn->prepare('
        SELECT setting_value FROM system_settings
        WHERE setting_group = ? AND setting_key = ?
        LIMIT 1
    ');
    $stmt->bind_param('ss', $group, $key);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    return $res['setting_value'] ?? '';
}

function saveSystemSetting($conn, $group, $key, $value)
{
    $check = $conn->prepare('
        SELECT id FROM system_settings
        WHERE setting_group = ? AND setting_key = ?
        LIMIT 1
    ');
    $check->bind_param('ss', $group, $key);
    $check->execute();
    $exists = $check->get_result()->fetch_assoc();

    if ($exists) {
        $stmt = $conn->prepare('
            UPDATE system_settings SET setting_value = ?
            WHERE setting_group = ? AND setting_key = ?
        ');
        $stmt->bind_param('sss', $value, $group, $key);
    } else {
        $stmt = $conn->prepare('
            INSERT INTO system_settings (setting_group, setting_key, setting_value)
            VALUES (?, ?, ?)
        ');
        $stmt->bind_param('sss', $group, $key, $value);
    }

    return $stmt->execute();
}

if (isset($_POST['ajax_save'])) {
    $group = $_POST['group'] ?? '';
    $key   = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';

    $allowedSystem = [
        'notifications' => ['notify_new_user', 'notify_service_join'],
    ];

    if ($group === 'appearance' && $key === 'theme') {
        $value = ($value === 'light') ? 'light' : 'dark';
        $stmt = $conn->prepare('
            INSERT INTO user_settings (user_id, setting_group, setting_key, setting_value)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ');
        $stmt->bind_param('isss', $user_id, $group, $key, $value);
        echo $stmt->execute() ? 'ok' : 'error';
        exit();
    }

    if (!isset($allowedSystem[$group]) || !in_array($key, $allowedSystem[$group], true)) {
        http_response_code(400);
        echo 'invalid';
        exit();
    }

    $value = ($value === '1' || $value === 1) ? '1' : '0';
    echo saveSystemSetting($conn, $group, $key, $value) ? 'ok' : 'error';
    exit();
}

$currentTheme = getTheme($conn, $user_id);

$notificationSettings = [
    [
        'key'   => 'notify_new_user',
        'label' => 'New User Registrations',
        'desc'  => 'Alert when a new user registers on the platform.',
        'value' => systemSetting($conn, 'notifications', 'notify_new_user') ?: '1',
    ],
    [
        'key'   => 'notify_service_join',
        'label' => 'Service Join Requests',
        'desc'  => 'Alert when users apply to join a community service.',
        'value' => systemSetting($conn, 'notifications', 'notify_service_join') ?: '1',
    ],
];

$accountLinks = [
    ['icon' => 'bi-pencil-square', 'label' => 'Edit Profile',     'desc' => 'Update your admin details',      'link' => 'admin_edit_profile.php'],
    ['icon' => 'bi-key',           'label' => 'Change Password',  'desc' => 'Update your account password',   'link' => 'admin_change_password.php'],
    ['icon' => 'bi-camera',        'label' => 'Update Photo',     'desc' => 'Change your profile picture',    'link' => 'admin_update_profile.php'],
];

$quickLinks = [
    ['icon' => 'bi-speedometer2', 'label' => 'Dashboard',        'link' => 'admin_dashboard.php'],
    ['icon' => 'bi-list-check',   'label' => 'Manage Requests',  'link' => 'manage_requests.php'],
    ['icon' => 'bi-grid',         'label' => 'Manage Services',  'link' => 'manage_services.php'],
    ['icon' => 'bi-chat-dots',    'label' => 'View Feedback',    'link' => 'view_feedback.php'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Settings | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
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

.settings-hero p {
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0;
    position: relative;
}

.dark-theme .settings-hero p { color: #94a3b8; }
.light-theme .settings-hero p { color: #64748b; }

.admin-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 1rem;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    position: relative;
}

.dark-theme .admin-chip {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
}

.light-theme .admin-chip {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
}

.admin-chip i { color: #22c55e; }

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

.panel-head i { color: #22c55e; font-size: 1.15rem; }

.panel-head h2 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #22c55e;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(148, 163, 184, 0.15);
}

.info-row:last-of-type { border-bottom: none; }

.info-label {
    font-size: 0.82rem;
    font-weight: 600;
    opacity: 0.65;
    margin-bottom: 2px;
}

.info-value {
    font-size: 0.92rem;
    font-weight: 600;
}

.info-readonly {
    font-size: 0.82rem;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 10px;
    opacity: 0.85;
}

.dark-theme .info-readonly {
    background: rgba(255, 255, 255, 0.04);
    color: #cbd5e1;
}

.light-theme .info-readonly {
    background: #f8fafc;
    color: #475569;
}

.account-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 0.5rem;
}

.account-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0.85rem 1rem;
    border-radius: 14px;
    text-decoration: none;
    transition: 0.2s ease;
}

.dark-theme .account-link {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.06);
    color: #e2e8f0;
}

.light-theme .account-link {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
}

.account-link:hover {
    border-color: rgba(34, 197, 94, 0.35);
    color: #22c55e;
    transform: translateX(3px);
}

.account-link > i:first-child { color: #22c55e; font-size: 1.1rem; flex-shrink: 0; }

.account-link-text strong {
    display: block;
    font-size: 0.88rem;
    font-weight: 700;
    margin-bottom: 2px;
}

.account-link-text span {
    font-size: 0.78rem;
    opacity: 0.7;
}

.account-link > i:last-child {
    margin-left: auto;
    opacity: 0.4;
    flex-shrink: 0;
}

.theme-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.theme-pill {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 1rem;
    border-radius: 14px;
    cursor: pointer;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.22);
    background: transparent;
    color: inherit;
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 600;
}

.dark-theme .theme-pill { color: #cbd5e1; }
.light-theme .theme-pill { color: #475569; }

.theme-pill i { font-size: 1.4rem; color: #22c55e; }

.theme-pill:hover,
.theme-pill.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.theme-pill:hover i,
.theme-pill.active i { color: white; }

.toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 0.9rem 0;
    border-bottom: 1px solid rgba(148, 163, 184, 0.15);
}

.toggle-row:last-child { border-bottom: none; }

.toggle-info strong {
    display: block;
    font-size: 0.88rem;
    font-weight: 700;
    margin-bottom: 3px;
}

.toggle-info span {
    font-size: 0.78rem;
    line-height: 1.45;
}

.dark-theme .toggle-info span { color: #94a3b8; }
.light-theme .toggle-info span { color: #64748b; }

.toggle-switch {
    position: relative;
    width: 48px;
    height: 26px;
    flex-shrink: 0;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    inset: 0;
    border-radius: 999px;
    cursor: pointer;
    transition: 0.2s ease;
}

.dark-theme .toggle-slider { background: rgba(255, 255, 255, 0.12); }
.light-theme .toggle-slider { background: #cbd5e1; }

.toggle-slider::before {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    left: 3px;
    bottom: 3px;
    background: white;
    border-radius: 50%;
    transition: 0.2s ease;
}

.toggle-switch input:checked + .toggle-slider {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
}

.toggle-switch input:checked + .toggle-slider::before {
    transform: translateX(22px);
}

.quick-links {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

.quick-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 1rem 0.5rem;
    border-radius: 16px;
    text-decoration: none;
    text-align: center;
    transition: 0.2s ease;
}

.dark-theme .quick-link {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #e2e8f0;
}

.light-theme .quick-link {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #334155;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}

.quick-link:hover {
    border-color: rgba(34, 197, 94, 0.35);
    color: #22c55e;
    transform: translateY(-2px);
}

.quick-link i { font-size: 1.25rem; color: #22c55e; }
.quick-link span { font-size: 0.78rem; font-weight: 600; }

.save-toast {
    position: fixed;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%) translateY(80px);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    box-shadow: 0 8px 24px rgba(34, 197, 94, 0.35);
    opacity: 0;
    transition: 0.3s ease;
    z-index: 1000;
    pointer-events: none;
}

.save-toast.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

@media (max-width: 640px) {
    .settings-hero h1 { font-size: 1.65rem; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
    .info-row { flex-direction: column; align-items: flex-start; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar">

<a href="admin_profile.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="settings-page">

        <section class="settings-hero">
            <span class="hero-badge"><i class="bi bi-gear"></i> Admin Panel</span>
            <h1>Settings</h1>
            <p>Manage your account preferences and platform notification alerts.</p>
            <?php if ($adminName !== ''): ?>
                <div class="admin-chip">
                    <i class="bi bi-shield-check"></i>
                    <?= htmlspecialchars($adminName) ?>
                </div>
            <?php endif; ?>
        </section>

        <div class="settings-stack">

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-person-circle"></i>
                    <h2>Account</h2>
                </div>

                <div class="info-row">
                    <div>
                        <div class="info-label">Name</div>
                        <div class="info-value"><?= htmlspecialchars($adminName !== '' ? $adminName : 'Admin') ?></div>
                    </div>
                    <span class="info-readonly">Read only</span>
                </div>

                <div class="info-row">
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($adminEmail !== '' ? $adminEmail : 'Not set') ?></div>
                    </div>
                    <span class="info-readonly">Read only</span>
                </div>

                <div class="account-links">
                    <?php foreach ($accountLinks as $link): ?>
                        <a href="<?= htmlspecialchars($link['link']) ?>" class="account-link">
                            <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                            <div class="account-link-text">
                                <strong><?= htmlspecialchars($link['label']) ?></strong>
                                <span><?= htmlspecialchars($link['desc']) ?></span>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-palette"></i>
                    <h2>Appearance</h2>
                </div>

                <div class="theme-grid">
                    <button type="button"
                            class="theme-pill <?= $currentTheme === 'light' ? 'active' : '' ?>"
                            data-theme="light">
                        <i class="bi bi-sun-fill"></i>
                        Light Mode
                    </button>
                    <button type="button"
                            class="theme-pill <?= $currentTheme === 'dark' ? 'active' : '' ?>"
                            data-theme="dark">
                        <i class="bi bi-moon-stars-fill"></i>
                        Dark Mode
                    </button>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-bell"></i>
                    <h2>Platform Notifications</h2>
                </div>

                <?php foreach ($notificationSettings as $setting): ?>
                    <div class="toggle-row">
                        <div class="toggle-info">
                            <strong><?= htmlspecialchars($setting['label']) ?></strong>
                            <span><?= htmlspecialchars($setting['desc']) ?></span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox"
                                   <?= $setting['value'] === '1' ? 'checked' : '' ?>
                                   onchange="saveSetting('notifications', '<?= htmlspecialchars($setting['key']) ?>', this.checked ? '1' : '0')">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>

        <div class="quick-links">
            <?php foreach ($quickLinks as $link): ?>
                <a href="<?= htmlspecialchars($link['link']) ?>" class="quick-link">
                    <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                    <span><?= htmlspecialchars($link['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

    </div>

<div class="save-toast" id="saveToast">
    <i class="bi bi-check-circle-fill"></i> Settings saved
</div>

<script>
(function () {
    let toastTimer;

    window.showToast = function () {
        const toast = document.getElementById('saveToast');
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2000);
    };

    window.saveSetting = function (group, key, value) {
        fetch('admin_settings.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'ajax_save=1&group=' + encodeURIComponent(group) +
                  '&key=' + encodeURIComponent(key) +
                  '&value=' + encodeURIComponent(value)
        })
        .then(function (res) { return res.text(); })
        .then(function (text) {
            if (text.trim() === 'ok') {
                showToast();
            }
        });
    };

    function applyThemeChoice(theme) {
        const bodyClass = theme === 'light' ? 'light-theme' : 'dark-theme';
        document.body.classList.remove('light-theme', 'dark-theme');
        document.body.classList.add(bodyClass);
        localStorage.setItem('theme', bodyClass);

        const icon = document.getElementById('themeIcon');
        if (icon) {
            icon.className = theme === 'light' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
    }

    document.querySelectorAll('.theme-pill').forEach(function (pill) {
        pill.addEventListener('click', function () {
            const theme = pill.dataset.theme;
            document.querySelectorAll('.theme-pill').forEach(function (p) {
                p.classList.remove('active');
            });
            pill.classList.add('active');
            applyThemeChoice(theme);
            saveSetting('appearance', 'theme', theme);
        });
    });
})();
</script>

</body>
</html>

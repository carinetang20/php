<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$userStmt = $conn->prepare('SELECT firstName, lastName, email, phone FROM users WHERE id = ? LIMIT 1');
$userStmt->bind_param('i', $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc() ?: [];

$userName  = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
$userEmail = $user['email'] ?? '';
$userPhone = $user['phone'] ?? '';

function setting($conn, $group, $key, $user_id)
{
    $stmt = $conn->prepare('
        SELECT setting_value
        FROM user_settings
        WHERE user_id = ? AND setting_group = ? AND setting_key = ?
        LIMIT 1
    ');
    $stmt->bind_param('iss', $user_id, $group, $key);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    return $res['setting_value'] ?? '';
}

if (isset($_POST['ajax_save'])) {
    $group = $_POST['group'] ?? '';
    $key   = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';

    $allowedGroups = ['notifications', 'appearance'];
    $allowedKeys = [
        'notifications' => ['service_updates', 'new_events', 'request_updates', 'service_reminders', 'reminder_days'],
        'appearance'    => ['theme'],
    ];

    if (!isset($allowedKeys[$group]) || !in_array($key, $allowedKeys[$group], true)) {
        http_response_code(400);
        echo 'invalid';
        exit();
    }

    if ($group === 'appearance' && $key === 'theme') {
        $value = ($value === 'light') ? 'light' : 'dark';
    }

    if ($group === 'notifications') {
        if ($key === 'reminder_days') {
            $value = in_array((string) $value, ['1', '3', '7'], true) ? (string) $value : '3';
        } else {
            $value = ($value === '1' || $value === 1 || $value === true) ? '1' : '0';
        }
    }

    $stmt = $conn->prepare('
        INSERT INTO user_settings (user_id, setting_group, setting_key, setting_value)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ');
    $stmt->bind_param('isss', $user_id, $group, $key, $value);
    $stmt->execute();

    echo 'ok';
    exit();
}

$currentTheme = getTheme($conn, $user_id);
$serviceUpdates  = setting($conn, 'notifications', 'service_updates', $user_id);
$newEvents       = setting($conn, 'notifications', 'new_events', $user_id);
$requestUpdates  = setting($conn, 'notifications', 'request_updates', $user_id);
$serviceReminders = setting($conn, 'notifications', 'service_reminders', $user_id);
$reminderDays    = setting($conn, 'notifications', 'reminder_days', $user_id);

$accountLinks = [
    ['icon' => 'bi-person-gear',   'label' => 'Edit Profile',     'desc' => 'Update your personal details',     'link' => 'user_edit_profile.php'],
    ['icon' => 'bi-key',           'label' => 'Change Password',  'desc' => 'Update your account password',     'link' => 'user_change_password.php'],
    ['icon' => 'bi-bell',          'label' => 'Notifications',    'desc' => 'View your request status updates', 'link' => 'user_notifications.php'],
];

$notificationSettings = [
    [
        'key'   => 'service_updates',
        'label' => 'Service Updates',
        'desc'  => 'Get notified when new community services are published.',
        'value' => $serviceUpdates !== '' ? $serviceUpdates : '1',
    ],
    [
        'key'   => 'new_events',
        'label' => 'New Events',
        'desc'  => 'Receive alerts about upcoming programmes and events.',
        'value' => $newEvents !== '' ? $newEvents : '1',
    ],
    [
        'key'   => 'request_updates',
        'label' => 'Request Status',
        'desc'  => 'Be notified when your service applications are reviewed.',
        'value' => $requestUpdates !== '' ? $requestUpdates : '1',
    ],
    [
        'key'   => 'service_reminders',
        'label' => 'Service Reminders',
        'desc'  => 'Get reminded before your approved volunteer events.',
        'value' => $serviceReminders !== '' ? $serviceReminders : '1',
    ],
];

$reminderDayOptions = [
    '1' => '1 day before',
    '3' => '3 days before',
    '7' => '7 days before',
];
$selectedReminderDays = in_array($reminderDays, ['1', '3', '7'], true) ? $reminderDays : '3';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings | Community Connect</title>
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

/* Hero */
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
    position: relative;
    margin: 0;
}

.dark-theme .settings-hero p { color: #94a3b8; }
.light-theme .settings-hero p { color: #64748b; }

.user-chip {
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

.dark-theme .user-chip {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
}

.light-theme .user-chip {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
}

.user-chip i { color: #22c55e; }

/* Panels */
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

/* Info rows */
.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(148, 163, 184, 0.15);
}

.info-row:last-child { border-bottom: none; }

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

/* Account links */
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

.account-link > i:first-child {
    color: #22c55e;
    font-size: 1.1rem;
    flex-shrink: 0;
}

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

/* Theme pills */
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

.theme-pill i {
    font-size: 1.4rem;
    color: #22c55e;
}

.theme-pill:hover,
.theme-pill.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.theme-pill:hover i,
.theme-pill.active i { color: white; }

/* Toggle rows */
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

.toggle-switch input:focus + .toggle-slider {
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25);
}

.reminder-select {
    min-width: 150px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 600;
    border: 1px solid rgba(34, 197, 94, 0.25);
    padding: 8px 12px;
}

.dark-theme .reminder-select {
    background: rgba(255, 255, 255, 0.04);
    color: #e2e8f0;
}

.light-theme .reminder-select {
    background: #f8fafc;
    color: #334155;
}







/* Toast */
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
    .info-row { flex-direction: column; align-items: flex-start; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg no-sidebar">

<a href="user_profile.php" class="back-btn">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="settings-page">

    <section class="settings-hero">
        <span class="hero-badge"><i class="bi bi-gear"></i> Preferences</span>
        <h1>Settings</h1>
        <p>Manage your account details, appearance, and notification preferences.</p>
        <?php if ($userName !== ''): ?>
            <div class="user-chip">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($userName) ?>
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
                    <div class="info-label">Full Name</div>
                    <div class="info-value"><?= htmlspecialchars($userName !== '' ? $userName : 'Not set') ?></div>
                </div>
                <span class="info-readonly">Read only</span>
            </div>

            <div class="info-row">
                <div>
                    <div class="info-label">Email</div>
                    <div class="info-value"><?= htmlspecialchars($userEmail !== '' ? $userEmail : 'Not set') ?></div>
                </div>
                <span class="info-readonly">Read only</span>
            </div>

            <?php if ($userPhone !== ''): ?>
                <div class="info-row">
                    <div>
                        <div class="info-label">Phone</div>
                        <div class="info-value"><?= htmlspecialchars($userPhone) ?></div>
                    </div>
                    <span class="info-readonly">Read only</span>
                </div>
            <?php endif; ?>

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
                        data-theme="light"
                        id="themeLight">
                    <i class="bi bi-sun-fill"></i>
                    Light Mode
                </button>
                <button type="button"
                        class="theme-pill <?= $currentTheme === 'dark' ? 'active' : '' ?>"
                        data-theme="dark"
                        id="themeDark">
                    <i class="bi bi-moon-stars-fill"></i>
                    Dark Mode
                </button>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <i class="bi bi-bell"></i>
                <h2>Notifications</h2>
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

            <div class="toggle-row">
                <div class="toggle-info">
                    <strong>Reminder Timing</strong>
                    <span>How many days before an approved service should we remind you?</span>
                </div>
                <select class="form-select form-select-sm reminder-select"
                        onchange="saveSetting('notifications', 'reminder_days', this.value)">
                    <?php foreach ($reminderDayOptions as $value => $label): ?>
                        <option value="<?= htmlspecialchars($value) ?>" <?= $selectedReminderDays === $value ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

    </div>

</div>

<div class="save-toast" id="saveToast">
    <i class="bi bi-check-circle-fill"></i> Settings saved
</div>

<?php include "../includes/footer.php"; ?>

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
        fetch('user_settings.php', {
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

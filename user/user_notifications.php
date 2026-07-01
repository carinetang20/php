<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";
require_once "../includes/request_notifications.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

if (isset($_GET['mark_read'])) {
    $notificationId = (int) $_GET['mark_read'];
    $notifStmt = $conn->prepare('
        SELECT n.type, n.feedback_id, r.status AS request_status
        FROM user_notifications n
        LEFT JOIN requests r ON r.id = n.request_id
        WHERE n.id = ? AND n.user_id = ?
        LIMIT 1
    ');
    $notifStmt->bind_param('ii', $notificationId, $user_id);
    $notifStmt->execute();
    $notifRow = $notifStmt->get_result()->fetch_assoc();

    markNotificationRead($conn, $user_id, $notificationId);

    $redirect = $notifRow
        ? notificationLinkForType(
            (string) $notifRow['type'],
            (string) ($notifRow['request_status'] ?? ''),
            isset($notifRow['feedback_id']) ? (int) $notifRow['feedback_id'] : null
        )
        : 'user_notifications.php';

    header('Location: ' . $redirect);
    exit();
}

if (isset($_GET['mark_all'])) {
    markAllNotificationsRead($conn, $user_id);
    header('Location: user_notifications.php');
    exit();
}

bootstrapUserRequestNotifications($conn, $user_id);

$activeFilter = trim($_GET['filter'] ?? 'all');
$allowedFilters = ['all', 'updates', 'pending', 'approved', 'rejected', 'reminders'];
if (!in_array($activeFilter, $allowedFilters, true)) {
    $activeFilter = 'all';
}

$notifications = fetchUserNotifications($conn, $user_id, $activeFilter === 'all' ? null : $activeFilter);
$counts = userNotificationCounts($conn, $user_id);

$filters = [
    'all'      => 'All',
    'updates'  => 'Updates',
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
    'reminders'=> 'Reminders',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.notif-page {
    max-width: 940px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

.notif-hero {
    border-radius: 24px;
    padding: 2rem 1.75rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .notif-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .notif-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.notif-hero::before {
    content: "";
    position: absolute;
    top: -60px;
    right: -60px;
    width: 180px;
    height: 180px;
    background: rgba(34, 197, 94, 0.12);
    filter: blur(70px);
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
    margin-bottom: 0.85rem;
    position: relative;
}

.notif-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.notif-hero p {
    font-size: 0.92rem;
    line-height: 1.6;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .notif-hero p { color: #94a3b8; }
.light-theme .notif-hero p { color: #64748b; }

.notif-stats {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-top: 1.25rem;
    position: relative;
}

.notif-stat strong {
    display: block;
    font-size: 1.35rem;
    font-weight: 800;
    color: #22c55e;
    line-height: 1;
}

.notif-stat span {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.7;
}

.notif-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.mark-all-btn {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
    text-decoration: none;
}

.mark-all-btn:hover { color: #16a34a; }

.filter-bar {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}

.filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    border: 1px solid rgba(34, 197, 94, 0.25);
    background: transparent;
    color: inherit;
    cursor: pointer;
    transition: 0.2s ease;
    text-decoration: none;
}

.dark-theme .filter-btn { color: #cbd5e1; }
.light-theme .filter-btn { color: #475569; }

.filter-btn:hover,
.filter-btn.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.filter-count {
    font-size: 0.72rem;
    padding: 1px 7px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.2);
}

.filter-btn:not(.active) .filter-count {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.notif-feed {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 2rem;
}

.notif-item {
    display: flex;
    gap: 14px;
    padding: 1.15rem 1.25rem;
    border-radius: 16px;
    text-decoration: none;
    color: inherit;
    transition: 0.2s ease;
    align-items: flex-start;
    position: relative;
}

.dark-theme .notif-item {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .notif-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
}

.notif-item.unread {
    border-color: rgba(34, 197, 94, 0.35);
}

.notif-item:hover {
    border-color: rgba(34, 197, 94, 0.35);
    transform: translateX(4px);
    color: inherit;
}

.notif-item.approved .notif-icon,
.notif-item.reminder .notif-icon {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.notif-item.pending .notif-icon {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.notif-item.rejected .notif-icon {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
}

.notif-item.feedback .notif-icon {
    background: rgba(59, 130, 246, 0.12);
    color: #3b82f6;
}

.notif-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
}

.notif-body { flex: 1; min-width: 0; }

.notif-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 4px;
    flex-wrap: wrap;
}

.notif-title {
    font-size: 0.95rem;
    font-weight: 700;
    line-height: 1.35;
}

.notif-badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
    flex-shrink: 0;
}

.notif-item.approved .notif-badge,
.notif-item.reminder .notif-badge {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.notif-item.pending .notif-badge {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.notif-item.rejected .notif-badge {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
}

.notif-item.feedback .notif-badge {
    background: rgba(59, 130, 246, 0.12);
    color: #3b82f6;
}

.notif-message {
    font-size: 0.86rem;
    line-height: 1.55;
    margin-bottom: 8px;
}

.dark-theme .notif-message { color: #94a3b8; }
.light-theme .notif-message { color: #64748b; }

.notif-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 0.78rem;
    opacity: 0.65;
}

.notif-meta i { color: #22c55e; }

.unread-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    position: absolute;
    top: 16px;
    right: 16px;
}

.empty-card {
    border-radius: 20px;
    padding: 3rem 1.5rem;
    text-align: center;
    margin-bottom: 2rem;
}

.dark-theme .empty-card {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .empty-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.empty-icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 16px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.btn-notif {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

@media (max-width: 576px) {
    .notif-hero h1 { font-size: 1.65rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="notif-page">

    <section class="notif-hero">
        <span class="hero-badge"><i class="bi bi-bell"></i> Activity Updates</span>
        <h1>Notifications</h1>
        <p>Track application updates, approval decisions, and reminders for your upcoming approved services.</p>
        <div class="notif-stats">
            <div class="notif-stat">
                <strong><?= (int) $counts['all'] ?></strong>
                <span>Total</span>
            </div>
            <div class="notif-stat">
                <strong><?= (int) $counts['unread'] ?></strong>
                <span>Unread</span>
            </div>
            <div class="notif-stat">
                <strong><?= (int) $counts['reminders'] ?></strong>
                <span>Reminders</span>
            </div>
        </div>
    </section>

    <?php if ($counts['unread'] > 0): ?>
        <div class="notif-toolbar">
            <div></div>
            <a href="user_notifications.php?mark_all=1" class="mark-all-btn">
                <i class="bi bi-check2-all me-1"></i>Mark all as read
            </a>
        </div>
    <?php endif; ?>

    <div class="filter-bar">
        <?php foreach ($filters as $key => $label): ?>
            <a href="user_notifications.php?filter=<?= urlencode($key) ?>"
               class="filter-btn <?= $activeFilter === $key ? 'active' : '' ?>">
                <?= htmlspecialchars($label) ?>
                <span class="filter-count"><?= (int) ($counts[$key] ?? 0) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (count($notifications) > 0): ?>

        <div class="notif-feed">
            <?php foreach ($notifications as $notif):
                $meta = notificationDisplayMeta((string) $notif['type'], (string) ($notif['request_status'] ?? ''));
                $statusClass = $meta['status'];
                $isUnread = (int) ($notif['is_read'] ?? 0) === 0;
            ?>
                <a href="user_notifications.php?mark_read=<?= (int) $notif['id'] ?>&filter=<?= urlencode($activeFilter) ?>"
                   class="notif-item <?= htmlspecialchars($statusClass) ?><?= $isUnread ? ' unread' : '' ?>">

                    <?php if ($isUnread): ?>
                        <span class="unread-dot" aria-hidden="true"></span>
                    <?php endif; ?>

                    <div class="notif-icon">
                        <i class="bi <?= htmlspecialchars($meta['icon']) ?>"></i>
                    </div>

                    <div class="notif-body">
                        <div class="notif-top">
                            <div class="notif-title"><?= htmlspecialchars($notif['title']) ?></div>
                            <span class="notif-badge"><?= htmlspecialchars($meta['badge']) ?></span>
                        </div>
                        <p class="notif-message"><?= htmlspecialchars($notif['message']) ?></p>
                        <div class="notif-meta">
                            <span><i class="bi bi-clock me-1"></i><?= date('j M Y, g:i A', strtotime($notif['created_at'])) ?></span>
                            <?php if (!empty($notif['event_date']) && $notif['event_date'] !== '0000-00-00'): ?>
                                <span><i class="bi bi-calendar-event me-1"></i>Event: <?= date('j M Y', strtotime($notif['event_date'])) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($notif['location'])): ?>
                                <span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($notif['location']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    <?php elseif ($counts['all'] > 0): ?>

        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-bell"></i></div>
            <h4>No <?= htmlspecialchars($filters[$activeFilter] ?? 'matching') ?> notifications</h4>
            <p>
                <?php if ($activeFilter === 'reminders'): ?>
                    Service reminders appear here before your approved events. None are scheduled right now.
                <?php else: ?>
                    Nothing matches this filter yet. Try another category or check back later.
                <?php endif; ?>
            </p>
            <?php if ($activeFilter !== 'all'): ?>
                <a href="user_notifications.php?filter=all" class="btn-notif">
                    <i class="bi bi-grid"></i> View all notifications
                </a>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-bell-slash"></i></div>
            <h4>No notifications yet</h4>
            <p>Application updates and service reminders will appear here once you join a programme.</p>
            <a href="services.php" class="btn-notif">
                <i class="bi bi-grid"></i> Browse Services
            </a>
        </div>

    <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>

</body>
</html>

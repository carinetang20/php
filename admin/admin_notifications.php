<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$result = $conn->query('
    SELECT id, title, message, type, is_read, created_at
    FROM admin_notifications
    ORDER BY created_at DESC
');

$notifications = [];
$counts = [
    'all'     => 0,
    'unread'  => 0,
    'info'    => 0,
    'success' => 0,
    'warning' => 0,
    'danger'  => 0,
];

$icons = [
    'info'    => 'bi-info-circle-fill',
    'success' => 'bi-check-circle-fill',
    'warning' => 'bi-exclamation-triangle-fill',
    'danger'  => 'bi-x-circle-fill',
];

$typeLabels = [
    'info'    => 'Info',
    'success' => 'Success',
    'warning' => 'Warning',
    'danger'  => 'Alert',
];

$cssTypes = [
    'info'    => 'info',
    'success' => 'approved',
    'warning' => 'pending',
    'danger'  => 'rejected',
];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $type = strtolower(trim($row['type'] ?? 'info'));
        if (!isset($counts[$type])) {
            $type = 'info';
        }

        $isUnread = (int) ($row['is_read'] ?? 0) === 0;

        $counts['all']++;
        $counts[$type]++;
        if ($isUnread) {
            $counts['unread']++;
        }

        $notifications[] = [
            'id'         => (int) $row['id'],
            'title'      => $row['title'],
            'message'    => $row['message'],
            'type'       => $type,
            'css_type'   => $cssTypes[$type] ?? 'info',
            'type_label' => $typeLabels[$type] ?? 'Info',
            'is_unread'  => $isUnread,
            'created_at' => $row['created_at'],
            'icon'       => $icons[$type] ?? $icons['info'],
        ];
    }
}

$filters = [
    'all'     => 'All',
    'unread'  => 'Unread',
    'info'    => 'Info',
    'success' => 'Success',
    'warning' => 'Warning',
    'danger'  => 'Alerts',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications | Community Connect Admin</title>

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.main-content .notif-page {
    max-width: 780px;
    margin: 0 auto;
    padding: 0 0 2rem;
}

/* Hero */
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
    font-family: var(--font-display, 'Outfit', sans-serif);
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.notif-hero p {
    font-size: 0.92rem;
    line-height: 1.6;
    max-width: 460px;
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

/* Filters */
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

/* Feed */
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
    color: inherit;
    transition: 0.2s ease;
    align-items: flex-start;
}

.notif-item.hidden { display: none; }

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

.notif-item.approved .notif-icon {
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

.notif-item.info .notif-icon {
    background: rgba(59, 130, 246, 0.12);
    color: #3b82f6;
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

.notif-badges {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    flex-shrink: 0;
}

.notif-badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
}

.notif-item.approved .notif-badge.type-badge {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.notif-item.pending .notif-badge.type-badge {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.notif-item.rejected .notif-badge.type-badge {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
}

.notif-item.info .notif-badge.type-badge {
    background: rgba(59, 130, 246, 0.12);
    color: #3b82f6;
}

.notif-badge.new-badge {
    background: rgba(34, 197, 94, 0.15);
    color: #22c55e;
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

/* Empty */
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

.empty-card h4 {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.empty-card p {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1.25rem;
}

.dark-theme .empty-card p { color: #94a3b8; }
.light-theme .empty-card p { color: #64748b; }

.no-filter-results {
    display: none;
    text-align: center;
    padding: 2.5rem 1rem;
    border-radius: 16px;
    margin-bottom: 2rem;
}

.no-filter-results.show { display: block; }

.dark-theme .no-filter-results {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #94a3b8;
}

.light-theme .no-filter-results {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #64748b;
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
    transition: 0.2s ease;
}

.btn-notif:hover { color: white; filter: brightness(1.05); }

@media (max-width: 576px) {
    .notif-hero h1 { font-size: 1.65rem; }
    .notif-top { flex-direction: column; gap: 6px; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

<div class="notif-page">

    <section class="notif-hero">
        <span class="hero-badge"><i class="bi bi-bell"></i> Admin Alerts</span>
        <h1>Notifications</h1>
        <p>Stay on top of system updates, new requests, and important platform activity.</p>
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
                <strong><?= (int) $counts['warning'] ?></strong>
                <span>Warnings</span>
            </div>
            <div class="notif-stat">
                <strong><?= (int) $counts['success'] ?></strong>
                <span>Success</span>
            </div>
        </div>
    </section>

    <?php if (count($notifications) > 0): ?>

        <div class="filter-bar" id="filterBar">
            <?php foreach ($filters as $key => $label): ?>
                <button type="button"
                        class="filter-btn <?= $key === 'all' ? 'active' : '' ?>"
                        data-filter="<?= htmlspecialchars($key) ?>">
                    <?= htmlspecialchars($label) ?>
                    <span class="filter-count"><?= (int) $counts[$key] ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="notif-feed" id="notifFeed">
            <?php foreach ($notifications as $notif): ?>
                <article class="notif-item <?= htmlspecialchars($notif['css_type']) ?><?= $notif['is_unread'] ? ' unread' : '' ?>"
                         data-status="<?= htmlspecialchars($notif['type']) ?>"
                         data-unread="<?= $notif['is_unread'] ? '1' : '0' ?>">

                    <div class="notif-icon">
                        <i class="bi <?= htmlspecialchars($notif['icon']) ?>"></i>
                    </div>

                    <div class="notif-body">
                        <div class="notif-top">
                            <div class="notif-title"><?= htmlspecialchars($notif['title']) ?></div>
                            <div class="notif-badges">
                                <span class="notif-badge type-badge"><?= htmlspecialchars($notif['type_label']) ?></span>
                                <?php if ($notif['is_unread']): ?>
                                    <span class="notif-badge new-badge">New</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="notif-message"><?= htmlspecialchars($notif['message']) ?></p>
                        <div class="notif-meta">
                            <span><i class="bi bi-clock me-1"></i><?= date('j M Y, g:i A', strtotime($notif['created_at'])) ?></span>
                            <?php if (!$notif['is_unread']): ?>
                                <span><i class="bi bi-check2 me-1"></i>Read</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="no-filter-results" id="noFilterResults">
            <i class="bi bi-funnel fs-3 d-block mb-2" style="color:#22c55e;"></i>
            <h5>No notifications in this category</h5>
            <p>Try selecting a different filter above.</p>
        </div>

    <?php else: ?>

        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-bell-slash"></i></div>
            <h4>No notifications yet</h4>
            <p>System alerts and platform updates will appear here when there is activity to review.</p>
            <a href="admin_dashboard.php" class="btn-notif">
                <i class="bi bi-speedometer2"></i> Back to Dashboard
            </a>
        </div>

    <?php endif; ?>

</div>

</div>
</div>

<?php if (count($notifications) > 0): ?>
<script>
(function () {
    const buttons = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.notif-item');
    const noResults = document.getElementById('noFilterResults');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = btn.dataset.filter;

            buttons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            let visible = 0;

            items.forEach(function (item) {
                let match = false;

                if (filter === 'all') {
                    match = true;
                } else if (filter === 'unread') {
                    match = item.dataset.unread === '1';
                } else {
                    match = item.dataset.status === filter;
                }

                item.classList.toggle('hidden', !match);
                if (match) {
                    visible++;
                }
            });

            noResults.classList.toggle('show', visible === 0);
        });
    });
})();
</script>
<?php endif; ?>

</body>
</html>

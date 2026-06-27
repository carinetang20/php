<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$query = $conn->prepare("
    SELECT
        r.id,
        r.status,
        r.created_at,
        s.title,
        s.event_date
    FROM requests r
    JOIN services s ON r.service_id = s.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();

$notifications = [];
$counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];

while ($row = $result->fetch_assoc()) {
    $status = strtolower(trim($row['status']));
    if (!isset($counts[$status])) {
        $status = 'pending';
    }

    $counts['all']++;
    $counts[$status]++;

    $messages = [
        'approved' => 'Your volunteer application has been approved. You are confirmed for this programme.',
        'rejected' => 'Your application was not approved this time. You may apply for other programmes.',
        'pending'  => 'Your application is awaiting review by the admin team.',
    ];

    $icons = [
        'approved' => 'bi-check-circle-fill',
        'rejected' => 'bi-x-circle-fill',
        'pending'  => 'bi-hourglass-split',
    ];

    $notifications[] = [
        'id'         => (int) $row['id'],
        'title'      => $row['title'],
        'status'     => $status,
        'created_at' => $row['created_at'],
        'event_date' => $row['event_date'],
        'message'    => $messages[$status] ?? $messages['pending'],
        'icon'       => $icons[$status] ?? $icons['pending'],
    ];
}

$filters = [
    'all'      => 'All',
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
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
    max-width: 780px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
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
    font-family: 'Outfit', sans-serif;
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
    text-decoration: none;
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

.notif-item:hover {
    border-color: rgba(34, 197, 94, 0.35);
    transform: translateX(4px);
    color: inherit;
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

.notif-item.approved .notif-badge {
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

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="notif-page">

    <section class="notif-hero">
        <span class="hero-badge"><i class="bi bi-bell"></i> Activity Updates</span>
        <h1>Notifications</h1>
        <p>Track the status of your volunteer applications and stay up to date with programme decisions.</p>
        <div class="notif-stats">
            <div class="notif-stat">
                <strong><?= (int) $counts['all'] ?></strong>
                <span>Total</span>
            </div>
            <div class="notif-stat">
                <strong><?= (int) $counts['pending'] ?></strong>
                <span>Pending</span>
            </div>
            <div class="notif-stat">
                <strong><?= (int) $counts['approved'] ?></strong>
                <span>Approved</span>
            </div>
            <div class="notif-stat">
                <strong><?= (int) $counts['rejected'] ?></strong>
                <span>Rejected</span>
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
            <?php foreach ($notifications as $notif):
                $statusLink = $notif['status'] === 'approved' ? 'approved.php'
                    : ($notif['status'] === 'rejected' ? 'rejected.php' : 'pending.php');
            ?>
                <a href="<?= htmlspecialchars($statusLink) ?>"
                   class="notif-item <?= htmlspecialchars($notif['status']) ?>"
                   data-status="<?= htmlspecialchars($notif['status']) ?>">

                    <div class="notif-icon">
                        <i class="bi <?= htmlspecialchars($notif['icon']) ?>"></i>
                    </div>

                    <div class="notif-body">
                        <div class="notif-top">
                            <div class="notif-title"><?= htmlspecialchars($notif['title']) ?></div>
                            <span class="notif-badge"><?= ucfirst(htmlspecialchars($notif['status'])) ?></span>
                        </div>
                        <p class="notif-message"><?= htmlspecialchars($notif['message']) ?></p>
                        <div class="notif-meta">
                            <span><i class="bi bi-clock me-1"></i><?= date('j M Y, g:i A', strtotime($notif['created_at'])) ?></span>
                            <?php if (!empty($notif['event_date'])): ?>
                                <span><i class="bi bi-calendar-event me-1"></i>Event: <?= date('j M Y', strtotime($notif['event_date'])) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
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
            <p>Your application updates will appear here once you join a community service programme.</p>
            <a href="services.php" class="btn-notif">
                <i class="bi bi-grid"></i> Browse Services
            </a>
        </div>

    <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>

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
                const match = filter === 'all' || item.dataset.status === filter;
                item.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            noResults.classList.toggle('show', visible === 0);
        });
    });
})();
</script>
<?php endif; ?>

</body>
</html>

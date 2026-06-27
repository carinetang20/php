<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$stmt = $conn->prepare("
    SELECT
        r.id,
        r.status,
        r.created_at,
        s.title,
        s.location,
        s.event_date,
        s.start_time,
        s.end_time,
        s.category,
        s.image
    FROM requests r
    JOIN services s ON s.id = r.service_id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
$counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];

while ($row = $result->fetch_assoc()) {
    $status = strtolower(trim($row['status']));
    if (!isset($counts[$status])) {
        $status = 'pending';
    }

    $counts['all']++;
    $counts[$status]++;

    $img = trim($row['image'] ?? '');
    if ($img !== '') {
        $imgPath = (strpos($img, 'uploads/') === 0 || strpos($img, 'uploads\\') === 0)
            ? '../' . $img
            : '../uploads/' . basename($img);
    } else {
        $imgPath = '../uploads/default.jpg';
    }

    $requests[] = [
        'id'         => (int) $row['id'],
        'title'      => $row['title'],
        'status'     => $status,
        'created_at' => $row['created_at'],
        'location'   => $row['location'],
        'event_date' => $row['event_date'],
        'start_time' => $row['start_time'],
        'end_time'   => $row['end_time'],
        'category'   => $row['category'],
        'image'      => $imgPath,
    ];
}

$filters = [
    'all'      => 'All',
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];

$statusLabels = [
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];

$statusIcons = [
    'pending'  => 'bi-hourglass-split',
    'approved' => 'bi-check-circle-fill',
    'rejected' => 'bi-x-circle-fill',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Requests | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.requests-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 52px 1.25rem 0;
}

/* Hero */
.requests-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .requests-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .requests-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.requests-hero::before {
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
    margin-bottom: 0.85rem;
    position: relative;
}

.requests-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.requests-hero p {
    font-size: 0.92rem;
    line-height: 1.6;
    max-width: 480px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .requests-hero p { color: #94a3b8; }
.light-theme .requests-hero p { color: #64748b; }

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-top: 1.25rem;
    position: relative;
}

.hero-stat strong {
    display: block;
    font-size: 1.35rem;
    font-weight: 800;
    line-height: 1;
}

.hero-stat span {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.7;
}

.hero-stat.all strong { color: #3b82f6; }
.hero-stat.pending strong { color: #f59e0b; }
.hero-stat.approved strong { color: #22c55e; }
.hero-stat.rejected strong { color: #ef4444; }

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
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.filter-btn:hover .filter-count,
.filter-btn.active .filter-count {
    background: rgba(255, 255, 255, 0.28);
    color: #ffffff;
}

/* Request cards */
.requests-list {
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin-bottom: 2rem;
}

.request-card {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 0;
    border-radius: 20px;
    overflow: hidden;
    transition: 0.2s ease;
    min-height: 180px;
}

.request-card.hidden { display: none; }

.dark-theme .request-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .request-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.request-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
    transform: translateY(-2px);
}

.request-thumb {
    width: 100%;
    height: 100%;
    min-height: 180px;
    object-fit: cover;
    display: block;
}

.request-body {
    padding: 1.35rem 1.5rem;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.request-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.request-title {
    font-size: 1.2rem;
    font-weight: 700;
    line-height: 1.35;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    white-space: nowrap;
    flex-shrink: 0;
}

.status-badge.pending {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.status-badge.approved {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.status-badge.rejected {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
}

.category-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    margin-bottom: 12px;
    width: fit-content;
}

.request-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 20px;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.dark-theme .request-meta { color: #94a3b8; }
.light-theme .request-meta { color: #64748b; }

.request-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.request-meta i { color: #22c55e; }

.request-applied {
    font-size: 0.85rem;
    opacity: 0.7;
    margin-top: 4px;
}

/* Empty states */
.empty-card,
.no-filter-results {
    border-radius: 20px;
    padding: 3rem 1.5rem;
    text-align: center;
    margin-bottom: 2rem;
}

.dark-theme .empty-card,
.dark-theme .no-filter-results {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .empty-card,
.light-theme .no-filter-results {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.no-filter-results { display: none; }
.no-filter-results.show { display: block; }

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

.empty-card h4,
.no-filter-results h5 {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.empty-card p,
.no-filter-results p {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.dark-theme .empty-card p,
.dark-theme .no-filter-results p { color: #94a3b8; }
.light-theme .empty-card p,
.light-theme .no-filter-results p { color: #64748b; }

.btn-requests {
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

.btn-requests:hover { color: white; filter: brightness(1.05); }

@media (max-width: 576px) {
    .requests-hero h1 { font-size: 1.65rem; }
    .request-card {
        grid-template-columns: 1fr;
        min-height: 0;
    }
    .request-thumb {
        width: 100%;
        height: 180px;
        min-height: 180px;
    }
    .request-body {
        padding: 1.15rem 1.25rem 1.25rem;
    }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include "user_sidebar.php"; ?>
<div class="main-content">
<div class="requests-page">

    <section class="requests-hero">
        <span class="hero-badge"><i class="bi bi-list-check"></i> Application Tracker</span>
        <h1>My Requests</h1>
        <p>Track the status of every community service you have applied for.</p>
        <div class="hero-stats">
            <div class="hero-stat all">
                <strong><?= (int) $counts['all'] ?></strong>
                <span>Total</span>
            </div>
            <div class="hero-stat pending">
                <strong><?= (int) $counts['pending'] ?></strong>
                <span>Pending</span>
            </div>
            <div class="hero-stat approved">
                <strong><?= (int) $counts['approved'] ?></strong>
                <span>Approved</span>
            </div>
            <div class="hero-stat rejected">
                <strong><?= (int) $counts['rejected'] ?></strong>
                <span>Rejected</span>
            </div>
        </div>
    </section>

    <?php if (count($requests) > 0): ?>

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

        <div class="requests-list" id="requestsList">
            <?php foreach ($requests as $req): ?>
                <article class="request-card <?= htmlspecialchars($req['status']) ?>"
                         data-status="<?= htmlspecialchars($req['status']) ?>">

                    <img src="<?= htmlspecialchars($req['image']) ?>"
                         alt=""
                         class="request-thumb">

                    <div class="request-body">
                        <div class="request-top">
                            <div class="request-title"><?= htmlspecialchars($req['title']) ?></div>
                            <span class="status-badge <?= htmlspecialchars($req['status']) ?>">
                                <i class="bi <?= htmlspecialchars($statusIcons[$req['status']] ?? 'bi-circle') ?>"></i>
                                <?= htmlspecialchars($statusLabels[$req['status']] ?? ucfirst($req['status'])) ?>
                            </span>
                        </div>

                        <span class="category-badge"><?= htmlspecialchars($req['category']) ?></span>

                        <div class="request-meta">
                            <span><i class="bi bi-geo-alt"></i><?= htmlspecialchars($req['location']) ?></span>
                            <span><i class="bi bi-calendar-event"></i><?= date('j M Y', strtotime($req['event_date'])) ?></span>
                            <span>
                                <i class="bi bi-clock"></i>
                                <?= date('g:i A', strtotime($req['start_time'])) ?> – <?= date('g:i A', strtotime($req['end_time'])) ?>
                            </span>
                        </div>

                        <div class="request-applied">
                            Applied <?= date('j M Y, g:i A', strtotime($req['created_at'])) ?>
                            · Request #<?= (int) $req['id'] ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="no-filter-results" id="noFilterResults">
            <i class="bi bi-funnel fs-3 d-block mb-2" style="color:#22c55e;"></i>
            <h5>No requests in this category</h5>
            <p>Try selecting a different filter above.</p>
        </div>

    <?php else: ?>

        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
            <h4>No requests yet</h4>
            <p>You have not applied for any community services yet. Browse available programmes and join one to get started.</p>
            <a href="services.php" class="btn-requests">
                <i class="bi bi-grid"></i> Browse Services
            </a>
        </div>

    <?php endif; ?>

</div>
<?php include "../includes/footer.php"; ?>
</div>

<?php if (count($requests) > 0): ?>
<script>
(function () {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.request-card');
    const noResults = document.getElementById('noFilterResults');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = btn.dataset.filter;

            buttons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            let visible = 0;

            cards.forEach(function (card) {
                const match = filter === 'all' || card.dataset.status === filter;
                card.classList.toggle('hidden', !match);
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

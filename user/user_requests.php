<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";
include "../includes/status_requests.php";
require_once "../includes/request_notifications.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

bootstrapUserRequestNotifications($conn, $user_id);

$requestData = fetchAllUserRequests($conn, $user_id);
$requests    = $requestData['requests'];
$counts      = $requestData['counts'];

$filters = [
    'all'      => 'All',
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];

$showSubmitSuccess = isset($_GET['submitted']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Requests | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../includes/user_request_cards.css">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.requests-page {
    max-width: 1320px;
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
    max-width: 600px;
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
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include "user_sidebar.php"; ?>
<div class="main-content">
<div class="requests-page">

    <section class="requests-hero">
        <span class="hero-badge"><i class="bi bi-clipboard-check"></i> Application Tracker</span>
        <h1>My Requests</h1>
        <p>Track every community service you have applied for. Expand any card to view full event and application details.</p>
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

        <div class="ur-list" id="requestsList">
            <?php renderUserRequestCards($requests); ?>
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
<script src="../includes/request_card_toggle.js" defer></script>
<script>
(function () {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.ur-card');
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

<?php if ($showSubmitSuccess): ?>
<script>
(function () {
    function showSubmitSuccessDialog() {
        if (typeof window.ccAlert !== 'function') {
            return;
        }

        window.ccAlert(
            'Your application has been submitted successfully. An administrator will review it and you will receive a notification when your status is updated.',
            {
                title: 'Application Submitted!',
                variant: 'success',
                icon: 'bi-clipboard-check-fill',
                confirmText: 'Got it'
            }
        );
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', showSubmitSuccessDialog);
    } else {
        showSubmitSuccessDialog();
    }

    if (window.history.replaceState) {
        const url = new URL(window.location.href);
        url.searchParams.delete('submitted');
        window.history.replaceState({}, '', url);
    }
})();
</script>
<?php endif; ?>

</body>
</html>

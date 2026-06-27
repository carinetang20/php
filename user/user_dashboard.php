<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['name'] ?? 'User');
$theme = getTheme($conn, $user_id);

try {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $totalRequests = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id = ? AND status = 'approved'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $totalApproved = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id = ? AND status = 'pending'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $totalPending = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id = ? AND status = 'rejected'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $totalRejected = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    $stmt->close();

    if ($totalRequests > 0) {
        $approvedPercent = round(($totalApproved / $totalRequests) * 100);
        $pendingPercent  = round(($totalPending / $totalRequests) * 100);
        $rejectedPercent = round(($totalRejected / $totalRequests) * 100);
    } else {
        $approvedPercent = $pendingPercent = $rejectedPercent = 0;
    }

    $stmt = $conn->prepare("
        SELECT s.*, r.status
        FROM requests r
        INNER JOIN services s ON r.service_id = s.id
        WHERE r.user_id = ?
        AND r.status IN ('approved','pending')
        AND s.event_date >= CURDATE()
        ORDER BY s.event_date ASC
        LIMIT 6
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $upcomingServices = $stmt->get_result();

    $featured = $conn->query("
        SELECT id, title, description, image, event_date
        FROM services
        ORDER BY event_date ASC
        LIMIT 8
    ");
} catch (Exception $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

$firstName = explode(' ', $user_name)[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Community Connect</title>

<style>
.page-wrap {
    max-width: 1140px;
    margin: 0 auto;
    padding: 52px 1rem 3rem;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 1.5rem;
}

.top-greeting {
    font-size: 0.9rem;
    opacity: 0.7;
}

.top-bar h1 {
    font-size: 1.65rem;
    font-weight: 700;
    margin: 4px 0 0;
}

.icon-btn {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    text-decoration: none;
    position: relative;
    transition: 0.2s ease;
}

.dark-theme .icon-btn {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #f1f5f9;
}

.light-theme .icon-btn {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #0f172a;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
}

.icon-btn:hover {
    transform: translateY(-2px);
    color: #22c55e;
}

.notif-dot {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
}

.hero-card {
    border-radius: 20px;
    padding: 1.75rem;
    margin-bottom: 1.75rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.dark-theme .hero-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .hero-card {
    background: linear-gradient(135deg, #ffffff, #f0fdf4);
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    margin-bottom: 10px;
}

.hero-card h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.hero-card p {
    margin: 0;
    max-width: 520px;
    line-height: 1.6;
    font-size: 0.92rem;
}

.dark-theme .hero-card p { color: #94a3b8; }
.light-theme .hero-card p { color: #64748b; }

.hero-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 1.25rem;
}

.btn-primary-dash,
.btn-outline-dash {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.btn-primary-dash {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border: none;
}

.btn-primary-dash:hover { color: white; filter: brightness(1.05); }

.btn-outline-dash {
    border: 1px solid rgba(34, 197, 94, 0.3);
    color: #22c55e;
    background: rgba(34, 197, 94, 0.08);
}

.btn-outline-dash:hover {
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
}

.hero-icon {
    width: 72px;
    height: 72px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    flex-shrink: 0;
}

.section-head {
    margin-bottom: 1rem;
}

.section-head h3 {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 2rem;
}

.stat-card {
    border-radius: 16px;
    padding: 1.1rem 1.25rem;
    text-decoration: none;
    color: inherit;
    transition: 0.2s ease;
}

.dark-theme .stat-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.stat-card:hover {
    transform: translateY(-3px);
    border-color: rgba(34, 197, 94, 0.35);
}

.stat-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    margin-bottom: 12px;
}

.stat-card.total .stat-icon { background: rgba(59, 130, 246, 0.12); color: #3b82f6; }
.stat-card.approved .stat-icon { background: rgba(34, 197, 94, 0.12); color: #22c55e; }
.stat-card.pending .stat-icon { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }
.stat-card.rejected .stat-icon { background: rgba(239, 68, 68, 0.12); color: #ef4444; }

.stat-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 0.82rem;
    font-weight: 600;
    opacity: 0.7;
}

.stat-bar {
    height: 4px;
    border-radius: 999px;
    margin-top: 12px;
    background: rgba(148, 163, 184, 0.2);
    overflow: hidden;
}

.stat-bar span {
    display: block;
    height: 100%;
    border-radius: 999px;
}

.stat-card.approved .stat-bar span { background: #22c55e; width: var(--pct); }
.stat-card.pending .stat-bar span { background: #f59e0b; width: var(--pct); }
.stat-card.rejected .stat-bar span { background: #ef4444; width: var(--pct); }

.programs-scroll {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 2rem;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
}

.programs-scroll::-webkit-scrollbar { height: 6px; }
.programs-scroll::-webkit-scrollbar-thumb { background: #22c55e; border-radius: 999px; }

.program-card {
    flex: 0 0 260px;
    scroll-snap-align: start;
    border-radius: 16px;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    transition: 0.2s ease;
}

.dark-theme .program-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .program-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
}

.program-card:hover {
    transform: translateY(-4px);
    border-color: rgba(34, 197, 94, 0.35);
}

.program-img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    display: block;
}

.program-body {
    padding: 14px;
}

.program-date {
    font-size: 0.75rem;
    font-weight: 600;
    color: #22c55e;
    margin-bottom: 6px;
}

.program-title {
    font-size: 0.95rem;
    font-weight: 700;
    margin-bottom: 6px;
    line-height: 1.3;
}

.program-desc {
    font-size: 0.82rem;
    line-height: 1.5;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.dark-theme .program-desc { color: #94a3b8; }
.light-theme .program-desc { color: #64748b; }

.activity-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.activity-card {
    border-radius: 16px;
    overflow: hidden;
    transition: 0.2s ease;
}

.dark-theme .activity-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .activity-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.activity-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
}

.activity-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
}

.activity-body {
    padding: 1rem 1.1rem 1.1rem;
}

.activity-title {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.activity-meta {
    font-size: 0.82rem;
    line-height: 1.7;
    margin-bottom: 12px;
}

.dark-theme .activity-meta { color: #94a3b8; }
.light-theme .activity-meta { color: #64748b; }

.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-status.approved {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.badge-status.pending {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.empty-card {
    border-radius: 18px;
    padding: 2.5rem 1.5rem;
    text-align: center;
    max-width: 480px;
    margin: 0 auto;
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
    margin-bottom: 1rem;
    line-height: 1.5;
}

.dark-theme .empty-card p { color: #94a3b8; }
.light-theme .empty-card p { color: #64748b; }

@media (max-width: 992px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .activity-grid { grid-template-columns: 1fr; }
}

@media (max-width: 576px) {
    .stats-grid { grid-template-columns: 1fr; }
    .hero-card { flex-direction: column; align-items: flex-start; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include "user_sidebar.php"; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="top-bar">
        <div>
            <div class="top-greeting">Dashboard</div>
            <h1>Hi, <?= $firstName ?></h1>
        </div>
        <a href="user_notifications.php" class="icon-btn" title="Notifications">
            <i class="bi bi-bell"></i>
            <span class="notif-dot"></span>
        </a>
    </div>

    <div class="hero-card">
        <div>
            <span class="hero-badge"><i class="bi bi-stars"></i> Community Connect</span>
            <h2>Make an impact in your community</h2>
            <p>Browse programs, join volunteer activities, and track your requests all in one place.</p>
            <div class="hero-actions">
                <a href="services.php" class="btn-primary-dash">
                    <i class="bi bi-grid"></i> Browse Services
                </a>
                <a href="user_requests.php" class="btn-outline-dash">
                    <i class="bi bi-list-check"></i> My Requests
                </a>
                <a href="user_feedback.php" class="btn-outline-dash">
                    <i class="bi bi-chat-dots"></i> Feedback
                </a>
            </div>
        </div>
        <div class="hero-icon">
            <i class="bi bi-heart-fill"></i>
        </div>
    </div>

    <div class="section-head">
        <h3>Your requests</h3>
    </div>

    <div class="stats-grid">
        <a href="user_requests.php" class="stat-card total">
            <div class="stat-icon"><i class="bi bi-collection"></i></div>
            <div class="stat-value"><?= (int) $totalRequests ?></div>
            <div class="stat-label">Total requests</div>
        </a>
        <a href="approved.php" class="stat-card approved" style="--pct: <?= $approvedPercent ?>%">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-value"><?= (int) $totalApproved ?></div>
            <div class="stat-label">Approved · <?= $approvedPercent ?>%</div>
            <div class="stat-bar"><span></span></div>
        </a>
        <a href="pending.php" class="stat-card pending" style="--pct: <?= $pendingPercent ?>%">
            <div class="stat-icon"><i class="bi bi-clock"></i></div>
            <div class="stat-value"><?= (int) $totalPending ?></div>
            <div class="stat-label">Pending · <?= $pendingPercent ?>%</div>
            <div class="stat-bar"><span></span></div>
        </a>
        <a href="rejected.php" class="stat-card rejected" style="--pct: <?= $rejectedPercent ?>%">
            <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
            <div class="stat-value"><?= (int) $totalRejected ?></div>
            <div class="stat-label">Rejected · <?= $rejectedPercent ?>%</div>
            <div class="stat-bar"><span></span></div>
        </a>
    </div>

    <div class="section-head">
        <h3>Featured programs</h3>
    </div>

    <?php if ($featured && $featured->num_rows > 0): ?>
        <div class="programs-scroll">
            <?php while ($service = $featured->fetch_assoc()):
                $img = !empty($service['image'])
                    ? '../' . htmlspecialchars($service['image'])
                    : '../uploads/default.jpg';
                $eventDate = date('j M Y', strtotime($service['event_date']));
            ?>
                <a href="services.php" class="program-card">
                    <img src="<?= $img ?>" alt="" class="program-img">
                    <div class="program-body">
                        <div class="program-date"><i class="bi bi-calendar-event me-1"></i><?= $eventDate ?></div>
                        <div class="program-title"><?= htmlspecialchars($service['title']) ?></div>
                        <p class="program-desc"><?= htmlspecialchars($service['description']) ?></p>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-card" style="margin-bottom:2rem;">
            <div class="empty-icon"><i class="bi bi-grid"></i></div>
            <h4>No programs available</h4>
            <p>Check back soon for new community activities.</p>
        </div>
    <?php endif; ?>

    <div class="section-head">
        <h3>Upcoming activities</h3>
    </div>

    <?php if ($upcomingServices && $upcomingServices->num_rows > 0): ?>
        <div class="activity-grid">
            <?php while ($service = $upcomingServices->fetch_assoc()):
                $imgPath = !empty($service['image']) ? '../uploads/' . basename($service['image']) : '';
                $status = $service['status'];
            ?>
                <div class="activity-card">
                    <?php if ($imgPath !== ''): ?>
                        <img src="<?= htmlspecialchars($imgPath) ?>" alt="" class="activity-img">
                    <?php endif; ?>
                    <div class="activity-body">
                        <div class="activity-title"><?= htmlspecialchars($service['title']) ?></div>
                        <div class="activity-meta">
                            <div><i class="bi bi-calendar-event me-1"></i><?= htmlspecialchars($service['event_date']) ?></div>
                            <div><i class="bi bi-clock me-1"></i><?= htmlspecialchars($service['start_time']) ?> – <?= htmlspecialchars($service['end_time']) ?></div>
                            <div><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($service['location']) ?></div>
                        </div>
                        <span class="badge-status <?= htmlspecialchars($status) ?>">
                            <i class="bi bi-<?= $status === 'approved' ? 'check' : 'clock' ?>-circle"></i>
                            <?= ucfirst(htmlspecialchars($status)) ?>
                        </span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-calendar-check"></i></div>
            <h4>No upcoming activities</h4>
            <p>Join a service to see your schedule here.</p>
            <a href="services.php" class="btn-primary-dash">
                <i class="bi bi-search"></i> Browse Services
            </a>
        </div>
    <?php endif; ?>

</div>
<?php include "../includes/footer.php"; ?>
</div>
</body>
</html>

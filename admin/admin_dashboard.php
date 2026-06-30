<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";
require_once "../includes/dashboard_helpers.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$labels = [];
$data = [];
$total = 0;
$chartServices = [];

$query = mysqli_query($conn, "
    SELECT services.id, services.title, COUNT(requests.id) AS total_participants
    FROM services
    LEFT JOIN requests ON requests.service_id = services.id
    GROUP BY services.id
    ORDER BY total_participants DESC, services.title ASC
");

while ($row = mysqli_fetch_assoc($query)) {
    $chartServices[] = [
        'title' => $row['title'],
        'count' => (int) $row['total_participants'],
    ];
    $labels[] = $row['title'];
    $data[] = (int) $row['total_participants'];
    $total += (int) $row['total_participants'];
}

$barLimit = min(10, count($chartServices));
$barLabels = array_column(array_slice($chartServices, 0, $barLimit), 'title');
$barData = array_column(array_slice($chartServices, 0, $barLimit), 'count');

$pieMax = 6;
$pieLabels = [];
$pieData = [];
$pieOther = 0;

foreach ($chartServices as $index => $service) {
    if ($index < $pieMax) {
        $pieLabels[] = $service['title'];
        $pieData[] = $service['count'];
    } else {
        $pieOther += $service['count'];
    }
}

if ($pieOther > 0) {
    $pieLabels[] = 'Other services';
    $pieData[] = $pieOther;
}

$hasChartData = $total > 0;
$barChartHeight = max(300, min(480, $barLimit * 42 + 48));
$pieChartHeight = max(340, count($pieLabels) * 28 + 300);

$totalUsers = (int) (mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0] ?? 0);
$totalServices = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM services'))[0] ?? 0);
$totalRequests = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM requests'))[0] ?? 0);
$approvedRequests = (int) (mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM requests WHERE status='approved'"))[0] ?? 0);
$rejectedRequests = (int) (mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM requests WHERE status='rejected'"))[0] ?? 0);
$pendingRequests = (int) (mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM requests WHERE status='pending'"))[0] ?? 0);
$notifCount = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM admin_notifications WHERE is_read = 0'))[0] ?? 0);

$summaryServices = [];
$summaryQuery = mysqli_query($conn, "
    SELECT services.title, COUNT(requests.id) AS total_participants
    FROM services
    LEFT JOIN requests ON requests.service_id = services.id AND requests.status = 'approved'
    GROUP BY services.id
    ORDER BY total_participants DESC, services.title ASC
    LIMIT 5
");

$maxApproved = 0;
while ($row = mysqli_fetch_assoc($summaryQuery)) {
    $summaryServices[] = $row;
    $maxApproved = max($maxApproved, (int) $row['total_participants']);
}

$adminStmt = $conn->prepare('SELECT firstName, lastName FROM users WHERE id = ? LIMIT 1');
$adminStmt->bind_param('i', $user_id);
$adminStmt->execute();
$adminRow = $adminStmt->get_result()->fetch_assoc();
$adminName = trim(($adminRow['firstName'] ?? '') . ' ' . ($adminRow['lastName'] ?? ''));
if ($adminName === '') {
    $adminName = $_SESSION['name'] ?? 'Admin';
}

$pendingPct = $totalRequests > 0 ? round(($pendingRequests / $totalRequests) * 100) : 0;
$approvedPct = $totalRequests > 0 ? round(($approvedRequests / $totalRequests) * 100) : 0;
$rejectedPct = $totalRequests > 0 ? round(($rejectedRequests / $totalRequests) * 100) : 0;

$unreadFeedback = (int) (mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM feedback WHERE admin_reply IS NULL OR admin_reply = ''"
))[0] ?? 0);

$upcomingServices = (int) (mysqli_fetch_row(mysqli_query($conn,
    'SELECT COUNT(*) FROM services WHERE event_date >= CURDATE() AND event_date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)'
))[0] ?? 0);

$recentPending = mysqli_query($conn, "
    SELECT r.id, r.firstName, r.lastName, r.pax, r.created_at, s.title AS service_title
    FROM requests r
    LEFT JOIN services s ON s.id = r.service_id
    WHERE r.status = 'pending'
    ORDER BY r.created_at DESC
    LIMIT 4
");

$requestsToday = (int) (mysqli_fetch_row(mysqli_query($conn,
    'SELECT COUNT(*) FROM requests WHERE DATE(created_at) = CURDATE()'
))[0] ?? 0);

$approvedThisWeek = (int) (mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM requests WHERE status = 'approved' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"
))[0] ?? 0);

$recentActivity = mysqli_query($conn, "
    SELECT r.firstName, r.lastName, r.status, r.created_at,
           COALESCE(s.title, r.service_title, 'Unknown service') AS service_title
    FROM requests r
    LEFT JOIN services s ON s.id = r.service_id
    ORDER BY r.created_at DESC
    LIMIT 3
");

$timeGreeting = timeGreeting();

$quickLinks = [
    ['href' => 'manage_requests.php', 'icon' => 'bi-check2-square', 'label' => 'Manage Requests', 'primary' => true],
    ['href' => 'manage_services.php', 'icon' => 'bi-grid', 'label' => 'Manage Services'],
    ['href' => 'view_feedback.php', 'icon' => 'bi-chat-left-text', 'label' => 'Feedback', 'badge' => $unreadFeedback],
    ['href' => 'recently_deleted.php', 'icon' => 'bi-trash', 'label' => 'Recently Deleted Services'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.page-header h1 {
    background: linear-gradient(135deg, currentColor 20%, #22c55e 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.dark-theme .page-header h1 {
    background: linear-gradient(135deg, #f8fafc 20%, #4ade80 100%);
    -webkit-background-clip: text;
    background-clip: text;
}

.light-theme .page-header h1 {
    background: linear-gradient(135deg, #0f172a 20%, #16a34a 100%);
    -webkit-background-clip: text;
    background-clip: text;
}

.top-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.notif-btn {
    position: relative;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    text-decoration: none;
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
    transition: 0.2s ease;
}

.dark-theme .notif-btn { background: rgba(255, 255, 255, 0.05); }
.light-theme .notif-btn { background: rgba(34, 197, 94, 0.08); }

.notif-btn:hover {
    background: rgba(34, 197, 94, 0.15);
    color: #16a34a;
}

.notif-count {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background: #ef4444;
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

.alert-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border: 1px solid rgba(249, 115, 22, 0.25);
    margin-bottom: 20px;
}

.alert-pill:hover {
    background: rgba(249, 115, 22, 0.18);
    color: #ea580c;
}

.kpi-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}

.kpi-card {
    display: block;
    padding: 18px 20px;
    border-radius: 18px;
    text-decoration: none;
    transition: 0.2s ease;
    position: relative;
}

.dark-theme .kpi-card {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.light-theme .kpi-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    color: #0f172a;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.kpi-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
    transform: translateY(-2px);
}

.kpi-card.urgent {
    border-color: rgba(249, 115, 22, 0.4);
}

.kpi-icon {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.kpi-icon.users { background: rgba(59, 130, 246, 0.12); color: #3b82f6; }
.kpi-icon.services { background: rgba(34, 197, 94, 0.12); color: #22c55e; }
.kpi-icon.requests { background: rgba(139, 92, 246, 0.12); color: #8b5cf6; }
.kpi-icon.pending { background: rgba(249, 115, 22, 0.12); color: #f97316; }

.kpi-label {
    font-size: 0.8rem;
    font-weight: 600;
    opacity: 0.65;
    margin-bottom: 6px;
}

.kpi-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 4px;
}

.kpi-meta {
    font-size: 0.78rem;
    opacity: 0.55;
}

.main-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 16px;
    margin-bottom: 20px;
}

.panel {
    padding: 22px 24px;
    border-radius: 20px;
    height: 100%;
}

.dark-theme .panel {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .panel {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.panel-head {
    margin-bottom: 18px;
}

.panel-head h2 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0 0 4px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.panel-head p {
    margin: 0;
    font-size: 0.82rem;
    opacity: 0.6;
}

.pipeline-total {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 14px;
}

.pipeline-bar {
    display: flex;
    height: 10px;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 16px;
}

.dark-theme .pipeline-bar { background: rgba(255, 255, 255, 0.08); }
.light-theme .pipeline-bar { background: rgba(15, 23, 42, 0.08); }

.pipeline-segment { height: 100%; min-width: 0; }
.pipeline-segment.pending { background: #f97316; }
.pipeline-segment.approved { background: #22c55e; }
.pipeline-segment.rejected { background: #ef4444; }

.pipeline-legend {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 18px;
}

.legend-item {
    padding: 10px 12px;
    border-radius: 12px;
    font-size: 0.82rem;
}

.dark-theme .legend-item { background: rgba(255, 255, 255, 0.04); }
.light-theme .legend-item { background: rgba(15, 23, 42, 0.03); }

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
}

.legend-dot.pending { background: #f97316; }
.legend-dot.approved { background: #22c55e; }
.legend-dot.rejected { background: #ef4444; }

.legend-count {
    font-size: 1.1rem;
    font-weight: 800;
    margin-top: 4px;
}

.quick-links {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.quick-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 14px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.quick-link.primary {
    background: transparent;
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #16a34a;
}

.dark-theme .quick-link.primary { color: #4ade80; }

.quick-link.primary:hover {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
    filter: brightness(1.05);
}

.quick-link.secondary {
    background: transparent;
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #16a34a;
}

.dark-theme .quick-link.secondary { color: #4ade80; }

.quick-link.secondary:hover {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
    filter: brightness(1.05);
}

.queue-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.queue-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 14px;
    text-decoration: none;
    transition: 0.2s ease;
}

.dark-theme .queue-item {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.06);
    color: white;
}

.light-theme .queue-item {
    background: rgba(15, 23, 42, 0.03);
    border: 1px solid rgba(15, 23, 42, 0.06);
    color: #0f172a;
}

.queue-item:hover {
    border-color: rgba(34, 197, 94, 0.3);
}

.queue-name { font-weight: 600; font-size: 0.88rem; }
.queue-meta { font-size: 0.78rem; opacity: 0.6; margin-top: 2px; }

.queue-badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    white-space: nowrap;
}

.queue-empty {
    text-align: center;
    padding: 28px 16px;
    border-radius: 14px;
    font-size: 0.88rem;
    opacity: 0.75;
}

.dark-theme .queue-empty {
    background: rgba(34, 197, 94, 0.08);
    border: 1px dashed rgba(34, 197, 94, 0.2);
}

.light-theme .queue-empty {
    background: rgba(34, 197, 94, 0.06);
    border: 1px dashed rgba(34, 197, 94, 0.18);
}

.mini-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(148, 163, 184, 0.15);
}

.mini-cell {
    text-align: center;
    padding: 10px;
    border-radius: 12px;
}

.dark-theme .mini-cell { background: rgba(255, 255, 255, 0.04); }
.light-theme .mini-cell { background: rgba(15, 23, 42, 0.03); }

.mini-val { font-size: 1rem; font-weight: 800; }
.mini-lbl { font-size: 0.72rem; opacity: 0.6; margin-top: 2px; }

.section-label {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #22c55e;
    margin-bottom: 14px;
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-bottom: 16px;
    max-width: 560px;
}

.stat-chip {
    padding: 16px 18px;
    border-radius: 16px;
}

.dark-theme .stat-chip {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .stat-chip {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.stat-chip-label {
    font-size: 0.8rem;
    opacity: 0.65;
    margin-bottom: 4px;
}

.stat-chip-value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #22c55e;
}

.chart-panel {
    padding: 20px 22px;
    border-radius: 18px;
}

.dark-theme .chart-panel {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .chart-panel {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.chart-panel h3 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0 0 4px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.dark-theme .chart-panel h3 { color: #f1f5f9; }
.light-theme .chart-panel h3 { color: #0f172a; }

.chart-panel h3 i { color: #22c55e; margin-right: 6px; }

.chart-subtitle {
    font-size: 0.8rem;
    margin: 0 0 16px;
}

.dark-theme .chart-subtitle { color: #94a3b8; }
.light-theme .chart-subtitle { color: #64748b; }

.chart-wrap {
    position: relative;
    width: 100%;
}

.chart-wrap.bar-wrap {
    height: <?= (int) $barChartHeight ?>px;
    min-height: 300px;
}

.chart-wrap.pie-wrap {
    height: <?= (int) $pieChartHeight ?>px;
    min-height: 340px;
}

.chart-empty {
    border-radius: 18px;
    padding: 3rem 1.5rem;
    text-align: center;
    margin-bottom: 16px;
}

.dark-theme .chart-empty {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #94a3b8;
}

.light-theme .chart-empty {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    color: #64748b;
}

.chart-empty i {
    font-size: 2rem;
    color: #22c55e;
    display: block;
    margin-bottom: 12px;
}

.charts-row {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
    align-items: stretch;
}

.top-list {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.top-services-panel {
    padding: 16px 18px;
}

.top-services-panel .panel-head {
    margin-bottom: 10px;
}

.top-services-panel .top-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    border-radius: 10px;
    min-width: 0;
}

.top-item {
    padding: 14px 16px;
    border-radius: 14px;
}

.dark-theme .top-item {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.06);
}

.light-theme .top-item {
    background: rgba(15, 23, 42, 0.03);
    border: 1px solid rgba(15, 23, 42, 0.06);
}

.top-services-panel .top-rank {
    width: 22px;
    height: 22px;
    border-radius: 7px;
    font-size: 0.72rem;
}

.top-rank {
    width: 30px;
    height: 30px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    flex-shrink: 0;
}

.top-rank.muted {
    background: rgba(148, 163, 184, 0.15);
    color: #94a3b8;
}

.top-services-panel .top-name {
    flex: 1;
    min-width: 0;
    font-size: 0.8rem;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.top-name {
    flex: 1;
    font-weight: 600;
    font-size: 0.88rem;
    line-height: 1.35;
}

.top-services-panel .top-bar-wrap {
    width: 56px;
    flex-shrink: 0;
}

.top-services-panel .bar-track {
    height: 4px;
    margin: 0;
}

.top-count {
    font-size: 0.78rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    white-space: nowrap;
    flex-shrink: 0;
}

.top-services-panel .top-count {
    font-size: 0.7rem;
    padding: 2px 6px;
    min-width: 22px;
    text-align: center;
}

.dashboard-compact-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
    align-items: start;
}

.panel-compact {
    padding: 16px 18px;
}

.panel-compact .panel-head {
    margin-bottom: 10px;
}

.panel-compact .panel-head p {
    font-size: 0.78rem;
}

.bar-track {
    height: 6px;
    border-radius: 999px;
    overflow: hidden;
}

.dark-theme .bar-track { background: rgba(255, 255, 255, 0.08); }
.light-theme .bar-track { background: rgba(15, 23, 42, 0.08); }

.bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #22c55e, #14b8a6);
}

.panel-empty {
    text-align: center;
    padding: 32px 16px;
    opacity: 0.7;
    font-size: 0.88rem;
}

@media (max-width: 992px) {
    .kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .main-grid { grid-template-columns: 1fr; }
    .charts-row { grid-template-columns: 1fr; }
    .stats-row { max-width: none; }
    .dashboard-compact-row { grid-template-columns: 1fr; }
}

@media (max-width: 576px) {
    .kpi-grid { grid-template-columns: 1fr; }
    .pipeline-legend { grid-template-columns: 1fr; }
    .stats-row { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="page-header reveal-once">
        <div>
            <h1>Admin Dashboard</h1>
            <p><?= htmlspecialchars($timeGreeting) ?>, <?= htmlspecialchars($adminName) ?> · <?= date('l, j M Y') ?></p>
        </div>
        <div class="top-actions">
            <a href="admin_notifications.php" class="notif-btn" title="Notifications">
                <i class="bi bi-bell"></i>
                <?php if ($notifCount > 0): ?>
                    <span class="notif-count"><?= $notifCount ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>

    <section class="admin-hero reveal-once">
        <div class="admin-hero-inner">
            <div>
                <div class="admin-hero-badge"><i class="bi bi-shield-check"></i> Admin Control Centre</div>
                <h2>Manage community activities</h2>
                <p>Monitor requests, services, and engagement across Community Connect.</p>
            </div>
            <div class="admin-hero-stat">
                <strong class="count-up" data-count="<?= $totalRequests ?>"><?= $totalRequests ?></strong>
                <span>Total Requests</span>
            </div>
        </div>
    </section>

    <div class="pulse-strip reveal-once">
        <div class="pulse-item">
            <strong class="count-up" data-count="<?= $requestsToday ?>"><?= $requestsToday ?></strong>
            <span>Requests Today</span>
        </div>
        <div class="pulse-item">
            <strong class="count-up" data-count="<?= $pendingRequests ?>"><?= $pendingRequests ?></strong>
            <span>Awaiting Review</span>
        </div>
        <div class="pulse-item">
            <strong class="count-up" data-count="<?= $approvedThisWeek ?>"><?= $approvedThisWeek ?></strong>
            <span>Approved This Week</span>
        </div>
    </div>

    <?php if ($pendingRequests > 0): ?>
        <a href="manage_requests.php" class="alert-pill">
            <i class="bi bi-exclamation-circle"></i>
            <?= (int) $pendingRequests ?> request<?= $pendingRequests > 1 ? 's' : '' ?> awaiting review
        </a>
    <?php endif; ?>

    <div class="kpi-grid reveal-stagger">
        <a href="admin_total_users.php" class="kpi-card">
            <div class="kpi-icon users"><i class="bi bi-people"></i></div>
            <div class="kpi-label">Registered Users</div>
            <div class="kpi-value count-up" data-count="<?= $totalUsers ?>"><?= $totalUsers ?></div>
            <div class="kpi-meta">Community members</div>
        </a>
        <a href="admin_total_services.php" class="kpi-card">
            <div class="kpi-icon services"><i class="bi bi-grid"></i></div>
            <div class="kpi-label">Active Services</div>
            <div class="kpi-value count-up" data-count="<?= $totalServices ?>"><?= $totalServices ?></div>
            <div class="kpi-meta"><?= $upcomingServices ?> upcoming in 14 days</div>
        </a>
        <a href="admin_total_requests.php" class="kpi-card">
            <div class="kpi-icon requests"><i class="bi bi-inbox"></i></div>
            <div class="kpi-label">Total Requests</div>
            <div class="kpi-value count-up" data-count="<?= $totalRequests ?>"><?= $totalRequests ?></div>
            <div class="kpi-meta"><?= $approvedPct ?>% approval rate</div>
        </a>
    </div>

    <div class="main-grid reveal-stagger">
        <div class="panel">
            <div class="panel-head">
                <h2>Request Pipeline</h2>
                <p>Application status across the platform</p>
            </div>

            <div class="pipeline-total"><?= $totalRequests ?></div>

            <?php if ($totalRequests > 0): ?>
                <div class="pipeline-bar">
                    <div class="pipeline-segment pending" style="width:<?= $pendingPct ?>%;"></div>
                    <div class="pipeline-segment approved" style="width:<?= $approvedPct ?>%;"></div>
                    <div class="pipeline-segment rejected" style="width:<?= $rejectedPct ?>%;"></div>
                </div>
                <div class="pipeline-legend">
                    <div class="legend-item">
                        <span class="legend-dot pending"></span>Pending
                        <div class="legend-count"><?= $pendingRequests ?></div>
                        <small><?= $pendingPct ?>%</small>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot approved"></span>Approved
                        <div class="legend-count"><?= $approvedRequests ?></div>
                        <small><?= $approvedPct ?>%</small>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot rejected"></span>Rejected
                        <div class="legend-count"><?= $rejectedRequests ?></div>
                        <small><?= $rejectedPct ?>%</small>
                    </div>
                </div>
            <?php else: ?>
                <p class="panel-empty">No requests yet. They will appear once users apply for services.</p>
            <?php endif; ?>

            <div class="quick-links">
                <?php foreach ($quickLinks as $link): ?>
                    <a href="<?= htmlspecialchars($link['href']) ?>"
                       class="quick-link <?= !empty($link['primary']) ? 'primary' : 'secondary' ?>">
                        <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                        <?= htmlspecialchars($link['label']) ?>
                        <?php if (!empty($link['badge'])): ?>
                            (<?= (int) $link['badge'] ?>)
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h2>Pending Queue</h2>
                <p>Latest applications waiting for a decision</p>
            </div>

            <?php if ($recentPending && $recentPending->num_rows > 0): ?>
                <div class="queue-list">
                    <?php while ($item = mysqli_fetch_assoc($recentPending)): ?>
                        <a href="manage_requests.php" class="queue-item">
                            <div>
                                <div class="queue-name">
                                    <?= htmlspecialchars(trim($item['firstName'] . ' ' . $item['lastName'])) ?>
                                </div>
                                <div class="queue-meta">
                                    <?= htmlspecialchars($item['service_title'] ?? 'Unknown service') ?>
                                    · <?= (int) $item['pax'] ?> pax
                                </div>
                            </div>
                            <span class="queue-badge">Review</span>
                        </a>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="queue-empty">
                    <i class="bi bi-check-circle text-success d-block mb-2 fs-4"></i>
                    All caught up — no pending requests
                </div>
            <?php endif; ?>

            <div class="mini-row">
                <div class="mini-cell">
                    <div class="mini-val"><?= $approvedRequests ?></div>
                    <div class="mini-lbl">Approved</div>
                </div>
                <div class="mini-cell">
                    <div class="mini-val"><?= $rejectedRequests ?></div>
                    <div class="mini-lbl">Rejected</div>
                </div>
                <div class="mini-cell">
                    <div class="mini-val"><?= $unreadFeedback ?></div>
                    <div class="mini-lbl">Open Feedback</div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-label">Analytics</div>

    <div class="stats-row">
        <div class="stat-chip">
            <div class="stat-chip-label">Total Programs</div>
            <div class="stat-chip-value"><?= count($labels) ?></div>
        </div>
        <div class="stat-chip">
            <div class="stat-chip-label">Total Participants</div>
            <div class="stat-chip-value"><?= $total ?></div>
        </div>
    </div>

    <div class="charts-row reveal-stagger">
        <?php if ($hasChartData): ?>
        <div class="chart-panel">
            <h3><i class="bi bi-bar-chart-fill"></i>Participation by Service</h3>
            <p class="chart-subtitle">Top <?= (int) $barLimit ?> programmes by total request volume</p>
            <div class="chart-wrap bar-wrap">
                <canvas id="barChart"></canvas>
            </div>
        </div>
        <div class="chart-panel">
            <h3><i class="bi bi-pie-chart-fill"></i>Services Breakdown</h3>
            <p class="chart-subtitle">Percentage of participants across services</p>
            <div class="chart-wrap pie-wrap">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        <?php else: ?>
        <div class="chart-empty" style="grid-column:1/-1;">
            <i class="bi bi-bar-chart"></i>
            <h4>No participation data yet</h4>
            <p>Charts will appear once users start applying to community services.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="dashboard-compact-row reveal-once">
        <div class="panel panel-compact">
            <div class="panel-head">
                <h2><i class="bi bi-activity me-1" style="color:#22c55e;"></i> Live Activity</h2>
                <p>Latest platform actions</p>
            </div>

            <?php if ($recentActivity && $recentActivity->num_rows > 0): ?>
                <div class="activity-feed activity-feed-compact">
                    <?php while ($activity = mysqli_fetch_assoc($recentActivity)):
                        $actStatus = $activity['status'] ?? 'pending';
                        $actIcon = $actStatus === 'approved' ? 'check-circle' : ($actStatus === 'rejected' ? 'x-circle' : 'clock');
                    ?>
                        <div class="activity-feed-item">
                            <div class="activity-feed-dot <?= htmlspecialchars($actStatus) ?>">
                                <i class="bi bi-<?= $actIcon ?>"></i>
                            </div>
                            <div class="activity-feed-body">
                                <strong><?= htmlspecialchars(trim($activity['firstName'] . ' ' . $activity['lastName'])) ?></strong>
                                <span><?= ucfirst(htmlspecialchars($actStatus)) ?> · <?= htmlspecialchars($activity['service_title']) ?></span>
                            </div>
                            <span class="activity-feed-time"><?= htmlspecialchars(timeAgo($activity['created_at'])) ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="panel-empty">No activity yet.</p>
            <?php endif; ?>
        </div>

        <div class="panel panel-compact top-services-panel">
            <div class="panel-head">
                <h2><i class="bi bi-trophy me-1" style="color:#22c55e;"></i> Top Services</h2>
                <p>Most popular by approved requests</p>
            </div>

            <?php if (!empty($summaryServices)): ?>
                <div class="top-list">
                    <?php foreach ($summaryServices as $index => $service):
                        $svcCount = (int) $service['total_participants'];
                        $width = $maxApproved > 0 ? round(($svcCount / $maxApproved) * 100) : 0;
                    ?>
                        <div class="top-item">
                            <div class="top-rank<?= $svcCount > 0 ? '' : ' muted' ?>"><?= $index + 1 ?></div>
                            <div class="top-name" title="<?= htmlspecialchars($service['title']) ?>"><?= htmlspecialchars($service['title']) ?></div>
                            <div class="top-bar-wrap">
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:<?= $width ?>%;"></div>
                                </div>
                            </div>
                            <div class="top-count"><?= $svcCount ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="panel-empty">No service data yet</p>
            <?php endif; ?>
        </div>
    </div>

</div>
</div>

<script>
(function () {
    <?php if (!$hasChartData): ?>
    return;
    <?php endif; ?>

    const barLabels = <?= json_encode($barLabels) ?>;
    const barData = <?= json_encode($barData) ?>;
    const pieLabels = <?= json_encode($pieLabels) ?>;
    const pieData = <?= json_encode($pieData) ?>;
    const totalParticipants = <?= (int) $total ?>;

    function getChartTheme() {
        const isLight = document.body.classList.contains('light-theme');
        return {
            isLight: isLight,
            tickColor: isLight ? '#64748b' : '#94a3b8',
            legendTextColor: isLight ? '#334155' : '#ffffff',
            gridColor: isLight ? 'rgba(15, 23, 42, 0.08)' : 'rgba(148, 163, 184, 0.12)',
            tooltipBg: isLight ? '#ffffff' : '#1e293b',
            tooltipBorder: isLight ? '#e2e8f0' : 'rgba(255, 255, 255, 0.1)',
            tooltipTitleColor: isLight ? '#0f172a' : '#f1f5f9',
            centerValueColor: isLight ? '#0f172a' : '#f1f5f9',
            pieBorderColor: isLight ? '#ffffff' : '#0f172a'
        };
    }

    function getTooltipOptions() {
        const theme = getChartTheme();
        return {
            backgroundColor: theme.tooltipBg,
            titleColor: theme.tooltipTitleColor,
            bodyColor: theme.tickColor,
            borderColor: theme.tooltipBorder,
            borderWidth: 1,
            padding: 12,
            cornerRadius: 10,
            displayColors: true,
            boxPadding: 6
        };
    }

    const palette = [
        '#22c55e', '#14b8a6', '#3b82f6', '#f59e0b', '#8b5cf6',
        '#ec4899', '#06b6d4', '#ef4444', '#84cc16', '#f97316'
    ];

    function getColors(count) {
        const colors = [];
        for (let i = 0; i < count; i++) {
            colors.push(palette[i % palette.length]);
        }
        return colors;
    }

    function formatPercent(value, total) {
        if (!total) {
            return '0%';
        }
        return Math.round((value / total) * 100) + '%';
    }

    const sharedTooltipCallbacks = {
        title: function (items) {
            return items[0]?.label ?? '';
        }
    };

    const centerTextPlugin = {
        id: 'centerText',
        beforeDraw(chart) {
            const theme = getChartTheme();
            const { ctx, chartArea } = chart;
            if (!chartArea) {
                return;
            }
            const centerX = (chartArea.left + chartArea.right) / 2;
            const centerY = (chartArea.top + chartArea.bottom) / 2;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = theme.centerValueColor;
            ctx.font = '800 1.65rem Outfit, Plus Jakarta Sans, sans-serif';
            ctx.fillText(String(totalParticipants), centerX, centerY - 8);
            ctx.fillStyle = theme.tickColor;
            ctx.font = '600 0.75rem Plus Jakarta Sans, sans-serif';
            ctx.fillText('Participants', centerX, centerY + 16);
            ctx.restore();
        }
    };

    const barChart = new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: barLabels,
            datasets: [{
                label: 'Participants',
                data: barData,
                backgroundColor: function (context) {
                    const chart = context.chart;
                    const { ctx, chartArea } = chart;
                    if (!chartArea) {
                        return '#22c55e';
                    }
                    const gradient = ctx.createLinearGradient(chartArea.left, 0, chartArea.right, 0);
                    gradient.addColorStop(0, '#22c55e');
                    gradient.addColorStop(1, '#14b8a6');
                    return gradient;
                },
                borderRadius: 8,
                borderSkipped: false,
                maxBarThickness: 22
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            animation: { duration: 700, easing: 'easeOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...getTooltipOptions(),
                    callbacks: {
                        ...sharedTooltipCallbacks,
                        label: function (context) {
                            const value = context.parsed.x ?? 0;
                            return value + ' participants (' + formatPercent(value, totalParticipants) + ')';
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        color: function () {
                            return getChartTheme().tickColor;
                        },
                        precision: 0,
                        font: { size: 11 }
                    },
                    grid: {
                        color: function () {
                            return getChartTheme().gridColor;
                        },
                        drawBorder: false
                    }
                },
                y: {
                    ticks: {
                        color: function () {
                            return getChartTheme().tickColor;
                        },
                        font: { size: 11, weight: '600' },
                        autoSkip: false
                    },
                    grid: { display: false, drawBorder: false }
                }
            }
        }
    });

    const pieColors = getColors(pieLabels.length);

    const pieChart = new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels: pieLabels,
            datasets: [{
                data: pieData,
                backgroundColor: pieColors,
                borderWidth: 2,
                borderColor: getChartTheme().pieBorderColor,
                hoverOffset: 10
            }]
        },
        plugins: [centerTextPlugin],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            animation: { animateRotate: true, animateScale: true, duration: 800 },
            plugins: {
                legend: {
                    position: 'bottom',
                    align: 'start',
                    labels: {
                        color: function () {
                            return getChartTheme().legendTextColor;
                        },
                        boxWidth: 10,
                        padding: 14,
                        font: { size: 11, weight: '600' },
                        usePointStyle: true,
                        pointStyle: 'circle',
                        generateLabels: function (chart) {
                            const dataset = chart.data.datasets[0];
                            const sum = dataset.data.reduce(function (acc, val) {
                                return acc + val;
                            }, 0);

                            return chart.data.labels.map(function (label, i) {
                                const value = dataset.data[i];
                                const pct = formatPercent(value, sum);
                                const theme = getChartTheme();
                                return {
                                    text: label + ' — ' + value + ' (' + pct + ')',
                                    fillStyle: dataset.backgroundColor[i],
                                    fontColor: theme.legendTextColor,
                                    strokeStyle: 'transparent',
                                    lineWidth: 0,
                                    hidden: false,
                                    index: i,
                                    pointStyle: 'circle'
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    ...getTooltipOptions(),
                    callbacks: {
                        ...sharedTooltipCallbacks,
                        label: function (context) {
                            const value = context.parsed ?? 0;
                            const sum = context.dataset.data.reduce(function (acc, val) {
                                return acc + val;
                            }, 0);
                            return value + ' participants (' + formatPercent(value, sum) + ')';
                        }
                    }
                }
            },
            layout: {
                padding: { top: 8, bottom: 4, left: 8, right: 8 }
            }
        }
    });

    function refreshChartThemes() {
        const theme = getChartTheme();
        pieChart.data.datasets[0].borderColor = theme.pieBorderColor;
        pieChart.options.plugins.tooltip = {
            ...getTooltipOptions(),
            callbacks: pieChart.options.plugins.tooltip.callbacks
        };
        barChart.options.plugins.tooltip = {
            ...getTooltipOptions(),
            callbacks: barChart.options.plugins.tooltip.callbacks
        };
        pieChart.update();
        barChart.update();
    }

    const themeObserver = new MutationObserver(function () {
        refreshChartThemes();
    });
    themeObserver.observe(document.body, { attributes: true, attributeFilter: ['class'] });
})();
</script>
<script src="../includes/dashboard-features.js"></script>

</body>
</html>

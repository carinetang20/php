<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';
require_once '../includes/dashboard_helpers.php';
require_once '../includes/request_notifications.php';

$user_id = $_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['name'] ?? 'User');
$theme = getTheme($conn, $user_id);

bootstrapUserRequestNotifications($conn, $user_id);
$unreadNotifications = countUserNotifications($conn, $user_id, true);

try {
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM requests WHERE user_id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $totalRequests = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM requests WHERE user_id = ? AND status = 'approved'");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $totalApproved = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM requests WHERE user_id = ? AND status = 'pending'");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $totalPending = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM requests WHERE user_id = ? AND status = 'rejected'");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $totalRejected = (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();

    $upcomingStmt = $conn->prepare("
        SELECT s.*, r.status
        FROM requests r
        INNER JOIN services s ON r.service_id = s.id
        WHERE r.user_id = ?
        AND r.status IN ('approved','pending')
        AND s.event_date >= CURDATE()
        ORDER BY s.event_date ASC
        LIMIT 6
    ");
    $upcomingStmt->bind_param('i', $user_id);
    $upcomingStmt->execute();
    $upcomingResult = $upcomingStmt->get_result();
    $upcomingActivities = [];
    while ($row = $upcomingResult->fetch_assoc()) {
        $upcomingActivities[] = $row;
    }
    $upcomingStmt->close();

    $featuredResult = $conn->query("
        SELECT id, title, description, image, event_date, location, category
        FROM services
        ORDER BY id ASC
        LIMIT 8
    ");
    $featuredServices = [];
    if ($featuredResult) {
        while ($row = $featuredResult->fetch_assoc()) {
            $featuredServices[] = $row;
        }
        $featuredResult->free();
    }

    $nextEvent = null;
    $nextStmt = $conn->prepare("
        SELECT s.title, s.event_date, s.location, r.status
        FROM requests r
        INNER JOIN services s ON s.id = r.service_id
        WHERE r.user_id = ?
        AND r.status IN ('approved', 'pending')
        AND s.event_date >= CURDATE()
        ORDER BY s.event_date ASC
        LIMIT 1
    ");
    $nextStmt->bind_param('i', $user_id);
    $nextStmt->execute();
    $nextEventRow = $nextStmt->get_result()->fetch_assoc();
    if ($nextEventRow) {
        $nextEvent = $nextEventRow;
    }
    $nextStmt->close();

    $latestAnnouncement = $conn->query("
        SELECT title, body, category, priority
        FROM announcements
        ORDER BY FIELD(priority, 'high', 'normal'), created_at DESC
        LIMIT 1
    ");
    $announcement = $latestAnnouncement ? $latestAnnouncement->fetch_assoc() : null;
} catch (Exception $e) {
    die('Database Error: ' . htmlspecialchars($e->getMessage()));
}

$firstName = explode(' ', $user_name)[0];
$timeGreeting = timeGreeting();
$impactScore = userImpactScore($totalApproved, $totalPending);
$impactLevel = userImpactLevel($impactScore);
$achievementBadges = userAchievementBadges($totalApproved);

$sdgFocusAreas = [
    [
        'icon'  => 'bi-people-fill',
        'title' => 'Inclusive Communities',
        'desc'  => 'Join programmes that welcome everyone and strengthen neighbourhood bonds.',
    ],
    [
        'icon'  => 'bi-tree-fill',
        'title' => 'Green Public Spaces',
        'desc'  => 'Support clean-ups, tree planting, and activities that keep cities livable.',
    ],
    [
        'icon'  => 'bi-house-heart-fill',
        'title' => 'Local Welfare',
        'desc'  => 'Volunteer for food drives, aid programmes, and community support initiatives.',
    ],
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Safe & Resilient',
        'desc'  => 'Build safer neighbourhoods through training, preparedness, and shared action.',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | SDG 11 · Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

.dark-theme .page-wrap .stat-card,
.dark-theme .page-wrap .program-card,
.dark-theme .page-wrap .activity-card,
.dark-theme .page-wrap .empty-card,
.dark-theme .page-wrap .impact-card {
    backdrop-filter: blur(12px);
}

.light-theme .page-wrap .stat-card,
.light-theme .page-wrap .program-card,
.light-theme .page-wrap .activity-card,
.light-theme .page-wrap .empty-card,
.light-theme .page-wrap .impact-card {
    background: rgba(255, 255, 255, 0.82);
    backdrop-filter: blur(12px);
}

.page-wrap {
    max-width: var(--page-max);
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
    font-family: 'Outfit', sans-serif;
    font-size: 1.65rem;
    font-weight: 700;
    margin: 4px 0 0;
    letter-spacing: -0.02em;
}

.dark-theme .top-bar h1 {
    background: linear-gradient(135deg, #f8fafc 0%, #86efac 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.light-theme .top-bar h1 {
    background: linear-gradient(135deg, #0f172a 0%, #16a34a 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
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

/* SDG 11 Hero */
.sdg-hero {
    border-radius: 24px;
    padding: 2rem 2rem 1.75rem;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .sdg-hero {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.14) 0%, rgba(20, 184, 166, 0.08) 100%);
    border: 1px solid rgba(34, 197, 94, 0.22);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.22);
}

.light-theme .sdg-hero {
    background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 55%, #ffffff 100%);
    border: 1px solid rgba(34, 197, 94, 0.2);
    box-shadow: 0 12px 40px rgba(34, 197, 94, 0.08);
}

.sdg-hero::before {
    content: "";
    position: absolute;
    top: -80px;
    right: -40px;
    width: 260px;
    height: 260px;
    background: rgba(34, 197, 94, 0.15);
    filter: blur(80px);
    pointer-events: none;
}

.sdg-hero::after {
    content: "";
    position: absolute;
    bottom: -60px;
    left: -40px;
    width: 200px;
    height: 200px;
    background: rgba(34, 197, 94, 0.1);
    filter: blur(70px);
    pointer-events: none;
}

.sdg-hero-inner {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1.5rem;
    align-items: center;
    position: relative;
}

.sdg-badge-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 0.85rem;
}

.sdg-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 12px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.1rem;
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    box-shadow: 0 4px 16px rgba(34, 197, 94, 0.35);
}

.sdg-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
    border: 1px solid rgba(34, 197, 94, 0.28);
}

.dark-theme .sdg-label { color: #4ade80; }

.sdg-hero h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.25;
    margin-bottom: 0.65rem;
    max-width: 720px;
}

.dark-theme .sdg-hero h2 { color: #f8fafc; }
.light-theme .sdg-hero h2 { color: #0f172a; }

.sdg-hero > .sdg-hero-inner > div > p,
.sdg-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    margin: 0;
    max-width: 580px;
}

.dark-theme .sdg-hero p { color: #94a3b8; }
.light-theme .sdg-hero p { color: #64748b; }

.sdg-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 1.25rem;
}

.btn-sdg-primary,
.btn-sdg-outline {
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

.btn-sdg-primary {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border: none;
}

.btn-sdg-primary:hover { color: white; filter: brightness(1.05); }

/* Hero CTA: outline by default, gradient fill on hover */
.sdg-actions .btn-sdg-primary {
    background: transparent;
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #16a34a;
}

.dark-theme .sdg-actions .btn-sdg-primary { color: #4ade80; }

.sdg-actions .btn-sdg-primary:hover {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
    filter: brightness(1.05);
}

.btn-sdg-outline {
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #16a34a;
    background: rgba(34, 197, 94, 0.08);
}

.dark-theme .btn-sdg-outline { color: #4ade80; }

.btn-sdg-outline:hover {
    background: rgba(34, 197, 94, 0.16);
}

.sdg-actions .btn-sdg-outline {
    background: transparent;
}

.sdg-actions .btn-sdg-outline:hover {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
    filter: brightness(1.05);
}

.sdg-emblem {
    width: 96px;
    height: 96px;
    border-radius: 22px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    flex-shrink: 0;
    background: linear-gradient(145deg, #22c55e, #14b8a6);
    color: white;
    box-shadow: 0 8px 28px rgba(34, 197, 94, 0.4);
    animation: emblemFloat 5s ease-in-out infinite;
}

@keyframes emblemFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

.sdg-emblem i { font-size: 2rem; }

.sdg-emblem span {
    font-family: 'Outfit', sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.section-head h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0;
}

.section-head p {
    font-size: 0.82rem;
    margin: 0;
    opacity: 0.7;
}

.section-link {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
    text-decoration: none;
}

.section-link:hover { text-decoration: underline; }

/* SDG focus areas — informational panel, not interactive cards */
.section-info-tag {
    display: inline-block;
    font-size: 0.62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 3px 8px;
    border-radius: 999px;
    vertical-align: middle;
    margin-left: 8px;
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
}

.dark-theme .section-info-tag {
    background: rgba(34, 197, 94, 0.15);
    color: #86efac;
}

.focus-areas-panel {
    padding: 1rem;
    border-radius: 16px;
    margin-bottom: 2rem;
    border: 1px dashed;
}

.focus-areas-panel .section-head {
    margin-bottom: 0.85rem;
}

.dark-theme .focus-areas-panel {
    background: rgba(34, 197, 94, 0.04);
    border-color: rgba(34, 197, 94, 0.22);
}

.light-theme .focus-areas-panel {
    background: rgba(34, 197, 94, 0.05);
    border-color: rgba(34, 197, 94, 0.3);
}

.focus-areas-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 0;
}

.focus-area-card {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 0.9rem;
    border-radius: 12px;
    cursor: default;
    user-select: text;
}

.dark-theme .focus-area-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-left: 3px solid rgba(34, 197, 94, 0.45);
}

.light-theme .focus-area-card {
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(34, 197, 94, 0.14);
    border-left: 3px solid #22c55e;
}

.focus-area-icon {
    flex-shrink: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    opacity: 0.85;
}

.dark-theme .focus-area-icon {
    color: #86efac;
}

.focus-area-body h4 {
    font-size: 0.82rem;
    font-weight: 700;
    margin: 0 0 4px;
    line-height: 1.3;
}

.focus-area-body p {
    font-size: 0.74rem;
    line-height: 1.45;
    margin: 0;
    opacity: 0.7;
}

/* Stats */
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
.stat-card.pending .stat-icon { background: rgba(20, 184, 166, 0.12); color: #14b8a6; }
.stat-card.rejected .stat-icon { background: rgba(239, 68, 68, 0.12); color: #ef4444; }

.stat-value {
    font-family: 'Outfit', sans-serif;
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

.programs-scroll {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 2rem;
    scroll-snap-type: x mandatory;
}

.programs-scroll::-webkit-scrollbar { height: 6px; }
.programs-scroll::-webkit-scrollbar-thumb { background: #22c55e; border-radius: 999px; }

.program-card {
    flex: 0 0 320px;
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

.program-body { padding: 14px; }

.program-tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
    margin-bottom: 6px;
}

.dark-theme .program-tag { color: #4ade80; }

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

.activity-card:hover { border-color: rgba(34, 197, 94, 0.35); }

.activity-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
}

.activity-body { padding: 1rem 1.1rem 1.1rem; }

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
    background: rgba(20, 184, 166, 0.12);
    color: #14b8a6;
}

.empty-card {
    border-radius: 18px;
    padding: 2.5rem 1.5rem;
    text-align: center;
    max-width: 600px;
    margin: 0 auto 2rem;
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
    .focus-areas-grid { grid-template-columns: repeat(2, 1fr); }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .activity-grid { grid-template-columns: 1fr; }
}

@media (max-width: 576px) {
    .sdg-hero-inner { grid-template-columns: 1fr; }
    .sdg-emblem { display: none; }
    .stats-grid { grid-template-columns: 1fr; }
    .focus-areas-grid { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include 'user_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="top-bar reveal-once">
        <div>
            <div class="top-greeting"><?= htmlspecialchars($timeGreeting) ?></div>
            <h1>Welcome back, <?= $firstName ?></h1>
        </div>
        <a href="user_notifications.php" class="icon-btn" title="Notifications">
            <i class="bi bi-bell"></i>
            <?php if ($unreadNotifications > 0): ?>
                <span class="notif-dot" aria-label="<?= (int) $unreadNotifications ?> unread notifications"></span>
            <?php endif; ?>
        </a>
    </div>

    <section class="sdg-hero reveal-once">
        <div class="sdg-hero-inner">
            <div>
                <div class="sdg-badge-row">
                    <span class="sdg-number">11</span>
                    <span class="sdg-label"><i class="bi bi-buildings"></i> SDG 11 · Sustainable Cities & Communities </span>
                </div>
                <h2>Building inclusive, safe &amp; sustainable communities</h2>
                <p>
                    Community Connect helps you take part in local community services that make neighbourhoods
                    more inclusive, greener and resilient — aligned with SDG 11's mission for
                    sustainable cities and communities.
                </p>
                <div class="sdg-actions">
                    <a href="donate.php" class="btn-sdg-primary">
                        <i class="bi bi-heart-fill"></i> Donate
                    </a>
                    <a href="user_feedback.php" class="btn-sdg-outline">
                        <i class="bi bi-chat-dots"></i> Give Feedback
                    </a>
                    <a href="signbridge.php" class="btn-sdg-outline">
                        <i class="bi bi-hand-index"></i> SignBridge
                    </a>
                </div>
            </div>
            <div class="sdg-emblem" aria-hidden="true">
                <i class="bi bi-buildings"></i>
                <span>SDG 11</span>
            </div>
        </div>
    </section>

    <?php if ($nextEvent || $announcement): ?>
    <div class="dash-alerts reveal-once">
        <?php if ($nextEvent):
            $daysLeft = daysUntil($nextEvent['event_date']);
            $daysLabel = $daysLeft === 0 ? 'Today' : ($daysLeft === 1 ? 'Tomorrow' : 'In ' . $daysLeft . ' days');
        ?>
            <a href="user_requests.php" class="dash-alert next-event">
                <div class="dash-alert-icon"><i class="bi bi-calendar-event"></i></div>
                <div>
                    <strong>Next up: <?= htmlspecialchars($nextEvent['title']) ?></strong>
                    <span><?= $daysLabel ?> · <?= date('j M Y', strtotime($nextEvent['event_date'])) ?> · <?= ucfirst(htmlspecialchars($nextEvent['status'])) ?></span>
                </div>
            </a>
        <?php endif; ?>
        <?php if ($announcement): ?>
            <div class="dash-alert announcement<?= ($announcement['priority'] ?? '') === 'high' ? ' urgent' : '' ?>">
                <div class="dash-alert-icon">
                    <i class="bi bi-<?= ($announcement['category'] ?? '') === 'urgent' ? 'exclamation-triangle' : 'megaphone' ?>"></i>
                </div>
                <div>
                    <strong><?= htmlspecialchars($announcement['title']) ?></strong>
                    <span>
                        <?= htmlspecialchars(
                            strlen($announcement['body']) > 90
                                ? substr($announcement['body'], 0, 89) . '…'
                                : $announcement['body']
                        ) ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <section class="focus-areas-panel" aria-labelledby="sdg-focus-areas-heading">
        <div class="section-head">
            <div>
                <h3 id="sdg-focus-areas-heading">SDG 11 focus areas <span class="section-info-tag">Info</span></h3>
                <p>Reference themes that guide our community programmes</p>
            </div>
        </div>
        <div class="focus-areas-grid reveal-stagger">
            <?php foreach ($sdgFocusAreas as $area): ?>
                <div class="focus-area-card">
                    <div class="focus-area-icon" aria-hidden="true">
                        <i class="bi <?= htmlspecialchars($area['icon']) ?>"></i>
                    </div>
                    <div class="focus-area-body">
                        <h4><?= htmlspecialchars($area['title']) ?></h4>
                        <p><?= htmlspecialchars($area['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="section-head">
        <div>
            <h3>Your community participation</h3>
            <p>Track how your volunteer applications are progressing</p>
        </div>
    </div>

    <div class="stats-grid reveal-stagger">
        <a href="user_requests.php" class="stat-card total">
            <div class="stat-icon"><i class="bi bi-collection"></i></div>
            <div class="stat-value count-up" data-count="<?= $totalRequests ?>"><?= $totalRequests ?></div>
            <div class="stat-label">Total Requests</div>
        </a>
        <a href="approved.php" class="stat-card approved">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-value count-up" data-count="<?= $totalApproved ?>"><?= $totalApproved ?></div>
            <div class="stat-label">Approved</div>
        </a>
        <a href="pending.php" class="stat-card pending">
            <div class="stat-icon"><i class="bi bi-clock"></i></div>
            <div class="stat-value count-up" data-count="<?= $totalPending ?>"><?= $totalPending ?></div>
            <div class="stat-label">Pending</div>
        </a>
        <a href="rejected.php" class="stat-card rejected">
            <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
            <div class="stat-value count-up" data-count="<?= $totalRejected ?>"><?= $totalRejected ?></div>
            <div class="stat-label">Rejected</div>
        </a>
    </div>

    <div class="impact-card reveal-once">
        <div class="impact-ring" data-pct="<?= $impactScore ?>" style="--ring-pct: 0">
            <span><?= $impactScore ?>%</span>
        </div>
        <div class="impact-body">
            <h3>Your Community Impact · <?= htmlspecialchars($impactLevel) ?></h3>
            <p><?= $totalApproved ?> approved · <?= $totalPending ?> pending — keep volunteering to grow your impact score.</p>
            <div class="badge-row">
                <?php foreach ($achievementBadges as $badge): ?>
                    <span class="impact-badge <?= $badge['earned'] ? 'earned' : 'locked' ?>" title="<?= htmlspecialchars($badge['tip']) ?>">
                        <i class="bi <?= htmlspecialchars($badge['icon']) ?>"></i>
                        <?= htmlspecialchars($badge['label']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="section-head">
        <div>
            <h3>Community programmes for sustainable neighbourhoods</h3>
            <p>Join local initiatives that strengthen your community</p>
        </div>
        <a href="services.php" class="section-link">Browse all →</a>
    </div>

    <?php if (count($featuredServices) > 0): ?>
        <div class="programs-scroll reveal-once">
            <?php foreach ($featuredServices as $service):
                $img = serviceImageSrc($service['image']);
                $eventDate = date('j M Y', strtotime($service['event_date']));
            ?>
                <a href="services.php" class="program-card">
                    <img src="<?= htmlspecialchars($img) ?>" alt="" class="program-img">
                    <div class="program-body">
                        <?php if (!empty($service['category'])): ?>
                            <span class="program-tag"><?= htmlspecialchars($service['category']) ?></span>
                        <?php endif; ?>
                        <div class="program-date">
                            <i class="bi bi-calendar-event me-1"></i><?= $eventDate ?>
                        </div>
                        <div class="program-title"><?= htmlspecialchars($service['title']) ?></div>
                        <p class="program-desc"><?= htmlspecialchars($service['description']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-buildings"></i></div>
            <h4>No programmes available yet</h4>
            <p>New community initiatives will appear here as they are published.</p>
        </div>
    <?php endif; ?>

    <div class="section-head">
        <div>
            <h3>Your upcoming community activities</h3>
            <p>Events you are registered for in your neighbourhood</p>
        </div>
    </div>

    <?php if (count($upcomingActivities) > 0): ?>
        <div class="activity-grid reveal-stagger">
            <?php foreach ($upcomingActivities as $service):
                $imgPath = serviceImageSrc($service['image']);
                $status = $service['status'];
                $eventDate = date('j M Y', strtotime($service['event_date']));
            ?>
                <div class="activity-card">
                    <img src="<?= htmlspecialchars($imgPath) ?>" alt="" class="activity-img">
                    <div class="activity-body">
                        <div class="activity-title"><?= htmlspecialchars($service['title']) ?></div>
                        <div class="activity-meta">
                            <div><i class="bi bi-calendar-event me-1"></i><?= $eventDate ?></div>
                            <div><i class="bi bi-clock me-1"></i><?= htmlspecialchars($service['start_time']) ?> – <?= htmlspecialchars($service['end_time']) ?></div>
                            <div><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($service['location']) ?></div>
                        </div>
                        <span class="badge-status <?= htmlspecialchars($status) ?>">
                            <i class="bi bi-<?= $status === 'approved' ? 'check' : 'clock' ?>-circle"></i>
                            <?= ucfirst(htmlspecialchars($status)) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-card">
            <div class="empty-icon"><i class="bi bi-calendar-check"></i></div>
            <h4>No upcoming activities</h4>
            <p>Apply for a community programme to start building a more sustainable neighbourhood.</p>
            <a href="services.php" class="btn-sdg-primary">
                <i class="bi bi-search"></i> Find Programmes
            </a>
        </div>
    <?php endif; ?>

</div>
<?php include '../includes/footer.php'; ?>
<script src="../includes/dashboard-features.js"></script>
</div>
</body>
</html>

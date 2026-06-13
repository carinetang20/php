<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";
include "user_sidebar.php";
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
    if ($totalRequests > 0){
        $approvedPercent = ($totalApproved / $totalRequests) * 100;
        $pendingPercent  = ($totalPending  / $totalRequests) * 100;
        $rejectedPercent = ($totalRejected / $totalRequests) * 100;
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
} catch (Exception $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Community Connect</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: #22c55e; border-radius: 10px; }
        .main-content {
            margin-left: 260px;
            width: calc(100vw - 260px);
            min-height: 100vh;
            padding: 0;
            box-sizing: border-box;
            overflow-x: hidden;
            transition: all 0.3s ease;
        }
        .main-content.full { margin-left: 0; width: 100vw; }
        /* ── Themes ── */
        .dark-theme {
            background: radial-gradient(circle at top left, #0f172a, #020617);
            color: white;
        }
        .light-theme {
            background: linear-gradient(135deg, #ecfdf5, #f0fdf4);
            color: #0f172a;
        }
        .dark-theme .dashboard-header {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 20px 50px rgba(0,0,0,0.35);
        }
        .light-theme .dashboard-header {
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(15,23,42,0.06);
            box-shadow: 0 20px 50px rgba(15,23,42,0.08);
        }
        .dark-theme .stat-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            color: white;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }
        .light-theme .stat-card {
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(15,23,42,0.06);
            color: #0f172a;
            box-shadow: 0 15px 35px rgba(15,23,42,0.08);
        }
        .dark-theme .hero-badge {
            background: rgba(34,197,94,0.15);
            color: #bbf7d0;
            border: 1px solid rgba(34,197,94,0.25);
        }
        .light-theme .hero-badge {
            background: rgba(34,197,94,0.12);
            color: #15803d;
            border: 1px solid rgba(34,197,94,0.18);
        }
        .dark-theme .empty-box {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
        }
        .light-theme .empty-box {
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(15,23,42,0.06);
        }
        /* ── Dashboard Header ── */
        .dashboard-header {
            border-radius: 30px;
            padding: 55px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            transition: 0.35s ease;
        }
        .dashboard-header::before {
            content: "";
            position: absolute;
            top: -80px; right: -80px;
            width: 240px; height: 240px;
            background: rgba(34,197,94,0.25);
            filter: blur(100px);
            z-index: 1;
        }
        .dashboard-header .row { position: relative; z-index: 2; }
        .dashboard-header h1 {
            font-weight: 800;
            font-size: 2.4rem;
            line-height: 1.2;
            font-family: 'Pacifico', cursive;
        }
        .dashboard-header p { font-size: 1.1rem; opacity: 0.9; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            font-family:'Pacifico', cursive;
        }
        .hero-badge i { margin-right: 8px; }
        .btn-hero {
            border: 1.5px solid rgba(34,197,94,0.25);
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s ease;
            background-color: transparent;
            color: #22c55e;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-hero:hover {
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
        }
        .image-glow-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .glow-circle {
            position: absolute;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(34,197,94,0.45) 0%, rgba(16,185,129,0.18) 40%, transparent 75%);
            filter: blur(45px);
            animation: pulseGlow 4s ease-in-out infinite;
            z-index: 1;
        }
        .dashboard-img {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 370px;
            animation: floatImage 4s ease-in-out infinite;
            filter: drop-shadow(0 25px 45px rgba(34,197,94,0.35));
        }
        .stat-card {
            border-radius: 28px;
            padding: 28px;
            opacity: 0;
            transform: translateY(25px);
            cursor: pointer;
            transition: 0.35s ease;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
        .stat-card.show { opacity: 1; transform: translateY(0); }
        .stat-card:hover { transform: translateY(-8px); }
        .stat-card i { font-size: 1.2rem; }
        .card-title { font-size: 2rem; font-weight: 800; margin-top: 8px; }
        .circle {
            width: 180px; height: 180px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            position: relative;
            background: radial-gradient(circle, rgba(255,255,255,0.06), transparent 70%);
        }
        .circle::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: conic-gradient(
                #22c55e 0% var(--approved),
                #facc15 var(--approved) calc(var(--approved) + var(--pending)),
                #ef4444 calc(var(--approved) + var(--pending)) 100%
            );
            -webkit-mask: radial-gradient(circle, transparent 58%, black 59%);
            mask: radial-gradient(circle, transparent 58%, black 59%);
        }
        .circle-inner {
            width: 120px; height: 120px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            backdrop-filter: blur(12px);
        }
        .light-theme .circle-inner { background: white; }
        .dark-theme .circle-inner  { background: #0f172a; }
        .dashboard-top {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
            gap: 15px;
        }
        .notification-btn,
        .about-btn {
            width: 55px; height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            text-decoration: none;
            position: relative;
            transition: 0.35s ease;
        }
        .notification-btn:hover,
        .about-btn:hover { transform: translateY(-4px) scale(1.03); }
        .dark-theme .notification-btn,
        .dark-theme .about-btn {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            color: white;
        }
        .light-theme .notification-btn,
        .light-theme .about-btn {
            background: white;
            border: 1px solid rgba(15,23,42,0.06);
            color: #0f172a;
            box-shadow: 0 10px 25px rgba(15,23,42,0.06);
        }
        .notification-dot {
            position: absolute;
            top: 12px; right: 12px;
            width: 10px; height: 10px;
            border-radius: 50%;
            background: #22c55e;
        }

        /* ── Featured Services Section ── */
        .featured-services-section { margin: 60px 0; }
        .section-title { text-align: center; margin-bottom: 30px; }
        .section-title span {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #22c55e;
        }
        .section-title h2 { font-size: 2.2rem; font-weight: 800; margin-top: 10px; }

        /* ── Swiper Wrapper ── */
        .services-slider-wrapper {
            padding:20px 0 10px 0; 
            border-radius: 30px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(15px);
            position: relative;
            overflow: hidden;
        }

        /* ── Swiper Core ── */
        .featuredSwiper {
            width: 100%;
            padding-bottom: 0 !important;
            overflow: visible;
            height:auto !important;
        }
        .featuredSwiper .swiper-wrapper{
    align-items:center;
}



        /* Each slide: portrait card like the reference image */
        .featuredSwiper .swiper-slide {
            width: 320px !important;
            height: 420px;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            transition: all 0.5s ease;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        /* Center (active) slide pops up */
        .featuredSwiper .swiper-slide-active {
            box-shadow: 0 30px 70px rgba(0,0,0,0.5);
            z-index: 10;
        }

        .slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.92), rgba(0,0,0,0.25), transparent);
        }
        .slide-badge {
            position: absolute;
            top: 20px; right: 20px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(34,197,94,0.2);
            border: 1px solid rgba(74,222,128,0.4);
            color: #4ade80;
            font-size: 0.8rem;
            font-weight: 700;
            backdrop-filter: blur(10px);
        }
        .slide-info {
            position: absolute;
            left: 20px; right: 20px; bottom: 20px;
            color: white;
        }
        .slide-info small { color: #4ade80; font-weight: 600; font-size: 0.78rem; }
        .slide-info h3 { margin-top: 8px; margin-bottom: 8px; font-size: 1.2rem; font-weight: 800; }
        .slide-info p  { opacity: 0.85; margin-bottom: 14px; color: white; font-size: 0.85rem; line-height: 1.4; }
        .slide-btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .slide-btn:hover { transform: translateY(-3px); color: white; }

        /* ── Controls bar: arrows + dots in one line below slides ── */
        .swiper-controls-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-top: -10px;
            margin-top: 16px;      /* tight gap right under slides */
    padding-bottom: 20px;
        }

        .custom-prev,
        .custom-next {
            position: static !important;           /* take out of Swiper absolute positioning */
            width: 44px !important;
            height: 44px !important;
            border-radius: 50% !important;
            background: rgba(255,255,255,0.12) !important;
            border: 1px solid rgba(255,255,255,0.2) !important;
            backdrop-filter: blur(10px);
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: white !important;
            cursor: pointer;
            transition: background 0.3s;
            flex-shrink: 0;
            margin: 0 !important;
        }
        .custom-prev:hover,
        .custom-next:hover {
            background: rgba(34,197,94,0.35) !important;
        }
        .custom-prev::after,
        .custom-next::after { display: none !important; }
        .custom-prev i,
        .custom-next i { font-size: 18px; pointer-events: none; }

        /* Pagination dots inline */
        .featuredSwiper .swiper-pagination {
            position: static !important;           /* pull out of absolute flow */
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            bottom: auto !important;
        }
        .swiper-pagination-bullet {
            background: rgba(255,255,255,0.45) !important;
            opacity: 1 !important;
            width: 8px !important;
            height: 8px !important;
            border-radius: 999px;
            transition: width 0.3s, background 0.3s;
            margin: 0 !important;
        }
        .swiper-pagination-bullet-active {
            background: #4ade80 !important;
            width: 22px !important;
            border-radius: 999px;
        }

        /* ── Empty Box ── */
        .empty-box {
            border-radius: 25px;
            padding: 50px;
            text-align: center;
            transition: 0.35s ease;
        }
        .empty-box i { font-size: 3rem; color: #22c55e; }

        /* ── Badges ── */
        .badge-approved {
            display: inline-block; padding: 6px 12px; border-radius: 999px;
            font-size: 0.8rem; font-weight: 600;
            background: rgba(34,197,94,0.15); color: #22c55e;
            border: 1px solid rgba(34,197,94,0.25);
        }
        .badge-pending {
            display: inline-block; padding: 6px 12px; border-radius: 999px;
            font-size: 0.8rem; font-weight: 600;
            background: rgba(245,158,11,0.15); color: #f59e0b;
            border: 1px solid rgba(245,158,11,0.25);
        }
        .badge-rejected {
            display: inline-block; padding: 6px 12px; border-radius: 999px;
            font-size: 0.8rem; font-weight: 600;
            background: rgba(239,68,68,0.15); color: #ef4444;
            border: 1px solid rgba(239,68,68,0.25);
        }

        /* ── Animations ── */
        @keyframes floatImage {
            0%   { transform: translateY(0px); }
            50%  { transform: translateY(-14px); }
            100% { transform: translateY(0px); }
        }
        @keyframes pulseGlow {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.08); }
            100% { transform: scale(1); }
        }

        /* ── Responsive ── */
        @media (max-width: 1024px) {
            .main-content { margin-left: 0; width: 100vw; padding: 20px; }
            .dashboard-header { padding: 35px; }
            .dashboard-header h1 { font-size: 1.8rem; }
            .featuredSwiper .swiper-slide { width: 260px !important; height: 360px; }
        }
        @media (max-width: 768px) {
            .dashboard-header { padding: 25px; }
            .dashboard-header h1 { font-size: 1.5rem; }
            .featured-services-section { margin: 30px 0; }
            .featuredSwiper .swiper-slide { width: 220px !important; height: 300px; }
        }
        @media (max-width: 576px) {
            .main-content { padding: 15px; }
            .dashboard-header { padding: 20px; margin-bottom: 20px; }
            .dashboard-header h1 { font-size: 1.3rem; }
            .hero-buttons { flex-direction: column; }
            .btn-hero { width: 100%; justify-content: center; }
            .featuredSwiper .swiper-slide { width: 200px !important; height: 280px; }
        }
        .content-wrapper { padding: 30px; }
    </style>
</head>
<body class="<?= htmlspecialchars(trim(bodyTheme($theme))) ?>">
<div class="main-content">
    <div class="content-wrapper">
    <div class="container-fluid py-5">
        <!-- Top Navigation Buttons -->
        <div class="dashboard-top">
            <a href="user_notifications.php" class="notification-btn" title="Notifications">
                <i class="bi bi-bell"></i>
                <span class="notification-dot"></span>
            </a>
            <a href="about.php" class="about-btn" title="About">
                <i class="bi bi-info-circle"></i>
            </a>
        </div>

        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-lg-7 text-lg-start text-center">
                    <span class="hero-badge">
                        <i class="bi bi-stars"></i>
                        Community Service
                    </span>
                    <h1 class="mt-3">Welcome back, <?= $user_name ?>!</h1>
                    <p class="hero-text mt-4">
                        Community Connect is a digital platform designed to help users join community services and stay connected with local programs easily.
                    </p>
                    <div class="d-flex gap-3 mt-4 flex-wrap">
                        <a href="user_feedback.php" class="btn-hero">
                            <i class="bi bi-chat-dots"></i> Give Feedback
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <div class="image-glow-wrapper">
                        <div class="glow-circle"></div>
                        <img src="../images/dashboard.png" class="dashboard-img" alt="Dashboard Image">
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Services Swiper -->
        <div class="featured-services-section">
            <div class="section-title">
                <span>Featured Programs</span>
            </div>

            <div class="services-slider-wrapper">
                <!-- Swiper -->
                <div class="swiper featuredSwiper">
                    <div class="swiper-wrapper">
                        <?php
                        $featured = $conn->query("
                            SELECT id, title, description, image, event_date
                            FROM services
                            ORDER BY event_date ASC
                            LIMIT 10
                        ");
                        if ($featured && $featured->num_rows > 0) {
                            while ($service = $featured->fetch_assoc()):
                                $img = !empty($service['image'])
                                    ? "../" . htmlspecialchars($service['image'])
                                    : "../uploads/default-service.jpg";
                                $event_date  = date("d M Y", strtotime($service['event_date']));
                                $title       = htmlspecialchars($service['title']);
                                $description = htmlspecialchars(substr($service['description'], 0, 100));
                        ?>
                        <div class="swiper-slide">
                            <img src="<?= $img ?>" alt="<?= $title ?>" style="width:100%;height:100%;object-fit:cover;">
                            <div class="slide-overlay"></div>
                            <div class="slide-badge">Featured</div>
                            <div class="slide-info">
                                <small><i class="bi bi-calendar-event"></i> <?= $event_date ?></small>
                                <h3><?= $title ?></h3>
                                <p><?= $description ?></p>
                            </div>
                        </div>
                        <?php
                            endwhile;
                        } else {
                            echo '<div class="col-12 mt-5"><div class="empty-box"><i class="bi bi-inbox"></i><h5 class="mt-3">No services available</h5></div></div>';
                        }
                        ?>
                    </div>
                    <!-- Pagination rendered here but repositioned via JS into controls bar -->
                    <div class="swiper-pagination"></div>
                </div>

                <!-- Controls bar: prev | dots | next -->
                <div class="swiper-controls-bar">
                    <div class="swiper-button-prev custom-prev"><i class="bi bi-arrow-left"></i></div>
                    <div class="swiper-pagination" id="featuredPagination"></div>
                    <div class="swiper-button-next custom-next"><i class="bi bi-arrow-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="stat-card text-center mb-4">
            <h5 class="mb-3">
                <i class="bi bi-pie-chart me-2"></i>
                Total Requests Overview
            </h5>
            <div class="circle mx-auto mb-4"
                 style="--approved:<?= $approvedPercent ?>%;--pending:<?= $pendingPercent ?>%;--rejected:<?= $rejectedPercent ?>%;">
                <div class="circle-inner">
                    <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>
                    <small>Total</small>
                </div>
            </div>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="approved.php" class="btn p-0">
                    <span class="badge-approved">
                        <i class="bi bi-check-circle me-1"></i>
                        Approved <?= round($approvedPercent) ?>%
                    </span>
                </a>
                <a href="pending.php" class="btn p-0">
                    <span class="badge-pending">
                        <i class="bi bi-clock me-1"></i>
                        Pending <?= round($pendingPercent) ?>%
                    </span>
                </a>
                <a href="rejected.php" class="btn p-0">
                    <span class="badge-rejected">
                        <i class="bi bi-x-circle me-1"></i>
                        Rejected <?= round($rejectedPercent) ?>%
                    </span>
                </a>
            </div>
        </div>

        <!-- Upcoming Activities -->
        <div class="mt-5">
            <h3 class="mb-4">
                <i class="bi bi-calendar-check me-2"></i>
                My Upcoming Activities
            </h3>
            <div class="row g-4">
                <?php if ($upcomingServices && $upcomingServices->num_rows > 0): ?>
                    <?php while ($service = $upcomingServices->fetch_assoc()):
                        $img_path   = !empty($service['image']) ? "../uploads/" . basename($service['image']) : "";
                        $title      = htmlspecialchars($service['title']);
                        $description= htmlspecialchars(substr($service['description'], 0, 120));
                        $location   = htmlspecialchars($service['location']);
                        $event_date = htmlspecialchars($service['event_date']);
                        $start_time = htmlspecialchars($service['start_time']);
                        $end_time   = htmlspecialchars($service['end_time']);
                        $status     = htmlspecialchars($service['status']);
                    ?>
                    <div class="col-md-6">
                        <div class="stat-card h-100">
                            <?php if (!empty($img_path)): ?>
                                <img src="<?= $img_path ?>" alt="<?= $title ?>"
                                     style="width:100%;height:220px;object-fit:cover;border-radius:20px;margin-bottom:15px;">
                            <?php endif; ?>
                            <h5 class="mb-2"><?= $title ?></h5>
                            <p class="text-muted"><?= $description ?></p>
                            <div class="mt-3">
                                <p class="mb-2"><i class="bi bi-calendar-event"></i> <?= $event_date ?></p>
                                <p class="mb-2"><i class="bi bi-clock"></i> <?= $start_time ?> - <?= $end_time ?></p>
                                <p class="mb-3"><i class="bi bi-geo-alt"></i> <?= $location ?></p>
                            </div>
                            <span class="<?= $status == 'approved' ? 'badge-approved' : 'badge-pending' ?>">
                                <i class="bi bi-<?= $status == 'approved' ? 'check' : 'clock' ?>-circle me-1"></i>
                                <?= ucfirst($status) ?>
                            </span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="empty-box">
                            <i class="bi bi-calendar-x"></i>
                            <h5 class="mt-3">No upcoming activities</h5>
                            <p>Join a service to see your schedule here.</p>
                            <a href="services.php" class="btn btn-success mt-3">Browse Services</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
    </div>
    <?php include "../includes/footer.php"; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
// Animate counters
function animateCounters() {
    document.querySelectorAll(".counter").forEach(counter => {
        let target = +counter.dataset.target;
        let current = 0;
        let step = target / 60;
        let timer = setInterval(() => {
            current += step;
            if (current >= target) {
                counter.innerText = target;
                clearInterval(timer);
            } else {
                counter.innerText = Math.floor(current);
            }
        }, 16);
    });
}

// Reveal stat cards
function revealCards() {
    document.querySelectorAll(".stat-card").forEach((card, i) => {
        setTimeout(() => card.classList.add("show"), i * 120);
    });
}

window.addEventListener("load", () => {
    animateCounters();
    revealCards();
});

// Swiper — coverflow matching reference image
const featuredSwiper = new Swiper(".featuredSwiper", {
    effect: "coverflow",
    centeredSlides: true,
    loop: true,
    slidesPerView: "auto",
    autoplay: { delay: 5000, disableOnInteraction: false },
    coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 180,
        scale: 0.75,
        modifier: 1,
        slideShadows: true
    },
    pagination: {
        el: "#featuredPagination",   // point to the one inside controls bar
        clickable: true
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev"
    }
});
</script>
</body>
</html>
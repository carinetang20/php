<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/admin_calendar.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme   = getTheme($conn, $user_id);

$cal = adminCalendarBuildContext(
    $conn,
    isset($_GET['year']) ? (int) $_GET['year'] : null,
    isset($_GET['month']) ? (int) $_GET['month'] : null
);

$calBasePage = 'events_calendar.php';
$calEmbedded = false;
$calFillDate = false;
$calShowHero = true;
$calShowManageLink = false;
$calShowAddLink = false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Events Calendar | Community Connect</title>
<link rel="stylesheet" href="../includes/admin_calendar.css">
<style>
body { font-family: 'Plus Jakarta Sans', sans-serif; }
.calendar-page { max-width: var(--page-wide); margin: 0 auto; padding: 52px 1.25rem 2.5rem; }
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="calendar-page">
    <section class="calendar-hero" style="margin-bottom:1.5rem;">
        <span class="hero-badge"><i class="bi bi-calendar3"></i> Events</span>
        <h1>Community Events Calendar</h1>
        <p>Browse upcoming volunteer programmes by date and plan your participation.</p>
    </section>

    <?php
    $calShowHero = false;
    include '../includes/admin_calendar_widget.php';
    ?>
</div>

<script src="../includes/admin_calendar.js"></script>
</body>
</html>

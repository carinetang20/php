<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireAdmin();

include '../includes/theme.php';
include '../includes/header.php';
require_once '../includes/admin_calendar.php';

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$cal = adminCalendarBuildContext(
    $conn,
    isset($_GET['year']) ? (int) $_GET['year'] : null,
    isset($_GET['month']) ? (int) $_GET['month'] : null
);

$calBasePage = 'admin_calendar.php';
$calShowHero = true;
$calShowAddLink = true;
$calShowManageLink = true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Schedule Calendar | Community Connect</title>
<link rel="stylesheet" href="../includes/admin_calendar.css">
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="calendar-page">
    <?php include '../includes/admin_calendar_widget.php'; ?>
</div>
</div>

<script src="../includes/admin_calendar.js"></script>
</body>
</html>

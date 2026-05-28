<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Sidebar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;

    transform:translateX(-100%);
    transition: transform 0.35s cubic-bezier(.4,2,.3,1), opacity 0.3s ease;

    z-index:9999;
    padding-top:20px;

    pointer-events:none;
    visibility:hidden;
    opacity:0;

    backdrop-filter:blur(22px);
    -webkit-backdrop-filter:blur(22px);
}

.sidebar.active{
    transform:translateX(0);
    pointer-events:auto;
    visibility:visible;
    opacity:1;
}

.dark-theme .sidebar{
    background:rgba(15,23,42,0.72);
    border-right:1px solid rgba(34,197,94,0.20);
    box-shadow:10px 0 40px rgba(0,0,0,0.35);
    color:white;
}

.light-theme .sidebar{
    background:rgba(255,255,255,0.82);
    border-right:1px solid rgba(16,185,129,0.18);
    box-shadow:10px 0 40px rgba(0,0,0,0.08);
    color:#0f172a;
}

.sidebar .navbar-brand{
    font-size:1.4rem;
    font-weight:800;
    padding-left:20px;
    color:inherit;
}

.sidebar .navbar-brand span{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    -webkit-background-clip:text;
    color:transparent;
}

.sidebar .nav-link{
    margin:8px 15px;
    padding:12px 16px;
    border-radius:14px;
    font-weight:600;
    color:inherit;
    transition:0.25s ease;
}

.dark-theme .sidebar .nav-link:hover{
    background:rgba(34,197,94,0.15);
    transform:translateX(5px);
    color: #22c55e;
}

.light-theme .sidebar .nav-link:hover{
    background:rgba(16,185,129,0.10);
    transform:translateX(5px);
}

.sidebar .nav-link.active{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.toggle-btn{
    position:fixed;
    top:18px;
    left:18px;
    z-index:2000;

    width:48px;
    height:48px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:14px;
    cursor:pointer;

    backdrop-filter:blur(14px);
    transition:0.25s ease;
}

.dark-theme .toggle-btn{
    background:rgba(15,23,42,0.75);
    border:1px solid rgba(34,197,94,0.20);
    color:white;
}

.light-theme .toggle-btn{
    background:rgba(255,255,255,0.82);
    border:1px solid rgba(16,185,129,0.18);
    color:#0f172a;
}

.toggle-btn:hover{
    transform:translateY(-2px);
}

.overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.35);

    opacity:0;
    visibility:hidden;
    transition:0.3s ease;

    z-index:999;
}

.overlay.active{
    opacity:1;
    visibility:visible;
}

.theme-btn{
    margin:10px 15px;
}

</style>
</head>

<body>

<button class="toggle-btn" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">

    <div class="position-relative mb-4 py-2">
        <a class="navbar-brand d-block mt-5 pe-4" href="#">
            Community <span>Connect</span>
        </a>
    </div>

    <ul class="nav flex-column">

        <li class="nav-item">
            <a href="admin_dashboard.php"
               class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="manage_services.php"
               class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_services.php' ? 'active' : '' ?>">
                <i class="bi bi-tools"></i> Manage Services
            </a>
        </li>

        <li class="nav-item">
            <a href="manage_requests.php"
               class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_requests.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Manage Requests
            </a>
        </li>

        <li class="nav-item">
            <a href="reports_analytics.php"
               class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'reports_analytics.php' ? 'active' : '' ?>">
                <i class="bi bi-bar-chart"></i> Reports
            </a>
        </li>

        <li class="nav-item">
            <a href="view_feedback.php"
               class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'view_feedback.php' ? 'active' : '' ?>">
                <i class="bi bi-chat-left-text"></i> Feedback
            </a>
        </li>

        <li class="nav-item">
            <a href="admin_profile.php"
               class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admin_profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person"></i> Profile
            </a>
        </li>

        <li class="nav-item">
            <a href="../auth/logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>

    </ul>

    <div class="theme-btn">
        <a href="#" class="nav-link" onclick="toggleTheme()">
            <i id="themeIcon" class="bi bi-moon-stars-fill"></i>
            Toggle Theme
        </a>
    </div>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}
</script>

<script src="../includes/theme-toggle.js"></script>

</body>
</html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../db.php";
include "../includes/header.php";
include "../includes/theme.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
$current_page = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'] ?? 0;
$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Sidebar</title>
<style>

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 50px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    transition: transform .3s ease;
    isolation: isolate; /* prevents backdrop-filter from leaking into children */
}

.sidebar.closed {
    transform: translateX(-100%);
}

.sidebar-menu {
    flex: 1;
    overflow-y: auto;
}

.sidebar-bottom {
    margin-top: auto;
    padding-bottom: 20px;
}

.main-content {
    margin-left: 260px;
    width: calc(100% - 260px);
    min-height: 100vh;
    padding: 0 25px;
    overflow-x: hidden;
    transition: .3s ease;
}

.main-content.full {
    margin-left: 0;
    width: 100%;
}

/* ── Dark theme sidebar ── */
.dark-theme .sidebar {
    background: rgba(15,23,42,0.95); /* more opaque — stops blur bleed */
    border-right: 1px solid rgba(34,197,94,0.20);
    box-shadow: 10px 0 40px rgba(0,0,0,0.35);
    color: white;
}

/* ── Light theme sidebar ── */
.light-theme .sidebar {
    background: rgba(255,255,255,0.97); /* nearly solid — stops blur bleed */
    border-right: 1px solid rgba(16,185,129,0.18);
    box-shadow: 10px 0 40px rgba(0,0,0,0.08);
    color: #0f172a;
}

/* Brand */
.sidebar .navbar-brand {
    font-size: 1.4rem;
    font-weight: 800;
    padding-left: 20px;
    font-family: 'Pacifico', cursive;
    color: inherit;
    text-decoration: none;
    display: block;
}

.sidebar .navbar-brand span {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}

/* Nav links — NO backdrop-filter, clean solid backgrounds */
.sidebar .nav-link {
    margin: 4px 15px;
    padding: 12px 16px;
    border-radius: 14px;
    font-weight: 600;
    color: inherit;
    transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    backdrop-filter: none;         /* explicitly kill any inherited blur */
    -webkit-backdrop-filter: none;
    background: transparent;
}

.dark-theme .sidebar .nav-link:hover {
    background: rgba(34,197,94,0.15); /* solid-ish, no blur */
    transform: translateX(5px);
    color: #22c55e;
}

.light-theme .sidebar .nav-link:hover {
    background: rgba(16,185,129,0.12);
    transform: translateX(5px);
    color: #16a34a;
}

.sidebar .nav-link.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white !important;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
}

.sidebar .nav-link i {
    font-size: 1.05rem;
    flex-shrink: 0;
}

/* ── Toggle button ── */
.sidebar-toggle {
    position: fixed;
    top: 18px;
    left: 18px;
    z-index: 2000;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    cursor: pointer;
    transition: 0.25s ease;
    border: none;
    outline: none;
}

.dark-theme .sidebar-toggle {
    background: rgba(15,23,42,0.95);
    border: 1px solid rgba(34,197,94,0.20);
    color: white;
}

.light-theme .sidebar-toggle {
    background: rgba(255,255,255,0.97);
    border: 1px solid rgba(16,185,129,0.18);
    color: #0f172a;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.sidebar-toggle:hover {
    transform: translateY(-2px);
}

/* ── Overlay ── */
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.35);
    opacity: 0;
    visibility: hidden;
    transition: 0.3s ease;
    z-index: 999;
}

.overlay.active {
    opacity: 1;
    visibility: visible;
}

</style>
</head>

<body class="<?= $theme ?>-theme">

<button class="sidebar-toggle" onclick="toggleSidebar()">
    <i class="bi bi-layout-sidebar-inset"></i>
</button>

<div class="sidebar" id="sidebar">

    <div class="px-3 mb-3 mt-5">
        <a class="navbar-brand" href="#">
            Community <span>Connect</span>
        </a>
    </div>

    <ul class="nav flex-column sidebar-menu">

        <li>
            <a href="admin_dashboard.php"
               class="nav-link <?= $current_page == 'admin_dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="manage_services.php"
               class="nav-link <?= $current_page == 'manage_services.php' ? 'active' : '' ?>">
                <i class="bi bi-tools"></i>
                Manage Services
            </a>
        </li>

        <li>
            <a href="manage_requests.php"
               class="nav-link <?= $current_page == 'manage_requests.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                Manage Requests
            </a>
        </li>

        <li>
            <a href="view_feedback.php"
               class="nav-link <?= $current_page == 'view_feedback.php' ? 'active' : '' ?>">
                <i class="bi bi-chat-left-text"></i>
                Feedback
            </a>
        </li>

        <li>
            <a href="admin_profile.php"
               class="nav-link <?= $current_page == 'admin_profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person"></i>
                Profile
            </a>
        </li>

    </ul>

    <div class="sidebar-bottom">

        <a href="#"
           class="nav-link"
           onclick="toggleTheme(); return false;">
            <i id="themeIcon"
               class="bi <?= ($theme === 'dark') ? 'bi-moon-stars-fill' : 'bi-sun-fill' ?>">
            </i>
            Theme
        </a>

        <a href="../auth/logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("closed");
    document.querySelector(".main-content").classList.toggle("full");
}
</script>

</body>
</html>
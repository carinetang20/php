<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../db.php";
include "../includes/theme.php";
$current_page = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'] ?? 0;

$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Sidebar</title>

<link rel="stylesheet" href="../includes/theme.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>



.sidebar{
    width:260px;
    height:100vh;

    position:fixed;
    top:0;
    left:0;

    transform:translateX(-100%);

    transition:
        transform 0.35s cubic-bezier(.4,2,.3,1),
        opacity 0.3s ease;

    z-index:9999;

    padding-top:20px;

    pointer-events:none;
    visibility:hidden;
    opacity:0;

    backdrop-filter:blur(22px);
}

.dark-theme .sidebar{

    background:rgba(15,23,42,0.72);

    border-right:
        1px solid rgba(34,197,94,0.20);

    box-shadow:
        10px 0 40px rgba(0,0,0,0.35);

    color:white;
}

.light-theme .sidebar{

    background:rgba(255,255,255,0.82);

    border-right:
        1px solid rgba(16,185,129,0.18);

    box-shadow:
        10px 0 40px rgba(0,0,0,0.08);

    color:#0f172a;
}

.sidebar.active{
    transform:translateX(0);

    pointer-events:auto;
    visibility:visible;
    opacity:1;
}


.sidebar .navbar-brand{

    font-size:1.4rem;
    font-weight:800;

    padding-left:20px;

    color:inherit;
}

.sidebar .navbar-brand span{

    background:
        linear-gradient(
            135deg,
            #22c55e,
            #14b8a6
        );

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

    background:
        rgba(34,197,94,0.15);
    color: #22c55e;

    transform:translateX(5px);
}

.light-theme .sidebar .nav-link:hover{

    background:
        rgba(16,185,129,0.10);

    transform:translateX(5px);
}

.sidebar .nav-link.active{

    background:
        linear-gradient(
            135deg,
            #22c55e,
            #14b8a6
        );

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

    transition:0.25s ease;

    backdrop-filter:blur(14px);
}

.dark-theme .toggle-btn{

    background:
        rgba(15,23,42,0.75);

    border:
        1px solid rgba(34,197,94,0.20);

    color:white;
}

.light-theme .toggle-btn{

    background:
        rgba(255,255,255,0.82);

    border:
        1px solid rgba(16,185,129,0.18);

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

<body class="<?= bodyTheme($theme) ?>">

<button class="toggle-btn" onclick="toggleSidebar()">

    <i class="bi bi-list"></i>

</button>

<div
    class="overlay"
    id="overlay"
    onclick="toggleSidebar()">
</div>

<div class="sidebar" id="sidebar">

    <a class="navbar-brand d-block mt-4 mb-4" href="#">

        Community <span>Connect</span>

    </a>

    <div class="theme-btn">

        <a
            href="#"
            class="nav-link"
            onclick="toggleTheme()">

            <i
                id="themeIcon"
                class="bi <?= ($theme === 'dark')
                    ? 'bi-moon-stars-fill'
                    : 'bi-sun-fill'; ?>">
            </i>

            Toggle Theme

        </a>

    </div>

    <ul class="nav flex-column">

        <li>
            <a href="user_dashboard.php" class="nav-link <?= $current_page == 'user_dashboard.php' ? 'active': '' ?>">
                <i class="bi bi-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="services.php" class="nav-link <?= $current_page == 'services.php' ? 'active' : '' ?>">
                <i class="bi bi-grid"></i>
                Services
            </a>
        </li>

        <li>
            <a href="user_requests.php" class="nav-link <?= $current_page == 'user_requests.php' ? 'active' : ''?>">
                <i class="bi bi-list-check"></i>
                My Requests
            </a>
        </li>

        <li>
            <a href="user_profile.php" class="nav-link <?=  $current_page == 'user_profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person"></i>
                Profile
            </a>
        </li>

        <li>
            <a
                href="../auth/logout.php"
                class="nav-link text-danger">

                <i class="bi bi-box-arrow-right"></i>
                Logout

            </a>
        </li>

    </ul>

</div>

<script>

function toggleSidebar(){

    document
        .getElementById("sidebar")
        .classList.toggle("active");

    document
        .getElementById("overlay")
        .classList.toggle("active");
}

</script>

<script src="../includes/theme-toggle.js"></script>

</body>
</html>
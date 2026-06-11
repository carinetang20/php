<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";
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
}

.sidebar.closed {
    transform: translateX(-100%);
}

.sidebar-menu {
    flex: 1;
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
    font-family:'Pacifico', cursive;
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
    background:rgba(34,197,94,0.15);
    transform:translateX(5px);
    color: #22c55e;
}

.light-theme .sidebar .nav-link:hover{
    background:rgba(16,185,129,0.10);
    transform:translateX(5px);
    color: #22c55e;

}

.sidebar .nav-link.active{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.sidebar-toggle{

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

.dark-theme .sidebar-toggle{

    background:
        rgba(15,23,42,0.75);

    border:
        1px solid rgba(34,197,94,0.20);

    color:white;
}

.light-theme .sidebar-toggle{

    background:
        rgba(255,255,255,0.82);

    border:
        1px solid rgba(16,185,129,0.18);

    color:#0f172a;
}

.sidebar-toggle:hover{
    transform:translateY(-2px);
}



.overlay{

    position:fixed;
    inset:0;

    background:rgba(0,0,0,0.35);

    opacity:0;
    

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

<body class="<?= $theme ?>-theme">
<button class="sidebar-toggle" onclick="toggleSidebar()">
   <i class="bi bi-layout-sidebar-inset"></i>
</button>

<div class="sidebar" id="sidebar">

    <div class="position-relative mb-4 py-2">
        <a class="navbar-brand d-block mt-5 pe-4" href="#">
            Community <span>Connect</span>
        </a>
    </div>

    <ul class="nav flex-column sidebar-menu">

        <li>
            <a href="user_dashboard.php"
               class="nav-link <?= $current_page == 'user_dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="services.php"
               class="nav-link <?= $current_page == 'services.php' ? 'active' : '' ?>">
                <i class="bi bi-grid"></i>
                Services
            </a>
        </li>

        <li>
            <a href="user_requests.php"
               class="nav-link <?= $current_page == 'user_requests.php' ? 'active' : '' ?>">
                <i class="bi bi-list-check"></i>
                My Requests
            </a>
        </li>

        <li>
            <a href="user_profile.php"
               class="nav-link <?= $current_page == 'user_profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person"></i>
                Profile
            </a>
        </li>

    </ul>

    <div class="sidebar-bottom">

        
            <a href="#"
               class="nav-link"
               onclick="toggleTheme()">

                <i id="themeIcon"
                   class="bi <?= ($theme === 'dark')
                        ? 'bi-moon-stars-fill'
                        : 'bi-sun-fill'; ?>">
                </i>

                Theme
            </a>
      

        <a href="../auth/logout.php"
           class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

</div>






<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("closed");
    document.querySelector(".main-content").classList.toggle("full");
}
</script>

</body>
</html>
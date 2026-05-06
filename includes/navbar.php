<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$root = (strpos($_SERVER['PHP_SELF'], '/user/') !== false ||
         strpos($_SERVER['PHP_SELF'], '/auth/') !== false)
         ? '../'
         : '';
?>

<style>
.nav-btn {
    border-radius: 10px;
    transition: all 0.3s ease;
    border: 1px solid;
    background-color: transparent !important;
}

/* dashboard */
.btn-dashboard {
    color: #38bdf8 !important;
    border-color: #38bdf8 !important;
}
.btn-dashboard:hover {
    background-color: #38bdf8 !important;
    color: #000 !important;
}

/* services */
.btn-services {
    color: #facc15 !important;
    border-color: #facc15 !important;
}
.btn-services:hover {
    background-color: #facc15 !important;
    color: #000 !important;
}

/* requests */
.btn-requests {
    color: #fb923c !important;
    border-color: #fb923c !important;
}
.btn-requests:hover {
    background-color: #fb923c !important;
    color: #000 !important;
}

/* logout */
.btn-logout {
    color: #ef4444 !important;
    border-color: #ef4444 !important;
}
.btn-logout:hover {
    background-color: #ef4444 !important;
    color: #fff !important;
}
</style>

<nav class="navbar navbar-dark bg-black border-bottom border-secondary">
    <div class="container">

        <span class="navbar-brand">Community Connect</span>

        <div class="d-flex gap-2">

            <a href="<?= $root ?>dashboard.php" class="btn nav-btn btn-dashboard btn-sm">
                <i class="bi bi-house"></i> Dashboard
            </a>

            <a href="<?= $root ?>user/services.php" class="btn nav-btn btn-services btn-sm">
                <i class="bi bi-grid"></i> Services
            </a>

            <a href="<?= $root ?>user/my_requests.php" class="btn nav-btn btn-requests btn-sm">
                <i class="bi bi-list"></i> My Requests
            </a>

            <a href="<?= $root ?>auth/logout.php" class="btn nav-btn btn-logout btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>

        </div>

    </div>
</nav>
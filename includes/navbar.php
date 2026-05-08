<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$root = (strpos($_SERVER['PHP_SELF'], '/user/') !== false ||
         strpos($_SERVER['PHP_SELF'], '/auth/') !== false)
         ? '../'
         : '';
?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

    .modern-navbar{
        background: rgba(15,23,42,0.95);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.08);
        padding: 14px 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.25);
    }

    .brand-logo{
        font-size: 1.3rem;
        font-weight: bold;
        color: white !important;
        letter-spacing: 0.5px;
    }

    .brand-logo span{
        color: #60a5fa;
    }

    .nav-btn{
        border-radius: 12px;
        padding: 8px 16px;
        font-weight: 500;
        transition: 0.25s ease;
        border: 1px solid transparent;
        background: transparent;
    }

    .nav-btn i{
        margin-right: 5px;
    }

    /* Dashboard */
    .btn-dashboard{
        color: #38bdf8 !important;
        border-color: rgba(56,189,248,0.35) !important;
        background: rgba(56,189,248,0.08);
    }

    .btn-dashboard:hover{
        background: #38bdf8 !important;
        color: #000 !important;
       
    }

    /* Services */
    .btn-services{
        color: #facc15 !important;
        border-color: rgba(250,204,21,0.35) !important;
        background: rgba(250,204,21,0.08);
    }

    .btn-services:hover{
        background: #facc15 !important;
        color: #000 !important;
        
    }

    /* Requests */
    .btn-requests{
        color: #fb923c !important;
        border-color: rgba(251,146,60,0.35) !important;
        background: rgba(251,146,60,0.08);
    }

    .btn-requests:hover{
        background: #fb923c !important;
        color: #000 !important;
        
    }

    /* Logout */
    .btn-logout{
        color: #ef4444 !important;
        border-color: rgba(239,68,68,0.35) !important;
        background: rgba(239,68,68,0.08);
    }

    .btn-logout:hover{
        background: #ef4444 !important;
        color: white !important;
        
    }

    @media(max-width:768px){

        .navbar-buttons{
            margin-top: 15px;
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .nav-btn{
            flex: 1;
            text-align: center;
        }
    }

</style>

<nav class="navbar navbar-expand-lg modern-navbar">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand brand-logo" href="<?= $root ?>dashboard.php">
            <i class="bi bi-people-fill"></i>
            Community <span>Connect</span>
        </a>

        <!-- MOBILE TOGGLE -->
        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAVIGATION -->
        <div class="collapse navbar-collapse justify-content-end"
             id="navbarNav">

            <div class="d-flex gap-2 navbar-buttons">

                <a href="<?= $root ?>dashboard.php"
                   class="btn nav-btn btn-dashboard">

                    <i class="bi bi-house-door-fill"></i>
                    Dashboard

                </a>

                <a href="<?= $root ?>user/services.php"
                   class="btn nav-btn btn-services">

                    <i class="bi bi-grid-fill"></i>
                    Services

                </a>

                <a href="<?= $root ?>user/my_requests.php"
                   class="btn nav-btn btn-requests">

                    <i class="bi bi-list-check"></i>
                    My Requests

                </a>

                <a href="<?= $root ?>auth/logout.php"
                   class="btn nav-btn btn-logout">

                    <i class="bi bi-box-arrow-right"></i>
                    Logout

                </a>

            </div>

        </div>

    </div>

</nav>
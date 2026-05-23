<?php
session_start();

include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])){
    header("Location:../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$totalUsers = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM users WHERE role='user'"))[0] ?? 0;

$totalServices = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM services"))[0] ?? 0;

$totalRequests = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM requests"))[0] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{

    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.14), transparent 30%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.14), transparent 30%),
        #020617;

    color:white;

    opacity:0;

    transform: translateY(15px);

    animation: pageIn 0.7s ease forwards;

    min-height:100vh;
}

@keyframes pageIn{

    to{
        opacity:1;
        transform: translateY(0);
    }
}

.dashboard-hero{

    border-radius: 30px;

    padding: 50px;

    margin-bottom: 40px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);

    border: 1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 25px 60px rgba(0,0,0,0.45),
        inset 0 1px 1px rgba(255,255,255,0.05);

    position: relative;

    overflow:hidden;
}

.dashboard-hero::before{

    content:"";

    position:absolute;

    top:-80px;
    right:-80px;

    width:220px;
    height:220px;

    background: rgba(34,197,94,0.28);

    filter: blur(95px);

    opacity:0.8;
}

.dashboard-hero::after{

    content:"";

    position:absolute;

    bottom:-100px;
    left:-100px;

    width:240px;
    height:240px;

    background: rgba(20,184,166,0.20);

    filter: blur(100px);
}

.dashboard-hero h1{

    font-weight:800;

    position:relative;

    z-index:2;
}

.dashboard-hero p{

    position:relative;

    z-index:2;

    color:#cbd5e1;
}

.stat-card{

    position: relative;

    padding:30px;

    border-radius:28px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(18px);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 18px 40px rgba(0,0,0,0.35);

    transition:0.45s ease;

    overflow:hidden;

    height:100%;
}

.stat-card:hover{

    transform:
        translateY(-10px)
        scale(1.02);

    border:1px solid rgba(34,197,94,0.35);

    box-shadow:
        0 30px 70px rgba(0,0,0,0.55),
        0 0 25px rgba(34,197,94,0.10);
}

.stat-card::after{

    content:"";

    position:absolute;

    inset:0;

    border-radius:28px;

    background: linear-gradient(
        120deg,
        transparent,
        rgba(34,197,94,0.16),
        rgba(20,184,166,0.14),
        transparent
    );

    opacity:0;

    transition:0.5s;

    pointer-events:none;
}

.stat-card:hover::after{
    opacity:1;
}

.stat-icon{

    width:65px;
    height:65px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    background: rgba(34,197,94,0.12);

    border:1px solid rgba(34,197,94,0.25);

    margin-bottom:20px;

    box-shadow:
        0 0 20px rgba(34,197,94,0.08);
}

.stat-icon i{

    font-size:1.7rem;

    color:#4ade80;
}

.stat-title{

    color:#cbd5e1;

    font-size:1rem;

    margin-bottom:8px;
}

.stat-number{

    font-size:2rem;

    font-weight:800;
}

.glass-box{

    border-radius:28px;

    padding:30px;

    margin-top:30px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(18px);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 18px 40px rgba(0,0,0,0.35);
}

.glass-box h4{

    font-weight:700;

    margin-bottom:20px;
}

.activity-item{

    padding:16px 18px;

    border-radius:18px;

    margin-bottom:14px;

    background: rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.06);

    transition:0.3s ease;
}

.activity-item:hover{

    transform: translateX(6px);

    border-color: rgba(34,197,94,0.25);

    background: rgba(255,255,255,0.08);
}

.activity-item i{

    color:#4ade80;

    margin-right:10px;
}

.quick-btn{

    display:flex;

    align-items:center;
    justify-content:center;

    gap:10px;

    padding:14px;

    border-radius:18px;

    text-decoration:none;

    color:white;

    background: rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    transition:0.3s ease;
}

.quick-btn:hover{

    transform: translateY(-4px);

    border-color: rgba(34,197,94,0.25);

    background: rgba(255,255,255,0.08);

    color:white;
}

.quick-btn i{

    color:#4ade80;
}

</style>

</head>

<body>

<div class="container py-5">

    <div class="dashboard-hero text-center">

        <h1>
            <i class="bi bi-speedometer2 me-2"></i>
            Admin Dashboard
        </h1>

        <p class="mt-3 mb-0">
            Manage community services, users and requests easily
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="stat-title">
                    Total Users
                </div>

                <div class="stat-number">
                    <?= $totalUsers ?>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-kanban-fill"></i>
                </div>

                <div class="stat-title">
                    Total Services
                </div>

                <div class="stat-number">
                    <?= $totalServices ?>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-inbox-fill"></i>
                </div>

                <div class="stat-title">
                    Total Requests
                </div>

                <div class="stat-number">
                    <?= $totalRequests ?>
                </div>

            </div>

        </div>

    </div>

    <div class="glass-box">

        <h4>
            <i class="bi bi-lightning-charge-fill me-2 text-success"></i>
            Quick Actions
        </h4>

        <div class="row g-3">

            <div class="col-md-4">

                <a href="manage_users.php" class="quick-btn">
                    <i class="bi bi-people"></i>
                    Manage Users
                </a>

            </div>

            <div class="col-md-4">

                <a href="manage_services.php" class="quick-btn">
                    <i class="bi bi-grid"></i>
                    Manage Services
                </a>

            </div>

            <div class="col-md-4">

                <a href="messages_feedback.php" class="quick-btn">
                    <i class="bi bi-chat-left-dots"></i>
                    Feedback
                </a>

            </div>

        </div>

    </div>

    <div class="glass-box">

        <h4>
            <i class="bi bi-activity me-2 text-success"></i>
            Recent Activity
        </h4>

        <div class="activity-item">
            <i class="bi bi-check-circle-fill"></i>
            Request approved successfully
        </div>

        <div class="activity-item">
            <i class="bi bi-trash-fill"></i>
            Service removed from system
        </div>

        <div class="activity-item">
            <i class="bi bi-person-plus-fill"></i>
            New user registered
        </div>

        <div class="activity-item">
            <i class="bi bi-pencil-square"></i>
            Service information updated
        </div>

    </div>

</div>

</body>
</html>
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


$count = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM notifications WHERE is_read = 0"))[0] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>


body{
    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.14), transparent 30%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.14), transparent 30%),
        #020617;

    color:white;
    min-height:100vh;

    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}


.top-bar{
    position: sticky;
    top: 0;
    z-index: 999;

    background: rgba(2,6,23,0.7);
    backdrop-filter: blur(20px);

    border-bottom: 1px solid rgba(255,255,255,0.06);
}


.dashboard-hero{
    border-radius: 24px;
    padding: 40px;
    margin-bottom: 30px;

    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.06);
}

.dashboard-hero h1{
    font-weight: 800;
}


.stat-card{
    position: relative;
    padding: 30px;
    border-radius: 24px;

    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.06);

    transition: 0.3s ease;
    min-height: 160px;
}

.stat-card:hover{
    transform: translateY(-6px);
    border-color: rgba(34,197,94,0.3);
}

.stat-icon{
    width:60px;
    height:60px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:16px;

    background: rgba(34,197,94,0.12);
    margin-bottom: 15px;
}

.stat-icon i{
    font-size:1.5rem;
    color:#4ade80;
}

.stat-title{
    color:#cbd5e1;
}

.stat-number{
    font-size:1.8rem;
    font-weight:800;
}

.glass-box{
    margin-top: 30px;
    padding: 25px;

    border-radius: 24px;

    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.06);
}

.quick-btn{
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:center;

    padding:14px;
    border-radius:16px;

    text-decoration:none;
    color:white;

    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);

    transition: 0.3s ease;
}

.quick-btn:hover{
    transform: translateY(-4px);
    border-color: rgba(34,197,94,0.3);
    color:white;
}

.quick-btn i{
    color:#4ade80;
}


.activity-item{
    padding: 14px 16px;
    border-radius: 14px;

    margin-bottom: 10px;

    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.06);

    transition: 0.3s;
}

.activity-item:hover{
    transform: translateX(5px);
    border-color: rgba(34,197,94,0.25);
}


.notification-bell{
    position: relative;

    width:45px;
    height:45px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:14px;

    background: rgba(255,255,255,0.06);
    color:white;

    text-decoration:none;
}

.notification-bell:hover{
    background: rgba(34,197,94,0.2);
}

.notification-count{
    position:absolute;
    top:-6px;
    right:-6px;

    background:#ef4444;
    color:white;

    font-size:0.7rem;
    font-weight:700;

    min-width:20px;
    height:20px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50px;
    border:2px solid #020617;
}

</style>

</head>

<body>


<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center py-3">

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-speedometer2 text-success fs-4"></i>
            <h5 class="m-0">Admin Dashboard</h5>
        </div>

        <a href="admin_notifications.php" class="notification-bell">
            <i class="bi bi-bell-fill"></i>

            <?php if($count > 0): ?>
                <span class="notification-count"><?= $count ?></span>
            <?php endif; ?>
        </a>

    </div>
</div>


<div class="container py-4">

    <div class="dashboard-hero text-center">
        <h1>Welcome Back </h1>
        <p class="text-secondary mb-0">
            Manage users, services, requests, and system activity
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-title">Total Users</div>
                <div class="stat-number"><?= $totalUsers ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-kanban-fill"></i></div>
                <div class="stat-title">Total Services</div>
                <div class="stat-number"><?= $totalServices ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-inbox-fill"></i></div>
                <div class="stat-title">Total Requests</div>
                <div class="stat-number"><?= $totalRequests ?></div>
            </div>
        </div>

    </div>

    <div class="glass-box">
        <h5 class="mb-3">⚡ Quick Actions</h5>

        <div class="row g-3">

            <div class="col-md-4">
                <a href="volunteers.php" class="quick-btn">
                    <i class="bi bi-people"></i> Manage Users
                </a>
            </div>

            <div class="col-md-4">
                <a href="manage_services.php" class="quick-btn">
                    <i class="bi bi-grid"></i> Manage Services
                </a>
            </div>

            <div class="col-md-4">
                <a href="messages_feedback.php" class="quick-btn">
                    <i class="bi bi-chat-left-dots"></i> Feedback
                </a>
            </div>

        </div>
    </div>


    <div class="glass-box">
        <h5 class="mb-3">Recent Activity</h5>

        <div class="activity-item">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Request approved successfully
        </div>

        <div class="activity-item">
            <i class="bi bi-trash-fill text-danger me-2"></i>
            Recently deleted services
        </div>

        <div class="activity-item">
            <i class="bi bi-person-plus-fill text-info me-2"></i>
            New user registered
        </div>

        <div class="activity-item">
            <i class="bi bi-pencil-square text-warning me-2"></i>
            Service updated
        </div>

    </div>

</div>

</body>
</html>
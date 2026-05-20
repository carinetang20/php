<?php
session_start();

include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])){
    header("Location:../auth/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

$totalUsers = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0]??0;
$totalEvents = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM events"))[0]??0;
$totalServices = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM services"))[0]?? 0;
$totalRequests = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM requests"))[0] ?? 0;

$result = mysqli_query($conn,"SELECT * FROM notifications ORDER BY created_at DESC");
mysqli_query($conn,"UPDATE notifications SET is_read = 1"); 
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
                background: radial-gradient(circle at top left, #0f172a, #020617);
                color: white;
                font-family: 'Segoe UI', sans-serif;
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


        .glass{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 20px;
    padding: 22px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
}


.header{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
}


.stat-card{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 18px;
    padding: 20px;
    text-align: center;
    transition: 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover{
    transform: translateY(-6px);
    background: rgba(255,255,255,0.10);
}


.stat-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:3px;
    background: linear-gradient(90deg,#06b6d4,#3b82f6,#8b5cf6);
    opacity:0.7;
}


i.bi{
    color: rgba(255,255,255,0.95);
    text-shadow: 0 0 10px rgba(255,255,255,0.15);
}

.btn-glass{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.15);
    color: white;
    border-radius: 14px;
    transition: 0.25s ease;
}

.btn-glass:hover{
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
    color: white;
}


.activity{
    max-height: 300px;
    overflow-y: auto;
}

.activity-item{
    padding: 12px;
    border-radius: 12px;
    background: rgba(255,255,255,0.04);
    margin-bottom: 10px;
    transition: 0.2s;
}

.activity-item:hover{
    background: rgba(255,255,255,0.08);
}

.fade-in{
    animation: fadeIn 0.6s ease forwards;
}

@keyframes fadeIn{
    from{opacity:0; transform: translateY(10px);}
    to{opacity:1; transform: translateY(0);}
}
</style>
</head>

<body>

<div class="container py-4 fade-in">

    <div class="header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
            <p class="mb-0 text-white-50">Welcome back !</p>
        </div>

        <div class="d-flex gap-2">
            <a href="notifications.php" class="btn btn-glass">
                <i class="bi bi-bell"></i>
            </a>
            <a href="#" class="btn btn-glass">
                <i class="bi bi-gear"></i>
            </a>
        </div>
    </div>

    <div class="row g-3 my-4">

        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-people fs-3"></i>
                <h6 class="mt-2">Users</h6>
                <h3><?= $totalUsers ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-calendar-event fs-3"></i>
                <h6 class="mt-2">Events</h6>
                <h3><?= $totalEvents ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-kanban fs-3"></i>
                <h6 class="mt-2">Services</h6>
                <h3><?= $totalServices ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-inbox fs-3"></i>
                <h6 class="mt-2">Requests</h6>
                <h3><?= $totalRequests ?></h3>
            </div>
        </div>

    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="glass">
                <h5><i class="bi bi-lightning-charge"></i> Quick Actions</h5>

                <div class="d-grid gap-2 mt-3">

                    <a href="add_services.php" class="btn btn-glass">
                        <i class="bi bi-plus-circle"></i> Add Service
                    </a>

                    <a href="add_events.php" class="btn btn-glass">
                        <i class="bi bi-calendar-plus"></i> Add Event
                    </a>

                    <a href="add_volunteer.php" class="btn btn-glass">
                        <i class="bi bi-person-plus"></i> Add Volunteer
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="glass activity">
                <h5><i class="bi bi-activity"></i> Recent Activity</h5>

                <div class="activity-item">
                    <i class="bi bi-person-plus"></i> New user registered
                </div>

                <div class="activity-item">
                    <i class="bi bi-calendar-check"></i> Event created
                </div>

                <div class="activity-item">
                    <i class="bi bi-check-circle"></i> Request approved
                </div>

                <div class="activity-item">
                    <i class="bi bi-trash"></i> Service removed
                </div>

            </div>
        </div>

    </div>

</div>

</body>
</html>




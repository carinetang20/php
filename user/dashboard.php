<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/sidebar.php";

if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];



// My requests
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRequests = $stmt->get_result()->fetch_assoc()['total'];

// Approved
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalApproved = $stmt->get_result()->fetch_assoc()['total'];

// Pending
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalPending = $stmt->get_result()->fetch_assoc()['total'];

// Rejected
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE user_id=? AND status='rejected'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRejected = $stmt->get_result()->fetch_assoc()['total'];

$total = max($totalRequests, 1);

$approvedPercent = ($totalApproved / $total) * 100;
$pendingPercent = ($totalPending / $total) * 100;
$rejectedPercent = ($totalRejected / $total) * 100;

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .circle-chart{
    width: 180px;
    height: 180px;
    border-radius: 50%;

    background:
    conic-gradient(
        #22c55e 0% <?= $approvedPercent ?>%,
        #f59e0b <?= $approvedPercent ?>% <?= $approvedPercent + $pendingPercent ?>%,
        #ef4444 <?= $approvedPercent + $pendingPercent ?>% 100%
    );

    display: flex;
    align-items: center;
    justify-content: center;

    position: relative;
}

.circle-inner{
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: #111827;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

    color: white;
}

.circle-inner h2{
    margin: 0;
    font-weight: bold;
}

        body{
            background: #0f172a;
            color: white;
            opacity: 0;
            transform: translateY(20px) scale(0.98);
            filter: blur(8px);
            animation: pageIn 0.6s ease forwards;
        }
        body.fade-out{
            opacity: 0;
            transition: opacity 0.5s ease;
            transform: translateY(-20px) scale(1.02);
            filter: blur(8px);
            transition: 0.5s ease;
        }

        @keyframes pageIn{
        to{
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
}

        .dashboard-header{
            background: linear-gradient(135deg,#2563eb,#7c3aed);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .dashboard-header h1{
            font-weight: bold;
        }

        .stat-card{
            border: none;
            border-radius: 20px;
            padding: 25px;
            transition: 0.3s;
            color: white;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover{
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .stat-card i{
            font-size: 3rem;
            opacity: 0.25;
            position: absolute;
            right: 20px;
            bottom: 10px;
        }

        .card-title{
            font-size: 2rem;
            font-weight: bold;
        }

        .bg-blue{
            background: linear-gradient(135deg,#3b82f6,#1d4ed8);
        }

        .bg-purple{
            background: linear-gradient(135deg,#8b5cf6,#6d28d9);
        }

        .bg-green{
            background: linear-gradient(135deg,#22c55e,#15803d);
        }

        .bg-orange{
            background: linear-gradient(135deg,#f59e0b,#d97706);
        }

        .bg-red{
            background: linear-gradient(135deg,#ef4444,#b91c1c);
        }

        .section-title{
            font-weight: bold;
            margin-bottom: 20px;
        }

    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="container py-5 flex-grow-1">

 
    <div class="dashboard-header text-center">
        <h1>Welcome to Community Connect</h1>
        <p class="mb-0 mt-3">
            Manage your community services and requests easily in one place.
        </p>
    </div>

    <h4 class="section-title">Dashboard Overview</h4>

    <div class="row g-4">
    
<!-- Analytics Circle -->
<div class="col-12 mb-4">
    <div class="stat-card bg-blue shadow text-center">

        <h4 class="mb-4">Request Analytics</h4>

        <div class="circle-chart mx-auto mb-4">
            <div class="circle-inner">
                <h2><?= $totalRequests ?></h2>
                <small>Total</small>
            </div>
        </div>

        <div class="d-flex justify-content-center gap-4 flex-wrap">

            <div>
                <span class="badge bg-success p-2">
                    Approved <?= round($approvedPercent) ?>%
                </span>
            </div>

            <div>
                <span class="badge bg-warning text-dark p-2">
                    Pending <?= round($pendingPercent) ?>%
                </span>
            </div>

            <div>
                <span class="badge bg-danger p-2">
                    Rejected <?= round($rejectedPercent) ?>%
                </span>
            </div>

        </div>
    </div>
</div>
       

        <!-- My Requests -->
        <div class="col-md-6">
            <div class="stat-card bg-purple shadow">
                <h6>My Requests</h6>
                <div class="card-title"><?= $totalRequests ?></div>
                <i class="bi bi-list-task"></i>
            </div>
        </div>

        <!-- Approved -->
        <div class="col-md-6">
            <div class="stat-card bg-green shadow">
                <h6>Approved</h6>
                <div class="card-title"><?= $totalApproved ?></div>
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-md-6">
            <div class="stat-card bg-orange shadow">
                <h6>Pending</h6>
                <div class="card-title"><?= $totalPending ?></div>
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>

        <!-- Rejected -->
        <div class="col-md-6">
            <div class="stat-card bg-red shadow">
                <h6>Rejected</h6>
                <div class="card-title"><?= $totalRejected ?></div>
                <i class="bi bi-x-circle-fill"></i>
            </div>
        </div>

    </div>

</div>
<script>
function changePage(url){
    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 500);
}
</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>
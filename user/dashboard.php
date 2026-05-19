<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/header.php";
include "../includes/sidebar.css";
include "sidebar.php";


if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';

// Requests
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

<title>User Dashboard</title>


<style>
html,body{
    overflow-x: hidden;
}
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#0f172a;
    color:white;
    overflow-x:hidden;
    animation:pageFade 0.7s ease;
    min-height:100vh;
}



.bg-glow{
    position: fixed;
    inset: -120px;
    overflow: hidden;
    pointer-events: none;
    z-index: -1;

    background:
        radial-gradient(circle at 15% 20%, rgba(59,130,246,0.30), transparent 35%),
        radial-gradient(circle at 80% 30%, rgba(168,85,247,0.25), transparent 35%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.22), transparent 35%);

    filter: blur(100px);
    opacity: 0.9;

    animation: floatGlow 10s ease-in-out infinite alternate;
}

@keyframes floatGlow{
    from{
        transform: translateY(0px);
    }
    to{
        transform: translateY(-20px);
    }
}

@keyframes pageFade{
    from{
        opacity:0;
        transform:translateY(12px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}



.dashboard-header{
    position:relative;
    overflow:hidden;

    background:rgba(255,255,255,0.07);
    border:1px solid rgba(255,255,255,0.12);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:30px;

    padding:65px 35px;
    margin-bottom:40px;

    text-align:center;

    box-shadow:
        0 8px 32px rgba(0,0,0,0.35),
        inset 0 1px 0 rgba(255,255,255,0.08);
}

.dashboard-header::before{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    background:rgba(255,255,255,0.05);
    border-radius:50%;
    top:-120px;
    right:-90px;
}

.dashboard-header h1{
    font-size:2.8rem;
    font-weight:800;

    background:linear-gradient(
        90deg,
        #60a5fa,
        #a78bfa,
        #34d399
    );

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.dashboard-header p{
    opacity:0.82;
    font-size:1.05rem;
}



.section-title{
    font-weight:700;
    margin-bottom:25px;
    opacity:0.9;
}



.stat-card{
    position:relative;
    overflow:hidden;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);

    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);

    border-radius:24px;

    padding:28px;

    transition:0.4s ease;

    box-shadow:
        0 10px 30px rgba(0,0,0,0.25);

    opacity:0;
    transform:translateY(25px);
}

.stat-card.show{
    opacity:1;
    transform:translateY(0);
}

.stat-card::before{
    content:'';
    position:absolute;
    inset:0;

    background:linear-gradient(
        135deg,
        rgba(255,255,255,0.06),
        transparent
    );

    pointer-events:none;
}

.stat-card:hover{
    transform:translateY(-8px) scale(1.02);

    box-shadow:
        0 18px 50px rgba(0,0,0,0.4),
        0 0 25px rgba(59,130,246,0.15);
}

.stat-card i{
    color:#60a5fa;
    font-size:1.1rem;
}


.card-title{
    font-size:2.2rem;
    font-weight:800;
    margin-top:10px;
}

.circle-chart{
    width:210px;
    height:210px;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    background:conic-gradient(
        #22c55e 0% <?= $approvedPercent ?>%,
        #f59e0b <?= $approvedPercent ?>% <?= $approvedPercent + $pendingPercent ?>%,
        #ef4444 <?= $approvedPercent + $pendingPercent ?>% 100%
    );

    box-shadow:
        0 0 45px rgba(59,130,246,0.25);

    animation:pulse 3s infinite;
}

.circle-inner{
    width:135px;
    height:135px;

    border-radius:50%;

    background:#0f172a;

    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;

    border:1px solid rgba(255,255,255,0.08);
}

@keyframes pulse{
    0%{
        transform:scale(1);
    }
    50%{
        transform:scale(1.03);
    }
    100%{
        transform:scale(1);
    }
}

.btn-glass{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.12);
    color:white;

    backdrop-filter:blur(12px);

    border-radius:14px;

    transition:0.3s ease;
}

.btn-glass:hover{
    background:rgba(59,130,246,0.18);
    border-color:rgba(96,165,250,0.4);

    color:#fff;

    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(59,130,246,0.2);
}


.badge{
    padding:10px 14px;
    border-radius:12px;
    font-size:0.85rem;
}

@media(max-width:768px){

    .dashboard-header{
        padding:45px 20px;
    }

    .dashboard-header h1{
        font-size:2rem;
    }

    .circle-chart{
        width:180px;
        height:180px;
    }

    .circle-inner{
        width:115px;
        height:115px;
    }
}

</style>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="bg-glow"></div>

<div class="container py-5 flex-grow-1">

    <div class="dashboard-header">

        <h1>
            Welcome back,
            <?= htmlspecialchars($user_name) ?> !
        </h1>

        <p class="mt-3 mb-4">
            Community Connect allows you to join community services
            and help the people in need.
        </p>

        <a href="feedback.php" class="btn btn-glass">
            <i class="bi bi-chat-dots-fill me-2"></i>
            Give Feedback
        </a>

    </div>

    <h4 class="section-title">
        Dashboard Overview
    </h4>

    <div class="col-12 mb-4">

        <div class="stat-card text-center">

            <h4 class="mb-4">
                <i class="bi bi-pie-chart-fill me-2"></i>
                Request Analytics
            </h4>

            <div class="circle-chart mx-auto mb-4">

                <div class="circle-inner">

                    <div class="card-title counter"
                         data-target="<?= $totalRequests ?>">
                        0
                    </div>

                    <small>Total Requests</small>

                </div>

            </div>

            <div class="d-flex justify-content-center gap-3 flex-wrap">

                <span class="badge bg-success">
                    Approved <?= round($approvedPercent) ?>%
                </span>

                <span class="badge bg-warning text-dark">
                    Pending <?= round($pendingPercent) ?>%
                </span>

                <span class="badge bg-danger">
                    Rejected <?= round($rejectedPercent) ?>%
                </span>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-list-task me-2"></i>
                    My Requests
                </h6>

                <div class="card-title counter"
                     data-target="<?= $totalRequests ?>">
                    0
                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Approved
                </h6>

                <div class="card-title counter"
                     data-target="<?= $totalApproved ?>">
                    0
                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-hourglass-split me-2"></i>
                    Pending
                </h6>

                <div class="card-title counter"
                     data-target="<?= $totalPending ?>">
                    0
                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card">

                <h6>
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Rejected
                </h6>

                <div class="card-title counter"
                     data-target="<?= $totalRejected ?>">
                    0
                </div>

            </div>

        </div>

    </div>

</div>

<script>

function animateCounters(){

    document.querySelectorAll(".counter").forEach(counter => {

        let target = +counter.dataset.target;
        let current = 0;
        let step = target / 60;

        let timer = setInterval(() => {

            current += step;

            if(current >= target){

                counter.innerText = target;
                clearInterval(timer);

            }else{

                counter.innerText = Math.floor(current);

            }

        }, 16);

    });

}

function revealCards(){

    document.querySelectorAll(".stat-card").forEach((card, i) => {

        setTimeout(() => {

            card.classList.add("show");

        }, i * 120);

    });

}

window.addEventListener("load", () => {

    animateCounters();
    revealCards();

});

</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>
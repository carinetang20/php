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
<title>Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>


.bg-glow{
    position: fixed;
    inset: 0;
    background:
        radial-gradient(circle at 15% 20%, #3b82f6 0%, transparent 40%),
        radial-gradient(circle at 80% 30%, #8b5cf6 0%, transparent 40%),
        radial-gradient(circle at 50% 80%, #22c55e 0%, transparent 40%);
    opacity: 0.22;
    filter: blur(90px);
    z-index: -1;
    animation: floatGlow 12s ease-in-out infinite alternate;
}

@keyframes floatGlow {
    from { transform: translateY(0px) scale(1); }
    to { transform: translateY(-40px) scale(1.05); }
}


body{
    background: #0f172a;
    color: white;
    overflow-x: hidden;
    animation: pageIn 0.6s ease;
}

@keyframes pageIn{
    from { opacity:0; transform: translateY(12px); }
    to { opacity:1; transform: translateY(0); }
}


.dashboard-header{
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(16px);
    border-radius: 25px;
    padding: 55px 30px;
    text-align: center;
    margin-bottom: 35px;
    position: relative;
    overflow: hidden;
}

.dashboard-header h1{
    font-weight: 800;
    font-size: 2.4rem;
    background: linear-gradient(90deg,#60a5fa,#a78bfa,#34d399);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}


.stat-card{
    border-radius: 22px;
    padding: 25px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(14px);
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.35s ease;

    opacity: 0;
    transform: translateY(20px);
}

.stat-card.show{
    opacity: 1;
    transform: translateY(0);
}

.stat-card:hover{
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 25px 60px rgba(0,0,0,0.45);
}

.card-title{
    font-size: 2rem;
    font-weight: 800;
}


.circle-chart{
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: conic-gradient(
        #22c55e 0% <?= $approvedPercent ?>%,
        #f59e0b <?= $approvedPercent ?>% <?= $approvedPercent + $pendingPercent ?>%,
        #ef4444 <?= $approvedPercent + $pendingPercent ?>% 100%
    );
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow: 0 0 45px rgba(59,130,246,0.25);
    animation: pulse 3s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.03); }
    100% { transform: scale(1); }
}

.circle-inner{
    width:130px;
    height:130px;
    border-radius:50%;
    background:#0f172a;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
}

.section-title{
    font-weight: 700;
    margin: 25px 0;
    opacity: 0.9;
}

</style>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="bg-glow"></div>

<div class="container py-5 flex-grow-1">


<div class="dashboard-header">
    <h1>Welcome to Community Connect</h1>
    <p class="mt-3 mb-0">
        Manage your community requests with clarity and speed.
    </p>
</div>

<h4 class="section-title">Dashboard Overview</h4>

<div class="col-12 mb-4">
    <div class="stat-card text-center">

        <h4 class="mb-3">Request Analytics</h4>

        <div class="circle-chart mx-auto mb-4">
            <div class="circle-inner">
                <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>
                <small>Total</small>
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
        <h6><i class="bi bi-list-task me-2"></i>My Requests</h6>
        <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>
    </div>
</div>

<div class="col-md-6">
    <div class="stat-card">
        <h6><i class="bi bi-check-circle-fill me-2"></i>Approved</h6>
        <div class="card-title counter" data-target="<?= $totalApproved ?>">0</div>
    </div>
</div>

<div class="col-md-6">
    <div class="stat-card">
        <h6><i class="bi bi-hourglass-split me-2"></i>Pending</h6>
        <div class="card-title counter" data-target="<?= $totalPending ?>">0</div>
    </div>
</div>

<div class="col-md-6">
    <div class="stat-card">
        <h6><i class="bi bi-x-circle-fill me-2"></i>Rejected</h6>
        <div class="card-title counter" data-target="<?= $totalRejected ?>">0</div>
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
            } else {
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
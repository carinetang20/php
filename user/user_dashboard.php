<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';

$user_id = $_SESSION['user_id'] ?? 0;
$theme = getTheme($conn, $user_id);



$search = "";
$likeSearch = "%";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ? OR description LIKE ?");
    $stmt->bind_param("ss", $likeSearch,$likeSearch);
    $stmt->execute();

    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM services ORDER BY event_date ASC");
}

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

if ($totalRequests > 0){
    $approvedPercent = ($totalApproved / $totalRequests) * 100;
    $pendingPercent = ($totalPending / $totalRequests) * 100;
    $rejectedPercent = ($totalRejected / $totalRequests) * 100;
}else{
    $approvedPercent = 0;
    $pendingPercent = 0;
    $rejectedPercent = 0;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">
<style>

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}
.container{
    position:relative;
    z-index:2;
}

.dashboard-top{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

.dashboard-header{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;

    position:relative;
    overflow:hidden;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    transition:0.35s ease;
}

.dashboard-header::before{
    content:"";

    position:absolute;
    top:-80px;
    right:-80px;

    width:240px;
    height:240px;

    background:rgba(34,197,94,0.25);

    filter:blur(100px);
}

.dashboard-header h1{
    font-weight:800;
    font-size:2.4rem;

    position:relative;
    z-index:2;
}

.dashboard-header p{
    position:relative;
    z-index:2;
}

.hero-badge{
    display:inline-flex;
    align-items:center;

    padding:10px 18px;

    border-radius:50px;

    font-size:0.9rem;
    font-weight:600;

    transition:0.3s ease;
}

.hero-title{
    font-size:3rem;
    font-weight:900;
    font-family:'Pacifico', cursive; 
    line-height:1.2;
}

.hero-buttons{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.hero-text{
    line-height:1.8;
}

.image-glow-wrapper{
    position:relative;

    display:flex;
    justify-content:center;
    align-items:center;
}

.glow-circle{
    position:absolute;

    width:320px;
    height:320px;

    border-radius:50%;

    background:
    radial-gradient(
        circle,
        rgba(34,197,94,0.45) 0%,
        rgba(16,185,129,0.18) 40%,
        transparent 75%
    );

    filter:blur(45px);

    animation:pulseGlow 4s ease-in-out infinite;
}

.dashboard-img{
    position:relative;
    z-index:2;

    width:100%;
    max-width:370px;

    animation:floatImage 4s ease-in-out infinite;

    filter:
    drop-shadow(0 25px 45px rgba(34,197,94,0.35));
}

.search-wrapper{
    margin-bottom:25px;
}

.search-box{
    display:flex;
    align-items:center;
    gap:10px;

    padding:12px 16px;

    border-radius:18px;

    backdrop-filter:blur(16px);
    -webkit-backdrop-filter:blur(16px);

    transition:0.3s ease;
}

.search-box:hover{
    transform:translateY(-2px);
}

.search-box input{
    flex:1;

    background:transparent;
    border:none;
    outline:none;

    color:inherit;
}

.search-box button{
    border:none;

    padding:8px 14px;

    border-radius:12px;

    font-weight:600;

    transition:0.3s ease;
}

.stat-card{
    border-radius:28px;

    padding:28px;

    opacity:0;
    transform:translateY(25px);

    cursor:pointer;

    transition:0.35s ease;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
}

.stat-card.show{
    opacity:1;
    transform:translateY(0);
}

.stat-card:hover{
    transform:translateY(-8px);
}

.stat-card i{
    font-size:1.2rem;
}

.card-title{
    font-size:2rem;
    font-weight:800;

    margin-top:8px;
}

.circle-chart{
    width:180px;
    height:180px;
    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    position:relative;

    border:10px solid rgba(255,255,255,0.12);
}
.light-theme .circle-chart{
    border:10px solid rgba(15,23,42,0.08);
}

.dark-theme .circle-chart{
    border:10px solid rgba(255,255,255,0.12);
}
.circle-inner{
    width:135px;
    height:135px;

    border-radius:50%;

    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;

    transition:0.35s ease;
}

.notification-btn{
    width:55px;
    height:55px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:18px;

    text-decoration:none;

    position:relative;

    transition:0.35s ease;
}

.notification-btn:hover{
    transform:translateY(-4px) scale(1.03);
}

.notification-btn i{
    font-size:1.35rem;
}

.notification-dot{
    position:absolute;

    top:12px;
    right:12px;

    width:10px;
    height:10px;

    border-radius:50%;
}
.about-btn{
    width:55px;
    height:55px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:18px;

    text-decoration:none;

    position:relative;

    transition:0.35s ease;

}
.about-btn:hover{
    transform:translateY(-4px) scale(1.03);
}
.about-btn i {
    font-size:1.3rem;
}


.empty-box{
    border-radius:25px;

    padding:50px;

    text-align:center;

    transition:0.35s ease;
}

.badge{
    padding:10px 14px;
    border-radius:12px;
}

.dark-theme{

    background:
    radial-gradient(circle at top left,#0f172a,#020617);

    color:white;
}

.dark-theme .dashboard-header{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
    0 20px 50px rgba(0,0,0,0.35);
}

.dark-theme .hero-badge{
    background:rgba(34,197,94,0.15);

    color:#bbf7d0;

    border:1px solid rgba(34,197,94,0.25);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .search-box input{
    color:white;
}

.dark-theme .search-box button{
    background:linear-gradient(135deg,#22c55e,#14b8a6);

    color:white;
}

.dark-theme .stat-card{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    color:white;

    box-shadow:
    0 20px 40px rgba(0,0,0,0.25);
}



.dark-theme .circle-inner{
    background:#0f172a;

    color:white;
}

.dark-theme .notification-btn{
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    color:white;
}

.dark-theme .notification-dot{
    background:#22c55e;
}



.dark-theme .empty-box{
    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);
}


.dark-theme::-webkit-scrollbar-thumb{
    background:#22c55e;
}

.light-theme{

    background:
    linear-gradient(135deg,#ecfdf5,#f0fdf4);

    color:#0f172a;
}

.light-theme .dashboard-header{
    background:rgba(255,255,255,0.88);

    border:1px solid rgba(15,23,42,0.06);

    box-shadow:
    0 20px 50px rgba(15,23,42,0.08);
}

.light-theme .hero-badge{
    background:rgba(34,197,94,0.12);

    color:#15803d;

    border:1px solid rgba(34,197,94,0.18);
}

.light-theme .search-box{
    background:white;

    border:1px solid #dbe4ea;

    box-shadow:
    0 10px 30px rgba(15,23,42,0.05);
}

.light-theme .search-box input{
    color:#0f172a;
}

.light-theme .search-box button{
    background:
    linear-gradient(135deg,#22c55e,#14b8a6);

    color:white;
}

.light-theme .stat-card{
    background:rgba(255,255,255,0.88);

    border:1px solid rgba(15,23,42,0.06);

    color:#0f172a;

    box-shadow:
    0 15px 35px rgba(15,23,42,0.08);
}



.light-theme .circle-inner{
    background:white;

    color:#0f172a;
}

.light-theme .notification-btn{
    background:white;

    border:1px solid rgba(15,23,42,0.06);

    color:#0f172a;

    box-shadow:
    0 10px 25px rgba(15,23,42,0.06);
}

.light-theme .notification-dot{
    background:#22c55e;
}


.light-theme .empty-box{
    background:rgba(255,255,255,0.88);

    border:1px solid rgba(15,23,42,0.06);
}

.light-theme::-webkit-scrollbar-thumb{
    background:#14b8a6;
}

@keyframes floatImage{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-14px);
    }

    100%{
        transform:translateY(0px);
    }
}

@keyframes pulseGlow{

    0%{
        transform:scale(1);
    }

    50%{
        transform:scale(1.08);
     
    }

    100%{
        transform:scale(1);
        
    }
}

@media(max-width:768px){

    .hero-title{
        font-size:2.2rem;
    }

    .hero-buttons{
        justify-content:center;
    }

    .dashboard-header{
        padding:40px 25px;
    }

    .dashboard-header h1{
        font-size:2rem;
    }

    .circle-chart{
        width:180px;
        height:180px;
    }

    .circle-inner{
        width:120px;
        height:120px;
    }
}

::-webkit-scrollbar{
    width:10px;
}

::-webkit-scrollbar-track{
    background:transparent;
}

::-webkit-scrollbar-thumb{
    border-radius:20px;
}
</style>
</head>


<body class="<?= htmlspecialchars(trim(bodyTheme($theme))) ?>"><div class="container py-5">

    <div class="dashboard-top">
        <a href="user_notifications.php" class="notification-btn">
            <i class="bi bi-bell"></i>

            <span class="notification-dot"></span>
        </a>
    </div>
    <div class="dashboard-top">
        <a href="about.php" class="about-btn">
            <i class="bi bi-info-circle"></i>
        </a>
    </div>

   <div class="dashboard-header">

    <div class="row align-items-center">

        <div class="col-lg-7 text-lg-start text-center">

            <span class="hero-badge">
                <i class="bi bi-stars me-2"></i>
                Community Service 
            </span>

            <h1 class="hero-title mt-3">
                Welcome back,
                <?= htmlspecialchars($user_name) ?>!
            </h1>

            <p class="hero-text mt-4">

                Community Connect is a digital platform designed to help users from all around the world to join community services and stay connected with local programs in a faster and more convenient way.

            </p>

            <div class="hero-buttons mt-4">

                

                <a href="user_feedback.php" class="btn-glass px-4">
                    <i class="bi bi-chat-dots-fill me-2"></i>
                    Give Feedback
                </a>

            </div>

        </div>


      
        <div class="col-lg-5 text-center mt-4 mt-lg-0">

            <div class="image-glow-wrapper">

                <div class="glow-circle"></div>

                <img src="../images/dashboard.png"
                     class="dashboard-img"
                     alt="Dashboard Image">

            </div>

        </div>

    </div>

</div>
<form method="GET" class="mb-5">
        <div class="input-group search-box shadow-lg">

            <span class="input-group-text bg-transparent border-0 text-success">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="search"
                   placeholder="Search services..."
                   value="<?= $search ?>">

            <button class="searchbtn px-4">
                Search
            </button>
        </div>
    </form>

    <h4 class="mb-4">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard Overview
    </h4>

    <div class="stat-card text-center mb-4">

        <h5 class="mb-3">
            <i class="bi bi-pie-chart-fill me-2"></i>
            Total Requests
        </h5>

        <div class="circle-chart mx-auto mb-3"

<?php if($totalRequests > 0): ?>

style="
background:
conic-gradient(
#22c55e 0% <?= $approvedPercent ?>%,
#facc15 <?= $approvedPercent ?>% <?= $approvedPercent + $pendingPercent ?>%,
#ef4444 <?= $approvedPercent + $pendingPercent ?>% 100%
);
"

<?php endif; ?>

>

            <div class="circle-inner">
                <div class="card-title counter" data-target="<?= $totalRequests ?>">0</div>

                <small>
                    <i class="bi bi-clipboard-data me-1"></i>
                    Total
                </small>
            </div>

        </div>

        <div class="d-flex justify-content-center gap-2 flex-wrap">

            <span class="badge bg-success">
                <i class="bi bi-check-circle me-1"></i>
                Approved <?= round($approvedPercent) ?>%
            </span>

            <span class="badge bg-warning text-dark">
                <i class="bi bi-hourglass-split me-1"></i>
                Pending <?= round($pendingPercent) ?>%
            </span>

            <span class="badge bg-danger">
                <i class="bi bi-x-circle me-1"></i>
                Rejected <?= round($rejectedPercent) ?>%
            </span>

        </div>

    </div>

    <div class="row g-2">

        <div class="col-md-6">

            <div class="stat-card"
                onclick="window.location.href='approved.php'">

                <h6>
                    <i class="bi bi-check-circle me-2 text-success"></i>
                    Approved
                </h6>

                <div class="card-title counter" data-target="<?= $totalApproved ?>">0</div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card"
                 onclick="window.location.href='pending.php'">

                <h6>
                    <i class="bi bi-hourglass-split me-2 text-success"></i>
                    Pending
                </h6>

                <div class="card-title counter" data-target="<?= $totalPending ?>">0</div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="stat-card"
                onclick="window.location.href='rejected.php'">

                <h6>
                    <i class="bi bi-x-circle me-2 text-success"></i>
                    Rejected
                </h6>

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
<script src="../includes/theme-toggle.js"></script>

<?php include "../includes/footer.html"; ?>

</body>
</html>
<?php
session_start();

include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])){
    header("Location:../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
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

$totalUsers = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM users WHERE role='user'"))[0] ?? 0;

$totalServices = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM services"))[0] ?? 0;

$totalRequests = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM requests"))[0] ?? 0;

$approvedRequests = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM requests WHERE status='approved'"))[0] ?? 0;

$rejectedRequests = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM requests WHERE status='rejected'"))[0] ?? 0;

$pendingRequests = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM requests WHERE status='pending'"))[0] ?? 0;

$count = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM notifications WHERE is_read = 0"))[0] ?? 0;


$recentUsers = mysqli_query($conn,
"SELECT firstName, lastName, email FROM users ORDER BY id DESC LIMIT 5");

$recentRequests = mysqli_query($conn,
"SELECT * FROM requests ORDER BY id DESC LIMIT 5");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">
<style>

body{
    animation: pageIn 0.7s ease forwards;
}
@keyframes pageIn{

    to{
        opacity:1;
        transform: translateY(0);
    }
}
.top-bar{
    position:sticky;
    top:0;
    z-index:999;

    backdrop-filter:blur(18px);

    background:rgba(15,23,42,0.75);

    border-bottom:1px solid rgba(255,255,255,0.06);
}

.search-box{
    position:relative;
    width:320px;
}

.search-box input{
    width:100%;
    padding:12px 45px 12px 16px;

    border:none;
    outline:none;

    border-radius:16px;

    background:rgba(255,255,255,0.06);
    color:white;

    border:1px solid rgba(255,255,255,0.08);
}

.search-box input:focus{
    border-color:rgba(34,197,94,0.5);
    box-shadow:0 0 15px rgba(34,197,94,0.2);
}

.search-box i{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    color:#4ade80;
}

.dashboard-hero{
    padding:40px;
    border-radius:26px;

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.06);

    margin-bottom:30px;
}

.dashboard-hero h1{
    font-weight:800;
    color:#4ade80;
}

.stat-card{
    position:relative;

    padding:28px;
    border-radius:24px;

    overflow:hidden;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.15);

    backdrop-filter:blur(16px);

    transition:0.35s ease;
}

.stat-card:hover{
    transform:translateY(-7px);
    border-color:#22c55e;
    box-shadow:0 0 20px rgba(34,197,94,0.18);
}

.stat-icon{
    width:60px;
    height:60px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:18px;

    font-size:1.4rem;

    background:rgba(34,197,94,0.12);
    color:#4ade80;
}


.light-theme.stat-title{
    color:black;
}
.dark-theme .stat-title{
    color:white;
}
.light-theme.stat-number{
    font-size:2rem;
    font-weight:800;
    color:black;
}
.dark-theme.stat-number{
   font-size:2rem;
    font-weight:800;
    color:white; 
}

.glass-box{
    margin-top:30px;

    padding:25px;
    border-radius:24px;

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(34,197,94,0.12);

    backdrop-filter:blur(16px);
}




.quick-btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    color:white;
    border:1px solid rgba(255,255,255,0.08);
    background:rgba(255,255,255,0.05);
    text-decoration:none;
    padding:16px;
    border-radius:18px;
    text-decoration:none;
    transition:0.3s;    
}

.dark-theme .quick-btn:hover{
    transform:translateY(-4px);
    border-color:#22c55e;
    background:rgba(34,197,94,0.12);
    color:white;
}

.light-theme .quick-btn:hover{
    transform:translateY(-4px);
    border-color:#22c55e;
    background:rgba(34,197,94,0.12);
    color:#0f172a;
}
.quick-btn i{
    color:#4ade80;
}

.activity-item{
    padding:15px;
    border-radius:16px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    margin-bottom:12px;

    transition:0.3s;
}

.activity-item:hover{
    transform:translateX(5px);

    border-color:#22c55e;

    background:rgba(34,197,94,0.08);
}

.notification-bell{
    position:relative;

    width:48px;
    height:48px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:16px;

    text-decoration:none;
    color:white;

    background:rgba(255,255,255,0.06);

    transition:0.3s;
}

.notification-bell:hover{
    background:rgba(34,197,94,0.18);
}

.notification-count{
    position:absolute;
    top:-5px;
    right:-5px;

    min-width:20px;
    height:20px;

    border-radius:50px;

    background:#ef4444;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:0.7rem;
    font-weight:700;
}

.table-dark-custom{
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}

.table-dark-custom tr{
    background:rgba(255,255,255,0.04);
    transition:0.3s;
}

.table-dark-custom tr:hover{
    background:rgba(34,197,94,0.08);
}

.table-dark-custom td{
    padding:15px;
}

.status-badge{
    padding:6px 14px;
    border-radius:50px;
    font-size:0.8rem;
    font-weight:700;
}

.pending{
    background:rgba(249,115,22,0.15);
    color:#fb923c;
}

.approved{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.rejected{
    background:rgba(239,68,68,0.15);
    color:#f87171;
}
input::placeholder{
    color:gray;
}

</style>
</head>

<body>

<div class="top-bar">
    <div class="container py-3 d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-speedometer2 fs-3 text-success"></i>
            <h4 class="m-0">Admin Dashboard</h4>
        </div>

        <div class="d-flex align-items-center gap-3">

            <div class="search-box">
                <input type="text" id="dashboardSearch"
                placeholder="Search users, requests, services...">

                <i class="bi bi-search"></i>
            </div>

            <a href="admin_notifications.php" class="notification-bell">
                <i class="bi bi-bell-fill"></i>

                <?php if($count > 0): ?>
                    <span class="notification-count">
                        <?= $count ?>
                    </span>
                <?php endif; ?>
            </a>

        </div>

    </div>
</div>


<div class="container py-4">

    <div class="dashboard-hero text-center">
        <h1>Welcome Back Admin</h1>

        <p class="text-secondary mb-0">
            Monitor requests, users, services and system analytics
        </p>
    </div>


    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card card-blue searchable">
                <div class="stat-icon blue">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="stat-title">Total Users</div>
                <div class="stat-number"><?= $totalUsers ?></div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="stat-card card-green searchable">
                <div class="stat-icon green">
                    <i class="bi bi-kanban-fill"></i>
                </div>

                <div class="stat-title">Total Services</div>
                <div class="stat-number"><?= $totalServices ?></div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="stat-card card-orange searchable">
                <div class="stat-icon orange">
                    <i class="bi bi-inbox-fill"></i>
                </div>

                <div class="stat-title">Total Requests</div>
                <div class="stat-number"><?= $totalRequests ?></div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="stat-card card-purple searchable">
                <div class="stat-icon purple">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="stat-title">Approved Requests</div>
                <div class="stat-number"><?= $approvedRequests ?></div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="stat-card card-red searchable">
                <div class="stat-icon red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>

                <div class="stat-title">Rejected Requests</div>
                <div class="stat-number"><?= $rejectedRequests ?></div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="stat-card card-orange searchable">
                <div class="stat-icon orange">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div class="stat-title">Pending Requests</div>
                <div class="stat-number"><?= $pendingRequests ?></div>
            </div>
        </div>

    </div>



    <div class="glass-box">

        <h5 class="mb-4">Quick Actions</h5>

        <div class="row g-3">

            <div class="col-md-3">
                <a href="manage_users.php" class="quick-btn">
                    <i class="bi bi-people"></i>
                    Manage Users
                </a>
            </div>

            <div class="col-md-3">
                <a href="manage_services.php" class="quick-btn">
                    <i class="bi bi-grid"></i>
                    Manage Services
                </a>
            </div>

            <div class="col-md-3">
                <a href="manage_requests.php" class="quick-btn">
                    <i class="bi bi-inbox"></i>
                    View Requests
                </a>
            </div>

            <div class="col-md-3">
                <a href="reports.php" class="quick-btn">
                    <i class="bi bi-bar-chart-fill"></i>
                    Reports
                </a>
            </div>

        </div>

    </div>



    <div class="row mt-4">

        <div class="col-lg-6">

            <div class="glass-box">

                <h5 class="mb-4">Recent Users</h5>

                <table class="table-dark-custom">

                    <?php while($user = mysqli_fetch_assoc($recentUsers)): ?>

                    <tr class="searchable">
                        <td>
                            <i class="bi bi-person-circle text-success me-2"></i>
                            <?= $user['firstName'] . " " . $user['lastName'] ?>
                        </td>

                        <td class="text-secondary">
                            <?= $user['email'] ?>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                </table>

            </div>

        </div>


        <div class="col-lg-6">

            <div class="glass-box">

                <h5 class="mb-4">Latest Requests</h5>

                <table class="table-dark-custom">

                    <?php while($req = mysqli_fetch_assoc($recentRequests)): ?>

                    <tr class="searchable">

                        <td>#<?= $req['id'] ?></td>

                        <td>

                            <?php if($req['status'] == 'pending'): ?>
                                <span class="status-badge pending">
                                    Pending
                                </span>

                            <?php elseif($req['status'] == 'approved'): ?>
                                <span class="status-badge approved">
                                    Approved
                                </span>

                            <?php else: ?>
                                <span class="status-badge rejected">
                                    Rejected
                                </span>

                            <?php endif; ?>
                            

                        </td>

                    </tr>

                    <?php endwhile; ?>

                </table>

            </div>

        </div>

    </div>



    <div class="glass-box">

        <h5 class="mb-4">Recent Activity</h5>

        <div class="activity-item"
        onclick="window.location.href='admin_approved_requests.php'">

            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Approved Request

        </div>


        <div class="activity-item"
        onclick="window.location.href='recently_deleted.php'">

            <i class="bi bi-trash-fill text-danger me-2"></i>
            Recently deleted services

        </div>


        <div class="activity-item"
        onclick="window.location.href='new_user.php'">

            <i class="bi bi-person-plus-fill text-success me-2"></i>
            New user registered

        </div>

    </div>

</div>



<script>

const searchInput = document.getElementById("dashboardSearch");

searchInput.addEventListener("keyup", function(){

    let filter = searchInput.value.toLowerCase();

    let items = document.querySelectorAll(".searchable");

    items.forEach(item => {

        let text = item.innerText.toLowerCase();

        if(text.includes(filter)){
            item.style.display = "";
        }else{
            item.style.display = "none";
        }

    });

});

</script>


</body>
</html>
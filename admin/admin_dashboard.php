<?php
session_start();

include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";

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
} 
$labels = [];
$data = [];
$total = 0;

$query = mysqli_query($conn,"
SELECT
    services.id,
    services.title,
    COUNT(requests.id) AS total_participants
FROM services
LEFT JOIN requests
    ON requests.service_id = services.id
GROUP BY services.id
ORDER BY services.title ASC
");

while($row = mysqli_fetch_assoc($query)){
    $labels[] = $row['title'];
    $data[] = (int)$row['total_participants'];
    $total += (int)$row['total_participants'];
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
"SELECT COUNT(*) FROM admin_notifications WHERE is_read = 0"))[0] ?? 0;

$recentRequests = mysqli_query($conn,
"SELECT * FROM requests ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<title>Admin Dashboard</title>
<style>

.search-box{
    position:relative;
    border-radius:16px;
    width:500px;
   
}

.search-box input{
    width:100%;
    padding:12px 45px 12px 16px;
    border:none;
    outline:none;
    border-radius:16px;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.08);
}
.dark-theme.search-box input {
    color:white;
}
.light-theme.search-box input {
    color:black;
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

.dashboard-hero h1,h4{
    font-weight:800;
    color:#4ade80;
    font-family:'Pacifico', cursive;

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
    color:#22c55e;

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
.header-card{
    padding:28px;
    border-radius:26px;
    margin-bottom:25px;
    position:relative;
    overflow:hidden;
}

.dark-theme .header-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.18);
    color:white;
}

.light-theme .header-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}


.stat{
    padding:22px;
    border-radius:22px;
    transition:0.3s ease;
}

.dark-theme .stat{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .stat{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.stat:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.3);
}

.stat-value{
    font-size:30px;
    font-weight:800;
    color:#4ade80;
}


.glass{
    padding:28px;
    border-radius:28px;
    transition:0.3s ease;
}

.dark-theme .glass{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .glass{
    background:rgba(255,255,255,0.95);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.glass:hover{
    transform:translateY(-4px);
    border-color:rgba(34,197,94,0.25);
}


.table-dark-custom{
    width:100%;
    border-radius:20px;
    overflow:hidden;
}

.table-dark-custom th,
.table-dark-custom td{
    padding:14px;
}

.dark-theme .table-dark-custom th{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.dark-theme .table-dark-custom td{
    color:#e2e8f0;
    border-top:1px solid rgba(255,255,255,0.06);
}

.light-theme .table-dark-custom th{
    background:rgba(34,197,94,0.12);
    color:#0f172a;
}

.light-theme .table-dark-custom td{
    color:#0f172a;
    border-top:1px solid rgba(15,23,42,0.08);
}


canvas{
    width:100% !important;
    height:360px !important;
}
h2{
    font-family:'Pacifico', cursive;
}

</style>
</head>

<body class="<?= $theme ?>-theme">    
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
                <i class="bi bi-bell"></i>

                <?php if($count > 0): ?>
                    <span class="notification-count">
                        <?= $count ?>
                    </span>
                <?php endif; ?>
            </a>

        </div>

    </div>


<div class="container py-4">

    <div class="dashboard-hero text-center">
        <h1>Welcome Back Admin !</h1>

        <p class="text-secondary mb-0">
            Monitor requests, users, services and system analytics
        </p>
    </div>


    <div class="row g-4">

        <div class="col-md-4">

    <a href="admin_total_users.php"
    class="text-decoration-none">

        <div class="stat-card card-blue searchable">

            <div class="stat-icon blue">
                <i class="bi bi-people"></i>
            </div>

            <div class="stat-title">
                Total Users
            </div>

            <div class="stat-number">
                <?= $totalUsers ?>
            </div>

        </div>

    </a>

</div>


        <div class="col-md-4">
            <a href="admin_total_services.php"
                class="text-decoration-none">
            <div class="stat-card card-green searchable">
                <div class="stat-icon green">
                    <i class="bi bi-kanban"></i>
                </div>

                <div class="stat-title">Total Services</div>
                <div class="stat-number"><?= $totalServices ?></div>
            </div>
            </a>
        </div>


        <div class="col-md-4">
            <a href="admin_total_requests.php"
                class="text-decoration-none">
            <div class="stat-card card-orange searchable">
                <div class="stat-icon orange">
                    <i class="bi bi-inbox"></i>
                </div>

                <div class="stat-title">Total Requests</div>
                <div class="stat-number"><?= $totalRequests ?></div>
            </div>
            </a>
        </div>


        <div class="col-md-4">
            <a href="admin_approved_requests.php"
                class="text-decoration-none">
            <div class="stat-card card-purple searchable">
                <div class="stat-icon purple">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="stat-title">Approved Requests</div>
                <div class="stat-number"><?= $approvedRequests ?></div>
            </div>
            </a>
        </div>


        <div class="col-md-4">
            <a href="admin_rejected_requests.php"
                class="text-decoration-none">
            <div class="stat-card card-red searchable">
                <div class="stat-icon red">
                    <i class="bi bi-x-circle"></i>
                </div>

                <div class="stat-title">Rejected Requests</div>
                <div class="stat-number"><?= $rejectedRequests ?></div>
            </div>
            </a>
        </div>


        <div class="col-md-4">
            <a href="admin_pending_requests.php"
                class="text-decoration-none">
            <div class="stat-card card-orange searchable">
                <div class="stat-icon orange">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stat-title">Pending Requests</div>
                <div class="stat-number"><?= $pendingRequests ?></div>
            </div>
                </a>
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
        onclick="window.location.href='recently_deleted.php'">

            <i class="bi bi-trash-fill text-danger me-2"></i>
            Recently Deleted Services

        </div> 
    </div>
</div>


<div class="container py-4">

    <div class="header-card text-center">
        <h2><i class="bi bi-graph-up-arrow me-2"></i> Analytics Dashboard</h2>
        <p class="mb-0">Approved users will automatically appear in the charts.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="stat">
                <div><i class="bi bi-kanban me-2"></i> Total Programs</div>
                <div class="stat-value"><?= count($labels) ?></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat">
                <div><i class="bi bi-people me-2"></i> Total Participants</div>
<div class="stat-value"><?= $total ?></div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="glass">
                <h4><i class="bi bi-bar-chart-fill me-2"></i> Participation Chart</h4>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass">
                <h4><i class="bi bi-pie-chart-fill me-2"></i> Breakdown</h4>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>

    <div class="glass mt-4">
        <h4><i class="bi bi-table me-2"></i> Summary</h4>

        <table class="table-dark-custom mt-3">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Approved</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $tableQuery = mysqli_query($conn,"
            SELECT
                services.title,
                COUNT(requests.id) AS total_participants
            FROM services
            LEFT JOIN requests
                ON requests.service_id = services.id
                AND requests.status = 'approved'
            GROUP BY services.id
            ORDER BY total_participants DESC
            ");

            while($service = mysqli_fetch_assoc($tableQuery)){
            ?>
                <tr>
                    <td><?= htmlspecialchars($service['title']) ?></td>
                    <td><?= $service['total_participants'] ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>
const labels = <?= json_encode($labels) ?>;
const data = <?= json_encode($data) ?>;

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Total Participants',
            data,
            backgroundColor: '#22c55e',
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: '#94a3b8' } },
            y: { ticks: { color: '#94a3b8' }, beginAtZero: true }
        }
    }
});

new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels,
        datasets: [{
            data,
            backgroundColor: [
                '#22c55e','#14b8a6','#3b82f6',
                '#f59e0b','#ef4444','#8b5cf6'
            ]
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#94a3b8'
                }
            }
        }
    }
});
</script>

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
<?php include("../includes/footer.html"); ?>

</body>
</html>
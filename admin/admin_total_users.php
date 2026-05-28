
<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = strtolower(trim(getTheme($conn, $user_id)));

$totalUsersQuery = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$totalUsers = $totalUsersQuery->fetch_assoc()['total_users'];

$totalAdminsQuery = $conn->query("SELECT COUNT(*) AS total_admins FROM users WHERE role='admin'");
$totalAdmins = $totalAdminsQuery->fetch_assoc()['total_admins'];

$totalNormalUsersQuery = $conn->query("SELECT COUNT(*) AS total_normal_users FROM users WHERE role='user'");
$totalNormalUsers = $totalNormalUsersQuery->fetch_assoc()['total_normal_users'];

$latestUsers = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Total Users Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">

<style>

.container{
    position:relative;
    z-index:2;
}

.dashboard-card{
    border-radius:24px;
    padding:30px;
    position:relative;
    overflow:hidden;
    backdrop-filter: blur(18px);
    transition:0.35s ease;
}

.dark-theme .dashboard-card{
    background: rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.10);
    box-shadow:0 15px 45px rgba(0,0,0,0.35);
}

.light-theme .dashboard-card{
    background: rgba(255,255,255,0.88);
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 15px 40px rgba(15,23,42,0.08);
}

.dashboard-card:hover{
    transform: translateY(-5px);
}

.dashboard-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:3px;
    background: linear-gradient(90deg,#22c55e,#14b8a6,#06b6d4);
}

.stat-icon{
    width:70px;
    height:70px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    margin-bottom:18px;

    background: linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    box-shadow:0 10px 30px rgba(34,197,94,0.35);
}

.stat-number{
    font-size:42px;
    font-weight:800;
}

.dark-theme .stat-number,
.dark-theme .title,
.dark-theme th,
.dark-theme td{
    color:white;
    
}

.light-theme .stat-number,
.light-theme .title,
.light-theme th,
.light-theme td{
    color:#0f172a;
    
}

.table-container{
    margin-top:40px;
    border-radius:24px;
    overflow:hidden;
    backdrop-filter: blur(18px);
}

.dark-theme .table-container{
    background: rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.10);
}

.light-theme .table-container{
    background: rgba(255,255,255,0.88);
    border:1px solid rgba(15,23,42,0.08);
}

.table{
    margin:0;
}

.table th{
    font-weight:700;
}

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

</style>
</head>

<body class="<?= $theme ?>-theme">
<a href="admin_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>
<div class="container py-5">

    <h2 class="title mb-5 fw-bold">
        <i class="bi bi-people me-2"></i>
        Total Users
    </h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <h5 class="title">Total Users</h5>
                <div class="stat-number">
                    <?= $totalUsers ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="stat-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <h5 class="title">Admins</h5>
                <div class="stat-number">
                    <?= $totalAdmins ?>
                </div>
            </div>
        </div>

        

    </div>


    <div class="table-container mt-5 p-4">

        <h4 class="title mb-4">
            <i class="bi bi-clock-history me-2"></i>
            Latest Registered Users
        </h4>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = $latestUsers->fetch_assoc()): ?>

                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td>
                            <?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?>
                        </td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                    </tr>

                <?php endwhile; ?>

                </tbody>
            </table>
        </div>

    </div>

</div>

<script src="../includes/theme-toggle.js"></script>
<?php
include "../includes/footer.html";
?>
</body>
</html>



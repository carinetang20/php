<?php
session_start();
include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = strtolower(trim(getTheme($conn, $user_id)));

$totalUsersQuery = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$totalUsers = $totalUsersQuery->fetch_assoc()['total_users'];

$latestUsers = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Total Users Dashboard</title>

<style>

.container{
    position:relative;
    z-index:2;
}

/* CARD */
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

/* ICON */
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

/* TEXT */
.dark-theme .title,
.dark-theme th,
.dark-theme td{
    color:white;
}

.light-theme .title,
.light-theme th,
.light-theme td{
    color:#0f172a;
}

/* GRID FOR USER CARDS */
.user-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
    margin-top:20px;
}

/* USER CARD */
.user-card{
    padding:20px;
    border-radius:18px;
    backdrop-filter: blur(18px);
    transition:0.3s ease;
}

.dark-theme .user-card{
    background: rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.10);
}

.light-theme .user-card{
    background: rgba(255,255,255,0.88);
    border:1px solid rgba(15,23,42,0.08);
}

.user-card:hover{
    transform: translateY(-5px);
}

/* BADGE */
.role-badge{
    display:inline-block;
    padding:4px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    margin-top:8px;
}

.dark-theme .role-badge{
    background: rgba(34,197,94,0.15);
    color:#86efac;
}

.light-theme .role-badge{
    background: rgba(34,197,94,0.12);
    color:#166534;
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

    <!-- TOTAL USERS CARD -->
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
    </div>

    <!-- LATEST USERS (CARD VIEW) -->
    <div class="mt-5">

        <h4 class="title mb-4">
            <i class="bi bi-clock-history me-2"></i>
            Latest Registered Users
        </h4>

        <div class="user-grid">

            <?php while($row = $latestUsers->fetch_assoc()): ?>

                <div class="user-card">

                    <h5 class="title mb-2">
                        <?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?>
                    </h5>

                    <div>
                        📧 <?= htmlspecialchars($row['email']) ?>
                    </div>

                    <div class="role-badge">
                        <?= htmlspecialchars($row['role']) ?>
                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    </div>

</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>
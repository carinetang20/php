<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = strtolower(trim(getTheme($conn, $user_id)));

$query = "
    SELECT 
        r.*,
        u.firstName,
        u.lastName,
        s.title AS service_title
    FROM requests r
    LEFT JOIN users u ON r.user_id = u.id
    LEFT JOIN services s ON r.service_id = s.id
    WHERE r.status = 'rejected'
    ORDER BY r.id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$totalRejected = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Rejected Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">

<style>


.hero{
    padding:35px;
    border-radius:25px;
    margin-bottom:30px;
}

.dark-theme .hero{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .hero{
    background:white;
    border:1px solid rgba(0,0,0,0.08);
    color:#0f172a;
}

.stats{
    font-size:2.5rem;
    font-weight:800;
    color:#ef4444;
}

.req-card{
    border-radius:22px;
    padding:20px;
    transition:0.3s ease;
}

.dark-theme .req-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .req-card{
    background:white;
    border:1px solid rgba(0,0,0,0.08);
    color:#0f172a;
}

.req-card:hover{
    transform:translateY(-6px);
    border-color:#ef4444;
}

.user-name{
    font-weight:700;
    font-size:1.1rem;
}

.sub-text{
    font-size:0.9rem;
    opacity:0.7;
    margin-bottom:10px;
}

.info{
    font-size:0.9rem;
    padding:8px 12px;
    border-radius:12px;
    margin-top:8px;
}

.dark-theme .info{
    background:rgba(255,255,255,0.04);
}

.light-theme .info{
    background:rgba(0,0,0,0.04);
}

.badge-rejected{
    display:inline-block;
    margin-top:10px;
    padding:6px 12px;
    border-radius:20px;
    font-size:0.8rem;
    font-weight:600;
    background:rgba(239,68,68,0.2);
    color:#ef4444;
}

</style>
</head>

<body class="<?= $theme ?>-theme">
<a href="admin_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>
<div class="container py-5">

    <div class="hero text-center">
        <h2 class="mb-2">Rejected Requests</h2>
        <div class="stats"><?= $totalRejected ?></div>
        <p class="mb-0">All rejected service requests</p>
    </div>

    <div class="row g-4">

        <?php if ($totalRejected > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="col-md-6 col-lg-4">

                    <div class="req-card">

                        <div class="user-name">
                            <?= htmlspecialchars($row['firstName'].' '.$row['lastName']) ?>
                        </div>

                        <div class="sub-text">
                            <i class="bi bi-envelope me-1"></i>
                            User Request
                        </div>

                        <div class="info">
                            <i class="bi bi-briefcase me-1"></i>
                            <?= htmlspecialchars($row['service_title'] ?? 'No service') ?>
                        </div>

                        <div class="info">
                            <i class="bi bi-calendar me-1"></i>
                            <?php 
                                if (!empty($row['rejected_at'])) {
                                    echo date("d M Y h:i A", strtotime($row['rejected_at']));
                                } else {
                                    echo "Rejected time not recorded";
                                }
                            ?>
                        </div>

                        <span class="badge-rejected">
                            Rejected
                        </span>

                    </div>

                </div>

            <?php } ?>

        <?php else: ?>

            <div class="col-12 text-center">
                <h4>No Rejected Requests</h4>
            </div>

        <?php endif; ?>

    </div>

</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>
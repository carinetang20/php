<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = $conn->prepare("
    SELECT 
        jr.id,
        jr.status,
        jr.created_at,
        s.title
    FROM join_requests jr
    JOIN services s ON jr.service_id = s.id
    WHERE jr.user_id = ?
    ORDER BY jr.created_at DESC
");

$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Notifications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
    font-family:'Segoe UI', sans-serif;
    min-height:100vh;
}


body::before{
    content:"";
    position:fixed;
    inset:0;
    z-index:-1;
    background:
        radial-gradient(circle at 20% 20%, rgba(34,197,94,0.18), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,0.15), transparent 45%);
    filter:blur(80px);
}


.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.title{
    font-size:2rem;
    font-weight:800;
}

.title i{
    color:#4ade80;
    margin-left:150px;
    
}


.notify-card{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.18);
    backdrop-filter:blur(18px);
    border-radius:20px;
    padding:20px;
    transition:0.3s ease;
}

.notify-card:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.35);
}


.badge-status{
    padding:6px 12px;
    border-radius:999px;
    font-size:0.85rem;
    font-weight:600;
    display:inline-block;
}

.approved{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
    border:1px solid rgba(34,197,94,0.25);
}

.rejected{
    background:rgba(239,68,68,0.15);
    color:#f87171;
    border:1px solid rgba(239,68,68,0.25);
}

.pending{
    background:rgba(245,158,11,0.15);
    color:#fbbf24;
    border:1px solid rgba(245,158,11,0.25);
}

.service-title{
    font-size:1.1rem;
    font-weight:700;
}

.date{
    color:#94a3b8;
    font-size:0.85rem;
}

.empty{
    text-align:center;
    padding:80px 20px;
    color:#94a3b8;
}

.empty i{
    font-size:60px;
    color:#4ade80;
    margin-bottom:15px;
}
.back-btn{
    position:fixed;
    top:10px;
    left:20px;
    border-radius:14px;
    padding:10px 18px;
    backdrop-filter:blur(10px);
    border:1px solid rgba(34,197,94,0.25);
    transition:0.25s;
    z-index:999;
    color:white;
}

.back-btn:hover{
background: linear-gradient(135deg, #f8fafc, #86efac, #5eead4);
    transform:translateY(-2px);
    border-color:rgba(34,197,94,0.5);
}

</style>
</head>

<body>
    <a href="dashboard.php" class="btn btn-outline-light back-btn mt-5 ms-5">
    <i class="bi bi-arrow-left"></i> Back
</a>

<div class="container py-5">

    <div class="header">
        <div class="title">
            <i class="bi bi-bell-fill"></i>
            My Notifications
        </div>
    </div>

    <div class="row g-4">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="notify-card">

                        <div class="service-title mb-2">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>

                        <div class="date mb-3">
                            <i class="bi bi-clock me-1"></i>
                            <?= date("d M Y • h:i A", strtotime($row['created_at'])) ?>
                        </div>

                        <?php if ($row['status'] == 'approved'): ?>
                            <span class="badge-status approved">
                                <i class="bi bi-check-circle me-1"></i> Approved
                            </span>

                        <?php elseif ($row['status'] == 'rejected'): ?>
                            <span class="badge-status rejected">
                                <i class="bi bi-x-circle me-1"></i> Rejected
                            </span>

                        <?php else: ?>
                            <span class="badge-status pending">
                                <i class="bi bi-clock me-1"></i> Pending
                            </span>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty">
                    <i class="bi bi-bell-slash"></i>
                    <h4>No Notifications Yet</h4>
                    <p>Your updates will appear here once you join services.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';



$stmt = $conn->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = ? OR user_id IS NULL
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$update = $conn->prepare("
    UPDATE notifications
    SET is_read = 1
    WHERE user_id = ? OR user_id IS NULL
");

$update->bind_param("i", $user_id);
$update->execute();

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Notifications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.18), transparent 35%),
        radial-gradient(circle at bottom right, rgba(16,185,129,0.15), transparent 35%),
        #020617;

    min-height:100vh;
    overflow-x:hidden;

    color:white;

    opacity:0;
    transform:translateY(15px);

    animation:pageIn 0.7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.page-header{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:30px;

    padding:45px;

    margin-bottom:35px;

    position:relative;
    overflow:hidden;

    box-shadow:
        0 20px 50px rgba(0,0,0,0.4),
        inset 0 1px 1px rgba(255,255,255,0.05);
}

.page-header::before{
    content:"";

    position:absolute;

    top:-80px;
    right:-80px;

    width:240px;
    height:240px;

    background:rgba(34,197,94,0.28);

    filter:blur(100px);
}

.page-header h1{
    font-size:2.3rem;
    font-weight:800;

    position:relative;
    z-index:2;
}

.page-header p{
    color:#d1fae5;

    position:relative;
    z-index:2;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:12px 18px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.18);

    color:white;
    text-decoration:none;

    border-radius:14px;

    transition:0.3s ease;
}

.back-btn:hover{
    background:rgba(34,197,94,0.18);

    color:white;

    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(34,197,94,0.12);
}

.notification-card{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(18px);

    border:1px solid rgba(34,197,94,0.12);

    border-radius:24px;

    padding:24px;

    margin-bottom:20px;

    transition:0.35s ease;

    opacity:0;
    transform:translateY(20px);

    animation:cardIn 0.5s ease forwards;
}

@keyframes cardIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.notification-card:hover{
    transform:translateY(-5px);

    border-color:rgba(34,197,94,0.35);

    box-shadow:
        0 20px 45px rgba(34,197,94,0.08);
}

.notification-icon{
    width:60px;
    height:60px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    flex-shrink:0;

    font-size:1.4rem;
}

.icon-info{
    background:rgba(59,130,246,0.15);
    color:#3b82f6;
}

.icon-success{
    background:rgba(34,197,94,0.15);
    color:#22c55e;
}

.icon-warning{
    background:rgba(250,204,21,0.15);
    color:#facc15;
}

.icon-danger{
    background:rgba(239,68,68,0.15);
    color:#ef4444;
}

.notification-title{
    font-size:1.1rem;
    font-weight:700;
}

.notification-message{
    color:#d1d5db;
    margin-top:4px;
}

.notification-time{
    color:#94a3b8;
    font-size:0.9rem;
    margin-top:8px;
}

.read-badge{
    background:rgba(34,197,94,0.15);
    color:#22c55e;

    border:1px solid rgba(34,197,94,0.2);

    padding:8px 12px;

    border-radius:12px;

    font-size:0.85rem;
    font-weight:600;
}

.unread-badge{
    background:rgba(239,68,68,0.15);
    color:#ef4444;

    border:1px solid rgba(239,68,68,0.2);

    padding:8px 12px;

    border-radius:12px;

    font-size:0.85rem;
    font-weight:600;
}

.empty-box{
    text-align:center;

    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:70px 30px;

    border:1px solid rgba(255,255,255,0.08);
}

.empty-box i{
    font-size:4rem;
    color:#22c55e;
}

@media(max-width:768px){

    .page-header{
        padding:35px 25px;
    }

    .page-header h1{
        font-size:1.9rem;
    }

    .notification-card{
        padding:20px;
    }

}

</style>

</head>

<body>

<div class="container py-5">

    <div class="mb-4">

        <a href="admin_dashboard.php" class="back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Dashboard
        </a>

    </div>

    <div class="page-header">

        <h1>
            <i class="bi bi-bell-fill me-2"></i>
            Notifications
        </h1>

        <p class="mt-3 mb-0">
            Welcome back <?= htmlspecialchars($user_name) ?>,
            here are your latest updates.
        </p>

    </div>

    <?php if($result->num_rows > 0): ?>

        <?php while($row = $result->fetch_assoc()): ?>

            <?php

            $type = strtolower($row['type']);

            $iconClass = "icon-info";
            $icon = "bi-info-circle-fill";

            if($type == "success"){
                $iconClass = "icon-success";
                $icon = "bi-check-circle-fill";
            }

            if($type == "warning"){
                $iconClass = "icon-warning";
                $icon = "bi-exclamation-triangle-fill";
            }

            if($type == "danger"){
                $iconClass = "icon-danger";
                $icon = "bi-x-circle-fill";
            }

            ?>

            <div class="notification-card">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div class="d-flex align-items-start gap-3">

                        <div class="notification-icon <?= $iconClass ?>">
                            <i class="bi <?= $icon ?>"></i>
                        </div>

                        <div>

                            <div class="notification-title">
                                <?= htmlspecialchars($row['title']) ?>
                            </div>

                            <div class="notification-message">
                                <?= htmlspecialchars($row['message']) ?>
                            </div>

                            <div class="notification-time">
                                <i class="bi bi-clock me-1"></i>

                                <?= date("M d, Y h:i A", strtotime($row['created_at'])) ?>
                            </div>

                        </div>

                    </div>

                    <?php if($row['is_read'] == 1): ?>

                        <div class="read-badge">
                            <i class="bi bi-check2-all me-1"></i>
                            Read
                        </div>

                    <?php else: ?>

                        <div class="unread-badge">
                            <i class="bi bi-bell-fill me-1"></i>
                            New
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-box">

            <i class="bi bi-bell-slash-fill"></i>

            <h3 class="mt-4">
                No Notifications Yet
            </h3>

            <p class="text-light mt-2">
                Notifications will appear here once there are updates.
            </p>

        </div>

    <?php endif; ?>

</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>
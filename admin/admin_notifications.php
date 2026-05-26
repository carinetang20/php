<?php
session_start();
include "../includes/theme.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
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
<link rel="stylesheet" href="../includes/theme.css">

<style>

body{
    opacity:0;
    transform:translateY(10px);
    animation:pageIn 0.6s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.page-header{
    padding:40px;
    border-radius:28px;
    margin-bottom:30px;
    position:relative;
    overflow:hidden;
}

.dark-theme .page-header{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .page-header{
    background:rgba(255,255,255,0.7);
    border:1px solid rgba(15,23,42,0.08);
}

.page-header h1{
    font-size:2.2rem;
    font-weight:800;
}

.dark-theme .page-header h1{ color:#fff; }
.light-theme .page-header h1{ color:#0f172a; }

.dark-theme .page-header p{ color:#d1fae5; }
.light-theme .page-header p{ color:#475569; }

.back-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:48px;
    height:48px;
    border-radius:14px;
    text-decoration:none;
}

.dark-theme .back-btn{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.2);
    color:#fff;
}

.light-theme .back-btn{
    background:rgba(255,255,255,0.8);
    border:1px solid rgba(34,197,94,0.2);
    color:#0f172a;
}

.back-btn:hover{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.notification-card{
    padding:22px;
    border-radius:22px;
    margin-bottom:18px;
    transition:0.3s ease;
}

.dark-theme .notification-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
}

.light-theme .notification-card{
    background:rgba(255,255,255,0.75);
    border:1px solid rgba(15,23,42,0.08);
}

.notification-card:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.4);
}

.notification-icon{
    width:58px;
    height:58px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.3rem;
}

.notification-title{
    font-weight:700;
    font-size:1.05rem;
}

.dark-theme .notification-title{ color:#fff; }
.light-theme .notification-title{ color:#0f172a; }

.dark-theme .notification-message{ color:#cbd5e1; }
.light-theme .notification-message{ color:#475569; }

.notification-time{
    font-size:0.85rem;
}

.dark-theme .notification-time{ color:#94a3b8; }
.light-theme .notification-time{ color:#64748b; }

.read-badge,
.unread-badge{
    padding:6px 12px;
    border-radius:12px;
    font-size:0.8rem;
    font-weight:600;
}

.read-badge{
    background:rgba(34,197,94,0.15);
    color:#22c55e;
    border:1px solid rgba(34,197,94,0.25);
}

.unread-badge{
    background:rgba(239,68,68,0.15);
    color:#ef4444;
    border:1px solid rgba(239,68,68,0.25);
}

.empty-box{
    padding:70px 25px;
    border-radius:26px;
    text-align:center;
}

.dark-theme .empty-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .empty-box{
    background:rgba(255,255,255,0.75);
    border:1px solid rgba(15,23,42,0.08);
}

.empty-box i{
    font-size:4rem;
    color:#22c55e;
}

</style>

</head>

<body class="<?= htmlspecialchars($theme) ?>">

<div class="container py-5">

    <div class="mb-4">
        <a href="admin_dashboard.php" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
    </div>

    <div class="page-header">
        <h1>
            <i class="bi bi-bell-fill me-2"></i>
            Notifications
        </h1>

        <p class="mt-3 mb-0">
            Welcome back <?= htmlspecialchars($user_name) ?>, here are your latest updates.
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
                } elseif($type == "warning"){
                    $iconClass = "icon-warning";
                    $icon = "bi-exclamation-triangle-fill";
                } elseif($type == "danger"){
                    $iconClass = "icon-danger";
                    $icon = "bi-x-circle-fill";
                }
            ?>

            <div class="notification-card">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">

                    <div class="d-flex gap-3">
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
                        <div class="read-badge">Read</div>
                    <?php else: ?>
                        <div class="unread-badge">New</div>
                    <?php endif; ?>

                </div>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-box">
            <i class="bi bi-bell-slash-fill"></i>
            <h3 class="mt-3">No Notifications Yet</h3>
            <p>Notifications will appear here once there are updates.</p>
        </div>

    <?php endif; ?>

</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>
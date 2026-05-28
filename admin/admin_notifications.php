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
$theme = getTheme($conn, $user_id);




$result = $conn->query("
    SELECT *
    FROM admin_notifications
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Notifications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
.page-header{
    padding:40px;
    border-radius:28px;
    margin-bottom:30px;
}

.dark-theme .page-header{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .page-header{
    background:rgba(255,255,255,0.8);
    border:1px solid rgba(15,23,42,0.08);
}

.notification-card{
    padding:20px;
    border-radius:20px;
    margin-bottom:15px;
    transition:0.3s ease;
    position:relative;
    overflow:hidden;
}

.dark-theme .notification-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .notification-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
}

.notification-card:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.4);
}

.icon-box{
    width:55px;
    height:55px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.3rem;
}

.icon-info{ background:rgba(59,130,246,0.15); color:#60a5fa; }
.icon-success{ background:rgba(34,197,94,0.15); color:#22c55e; }
.icon-warning{ background:rgba(245,158,11,0.15); color:#f59e0b; }
.icon-danger{ background:rgba(239,68,68,0.15); color:#ef4444; }

.title{
    font-weight:700;
    font-size:1.05rem;
}

.dark-theme .title{ color:white; }
.light-theme .title{ color:#0f172a; }

.message{
    opacity:0.8;
    font-size:0.95rem;
}

.time{
    font-size:0.85rem;
    opacity:0.7;
}

.badge-read{
    background:rgba(34,197,94,0.15);
    color:#22c55e;
    padding:6px 12px;
    border-radius:12px;
    font-size:0.75rem;
}

.badge-unread{
    background:rgba(239,68,68,0.15);
    color:#ef4444;
    padding:6px 12px;
    border-radius:12px;
    font-size:0.75rem;
}

.top-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn-glow{
    padding:10px 16px;
    border-radius:12px;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    text-decoration:none;
    font-weight:600;
}

.btn-glow:hover{
    color:white;
    transform:translateY(-2px);
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">
     <a href="admin_dashboard.php" class="back-btn ms-5 mt-5">
        <i class="bi bi-arrow-left"></i>
    </a>

<div class="container py-5">

    <div class="page-header text-center">
        <h1><i class="bi bi-bell-fill me-2"></i> Admin Notifications</h1>
        <p class="mb-0 mt-2">All system alerts and updates appear here</p>
    </div>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <?php
                $type = strtolower($row['type']);

                $iconClass = "icon-info";
                $icon = "bi-info-circle-fill";

                if ($type == "success") {
                    $iconClass = "icon-success";
                    $icon = "bi-check-circle-fill";
                } elseif ($type == "warning") {
                    $iconClass = "icon-warning";
                    $icon = "bi-exclamation-triangle-fill";
                } elseif ($type == "danger") {
                    $iconClass = "icon-danger";
                    $icon = "bi-x-circle-fill";
                }
            ?>

            <div class="notification-card">

                <div class="d-flex justify-content-between align-items-start">

                    <div class="d-flex gap-3">

                        <div class="icon-box <?= $iconClass ?>">
                            <i class="bi <?= $icon ?>"></i>
                        </div>

                        <div>
                            <div class="title">
                                <?= htmlspecialchars($row['title']) ?>
                            </div>

                            <div class="message">
                                <?= htmlspecialchars($row['message']) ?>
                            </div>

                            <div class="time mt-1">
                                <i class="bi bi-clock me-1"></i>
                                <?= date("M d, Y h:i A", strtotime($row['created_at'])) ?>
                            </div>
                        </div>

                    </div>

                    <?php if ($row['is_read'] == 1): ?>
                        <span class="badge-read">Read</span>
                    <?php else: ?>
                        <span class="badge-unread">New</span>
                    <?php endif; ?>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="text-center p-5">
            <i class="bi bi-bell-slash fs-1 text-success"></i>
            <h4 class="mt-3">No Notifications</h4>
            <p class="text-secondary">Everything is up to date </p>
        </div>

    <?php endif; ?>

</div>

<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>
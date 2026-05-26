<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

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
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Notifications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">

<style>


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
}


.notify-card{
    border-radius:22px;
    padding:20px;
    transition:0.3s ease;
    height:100%;
}

.notify-card:hover{
    transform:translateY(-6px);
}



.service-title{
    font-size:1.1rem;
    font-weight:700;
    margin-bottom:6px;
}


.date{
    font-size:0.85rem;
    margin-bottom:14px;
}



.badge-status{
    display:inline-flex;
    align-items:center;
    gap:6px;

    padding:7px 14px;
    border-radius:999px;

    font-size:0.82rem;
    font-weight:700;
}



.dark-theme .approved{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
    border:1px solid rgba(34,197,94,0.25);
}

.light-theme .approved{
    background:rgba(34,197,94,0.10);
    color:#15803d;
    border:1px solid rgba(34,197,94,0.20);
}



.dark-theme .rejected{
    background:rgba(239,68,68,0.15);
    color:#f87171;
    border:1px solid rgba(239,68,68,0.25);
}

.light-theme .rejected{
    background:rgba(239,68,68,0.10);
    color:#b91c1c;
    border:1px solid rgba(239,68,68,0.20);
}



.dark-theme .pending{
    background:rgba(245,158,11,0.15);
    color:#fbbf24;
    border:1px solid rgba(245,158,11,0.25);
}

.light-theme .pending{
    background:rgba(245,158,11,0.10);
    color:#b45309;
    border:1px solid rgba(245,158,11,0.20);
}



.empty{
    text-align:center;
    padding:90px 20px;
}

.empty i{
    font-size:65px;
    color:#4ade80;
    margin-bottom:15px;
    display:block;
}

.dark-theme .notify-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);
    backdrop-filter:blur(18px);
}

.light-theme .notify-card{
    background:rgba(255,255,255,0.75);
    border:1px solid rgba(15,23,42,0.08);
    backdrop-filter:blur(18px);
}

.dark-theme .date{
    color:#94a3b8;
}

.light-theme .date{
    color:#64748b;
}

.dark-theme .empty{
    color:#94a3b8;
}

.light-theme .empty{
    color:#64748b;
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

body{
    animation:pageIn 0.7s ease;
}

</style>
</head>

<body class="<?= htmlspecialchars(trim($theme)) ?>-theme">

<a href="user_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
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

                        <div class="service-title">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>

                        <div class="date">
                            <i class="bi bi-clock me-1"></i>
                            <?= date("d M Y • h:i A", strtotime($row['created_at'])) ?>
                        </div>

                        <?php if ($row['status'] == 'approved'): ?>
                            <span class="badge-status approved">
                                <i class="bi bi-check-circle"></i> Approved
                            </span>

                        <?php elseif ($row['status'] == 'rejected'): ?>
                            <span class="badge-status rejected">
                                <i class="bi bi-x-circle"></i> Rejected
                            </span>

                        <?php else: ?>
                            <span class="badge-status pending">
                                <i class="bi bi-clock"></i> Pending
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

<?php include "../includes/footer.html"; ?>

</body>
</html>
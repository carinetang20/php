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
        join_requests.created_at,
        services.title,
        join_requests.status
    FROM join_requests
    JOIN services ON join_requests.service_id = services.id
    WHERE join_requests.user_id = ?
    AND join_requests.status = 'approved'
    ORDER BY join_requests.created_at DESC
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

<title>My Approved Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../includes/theme.css">

<style>



body{
    animation:pageIn 0.7s ease;
}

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
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}



.title{
    font-size:2rem;
    font-weight:800;
}

.title i{
    color:#4ade80;
}



.card-glass{
    border-radius:28px;
    padding:22px;
    transition:0.3s ease;
    height:100%;
}

.card-glass:hover{
    transform:translateY(-6px);
}



.service-title{
    font-size:1.15rem;
    font-weight:700;
    margin-bottom:10px;
}



.date{
    font-size:0.92rem;
    margin-bottom:14px;
}



.badge-approved{
    display:inline-flex;
    align-items:center;
    gap:6px;

    padding:7px 14px;
    border-radius:999px;

    font-size:0.85rem;
    font-weight:700;
}

.dark-theme .badge-approved{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
    border:1px solid rgba(34,197,94,0.25);
}

.light-theme .badge-approved{
    background:rgba(34,197,94,0.10);
    color:#15803d;
    border:1px solid rgba(34,197,94,0.20);
}



.empty{
    text-align:center;
    padding:90px 20px;
}

.empty i{
    font-size:65px;
    color:#4ade80;
    margin-bottom:20px;
    display:block;
}

.empty h4{
    font-weight:800;
}


.dark-theme .card-glass{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);
    backdrop-filter:blur(18px);
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
}

.dark-theme .card-glass:hover{
    border-color:rgba(34,197,94,0.35);
}

.light-theme .card-glass{
    background:rgba(255,255,255,0.75);
    border:1px solid rgba(15,23,42,0.08);
    backdrop-filter:blur(18px);
    box-shadow:0 15px 35px rgba(15,23,42,0.08);
}

.light-theme .card-glass:hover{
    border-color:rgba(34,197,94,0.25);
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

</style>

</head>

<body class="<?= htmlspecialchars(trim($theme)) ?>-theme">
<a href="user_dashboard.php" class="back-btn ms-5 mt-5">
            <i class="bi bi-arrow-left"></i>
        </a>
<div class="container py-5">

    <div class="page-header">

        <div class="title">
            <i class="bi bi-check-circle-fill"></i>
            My Approved Requests
        </div>

        

    </div>

    <div class="row g-4">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card-glass">

                        <div class="service-title">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>

                        <div class="date">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?= date("d M Y • h:i A", strtotime($row['created_at'])) ?>
                        </div>

                        <span class="badge-approved">
                            <i class="bi bi-check-circle"></i>
                            Approved
                        </span>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty">
                    <i class="bi bi-inbox"></i>
                    <h4>No Approved Requests Yet</h4>
                    <p>Once admin approves your request, it will appear here.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>
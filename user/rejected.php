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
        join_requests.created_at,
        services.title,
        join_requests.status
    FROM join_requests
    JOIN services ON join_requests.service_id = services.id
    WHERE join_requests.user_id = ?
    AND join_requests.status = 'rejected'
    ORDER BY join_requests.created_at DESC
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
<title>My Rejected Requests</title>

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
        radial-gradient(circle at 20% 20%, rgba(239,68,68,0.18), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(244,63,94,0.15), transparent 45%);
    filter:blur(80px);
}

.page-header{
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
    color:#f87171; 
}

.card-glass{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(239,68,68,0.2);
    border-radius:26px;
    padding:20px;
    backdrop-filter:blur(18px);
    transition:0.3s;
}

.card-glass:hover{
    transform:translateY(-5px);
    border-color:rgba(239,68,68,0.4);
}

.service-title{
    font-size:1.2rem;
    font-weight:700;
}

.badge-rejected{
    display:inline-block;
    padding:6px 12px;
    border-radius:999px;
    font-size:0.85rem;
    font-weight:600;

    background:rgba(239,68,68,0.15);
    color:#f87171;
    border:1px solid rgba(239,68,68,0.3);
}

.date{
    color:#94a3b8;
    font-size:0.9rem;
}

.empty{
    text-align:center;
    padding:80px 20px;
    color:#94a3b8;
}

.empty i{
    font-size:60px;
    color:#f87171;
    margin-bottom:15px;
}

.back-btn{
    position:fixed;
    top:10px;
    left:20px;
    border-radius:14px;
    padding:10px 18px;
    backdrop-filter:blur(10px);
    border:1px solid rgba(239,68,68,0.3);
    transition:0.25s;
    z-index:999;
    color:white;
}

.back-btn:hover{
    background: linear-gradient(135deg, #fee2e2, #f87171, #ef4444);
    transform:translateY(-2px);
    border-color:rgba(239,68,68,0.6);
    color:black;
}

</style>
</head>

<body>

<div class="container py-5">

    <div class="page-header">
        <div class="title">
            <i class="bi bi-x-circle-fill"></i>
            My Rejected Requests
        </div>

        <a href="dashboard.php" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
    </div>

    <div class="row g-4">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card-glass">

                        <div class="service-title mb-2">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>

                        <div class="date mb-2">
                            <i class="bi bi-calendar me-1"></i>
                            <?= date("d M Y • h:i A", strtotime($row['created_at'])) ?>
                        </div>

                        <span class="badge-rejected">
                            <i class="bi bi-x-circle me-1"></i>
                            Rejected
                        </span>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty">
                    <i class="bi bi-x-circle"></i>
                    <h4>No Rejected Requests</h4>
                    <p>Good news — nothing has been rejected yet.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>

<?php
include "../includes/footer.html";
?>
</html>
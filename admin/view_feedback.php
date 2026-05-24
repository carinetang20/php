<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "admin_sidebar.php";
include "../db.php";
$feedbacks = $conn->query("
    SELECT feedback.*, users.name
    FROM feedback
    JOIN users ON users.id = feedback.user_id
    ORDER BY feedback.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
body{
    background: radial-gradient(circle at top left, #0f172a, #020617);
    color: white;
    font-family: 'Segoe UI', sans-serif;
    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}
.bg-glow{
    position:fixed;
    inset:-120px;
    z-index:-1;
    background:
        radial-gradient(circle at 20% 20%, rgba(34,197,94,0.25), transparent 40%),
        radial-gradient(circle at 80% 30%, rgba(20,184,166,0.20), transparent 40%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.18), transparent 40%);
    filter:blur(100px);
}

.page-title{
    font-weight:800;
    margin-bottom:25px;
}

.card-glass{
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(16px);
    border:1px solid rgba(34,197,94,0.25);
    border-radius:18px;
    padding:20px;
    margin-bottom:15px;
    transition:0.3s;
}

.card-glass:hover{
    transform:translateY(-4px);
    background:rgba(255,255,255,0.09);
}

.badge-rating{
    background:rgba(34,197,94,0.15);
    border:1px solid rgba(34,197,94,0.25);
    padding:6px 12px;
    border-radius:999px;
    font-size:0.85rem;
    color:#4ade80;
}

.type-badge{
    font-size:0.75rem;
    padding:4px 10px;
    border-radius:999px;
    background:rgba(59,130,246,0.15);
    border:1px solid rgba(59,130,246,0.25);
    color:#60a5fa;
}
.rating-wrapper{
    display:flex;
    align-items:center;
    gap:10px;
    margin-top:5px;
}

.rating-bar{
    flex:1;
    height:8px;
    background:rgba(255,255,255,0.08);
    border-radius:999px;
    overflow:hidden;
    border:1px solid rgba(34,197,94,0.2);
}

.rating-fill{
    height:100%;
    background:linear-gradient(90deg,#22c55e,#14b8a6);
    border-radius:999px;
    transition:width 0.6s ease;
}

.rating-text{
    font-size:0.8rem;
    color:#86efac;
    min-width:40px;
    text-align:right;
}
</style>
</head>

<body>

<div class="bg-glow"></div>

<div class="container py-5">

<h2 class="page-title">
    <i class="bi bi-chat-dots"></i> User Feedback
</h2>

<?php if ($feedbacks->num_rows > 0): ?>

    <?php while ($row = $feedbacks->fetch_assoc()): ?>

        <div class="card-glass">

            <div class="d-flex justify-content-between">

                <h6>
                    <?= htmlspecialchars($row['name']) ?>
                </h6>

              <div class="rating-wrapper">
    <div class="rating-bar">
        <?php
            $rating = (float)$row['rating'];
            $percent = min(100,max(0,($rating/5) * 100));
        ?>
        <div class="rating-fill" style="width: <?= $percent?>%"></div>
    </div>
    <small class="rating-text">
        <?= number_format($row['rating'],1) ?>/5
    </small>
</div>
            </div>

            <div class="mt-2">
                <span class="type-badge">
                    <?= htmlspecialchars($row['type']) ?>
                </span>
                <small class="text-secondary ms-2">
                    <?= $row['created_at'] ?>
                </small>
            </div>

            <p class="mt-3 mb-0">
                <?= htmlspecialchars($row['message']) ?>
            </p>

        </div>

    <?php endwhile; ?>

<?php else: ?>
    <p class="text-secondary">No feedback yet.</p>
<?php endif; ?>

</div>
<?php
include "../includes/footer.html";
?>
</body>
</html>
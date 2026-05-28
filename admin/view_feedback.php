<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "admin_sidebar.php";
include "../db.php";
include "../includes/theme.php";
$feedback = $conn->query("
    SELECT feedback.*, users.firstName, users.lastName
    FROM feedback
    JOIN users ON users.id = feedback.user_id
    ORDER BY feedback.created_at DESC
");
$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
if (isset($_POST['reply_btn'])) {

    $feedback_id = $_POST['feedback_id'];
    $reply = trim($_POST['admin_reply']);

    $stmt = $conn->prepare("
        UPDATE feedback 
        SET admin_reply = ?, replied_at = NOW()
        WHERE id = ?
    ");

    $stmt->bind_param("si", $reply, $feedback_id);
    $stmt->execute();

    header("Location: view_feedback.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">
<style>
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
.dark-theme.h6{
    color:white;
}
.light-theme.h6{
    color:black;
}
.page-title{
    font-weight:800;
    margin-bottom:25px;
    font-family:'Pacifico', cursive;
}
.light-theme.page-title{
    color:black;

}
.dark-theme.page-title{
    color:white;
}

.card-glass{
    border-radius:18px;
    padding:20px;
    margin-bottom:15px;
    transition:0.3s ease;
}

.dark-theme .card-glass{
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(16px);
    border:1px solid rgba(34,197,94,0.25);
}

.light-theme .card-glass{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 10px 25px rgba(15,23,42,0.06);
}

.card-glass:hover{
    transform:translateY(-4px);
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
    border-radius:999px;
    overflow:hidden;
}

.dark-theme .rating-bar{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(34,197,94,0.2);
}

.light-theme .rating-bar{
    background:rgba(15,23,42,0.06);
    border:1px solid rgba(15,23,42,0.08);
}

.rating-bar{
    flex:1;
    height:10px;
    border-radius:999px;
    background:transparent;
    border:2px solid rgba(34,197,94,0.25);
    position:relative;
    overflow:hidden;
}

.rating-fill{
    height:100%;
    background:transparent;
    border-right:3px solid #22c55e;
    box-shadow:0 0 10px rgba(34,197,94,0.5);
}

.rating-text{
    font-size:0.8rem;
    color:#86efac;
    min-width:40px;
    text-align:right;
}
.btn.btn-outline-light{
    width:40px;
    margin-left: auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:10px;
}

.btn i.bi {
    transition: 0.2s ease;
}

.light-theme .btn i.bi {
    color: #111;
}

.dark-theme .btn i.bi {
    color: #fff;
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">
<div class="bg-glow"></div>

<div class="container py-5">

<h2 class="page-title">
    <i class="bi bi-chat-dots"></i> User Feedback
</h2>

<?php if ($feedback->num_rows > 0): ?>

    <?php while ($row = $feedback->fetch_assoc()): ?>

        <div class="card-glass">

            <div class="d-flex justify-content-between">

                <h6>
                    <?= htmlspecialchars($row['firstName'] . " " . $row['lastName']) ?>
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
            <?php if (!empty($row['admin_reply'])): ?>
    <div class="mt-3 p-3 rounded"
         style="background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.3);">

        <strong>Admin Reply:</strong>
        <p class="mb-0">
            <?= htmlspecialchars($row['admin_reply']) ?>
        </p>

        <small class="text-secondary">
            <?= $row['replied_at'] ?>
        </small>
    </div>
<?php endif; ?>
            <a href="reply_feedback.php?id=<?= $row['id'] ?>" 
   class="btn btn-outline-light">
    <i class="bi bi-chat-dots"></i>
</a>
        </div>

    <?php endwhile; ?>

<?php else: ?>
    <p class="text-secondary">No feedback yet.</p>
<?php endif; ?>


</div>
<script src="../includes/theme-toggle.js"></script>

<?php
include "../includes/footer.html";
?>
</body>
</html>
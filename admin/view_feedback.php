<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "admin_sidebar.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['reply_btn'])) {

    $feedback_id = (int) $_POST['feedback_id'];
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
if (isset($_GET['delete'])) {

    $feedback_id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->bind_param("i", $feedback_id);
    $stmt->execute();

    header("Location: view_feedback.php");
    exit();
}
include "admin_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";
$theme = getTheme($conn, $user_id);

$feedback = $conn->query("
    SELECT feedback.*, users.firstName, users.lastName
    FROM feedback
    INNER JOIN users ON users.id = feedback.user_id
    ORDER BY feedback.created_at DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Feedback</title>

<style>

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


.dark-theme .page-title{ color:white; }
.light-theme .page-title{ color:black; }

.card-glass{
    border-radius:18px;
    padding:20px;
    margin-bottom:15px;
    transition:0.25s ease;
}

.card-glass:hover{
    transform:translateY(-4px);
}

.dark-theme .card-glass{
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(16px);
    border:1px solid rgba(34,197,94,0.25);
}

.light-theme .card-glass{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 10px 25px rgba(15,23,42,0.06);
}

.type-badge{
    font-size:0.75rem;
    padding:4px 10px;
    border-radius:999px;
    background:rgba(59,130,246,0.15);
    border:1px solid rgba(59,130,246,0.25);
    color:#60a5fa;
}

.rating-text{
    font-size:0.85rem;
    color:#86efac;
}

.reply-box{
    margin-top:12px;
    padding:12px;
    border-radius:12px;
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.25);
}

.btn-icon{
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    transition:0.2s ease;
    margin-top:10px;
    text-decoration:none;
}
.action-buttons{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:10px;
}
.btn-icon:hover{
    transform:scale(1.05);
}

.dark-theme .btn-icon i{ color:white; }
.light-theme .btn-icon i{ color:#111; }
.empty-box{
    padding:60px;
    border-radius:28px;
    text-align:center;
}
.hero-section{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;
    position:relative;
    overflow:hidden;
}

.dark-theme .hero-section{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .hero-section{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.hero-section::before{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:220px;
    height:220px;
    background:rgba(34,197,94,0.25);
    filter:blur(90px);
}

.hero-section::after{
    content:"";
    position:absolute;
    bottom:-100px;
    left:-100px;
    width:240px;
    height:240px;
    background:rgba(20,184,166,0.18);
    filter:blur(90px);
}

.hero-section h1{
    font-family:'Pacifico', cursive;
    font-weight:800;
}
</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">
<div class="main-content">
<div class="bg-glow"></div>

<div class="container py-5">

    <div class="hero-section text-center mb-5">
    <h1>
        <i class="bi bi-chat-dots me-2"></i> User Feedback
    </h1>
    <p class="mt-3 mb-0">
        View, reply, and manage user feedback submissions
    </p>
</div>

    <?php if ($feedback && $feedback->num_rows > 0): ?>

        <?php while ($row = $feedback->fetch_assoc()): ?>

            <div class="card-glass">

                <div class="d-flex justify-content-between align-items-center">

                    <h6 class="mb-0">
                        <?= htmlspecialchars($row['firstName'] . " " . $row['lastName']) ?>
                    </h6>

                    <small class="rating-text">
                        <?= number_format((float)$row['rating'], 1) ?>/5
                    </small>

                </div>

                <div class="mt-2">
                    <span class="type-badge">
                        <?= htmlspecialchars($row['type']) ?>
                    </span>

                    <small class="text-secondary ms-2">
                        <?= htmlspecialchars($row['created_at']) ?>
                    </small>
                </div>

                <p class="mt-3 mb-0">
                    <?= htmlspecialchars($row['message']) ?>
                </p>

                <?php if (!empty($row['admin_reply'])): ?>
                    <div class="reply-box">
                        <strong>Admin Reply:</strong>
                        <p class="mb-0">
                            <?= htmlspecialchars($row['admin_reply']) ?>
                        </p>
                        <small class="text-secondary">
                            <?= htmlspecialchars($row['replied_at']) ?>
                        </small>
                    </div>
                <?php endif; ?>

                <div class="action-buttons">

    <a href="reply_feedback.php?id=<?= (int)$row['id'] ?>" class="btn-icon">
        <i class="bi bi-chat-dots text-success"></i>
    </a>

    <a href="view_feedback.php?delete=<?= (int)$row['id'] ?>"
       class="btn-icon"
       onclick="return confirm('Are you sure you want to delete this feedback?');">

        <i class="bi bi-trash text-danger"></i>
    </a>

</div>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-inbox fs-1"></i>
                    <h4 class="mt-3">No Feedback yet.</h4>
                    
                </div>
            </div>

    <?php endif; ?>

</div>
</div>

</body>
</html>
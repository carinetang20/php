<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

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

.page-title{
    font-weight:800;
    margin-bottom:25px;
    font-family:'Pacifico', cursive;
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
    margin-left:auto;
    text-decoration:none;
}

.btn-icon:hover{
    transform:scale(1.05);
}

.dark-theme .btn-icon i{ color:white; }
.light-theme .btn-icon i{ color:#111; }

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="bg-glow"></div>

<div class="container py-5">

    <h2 class="page-title">
        <i class="bi bi-chat-dots"></i> User Feedback
    </h2>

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

                <div class="d-flex justify-content-end gap-2 mt-2">

    <a href="reply_feedback.php?id=<?= (int)$row['id'] ?>" class="btn-icon">
        <i class="bi bi-chat-dots"></i>
    </a>

    <a href="view_feedback.php?delete=<?= (int)$row['id'] ?>"
       class="btn-icon"
       onclick="return confirm('Are you sure you want to delete this feedback?');">

        <i class="bi bi-trash"></i>
    </a>

</div>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="text-secondary">No feedback yet.</p>

    <?php endif; ?>

</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>
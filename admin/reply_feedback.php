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


if (!isset($_GET['id'])) {
    die("Feedback ID missing");
}

$id = $_GET['id'];


if (isset($_POST['reply_btn'])) {

    $feedback_id = $_POST['feedback_id'];
    $admin_reply = trim($_POST['admin_reply']);

    $stmt = $conn->prepare("
        UPDATE feedback
        SET admin_reply = ?
        WHERE id = ?
    ");

    $stmt->bind_param("si", $admin_reply, $feedback_id);

    if ($stmt->execute()) {

        echo "<script>
            alert('Replied successfully!');
            window.location.href='reply_feedback.php?id=$feedback_id';
        </script>";
        exit();

    } else {
        die("Reply failed: " . $stmt->error);
    }
}


$stmt = $conn->prepare("
    SELECT feedback.*, users.firstName, users.lastName
    FROM feedback
    JOIN users ON users.id = feedback.user_id
    WHERE feedback.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Feedback not found");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reply Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">

<style>

.container{
    max-width:900px;
}

.feedback-card{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.25);
    border-radius:20px;
    padding:20px;
    margin-bottom:20px;
    backdrop-filter:blur(18px);
    transition:0.3s ease;
}

.feedback-card:hover{
    transform:translateY(-4px);
}

.user-name{
    font-weight:700;
    font-size:1.1rem;
}

.message{
    margin-top:10px;
    padding:12px;
    border-radius:14px;
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.08);
}

.reply-box{
    margin-top:15px;
    padding:15px;
    border-radius:14px;
    background:rgba(34,197,94,0.10);
    border:1px solid rgba(34,197,94,0.25);
}

textarea{
    width:100%;
    border-radius:14px;
    padding:12px;
    border:1px solid rgba(34,197,94,0.4);
    background:rgba(255,255,255,0.05);
    color:white;
    resize:none;
    outline:none;
}

textarea::placeholder{
    color:#94a3b8;
}

.btn-reply{
    margin-top:10px;
    width:100%;
    padding:10px;
    border:none;
    border-radius:12px;
    font-weight:600;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    transition:0.3s;
}

.btn-reply:hover{
    transform:translateY(-2px);
}

.badge-type{
    font-size:0.75rem;
    padding:4px 10px;
    border-radius:999px;
    background:rgba(59,130,246,0.15);
    border:1px solid rgba(59,130,246,0.25);
    color:#60a5fa;
}

</style>
</head>

<body class="<?= $theme ?>">

<a href="view_feedback.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="container py-5">

    <h2 class="mb-4">
        <i class="bi bi-chat-dots-fill me-2"></i>
        Feedback Replies
    </h2>

    <div class="feedback-card">

        <div class="d-flex justify-content-between align-items-center">

            <div class="user-name">
                <?= htmlspecialchars($row['firstName'] . " " . $row['lastName']) ?>
            </div>

            <span class="badge-type">
                <?= htmlspecialchars($row['type']) ?>
            </span>

        </div>

        <div class="message mt-3">
            <?= htmlspecialchars($row['message']) ?>
        </div>

        <?php if (!empty($row['admin_reply'])): ?>

            <div class="reply-box">

                <strong>
                    <i class="bi bi-reply-fill me-1"></i>
                    Admin Reply:
                </strong>

                <br><br>

                <?= htmlspecialchars($row['admin_reply']) ?>

            </div>

        <?php endif; ?>

        <form method="POST" class="mt-3">

            <input type="hidden"
                   name="feedback_id"
                   value="<?= $row['id'] ?>">

            <textarea
                name="admin_reply"
                rows="3"
                placeholder="Write a reply..."
                required></textarea>

            <button type="submit"
                    name="reply_btn"
                    class="btn-reply">

                <i class="bi bi-send-fill me-2"></i>
                Reply

            </button>

        </form>

    </div>

</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>
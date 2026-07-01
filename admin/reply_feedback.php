<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();
require_once "../includes/request_notifications.php";

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$typeMeta = [
    'Suggestion'   => ['icon' => 'bi-lightbulb',          'class' => 'type-suggestion'],
    'Bug Report'   => ['icon' => 'bi-bug',                'class' => 'type-bug'],
    'Complaint'    => ['icon' => 'bi-exclamation-circle', 'class' => 'type-complaint'],
    'Appreciation' => ['icon' => 'bi-heart',              'class' => 'type-appreciation'],
];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';

if ($id <= 0) {
    $_SESSION['success'] = '';
    header('Location: view_feedback.php');
    exit();
}

if (isset($_POST['reply_btn'])) {
    $feedback_id = (int) ($_POST['feedback_id'] ?? 0);
    $admin_reply = trim($_POST['admin_reply'] ?? '');

    if ($admin_reply === '') {
        $error = 'Please write a reply before submitting.';
    } else {
        $stmt = $conn->prepare('
            UPDATE feedback
            SET admin_reply = ?, replied_at = NOW()
            WHERE id = ?
        ');
        $stmt->bind_param('si', $admin_reply, $feedback_id);

        if ($stmt->execute()) {
            $ownerStmt = $conn->prepare('SELECT user_id, type FROM feedback WHERE id = ? LIMIT 1');
            $ownerStmt->bind_param('i', $feedback_id);
            $ownerStmt->execute();
            $ownerRow = $ownerStmt->get_result()->fetch_assoc();

            if ($ownerRow) {
                notifyFeedbackReply(
                    $conn,
                    (int) $ownerRow['user_id'],
                    $feedback_id,
                    (string) ($ownerRow['type'] ?? 'Feedback'),
                    $admin_reply
                );
            }

            $_SESSION['success'] = 'Reply sent successfully.';
            header('Location: view_feedback.php?filter=replied');
            exit();
        }

        $error = 'Reply failed. Please try again.';
    }
}

$stmt = $conn->prepare('
    SELECT feedback.*, users.firstName, users.lastName
    FROM feedback
    LEFT JOIN users ON users.id = feedback.user_id
    WHERE feedback.id = ?
    LIMIT 1
');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$notFound = ($result->num_rows === 0);
$row = $notFound ? null : $result->fetch_assoc();

if (!$notFound) {
    $fullName = trim(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? ''));
    $userName = $fullName !== '' ? $fullName : 'Unknown User';
    $hasReply = !empty($row['admin_reply']);
    $type = $row['type'] ?? 'Feedback';
    $meta = $typeMeta[$type] ?? ['icon' => 'bi-chat-left-text', 'class' => 'type-default'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reply Feedback | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.flash-error {
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 18px;
    font-size: 0.92rem;
    font-weight: 600;
    background: rgba(239, 68, 68, 0.12);
    border: 1px solid rgba(239, 68, 68, 0.25);
    color: #ef4444;
}

.feedback-card {
    border-radius: 20px;
    overflow: hidden;
}

.dark-theme .feedback-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .feedback-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.feedback-header {
    padding: 1.25rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.dark-theme .feedback-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .feedback-header {
    border-bottom: 1px solid #f1f5f9;
}

.user-name {
    font-weight: 700;
    font-size: 1.05rem;
}

.meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    font-size: 0.85rem;
}

.dark-theme .meta { color: #94a3b8; }
.light-theme .meta { color: #64748b; }

.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    padding: 4px 10px;
    border-radius: 999px;
    font-weight: 600;
}

.type-suggestion {
    background: rgba(59, 130, 246, 0.12);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.type-bug {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.type-complaint {
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border: 1px solid rgba(249, 115, 22, 0.2);
}

.type-appreciation {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.type-default {
    background: rgba(148, 163, 184, 0.12);
    color: #64748b;
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.rating {
    color: #22c55e;
    font-weight: 600;
}

.feedback-body {
    padding: 1.25rem 1.5rem;
}

.message-label {
    font-size: 0.78rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
}

.dark-theme .message-label { color: #94a3b8; }
.light-theme .message-label { color: #64748b; }

.user-message {
    padding: 14px 16px;
    border-radius: 14px;
    line-height: 1.65;
    font-size: 0.95rem;
    white-space: pre-wrap;
}

.dark-theme .user-message {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .user-message {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.existing-reply {
    margin-top: 16px;
    padding: 14px 16px;
    border-radius: 14px;
    background: rgba(34, 197, 94, 0.08);
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.existing-reply-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: #22c55e;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
}

.existing-reply-text {
    margin: 0;
    line-height: 1.6;
    font-size: 0.92rem;
    white-space: pre-wrap;
}

.existing-reply-time {
    display: block;
    margin-top: 8px;
    font-size: 0.8rem;
    opacity: 0.7;
}

.reply-section {
    padding: 1.25rem 1.5rem 1.5rem;
}

.dark-theme .reply-section {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.02);
}

.light-theme .reply-section {
    border-top: 1px solid #f1f5f9;
    background: #fafafa;
}

.reply-section label {
    display: block;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 8px;
}

textarea {
    width: 100%;
    min-height: 130px;
    border-radius: 14px;
    padding: 12px 14px;
    border: 1px solid rgba(34, 197, 94, 0.25);
    resize: vertical;
    outline: none;
    font-size: 0.95rem;
    line-height: 1.5;
    font-family: inherit;
}

.dark-theme textarea {
    background: rgba(255, 255, 255, 0.06);
    color: #f1f5f9;
}

.light-theme textarea {
    background: #ffffff;
    color: #0f172a;
}

textarea:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
}

.btn-row {
    display: flex;
    gap: 10px;
    margin-top: 14px;
}

.btn-reply {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-family: inherit;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    cursor: pointer;
    transition: 0.2s ease;
}

.btn-reply:hover {
    filter: brightness(1.05);
}

.btn-back {
    padding: 12px 16px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #22c55e;
    background: rgba(34, 197, 94, 0.08);
    transition: 0.2s ease;
}

.btn-back:hover {
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
}

.empty-box {
    padding: 56px 28px;
    border-radius: 22px;
    text-align: center;
    margin-top: 10px;
}

.dark-theme .empty-box {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .empty-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.empty-icon-wrap {
    width: 88px;
    height: 88px;
    margin: 0 auto 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border: 1px solid rgba(249, 115, 22, 0.2);
}

.empty-title {
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0 0 10px;
}

.dark-theme .empty-title { color: #f1f5f9; }
.light-theme .empty-title { color: #0f172a; }

.empty-text {
    margin: 0 auto 20px;
    max-width: 340px;
    font-size: 0.92rem;
    line-height: 1.6;
}

.dark-theme .empty-text { color: #94a3b8; }
.light-theme .empty-text { color: #64748b; }

@media (max-width: 640px) {
    .btn-row { flex-direction: column-reverse; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap narrow">

    <?php if ($notFound): ?>

        <div class="page-header">
            <h1>Reply Feedback</h1>
            <p>This feedback item could not be found.</p>
        </div>

        <div class="empty-box">
            <div class="empty-icon-wrap">
                <i class="bi bi-chat-left-x"></i>
            </div>
            <h3 class="empty-title">Feedback not found</h3>
            <p class="empty-text">
                It may have been deleted or the link is invalid. Head back to view all feedback submissions.
            </p>
            <a href="view_feedback.php" class="btn-back" style="display:inline-flex;align-items:center;gap:6px;">
                <i class="bi bi-inbox"></i>
                View all feedback
            </a>
        </div>

    <?php else: ?>

        <div class="page-header">
            <h1><?= $hasReply ? 'Edit Reply' : 'Reply to Feedback' ?></h1>
            <p>Write a helpful response for <?= htmlspecialchars($userName) ?>.</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="flash-error">
                <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="feedback-card">
            <div class="feedback-header">
                <div class="user-name"><?= htmlspecialchars($userName) ?></div>
                <div class="meta">
                    <span class="type-badge <?= htmlspecialchars($meta['class']) ?>">
                        <i class="bi <?= htmlspecialchars($meta['icon']) ?>"></i>
                        <?= htmlspecialchars($type) ?>
                    </span>
                    <?php if ($row['rating'] !== null && $row['rating'] !== ''): ?>
                        <span class="rating">
                            <i class="bi bi-star-fill me-1"></i><?= number_format((float) $row['rating'], 1) ?>/5
                        </span>
                    <?php endif; ?>
                    <span><?= date('j M Y, g:i A', strtotime($row['created_at'])) ?></span>
                </div>
            </div>

            <div class="feedback-body">
                <div class="message-label">User message</div>
                <div class="user-message"><?= htmlspecialchars($row['message']) ?></div>

                <?php if ($hasReply): ?>
                    <div class="existing-reply">
                        <div class="existing-reply-label">Current reply</div>
                        <p class="existing-reply-text"><?= htmlspecialchars($row['admin_reply']) ?></p>
                        <?php if (!empty($row['replied_at'])): ?>
                            <small class="existing-reply-time">
                                Sent <?= date('j M Y, g:i A', strtotime($row['replied_at'])) ?>
                            </small>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="reply-section">
                <form method="POST">
                    <input type="hidden" name="feedback_id" value="<?= (int) $row['id'] ?>">

                    <label for="admin_reply">
                        <?= $hasReply ? 'Update your reply' : 'Your reply' ?>
                    </label>
                    <textarea
                        id="admin_reply"
                        name="admin_reply"
                        rows="5"
                        placeholder="Write a helpful response to the user..."
                        required><?= htmlspecialchars($row['admin_reply'] ?? '') ?></textarea>

                    <div class="btn-row">
                        <a href="view_feedback.php" class="btn-back">Cancel</a>
                        <button type="submit" name="reply_btn" class="btn-reply">
                            <i class="bi bi-send me-2"></i>
                            <?= $hasReply ? 'Update Reply' : 'Send Reply' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    <?php endif; ?>

</div>
</div>
</body>
</html>

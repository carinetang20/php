<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $feedback_id = (int) $_GET['delete'];

    $stmt = $conn->prepare('DELETE FROM feedback WHERE id = ?');
    $stmt->bind_param('i', $feedback_id);
    $stmt->execute();

    $_SESSION['success'] = 'Feedback deleted successfully.';
    header('Location: view_feedback.php');
    exit();
}

include "../includes/theme.php";
include "../includes/header.php";
$theme = getTheme($conn, $user_id);

$allowedFilters = ['all', 'awaiting', 'replied'];
$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

$search = trim($_GET['search'] ?? '');
$flashMessage = trim($_SESSION['success'] ?? '');
unset($_SESSION['success']);

$typeMeta = [
    'Suggestion'   => ['icon' => 'bi-lightbulb',          'class' => 'type-suggestion'],
    'Bug Report'   => ['icon' => 'bi-bug',                'class' => 'type-bug'],
    'Complaint'    => ['icon' => 'bi-exclamation-circle', 'class' => 'type-complaint'],
    'Appreciation' => ['icon' => 'bi-heart',              'class' => 'type-appreciation'],
];

function feedbackUrl(string $filter, string $search = ''): string
{
    $params = ['filter' => $filter];
    if ($search !== '') {
        $params['search'] = $search;
    }
    return 'view_feedback.php?' . http_build_query($params);
}

$countResult = $conn->query('
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN admin_reply IS NULL OR admin_reply = "" THEN 1 ELSE 0 END) AS awaiting,
        SUM(CASE WHEN admin_reply IS NOT NULL AND admin_reply != "" THEN 1 ELSE 0 END) AS replied
    FROM feedback
');
$counts = $countResult ? $countResult->fetch_assoc() : ['total' => 0, 'awaiting' => 0, 'replied' => 0];

$filterCounts = [
    'all'      => (int) ($counts['total'] ?? 0),
    'awaiting' => (int) ($counts['awaiting'] ?? 0),
    'replied'  => (int) ($counts['replied'] ?? 0),
];

$sql = '
    SELECT feedback.*, users.firstName, users.lastName
    FROM feedback
    LEFT JOIN users ON users.id = feedback.user_id
    WHERE 1=1
';
$params = [];
$types = '';

if ($filter === 'awaiting') {
    $sql .= ' AND (feedback.admin_reply IS NULL OR feedback.admin_reply = "")';
} elseif ($filter === 'replied') {
    $sql .= ' AND feedback.admin_reply IS NOT NULL AND feedback.admin_reply != ""';
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $sql .= '
        AND (
            LOWER(users.firstName) LIKE LOWER(?)
            OR LOWER(users.lastName) LIKE LOWER(?)
            OR LOWER(feedback.message) LIKE LOWER(?)
            OR LOWER(feedback.type) LIKE LOWER(?)
        )
    ';
    $params = array_merge($params, [$like, $like, $like, $like]);
    $types .= 'ssss';
}

$sql .= ' ORDER BY feedback.created_at DESC';

$stmt = $conn->prepare($sql);
if ($params !== []) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$feedback = $stmt->get_result();
$listCount = $feedback ? $feedback->num_rows : 0;

$filterLabels = [
    'all'      => 'All Feedback',
    'awaiting' => 'Awaiting Reply',
    'replied'  => 'Replied',
];

$filterDescriptions = [
    'all'      => 'Browse every feedback submission from users across the platform.',
    'awaiting' => 'Messages that still need an admin response.',
    'replied'  => 'Feedback you have already responded to.',
];

$emptyTitles = [
    'all'      => 'No feedback yet',
    'awaiting' => 'All caught up',
    'replied'  => 'No replies sent yet',
];

$emptyMessages = [
    'all'      => 'When users submit feedback, contact messages, or donation pledges, they will appear here for you to review.',
    'awaiting' => 'There are no unanswered messages right now. New submissions will show up here automatically.',
    'replied'  => 'Once you reply to user feedback, those conversations will be listed here.',
];

$emptyIcons = [
    'all'      => 'bi-inbox',
    'awaiting' => 'bi-chat-left-check',
    'replied'  => 'bi-chat-dots',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Feedback | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.count-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    font-size: 0.88rem;
    font-weight: 700;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.count-badge.clear {
    background: rgba(148, 163, 184, 0.12);
    color: #94a3b8;
    border-color: rgba(148, 163, 184, 0.25);
}

.filter-nav {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.filter-link {
    padding: 9px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 600;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.dark-theme .filter-link {
    color: #cbd5e1;
    background: rgba(255, 255, 255, 0.04);
}

.light-theme .filter-link {
    color: #475569;
    background: rgba(255, 255, 255, 0.92);
}

.filter-link.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.flash-msg {
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 18px;
    font-size: 0.92rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #22c55e;
}

.search-form {
    margin-bottom: 22px;
}

.search-box {
    position: relative;
    width: 100%;
}

.search-box input {
    width: 100%;
    padding: 13px 46px 13px 16px;
    border-radius: 14px;
    border: 1px solid rgba(34, 197, 94, 0.2);
    outline: none;
    background: transparent;
    color: inherit;
    font-family: inherit;
    font-size: 0.92rem;
}

.search-box input:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
}

.search-box i {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #22c55e;
}

.feedback-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.feedback-card {
    padding: 20px 22px;
    border-radius: 18px;
    transition: 0.2s ease;
}

.dark-theme .feedback-card {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.light-theme .feedback-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    color: #0f172a;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.feedback-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.user-name {
    font-size: 1.05rem;
    font-weight: 700;
}

.card-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}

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

.date-text {
    font-size: 0.82rem;
    opacity: 0.65;
}

.rating-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #22c55e;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.status-pill {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
}

.status-pill.awaiting {
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border: 1px solid rgba(249, 115, 22, 0.2);
}

.status-pill.replied {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.feedback-message {
    margin: 0;
    line-height: 1.65;
    font-size: 0.92rem;
    white-space: pre-wrap;
}

.reply-box {
    margin-top: 14px;
    padding: 14px 16px;
    border-radius: 14px;
    background: rgba(34, 197, 94, 0.08);
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.reply-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #22c55e;
    margin-bottom: 6px;
}

.reply-text {
    margin: 0;
    line-height: 1.6;
    font-size: 0.9rem;
    white-space: pre-wrap;
}

.reply-time {
    display: block;
    margin-top: 8px;
    font-size: 0.78rem;
    opacity: 0.65;
}

.card-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid rgba(148, 163, 184, 0.15);
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 14px;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: 0.2s ease;
    font-family: inherit;
}

.btn-reply {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

.btn-reply:hover {
    filter: brightness(1.05);
    color: white;
    transform: translateY(-1px);
}

.btn-delete {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.btn-delete:hover {
    background: rgba(239, 68, 68, 0.16);
    color: #dc2626;
}

.empty-box {
    padding: 56px 28px;
    border-radius: 22px;
    text-align: center;
    max-width: 520px;
    margin: 24px auto 0;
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
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.empty-box.search .empty-icon-wrap {
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border-color: rgba(249, 115, 22, 0.2);
}

.empty-title {
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0 0 10px;
}

.dark-theme .empty-title { color: #f1f5f9; }
.light-theme .empty-title { color: #0f172a; }

.empty-text {
    margin: 0 auto;
    max-width: 380px;
    font-size: 0.92rem;
    line-height: 1.6;
}

.dark-theme .empty-text { color: #94a3b8; }
.light-theme .empty-text { color: #64748b; }

.empty-clear-search {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 20px;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
    background: rgba(34, 197, 94, 0.08);
    transition: 0.2s ease;
}

.empty-clear-search:hover {
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
}

@media (max-width: 768px) {
    .card-actions { flex-wrap: wrap; }
    .btn-action { flex: 1; justify-content: center; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="page-header">
        <div>
            <h1>User Feedback</h1>
            <p><?= htmlspecialchars($filterDescriptions[$filter]) ?></p>
        </div>
        <span class="count-badge <?= $listCount === 0 ? 'clear' : '' ?>">
            <i class="bi bi-<?= $listCount === 0 ? 'inbox' : 'chat-dots' ?>"></i>
            <?= (int) $listCount ?> total
        </span>
    </div>

    <div class="filter-nav">
        <?php foreach ($allowedFilters as $tabFilter): ?>
            <a href="<?= htmlspecialchars(feedbackUrl($tabFilter, $search)) ?>"
               class="filter-link <?= $filter === $tabFilter ? 'active' : '' ?>">
                <?= htmlspecialchars($filterLabels[$tabFilter]) ?>
                (<?= (int) $filterCounts[$tabFilter] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($flashMessage !== ''): ?>
        <div class="flash-msg">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flashMessage) ?>
        </div>
    <?php endif; ?>

    <form method="GET" class="search-form">
        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
        <div class="search-box">
            <input type="text"
                   name="search"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by name, type, or message...">
            <i class="bi bi-search"></i>
        </div>
    </form>

    <?php if ($feedback && $listCount > 0): ?>
        <div class="feedback-list">
            <?php while ($row = $feedback->fetch_assoc()):
                $fullName = trim(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? ''));
                $displayName = $fullName !== '' ? $fullName : 'Unknown User';
                $type = $row['type'] ?? 'Feedback';
                $meta = $typeMeta[$type] ?? ['icon' => 'bi-chat-left-text', 'class' => 'type-default'];
                $hasReply = !empty($row['admin_reply']);
            ?>
                <article class="feedback-card">
                    <div class="card-top">
                        <div class="user-name"><?= htmlspecialchars($displayName) ?></div>
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <?php if ($row['rating'] !== null && $row['rating'] !== ''): ?>
                                <span class="rating-pill">
                                    <i class="bi bi-star-fill"></i>
                                    <?= number_format((float) $row['rating'], 1) ?>/5
                                </span>
                            <?php endif; ?>
                            <span class="status-pill <?= $hasReply ? 'replied' : 'awaiting' ?>">
                                <?= $hasReply ? 'Replied' : 'Awaiting reply' ?>
                            </span>
                        </div>
                    </div>

                    <div class="card-meta">
                        <span class="type-badge <?= htmlspecialchars($meta['class']) ?>">
                            <i class="bi <?= htmlspecialchars($meta['icon']) ?>"></i>
                            <?= htmlspecialchars($type) ?>
                        </span>
                        <span class="date-text">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('j M Y, g:i A', strtotime($row['created_at'])) ?>
                        </span>
                    </div>

                    <p class="feedback-message"><?= htmlspecialchars($row['message']) ?></p>

                    <?php if ($hasReply): ?>
                        <div class="reply-box">
                            <div class="reply-label">
                                <i class="bi bi-reply-fill"></i> Admin reply
                            </div>
                            <p class="reply-text"><?= htmlspecialchars($row['admin_reply']) ?></p>
                            <?php if (!empty($row['replied_at'])): ?>
                                <small class="reply-time">
                                    Sent <?= date('j M Y, g:i A', strtotime($row['replied_at'])) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="card-actions">
                        <a href="reply_feedback.php?id=<?= (int) $row['id'] ?>" class="btn-action btn-reply">
                            <i class="bi bi-reply"></i>
                            <?= $hasReply ? 'Edit Reply' : 'Reply' ?>
                        </a>
                        <a href="view_feedback.php?delete=<?= (int) $row['id'] ?>"
                           class="btn-action btn-delete"
                           onclick="return confirm('Delete this feedback permanently?');">
                            <i class="bi bi-trash"></i>
                            Delete
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

    <?php else: ?>
        <div class="empty-box <?= $search !== '' ? 'search' : htmlspecialchars($filter) ?>">
            <div class="empty-icon-wrap">
                <i class="bi <?= $search !== '' ? 'bi-search' : htmlspecialchars($emptyIcons[$filter]) ?>"></i>
            </div>

            <?php if ($search !== ''): ?>
                <h3 class="empty-title">No results found</h3>
                <p class="empty-text">
                    Nothing matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;. Try another name, type, or keyword from the message.
                </p>
                <a href="<?= htmlspecialchars(feedbackUrl($filter)) ?>" class="empty-clear-search">
                    <i class="bi bi-x-circle"></i>
                    Clear search
                </a>
            <?php else: ?>
                <h3 class="empty-title"><?= htmlspecialchars($emptyTitles[$filter]) ?></h3>
                <p class="empty-text"><?= htmlspecialchars($emptyMessages[$filter]) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</div>
</body>
</html>

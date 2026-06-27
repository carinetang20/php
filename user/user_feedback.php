<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
$successMessage = '';
$errorMessage = '';

if (isset($_POST['submit'])) {
    $type = trim($_POST['type'] ?? '');
    $message = trim($_POST['feedback'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 0);
    $rating = max(1, min(5, $rating));

    $allowedTypes = ['Suggestion', 'Bug Report', 'Complaint', 'Appreciation'];

    if (!in_array($type, $allowedTypes, true)) {
        $errorMessage = 'Please select a valid feedback type.';
    } elseif ($message === '') {
        $errorMessage = 'Please enter your feedback message.';
    } else {
        $stmt = $conn->prepare('INSERT INTO feedback (user_id, type, message, rating) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('issd', $user_id, $type, $message, $rating);

        if ($stmt->execute()) {
            header('Location: user_feedback.php?success=1');
            exit();
        }

        $errorMessage = 'Could not submit feedback. Please try again.';
    }
}

if (isset($_GET['success'])) {
    $successMessage = 'Thank you! Your feedback has been submitted.';
}

$pastFeedback = $conn->prepare('
    SELECT id, type, message, rating, admin_reply, created_at, replied_at
    FROM feedback
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 8
');
$pastFeedback->bind_param('i', $user_id);
$pastFeedback->execute();
$pastFeedbackResult = $pastFeedback->get_result();

$feedbackTypes = [
    'Suggestion' => ['icon' => 'bi-lightbulb', 'desc' => 'Share an idea to improve the platform'],
    'Bug Report' => ['icon' => 'bi-bug', 'desc' => 'Report something that is not working'],
    'Complaint' => ['icon' => 'bi-exclamation-circle', 'desc' => 'Tell us about a bad experience'],
    'Appreciation' => ['icon' => 'bi-heart', 'desc' => 'Let us know what you enjoyed'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback | Community Connect</title>
<style>

.page-wrap{
    max-width:960px;
    margin:0 auto;
    padding:52px 20px 60px;
}

.page-header{
    margin-bottom:28px;
}

.page-header h1{
    font-family:'Outfit', sans-serif;
    font-size:2rem;
    margin:0 0 8px;
}

.page-header p{
    margin:0;
    opacity:0.75;
    font-size:0.95rem;
}

.alert-box{
    padding:14px 18px;
    border-radius:14px;
    margin-bottom:20px;
    font-size:0.92rem;
    font-weight:600;
}

.alert-success{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
    color:#22c55e;
}

.alert-error{
    background:rgba(239,68,68,0.12);
    border:1px solid rgba(239,68,68,0.25);
    color:#ef4444;
}

.layout{
    display:grid;
    grid-template-columns:1.2fr 0.8fr;
    gap:24px;
    align-items:start;
}

.panel{
    padding:28px;
    border-radius:22px;
}

.dark-theme .panel{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .panel{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.panel-title{
    font-size:1.05rem;
    font-weight:700;
    margin-bottom:6px;
}

.panel-subtitle{
    font-size:0.88rem;
    opacity:0.7;
    margin-bottom:22px;
}

.type-grid{
    display:grid;
    grid-template-columns:repeat(2, 1fr);
    gap:12px;
    margin-bottom:22px;
}

.type-option{
    position:relative;
}

.type-option input{
    position:absolute;
    opacity:0;
    pointer-events:none;
}

.type-card{
    display:flex;
    flex-direction:column;
    gap:6px;
    padding:16px;
    border-radius:16px;
    cursor:pointer;
    transition:0.2s ease;
    height:100%;
    border:1px solid rgba(34,197,94,0.2);
}

.dark-theme .type-card{
    background:rgba(255,255,255,0.04);
}

.light-theme .type-card{
    background:rgba(15,23,42,0.02);
}

.type-card i{
    font-size:1.2rem;
    color:#22c55e;
}

.type-card strong{
    font-size:0.92rem;
}

.type-card span{
    font-size:0.78rem;
    opacity:0.65;
    line-height:1.4;
}

.type-option input:checked + .type-card{
    border-color:#22c55e;
    background:rgba(34,197,94,0.12);
    box-shadow:0 0 0 3px rgba(34,197,94,0.12);
}

.form-label{
    display:block;
    font-weight:600;
    font-size:0.9rem;
    margin-bottom:10px;
}

.form-control{
    width:100%;
    padding:14px 16px;
    border-radius:14px;
    border:1px solid rgba(34,197,94,0.25);
    outline:none;
    font-family:inherit;
    font-size:0.95rem;
    background:transparent;
    color:inherit;
}

.form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}

.form-control::placeholder{
    opacity:0.5;
}

textarea.form-control{
    resize:vertical;
    min-height:120px;
}

.star-rating{
    display:flex;
    gap:8px;
    margin-bottom:8px;
}

.star-btn{
    background:none;
    border:none;
    padding:0;
    font-size:1.75rem;
    color:#64748b;
    cursor:pointer;
    transition:0.15s ease;
    line-height:1;
}

.star-btn.active,
.star-btn:hover{
    color:#facc15;
    transform:scale(1.08);
}

.rating-hint{
    font-size:0.85rem;
    opacity:0.7;
}

.submit-btn{
    width:100%;
    margin-top:24px;
    padding:14px;
    border:none;
    border-radius:14px;
    font-weight:700;
    font-size:0.95rem;
    color:white;
    cursor:pointer;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    transition:0.2s ease;
}

.submit-btn:hover{
    transform:translateY(-2px);
    filter:brightness(1.05);
}

.history-list{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.history-item{
    padding:16px;
    border-radius:16px;
}

.dark-theme .history-item{
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.07);
}

.light-theme .history-item{
    background:rgba(15,23,42,0.03);
    border:1px solid rgba(15,23,42,0.06);
}

.history-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:10px;
    margin-bottom:8px;
}

.history-type{
    font-size:0.78rem;
    font-weight:700;
    padding:4px 10px;
    border-radius:999px;
    background:rgba(34,197,94,0.12);
    color:#22c55e;
}

.history-date{
    font-size:0.78rem;
    opacity:0.6;
    white-space:nowrap;
}

.history-stars{
    color:#facc15;
    font-size:0.85rem;
    margin-bottom:8px;
}

.history-message{
    font-size:0.88rem;
    line-height:1.5;
    opacity:0.85;
    margin-bottom:10px;
}

.admin-reply{
    padding:12px;
    border-radius:12px;
    font-size:0.85rem;
    line-height:1.5;
}

.dark-theme .admin-reply{
    background:rgba(34,197,94,0.08);
    border-left:3px solid #22c55e;
}

.light-theme .admin-reply{
    background:rgba(34,197,94,0.06);
    border-left:3px solid #22c55e;
}

.admin-reply-label{
    font-size:0.75rem;
    font-weight:700;
    color:#22c55e;
    margin-bottom:4px;
}

.history-empty{
    text-align:center;
    padding:32px 16px;
    border-radius:16px;
    opacity:0.7;
}

.dark-theme .history-empty{
    border:1px dashed rgba(255,255,255,0.15);
}

.light-theme .history-empty{
    border:1px dashed rgba(15,23,42,0.15);
}

@media(max-width:900px){
    .layout{
        grid-template-columns:1fr;
    }

    .type-grid{
        grid-template-columns:1fr;
    }
}

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<div class="page-wrap">

    <a href="user_dashboard.php" class="back-btn ms-4 mt-4">
        <i class="bi bi-arrow-left"></i>
    </a>

    <div class="page-header">
        <h1>Share Feedback</h1>
        <p>Help us improve Community Connect — your voice shapes what we build next.</p>
    </div>

    <?php if ($successMessage !== ''): ?>
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>
        <div class="alert-box alert-error">
            <i class="bi bi-x-circle me-2"></i><?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <div class="layout">

        <div class="panel">
            <div class="panel-title">Submit Feedback</div>
            <div class="panel-subtitle">Choose a category, rate your experience, and tell us more.</div>

            <form method="POST">
                <label class="form-label">What kind of feedback is this?</label>
                <div class="type-grid">
                    <?php foreach ($feedbackTypes as $typeName => $typeInfo): ?>
                        <label class="type-option">
                            <input type="radio" name="type" value="<?= htmlspecialchars($typeName) ?>" required>
                            <div class="type-card">
                                <i class="bi <?= htmlspecialchars($typeInfo['icon']) ?>"></i>
                                <strong><?= htmlspecialchars($typeName) ?></strong>
                                <span><?= htmlspecialchars($typeInfo['desc']) ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>

                <label class="form-label" for="feedback">Your message</label>
                <textarea id="feedback" class="form-control" name="feedback" rows="5"
                          placeholder="Describe your experience, idea, or issue in detail..." required></textarea>

                <label class="form-label mt-4">How would you rate our services?</label>
                <div class="star-rating" id="starRating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button type="button" class="star-btn" data-value="<?= $i ?>" aria-label="<?= $i ?> stars">
                            <i class="bi bi-star-fill"></i>
                        </button>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="4">
                <div class="rating-hint" id="ratingHint">Good — 4 out of 5 stars</div>

                <button type="submit" name="submit" class="submit-btn">
                    <i class="bi bi-send me-2"></i>Submit Feedback
                </button>
            </form>
        </div>

        <div class="panel">
            <div class="panel-title">Your Past Feedback</div>
            <div class="panel-subtitle">Track submissions and admin responses.</div>

            <?php if ($pastFeedbackResult->num_rows > 0): ?>
                <div class="history-list">
                    <?php while ($item = $pastFeedbackResult->fetch_assoc()): ?>
                        <div class="history-item">
                            <div class="history-top">
                                <span class="history-type"><?= htmlspecialchars($item['type']) ?></span>
                                <span class="history-date"><?= date('j M Y', strtotime($item['created_at'])) ?></span>
                            </div>
                            <div class="history-stars">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="bi bi-star<?= $s <= round($item['rating']) ? '-fill' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="history-message"><?= nl2br(htmlspecialchars($item['message'])) ?></div>
                            <?php if (!empty($item['admin_reply'])): ?>
                                <div class="admin-reply">
                                    <div class="admin-reply-label">Admin response</div>
                                    <?= nl2br(htmlspecialchars($item['admin_reply'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="history-empty">
                    <i class="bi bi-chat-left-text fs-2 d-block mb-2"></i>
                    No feedback submitted yet.<br>Be the first to share your thoughts!
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
const stars = document.querySelectorAll('.star-btn');
const ratingInput = document.getElementById('ratingInput');
const ratingHint = document.getElementById('ratingHint');

const ratingLabels = {
    1: 'Very poor — 1 out of 5 stars',
    2: 'Below average — 2 out of 5 stars',
    3: 'Average — 3 out of 5 stars',
    4: 'Good — 4 out of 5 stars',
    5: 'Excellent — 5 out of 5 stars'
};

function setRating(value) {
    ratingInput.value = value;
    ratingHint.textContent = ratingLabels[value];

    stars.forEach(star => {
        star.classList.toggle('active', parseInt(star.dataset.value, 10) <= value);
    });
}

stars.forEach(star => {
    star.addEventListener('click', () => setRating(parseInt(star.dataset.value, 10)));
});

setRating(4);
</script>

</body>
</html>

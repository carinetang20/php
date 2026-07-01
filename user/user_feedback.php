<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/form_validation.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
$successMessage = '';
$errorMessage = '';

$feedbackTypes = [
    'Suggestion' => ['icon' => 'bi-lightbulb', 'desc' => 'Share an idea to improve the platform'],
    'Bug Report' => ['icon' => 'bi-bug', 'desc' => 'Report something that is not working'],
    'Complaint' => ['icon' => 'bi-exclamation-circle', 'desc' => 'Tell us about a bad experience'],
    'Appreciation' => ['icon' => 'bi-heart', 'desc' => 'Let us know what you enjoyed'],
];
$allowedTypes = array_keys($feedbackTypes);

if (isset($_POST['submit'])) {
    $validated = fv_collect([
        'type' => fv_inList($_POST['type'] ?? '', $allowedTypes, 'feedback type'),
        'message' => fv_textarea($_POST['feedback'] ?? '', 10, 5000),
        'rating' => fv_int((string) ($_POST['rating'] ?? ''), 1, 5),
    ]);

    if (!$validated['ok']) {
        $errorMessage = fv_firstError($validated['errors']);
    } else {
        $type = $validated['values']['type'];
        $message = $validated['values']['message'];
        $rating = (int) $validated['values']['rating'];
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

$highlightFeedbackId = isset($_GET['feedback_id']) ? (int) $_GET['feedback_id'] : 0;

$historyStmt = $conn->prepare('
    SELECT id, type, message, rating, admin_reply, replied_at, created_at
    FROM feedback
    WHERE user_id = ?
    ORDER BY created_at DESC
');
$historyStmt->bind_param('i', $user_id);
$historyStmt->execute();
$feedbackHistory = $historyStmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback | Community Connect</title>
<style>

.page-wrap{
    max-width:1180px;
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

.feedback-layout{
    display:grid;
    grid-template-columns:minmax(0,1.05fr) minmax(0,0.95fr);
    gap:24px;
    align-items:start;
}

.feedback-form-col{
    min-width:0;
}

.history-section{
    margin-top:0;
    min-width:0;
    position:sticky;
    top:24px;
}

.history-title{
    font-family:'Outfit', sans-serif;
    font-size:1.2rem;
    margin:0 0 6px;
}

.history-subtitle{
    margin:0 0 16px;
    opacity:0.75;
    font-size:0.88rem;
}

.history-list{
    display:flex;
    flex-direction:column;
    gap:14px;
    max-height:calc(100vh - 160px);
    overflow-y:auto;
    padding-right:4px;
}

.history-list::-webkit-scrollbar{
    width:6px;
}

.history-list::-webkit-scrollbar-thumb{
    background:rgba(34,197,94,0.35);
    border-radius:999px;
}

.history-section .history-empty{
    margin:0;
}

.history-card{
    padding:20px 22px;
    border-radius:18px;
    transition:0.2s ease;
}

.dark-theme .history-card{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .history-card{
    background:#ffffff;
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 4px 18px rgba(15,23,42,0.04);
}

.history-card.is-highlight{
    border-color:rgba(59,130,246,0.45);
    box-shadow:0 0 0 3px rgba(59,130,246,0.12);
}

.history-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:10px;
    margin-bottom:10px;
    flex-wrap:wrap;
}

.history-type{
    display:inline-flex;
    align-items:center;
    gap:6px;
    font-size:0.78rem;
    font-weight:700;
    padding:4px 10px;
    border-radius:999px;
    background:rgba(34,197,94,0.12);
    color:#22c55e;
}

.history-date{
    font-size:0.78rem;
    opacity:0.65;
}

.history-message{
    margin:0 0 12px;
    line-height:1.55;
    font-size:0.92rem;
    white-space:pre-wrap;
}

.history-rating{
    font-size:0.82rem;
    opacity:0.75;
    margin-bottom:12px;
}

.history-rating i{
    color:#facc15;
}

.admin-reply-box{
    margin-top:14px;
    padding:14px 16px;
    border-radius:14px;
    border-left:4px solid #3b82f6;
}

.dark-theme .admin-reply-box{
    background:rgba(59,130,246,0.1);
}

.light-theme .admin-reply-box{
    background:rgba(59,130,246,0.08);
}

.admin-reply-label{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:0.78rem;
    font-weight:700;
    color:#3b82f6;
    margin-bottom:8px;
}

.admin-reply-text{
    margin:0;
    line-height:1.55;
    font-size:0.92rem;
    white-space:pre-wrap;
}

.admin-reply-time{
    margin-top:8px;
    font-size:0.76rem;
    opacity:0.65;
}

.history-empty{
    padding:28px;
    border-radius:18px;
    text-align:center;
    opacity:0.75;
    font-size:0.92rem;
}

@media(max-width:992px){
    .feedback-layout{
        grid-template-columns:1fr;
    }

    .history-section{
        position:static;
    }

    .history-list{
        max-height:none;
        overflow:visible;
    }
}

@media(max-width:900px){
    .type-grid{
        grid-template-columns:1fr;
    }
}

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrap">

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

    <div class="feedback-layout">
        <div class="feedback-form-col">
            <div class="panel">
                <div class="panel-title">Submit Feedback</div>
                <div class="panel-subtitle">Choose a category, rate your experience, and tell us more.</div>

                <form method="POST" data-cc-validate novalidate>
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

                    <div class="cc-field-wrap">
                        <label class="form-label" for="feedback">Your message</label>
                        <textarea id="feedback" class="form-control" name="feedback" rows="5"
                                  placeholder="Describe your experience, idea, or issue in detail..."
                                  data-validate="textarea"
                                  data-min="10"
                                  data-max="5000"
                                  required></textarea>
                    </div>

                    <label class="form-label mt-4">How would you rate our services?</label>
                    <div class="star-rating" id="starRating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <button type="button" class="star-btn" data-value="<?= $i ?>" aria-label="<?= $i ?> stars">
                                <i class="bi bi-star-fill"></i>
                            </button>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" value="4" data-validate="integer" data-min="1" data-max="5" required>
                    <div class="rating-hint" id="ratingHint">Good — 4 out of 5 stars</div>

                    <button type="submit" name="submit" class="submit-btn">
                        <i class="bi bi-send me-2"></i>Submit Feedback
                    </button>
                </form>
            </div>
        </div>

        <section class="history-section" id="myFeedback">
            <h2 class="history-title">My Feedback</h2>
            <p class="history-subtitle">Your past submissions and any admin replies appear here.</p>

        <?php if ($feedbackHistory !== []): ?>
            <div class="history-list">
                <?php foreach ($feedbackHistory as $item):
                    $itemId = (int) ($item['id'] ?? 0);
                    $hasReply = trim((string) ($item['admin_reply'] ?? '')) !== '';
                    $isHighlight = $highlightFeedbackId > 0 && $itemId === $highlightFeedbackId;
                    $typeInfo = $feedbackTypes[$item['type'] ?? ''] ?? ['icon' => 'bi-chat-left-text'];
                ?>
                    <article class="history-card<?= $isHighlight ? ' is-highlight' : '' ?>" id="feedback-<?= $itemId ?>">
                        <div class="history-top">
                            <span class="history-type">
                                <i class="bi <?= htmlspecialchars($typeInfo['icon']) ?>"></i>
                                <?= htmlspecialchars((string) ($item['type'] ?? 'Feedback')) ?>
                            </span>
                            <span class="history-date">
                                <?= date('j M Y, g:i A', strtotime((string) $item['created_at'])) ?>
                            </span>
                        </div>

                        <p class="history-message"><?= htmlspecialchars((string) ($item['message'] ?? '')) ?></p>

                        <?php if ((float) ($item['rating'] ?? 0) > 0): ?>
                            <div class="history-rating">
                                <i class="bi bi-star-fill"></i>
                                <?= number_format((float) $item['rating'], 1) ?> / 5
                            </div>
                        <?php endif; ?>

                        <?php if ($hasReply): ?>
                            <div class="admin-reply-box">
                                <div class="admin-reply-label">
                                    <i class="bi bi-reply-fill"></i>
                                    Admin Reply
                                </div>
                                <p class="admin-reply-text"><?= htmlspecialchars((string) $item['admin_reply']) ?></p>
                                <?php if (!empty($item['replied_at'])): ?>
                                    <div class="admin-reply-time">
                                        Replied <?= date('j M Y, g:i A', strtotime((string) $item['replied_at'])) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="history-empty panel">
                You have not submitted any feedback yet.
            </div>
        <?php endif; ?>
        </section>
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

<?php if ($highlightFeedbackId > 0): ?>
(function () {
    const target = document.getElementById('feedback-<?= $highlightFeedbackId ?>');
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
})();
<?php endif; ?>
</script>

</body>
</html>

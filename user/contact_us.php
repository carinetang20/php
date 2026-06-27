<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$successMessage = '';
$errorMessage = '';

$userStmt = $conn->prepare('SELECT firstName, lastName, email, phone FROM users WHERE id = ? LIMIT 1');
$userStmt->bind_param('i', $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc() ?: [];

$defaultName  = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
$defaultEmail = $user['email'] ?? '';
$defaultPhone = $user['phone'] ?? '';

$topics = [
    'general'   => ['label' => 'General Enquiry',   'type' => 'Suggestion',    'icon' => 'bi-chat-left-text'],
    'technical' => ['label' => 'Technical Support', 'type' => 'Bug Report',    'icon' => 'bi-tools'],
    'account'   => ['label' => 'Account Help',      'type' => 'Suggestion',    'icon' => 'bi-person-circle'],
    'service'   => ['label' => 'Service Question',  'type' => 'Suggestion',    'icon' => 'bi-grid'],
    'report'    => ['label' => 'Report an Issue',   'type' => 'Complaint',     'icon' => 'bi-flag'],
    'feedback'  => ['label' => 'Share Feedback',    'type' => 'Appreciation',  'icon' => 'bi-heart'],
];

$contactInfo = [
    [
        'icon'  => 'bi-envelope',
        'title' => 'Email',
        'value' => 'jay@gmail.com',
        'link'  => 'mailto:jay@gmail.com',
        'note'  => 'We reply within 1–2 business days',
    ],
    [
        'icon'  => 'bi-telephone',
        'title' => 'Phone',
        'value' => '012-2324353',
        'link'  => 'tel:0122324353',
        'note'  => 'Mon–Fri, 9 AM – 6 PM',
    ],
    [
        'icon'  => 'bi-geo-alt',
        'title' => 'Address',
        'value' => 'Community Connect HQ, Jalan Community, 11900 Bayan Lepas, Penang',
        'link'  => null,
        'note'  => 'Visit by appointment only',
    ],
    [
        'icon'  => 'bi-clock',
        'title' => 'Office Hours',
        'value' => 'Mon–Fri: 9 AM – 6 PM · Sat: 9 AM – 1 PM',
        'link'  => null,
        'note'  => 'Closed on Sundays & public holidays',
    ],
];

$quickLinks = [
    ['icon' => 'bi-question-circle', 'label' => 'FAQ',                  'link' => 'faq.php'],
    ['icon' => 'bi-headset',         'label' => 'Support Centre',       'link' => 'support_centre.php'],
    ['icon' => 'bi-journal-text',    'label' => 'Community Guidelines', 'link' => 'community_guidelines.php'],
    ['icon' => 'bi-shield-check',    'label' => 'Privacy Policy',       'link' => 'privacy_policy.php'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $topic   = trim($_POST['topic'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $errorMessage = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } elseif (!isset($topics[$topic])) {
        $errorMessage = 'Please select a valid topic.';
    } else {
        $type = $topics[$topic]['type'];
        $topicLabel = $topics[$topic]['label'];

        $fullMessage = "Contact Form Submission\n";
        $fullMessage .= "Name: {$name}\n";
        $fullMessage .= "Email: {$email}\n";
        if ($phone !== '') {
            $fullMessage .= "Phone: {$phone}\n";
        }
        $fullMessage .= "Topic: {$topicLabel}\n";
        $fullMessage .= "Subject: {$subject}\n\n";
        $fullMessage .= $message;

        $rating = 4.0;
        $insert = $conn->prepare('INSERT INTO feedback (user_id, type, message, rating) VALUES (?, ?, ?, ?)');
        $insert->bind_param('issd', $user_id, $type, $fullMessage, $rating);

        if ($insert->execute()) {
            header('Location: contact_us.php?success=1');
            exit();
        }

        $errorMessage = 'Could not send your message. Please try again.';
    }
}

if (isset($_GET['success'])) {
    $successMessage = 'Thank you! Your message has been sent. We will get back to you within 1–2 business days.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.contact-page {
    max-width: 960px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

/* Hero */
.contact-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .contact-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .contact-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.contact-hero::before {
    content: "";
    position: absolute;
    top: -70px;
    right: -70px;
    width: 200px;
    height: 200px;
    background: rgba(34, 197, 94, 0.12);
    filter: blur(80px);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
    margin-bottom: 0.85rem;
    position: relative;
}

.contact-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.contact-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .contact-hero p { color: #94a3b8; }
.light-theme .contact-hero p { color: #64748b; }

.hero-stat {
    margin-top: 1.25rem;
    position: relative;
}

.hero-stat strong {
    font-size: 1.1rem;
    font-weight: 800;
    color: #22c55e;
}

.hero-stat span {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.7;
    margin-top: 2px;
}

/* Alerts */
.alert-box {
    border-radius: 14px;
    padding: 0.9rem 1.1rem;
    margin-bottom: 1.25rem;
    font-size: 0.88rem;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.alert-box i { flex-shrink: 0; margin-top: 2px; }

.alert-success {
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #16a34a;
}

.alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.22);
    color: #dc2626;
}

/* Layout */
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}

/* Info panel */
.info-panel {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.info-card {
    border-radius: 16px;
    padding: 1.1rem 1.15rem;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    transition: 0.2s ease;
    text-decoration: none;
    color: inherit;
}

.dark-theme .info-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .info-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

a.info-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
    transform: translateY(-2px);
}

.info-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.info-card h3 {
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #22c55e;
    margin: 0 0 4px;
}

.info-card .info-value {
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.45;
    margin: 0 0 4px;
}

.dark-theme .info-card .info-value { color: #e2e8f0; }
.light-theme .info-card .info-value { color: #0f172a; }

.info-card .info-note {
    font-size: 0.78rem;
    margin: 0;
    opacity: 0.7;
}

/* Form panel */
.form-panel {
    border-radius: 20px;
    padding: 1.5rem;
}

.dark-theme .form-panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .form-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.form-panel h2 {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 0.35rem;
}

.form-panel .form-lead {
    font-size: 0.86rem;
    margin-bottom: 1.25rem;
}

.dark-theme .form-panel .form-lead { color: #94a3b8; }
.light-theme .form-panel .form-lead { color: #64748b; }

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.dark-theme .form-group label { color: #cbd5e1; }
.light-theme .form-group label { color: #475569; }

.form-group label .req { color: #ef4444; }

.form-control-custom {
    width: 100%;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 0.9rem;
    font-family: inherit;
    border: 1px solid rgba(34, 197, 94, 0.22);
    transition: 0.2s ease;
    outline: none;
}

.dark-theme .form-control-custom {
    background: rgba(255, 255, 255, 0.04);
    color: #f1f5f9;
    border-color: rgba(255, 255, 255, 0.1);
}

.light-theme .form-control-custom {
    background: #f8fafc;
    color: #0f172a;
}

.form-control-custom:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.form-control-custom::placeholder { color: #94a3b8; }

textarea.form-control-custom {
    resize: vertical;
    min-height: 130px;
}

/* Topic pills */
.topic-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-bottom: 1rem;
}

.topic-pill {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 0.75rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.22);
    background: transparent;
    color: inherit;
}

.dark-theme .topic-pill { color: #cbd5e1; }
.light-theme .topic-pill { color: #475569; }

.topic-pill i {
    font-size: 1.1rem;
    color: #22c55e;
}

.topic-pill:hover,
.topic-pill.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.topic-pill:hover i,
.topic-pill.active i { color: white; }

.topic-pill input { display: none; }

.btn-send {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
}

.btn-send:hover { filter: brightness(1.05); }

/* Quick links */
.quick-links {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 1.75rem;
}

.quick-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 1rem 0.5rem;
    border-radius: 16px;
    text-decoration: none;
    text-align: center;
    transition: 0.2s ease;
}

.dark-theme .quick-link {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #e2e8f0;
}

.light-theme .quick-link {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #334155;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}

.quick-link:hover {
    border-color: rgba(34, 197, 94, 0.35);
    color: #22c55e;
    transform: translateY(-2px);
}

.quick-link i { font-size: 1.25rem; color: #22c55e; }
.quick-link span { font-size: 0.78rem; font-weight: 600; }

.updated-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.6;
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .contact-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
    .topic-grid { grid-template-columns: repeat(2, 1fr); }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
    .contact-hero h1 { font-size: 1.65rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="contact-page">

    <section class="contact-hero">
        <span class="hero-badge"><i class="bi bi-chat-dots"></i> Get In Touch</span>
        <h1>Contact Us</h1>
        <p>
            Have a question, suggestion, or need help? Send us a message
            and our team will respond as soon as possible.
        </p>
        <div class="hero-stat">
            <strong>1–2 business days</strong>
            <span>Average response time</span>
        </div>
    </section>

    <?php if ($successMessage !== ''): ?>
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= htmlspecialchars($successMessage) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>
        <div class="alert-box alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= htmlspecialchars($errorMessage) ?></span>
        </div>
    <?php endif; ?>

    <div class="contact-grid">

        <div class="info-panel">
            <?php foreach ($contactInfo as $info): ?>
                <?php if ($info['link']): ?>
                    <a href="<?= htmlspecialchars($info['link']) ?>" class="info-card">
                <?php else: ?>
                    <div class="info-card">
                <?php endif; ?>
                        <span class="info-icon"><i class="bi <?= htmlspecialchars($info['icon']) ?>"></i></span>
                        <div>
                            <h3><?= htmlspecialchars($info['title']) ?></h3>
                            <p class="info-value"><?= htmlspecialchars($info['value']) ?></p>
                            <p class="info-note"><?= htmlspecialchars($info['note']) ?></p>
                        </div>
                <?php if ($info['link']): ?>
                    </a>
                <?php else: ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="form-panel">
            <h2>Send Us a Message</h2>
            <p class="form-lead">Fill in the form below and we will get back to you shortly.</p>

            <form method="POST" action="contact_us.php" id="contactForm">

                <div class="form-group">
                    <label>Topic <span class="req">*</span></label>
                    <div class="topic-grid">
                        <?php $firstTopic = array_key_first($topics); ?>
                        <?php foreach ($topics as $key => $topic): ?>
                            <label class="topic-pill <?= $key === $firstTopic ? 'active' : '' ?>">
                                <input type="radio"
                                       name="topic"
                                       value="<?= htmlspecialchars($key) ?>"
                                       <?= $key === $firstTopic ? 'checked' : '' ?>>
                                <i class="bi <?= htmlspecialchars($topic['icon']) ?>"></i>
                                <?= htmlspecialchars($topic['label']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name <span class="req">*</span></label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($defaultName) ?>"
                               placeholder="Your full name"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($defaultEmail) ?>"
                               placeholder="you@example.com"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($defaultPhone) ?>"
                           placeholder="Optional contact number">
                </div>

                <div class="form-group">
                    <label for="subject">Subject <span class="req">*</span></label>
                    <input type="text"
                           id="subject"
                           name="subject"
                           class="form-control-custom"
                           placeholder="Brief summary of your enquiry"
                           required>
                </div>

                <div class="form-group">
                    <label for="message">Message <span class="req">*</span></label>
                    <textarea id="message"
                              name="message"
                              class="form-control-custom"
                              placeholder="Tell us how we can help..."
                              required></textarea>
                </div>

                <button type="submit" name="submit" class="btn-send">
                    <i class="bi bi-send"></i> Send Message
                </button>
            </form>
        </div>

    </div>

    <div class="quick-links">
        <?php foreach ($quickLinks as $link): ?>
            <a href="<?= htmlspecialchars($link['link']) ?>" class="quick-link">
                <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                <span><?= htmlspecialchars($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <p class="updated-note">We typically respond within 1–2 business days.</p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
document.querySelectorAll('.topic-pill').forEach(function (pill) {
    pill.addEventListener('click', function () {
        document.querySelectorAll('.topic-pill').forEach(function (p) {
            p.classList.remove('active');
        });
        pill.classList.add('active');
        pill.querySelector('input').checked = true;
    });
});
</script>

</body>
</html>

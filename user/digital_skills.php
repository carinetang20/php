<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$article = [
    'title'     => 'Digital Skills Workshop',
    'date'      => '08 June 2026',
    'read_mins' => 5,
    'tag'       => 'Digital Skills',
    'image'     => '../uploads/digital_literacy.jpg',
    'author'    => 'Community Connect Team',
];

$workshopStats = [
    ['value' => '94',   'label' => 'Participants',      'icon' => 'bi-people-fill'],
    ['value' => '6',    'label' => 'Industry experts',  'icon' => 'bi-person-badge'],
    ['value' => '98%',  'label' => 'Satisfaction rate', 'icon' => 'bi-star-fill'],
    ['value' => '1 day','label' => 'Hands-on session',  'icon' => 'bi-calendar-event'],
];

$quote = [
    'text'   => 'I never thought I\'d be confident using spreadsheets, but after today I feel like I can actually do this.',
    'author' => 'Workshop Participant',
];

$skills = [
    ['icon' => 'bi-file-earmark-spreadsheet', 'label' => 'Microsoft Office & Google Workspace'],
    ['icon' => 'bi-table',                    'label' => 'Spreadsheet data management'],
    ['icon' => 'bi-shield-lock',              'label' => 'Online safety & privacy basics'],
    ['icon' => 'bi-envelope',                 'label' => 'Email & professional communication'],
    ['icon' => 'bi-robot',                    'label' => 'Introduction to AI tools'],
    ['icon' => 'bi-briefcase',                'label' => 'Job-seeking online platforms'],
];

$modules = [
    ['icon' => 'bi-laptop',        'title' => 'Foundations First',    'text' => 'Beginner-friendly sessions covering device basics and navigation'],
    ['icon' => 'bi-people',        'title' => 'Expert-Led',           'text' => 'Practitioners who use these tools daily in their professions'],
    ['icon' => 'bi-hand-index',  'title' => 'Hands-On Practice',    'text' => 'Work through real tasks on your own device during the workshop'],
    ['icon' => 'bi-chat-dots',   'title' => 'Q&A Throughout',       'text' => 'Ask questions and get practical, contextualised answers'],
];

$upcomingSessions = [
    ['date' => 'August 2026',  'title' => 'Intermediate Digital Skills', 'status' => 'Priority registration open', 'seats' => '30 seats'],
    ['date' => 'October 2026', 'title' => 'Advanced Productivity Tools',  'status' => 'General registration from 1 July', 'seats' => '30 seats'],
];

$benefits = [
    'Build job-ready digital skills in a single day',
    'Learn from industry experts, not generic trainers',
    'Suitable for beginners and intermediate learners',
    'Certificate of participation provided on completion',
];

$quickLinks = [
    ['icon' => 'bi-grid',            'label' => 'Browse Services',  'link' => 'services.php'],
    ['icon' => 'bi-newspaper',       'label' => 'Community News',   'link' => 'community_news.php'],
    ['icon' => 'bi-list-check',      'label' => 'My Requests',      'link' => 'user_requests.php'],
    ['icon' => 'bi-envelope',        'label' => 'Contact Us',       'link' => 'contact_us.php'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($article['title']) ?> | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.ds-page {
    max-width: 820px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

.featured-image {
    width: 100%;
    height: 320px;
    object-fit: cover;
    border-radius: 24px;
    margin-bottom: 1.5rem;
    display: block;
}

.article-header {
    margin-bottom: 1.75rem;
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 0.85rem;
}

.meta-date {
    font-size: 0.82rem;
    font-weight: 700;
    color: #22c55e;
}

.meta-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.meta-read {
    font-size: 0.78rem;
    opacity: 0.6;
}

.article-header h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    line-height: 1.25;
    margin-bottom: 0.75rem;
}

.section-divider {
    height: 3px;
    width: 56px;
    border-radius: 999px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 1.75rem;
}

.stat-card {
    border-radius: 16px;
    padding: 1rem 0.75rem;
    text-align: center;
}

.dark-theme .stat-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.stat-card i {
    font-size: 1.2rem;
    color: #22c55e;
    margin-bottom: 6px;
    display: block;
}

.stat-card strong {
    display: block;
    font-size: 1.05rem;
    font-weight: 800;
    color: #22c55e;
    margin-bottom: 2px;
}

.stat-card span {
    font-size: 0.72rem;
    font-weight: 600;
    opacity: 0.7;
}

.article-body {
    font-size: 0.95rem;
    line-height: 1.8;
    margin-bottom: 1.75rem;
}

.dark-theme .article-body { color: rgba(255, 255, 255, 0.82); }
.light-theme .article-body { color: #334155; }

.article-body p { margin-bottom: 1.1rem; }

.article-body h2 {
    font-size: 1.15rem;
    font-weight: 700;
    margin: 1.75rem 0 0.85rem;
}

.dark-theme .article-body h2 { color: #f1f5f9; }
.light-theme .article-body h2 { color: #0f172a; }

.article-quote {
    border-left: 4px solid #22c55e;
    border-radius: 0 16px 16px 0;
    padding: 1.1rem 1.25rem;
    margin: 1.5rem 0;
    font-style: italic;
    font-size: 0.95rem;
    line-height: 1.7;
}

.dark-theme .article-quote {
    background: rgba(34, 197, 94, 0.08);
    color: rgba(255, 255, 255, 0.85);
}

.light-theme .article-quote {
    background: rgba(34, 197, 94, 0.06);
    color: #1e4034;
}

.quote-author {
    display: block;
    margin-top: 0.65rem;
    font-style: normal;
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
}

.skills-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin: 1rem 0 1.75rem;
}

.skill-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.75rem 0.9rem;
    border-radius: 12px;
    font-size: 0.84rem;
    font-weight: 500;
}

.dark-theme .skill-item {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #cbd5e1;
}

.light-theme .skill-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #475569;
}

.skill-item i { color: #22c55e; flex-shrink: 0; }

.modules-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin: 1.25rem 0 1.75rem;
}

.module-card {
    border-radius: 16px;
    padding: 1.1rem;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.dark-theme .module-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .module-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.module-card i {
    color: #22c55e;
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.module-card h3 {
    font-size: 0.88rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.module-card p {
    font-size: 0.78rem;
    line-height: 1.5;
    margin: 0;
    opacity: 0.75;
}

.sessions-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 1rem 0 1.75rem;
}

.session-card {
    border-radius: 16px;
    padding: 1.1rem 1.2rem;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.dark-theme .session-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .session-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.session-date {
    font-size: 0.75rem;
    font-weight: 700;
    color: #22c55e;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
}

.session-card h3 {
    font-size: 0.92rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.session-status {
    font-size: 0.78rem;
    opacity: 0.7;
    margin: 0;
}

.session-seats {
    font-size: 0.78rem;
    font-weight: 700;
    color: #22c55e;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.12);
    white-space: nowrap;
    align-self: center;
}

.benefits-list {
    list-style: none;
    padding: 0;
    margin: 0.75rem 0 1.75rem;
    display: grid;
    gap: 8px;
}

.benefits-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.88rem;
    padding: 0.65rem 0.85rem;
    border-radius: 12px;
}

.dark-theme .benefits-list li {
    background: rgba(255, 255, 255, 0.04);
    color: #cbd5e1;
}

.light-theme .benefits-list li {
    background: #f8fafc;
    color: #475569;
}

.benefits-list li i { color: #22c55e; flex-shrink: 0; }

.ds-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.ds-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.ds-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 420px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .ds-cta p { color: #94a3b8; }
.light-theme .ds-cta p { color: #64748b; }

.btn-ds {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 20px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
    margin: 0 5px;
}

.btn-ds:hover { color: white; filter: brightness(1.05); }

.btn-ds.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-ds.outline:hover {
    background: rgba(34, 197, 94, 0.16);
    color: #16a34a;
}

.share-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.share-label {
    font-size: 0.82rem;
    font-weight: 600;
    opacity: 0.6;
}

.share-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 10px;
    font-size: 0.78rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: 0.2s ease;
    font-family: inherit;
}

.dark-theme .share-btn {
    background: rgba(255, 255, 255, 0.07);
    color: rgba(255, 255, 255, 0.75);
}

.light-theme .share-btn {
    background: #f1f5f9;
    color: #475569;
}

.share-btn:hover { opacity: 0.85; }

.share-btn.copied {
    background: rgba(34, 197, 94, 0.15);
    color: #22c55e;
}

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

.published-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.55;
    margin-bottom: 0.5rem;
}

@media (max-width: 640px) {
    .featured-image { height: 220px; }
    .article-header h1 { font-size: 1.65rem; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .skills-grid,
    .modules-grid { grid-template-columns: 1fr; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
    .session-card { flex-direction: column; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="community_news.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="ds-page">

    <img src="<?= htmlspecialchars($article['image']) ?>"
         alt="<?= htmlspecialchars($article['title']) ?>"
         class="featured-image">

    <header class="article-header">
        <div class="article-meta">
            <span class="meta-date"><?= htmlspecialchars($article['date']) ?></span>
            <span class="meta-tag">
                <i class="bi bi-laptop"></i>
                <?= htmlspecialchars($article['tag']) ?>
            </span>
            <span class="meta-read"><?= (int) $article['read_mins'] ?> min read</span>
        </div>
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <div class="section-divider"></div>
    </header>

    <div class="stats-grid">
        <?php foreach ($workshopStats as $stat): ?>
            <div class="stat-card">
                <i class="bi <?= htmlspecialchars($stat['icon']) ?>"></i>
                <strong><?= htmlspecialchars($stat['value']) ?></strong>
                <span><?= htmlspecialchars($stat['label']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <article class="article-body">

        <p>
            Our Digital Skills Workshop brought together community members from all
            walks of life for an intensive day of hands-on learning. Led by industry
            experts, participants walked away with practical, job-ready skills they
            can apply immediately.
        </p>

        <blockquote class="article-quote">
            "<?= htmlspecialchars($quote['text']) ?>"
            <span class="quote-author">— <?= htmlspecialchars($quote['author']) ?></span>
        </blockquote>

        <h2>What Participants Learned</h2>
        <p>
            The workshop covered a broad range of digital competencies, balancing
            beginner-friendly foundations with more advanced tools for those ready
            to go further.
        </p>

        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
                <div class="skill-item">
                    <i class="bi <?= htmlspecialchars($skill['icon']) ?>"></i>
                    <?= htmlspecialchars($skill['label']) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>How the Workshop Works</h2>
        <p>
            Each session was facilitated by a practitioner working in the field — not
            a generic trainer, but someone who uses these tools daily in their profession.
            Participants could ask real questions and receive practical, contextualised answers.
        </p>

        <div class="modules-grid">
            <?php foreach ($modules as $module): ?>
                <div class="module-card">
                    <i class="bi <?= htmlspecialchars($module['icon']) ?>"></i>
                    <div>
                        <h3><?= htmlspecialchars($module['title']) ?></h3>
                        <p><?= htmlspecialchars($module['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Why Attend?</h2>
        <ul class="benefits-list">
            <?php foreach ($benefits as $benefit): ?>
                <li><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($benefit) ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>Upcoming Sessions</h2>
        <p>
            Based on the success of this workshop, we will be running two further
            sessions in August and October 2026. Seats are limited to ensure every
            participant receives individual attention.
        </p>

        <div class="sessions-list">
            <?php foreach ($upcomingSessions as $session): ?>
                <div class="session-card">
                    <div>
                        <div class="session-date"><?= htmlspecialchars($session['date']) ?></div>
                        <h3><?= htmlspecialchars($session['title']) ?></h3>
                        <p class="session-status"><?= htmlspecialchars($session['status']) ?></p>
                    </div>
                    <span class="session-seats"><?= htmlspecialchars($session['seats']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <p>
            Priority registration is open to those who attended the June event.
            General registration opens on 1 July 2026.
        </p>

    </article>

    <section class="ds-cta">
        <h2>Register for the Next Session</h2>
        <p>Seats are limited — browse available programmes and secure your spot today.</p>
        <a href="services.php" class="btn-ds">
            <i class="bi bi-calendar-plus"></i> Browse Programmes
        </a>
        <a href="user_requests.php" class="btn-ds outline">
            <i class="bi bi-list-check"></i> My Requests
        </a>
    </section>

    <div class="share-row">
        <span class="share-label">Share this story:</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u="
           class="share-btn"
           target="_blank"
           rel="noopener noreferrer"
           id="shareFacebook">
            <i class="bi bi-facebook"></i> Facebook
        </a>
        <a href="https://twitter.com/intent/tweet?text="
           class="share-btn"
           target="_blank"
           rel="noopener noreferrer"
           id="shareTwitter">
            <i class="bi bi-twitter-x"></i> X
        </a>
        <button type="button" class="share-btn" id="copyLinkBtn">
            <i class="bi bi-link-45deg"></i> Copy Link
        </button>
    </div>

    <div class="quick-links">
        <?php foreach ($quickLinks as $link): ?>
            <a href="<?= htmlspecialchars($link['link']) ?>" class="quick-link">
                <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                <span><?= htmlspecialchars($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <p class="published-note">
        Published <?= htmlspecialchars($article['date']) ?> · <?= htmlspecialchars($article['author']) ?>
    </p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const pageUrl = encodeURIComponent(window.location.href);
    const pageTitle = encodeURIComponent(document.title);

    document.getElementById('shareFacebook').href += pageUrl;
    document.getElementById('shareTwitter').href += pageTitle + '&url=' + pageUrl;

    const copyBtn = document.getElementById('copyLinkBtn');

    copyBtn.addEventListener('click', function () {
        navigator.clipboard.writeText(window.location.href).then(function () {
            copyBtn.innerHTML = '<i class="bi bi-check-lg"></i> Copied!';
            copyBtn.classList.add('copied');
            setTimeout(function () {
                copyBtn.innerHTML = '<i class="bi bi-link-45deg"></i> Copy Link';
                copyBtn.classList.remove('copied');
            }, 2000);
        });
    });
})();
</script>

</body>
</html>

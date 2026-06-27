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
    'title'     => 'Community Fundraising Success',
    'date'      => '02 June 2026',
    'read_mins' => 3,
    'tag'       => 'Fundraising',
    'image'     => '../uploads/communitypic.png',
    'author'    => 'Community Connect Team',
];

$campaignStats = [
    ['value' => 'RM85,000', 'label' => 'Total raised',     'icon' => 'bi-cash-stack'],
    ['value' => '420+',     'label' => 'Donors',           'icon' => 'bi-people-fill'],
    ['value' => '12',       'label' => 'Projects funded',  'icon' => 'bi-heart-fill'],
    ['value' => '121%',     'label' => 'Of target reached', 'icon' => 'bi-graph-up-arrow'],
];

$targetAmount = 70000;
$raisedAmount = 85000;
$progressPct  = min(100, round(($raisedAmount / $targetAmount) * 100));

$sections = [
    [
        'heading' => null,
        'paragraphs' => [
            'Thanks to the incredible generosity of our supporters, the recent Community Connect fundraising campaign exceeded its original target and achieved remarkable results for local initiatives.',
            'Over six weeks, residents, volunteers, businesses, and community leaders joined forces to raise funds that will directly support educational programmes, emergency relief assistance, and community development projects.',
        ],
    ],
];

$quote = [
    'text'   => 'Every donation represented hope, compassion, and belief in a stronger community. Together, we\'ve proven that small contributions can create a huge impact.',
    'author' => 'Community Connect Team',
];

$highlights = [
    ['icon' => 'bi-shop',        'title' => 'Charity Drives',        'text' => 'Neighbourhood collection points across Penang'],
    ['icon' => 'bi-calendar-event','title' => 'Community Events',   'text' => 'Fundraising fairs and volunteer-led activities'],
    ['icon' => 'bi-globe',       'title' => 'Online Campaigns',      'text' => 'Digital donation drives shared nationwide'],
    ['icon' => 'bi-building',    'title' => 'Corporate Partners',    'text' => 'Local businesses matched employee contributions'],
];

$fundAllocation = [
    ['label' => 'Education & Workshops',  'pct' => 35, 'amount' => 'RM29,750', 'icon' => 'bi-book'],
    ['label' => 'Food Assistance',        'pct' => 28, 'amount' => 'RM23,800', 'icon' => 'bi-basket'],
    ['label' => 'Environmental Projects', 'pct' => 20, 'amount' => 'RM17,000', 'icon' => 'bi-tree'],
    ['label' => 'Emergency Relief',       'pct' => 17, 'amount' => 'RM14,450', 'icon' => 'bi-heart-pulse'],
];

$timeline = [
    ['date' => 'Week 1', 'event' => 'Campaign launch and online portal opened'],
    ['date' => 'Week 2', 'event' => 'First charity drive — RM18,000 raised in 48 hours'],
    ['date' => 'Week 4', 'event' => 'Target of RM70,000 reached ahead of schedule'],
    ['date' => 'Week 6', 'event' => 'Campaign closes at RM85,000 — 121% of goal'],
];

$futurePlans = [
    'Youth development and mentorship programmes',
    'Digital literacy workshops for seniors',
    'Environmental sustainability initiatives',
    'Healthcare support for underserved families',
];

$quickLinks = [
    ['icon' => 'bi-cash-coin',       'label' => 'Donate Now',      'link' => 'donate.php'],
    ['icon' => 'bi-newspaper',       'label' => 'Community News',  'link' => 'community_news.php'],
    ['icon' => 'bi-grid',            'label' => 'Our Services',    'link' => 'services.php'],
    ['icon' => 'bi-envelope',        'label' => 'Contact Us',      'link' => 'contact_us.php'],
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

.fr-page {
    max-width: 820px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

/* Hero image */
.featured-image {
    width: 100%;
    height: 320px;
    object-fit: cover;
    border-radius: 24px;
    margin-bottom: 1.5rem;
    display: block;
}

/* Article header */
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

/* Stats grid */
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

/* Progress */
.progress-panel {
    border-radius: 20px;
    padding: 1.35rem 1.5rem;
    margin-bottom: 1.75rem;
}

.dark-theme .progress-panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .progress-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.progress-head {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 0.65rem;
    flex-wrap: wrap;
    gap: 8px;
}

.progress-head h2 {
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
}

.progress-amounts {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
}

.progress-bar-wrap {
    height: 10px;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.dark-theme .progress-bar-wrap { background: rgba(255, 255, 255, 0.08); }
.light-theme .progress-bar-wrap { background: #e2e8f0; }

.progress-bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    transition: width 0.6s ease;
}

.progress-note {
    font-size: 0.78rem;
    opacity: 0.65;
    margin: 0;
}

/* Body */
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

/* Quote */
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

/* Highlights grid */
.highlights-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin: 1.25rem 0 1.75rem;
}

.highlight-card {
    border-radius: 16px;
    padding: 1.1rem;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.dark-theme .highlight-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .highlight-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.highlight-card i {
    color: #22c55e;
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.highlight-card h3 {
    font-size: 0.88rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.highlight-card p {
    font-size: 0.78rem;
    line-height: 1.5;
    margin: 0;
    opacity: 0.75;
}

/* Fund allocation */
.allocation-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 1rem 0 1.75rem;
}

.allocation-item {
    border-radius: 14px;
    padding: 1rem 1.1rem;
}

.dark-theme .allocation-item {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .allocation-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.alloc-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
    gap: 10px;
}

.alloc-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.86rem;
    font-weight: 600;
}

.alloc-label i { color: #22c55e; }

.alloc-amount {
    font-size: 0.82rem;
    font-weight: 700;
    color: #22c55e;
    flex-shrink: 0;
}

.alloc-bar-wrap {
    height: 6px;
    border-radius: 999px;
    overflow: hidden;
}

.dark-theme .alloc-bar-wrap { background: rgba(255, 255, 255, 0.08); }
.light-theme .alloc-bar-wrap { background: #e2e8f0; }

.alloc-bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
}

/* Timeline */
.timeline {
    margin: 1rem 0 1.75rem;
    padding-left: 1.25rem;
    border-left: 2px solid rgba(34, 197, 94, 0.3);
}

.timeline-item {
    position: relative;
    padding: 0 0 1.25rem 1rem;
}

.timeline-item:last-child { padding-bottom: 0; }

.timeline-item::before {
    content: "";
    position: absolute;
    left: -1.35rem;
    top: 4px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #22c55e;
    border: 2px solid;
}

.dark-theme .timeline-item::before { border-color: #0f172a; }
.light-theme .timeline-item::before { border-color: #ffffff; }

.timeline-date {
    font-size: 0.75rem;
    font-weight: 700;
    color: #22c55e;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 3px;
}

.timeline-event {
    font-size: 0.88rem;
    line-height: 1.55;
}

.dark-theme .timeline-event { color: #94a3b8; }
.light-theme .timeline-event { color: #64748b; }

/* Future plans */
.plans-list {
    list-style: none;
    padding: 0;
    margin: 0.75rem 0 1.75rem;
    display: grid;
    gap: 8px;
}

.plans-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.88rem;
    padding: 0.65rem 0.85rem;
    border-radius: 12px;
}

.dark-theme .plans-list li {
    background: rgba(255, 255, 255, 0.04);
    color: #cbd5e1;
}

.light-theme .plans-list li {
    background: #f8fafc;
    color: #475569;
}

.plans-list li i { color: #22c55e; flex-shrink: 0; }

/* CTA */
.fr-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.fr-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.fr-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 420px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .fr-cta p { color: #94a3b8; }
.light-theme .fr-cta p { color: #64748b; }

.btn-fr {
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

.btn-fr:hover { color: white; filter: brightness(1.05); }

.btn-fr.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-fr.outline:hover {
    background: rgba(34, 197, 94, 0.16);
    color: #16a34a;
}

/* Share */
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
    .highlights-grid { grid-template-columns: 1fr; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="community_news.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="fr-page">

    <img src="<?= htmlspecialchars($article['image']) ?>"
         alt="<?= htmlspecialchars($article['title']) ?>"
         class="featured-image">

    <header class="article-header">
        <div class="article-meta">
            <span class="meta-date"><?= htmlspecialchars($article['date']) ?></span>
            <span class="meta-tag">
                <i class="bi bi-heart-fill"></i>
                <?= htmlspecialchars($article['tag']) ?>
            </span>
            <span class="meta-read"><?= (int) $article['read_mins'] ?> min read</span>
        </div>
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <div class="section-divider"></div>
    </header>

    <div class="stats-grid">
        <?php foreach ($campaignStats as $stat): ?>
            <div class="stat-card">
                <i class="bi <?= htmlspecialchars($stat['icon']) ?>"></i>
                <strong><?= htmlspecialchars($stat['value']) ?></strong>
                <span><?= htmlspecialchars($stat['label']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="progress-panel">
        <div class="progress-head">
            <h2>Campaign Progress</h2>
            <span class="progress-amounts">RM<?= number_format($raisedAmount) ?> of RM<?= number_format($targetAmount) ?> goal</span>
        </div>
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" style="width: <?= (int) $progressPct ?>%;"></div>
        </div>
        <p class="progress-note">Target exceeded by 21% — thank you to every contributor who made this possible.</p>
    </div>

    <article class="article-body">

        <?php foreach ($sections as $section): ?>
            <?php foreach ($section['paragraphs'] as $para): ?>
                <p><?= htmlspecialchars($para) ?></p>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <blockquote class="article-quote">
            "<?= htmlspecialchars($quote['text']) ?>"
            <span class="quote-author">— <?= htmlspecialchars($quote['author']) ?></span>
        </blockquote>

        <h2>Campaign Highlights</h2>
        <p>
            The fundraising effort featured charity drives, community events,
            online donation campaigns, and corporate sponsorship partnerships.
            Participation exceeded expectations and demonstrated the strength
            of community collaboration.
        </p>

        <div class="highlights-grid">
            <?php foreach ($highlights as $item): ?>
                <div class="highlight-card">
                    <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                    <div>
                        <h3><?= htmlspecialchars($item['title']) ?></h3>
                        <p><?= htmlspecialchars($item['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>How the Funds Will Be Used</h2>
        <p>
            Funds raised through the campaign will be allocated to several
            important initiatives. A portion will also be invested in expanding
            community outreach programmes so more individuals can access
            resources and opportunities.
        </p>

        <div class="allocation-list">
            <?php foreach ($fundAllocation as $alloc): ?>
                <div class="allocation-item">
                    <div class="alloc-head">
                        <span class="alloc-label">
                            <i class="bi <?= htmlspecialchars($alloc['icon']) ?>"></i>
                            <?= htmlspecialchars($alloc['label']) ?>
                        </span>
                        <span class="alloc-amount"><?= htmlspecialchars($alloc['amount']) ?></span>
                    </div>
                    <div class="alloc-bar-wrap">
                        <div class="alloc-bar-fill" style="width: <?= (int) $alloc['pct'] ?>%;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Campaign Timeline</h2>
        <div class="timeline">
            <?php foreach ($timeline as $item): ?>
                <div class="timeline-item">
                    <div class="timeline-date"><?= htmlspecialchars($item['date']) ?></div>
                    <div class="timeline-event"><?= htmlspecialchars($item['event']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Community Impact</h2>
        <p>
            The campaign has already enabled multiple projects to move forward
            earlier than planned. Local organisations have reported increased
            engagement, while families benefiting from assistance programmes
            have expressed appreciation for the support received.
        </p>
        <p>
            Beyond the financial success, the campaign strengthened relationships
            between residents, volunteers, and partner organisations — creating
            a foundation for future community-driven initiatives.
        </p>

        <h2>Looking Ahead</h2>
        <p>
            Following this success, Community Connect plans to launch additional
            fundraising campaigns focused on:
        </p>
        <ul class="plans-list">
            <?php foreach ($futurePlans as $plan): ?>
                <li><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($plan) ?></li>
            <?php endforeach; ?>
        </ul>

    </article>

    <section class="fr-cta">
        <h2>Continue Making a Difference</h2>
        <p>Your support helps us expand programmes and create meaningful impact throughout the community.</p>
        <a href="donate.php" class="btn-fr">
            <i class="bi bi-cash-coin"></i> Donate Now
        </a>
        <a href="services.php" class="btn-fr outline">
            <i class="bi bi-hand-index"></i> Join a Programme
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

    document.getElementById('shareFacebook').href +=
        pageUrl;

    document.getElementById('shareTwitter').href +=
        pageTitle + '&url=' + pageUrl;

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

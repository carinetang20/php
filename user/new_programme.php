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
    'title'     => 'New Volunteer Programme Launched',
    'date'      => '12 June 2026',
    'read_mins' => 4,
    'tag'       => 'Volunteering',
    'image'     => '../uploads/soup_kitchen.jpg',
    'author'    => 'Community Connect Team',
];

$programmeStats = [
    ['value' => '1,200+', 'label' => 'Volunteer hours',  'icon' => 'bi-clock-history'],
    ['value' => '80+',    'label' => 'Families supported', 'icon' => 'bi-house-heart'],
    ['value' => '2 hrs',  'label' => 'Minimum per week',   'icon' => 'bi-calendar-check'],
    ['value' => '16+',    'label' => 'Age to participate', 'icon' => 'bi-person-check'],
];

$quote = [
    'text'   => 'Every volunteer brings us one step closer to a community where no family is left behind.',
    'author' => 'Programme Director',
];

$features = [
    ['icon' => 'bi-calendar-check', 'title' => 'Flexible Hours',    'text' => 'Contribute as little as 2 hours per week on your schedule'],
    ['icon' => 'bi-geo-alt',        'title' => 'Community-Based',   'text' => 'Roles placed near your neighbourhood for easy access'],
    ['icon' => 'bi-award',          'title' => 'Certified',         'text' => 'Receive a certificate upon completing your placement'],
    ['icon' => 'bi-mortarboard',    'title' => 'Full Orientation',  'text' => 'No prior experience needed — training provided upfront'],
];

$roles = [
    ['icon' => 'bi-book',           'label' => 'Tutoring & Mentoring',     'text' => 'Support children and youth with homework and learning'],
    ['icon' => 'bi-person-hearts',  'label' => 'Elderly Assistance',       'text' => 'Help seniors with errands, companionship, and daily tasks'],
    ['icon' => 'bi-compass',        'label' => 'Resource Navigation',      'text' => 'Guide families to community services and support programmes'],
    ['icon' => 'bi-basket',         'label' => 'Food & Supply Distribution','text' => 'Pack and deliver essentials to households in need'],
];

$joinSteps = [
    ['step' => '1', 'title' => 'Browse Services',   'text' => 'Explore available volunteer programmes on the Services page'],
    ['step' => '2', 'title' => 'Submit Application', 'text' => 'Fill in the join form — registration takes under 5 minutes'],
    ['step' => '3', 'title' => 'Admin Review',       'text' => 'Your request is reviewed and you receive a notification update'],
    ['step' => '4', 'title' => 'Start Volunteering', 'text' => 'Coordinators contact you within 48 hours to confirm placement'],
];

$eligibility = [
    'Open to all community members aged 16 and above',
    'Students, professionals, and retirees all welcome',
    'No prior volunteering experience required',
    'Must complete orientation before first activity',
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

.np-page {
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

.features-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin: 1.25rem 0 1.75rem;
}

.feature-card {
    border-radius: 16px;
    padding: 1.1rem;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.dark-theme .feature-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .feature-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.feature-card i {
    color: #22c55e;
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.feature-card h3 {
    font-size: 0.88rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.feature-card p {
    font-size: 0.78rem;
    line-height: 1.5;
    margin: 0;
    opacity: 0.75;
}

.roles-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin: 1rem 0 1.75rem;
}

.role-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 0.9rem 1rem;
    border-radius: 14px;
}

.dark-theme .role-item {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .role-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.role-item i {
    color: #22c55e;
    font-size: 1.15rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.role-item strong {
    display: block;
    font-size: 0.88rem;
    font-weight: 700;
    margin-bottom: 3px;
}

.role-item span {
    font-size: 0.82rem;
    line-height: 1.5;
    opacity: 0.75;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin: 1rem 0 1.75rem;
}

.step-card {
    border-radius: 16px;
    padding: 1.1rem;
    position: relative;
}

.dark-theme .step-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .step-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.step-num {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.78rem;
    font-weight: 800;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    margin-bottom: 8px;
}

.step-card h3 {
    font-size: 0.88rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.step-card p {
    font-size: 0.78rem;
    line-height: 1.5;
    margin: 0;
    opacity: 0.75;
}

.eligibility-list {
    list-style: none;
    padding: 0;
    margin: 0.75rem 0 1.75rem;
    display: grid;
    gap: 8px;
}

.eligibility-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.88rem;
    padding: 0.65rem 0.85rem;
    border-radius: 12px;
}

.dark-theme .eligibility-list li {
    background: rgba(255, 255, 255, 0.04);
    color: #cbd5e1;
}

.light-theme .eligibility-list li {
    background: #f8fafc;
    color: #475569;
}

.eligibility-list li i { color: #22c55e; flex-shrink: 0; }

.np-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.np-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.np-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 420px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .np-cta p { color: #94a3b8; }
.light-theme .np-cta p { color: #64748b; }

.btn-np {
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

.btn-np:hover { color: white; filter: brightness(1.05); }

.btn-np.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-np.outline:hover {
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
    .features-grid,
    .steps-grid { grid-template-columns: 1fr; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="community_news.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="np-page">

    <img src="<?= htmlspecialchars($article['image']) ?>"
         alt="<?= htmlspecialchars($article['title']) ?>"
         class="featured-image">

    <header class="article-header">
        <div class="article-meta">
            <span class="meta-date"><?= htmlspecialchars($article['date']) ?></span>
            <span class="meta-tag">
                <i class="bi bi-people-fill"></i>
                <?= htmlspecialchars($article['tag']) ?>
            </span>
            <span class="meta-read"><?= (int) $article['read_mins'] ?> min read</span>
        </div>
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <div class="section-divider"></div>
    </header>

    <div class="stats-grid">
        <?php foreach ($programmeStats as $stat): ?>
            <div class="stat-card">
                <i class="bi <?= htmlspecialchars($stat['icon']) ?>"></i>
                <strong><?= htmlspecialchars($stat['value']) ?></strong>
                <span><?= htmlspecialchars($stat['label']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <article class="article-body">

        <p>
            We are thrilled to announce the launch of our newest volunteer programme,
            designed to connect dedicated individuals with local families who need
            support most. This initiative reflects our ongoing commitment to
            strengthening community bonds and uplifting those around us.
        </p>

        <blockquote class="article-quote">
            "<?= htmlspecialchars($quote['text']) ?>"
            <span class="quote-author">— <?= htmlspecialchars($quote['author']) ?></span>
        </blockquote>

        <h2>What the Programme Offers</h2>
        <p>
            The programme is structured to match volunteers with tasks that suit
            their skills and availability — from tutoring children and assisting
            elderly residents to helping families navigate community resources.
            No prior experience is required; all volunteers receive a full
            orientation before joining any activity.
        </p>

        <div class="features-grid">
            <?php foreach ($features as $feature): ?>
                <div class="feature-card">
                    <i class="bi <?= htmlspecialchars($feature['icon']) ?>"></i>
                    <div>
                        <h3><?= htmlspecialchars($feature['title']) ?></h3>
                        <p><?= htmlspecialchars($feature['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Volunteer Roles Available</h2>
        <p>
            Choose a role that matches your interests and schedule. Coordinators
            will help place you in the best fit after your application is approved.
        </p>

        <div class="roles-list">
            <?php foreach ($roles as $role): ?>
                <div class="role-item">
                    <i class="bi <?= htmlspecialchars($role['icon']) ?>"></i>
                    <div>
                        <strong><?= htmlspecialchars($role['label']) ?></strong>
                        <span><?= htmlspecialchars($role['text']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>How to Join</h2>
        <div class="steps-grid">
            <?php foreach ($joinSteps as $step): ?>
                <div class="step-card">
                    <div class="step-num"><?= htmlspecialchars($step['step']) ?></div>
                    <h3><?= htmlspecialchars($step['title']) ?></h3>
                    <p><?= htmlspecialchars($step['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Who Can Join?</h2>
        <p>
            The programme is open to all community members aged 16 and above.
            Whether you are a student looking for meaningful experience, a working
            professional who wants to give back on weekends, or a retiree with
            skills to share — there is a role for you.
        </p>

        <ul class="eligibility-list">
            <?php foreach ($eligibility as $item): ?>
                <li><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>Our Impact So Far</h2>
        <p>
            Since piloting this initiative in early 2026, our volunteers have
            contributed over 1,200 hours of service and supported more than 80
            local families. The response from both volunteers and recipients has
            been overwhelmingly positive, and we are now scaling the programme
            to reach even more households across the region.
        </p>

    </article>

    <section class="np-cta">
        <h2>Ready to Make a Difference?</h2>
        <p>Join hundreds of volunteers already changing lives in our community.</p>
        <a href="services.php" class="btn-np">
            <i class="bi bi-hand-index"></i> Join a Programme
        </a>
        <a href="user_requests.php" class="btn-np outline">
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

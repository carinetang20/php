<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$totalServices = (int) ($conn->query("SELECT COUNT(*) FROM services")->fetch_row()[0] ?? 0);
$totalApproved = (int) ($conn->query("SELECT COUNT(*) FROM requests WHERE status='approved'")->fetch_row()[0] ?? 0);

$featured = [
    'title'   => 'Over 500 Volunteers Joined Community Clean-Up Campaign',
    'excerpt' => 'Community Connect organised one of the largest environmental campaigns this year. Volunteers across multiple locations helped create cleaner, healthier public spaces for everyone.',
    'date'    => '15 June 2026',
    'image'   => '../uploads/beachcleanup.jpg',
    'tag'     => 'Featured',
    'link'    => 'services.php',
];

$articles = [
    [
        'title'    => 'New Volunteer Programme Launched',
        'excerpt'  => 'Join our latest programme focused on supporting local families and improving community welfare across the region.',
        'date'     => '12 June 2026',
        'image'    => '../uploads/soup_kitchen.jpg',
        'category' => 'programmes',
        'tag'      => 'Volunteering',
        'link'     => 'new_programme.php',
        'read_mins'=> 4,
    ],
    [
        'title'    => 'Digital Skills Workshop',
        'excerpt'  => 'Participants gained practical digital skills through hands-on workshops conducted by industry experts and mentors.',
        'date'     => '08 June 2026',
        'image'    => '../uploads/digital_literacy.jpg',
        'category' => 'workshops',
        'tag'      => 'Digital Skills',
        'link'     => 'digital_skills.php',
        'read_mins'=> 5,
    ],
    [
        'title'    => 'Community Fundraising Success',
        'excerpt'  => 'Thanks to generous contributors, our recent fundraising campaign exceeded its target goal ahead of schedule.',
        'date'     => '02 June 2026',
        'image'    => '../uploads/communitypic.png',
        'category' => 'achievements',
        'tag'      => 'Fundraising',
        'link'     => 'fundraising.php',
        'read_mins'=> 3,
    ],
    [
        'title'    => 'Tree Planting Day 2026',
        'excerpt'  => 'Over 200 saplings were planted in local parks as part of our green initiative to build a more sustainable future.',
        'date'     => '28 May 2026',
        'image'    => '../uploads/treeplanting.jpg',
        'category' => 'environment',
        'tag'      => 'Environment',
        'link'     => 'services.php',
        'read_mins'=> 3,
    ],
    [
        'title'    => 'Food Bank Distribution Drive',
        'excerpt'  => 'Volunteers packed and delivered essential groceries to families in need across three community districts.',
        'date'     => '20 May 2026',
        'image'    => '../uploads/food_bank.jpg',
        'category' => 'programmes',
        'tag'      => 'Community Aid',
        'link'     => 'services.php',
        'read_mins'=> 4,
    ],
    [
        'title'    => 'First Aid Training Session',
        'excerpt'  => 'Community members learned life-saving skills in a certified first aid workshop held at the local community centre.',
        'date'     => '14 May 2026',
        'image'    => '../uploads/first_aid.jpg',
        'category' => 'workshops',
        'tag'      => 'Training',
        'link'     => 'services.php',
        'read_mins'=> 5,
    ],
];

$categories = [
    'all'         => 'All News',
    'programmes'  => 'Programmes',
    'workshops'   => 'Workshops',
    'achievements'=> 'Achievements',
    'environment' => 'Environment',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community News | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.news-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 52px 1.25rem 0;
}

/* Hero */
.news-hero {
    border-radius: 24px;
    padding: 2.5rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .news-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .news-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.news-hero::before {
    content: "";
    position: absolute;
    top: -80px;
    right: -80px;
    width: 220px;
    height: 220px;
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
    margin-bottom: 1rem;
}

.news-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.2rem;
    margin-bottom: 0.75rem;
    position: relative;
}

.news-hero p {
    max-width: 580px;
    margin: 0 auto;
    font-size: 0.95rem;
    line-height: 1.65;
    position: relative;
}

.dark-theme .news-hero p { color: #94a3b8; }
.light-theme .news-hero p { color: #64748b; }

/* Stats */
.news-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
    margin-top: 1.5rem;
    position: relative;
}

.news-stat {
    text-align: center;
}

.news-stat strong {
    display: block;
    font-size: 1.5rem;
    font-weight: 800;
    color: #22c55e;
    line-height: 1;
}

.news-stat span {
    font-size: 0.78rem;
    font-weight: 600;
    opacity: 0.7;
}

/* Featured */
.featured-story {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 2rem;
    text-decoration: none;
    color: inherit;
    transition: 0.25s ease;
}

.dark-theme .featured-story {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .featured-story {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.featured-story:hover {
    transform: translateY(-4px);
    border-color: rgba(34, 197, 94, 0.35);
    color: inherit;
}

.featured-image {
    min-height: 280px;
    position: relative;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.featured-tag {
    position: absolute;
    top: 16px;
    left: 16px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

.featured-body {
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.featured-date {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
    margin-bottom: 0.65rem;
}

.featured-body h2 {
    font-size: 1.35rem;
    font-weight: 800;
    line-height: 1.35;
    margin-bottom: 0.75rem;
}

.featured-body p {
    font-size: 0.92rem;
    line-height: 1.65;
    margin-bottom: 1.25rem;
}

.dark-theme .featured-body p { color: #94a3b8; }
.light-theme .featured-body p { color: #64748b; }

.read-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #22c55e;
}

/* Filters */
.filter-bar {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.filter-btn {
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    border: 1px solid rgba(34, 197, 94, 0.25);
    background: transparent;
    color: inherit;
    cursor: pointer;
    transition: 0.2s ease;
}

.dark-theme .filter-btn { color: #cbd5e1; }
.light-theme .filter-btn { color: #475569; }

.filter-btn:hover,
.filter-btn.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.section-label {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #22c55e;
    margin-bottom: 0.75rem;
}

/* News grid */
.news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 2.5rem;
}

.news-card {
    border-radius: 18px;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    transition: 0.25s ease;
    display: flex;
    flex-direction: column;
}

.dark-theme .news-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .news-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.news-card:hover {
    transform: translateY(-5px);
    border-color: rgba(34, 197, 94, 0.35);
    color: inherit;
}

.news-card.hidden { display: none; }

.news-image {
    height: 170px;
    overflow: hidden;
    position: relative;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.35s ease;
}

.news-card:hover .news-image img { transform: scale(1.05); }

.news-tag {
    position: absolute;
    bottom: 10px;
    left: 10px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 600;
    background: rgba(15, 23, 42, 0.75);
    color: white;
    backdrop-filter: blur(4px);
}

.news-body {
    padding: 1.15rem 1.2rem 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    font-size: 0.78rem;
}

.news-date { font-weight: 600; color: #22c55e; }

.news-read {
    opacity: 0.6;
    font-weight: 500;
}

.news-title {
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.35;
    margin-bottom: 8px;
}

.news-excerpt {
    font-size: 0.84rem;
    line-height: 1.55;
    margin-bottom: 1rem;
    flex: 1;
}

.dark-theme .news-excerpt { color: #94a3b8; }
.light-theme .news-excerpt { color: #64748b; }

.news-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
}

/* Empty filter */
.no-results {
    display: none;
    text-align: center;
    padding: 3rem 1.5rem;
    border-radius: 18px;
    margin-bottom: 2rem;
}

.no-results.show { display: block; }

.dark-theme .no-results {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .no-results {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.no-results i {
    font-size: 2rem;
    color: #22c55e;
    margin-bottom: 12px;
    display: block;
}

/* CTA */
.news-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 2rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.news-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.news-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 440px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .news-cta p { color: #94a3b8; }
.light-theme .news-cta p { color: #64748b; }

.btn-news {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
}

.btn-news:hover { color: white; filter: brightness(1.05); }

.updated-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.6;
    margin-bottom: 1rem;
}

@media (max-width: 992px) {
    .featured-story { grid-template-columns: 1fr; }
    .featured-image { min-height: 220px; }
    .news-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 576px) {
    .news-hero h1 { font-size: 1.75rem; }
    .news-grid { grid-template-columns: 1fr; }
    .news-stats { gap: 1.25rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="news-page">

    <section class="news-hero">
        <span class="hero-badge"><i class="bi bi-newspaper"></i> Community Updates</span>
        <h1>Community News</h1>
        <p>
            Stay informed with the latest announcements, volunteer activities,
            achievements, and important updates from Community Connect.
        </p>
        <div class="news-stats">
            <div class="news-stat">
                <strong><?= count($articles) + 1 ?></strong>
                <span>Published Stories</span>
            </div>
            <div class="news-stat">
                <strong><?= number_format($totalServices) ?></strong>
                <span>Active Programmes</span>
            </div>
            <div class="news-stat">
                <strong><?= number_format($totalApproved) ?></strong>
                <span>Volunteers Approved</span>
            </div>
        </div>
    </section>

    <a href="<?= htmlspecialchars($featured['link']) ?>" class="featured-story">
        <div class="featured-image">
            <img src="<?= htmlspecialchars($featured['image']) ?>" alt="">
            <span class="featured-tag"><?= htmlspecialchars($featured['tag']) ?></span>
        </div>
        <div class="featured-body">
            <div class="featured-date"><i class="bi bi-calendar-event me-1"></i><?= htmlspecialchars($featured['date']) ?></div>
            <h2><?= htmlspecialchars($featured['title']) ?></h2>
            <p><?= htmlspecialchars($featured['excerpt']) ?></p>
            <span class="read-link">Read full story <i class="bi bi-arrow-right"></i></span>
        </div>
    </a>

    <div class="section-label">Latest articles</div>

    <div class="filter-bar" id="filterBar">
        <?php foreach ($categories as $key => $label): ?>
            <button type="button"
                    class="filter-btn <?= $key === 'all' ? 'active' : '' ?>"
                    data-filter="<?= htmlspecialchars($key) ?>">
                <?= htmlspecialchars($label) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="news-grid" id="newsGrid">
        <?php foreach ($articles as $article): ?>
            <a href="<?= htmlspecialchars($article['link']) ?>"
               class="news-card"
               data-category="<?= htmlspecialchars($article['category']) ?>">

                <div class="news-image">
                    <img src="<?= htmlspecialchars($article['image']) ?>" alt="">
                    <span class="news-tag"><?= htmlspecialchars($article['tag']) ?></span>
                </div>

                <div class="news-body">
                    <div class="news-meta">
                        <span class="news-date"><?= htmlspecialchars($article['date']) ?></span>
                        <span class="news-read"><?= (int) $article['read_mins'] ?> min read</span>
                    </div>
                    <div class="news-title"><?= htmlspecialchars($article['title']) ?></div>
                    <p class="news-excerpt"><?= htmlspecialchars($article['excerpt']) ?></p>
                    <div class="news-footer">
                        Read more <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="no-results" id="noResults">
        <i class="bi bi-search"></i>
        <h4>No articles in this category</h4>
        <p>Try selecting a different filter above.</p>
    </div>

    <section class="news-cta">
        <h2>Want to get involved?</h2>
        <p>Browse active programmes and apply to volunteer — your community is waiting for you.</p>
        <a href="services.php" class="btn-news">
            <i class="bi bi-grid"></i> Browse Services
        </a>
    </section>

    <p class="updated-note">Last updated: <?= date('d F Y') ?></p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.news-card');
    const noResults = document.getElementById('noResults');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = btn.dataset.filter;

            buttons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            let visible = 0;

            cards.forEach(function (card) {
                const match = filter === 'all' || card.dataset.category === filter;
                card.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            noResults.classList.toggle('show', visible === 0);
        });
    });
})();
</script>

</body>
</html>

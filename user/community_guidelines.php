<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$guidelines = [
    [
        'category' => 'conduct',
        'icon'     => 'bi-people',
        'num'      => 1,
        'title'    => 'Be Respectful',
        'points'   => [
            'Treat all community members with courtesy and respect.',
            'Avoid harassment, bullying, discrimination, or offensive language.',
            'Respect different opinions, backgrounds, and lived experiences.',
        ],
    ],
    [
        'category' => 'integrity',
        'icon'     => 'bi-check-circle',
        'num'      => 2,
        'title'    => 'Provide Accurate Information',
        'points'   => [
            'Submit truthful information when applying for services or offering help.',
            'Do not impersonate other individuals or organisations.',
            'Keep your contact details and profile information up to date.',
        ],
    ],
    [
        'category' => 'integrity',
        'icon'     => 'bi-shield-check',
        'num'      => 3,
        'title'    => 'Use Services Responsibly',
        'points'   => [
            'Apply for services only when you genuinely intend to participate.',
            'Do not submit duplicate, misleading, or fraudulent requests.',
            'Follow instructions provided by service organisers and administrators.',
        ],
    ],
    [
        'category' => 'privacy',
        'icon'     => 'bi-lock',
        'num'      => 4,
        'title'    => 'Protect Privacy',
        'points'   => [
            'Do not share sensitive personal information publicly on the platform.',
            'Respect the privacy of other users and their personal data.',
            'Do not collect, store, or misuse another user\'s information.',
        ],
    ],
    [
        'category' => 'content',
        'icon'     => 'bi-exclamation-triangle',
        'num'      => 5,
        'title'    => 'Appropriate Content',
        'points'   => [
            'No offensive, abusive, or discriminatory content.',
            'No false, misleading, or deliberately harmful information.',
            'No spam, unsolicited advertising, or promotional material.',
            'No illegal content or copyright-infringing material.',
        ],
    ],
    [
        'category' => 'conduct',
        'icon'     => 'bi-chat-left-text',
        'num'      => 6,
        'title'    => 'Feedback and Reviews',
        'points'   => [
            'Provide honest, constructive feedback about your experience.',
            'Do not submit fake reviews or deliberately harmful comments.',
            'Focus on helping improve community services for everyone.',
        ],
    ],
    [
        'category' => 'safety',
        'icon'     => 'bi-heart-pulse',
        'num'      => 7,
        'title'    => 'Safety First',
        'points'   => [
            'Prioritise personal safety during all community activities.',
            'Report suspicious, unsafe, or inappropriate behaviour promptly.',
            'Follow local laws, venue rules, and event-specific safety guidance.',
        ],
    ],
    [
        'category' => 'enforcement',
        'icon'     => 'bi-person-gear',
        'num'      => 8,
        'title'    => 'Administrator Rights',
        'points'   => [
            'Review reported content and user behaviour.',
            'Remove content that violates these guidelines.',
            'Suspend or restrict accounts that breach community standards.',
            'Update guidelines when necessary to keep the community safe.',
        ],
    ],
    [
        'category' => 'enforcement',
        'icon'     => 'bi-x-octagon',
        'num'      => 9,
        'title'    => 'Consequences of Violations',
        'points'   => [
            'Formal warning notices for minor or first-time breaches.',
            'Temporary account restrictions for repeated violations.',
            'Permanent account suspension for serious or ongoing misconduct.',
        ],
    ],
    [
        'category' => 'enforcement',
        'icon'     => 'bi-bullseye',
        'num'      => 10,
        'title'    => 'Our Goal',
        'paragraph' => 'Community Connect exists to create a safe, helpful, and inclusive environment where members can collaborate, share resources, and support one another. By following these guidelines, you help us build a community everyone can trust.',
    ],
];

$categories = [
    'all'         => 'All',
    'conduct'     => 'Conduct',
    'integrity'   => 'Integrity',
    'privacy'     => 'Privacy',
    'content'     => 'Content',
    'safety'      => 'Safety',
    'enforcement' => 'Enforcement',
];

$counts = array_fill_keys(array_keys($categories), 0);
$counts['all'] = count($guidelines);
foreach ($guidelines as $g) {
    if (isset($counts[$g['category']])) {
        $counts[$g['category']]++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Guidelines | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.guidelines-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

/* Hero */
.gl-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .gl-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .gl-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.gl-hero::before {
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

.gl-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.gl-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 540px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .gl-hero p { color: #94a3b8; }
.light-theme .gl-hero p { color: #64748b; }

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-top: 1.35rem;
    position: relative;
}

.hero-stat strong {
    display: block;
    font-size: 1.35rem;
    font-weight: 800;
    color: #22c55e;
}

.hero-stat span {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.7;
}

/* Intro strip */
.intro-strip {
    border-radius: 16px;
    padding: 1.1rem 1.25rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 0.88rem;
    line-height: 1.6;
}

.dark-theme .intro-strip {
    background: rgba(34, 197, 94, 0.08);
    border: 1px solid rgba(34, 197, 94, 0.18);
    color: #cbd5e1;
}

.light-theme .intro-strip {
    background: rgba(34, 197, 94, 0.06);
    border: 1px solid rgba(34, 197, 94, 0.15);
    color: #475569;
}

.intro-strip i {
    color: #22c55e;
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

/* Search */
.search-panel {
    border-radius: 20px;
    padding: 1.35rem;
    margin-bottom: 1.25rem;
}

.dark-theme .search-panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .search-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.search-panel-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #22c55e;
    margin-bottom: 0.85rem;
}

.search-toolbar {
    display: flex;
    align-items: stretch;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(34, 197, 94, 0.22);
    transition: 0.2s ease;
}

.search-toolbar:focus-within {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.dark-theme .search-toolbar { background: rgba(255, 255, 255, 0.04); }
.light-theme .search-toolbar { background: #f8fafc; }

.search-field {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 14px;
    min-width: 0;
}

.search-field > i { color: #22c55e; flex-shrink: 0; }

.search-field input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    font-size: 0.92rem;
    padding: 14px 0;
    min-width: 0;
}

.dark-theme .search-field input { color: #f1f5f9; }
.light-theme .search-field input { color: #0f172a; }

.search-field input::placeholder { color: #94a3b8; }

.clear-search {
    color: #94a3b8;
    cursor: pointer;
    display: none;
    flex-shrink: 0;
}

.clear-search:hover { color: #ef4444; }

/* Filters */
.filter-bar {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}

.filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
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

.filter-count {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.filter-btn:hover .filter-count,
.filter-btn.active .filter-count {
    background: rgba(255, 255, 255, 0.28);
    color: #ffffff;
}

/* Guideline cards */
.guidelines-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 2rem;
}

.gl-card {
    border-radius: 18px;
    overflow: hidden;
    transition: 0.2s ease;
}

.gl-card.hidden { display: none; }

.dark-theme .gl-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .gl-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.gl-card:hover {
    border-color: rgba(34, 197, 94, 0.3);
}

.gl-card-head {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 1.15rem 1.25rem;
}

.gl-num {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 800;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.gl-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
}

.gl-card-head h2 {
    flex: 1;
    font-size: 1rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.35;
}

.gl-card-body {
    padding: 0 1.25rem 1.2rem 5.5rem;
}

.gl-card-body ul {
    margin: 0;
    padding-left: 1.1rem;
}

.gl-card-body li {
    font-size: 0.88rem;
    line-height: 1.65;
    margin-bottom: 0.4rem;
}

.dark-theme .gl-card-body li { color: #94a3b8; }
.light-theme .gl-card-body li { color: #64748b; }

.gl-card-body p {
    font-size: 0.9rem;
    line-height: 1.7;
    margin: 0;
}

.dark-theme .gl-card-body p { color: #94a3b8; }
.light-theme .gl-card-body p { color: #64748b; }

/* No results */
.no-results {
    display: none;
    text-align: center;
    padding: 2.5rem 1rem;
    border-radius: 18px;
    margin-bottom: 2rem;
}

.no-results.show { display: block; }

.dark-theme .no-results {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #94a3b8;
}

.light-theme .no-results {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #64748b;
}

/* Quick links */
.quick-links {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 1.75rem;
}

.quick-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 1.1rem 0.75rem;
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

.quick-link i {
    font-size: 1.35rem;
    color: #22c55e;
}

.quick-link span {
    font-size: 0.8rem;
    font-weight: 600;
}

/* CTA */
.gl-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.gl-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.gl-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 460px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .gl-cta p { color: #94a3b8; }
.light-theme .gl-cta p { color: #64748b; }

.btn-gl {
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
    margin: 0 5px;
}

.btn-gl:hover { color: white; filter: brightness(1.05); }

.btn-gl.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-gl.outline:hover {
    background: rgba(34, 197, 94, 0.16);
    color: #16a34a;
}

.updated-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.6;
    margin-bottom: 0.5rem;
}

@media (max-width: 640px) {
    .gl-hero h1 { font-size: 1.65rem; }
    .hero-stats { gap: 1.25rem; }
    .gl-card-body { padding-left: 1.25rem; }
    .quick-links { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="guidelines-page">

    <section class="gl-hero">
        <span class="hero-badge"><i class="bi bi-journal-text"></i> Community Standards</span>
        <h1>Community Guidelines</h1>
        <p>
            These rules help us maintain a safe, respectful, and supportive
            environment for every member of Community Connect.
        </p>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?= count($guidelines) ?></strong>
                <span>Guidelines</span>
            </div>
            <div class="hero-stat">
                <strong><?= count($categories) - 1 ?></strong>
                <span>Categories</span>
            </div>
        </div>
    </section>

    <div class="intro-strip">
        <i class="bi bi-info-circle"></i>
        <div>
            Everyone using Community Connect is expected to follow these guidelines.
            Violations may result in warnings, restrictions, or account suspension.
            If you see something that breaks these rules, please report it to our team.
        </div>
    </div>

    <div class="search-panel">
        <div class="search-panel-label">
            <i class="bi bi-search"></i> Search guidelines
        </div>
        <div class="search-toolbar">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="glSearch"
                       placeholder="Search by topic, e.g. privacy, safety, feedback..."
                       autocomplete="off">
                <i class="bi bi-x-circle clear-search" id="clearSearch" title="Clear search"></i>
            </div>
        </div>
    </div>

    <div class="filter-bar" id="filterBar">
        <?php foreach ($categories as $key => $label): ?>
            <button type="button"
                    class="filter-btn <?= $key === 'all' ? 'active' : '' ?>"
                    data-filter="<?= htmlspecialchars($key) ?>">
                <?= htmlspecialchars($label) ?>
                <span class="filter-count"><?= (int) $counts[$key] ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="guidelines-list" id="guidelinesList">
        <?php foreach ($guidelines as $i => $g):
            $searchText = strtolower($g['title']);
            if (!empty($g['points'])) {
                $searchText .= ' ' . strtolower(implode(' ', $g['points']));
            }
            if (!empty($g['paragraph'])) {
                $searchText .= ' ' . strtolower($g['paragraph']);
            }
        ?>
            <article class="gl-card"
                     id="gl-card-<?= $i ?>"
                     data-category="<?= htmlspecialchars($g['category']) ?>"
                     data-search="<?= htmlspecialchars($searchText) ?>">

                <div class="gl-card-head">
                    <span class="gl-num"><?= (int) $g['num'] ?></span>
                    <span class="gl-icon"><i class="bi <?= htmlspecialchars($g['icon']) ?>"></i></span>
                    <h2><?= htmlspecialchars($g['title']) ?></h2>
                </div>

                <div class="gl-card-body">
                    <?php if (!empty($g['points'])): ?>
                        <ul>
                            <?php foreach ($g['points'] as $point): ?>
                                <li><?= htmlspecialchars($point) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php elseif (!empty($g['paragraph'])): ?>
                        <p><?= htmlspecialchars($g['paragraph']) ?></p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="no-results" id="noResults">
        <i class="bi bi-search fs-3 d-block mb-2" style="color:#22c55e;"></i>
        <h5>No matching guidelines</h5>
        <p>Try a different keyword or category, or browse all guidelines above.</p>
    </div>

    <div class="quick-links">
        <a href="faq.php" class="quick-link">
            <i class="bi bi-question-circle"></i>
            <span>FAQ</span>
        </a>
        <a href="privacy_policy.php" class="quick-link">
            <i class="bi bi-shield-check"></i>
            <span>Privacy Policy</span>
        </a>
        <a href="terms_conditions.php" class="quick-link">
            <i class="bi bi-file-text"></i>
            <span>Terms & Conditions</span>
        </a>
    </div>

    <section class="gl-cta">
        <h2>See a violation?</h2>
        <p>
            If someone is breaking these guidelines, let us know so we can
            review the situation and take appropriate action.
        </p>
        <a href="contact_us.php" class="btn-gl">
            <i class="bi bi-flag"></i> Report an Issue
        </a>
        <a href="user_feedback.php" class="btn-gl outline">
            <i class="bi bi-chat-dots"></i> Send Feedback
        </a>
    </section>

    <p class="updated-note">Last updated: <?= date('d F Y') ?></p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const searchInput = document.getElementById('glSearch');
    const clearBtn = document.getElementById('clearSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.gl-card');
    const noResults = document.getElementById('noResults');

    let activeFilter = 'all';

    function applyFilters() {
        const query = searchInput.value.trim().toLowerCase();
        clearBtn.style.display = query ? 'block' : 'none';

        let visible = 0;

        cards.forEach(function (card) {
            const matchCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
            const matchSearch = !query || card.dataset.search.includes(query);
            const show = matchCategory && matchSearch;

            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        noResults.classList.toggle('show', visible === 0);
    }

    searchInput.addEventListener('input', applyFilters);

    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        applyFilters();
        searchInput.focus();
    });

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeFilter = btn.dataset.filter;
            applyFilters();
        });
    });
})();
</script>

</body>
</html>

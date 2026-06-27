<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$sections = [
    [
        'category' => 'collection',
        'icon'     => 'bi-database',
        'num'      => 1,
        'title'    => 'Information We Collect',
        'intro'    => 'We may collect information that you provide directly to us, including:',
        'points'   => [
            'Name and profile information',
            'Email address and contact details',
            'Community participation and service request records',
            'Feedback, enquiries, and support requests',
        ],
    ],
    [
        'category' => 'usage',
        'icon'     => 'bi-gear',
        'num'      => 2,
        'title'    => 'How We Use Your Information',
        'intro'    => 'Your information is used to:',
        'points'   => [
            'Provide and maintain Community Connect services',
            'Manage user accounts and profiles',
            'Improve platform functionality and user experience',
            'Send important announcements and updates',
            'Respond to enquiries and support requests',
        ],
    ],
    [
        'category' => 'security',
        'icon'     => 'bi-shield-check',
        'num'      => 3,
        'title'    => 'Data Protection',
        'paragraphs' => [
            'We implement appropriate technical and organisational measures to protect your personal information against unauthorised access, disclosure, alteration, or destruction.',
            'While we strive to use commercially acceptable means to protect your data, no method of transmission over the internet is completely secure.',
        ],
    ],
    [
        'category' => 'cookies',
        'icon'     => 'bi-cookie',
        'num'      => 4,
        'title'    => 'Cookies',
        'paragraphs' => [
            'Community Connect uses cookies and similar technologies to improve website functionality, remember user preferences, and analyse platform usage.',
            'You may choose to disable cookies through your browser settings, though some features may not function properly.',
        ],
    ],
    [
        'category' => 'sharing',
        'icon'     => 'bi-share',
        'num'      => 5,
        'title'    => 'Information Sharing',
        'intro'    => 'We do not sell, rent, or trade your personal information. Information may only be shared:',
        'points'   => [
            'When required by law or legal process',
            'To protect the security and integrity of the platform',
            'With authorised service providers assisting platform operations',
        ],
    ],
    [
        'category' => 'rights',
        'icon'     => 'bi-person-check',
        'num'      => 6,
        'title'    => 'Your Rights',
        'intro'    => 'You have the right to:',
        'points'   => [
            'Access your personal information held on the platform',
            'Request corrections to inaccurate or incomplete information',
            'Request deletion of your account where applicable',
            'Withdraw consent for certain data processing activities',
        ],
    ],
];

$categories = [
    'all'        => 'All',
    'collection' => 'Collection',
    'usage'      => 'Usage',
    'security'   => 'Security',
    'cookies'    => 'Cookies',
    'sharing'    => 'Sharing',
    'rights'     => 'Your Rights',
];

$counts = array_fill_keys(array_keys($categories), 0);
$counts['all'] = count($sections);
foreach ($sections as $section) {
    if (isset($counts[$section['category']])) {
        $counts[$section['category']]++;
    }
}

$quickLinks = [
    ['icon' => 'bi-file-text',       'label' => 'Terms & Conditions',   'link' => 'terms_conditions.php'],
    ['icon' => 'bi-cookie',          'label' => 'Cookie Policy',        'link' => 'cookies.php'],
    ['icon' => 'bi-journal-text',    'label' => 'Community Guidelines', 'link' => 'community_guidelines.php'],
    ['icon' => 'bi-envelope',        'label' => 'Contact Us',           'link' => 'contact_us.php'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacy Policy | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.privacy-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

/* Hero */
.pp-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .pp-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .pp-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.pp-hero::before {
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

.pp-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.pp-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 540px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .pp-hero p { color: #94a3b8; }
.light-theme .pp-hero p { color: #64748b; }

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-top: 1.35rem;
    flex-wrap: wrap;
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

/* Policy cards */
.policy-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 2rem;
}

.pp-card {
    border-radius: 18px;
    overflow: hidden;
    transition: 0.2s ease;
}

.pp-card.hidden { display: none; }

.dark-theme .pp-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .pp-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.pp-card:hover {
    border-color: rgba(34, 197, 94, 0.3);
}

.pp-card-head {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 1.15rem 1.25rem;
}

.pp-num {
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

.pp-icon {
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

.pp-card-head h2 {
    flex: 1;
    font-size: 1rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.35;
}

.pp-card-body {
    padding: 0 1.25rem 1.2rem 5.5rem;
}

.pp-card-body p {
    font-size: 0.88rem;
    line-height: 1.65;
    margin: 0 0 0.65rem;
}

.dark-theme .pp-card-body p { color: #94a3b8; }
.light-theme .pp-card-body p { color: #64748b; }

.pp-card-body ul {
    margin: 0;
    padding-left: 1.1rem;
}

.pp-card-body li {
    font-size: 0.88rem;
    line-height: 1.65;
    margin-bottom: 0.4rem;
}

.dark-theme .pp-card-body li { color: #94a3b8; }
.light-theme .pp-card-body li { color: #64748b; }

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
    grid-template-columns: repeat(4, 1fr);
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
.pp-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.pp-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.pp-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 460px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .pp-cta p { color: #94a3b8; }
.light-theme .pp-cta p { color: #64748b; }

.btn-pp {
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

.btn-pp:hover { color: white; filter: brightness(1.05); }

.btn-pp.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-pp.outline:hover {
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
    .pp-hero h1 { font-size: 1.65rem; }
    .pp-card-body { padding-left: 1.25rem; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
    .hero-stats { gap: 1.25rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="privacy-page">

    <section class="pp-hero">
        <span class="hero-badge"><i class="bi bi-shield-lock"></i> Privacy & Security</span>
        <h1>Privacy Policy</h1>
        <p>
            At Community Connect, we value your privacy and are committed to
            protecting your personal information. This policy explains how we
            collect, use, and safeguard your data.
        </p>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?= count($sections) ?></strong>
                <span>Policy sections</span>
            </div>
            <div class="hero-stat">
                <strong>4</strong>
                <span>Your data rights</span>
            </div>
        </div>
    </section>

    <div class="intro-strip">
        <i class="bi bi-info-circle"></i>
        <div>
            This Privacy Policy applies to all users of the Community Connect platform.
            By using our services, you agree to the collection and use of information
            in accordance with this policy. Contact us if you have any questions.
        </div>
    </div>

    <div class="search-panel">
        <div class="search-panel-label">
            <i class="bi bi-search"></i> Search policy
        </div>
        <div class="search-toolbar">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="ppSearch"
                       placeholder="Search by topic, e.g. cookies, data, rights..."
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

    <div class="policy-list" id="policyList">
        <?php foreach ($sections as $i => $section):
            $searchText = strtolower($section['title']);
            if (!empty($section['intro'])) {
                $searchText .= ' ' . strtolower($section['intro']);
            }
            if (!empty($section['points'])) {
                $searchText .= ' ' . strtolower(implode(' ', $section['points']));
            }
            if (!empty($section['paragraphs'])) {
                $searchText .= ' ' . strtolower(implode(' ', $section['paragraphs']));
            }
        ?>
            <article class="pp-card"
                     id="pp-card-<?= $i ?>"
                     data-category="<?= htmlspecialchars($section['category']) ?>"
                     data-search="<?= htmlspecialchars($searchText) ?>">

                <div class="pp-card-head">
                    <span class="pp-num"><?= (int) $section['num'] ?></span>
                    <span class="pp-icon"><i class="bi <?= htmlspecialchars($section['icon']) ?>"></i></span>
                    <h2><?= htmlspecialchars($section['title']) ?></h2>
                </div>

                <div class="pp-card-body">
                    <?php if (!empty($section['intro'])): ?>
                        <p><?= htmlspecialchars($section['intro']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($section['points'])): ?>
                        <ul>
                            <?php foreach ($section['points'] as $point): ?>
                                <li><?= htmlspecialchars($point) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($section['paragraphs'])): ?>
                        <?php foreach ($section['paragraphs'] as $para): ?>
                            <p><?= htmlspecialchars($para) ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="no-results" id="noResults">
        <i class="bi bi-search fs-3 d-block mb-2" style="color:#22c55e;"></i>
        <h5>No matching sections</h5>
        <p>Try a different keyword or category, or browse all sections above.</p>
    </div>

    <div class="quick-links">
        <?php foreach ($quickLinks as $link): ?>
            <a href="<?= htmlspecialchars($link['link']) ?>" class="quick-link">
                <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                <span><?= htmlspecialchars($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="pp-cta">
        <h2>Questions about your data?</h2>
        <p>
            If you have questions about this Privacy Policy or how your
            information is handled, our support team is here to help.
        </p>
        <a href="contact_us.php" class="btn-pp">
            <i class="bi bi-envelope"></i> Contact Support
        </a>
        <a href="faq.php" class="btn-pp outline">
            <i class="bi bi-question-circle"></i> View FAQ
        </a>
    </section>

    <p class="updated-note">Last updated: <?= date('d F Y') ?></p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const searchInput = document.getElementById('ppSearch');
    const clearBtn = document.getElementById('clearSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.pp-card');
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

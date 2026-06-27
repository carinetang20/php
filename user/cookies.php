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
        'category' => 'basics',
        'icon'     => 'bi-cookie',
        'num'      => 1,
        'title'    => 'What Are Cookies?',
        'paragraphs' => [
            'Cookies are small text files stored on your device when you visit a website. They help websites remember information about your visit, making your next visit easier and more useful.',
        ],
    ],
    [
        'category' => 'usage',
        'icon'     => 'bi-gear',
        'num'      => 2,
        'title'    => 'How We Use Cookies',
        'intro'    => 'Community Connect uses cookies to improve website performance, enhance security, and provide a better user experience:',
        'points'   => [
            'Maintain secure login sessions.',
            'Remember user preferences such as theme settings.',
            'Improve website performance and load times.',
            'Analyse visitor activity to enhance the platform.',
            'Enhance overall user experience across pages.',
        ],
    ],
    [
        'category' => 'types',
        'icon'     => 'bi-shield-check',
        'num'      => 3,
        'title'    => 'Essential Cookies',
        'paragraphs' => [
            'Required for basic website functionality such as authentication, security, and session management. These cookies cannot be disabled without affecting core platform features.',
        ],
    ],
    [
        'category' => 'types',
        'icon'     => 'bi-speedometer2',
        'num'      => 4,
        'title'    => 'Performance Cookies',
        'paragraphs' => [
            'Help us understand how visitors use the website so we can improve functionality and performance. These cookies collect anonymous usage data.',
        ],
    ],
    [
        'category' => 'types',
        'icon'     => 'bi-sliders',
        'num'      => 5,
        'title'    => 'Preference Cookies',
        'paragraphs' => [
            'Store user preferences such as light or dark theme, display settings, and other personalised options to improve your experience on return visits.',
        ],
    ],
    [
        'category' => 'thirdparty',
        'icon'     => 'bi-box-arrow-up-right',
        'num'      => 6,
        'title'    => 'Third-Party Cookies',
        'paragraphs' => [
            'Some features may rely on trusted third-party services such as font providers or content delivery networks. These services may place cookies on your device according to their own privacy and cookie policies.',
        ],
    ],
    [
        'category' => 'manage',
        'icon'     => 'bi-browser-chrome',
        'num'      => 7,
        'title'    => 'Managing Cookies',
        'intro'    => 'Most browsers allow you to control cookies through browser settings. You can:',
        'points'   => [
            'View stored cookies on your device.',
            'Delete cookies at any time.',
            'Block cookies from specific or all websites.',
            'Receive notifications when cookies are being set.',
        ],
        'paragraphs' => [
            'Disabling cookies may affect certain website features and functionality, including the ability to stay logged in.',
        ],
    ],
    [
        'category' => 'legal',
        'icon'     => 'bi-arrow-repeat',
        'num'      => 8,
        'title'    => 'Changes to This Policy',
        'paragraphs' => [
            'Community Connect may update this Cookies Policy from time to time. Any updates will be posted on this page with a revised effective date.',
        ],
    ],
    [
        'category' => 'contact',
        'icon'     => 'bi-envelope',
        'num'      => 9,
        'title'    => 'Contact Us',
        'paragraphs' => [
            'If you have questions about our use of cookies, please contact us:',
            'Email: jay@gmail.com · Phone: 012-2324353 · Address: Community Connect HQ, Bayan Lepas, Penang',
        ],
    ],
];

$categories = [
    'all'        => 'All',
    'basics'     => 'Basics',
    'usage'      => 'Usage',
    'types'      => 'Cookie Types',
    'thirdparty' => 'Third Party',
    'manage'     => 'Managing',
    'legal'      => 'Updates',
    'contact'    => 'Contact',
];

$counts = array_fill_keys(array_keys($categories), 0);
$counts['all'] = count($sections);
foreach ($sections as $section) {
    if (isset($counts[$section['category']])) {
        $counts[$section['category']]++;
    }
}

$quickLinks = [
    ['icon' => 'bi-shield-check',    'label' => 'Privacy Policy',       'link' => 'privacy_policy.php'],
    ['icon' => 'bi-file-text',       'label' => 'Terms & Conditions',   'link' => 'terms_conditions.php'],
    ['icon' => 'bi-universal-access','label' => 'Accessibility',        'link' => 'accessibility.php'],
    ['icon' => 'bi-envelope',        'label' => 'Contact Us',           'link' => 'contact_us.php'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cookies Policy | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.cookies-page {
    max-width: 900px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

.ck-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .ck-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .ck-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.ck-hero::before {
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

.ck-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.ck-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .ck-hero p { color: #94a3b8; }
.light-theme .ck-hero p { color: #64748b; }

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

.cookies-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 2rem;
}

.ck-card {
    border-radius: 18px;
    overflow: hidden;
    transition: 0.2s ease;
}

.ck-card.hidden { display: none; }

.dark-theme .ck-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .ck-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.ck-card:hover {
    border-color: rgba(34, 197, 94, 0.3);
}

.ck-card-head {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 1.15rem 1.25rem;
}

.ck-num {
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

.ck-icon {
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

.ck-card-head h2 {
    flex: 1;
    font-size: 1rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.35;
}

.ck-card-body {
    padding: 0 1.25rem 1.2rem 5.5rem;
}

.ck-card-body p {
    font-size: 0.88rem;
    line-height: 1.65;
    margin: 0 0 0.65rem;
}

.dark-theme .ck-card-body p { color: #94a3b8; }
.light-theme .ck-card-body p { color: #64748b; }

.ck-card-body ul {
    margin: 0;
    padding-left: 1.1rem;
}

.ck-card-body li {
    font-size: 0.88rem;
    line-height: 1.65;
    margin-bottom: 0.4rem;
}

.dark-theme .ck-card-body li { color: #94a3b8; }
.light-theme .ck-card-body li { color: #64748b; }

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

.quick-link i { font-size: 1.35rem; color: #22c55e; }
.quick-link span { font-size: 0.8rem; font-weight: 600; }

.ck-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.ck-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.ck-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 460px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .ck-cta p { color: #94a3b8; }
.light-theme .ck-cta p { color: #64748b; }

.btn-ck {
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

.btn-ck:hover { color: white; filter: brightness(1.05); }

.btn-ck.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-ck.outline:hover {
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
    .ck-hero h1 { font-size: 1.65rem; }
    .ck-card-body { padding-left: 1.25rem; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
    .hero-stats { gap: 1.25rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="cookies-page">

    <section class="ck-hero">
        <span class="hero-badge"><i class="bi bi-cookie"></i> Cookie Policy</span>
        <h1>Cookies Policy</h1>
        <p>
            Learn how Community Connect uses cookies to improve your browsing
            experience, keep your sessions secure, and remember your preferences.
        </p>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?= count($sections) ?></strong>
                <span>Policy sections</span>
            </div>
            <div class="hero-stat">
                <strong>3</strong>
                <span>Cookie types</span>
            </div>
        </div>
    </section>

    <div class="intro-strip">
        <i class="bi bi-info-circle"></i>
        <div>
            By continuing to use Community Connect, you consent to our use of
            cookies as described in this policy. You can manage cookie preferences
            through your browser settings at any time.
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
                       id="ckSearch"
                       placeholder="Search by topic, e.g. essential, manage, third party..."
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

    <div class="cookies-list" id="cookiesList">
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
            <article class="ck-card"
                     id="ck-card-<?= $i ?>"
                     data-category="<?= htmlspecialchars($section['category']) ?>"
                     data-search="<?= htmlspecialchars($searchText) ?>">

                <div class="ck-card-head">
                    <span class="ck-num"><?= (int) $section['num'] ?></span>
                    <span class="ck-icon"><i class="bi <?= htmlspecialchars($section['icon']) ?>"></i></span>
                    <h2><?= htmlspecialchars($section['title']) ?></h2>
                </div>

                <div class="ck-card-body">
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

    <section class="ck-cta">
        <h2>Questions about cookies?</h2>
        <p>
            If you need more information about how we use cookies or want
            to exercise your privacy rights, our team is here to help.
        </p>
        <a href="contact_us.php" class="btn-ck">
            <i class="bi bi-envelope"></i> Contact Support
        </a>
        <a href="privacy_policy.php" class="btn-ck outline">
            <i class="bi bi-shield-check"></i> Privacy Policy
        </a>
    </section>

    <p class="updated-note">Last updated: <?= date('d F Y') ?></p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const searchInput = document.getElementById('ckSearch');
    const clearBtn = document.getElementById('clearSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.ck-card');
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

<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$faqs = [
    [
        'category' => 'services',
        'icon'     => 'bi-grid',
        'q'        => 'How do I join a community service?',
        'a'        => 'Go to the Services page, browse available programmes, and click Join Service on the one you want. Fill in the application form and submit — your request will be sent for admin approval.',
    ],
    [
        'category' => 'requests',
        'icon'     => 'bi-list-check',
        'q'        => 'How can I track my service requests?',
        'a'        => 'Open My Requests to see all your applications. You can filter by Pending, Approved, or Rejected. Notifications will also update when your status changes.',
    ],
    [
        'category' => 'requests',
        'icon'     => 'bi-hourglass-split',
        'q'        => 'What happens after I join a service?',
        'a'        => 'Your request is reviewed by an administrator. Once approved, you are confirmed for the programme and can see the event details on your dashboard. If rejected, you may apply for other services.',
    ],
    [
        'category' => 'services',
        'icon'     => 'bi-cash-coin',
        'q'        => 'Are community services free to join?',
        'a'        => 'Most community services are free to join. If there are any special requirements or costs, they will be clearly stated in the service description before you apply.',
    ],
    [
        'category' => 'account',
        'icon'     => 'bi-person-circle',
        'q'        => 'Can I update my profile information?',
        'a'        => 'Yes. Go to Profile and use Edit Profile to update your name, email, phone, and address. You can also change your password or update your profile photo from there.',
    ],
    [
        'category' => 'account',
        'icon'     => 'bi-key',
        'q'        => 'I forgot my password. What should I do?',
        'a'        => 'On the login page, click Forgot Password and follow the steps to reset it via email. If you still have trouble, contact support for help.',
    ],
    [
        'category' => 'account',
        'icon'     => 'bi-bell',
        'q'        => 'How do notifications work?',
        'a'        => 'When your service request is approved or rejected, you will see an update on the Notifications page. Check there regularly to stay informed about your applications.',
    ],
    [
        'category' => 'support',
        'icon'     => 'bi-hand-index',
        'q'        => 'What is SignBridge?',
        'a'        => 'SignBridge is Community Connect’s two-way sign-language assistant. Open it from the sidebar. Use Sign → Speech to interpret webcam signs into text and voice, or Speech → Sign to type or speak a message and watch the avatar sign it back. You can also calibrate the recogniser to your signing style.',
    ],
    [
        'category' => 'support',
        'icon'     => 'bi-chat-dots',
        'q'        => 'How do I contact support?',
        'a'        => 'Visit the Contact Us page or the Support Centre to get help. You can also send feedback directly through the Feedback page in your profile area.',
    ],
    [
        'category' => 'support',
        'icon'     => 'bi-shield-check',
        'q'        => 'Where can I read the privacy policy?',
        'a'        => 'Our Privacy Policy, Terms & Conditions, Cookie Policy, and Accessibility statement are linked in the site footer and Support Centre help topics.',
    ],
    [
        'category' => 'services',
        'icon'     => 'bi-x-circle',
        'q'        => 'Can I cancel a request after applying?',
        'a'        => 'If you need to withdraw an application, please contact support or the programme administrator as soon as possible so your slot can be offered to someone else.',
    ],
];

$categories = [
    'all'      => 'All',
    'services' => 'Services',
    'requests' => 'Requests',
    'account'  => 'Account',
    'support'  => 'Support',
];

$counts = ['all' => count($faqs), 'services' => 0, 'requests' => 0, 'account' => 0, 'support' => 0];
foreach ($faqs as $faq) {
    if (isset($counts[$faq['category']])) {
        $counts[$faq['category']]++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FAQ | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.faq-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

/* Hero */
.faq-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .faq-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .faq-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.faq-hero::before {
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

.faq-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.faq-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .faq-hero p { color: #94a3b8; }
.light-theme .faq-hero p { color: #64748b; }

.hero-stat {
    margin-top: 1.25rem;
    position: relative;
}

.hero-stat strong {
    font-size: 1.35rem;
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

.search-hint {
    margin-top: 0.65rem;
    font-size: 0.78rem;
}

.dark-theme .search-hint { color: #64748b; }
.light-theme .search-hint { color: #94a3b8; }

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

/* FAQ list */
.faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 2rem;
}

.faq-item {
    border-radius: 16px;
    overflow: hidden;
    transition: 0.2s ease;
}

.faq-item.hidden { display: none; }

.dark-theme .faq-item {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .faq-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.faq-item.open {
    border-color: rgba(34, 197, 94, 0.35);
}

.faq-question {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 1.1rem 1.2rem;
    border: none;
    background: transparent;
    color: inherit;
    font-size: 0.95rem;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
}

.faq-q-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.faq-q-text {
    flex: 1;
    line-height: 1.4;
}

.faq-chevron {
    color: #22c55e;
    transition: transform 0.2s ease;
    flex-shrink: 0;
}

.faq-item.open .faq-chevron { transform: rotate(180deg); }

.faq-item.open .faq-question {
    color: #22c55e;
}

.faq-answer {
    display: none;
    padding: 0 1.2rem 1.15rem 4.25rem;
    font-size: 0.9rem;
    line-height: 1.7;
}

.dark-theme .faq-answer { color: #94a3b8; }
.light-theme .faq-answer { color: #64748b; }

.faq-item.open .faq-answer { display: block; }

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

/* CTA */
.faq-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.faq-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.faq-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 560px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .faq-cta p { color: #94a3b8; }
.light-theme .faq-cta p { color: #64748b; }

.btn-faq {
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

.btn-faq:hover { color: white; filter: brightness(1.05); }

.btn-faq.outline {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.btn-faq.outline:hover {
    background: rgba(34, 197, 94, 0.16);
    color: #16a34a;
}

.updated-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.6;
    margin-bottom: 0.5rem;
}

@media (max-width: 576px) {
    .faq-hero h1 { font-size: 1.65rem; }
    .faq-answer { padding-left: 1.2rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="faq-page">

    <section class="faq-hero">
        <span class="hero-badge"><i class="bi bi-question-circle"></i> Help Centre</span>
        <h1>Frequently Asked Questions</h1>
        <p>
            Find quick answers about joining services, tracking requests,
            managing your account, and getting support on Community Connect.
        </p>
    </section>

    <div class="search-panel">
        <div class="search-panel-label">
            <i class="bi bi-search"></i> Search questions
        </div>
        <div class="search-toolbar">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="faqSearch"
                       placeholder="Type a keyword, e.g. password, join, profile..."
                       autocomplete="off">
                <i class="bi bi-x-circle clear-search" id="clearSearch" title="Clear search"></i>
            </div>
        </div>
        <p class="search-hint">Search filters questions instantly. Combine with category tabs below.</p>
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

    <div class="faq-list" id="faqList">
        <?php foreach ($faqs as $i => $faq): ?>
            <div class="faq-item"
                 id="faq-item-<?= $i ?>"
                 data-category="<?= htmlspecialchars($faq['category']) ?>"
                 data-search="<?= htmlspecialchars(strtolower($faq['q'] . ' ' . $faq['a'])) ?>">

                <button type="button" class="faq-question" onclick="toggleFaq(<?= $i ?>)">
                    <span class="faq-q-icon"><i class="bi <?= htmlspecialchars($faq['icon']) ?>"></i></span>
                    <span class="faq-q-text"><?= htmlspecialchars($faq['q']) ?></span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>

                <div class="faq-answer"><?= htmlspecialchars($faq['a']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="no-results" id="noResults">
        <i class="bi bi-search fs-3 d-block mb-2" style="color:#22c55e;"></i>
        <h5>No matching questions</h5>
        <p>Try a different keyword or category, or contact support below.</p>
    </div>

    <section class="faq-cta">
        <h2>Still need help?</h2>
        <p>Cannot find what you are looking for? Our support team is ready to assist you.</p>
        <a href="contact_us.php" class="btn-faq">
            <i class="bi bi-envelope"></i> Contact Support
        </a>
        <a href="support_centre.php" class="btn-faq outline">
            <i class="bi bi-headset"></i> Support Centre
        </a>
    </section>

    <p class="updated-note">Last updated: <?= date('d F Y') ?></p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const searchInput = document.getElementById('faqSearch');
    const clearBtn = document.getElementById('clearSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.faq-item');
    const noResults = document.getElementById('noResults');

    let activeFilter = 'all';

    function applyFilters() {
        const query = searchInput.value.trim().toLowerCase();
        clearBtn.style.display = query ? 'block' : 'none';

        let visible = 0;

        items.forEach(function (item) {
            const matchCategory = activeFilter === 'all' || item.dataset.category === activeFilter;
            const matchSearch = !query || item.dataset.search.includes(query);
            const show = matchCategory && matchSearch;

            item.classList.toggle('hidden', !show);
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

function toggleFaq(index) {
    const item = document.getElementById('faq-item-' + index);
    const isOpen = item.classList.contains('open');

    document.querySelectorAll('.faq-item').forEach(function (el) {
        el.classList.remove('open');
    });

    if (!isOpen) {
        item.classList.add('open');
    }
}
</script>

</body>
</html>

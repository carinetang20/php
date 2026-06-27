<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$helpTopics = [
    [
        'icon'  => 'bi-person-circle',
        'title' => 'Account & Profile',
        'text'  => 'Manage your profile, update details, change password, and adjust account settings.',
        'link'  => 'user_profile.php',
        'label' => 'Go to Profile',
        'tags'  => 'account profile login password settings',
    ],
    [
        'icon'  => 'bi-grid',
        'title' => 'Community Services',
        'text'  => 'Browse available services, apply to volunteer, and understand how joining works.',
        'link'  => 'services.php',
        'label' => 'Browse Services',
        'tags'  => 'services join volunteer apply programme',
    ],
    [
        'icon'  => 'bi-list-check',
        'title' => 'My Requests',
        'text'  => 'Track pending, approved, and rejected applications for services you have joined.',
        'link'  => 'user_requests.php',
        'label' => 'View Requests',
        'tags'  => 'requests pending approved rejected status',
    ],
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Privacy & Security',
        'text'  => 'Read how we protect your data, handle cookies, and keep your account secure.',
        'link'  => 'privacy_policy.php',
        'label' => 'Privacy Policy',
        'tags'  => 'privacy security cookies data protection',
    ],
    [
        'icon'  => 'bi-chat-dots',
        'title' => 'Feedback & Support',
        'text'  => 'Share feedback with admins or report issues you encounter on the platform.',
        'link'  => 'user_feedback.php',
        'label' => 'Send Feedback',
        'tags'  => 'feedback support help issue report',
    ],
    [
        'icon'  => 'bi-journal-text',
        'title' => 'Community Guidelines',
        'text'  => 'Understand the rules and expectations for participating in community programmes.',
        'link'  => 'community_guidelines.php',
        'label' => 'Read Guidelines',
        'tags'  => 'guidelines rules community conduct',
    ],
];

$quickActions = [
    ['icon' => 'bi-question-circle', 'label' => 'FAQ',              'link' => 'faq.php'],
    ['icon' => 'bi-envelope',        'label' => 'Contact Us',       'link' => 'contact_us.php'],
    ['icon' => 'bi-shield-lock',     'label' => 'Privacy Policy',   'link' => 'privacy_policy.php'],
    ['icon' => 'bi-cookie',          'label' => 'Cookies',          'link' => 'cookies.php'],
    ['icon' => 'bi-universal-access','label' => 'Accessibility',    'link' => 'accessibility.php'],
    ['icon' => 'bi-newspaper',       'label' => 'Community News',   'link' => 'community_news.php'],
];

$faqs = [
    [
        'q' => 'How do I join a community service?',
        'a' => 'Go to Services, find a programme you like, and click Join Service. Fill in the form and wait for admin approval.',
    ],
    [
        'q' => 'How long does approval take?',
        'a' => 'Most requests are reviewed within a few days. Check Notifications or My Requests for status updates.',
    ],
    [
        'q' => 'Can I edit my profile after registering?',
        'a' => 'Yes. Open Profile, then use Edit Profile or Update Photo to change your details at any time.',
    ],
    [
        'q' => 'Who do I contact for urgent help?',
        'a' => 'Use the Contact Us page or email our support team directly for account or technical issues.',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Support Centre | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.support-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 52px 1.25rem 0;
}

/* Hero */
.support-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .support-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .support-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.support-hero::before {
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

.support-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.support-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .support-hero p { color: #94a3b8; }
.light-theme .support-hero p { color: #64748b; }

/* Search */
.search-panel {
    border-radius: 20px;
    padding: 1.35rem;
    margin-bottom: 1.75rem;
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

/* Section */
.section-head {
    margin-bottom: 1rem;
}

.section-head h2 {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 4px;
}

.section-head p {
    font-size: 0.88rem;
    margin: 0;
}

.dark-theme .section-head p { color: #94a3b8; }
.light-theme .section-head p { color: #64748b; }

/* Topics grid */
.topics-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 2rem;
}

.topic-card {
    border-radius: 18px;
    padding: 1.35rem;
    text-decoration: none;
    color: inherit;
    transition: 0.2s ease;
    display: flex;
    flex-direction: column;
}

.topic-card.hidden { display: none; }

.dark-theme .topic-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .topic-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.topic-card:hover {
    transform: translateY(-4px);
    border-color: rgba(34, 197, 94, 0.35);
    color: inherit;
}

.topic-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    margin-bottom: 12px;
}

.topic-card h3 {
    font-size: 0.98rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.topic-card p {
    font-size: 0.84rem;
    line-height: 1.55;
    margin-bottom: 12px;
    flex: 1;
}

.dark-theme .topic-card p { color: #94a3b8; }
.light-theme .topic-card p { color: #64748b; }

.topic-link {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.no-results {
    display: none;
    text-align: center;
    padding: 2.5rem 1rem;
    border-radius: 18px;
    margin-bottom: 2rem;
    grid-column: 1 / -1;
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

/* FAQ */
.faq-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 2rem;
}

.faq-item {
    border-radius: 14px;
    overflow: hidden;
}

.dark-theme .faq-item {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .faq-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.faq-question {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 1rem 1.15rem;
    border: none;
    background: transparent;
    color: inherit;
    font-size: 0.92rem;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
}

.faq-question i {
    color: #22c55e;
    transition: transform 0.2s ease;
    flex-shrink: 0;
}

.faq-item.open .faq-question i { transform: rotate(180deg); }

.faq-answer {
    display: none;
    padding: 0 1.15rem 1rem;
    font-size: 0.86rem;
    line-height: 1.6;
}

.dark-theme .faq-answer { color: #94a3b8; }
.light-theme .faq-answer { color: #64748b; }

.faq-item.open .faq-answer { display: block; }

/* Quick actions */
.actions-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 2rem;
}

.action-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.9rem 1rem;
    border-radius: 14px;
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 600;
    transition: 0.2s ease;
    color: inherit;
}

.dark-theme .action-card {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .action-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.action-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
    color: #22c55e;
    transform: translateX(3px);
}

.action-card i {
    font-size: 1.1rem;
    color: #22c55e;
}

/* CTA */
.support-cta {
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(20, 184, 166, 0.08));
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.support-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 0.5rem;
}

.support-cta p {
    font-size: 0.9rem;
    margin-bottom: 1rem;
    max-width: 440px;
    margin-left: auto;
    margin-right: auto;
}

.dark-theme .support-cta p { color: #94a3b8; }
.light-theme .support-cta p { color: #64748b; }

.btn-support {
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

.btn-support:hover { color: white; filter: brightness(1.05); }

.updated-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.6;
    margin-bottom: 0.5rem;
}

@media (max-width: 992px) {
    .topics-grid { grid-template-columns: repeat(2, 1fr); }
    .actions-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 576px) {
    .support-hero h1 { font-size: 1.75rem; }
    .topics-grid { grid-template-columns: 1fr; }
    .actions-grid { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="support-page">

    <section class="support-hero">
        <span class="hero-badge"><i class="bi bi-headset"></i> Help & Support</span>
        <h1>Support Centre</h1>
        <p>
            Find answers, browse help topics, and get assistance with your account,
            services, and community participation.
        </p>
    </section>

    <div class="search-panel">
        <div class="search-panel-label">
            <i class="bi bi-search"></i> Search help topics
        </div>
        <div class="search-toolbar">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="helpSearch"
                       placeholder="Search account, services, privacy, requests..."
                       autocomplete="off">
                <i class="bi bi-x-circle clear-search" id="clearSearch" title="Clear search"></i>
            </div>
        </div>
        <p class="search-hint">Type to filter help topics below instantly.</p>
    </div>

    <div class="section-head">
        <h2>Help topics</h2>
        <p>Choose a topic to get started quickly.</p>
    </div>

    <div class="topics-grid" id="topicsGrid">
        <?php foreach ($helpTopics as $topic): ?>
            <a href="<?= htmlspecialchars($topic['link']) ?>"
               class="topic-card"
               data-search="<?= htmlspecialchars(strtolower($topic['title'] . ' ' . $topic['text'] . ' ' . $topic['tags'])) ?>">
                <div class="topic-icon"><i class="bi <?= htmlspecialchars($topic['icon']) ?>"></i></div>
                <h3><?= htmlspecialchars($topic['title']) ?></h3>
                <p><?= htmlspecialchars($topic['text']) ?></p>
                <span class="topic-link"><?= htmlspecialchars($topic['label']) ?> <i class="bi bi-arrow-right"></i></span>
            </a>
        <?php endforeach; ?>

        <div class="no-results" id="noResults">
            <i class="bi bi-search fs-3 d-block mb-2" style="color:#22c55e;"></i>
            <h5>No topics found</h5>
            <p>Try a different keyword or <a href="faq.php" style="color:#22c55e;">browse the FAQ</a>.</p>
        </div>
    </div>

    <div class="section-head">
        <h2>Common questions</h2>
        <p>Quick answers to things users ask most often.</p>
    </div>

    <div class="faq-list">
        <?php foreach ($faqs as $i => $faq): ?>
            <div class="faq-item" id="faq-<?= $i ?>">
                <button type="button" class="faq-question" onclick="toggleFaq(<?= $i ?>)">
                    <?= htmlspecialchars($faq['q']) ?>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="faq-answer"><?= htmlspecialchars($faq['a']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-head">
        <h2>Quick links</h2>
        <p>Jump to policies, FAQ, and other resources.</p>
    </div>

    <div class="actions-grid">
        <?php foreach ($quickActions as $action): ?>
            <a href="<?= htmlspecialchars($action['link']) ?>" class="action-card">
                <i class="bi <?= htmlspecialchars($action['icon']) ?>"></i>
                <?= htmlspecialchars($action['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="support-cta">
        <h2>Still need help?</h2>
        <p>Our team is here to assist with account issues, service questions, or anything else on Community Connect.</p>
        <a href="contact_us.php" class="btn-support">
            <i class="bi bi-envelope"></i> Contact Support
        </a>
    </section>

    <p class="updated-note">Last updated: <?= date('d F Y') ?></p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const input = document.getElementById('helpSearch');
    const clearBtn = document.getElementById('clearSearch');
    const cards = document.querySelectorAll('.topic-card');
    const noResults = document.getElementById('noResults');

    function filterTopics() {
        const query = input.value.trim().toLowerCase();
        clearBtn.style.display = query ? 'block' : 'none';

        let visible = 0;

        cards.forEach(function (card) {
            const match = !query || card.dataset.search.includes(query);
            card.classList.toggle('hidden', !match);
            if (match) visible++;
        });

        noResults.classList.toggle('show', visible === 0);
    }

    input.addEventListener('input', filterTopics);

    clearBtn.addEventListener('click', function () {
        input.value = '';
        filterTopics();
        input.focus();
    });
})();

function toggleFaq(index) {
    const item = document.getElementById('faq-' + index);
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

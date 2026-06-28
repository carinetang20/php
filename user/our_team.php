<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme   = getTheme($conn, $user_id);

function teamInitials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $first = strtoupper(substr($parts[0] ?? 'U', 0, 1));
    $last  = strtoupper(substr($parts[1] ?? '', 0, 1));

    return $first . $last;
}

$teamMembers = [
    [
        'name'       => 'Carine Tang',
        'role'       => 'Project Lead',
        'department' => 'Leadership',
        'bio'        => 'Oversees community outreach and coordinates all service programmes across the platform.',
        'email'      => 'carinetang20@gmail.com',
        'accent'     => '#22c55e',
    ],
    [
        'name'       => 'Chong Jay',
        'role'       => 'Backend Developer',
        'department' => 'Engineering',
        'bio'        => 'Builds and maintains the server infrastructure powering Community Connect.',
        'email'      => 'chongjay@gmail.com',
        'accent'     => '#3b82f6',
    ],
    [
        'name'       => 'Lee Marcus',
        'role'       => 'UI/UX Designer',
        'department' => 'Design',
        'bio'        => 'Crafts accessible interfaces that make community services easy to discover and join.',
        'email'      => 'leemarcus@gmail.com',
        'accent'     => '#a855f7',
    ],
    [
        'name'       => 'Elisha Lim Xing Yew',
        'role'       => 'Community Manager',
        'department' => 'Community',
        'bio'        => 'Engages volunteers, moderates programmes, and ensures every member feels welcome.',
        'email'      => 'elishalim@gmail.com',
        'accent'     => '#f59e0b',
    ],
    [
        'name'       => 'Choi Kai Xuan',
        'role'       => 'Frontend Developer',
        'department' => 'Engineering',
        'bio'        => 'Translates designs into responsive experiences that work beautifully on every device.',
        'email'      => 'jerrychoi@gmail.com',
        'accent'     => '#14b8a6',
    ],
    [
        'name'       => 'Zachary Ng Yie Jie',
        'role'       => 'Data Analyst',
        'department' => 'Analytics',
        'bio'        => 'Turns participation data into insights that help improve community programmes.',
        'email'      => 'ngyiejie@gmail.com',
        'accent'     => '#06b6d4',
    ],
];

$departments = array_values(array_unique(array_column($teamMembers, 'department')));
sort($departments);

$values = [
    [
        'icon'  => 'bi-heart',
        'title' => 'Community First',
        'text'  => 'Every decision starts with how it helps members connect with meaningful local programmes.',
    ],
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Trust & Safety',
        'text'  => 'We maintain a secure, inclusive space where volunteers and organisers feel respected.',
    ],
    [
        'icon'  => 'bi-arrow-repeat',
        'title' => 'Always Improving',
        'text'  => 'We iterate based on real feedback from the people who use Community Connect every day.',
    ],
    [
        'icon'  => 'bi-people',
        'title' => 'Collaboration',
        'text'  => 'Great impact comes from diverse skills working together toward shared community goals.',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Team | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.team-page {
    max-width: 1320px;
    margin: 0 auto;
    padding: 52px 1.25rem 0;
}

.team-hero {
    border-radius: 24px;
    padding: 2.5rem 2rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .team-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
}

.light-theme .team-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.08);
}

.team-hero::before {
    content: "";
    position: absolute;
    top: -80px;
    right: -80px;
    width: 240px;
    height: 240px;
    background: rgba(34, 197, 94, 0.14);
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
}

.team-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.25rem;
    line-height: 1.15;
    margin-bottom: 0.75rem;
    position: relative;
}

.dark-theme .team-hero h1 { color: #f8fafc; }
.light-theme .team-hero h1 { color: #0f172a; }

.team-hero p {
    font-size: 0.95rem;
    line-height: 1.65;
    max-width: 540px;
    margin: 0;
    position: relative;
}

.dark-theme .team-hero p { color: #94a3b8; }
.light-theme .team-hero p { color: #64748b; }

.hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-top: 1.5rem;
    position: relative;
}

.hero-stat {
    padding: 0.75rem 1.1rem;
    border-radius: 14px;
    min-width: 120px;
}

.dark-theme .hero-stat {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .hero-stat {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.hero-stat strong {
    display: block;
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: #22c55e;
    line-height: 1;
}

.hero-stat span {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.75;
}

.section-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}

.section-head h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    margin: 0 0 4px;
}

.section-head p {
    margin: 0;
    font-size: 0.88rem;
}

.dark-theme .section-head p { color: #94a3b8; }
.light-theme .section-head p { color: #64748b; }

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
    font-family: inherit;
}

.dark-theme .filter-btn { color: #cbd5e1; }
.light-theme .filter-btn { color: #475569; }

.filter-btn:hover,
.filter-btn.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #ffffff;
    border-color: transparent;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2.5rem;
}

.team-card {
    border-radius: 20px;
    padding: 1.5rem 1.35rem;
    text-align: center;
    transition: 0.2s ease;
}

.dark-theme .team-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .team-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.team-card:hover {
    transform: translateY(-4px);
    border-color: rgba(34, 197, 94, 0.35);
}

.team-card.hidden { display: none; }

.member-avatar {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    margin: 0 auto 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Outfit', sans-serif;
    font-size: 1.65rem;
    font-weight: 800;
    color: #ffffff;
    border: 3px solid rgba(255, 255, 255, 0.15);
}

.dept-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    margin-bottom: 0.65rem;
}

.team-card h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    margin: 0 0 4px;
}

.member-role {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
    margin-bottom: 0.75rem;
}

.team-card .bio {
    font-size: 0.84rem;
    line-height: 1.6;
    margin: 0 0 1rem;
}

.dark-theme .team-card .bio { color: #94a3b8; }
.light-theme .team-card .bio { color: #64748b; }

.member-email {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #22c55e;
}

.member-email:hover {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #ffffff;
    border-color: transparent;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-bottom: 2.5rem;
}

.value-card {
    display: flex;
    gap: 14px;
    padding: 1.25rem;
    border-radius: 16px;
    transition: 0.2s ease;
}

.dark-theme .value-card {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .value-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}

.value-card:hover { border-color: rgba(34, 197, 94, 0.3); }

.value-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.value-card h4 {
    font-size: 0.95rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.value-card p {
    font-size: 0.84rem;
    line-height: 1.55;
    margin: 0;
}

.dark-theme .value-card p { color: #94a3b8; }
.light-theme .value-card p { color: #64748b; }

.team-cta {
    border-radius: 20px;
    padding: 2.5rem 2rem;
    text-align: center;
    margin-bottom: 2.5rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(20, 184, 166, 0.1));
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.team-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.75rem;
    margin-bottom: 0.75rem;
    color: #22c55e;
}

.team-cta p {
    max-width: 560px;
    margin: 0 auto 1.25rem;
    font-size: 0.92rem;
    line-height: 1.6;
}

.dark-theme .team-cta p { color: #94a3b8; }
.light-theme .team-cta p { color: #64748b; }

.cta-actions {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.btn-primary-custom,
.btn-outline-custom {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none;
    transition: 0.2s ease;
}

.btn-primary-custom {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #ffffff;
}

.btn-primary-custom:hover { filter: brightness(1.05); color: #ffffff; }

.btn-outline-custom {
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #22c55e;
    background: transparent;
}

.btn-outline-custom:hover {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: #ffffff;
    border-color: transparent;
}

@media (max-width: 992px) {
    .team-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 640px) {
    .team-hero h1 { font-size: 1.85rem; }
    .team-grid,
    .values-grid { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="team-page">

    <section class="team-hero">
        <div>
            <span class="hero-badge"><i class="bi bi-people-fill"></i> Our Team</span>
            <h1>The people building Community Connect</h1>
            <p>
                A small, dedicated team working to make volunteer programmes easier to discover,
                join, and manage — for sustainable neighbourhoods across Malaysia.
            </p>
            <div class="hero-stats">
                <div class="hero-stat">
                    <strong><?= count($teamMembers) ?></strong>
                    <span>Team members</span>
                </div>
                <div class="hero-stat">
                    <strong><?= count($departments) ?></strong>
                    <span>Departments</span>
                </div>
                <div class="hero-stat">
                    <strong>SDG 11</strong>
                    <span>Our mission</span>
                </div>
            </div>
        </div>
    </section>

    <div class="section-head">
        <div>
            <h2>Meet the team</h2>
            <p>Passionate people behind the platform you use every day</p>
        </div>
    </div>

    <div class="filter-bar" id="deptFilter">
        <button type="button" class="filter-btn active" data-dept="all">All</button>
        <?php foreach ($departments as $dept): ?>
            <button type="button" class="filter-btn" data-dept="<?= htmlspecialchars($dept) ?>">
                <?= htmlspecialchars($dept) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="team-grid" id="teamGrid">
        <?php foreach ($teamMembers as $member):
            $initials = teamInitials($member['name']);
            $accent   = $member['accent'];
        ?>
            <article class="team-card" data-dept="<?= htmlspecialchars($member['department']) ?>">
                <div class="member-avatar" style="background: linear-gradient(135deg, <?= htmlspecialchars($accent) ?>, #14b8a6);">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <span class="dept-badge" style="background: <?= htmlspecialchars($accent) ?>18; color: <?= htmlspecialchars($accent) ?>;">
                    <?= htmlspecialchars($member['department']) ?>
                </span>
                <h3><?= htmlspecialchars($member['name']) ?></h3>
                <div class="member-role"><?= htmlspecialchars($member['role']) ?></div>
                <p class="bio"><?= htmlspecialchars($member['bio']) ?></p>
                <a href="mailto:<?= htmlspecialchars($member['email']) ?>" class="member-email">
                    <i class="bi bi-envelope"></i> Contact
                </a>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="section-head">
        <div>
            <h2>What drives us</h2>
            <p>The values that guide how we build and grow</p>
        </div>
    </div>

    <div class="values-grid">
        <?php foreach ($values as $value): ?>
            <div class="value-card">
                <div class="value-icon"><i class="bi <?= htmlspecialchars($value['icon']) ?>"></i></div>
                <div>
                    <h4><?= htmlspecialchars($value['title']) ?></h4>
                    <p><?= htmlspecialchars($value['text']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="team-cta">
        <h2>Want to make an impact?</h2>
        <p>Explore community programmes near you or share feedback to help us improve.</p>
        <div class="cta-actions">
            <a href="services.php" class="btn-primary-custom">
                <i class="bi bi-grid"></i> Browse Services
            </a>
            <a href="user_feedback.php" class="btn-outline-custom">
                <i class="bi bi-chat-dots"></i> Give Feedback
            </a>
        </div>
    </section>

</div>

<?php include '../includes/footer.php'; ?>

<script>
(function () {
    const buttons = document.querySelectorAll('#deptFilter .filter-btn');
    const cards = document.querySelectorAll('.team-card');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const dept = btn.dataset.dept;

            buttons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            cards.forEach(function (card) {
                const match = dept === 'all' || card.dataset.dept === dept;
                card.classList.toggle('hidden', !match);
            });
        });
    });
})();
</script>

</body>
</html>

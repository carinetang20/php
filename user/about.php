<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$totalUsers    = (int) ($conn->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0] ?? 0);
$totalServices = (int) ($conn->query("SELECT COUNT(*) FROM services")->fetch_row()[0] ?? 0);
$totalRequests = (int) ($conn->query("SELECT COUNT(*) FROM requests")->fetch_row()[0] ?? 0);
$totalApproved = (int) ($conn->query("SELECT COUNT(*) FROM requests WHERE status='approved'")->fetch_row()[0] ?? 0);

$values = [
    [
        'icon' => 'bi-heart',
        'title' => 'Compassion First',
        'text' => 'Every feature we build starts with empathy — making help accessible to those who need it most.',
    ],
    [
        'icon' => 'bi-shield-check',
        'title' => 'Trust & Safety',
        'text' => 'Verified programmes, transparent processes, and a community built on mutual respect.',
    ],
    [
        'icon' => 'bi-people',
        'title' => 'Inclusive by Design',
        'text' => 'Open to everyone regardless of background, age, or experience level.',
    ],
    [
        'icon' => 'bi-lightning',
        'title' => 'Real Impact',
        'text' => 'From local clean-ups to food drives — measurable change in neighbourhoods across Malaysia.',
    ],
];

$milestones = [
    ['year' => '2024', 'title' => 'The Idea', 'text' => 'Community Connect began as a student project to bridge volunteers with local service programmes.'],
    ['year' => '2025', 'title' => 'First Launch', 'text' => 'Our platform went live with core features: service browsing, request management, and admin oversight.'],
    ['year' => '2026', 'title' => 'Growing Together', 'text' => 'Expanding programmes, feedback systems, and a dedicated team driving community engagement forward.'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.about-page {
    max-width: 1320px;
    margin: 0 auto;
    padding: 52px 1.25rem 0;
}

/* Hero */
.about-hero {
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 2.5rem;
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    min-height: 420px;
}

.dark-theme .about-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
}

.light-theme .about-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.08);
}

.about-hero-content {
    padding: 2.75rem 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    z-index: 2;
}

.about-hero-content::before {
    content: "";
    position: absolute;
    top: -60px;
    left: -60px;
    width: 200px;
    height: 200px;
    background: rgba(34, 197, 94, 0.15);
    filter: blur(80px);
    z-index: -1;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
    margin-bottom: 1rem;
}

.about-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.4rem;
    line-height: 1.25;
    margin-bottom: 1rem;
}

.about-hero-lead {
    font-size: 1rem;
    line-height: 1.75;
    margin-bottom: 1.75rem;
    max-width: 600px;
}

.dark-theme .about-hero-lead { color: #94a3b8; }
.light-theme .about-hero-lead { color: #64748b; }

.hero-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-primary-about,
.btn-outline-about {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.btn-primary-about {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

.btn-primary-about:hover { color: white; filter: brightness(1.05); }

.btn-outline-about {
    border: 1px solid rgba(34, 197, 94, 0.3);
    color: #22c55e;
    background: rgba(34, 197, 94, 0.08);
}

.btn-outline-about:hover {
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
}

.about-hero-visual {
    position: relative;
    min-height: 280px;
}

.about-hero-visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.about-hero-visual::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, rgba(15, 23, 42, 0.5), transparent 50%);
}

.light-theme .about-hero-visual::after {
    background: linear-gradient(to right, rgba(255, 255, 255, 0.4), transparent 40%);
}

/* Stats strip */
.stats-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 2.5rem;
}

.stat-box {
    border-radius: 16px;
    padding: 1.25rem 1rem;
    text-align: center;
    transition: 0.2s ease;
}

.dark-theme .stat-box {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .stat-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.stat-box:hover { transform: translateY(-3px); }

.stat-number {
    font-size: 1.85rem;
    font-weight: 800;
    color: #22c55e;
    line-height: 1;
    margin-bottom: 6px;
}

.stat-label {
    font-size: 0.82rem;
    font-weight: 600;
    opacity: 0.75;
}

/* Section */
.section-block {
    margin-bottom: 2.75rem;
}

.section-head {
    text-align: center;
    margin-bottom: 1.75rem;
}

.section-head h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.85rem;
    margin-bottom: 0.5rem;
    color: #22c55e;
}

.section-head p {
    max-width: 720px;
    margin: 0 auto;
    font-size: 0.95rem;
    line-height: 1.6;
}

.dark-theme .section-head p { color: #94a3b8; }
.light-theme .section-head p { color: #64748b; }

.section-divider {
    width: 48px;
    height: 3px;
    border-radius: 999px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    margin: 0 auto 1rem;
}

/* Pillars */
.pillars-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.pillar-card {
    border-radius: 18px;
    padding: 1.75rem 1.5rem;
    text-align: center;
    transition: 0.25s ease;
}

.dark-theme .pillar-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .pillar-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
}

.pillar-card:hover {
    transform: translateY(-5px);
    border-color: rgba(34, 197, 94, 0.35);
}

.pillar-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 1rem;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.pillar-card h3 {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 0.65rem;
}

.pillar-card p {
    font-size: 0.88rem;
    line-height: 1.65;
    margin: 0;
}

.dark-theme .pillar-card p { color: #94a3b8; }
.light-theme .pillar-card p { color: #64748b; }

/* Story + timeline */
.story-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    align-items: start;
}

.story-text {
    font-size: 0.95rem;
    line-height: 1.8;
}

.dark-theme .story-text { color: #cbd5e1; }
.light-theme .story-text { color: #475569; }

.story-text p { margin-bottom: 1rem; }

.story-highlight {
    border-left: 4px solid #22c55e;
    border-radius: 0 14px 14px 0;
    padding: 1rem 1.25rem;
    margin: 1.25rem 0;
    font-style: italic;
    font-size: 0.95rem;
    line-height: 1.7;
}

.dark-theme .story-highlight {
    background: rgba(34, 197, 94, 0.08);
    color: #e2e8f0;
}

.light-theme .story-highlight {
    background: rgba(34, 197, 94, 0.06);
    color: #334155;
}

.timeline {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.timeline-item {
    display: flex;
    gap: 1rem;
    padding-bottom: 1.5rem;
    position: relative;
}

.timeline-item:not(:last-child)::before {
    content: "";
    position: absolute;
    left: 19px;
    top: 40px;
    bottom: 0;
    width: 2px;
    background: rgba(34, 197, 94, 0.25);
}

.timeline-dot {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.72rem;
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

.timeline-body h4 {
    font-size: 0.95rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.timeline-body p {
    font-size: 0.85rem;
    line-height: 1.6;
    margin: 0;
}

.dark-theme .timeline-body p { color: #94a3b8; }
.light-theme .timeline-body p { color: #64748b; }

/* Values */
.values-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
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

/* CTA */
.about-cta {
    border-radius: 20px;
    padding: 2.5rem 2rem;
    text-align: center;
    margin-bottom: 2.5rem;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(20, 184, 166, 0.1));
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.about-cta h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.75rem;
    margin-bottom: 0.75rem;
    color: #22c55e;
}

.about-cta p {
    max-width: 600px;
    margin: 0 auto 1.25rem;
    font-size: 0.92rem;
    line-height: 1.6;
}

.dark-theme .about-cta p { color: #94a3b8; }
.light-theme .about-cta p { color: #64748b; }

/* Contact */
.contact-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 1rem;
}

.contact-card {
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
    text-decoration: none;
    color: inherit;
    transition: 0.2s ease;
}

.dark-theme .contact-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .contact-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.contact-card:hover {
    transform: translateY(-3px);
    border-color: rgba(34, 197, 94, 0.35);
    color: inherit;
}

.contact-card i {
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 10px;
    display: block;
}

.contact-card h4 {
    font-size: 0.9rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.contact-card span {
    font-size: 0.84rem;
}

.dark-theme .contact-card span { color: #94a3b8; }
.light-theme .contact-card span { color: #64748b; }

@media (max-width: 992px) {
    .about-hero { grid-template-columns: 1fr; }
    .about-hero-visual { min-height: 220px; order: -1; }
    .about-hero-visual::after {
        background: linear-gradient(to bottom, transparent 40%, rgba(15, 23, 42, 0.6));
    }
    .stats-strip { grid-template-columns: repeat(2, 1fr); }
    .pillars-grid { grid-template-columns: 1fr; }
    .story-layout { grid-template-columns: 1fr; }
    .values-grid { grid-template-columns: 1fr; }
    .contact-grid { grid-template-columns: 1fr; }
}

@media (max-width: 576px) {
    .about-hero-content { padding: 2rem 1.5rem; }
    .about-hero h1 { font-size: 1.85rem; }
    .stats-strip { grid-template-columns: 1fr 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="about-page">

    <section class="about-hero">
        <div class="about-hero-content">
            <span class="hero-badge"><i class="bi bi-stars"></i> About Community Connect</span>
            <h1>Connecting hearts, building stronger communities</h1>
            <p class="about-hero-lead">
                We are a digital platform that brings volunteers, local programmes, and community services together —
                making it simple to discover opportunities, apply to help, and create real change where it matters.
            </p>
            <div class="hero-actions">
                <a href="services.php" class="btn-primary-about">
                    <i class="bi bi-grid"></i> Explore Services
                </a>
                <a href="our_team.php" class="btn-outline-about">
                    <i class="bi bi-people"></i> Meet the Team
                </a>
            </div>
        </div>
        <div class="about-hero-visual">
            <img src="../uploads/community-banner.jpg" alt="Community Connect volunteers">
        </div>
    </section>

    <div class="stats-strip">
        <div class="stat-box">
            <div class="stat-number"><?= number_format($totalUsers) ?></div>
            <div class="stat-label">Community Members</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?= number_format($totalServices) ?></div>
            <div class="stat-label">Active Programmes</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?= number_format($totalRequests) ?></div>
            <div class="stat-label">Volunteer Applications</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?= number_format($totalApproved) ?></div>
            <div class="stat-label">Approved Participants</div>
        </div>
    </div>

    <section class="section-block">
        <div class="section-head">
            <div class="section-divider"></div>
            <h2>What drives us</h2>
            <p>Three pillars that guide everything we build and every programme we support.</p>
        </div>
        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon"><i class="bi bi-bullseye"></i></div>
                <h3>Our Mission</h3>
                <p>To empower communities by making volunteer services and local support easily accessible to everyone, everywhere.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class="bi bi-eye"></i></div>
                <h3>Our Vision</h3>
                <p>A connected society where neighbours help neighbours, resources are shared freely, and no one is left behind.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class="bi bi-rocket-takeoff"></i></div>
                <h3>Our Goal</h3>
                <p>To create a simple, fast, and reliable platform that turns community engagement from an idea into everyday action.</p>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="section-head">
            <div class="section-divider"></div>
            <h2>Our story</h2>
            <p>From a classroom idea to a platform serving real communities.</p>
        </div>
        <div class="story-layout">
            <div class="story-text">
                <p>
                    Community Connect started with a simple question: what if people in a neighbourhood could easily
                    request help, share resources, and stay informed — all in one place?
                </p>
                <div class="story-highlight">
                    "We believed technology should bring people closer, not push them apart. That belief became Community Connect."
                </div>
                <p>
                    From that idea, we built a system that bridges gaps between individuals, volunteers, and local service
                    providers. Today, we continue to grow with one goal in mind: making communities stronger, safer, and more united.
                </p>
            </div>
            <div class="timeline">
                <?php foreach ($milestones as $item): ?>
                    <div class="timeline-item">
                        <div class="timeline-dot"><?= htmlspecialchars($item['year']) ?></div>
                        <div class="timeline-body">
                            <h4><?= htmlspecialchars($item['title']) ?></h4>
                            <p><?= htmlspecialchars($item['text']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="section-head">
            <div class="section-divider"></div>
            <h2>Our values</h2>
            <p>The principles behind every decision we make.</p>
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
    </section>

    <section class="about-cta">
        <h2>Ready to make a difference?</h2>
        <p>Join hundreds of volunteers already contributing to programmes across our community. Your next opportunity is one click away.</p>
        <div class="hero-actions" style="justify-content:center;">
            <a href="services.php" class="btn-primary-about">
                <i class="bi bi-hand-index"></i> Join a Programme
            </a>
            <a href="contact_us.php" class="btn-outline-about">
                <i class="bi bi-envelope"></i> Get in Touch
            </a>
        </div>
    </section>

    <section class="section-block">
        <div class="section-head">
            <div class="section-divider"></div>
            <h2>Contact us</h2>
            <p>Have questions or want to partner with us? We'd love to hear from you.</p>
        </div>
        <div class="contact-grid">
            <a href="tel:0122324353" class="contact-card">
                <i class="bi bi-telephone"></i>
                <h4>Phone</h4>
                <span>012-2324353</span>
            </a>
            <a href="mailto:jay@gmail.com" class="contact-card">
                <i class="bi bi-envelope"></i>
                <h4>Email</h4>
                <span>jay@gmail.com</span>
            </a>
            <a href="contact_us.php" class="contact-card">
                <i class="bi bi-chat-dots"></i>
                <h4>Contact Form</h4>
                <span>Send us a message</span>
            </a>
        </div>
    </section>

</div>

<?php include "../includes/footer.php"; ?>

</body>
</html>

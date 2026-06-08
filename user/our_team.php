<?php
session_start();
if (!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";
include "user_sidebar.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);


$team_members = [
    [
        "name"    => "Carine Tang",
        "role"    => "Project Lead",
        "bio"     => "Oversees community outreach and coordinates all service programs across the platform.",
        "avatar"  => "../images/team/amirah.jpg",
        "socials" => ["linkedin" => "#", "twitter" => "#", "envelope" => "mailto:amirah@example.com"],
        "badge"   => "Leadership",
        "badge_color" => "#22c55e",
    ],
    [
        "name"    => "Chong Jay",
        "role"    => "Backend Developer",
        "bio"     => "Builds and maintains the server infrastructure powering Community Connect.",
        "avatar"  => "../images/team/daniel.jpg",
        "socials" => ["github" => "#", "linkedin" => "#", "envelope" => "mailto:daniel@example.com"],
        "badge"   => "Engineering",
        "badge_color" => "#3b82f6",
    ],
    [
        "name"    => "Lee Marcus",
        "role"    => "UI/UX Designer",
        "bio"     => "Crafts beautiful, accessible interfaces that make community services easy to navigate.",
        "avatar"  => "../images/team/priya.jpg",
        "socials" => ["dribbble" => "#", "linkedin" => "#", "envelope" => "mailto:priya@example.com"],
        "badge"   => "Design",
        "badge_color" => "#a855f7",
    ],
    [
        "name"    => "Elisha Lim Xing Yew",
        "role"    => "Community Manager",
        "bio"     => "Engages volunteers, moderates programs, and ensures every member feels welcome.",
        "avatar"  => "../images/team/hassan.jpg",
        "socials" => ["twitter" => "#", "linkedin" => "#", "envelope" => "mailto:hassan@example.com"],
        "badge"   => "Community",
        "badge_color" => "#f59e0b",
    ],
    [
        "name"    => "Choi Kai Xuan",
        "role"    => "Frontend Developer",
        "bio"     => "Translates designs into pixel-perfect, responsive experiences for all devices.",
        "avatar"  => "../images/team/mei.jpg",
        "socials" => ["github" => "#", "linkedin" => "#", "envelope" => "mailto:mei@example.com"],
        "badge"   => "Engineering",
        "badge_color" => "#3b82f6",
    ],
    [
        "name"    => "Zachary Ng Yie Jie",
        "role"    => "Data Analyst",
        "bio"     => "Turns service participation data into actionable insights that improve our programs.",
        "avatar"  => "../images/team/raj.jpg",
        "socials" => ["linkedin" => "#", "envelope" => "mailto:raj@example.com"],
        "badge"   => "Analytics",
        "badge_color" => "#14b8a6",
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team - Community Connect</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: #22c55e; border-radius: 10px; }

        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        .main-content {
            margin-left: 260px;
            width: calc(100vw - 260px);
            min-height: 100vh;
            padding: 30px;
            box-sizing: border-box;
            overflow-x: hidden;
            transition: all 0.3s ease;
        }
        .main-content.full { margin-left: 0; width: 100vw; }

        /* ── Themes ── */
        .dark-theme {
            background: radial-gradient(circle at top left, #0f172a, #020617);
            color: white;
        }
        .light-theme {
            background: linear-gradient(135deg, #ecfdf5, #f0fdf4);
            color: #0f172a;
        }

        /* ── Hero Header ── */
        .team-header {
            border-radius: 30px;
            padding: 55px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            transition: 0.35s ease;
        }
        .dark-theme .team-header {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 20px 50px rgba(0,0,0,0.35);
        }
        .light-theme .team-header {
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(15,23,42,0.06);
            box-shadow: 0 20px 50px rgba(15,23,42,0.08);
        }

        .team-header::before {
            content: "";
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            background: rgba(34,197,94,0.25);
            filter: blur(110px);
            z-index: 1;
        }
        .team-header::after {
            content: "";
            position: absolute;
            bottom: -60px; left: -60px;
            width: 200px; height: 200px;
            background: rgba(20,184,166,0.2);
            filter: blur(80px);
            z-index: 1;
        }
        .team-header .inner { position: relative; z-index: 2; }

        .team-header h1 {
            font-family: 'Pacifico', cursive;
            font-size: 2.8rem;
            line-height: 1.2;
        }
        .team-header p { font-size: 1.1rem; opacity: 0.85; max-width: 550px; }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .hero-badge i { margin-right: 8px; }
        .dark-theme .hero-badge {
            background: rgba(34,197,94,0.15);
            color: #bbf7d0;
            border: 1px solid rgba(34,197,94,0.25);
        }
        .light-theme .hero-badge {
            background: rgba(34,197,94,0.12);
            color: #15803d;
            border: 1px solid rgba(34,197,94,0.18);
        }

        /* ── Stats Strip ── */
        .stats-strip {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 35px;
        }
        .stat-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: 0.3s;
        }
        .stat-pill:hover { transform: translateY(-3px); }
        .dark-theme .stat-pill {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }
        .light-theme .stat-pill {
            background: white;
            border: 1px solid rgba(15,23,42,0.06);
            color: #0f172a;
            box-shadow: 0 6px 20px rgba(15,23,42,0.06);
        }
        .stat-pill .pill-num { color: #22c55e; font-size: 1.2rem; }

        /* ── Section title ── */
        .section-label {
            text-align: center;
            margin-bottom: 40px;
        }
        .section-label span {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #22c55e;
            font-size: 0.85rem;
        }
        .section-label h2 { font-size: 2rem; font-weight: 800; margin-top: 8px; }

        /* ── Team Cards ── */
        .team-card {
            border-radius: 28px;
            padding: 32px 28px;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.35s ease;
            cursor: default;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
        .team-card.show { opacity: 1; transform: translateY(0); }
        .team-card:hover { transform: translateY(-10px); }

        .dark-theme .team-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            color: white;
        }
        .light-theme .team-card {
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(15,23,42,0.06);
            box-shadow: 0 15px 35px rgba(15,23,42,0.08);
            color: #0f172a;
        }

        /* card glow on hover */
        .team-card::before {
            content: "";
            position: absolute;
            top: -60px; left: 50%;
            transform: translateX(-50%);
            width: 160px; height: 160px;
            border-radius: 50%;
            background: var(--card-glow, rgba(34,197,94,0.25));
            filter: blur(50px);
            opacity: 0;
            transition: opacity 0.4s;
            z-index: 0;
        }
        .team-card:hover::before { opacity: 1; }

        .team-card > * { position: relative; z-index: 1; }

        /* Avatar */
        .avatar-wrapper {
            position: relative;
            width: 110px;
            height: 110px;
            margin: 0 auto 20px;
        }
        .avatar-ring {
            position: absolute;
            inset: -5px;
            border-radius: 50%;
            background: conic-gradient(#22c55e, #14b8a6, #22c55e);
            animation: spinRing 6s linear infinite;
            z-index: 0;
        }
        @keyframes spinRing {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        .avatar-img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            position: relative;
            z-index: 1;
            border: 4px solid transparent;
            background-clip: padding-box;
        }
        .avatar-fallback {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            font-weight: 800;
            color: white;
            position: relative;
            z-index: 1;
        }

        /* Role badge */
        .role-badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            border: 1px solid;
        }

        .team-card h5 { font-size: 1.2rem; font-weight: 800; margin-bottom: 6px; }
        .team-card .bio {
            font-size: 0.9rem;
            opacity: 0.72;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Social links */
        .social-links {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .social-btn {
            width: 38px; height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1rem;
            transition: 0.3s;
        }
        .dark-theme .social-btn {
            background: rgba(255,255,255,0.08);
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .light-theme .social-btn {
            background: #f1f5f9;
            color: #0f172a;
            border: 1px solid rgba(15,23,42,0.06);
        }
        .social-btn:hover {
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            color: white;
            border-color: transparent;
            transform: translateY(-3px) scale(1.1);
        }

        /* Divider line */
        .team-divider {
            width: 40px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, #22c55e, #14b8a6);
            margin: 0 auto 16px;
        }

        /* ── Values Section ── */
        .values-section { margin: 60px 0; }
        .value-card {
            border-radius: 24px;
            padding: 30px;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        .value-card.show { opacity: 1; transform: translateY(0); }
        .dark-theme .value-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.07);
        }
        .light-theme .value-card {
            background: rgba(255,255,255,0.85);
            border: 1px solid rgba(15,23,42,0.06);
            box-shadow: 0 10px 30px rgba(15,23,42,0.06);
        }
        .value-icon {
            width: 60px; height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 18px;
            background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(20,184,166,0.2));
            color: #22c55e;
        }
        .value-card h6 { font-size: 1rem; font-weight: 800; margin-bottom: 8px; }
        .value-card p  { font-size: 0.88rem; opacity: 0.7; line-height: 1.6; }

        /* ── CTA ── */
        .cta-section {
            border-radius: 30px;
            padding: 55px;
            text-align: center;
            margin: 20px 0 40px;
            position: relative;
            overflow: hidden;
        }
        .dark-theme .cta-section {
            background: rgba(34,197,94,0.07);
            border: 1px solid rgba(34,197,94,0.15);
        }
        .light-theme .cta-section {
            background: rgba(34,197,94,0.06);
            border: 1px solid rgba(34,197,94,0.12);
        }
        .cta-section::before {
            content: "";
            position: absolute;
            top: -100px; left: 50%;
            transform: translateX(-50%);
            width: 400px; height: 300px;
            background: radial-gradient(circle, rgba(34,197,94,0.18), transparent 70%);
            filter: blur(40px);
        }
        .cta-section > * { position: relative; z-index: 1; }
        .cta-section h2 { font-size: 2rem; font-weight: 800; margin-bottom: 12px; }
        .cta-section p  { opacity: 0.8; margin-bottom: 28px; }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: 15px;
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            color: white;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            border: none;
        }
        .btn-primary-custom:hover { transform: translateY(-3px); color: white; box-shadow: 0 12px 30px rgba(34,197,94,0.35); }

        .btn-outline-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: 15px;
            background: transparent;
            color: #22c55e;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            border: 1.5px solid rgba(34,197,94,0.35);
        }
        .btn-outline-custom:hover {
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            color: white;
            border-color: transparent;
            transform: translateY(-3px);
        }

        /* ── Top buttons ── */
        .dashboard-top {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
            gap: 15px;
        }
        .top-btn {
            width: 55px; height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            text-decoration: none;
            transition: 0.35s ease;
        }
        .top-btn:hover { transform: translateY(-4px) scale(1.03); }
        .dark-theme .top-btn {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            color: white;
        }
        .light-theme .top-btn {
            background: white;
            border: 1px solid rgba(15,23,42,0.06);
            color: #0f172a;
            box-shadow: 0 10px 25px rgba(15,23,42,0.06);
        }

        /* ── Responsive ── */
        @media (max-width: 1024px) {
            .main-content { margin-left: 0; width: 100vw; padding: 20px; }
            .team-header { padding: 35px; }
            .team-header h1 { font-size: 2rem; }
        }
        @media (max-width: 768px) {
            .team-header { padding: 25px; }
            .team-header h1 { font-size: 1.6rem; }
            .cta-section { padding: 35px 20px; }
        }
        @media (max-width: 576px) {
            .main-content { padding: 15px; }
            .stats-strip { gap: 10px; }
            .cta-section h2 { font-size: 1.5rem; }
        }
    </style>
</head>

<body class="<?= htmlspecialchars(trim(bodyTheme($theme))) ?>">

<div class="main-content">
<div class="container-fluid py-4">

    <!-- Top Buttons -->
    <div class="dashboard-top">
        <a href="user_notifications.php" class="top-btn" title="Notifications">
            <i class="bi bi-bell"></i>
        </a>
        <a href="user_dashboard.php" class="top-btn" title="Back to Dashboard">
            <i class="bi bi-house"></i>
        </a>
    </div>

    <!-- Hero Header -->
    <div class="team-header">
        <div class="inner">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="hero-badge">
                        <i class="bi bi-people-fill"></i>
                        Meet the Crew
                    </span>
                    <h1 class="mt-3">The People Behind<br>Community Connect</h1>
                    <p class="mt-3">
                        We're a passionate team dedicated to making community services accessible, meaningful, and impactful for everyone. Every feature you use was built with care by these folks.
                    </p>
                    <div class="stats-strip">
                        <div class="stat-pill">
                            <span class="pill-num"><?= count($team_members) ?></span>
                            <span>Team Members</span>
                        </div>
                        <div class="stat-pill">
                            <span class="pill-num">3</span>
                            <span>Departments</span>
                        </div>
                        <div class="stat-pill">
                            <span class="pill-num">2+</span>
                            <span>Years Active</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <!-- Floating avatar cluster -->
                    <div style="position:relative;height:240px;display:flex;align-items:center;justify-content:center;">
                        <div style="position:absolute;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(34,197,94,0.35) 0%,transparent 70%);filter:blur(40px);animation:pulseGlow 4s ease-in-out infinite;"></div>
                        <div style="display:grid;grid-template-columns:repeat(3,70px);gap:12px;position:relative;z-index:2;">
                            <?php foreach (array_slice($team_members, 0, 6) as $i => $m):
                                $initials = strtoupper(substr($m['name'],0,1));
                                $colors   = ['#22c55e','#3b82f6','#a855f7','#f59e0b','#14b8a6','#ef4444'];
                                $bg = $colors[$i % count($colors)];
                            ?>
                            <div style="width:70px;height:70px;border-radius:50%;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.3rem;color:white;border:3px solid rgba(255,255,255,0.15);animation:floatImg<?= $i ?> <?= 3+$i*0.4 ?>s ease-in-out infinite;box-shadow:0 8px 20px rgba(0,0,0,0.2);">
                                <?= $initials ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Grid -->
    <div class="section-label">
        <span>Our People</span>
        <h2>The Dream Team</h2>
    </div>

    <div class="row g-4">
        <?php foreach ($team_members as $i => $member):
            $initials = implode('', array_map(fn($w) => strtoupper($w[0]), explode(' ', $member['name'])));
            $gradients = [
                ['#22c55e','#14b8a6'],
                ['#3b82f6','#6366f1'],
                ['#a855f7','#ec4899'],
                ['#f59e0b','#ef4444'],
                ['#14b8a6','#06b6d4'],
                ['#10b981','#22c55e'],
            ];
            [$g1,$g2] = $gradients[$i % count($gradients)];
            $bc = $member['badge_color'];
        ?>
        <div class="col-xl-4 col-md-6">
            <div class="team-card" style="--card-glow: <?= $bc ?>33;" data-delay="<?= $i * 100 ?>">

                <!-- Avatar -->
                <div class="avatar-wrapper">
                    <div class="avatar-ring"></div>
                    <?php if (!empty($member['avatar'])): ?>
                        <img src="<?= htmlspecialchars($member['avatar']) ?>"
                             alt="<?= htmlspecialchars($member['name']) ?>"
                             class="avatar-img"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="avatar-fallback" style="display:none;background:linear-gradient(135deg,<?= $g1 ?>,<?= $g2 ?>);"><?= $initials ?></div>
                    <?php else: ?>
                        <div class="avatar-fallback" style="background:linear-gradient(135deg,<?= $g1 ?>,<?= $g2 ?>);"><?= $initials ?></div>
                    <?php endif; ?>
                </div>

                <!-- Role badge -->
                <span class="role-badge" style="background:<?= $bc ?>22;color:<?= $bc ?>;border-color:<?= $bc ?>44;">
                    <?= htmlspecialchars($member['badge']) ?>
                </span>

                <h5><?= htmlspecialchars($member['name']) ?></h5>
                <div class="team-divider"></div>
                <p class="bio"><?= htmlspecialchars($member['bio']) ?></p>

                <!-- Socials -->
                <div class="social-links">
                    <?php foreach ($member['socials'] as $icon => $url): ?>
                    <a href="<?= htmlspecialchars($url) ?>" class="social-btn" target="_blank" title="<?= ucfirst($icon) ?>">
                        <i class="bi bi-<?= htmlspecialchars($icon) ?>"></i>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Role text under divider -->
                <p class="mt-3 mb-0" style="font-size:0.82rem;opacity:0.5;font-weight:600;letter-spacing:1px;text-transform:uppercase;">
                    <?= htmlspecialchars($member['role']) ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Values Section -->
    <div class="values-section">
        <div class="section-label">
            <span>What Drives Us</span>
            <h2>Our Core Values</h2>
        </div>

        <div class="row g-4">
            <?php
            $values = [
                ["icon" => "bi-heart-fill",       "title" => "Community First",    "desc" => "Every decision we make starts with the question: how does this help our community members?"],
                ["icon" => "bi-shield-check",      "title" => "Trust & Safety",     "desc" => "We maintain a secure, inclusive environment where everyone feels respected and protected."],
                ["icon" => "bi-lightning-charge",  "title" => "Always Improving",   "desc" => "We constantly iterate on our platform based on real feedback from the people who use it."],
                ["icon" => "bi-people",            "title" => "Collaboration",      "desc" => "Great work comes from diverse perspectives — we build together and celebrate shared wins."],
            ];
            foreach ($values as $j => $v):
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="value-card" data-delay-val="<?= $j * 100 ?>">
                    <div class="value-icon">
                        <i class="bi <?= $v['icon'] ?>"></i>
                    </div>
                    <h6><?= $v['title'] ?></h6>
                    <p><?= $v['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- CTA -->
    <div class="cta-section">
        <h2>Want to Make an Impact?</h2>
        <p>Join our community and be part of something meaningful.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="services.php" class="btn-primary-custom">
                <i class="bi bi-grid-1x2"></i> Browse Services
            </a>
            <a href="user_feedback.php" class="btn-outline-custom">
                <i class="bi bi-chat-dots"></i> Share Feedback
            </a>
        </div>
    </div>

</div>
<?php include "../includes/footer.html"; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Reveal team cards with staggered delay
function revealCards() {
    document.querySelectorAll(".team-card").forEach(card => {
        const delay = parseInt(card.dataset.delay || 0);
        setTimeout(() => card.classList.add("show"), delay);
    });
    document.querySelectorAll(".value-card").forEach(card => {
        const delay = parseInt(card.dataset.delayVal || 0) + 300;
        setTimeout(() => card.classList.add("show"), delay);
    });
}

window.addEventListener("load", revealCards);

// CSS keyframes for float animations (injected dynamically per card)
(function() {
    const style = document.createElement('style');
    let css = `
        @keyframes pulseGlow {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.08); }
            100% { transform: scale(1); }
        }
    `;
    for (let i = 0; i < 6; i++) {
        const offset = (i % 2 === 0 ? -12 : 10) + (i * 2);
        css += `
        @keyframes floatImg${i} {
            0%   { transform: translateY(0px); }
            50%  { transform: translateY(${offset}px); }
            100% { transform: translateY(0px); }
        }`;
    }
    style.textContent = css;
    document.head.appendChild(style);
})();
</script>

</body>
</html>

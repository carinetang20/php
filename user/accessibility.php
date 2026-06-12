<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accessibility Statement | Community Connect</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#ecfdf5,#f0fdf4);
    min-height:100vh;
}

.page-wrapper{
    max-width:1100px;
    margin:50px auto;
    padding:20px;
}

/* ==========================
   BACK BUTTON
========================== */

.back-btn{
    width:55px;
    height:55px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:1.2rem;
    transition:.3s ease;
}

.dark-theme .back-btn{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    color:white;
}

.light-theme .back-btn{
    background:white;
    border:1px solid rgba(15,23,42,.08);
    color:#0f172a;
    box-shadow:0 10px 25px rgba(15,23,42,.08);
}

.back-btn:hover{
    transform:translateY(-3px);
}

/* ==========================
   HERO CARD
========================== */

.hero-card{
    background:rgba(255,255,255,0.88);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    border-radius:30px;
    border:1px solid rgba(15,23,42,.05);

    box-shadow:0 20px 50px rgba(15,23,42,.08);

    padding:50px;
    margin-bottom:30px;

    position:relative;
    overflow:hidden;
}

.hero-card::before{
    content:'';
    position:absolute;

    top:-100px;
    right:-100px;

    width:300px;
    height:300px;

    border-radius:50%;

    background:rgba(34,197,94,.18);

    filter:blur(90px);
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;

    background:rgba(34,197,94,.12);
    color:#15803d;

    padding:10px 18px;

    border-radius:999px;

    font-size:.85rem;
    font-weight:700;
}

.hero-card h1{
    font-size:3rem;
    font-weight:800;
    margin-top:15px;
}

.hero-card p{
    color:#64748b;
    max-width:700px;
    margin-top:15px;
    line-height:1.8;
}

/* ==========================
   ACCESSIBILITY CARD
========================== */

.access-card{
    padding:40px;
    border-radius:30px;
    transition:.3s ease;
}

.access-section{
    padding:28px;
    border-radius:24px;
    margin-bottom:20px;
    transition:.3s ease;
}

.access-section:hover{
    transform:translateY(-5px);
}

.section-icon{
    width:60px;
    height:60px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:1.4rem;

    margin-bottom:18px;
}

.access-section h4{
    font-weight:700;
    margin-bottom:15px;
}

.access-section p{
    line-height:1.8;
    margin-bottom:12px;
}

.access-section ul{
    margin-top:12px;
    padding-left:20px;
}

.access-section li{
    margin-bottom:8px;
}

.highlight-box{
    padding:28px;
    border-radius:24px;
    margin-top:30px;
}

.highlight-box h5{
    font-weight:700;
    margin-bottom:12px;
}

.footer-note{
    text-align:center;
    margin-top:30px;
    font-size:.95rem;
}

/* ==========================
   DARK THEME
========================== */

.dark-theme .hero-card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.dark-theme .hero-card h1{
    color:white;
}

.dark-theme .hero-card p{
    color:rgba(255,255,255,.8);
}

.dark-theme .access-card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.dark-theme .access-section{
    background:rgba(255,255,255,.03);
    border:1px solid rgba(255,255,255,.06);
}

.dark-theme .access-section:hover{
    border-color:rgba(34,197,94,.35);

    box-shadow:
        0 15px 35px rgba(34,197,94,.15),
        0 0 20px rgba(34,197,94,.08);
}

.dark-theme .section-icon{
    background:rgba(34,197,94,.12);
    border:1px solid rgba(34,197,94,.25);
    color:#4ade80;
}

.dark-theme .access-section h4{
    color:white;
}

.dark-theme .access-section p,
.dark-theme .access-section li{
    color:rgba(255,255,255,.8);
}

.dark-theme .highlight-box{
    background:rgba(34,197,94,.08);
    border:1px solid rgba(34,197,94,.18);
}

.dark-theme .highlight-box h5{
    color:#4ade80;
}

.dark-theme .highlight-box p{
    color:rgba(255,255,255,.8);
}

.dark-theme .footer-note{
    color:rgba(255,255,255,.7);
}

/* ==========================
   LIGHT THEME
========================== */

.light-theme .access-card{
    background:rgba(255,255,255,.92);
    border:1px solid rgba(15,23,42,.08);

    box-shadow:
        0 20px 40px rgba(15,23,42,.08);
}

.light-theme .access-section{
    background:rgba(248,250,252,.9);
    border:1px solid rgba(15,23,42,.06);
}

.light-theme .access-section:hover{
    border-color:rgba(34,197,94,.25);

    box-shadow:
        0 15px 35px rgba(34,197,94,.12),
        0 0 20px rgba(34,197,94,.05);
}

.light-theme .section-icon{
    background:rgba(34,197,94,.08);
    border:1px solid rgba(34,197,94,.18);
    color:#16a34a;
}

.light-theme .access-section h4{
    color:#0f172a;
}

.light-theme .access-section p,
.light-theme .access-section li{
    color:#475569;
}

.light-theme .highlight-box{
    background:rgba(34,197,94,.06);
    border:1px solid rgba(34,197,94,.15);
}

.light-theme .highlight-box h5{
    color:#16a34a;
}

.light-theme .highlight-box p{
    color:#475569;
}

.light-theme .footer-note{
    color:#64748b;
}

/* ==========================
   RESPONSIVE
========================== */

@media(max-width:768px){

    .hero-card{
        padding:30px;
    }

    .hero-card h1{
        font-size:2.2rem;
    }

    .access-card{
        padding:25px;
    }

    .access-section{
        padding:20px;
    }

    .section-icon{
        width:55px;
        height:55px;
        font-size:1.2rem;
    }

    .access-section h4{
        font-size:1.1rem;
    }
}
</style>
</head>
<body>
<!-- Back Button -->
    <a href="user_dashboard.php" class="back-btn ms-5 mt-5">
        <i class="bi bi-arrow-left"></i>
    </a>
<div class="page-wrapper">

    

    <!-- Hero -->
    <div class="hero-card">

        <span class="hero-badge">
            <i class="bi bi-universal-access"></i>
            Inclusive Access
        </span>

        <h1>Accessibility Statement</h1>

        <p>
            Community Connect is committed to ensuring that our platform is
            accessible to all users, including individuals with disabilities.
            We continually work to improve usability, accessibility, and
            inclusiveness across our website and services.
        </p>

    </div>

    <!-- Main Content -->
    <div class="access-card">

        <div class="access-section">
            <div class="section-icon">
                <i class="bi bi-people"></i>
            </div>

            <h4>Our Commitment</h4>

            <p>
                We believe that everyone should have equal access to
                information, services, and opportunities provided through
                Community Connect. Our goal is to create an inclusive
                digital environment that can be used by as many people
                as possible regardless of ability.
            </p>
        </div>

        <div class="access-section">
            <div class="section-icon">
                <i class="bi bi-check2-circle"></i>
            </div>

            <h4>Accessibility Features</h4>

            <p>
                Community Connect includes accessibility-focused features
                designed to improve the user experience.
            </p>

            <ul>
                <li>Responsive layouts for mobile and desktop devices.</li>
                <li>Clear navigation and consistent page structure.</li>
                <li>Readable typography and adequate spacing.</li>
                <li>Keyboard-accessible navigation where possible.</li>
                <li>High-contrast design elements for improved visibility.</li>
                <li>Meaningful labels for forms and interactive elements.</li>
            </ul>
        </div>

        <div class="access-section">
            <div class="section-icon">
                <i class="bi bi-keyboard"></i>
            </div>

            <h4>Keyboard Accessibility</h4>

            <p>
                We strive to ensure that essential functions of the platform
                can be accessed using only a keyboard. Users should be able
                to navigate forms, menus, and buttons without relying solely
                on a mouse or touch device.
            </p>
        </div>

        <div class="access-section">
            <div class="section-icon">
                <i class="bi bi-eye"></i>
            </div>

            <h4>Visual Accessibility</h4>

            <p>
                Our interface is designed with readability in mind. We aim
                to maintain sufficient colour contrast, scalable layouts,
                and clear visual indicators to help users interact with
                content effectively.
            </p>
        </div>

        <div class="access-section">
            <div class="section-icon">
                <i class="bi bi-tools"></i>
            </div>

            <h4>Continuous Improvement</h4>

            <p>
                Accessibility is an ongoing effort. We regularly review our
                platform and identify opportunities to improve accessibility,
                usability, and compatibility with assistive technologies.
            </p>
        </div>

        <div class="access-section">
            <div class="section-icon">
                <i class="bi bi-chat-dots"></i>
            </div>

            <h4>Feedback and Assistance</h4>

            <p>
                If you encounter any accessibility barriers while using
                Community Connect, or if you have suggestions on how we
                can improve accessibility, please contact our support team.
            </p>

            <p>
                Your feedback helps us make Community Connect more inclusive
                and accessible for everyone.
            </p>
        </div>

        <div class="highlight-box">
            <h5>
                <i class="bi bi-heart me-2"></i>
                Accessibility Matters
            </h5>

            <p class="mb-0">
                Community Connect is dedicated to creating a welcoming,
                inclusive, and accessible digital experience for all users.
                We value diversity and continually strive to improve
                accessibility across our platform.
            </p>
        </div>

    </div>

    <div class="footer-note">
        Last Updated: <?= date('d F Y') ?>
    </div>

</div>

</body>
</html>
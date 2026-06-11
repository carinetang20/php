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
    color:#0f172a;
}

.page-wrapper{
    max-width:1100px;
    margin:50px auto;
    padding:20px;
}


.hero-card,
.access-card,
.access-section,
.highlight-box,
.back-btn {
    transition: all 0.3s ease;
}



/* Hero Card */
.hero-card {
    border-radius: 28px;
    padding: 50px 40px;
    margin-bottom: 35px;
    text-align: center;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 20px;
}

.hero-card h1 {
    font-size: 2.6rem;
    font-weight: 800;
    margin-bottom: 15px;
}

.hero-card p {
    max-width: 700px;
    margin: auto;
    font-size: 1.05rem;
    line-height: 1.8;
}

/* Main Card */
.access-card {
    border-radius: 28px;
    padding: 40px;
}

/* Sections */
.access-section {
    border-radius: 20px;
    padding: 28px;
    margin-bottom: 24px;
}

.section-icon {
    width: 60px;
    height: 60px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 18px;
}

.access-section h4 {
    font-weight: 700;
    margin-bottom: 15px;
}

.access-section p,
.access-section li {
    line-height: 1.8;
}

.access-section ul {
    margin-top: 12px;
    padding-left: 20px;
}

/* Highlight Box */
.highlight-box {
    border-radius: 24px;
    padding: 30px;
    margin-top: 10px;
}

.highlight-box h5 {
    font-weight: 700;
    margin-bottom: 12px;
}

/* Footer */
.footer-note {
    text-align: center;
    margin-top: 35px;
    font-size: 0.9rem;
}

/* =========================
   LIGHT THEME
========================= */

[data-bs-theme="light"] .back-btn {
    background: #ffffff;
    color: #2563eb;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

[data-bs-theme="light"] .back-btn:hover {
    transform: translateY(-2px);
    background: #2563eb;
    color: white;
}

[data-bs-theme="light"] .hero-card {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: white;
}

[data-bs-theme="light"] .hero-badge {
    background: rgba(255,255,255,0.18);
    color: white;
}

[data-bs-theme="light"] .access-card {
    background: #ffffff;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
}

[data-bs-theme="light"] .access-section {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
}

[data-bs-theme="light"] .section-icon {
    background: rgba(37,99,235,0.1);
    color: #2563eb;
}

[data-bs-theme="light"] .access-section h4 {
    color: #111827;
}

[data-bs-theme="light"] .access-section p,
[data-bs-theme="light"] .access-section li {
    color: #4b5563;
}

[data-bs-theme="light"] .highlight-box {
    background: linear-gradient(
        135deg,
        rgba(37,99,235,0.08),
        rgba(59,130,246,0.12)
    );
    border: 1px solid rgba(37,99,235,0.15);
}

[data-bs-theme="light"] .highlight-box h5 {
    color: #1d4ed8;
}

[data-bs-theme="light"] .highlight-box p {
    color: #4b5563;
}

[data-bs-theme="light"] .footer-note {
    color: #6b7280;
}

/* =========================
   DARK THEME
========================= */

[data-bs-theme="dark"] .back-btn {
    background: #1e293b;
    color: #60a5fa;
    border: 1px solid #334155;
}

[data-bs-theme="dark"] .back-btn:hover {
    background: #2563eb;
    color: white;
}

[data-bs-theme="dark"] .hero-card {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
}

[data-bs-theme="dark"] .hero-badge {
    background: rgba(255,255,255,0.12);
    color: white;
}

[data-bs-theme="dark"] .access-card {
    background: #0f172a;
    border: 1px solid #1e293b;
}

[data-bs-theme="dark"] .access-section {
    background: #111827;
    border: 1px solid #1f2937;
}

[data-bs-theme="dark"] .section-icon {
    background: rgba(96,165,250,0.15);
    color: #60a5fa;
}

[data-bs-theme="dark"] .access-section h4 {
    color: #f8fafc;
}

[data-bs-theme="dark"] .access-section p,
[data-bs-theme="dark"] .access-section li {
    color: #cbd5e1;
}

[data-bs-theme="dark"] .highlight-box {
    background: rgba(37,99,235,0.12);
    border: 1px solid rgba(96,165,250,0.2);
}

[data-bs-theme="dark"] .highlight-box h5 {
    color: #93c5fd;
}

[data-bs-theme="dark"] .highlight-box p {
    color: #cbd5e1;
}

[data-bs-theme="dark"] .footer-note {
    color: #94a3b8;
}

/* Responsive */
@media (max-width: 768px) {

    .hero-card {
        padding: 35px 25px;
    }

    .hero-card h1 {
        font-size: 2rem;
    }

    .access-card {
        padding: 25px;
    }

    .access-section {
        padding: 22px;
    }
}
</style>
</head>
<body>

<div class="page-wrapper">

    <!-- Back Button -->
    <a href="user_dashboard.php" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>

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
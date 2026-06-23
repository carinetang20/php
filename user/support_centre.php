<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Support Centre</title>
<style>

/* ── Layout wrapper ── */
.support-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 30px 20px 60px;
}



/* ── Hero ── */
.hero-card {
    border-radius: 28px;
    padding: 50px 40px;
    margin-bottom: 30px;
    text-align: center;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 6px 16px;
    border-radius: 50px;
    margin-bottom: 20px;
}

.hero-card h1 {
    font-size: 2.4rem;
    font-weight: 800;
    margin-bottom: 16px;
}

.hero-card p {
    max-width: 560px;
    margin: 0 auto;
    opacity: 0.75;
    line-height: 1.7;
}

/* ── Search ── */
.support-search-card {
    border-radius: 28px;
    padding: 40px;
    margin-bottom: 30px;
    text-align: center;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.support-search-card h3 {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.search-input {
    border-radius: 16px 0 0 16px !important;
    padding: 14px 18px;
    font-size: 0.95rem;
    outline: none;
    box-shadow: none !important;
}

.search-btn {
    border: none;
    padding: 0 28px;
    border-radius: 0 16px 16px 0;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-size: 1rem;
    cursor: pointer;
    transition: opacity 0.2s;
}

.search-btn:hover { opacity: 0.88; }

/* ── Category cards ── */
.support-card {
    height: 100%;
    border-radius: 28px;
    padding: 30px;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.support-card:hover {
    transform: translateY(-5px);
}

.support-icon {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    font-size: 1.5rem;
}

.support-card h5 {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.support-card p {
    opacity: 0.75;
    line-height: 1.7;
    font-size: 0.92rem;
    margin-bottom: 16px;
}

.support-link {
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    color: #22c55e;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.support-link::after {
    content: '→';
}

/* ── Quick actions ── */
.support-actions {
    border-radius: 28px;
    padding: 35px;
    margin-top: 30px;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.support-actions h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 24px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: transform 0.25s ease;
    text-align: center;
}

.action-card:hover { transform: translateY(-3px); }

.action-card i { font-size: 1.5rem; }

/* ── Contact CTA ── */
.support-contact-box {
    border-radius: 28px;
    padding: 45px 30px;
    margin-top: 30px;
    text-align: center;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.support-contact-box h4 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.support-contact-box p {
    opacity: 0.75;
    max-width: 480px;
    margin: 0 auto 20px;
    line-height: 1.7;
}

.contact-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 16px;
    text-decoration: none;
    font-weight: 600;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: opacity 0.2s;
}

.contact-btn:hover { opacity: 0.88; color: white; }

/* ── Footer note ── */
.footer-note {
    text-align: center;
    margin-top: 40px;
    font-size: 0.8rem;
    opacity: 0.45;
}

/* ════════════════════════════
   DARK THEME
════════════════════════════ */
.dark-theme .hero-card,
.dark-theme .support-search-card,
.dark-theme .support-card,
.dark-theme .support-actions,
.dark-theme .support-contact-box {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.dark-theme .hero-badge {
    background: rgba(34, 197, 94, 0.15);
    color: #4ade80;
}

.dark-theme .support-icon {
    background: rgba(34, 197, 94, 0.15);
    color: #4ade80;
}

.dark-theme .action-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.dark-theme .action-card:hover {
    background: rgba(255, 255, 255, 0.07);
}

.dark-theme .search-input {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
}

.dark-theme .search-input::placeholder { color: rgba(255, 255, 255, 0.4); }

.dark-theme .back-btn { color: rgba(255, 255, 255, 0.7); }
.dark-theme .back-btn:hover { color: white; }

/* ════════════════════════════
   LIGHT THEME
════════════════════════════ */
.light-theme .hero-card,
.light-theme .support-search-card,
.light-theme .support-card,
.light-theme .support-actions,
.light-theme .support-contact-box {
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
}

.light-theme .hero-badge {
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
}

.light-theme .support-icon {
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
}

.light-theme .action-card {
    background: #f8fafc;
    border: 1px solid rgba(15, 23, 42, 0.07);
    color: #0f172a;
}

.light-theme .action-card:hover {
    background: #f1f5f9;
}

.light-theme .search-input {
    background: white;
    border: 1px solid rgba(15, 23, 42, 0.1);
    color: #0f172a;
}

.light-theme .back-btn { color: #475569; }
.light-theme .back-btn:hover { color: #0f172a; }

</style>
</head>
<body>
<!-- Back -->
    <a href="user_dashboard.php" class="back-btn mt-5 ms-5">
        <i class="bi bi-arrow-left"></i>
    </a>
<div class="support-page">

   
    <!-- Hero -->
    <div class="hero-card">
        <span class="hero-badge">
            <i class="bi bi-headset"></i>
            Help &amp; Support
        </span>
        <h1>Support Centre</h1>
        <p>
            Need assistance? Browse help articles, find answers,
            access support resources, or contact our team for help.
        </p>
    </div>

    <!-- Search -->
    <div class="support-search-card">
        <h3>How can we help you today?</h3>
        <div class="input-group mt-3" style="max-width:560px; margin:0 auto;">
            <input type="text"
                   class="form-control search-input"
                   placeholder="Search help articles...">
            <button class="search-btn" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <!-- Categories -->
    <div class="row g-4">

        <div class="col-lg-4">
            <div class="support-card">
                <div class="support-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h5>Account Support</h5>
                <p>
                    Help with registration, login,
                    profile management and account settings.
                </p>
                <a href="#" class="support-link">Learn More</a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="support-card">
                <div class="support-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h5>Community Services</h5>
                <p>
                    Learn how to join services,
                    manage requests and participate.
                </p>
                <a href="#" class="support-link">Learn More</a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="support-card">
                <div class="support-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h5>Privacy &amp; Security</h5>
                <p>
                    Information about privacy,
                    cookies and account security.
                </p>
                <a href="#" class="support-link">Learn More</a>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="support-actions">
        <h4>Quick Actions</h4>
        <div class="row g-3">

            <div class="col-6 col-md-3">
                <a href="faq.php" class="action-card">
                    <i class="bi bi-question-circle"></i>
                    FAQ
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="contact_us.php" class="action-card">
                    <i class="bi bi-envelope"></i>
                    Contact Us
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="privacy_policy.php" class="action-card">
                    <i class="bi bi-shield-lock"></i>
                    Privacy Policy
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="cookies_policy.php" class="action-card">
                    <i class="bi bi-cookie"></i>
                    Cookies Policy
                </a>
            </div>

        </div>
    </div>

    <!-- Contact CTA -->
    <div class="support-contact-box">
        <h4>
            <i class="bi bi-chat-dots me-2"></i>
            Still Need Help?
        </h4>
        <p>
            Our support team is available to assist you with
            any questions or technical issues.
        </p>
        <a href="contact_us.php" class="contact-btn">
            <i class="bi bi-headset"></i>
            Contact Support
        </a>
    </div>

    <!-- Footer -->
    <div class="footer-note">
        Last Updated: <?= date('d F Y') ?>
    </div>

</div><!-- /support-page -->

</body>
</html>

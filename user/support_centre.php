<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html>
<head>
<style>
.action-card,
.support-card,
.support-actions,
.support-contact-box{
    border-radius:28px;
    padding:30px;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.support-search-card{
    margin-bottom:35px;
    text-align:center;
}

.search-input{
    border-radius:16px 0 0 16px;
    padding:14px;
}

.search-btn{
    border:none;
    padding:0 25px;
    border-radius:0 16px 16px 0;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.support-card{
    height:100%;
    transition:.3s ease;
}

.support-card:hover{
    transform:translateY(-5px);
}

.support-icon{
    width:70px;
    height:70px;

    border-radius:20px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:20px;

    font-size:1.5rem;
}

.support-card h5{
    font-weight:700;
}

.support-card p{
    opacity:.8;
    line-height:1.7;
}

.support-link{
    text-decoration:none;
    font-weight:600;
    color:#22c55e;
}

.support-actions{
    margin-top:40px;
}

.action-card{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;

    gap:10px;

    padding:25px;

    border-radius:20px;

    text-decoration:none;

    transition:.3s ease;
}

.action-card:hover{
    transform:translateY(-3px);
}

.action-card i{
    font-size:1.5rem;
}

.support-contact-box{
    margin-top:40px;
    text-align:center;
}

.contact-btn{
    display:inline-flex;
    align-items:center;

    padding:14px 24px;

    border-radius:16px;

    text-decoration:none;
    font-weight:600;

    margin-top:15px;

    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

/* DARK */

.dark-theme .support-search-card,
.dark-theme .support-card,
.dark-theme .support-actions,
.dark-theme .support-contact-box{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.dark-theme .support-icon{
    background:rgba(34,197,94,.15);
    color:#4ade80;
}

.dark-theme .action-card{
    background:rgba(255,255,255,.03);
    border:1px solid rgba(255,255,255,.08);
    color:white;
}

.dark-theme .search-input{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
    color:white;
}

/* LIGHT */

.light-theme .support-search-card,
.light-theme .support-card,
.light-theme .support-actions,
.light-theme .support-contact-box{
    background:rgba(255,255,255,.92);
    border:1px solid rgba(15,23,42,.08);
}

.light-theme .support-icon{
    background:rgba(34,197,94,.12);
    color:#16a34a;
}

.light-theme .action-card{
    background:#f8fafc;
    border:1px solid rgba(15,23,42,.06);
    color:#0f172a;
}

.light-theme .search-input{
    background:white;
    border:1px solid rgba(15,23,42,.08);
}
</style>
</head>
<body>
    <!-- Hero -->
      <a href="user_dashboard.php" class="back-btn ms-5 mt-5">
            <i class="bi bi-arrow-left"></i>
        </a>
<div class="hero-card">

    <span class="hero-badge">
        <i class="bi bi-headset"></i>
        Help & Support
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

    <div class="input-group mt-4">
        <input type="text"
               class="form-control search-input"
               placeholder="Search help articles...">

        <button class="search-btn">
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

            <a href="#" class="support-link">
                Learn More
            </a>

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

            <a href="#" class="support-link">
                Learn More
            </a>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="support-card">

            <div class="support-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h5>Privacy & Security</h5>

            <p>
                Information about privacy,
                cookies and account security.
            </p>

            <a href="#" class="support-link">
                Learn More
            </a>

        </div>

    </div>

</div>

<!-- Quick Actions -->

<div class="support-actions">

    <h4>Quick Actions</h4>

    <div class="row g-3 mt-2">

        <div class="col-md-3">
            <a href="faq.php" class="action-card">
                <i class="bi bi-question-circle"></i>
                FAQ
            </a>
        </div>

        <div class="col-md-3">
            <a href="contact_us.php" class="action-card">
                <i class="bi bi-envelope"></i>
                Contact Us
            </a>
        </div>

        <div class="col-md-3">
            <a href="privacy_policy.php" class="action-card">
                <i class="bi bi-shield-lock"></i>
                Privacy Policy
            </a>
        </div>

        <div class="col-md-3">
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
        <i class="bi bi-headset me-2"></i>
        Contact Support
    </a>

</div>

<div class="footer-note">
    Last Updated: <?= date('d F Y') ?>
</div>
</body>
</html>
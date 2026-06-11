<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terms & Conditions | Community Connect</title>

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


.hero-card{
    background:rgba(255,255,255,0.88);
    backdrop-filter:blur(20px);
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
   TERMS & CONDITIONS PAGE
========================== */

.terms-card{
    padding:40px;
    border-radius:30px;
    transition:0.3s ease;
}

.terms-section{
    padding:28px;
    border-radius:24px;
    margin-bottom:20px;
    transition:0.3s ease;
}

.terms-section:hover{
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

.terms-section h4{
    font-weight:700;
    margin-bottom:15px;
}

.terms-section p{
    line-height:1.8;
    margin-bottom:12px;
}

.terms-section ul{
    margin-top:12px;
    padding-left:20px;
}

.terms-section li{
    margin-bottom:8px;
}

.notice-box{
    padding:28px;
    border-radius:24px;
    margin-top:30px;
}

.notice-box h5{
    font-weight:700;
    margin-bottom:12px;
}

.footer-note{
    text-align:center;
    margin-top:30px;
    font-size:0.95rem;
}

/* ==========================
   DARK THEME
========================== */

.dark-theme .terms-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.dark-theme .terms-section{
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(255,255,255,0.06);
}

.dark-theme .terms-section:hover{
    border-color:rgba(34,197,94,0.35);
    box-shadow:
        0 15px 35px rgba(34,197,94,0.15),
        0 0 20px rgba(34,197,94,0.08);
}

.dark-theme .section-icon{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
    color:#4ade80;
}

.dark-theme .terms-section h4{
    color:white;
}

.dark-theme .terms-section p,
.dark-theme .terms-section li{
    color:rgba(255,255,255,0.8);
}

.dark-theme .notice-box{
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.18);
}

.dark-theme .notice-box h5{
    color:#4ade80;
}

.dark-theme .notice-box p{
    color:rgba(255,255,255,0.8);
}

.dark-theme .footer-note{
    color:rgba(255,255,255,0.7);
}

/* ==========================
   LIGHT THEME
========================== */

.light-theme .terms-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 20px 40px rgba(15,23,42,0.08);
}

.light-theme .terms-section{
    background:rgba(248,250,252,0.9);
    border:1px solid rgba(15,23,42,0.06);
}

.light-theme .terms-section:hover{
    border-color:rgba(34,197,94,0.25);
    box-shadow:
        0 15px 35px rgba(34,197,94,0.12),
        0 0 20px rgba(34,197,94,0.05);
}

.light-theme .section-icon{
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.18);
    color:#16a34a;
}

.light-theme .terms-section h4{
    color:#0f172a;
}

.light-theme .terms-section p,
.light-theme .terms-section li{
    color:#475569;
}

.light-theme .notice-box{
    background:rgba(34,197,94,0.06);
    border:1px solid rgba(34,197,94,0.15);
}

.light-theme .notice-box h5{
    color:#16a34a;
}

.light-theme .notice-box p{
    color:#475569;
}

.light-theme .footer-note{
    color:#64748b;
}

/* ==========================
   RESPONSIVE
========================== */

@media(max-width:768px){

    .terms-card{
        padding:25px;
    }

    .terms-section{
        padding:20px;
    }

    .section-icon{
        width:55px;
        height:55px;
        font-size:1.2rem;
    }

    .terms-section h4{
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

        <!-- Hero Section -->
    <div class="hero-card">

        <span class="hero-badge">
            <i class="bi bi-file-earmark-text"></i>
            User Agreement
        </span>

        <h1>Terms & Conditions</h1>

        <p>
            These Terms and Conditions govern your use of the Community Connect
            platform. By accessing or using our services, you agree to comply
            with and be bound by these terms.
        </p>

    </div>

    <!-- Terms Content -->
    <div class="terms-card">
        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-person-check"></i>
            </div>

            <h4>1. Acceptance of Terms</h4>
            <p>
                By registering for an account or using Community Connect,
                you acknowledge that you have read, understood, and agreed
                to these Terms and Conditions.
            </p>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-person-badge"></i>
            </div>

            <h4>2. User Accounts</h4>

            <p>
                Users are responsible for maintaining the confidentiality
                of their account credentials and for all activities that
                occur under their account.
            </p>

            <ul>
                <li>Provide accurate and complete information.</li>
                <li>Keep login credentials secure.</li>
                <li>Notify administrators of unauthorized access.</li>
                <li>Do not share accounts with others.</li>
            </ul>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h4>3. Acceptable Use</h4>

            <p>
                Users agree to use the platform responsibly and respectfully.
            </p>

            <ul>
                <li>No unlawful or fraudulent activities.</li>
                <li>No harassment, abuse, or offensive content.</li>
                <li>No attempts to disrupt system functionality.</li>
                <li>No unauthorized access to accounts or data.</li>
                <li>No distribution of malware or harmful software.</li>
            </ul>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-chat-left-text"></i>
            </div>

            <h4>4. Community Content</h4>

            <p>
                Users are responsible for content they submit, including
                comments, reports, feedback, and community contributions.
            </p>

            <p>
                Community Connect reserves the right to remove content
                that violates platform policies or community standards.
            </p>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-lock"></i>
            </div>

            <h4>5. Privacy</h4>

            <p>
                Your use of Community Connect is also governed by our
                Privacy Policy, which explains how we collect, store,
                and process personal information.
            </p>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <h4>6. Limitation of Liability</h4>

            <p>
                Community Connect shall not be held liable for any direct,
                indirect, incidental, or consequential damages arising
                from the use of the platform.
            </p>

            <p>
                While we strive to provide reliable services, we cannot
                guarantee uninterrupted availability at all times.
            </p>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-slash-circle"></i>
            </div>

            <h4>7. Account Suspension and Termination</h4>

            <p>
                We reserve the right to suspend or terminate accounts
                that violate these Terms and Conditions or engage in
                harmful activities.
            </p>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <h4>8. Changes to Terms</h4>

            <p>
                Community Connect may update these Terms and Conditions
                from time to time. Continued use of the platform after
                changes are published constitutes acceptance of the
                revised terms.
            </p>
        </div>

        <div class="terms-section">
            <div class="section-icon">
                <i class="bi bi-envelope"></i>
            </div>

            <h4>9. Contact Information</h4>

            <p>
                If you have any questions regarding these Terms and
                Conditions, please contact the Community Connect
                administration team.
            </p>
        </div>

        <div class="notice-box">
            <h5>
                <i class="bi bi-info-circle me-2"></i>
                Important Notice
            </h5>

            <p class="mb-0">
                By continuing to use Community Connect, you acknowledge
                that you have read, understood, and agreed to comply with
                these Terms and Conditions.
            </p>
        </div>

    </div>

    <div class="footer-note">
        Last Updated: <?= date('d F Y') ?>
    </div>

</div>

</body>
</html>
<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacy Policy | Community Connect</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
/* =========================
   Main Content
========================= */
.main-content{
    margin-left:260px;
    width:calc(100% - 260px);
    min-height:100vh;
}

.content-wrapper{
    padding:30px;
}

/* =========================
   Back Button
========================= */
.back-btn{
    width:55px;
    height:55px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    margin-bottom:25px;
    transition:.3s ease;
}

.back-btn:hover{
    transform:translateY(-4px);
}

.dark-theme .back-btn{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .back-btn{
    background:white;
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

/* =========================
   Hero Section
========================= */
.hero-card{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;
    text-align:center;
    position:relative;
    overflow:hidden;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.hero-card::before{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:240px;
    height:240px;
    background:rgba(34,197,94,0.25);
    border-radius:50%;
    filter:blur(100px);
}

.hero-card h1{
    font-size:2.5rem;
    font-weight:800;
    margin-top:18px;
    margin-bottom:18px;
    font-family:'Pacifico', cursive;
}

.hero-card p{
    max-width:800px;
    margin:auto;
    opacity:.85;
    line-height:1.8;
}

.dark-theme .hero-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .hero-card{
    background:rgba(255,255,255,0.88);
    border:1px solid rgba(15,23,42,0.08);
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 18px;
    border-radius:999px;
    font-size:.9rem;
    font-weight:600;
}

.dark-theme .hero-badge{
    background:rgba(34,197,94,0.15);
    border:1px solid rgba(34,197,94,0.25);
    color:#bbf7d0;
}

.light-theme .hero-badge{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.20);
    color:#15803d;
}

/* =========================
   Policy Card
========================= */
.policy-card{
    border-radius:30px;
    padding:40px;
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
}

.dark-theme .policy-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .policy-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
}

/* =========================
   Policy Sections
========================= */
.policy-section{
    padding:25px;
    border-radius:24px;
    margin-bottom:25px;
    transition:.3s ease;
}

.policy-section:hover{
    transform:translateY(-4px);
}

.dark-theme .policy-section{
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.06);
}

.light-theme .policy-section{
    background:rgba(255,255,255,0.8);
    border:1px solid rgba(15,23,42,0.06);
}

.policy-section h4{
    font-weight:700;
    margin-bottom:15px;
}

.policy-section p{
    line-height:1.8;
    opacity:.9;
}

.policy-section ul{
    margin-top:10px;
    padding-left:20px;
}

.policy-section li{
    margin-bottom:10px;
}

/* =========================
   Policy Icon
========================= */
.policy-icon{
    width:60px;
    height:60px;
    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:1.4rem;
    margin-bottom:20px;
}

.dark-theme .policy-icon{
    background:rgba(34,197,94,0.15);
    border:1px solid rgba(34,197,94,0.25);
    color:#4ade80;
}

.light-theme .policy-icon{
    background:rgba(34,197,94,0.10);
    border:1px solid rgba(34,197,94,0.20);
    color:#16a34a;
}

/* =========================
   Contact Box
========================= */
.contact-box{
    margin-top:35px;
    padding:30px;
    border-radius:24px;
    text-align:center;
}

.dark-theme .contact-box{
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.18);
}

.light-theme .contact-box{
    background:rgba(34,197,94,0.06);
    border:1px solid rgba(34,197,94,0.15);
}

.contact-box h5{
    font-weight:700;
    margin-bottom:15px;
}

.contact-box p{
    margin-bottom:20px;
    opacity:.85;
}

.contact-box button{
    border:none;
    padding:12px 24px;
    border-radius:14px;
    color:white;
    font-weight:600;
    cursor:pointer;

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    transition:.3s ease;
}

.contact-box button:hover{
    transform:translateY(-3px);
}

/* =========================
   Footer Note
========================= */
.footer-note{
    text-align:center;
    margin-top:30px;
    margin-bottom:20px;
    opacity:.7;
    font-size:.95rem;
}

/* =========================
   Responsive
========================= */
@media(max-width:992px){

    .main-content{
        margin-left:0;
        width:100%;
    }

    .hero-card{
        padding:35px;
    }

    .policy-card{
        padding:25px;
    }

    .hero-card h1{
        font-size:2rem;
    }
}

@media(max-width:576px){

    .content-wrapper{
        padding:15px;
    }

    .hero-card{
        padding:25px;
    }

    .hero-card h1{
        font-size:1.7rem;
    }

    .policy-section{
        padding:20px;
    }
}
.page-wrapper{
    max-width:900px;
    margin:50px auto;
    padding:20px;
}

</style>


</head>
<body class="<?= $theme ?>-theme">
    <a href="user_dashboard.php" class="back-btn ms-5 mt-5">
        <i class="bi bi-arrow-left"></i>
    </a>
<div class="page-wrapper">

    <!-- Hero Section -->
    <div class="hero-card">
        <span class="hero-badge">
            <i class="bi bi-shield-lock"></i>
            Privacy & Security
        </span>

        <h1>Privacy Policy</h1>

        <p>
            At Community Connect, we value your privacy and are committed
            to protecting your personal information. This Privacy Policy
            explains how we collect, use, and safeguard your data when
            you use our platform.
        </p>
    </div>

    <!-- Content -->
    <div class="policy-card">

        <div class="policy-section">
            <div class="policy-icon">
                <i class="bi bi-database"></i>
            </div>

            <h4>Information We Collect</h4>

            <p>
                We may collect information that you provide directly to us,
                including:
            </p>

            <ul>
                <li>Name and profile information</li>
                <li>Email address and contact details</li>
                <li>Community participation records</li>
                <li>Feedback, enquiries, and support requests</li>
            </ul>
        </div>

        <div class="policy-section">
            <div class="policy-icon">
                <i class="bi bi-gear"></i>
            </div>

            <h4>How We Use Your Information</h4>

            <p>
                Your information is used to:
            </p>

            <ul>
                <li>Provide and maintain Community Connect services</li>
                <li>Manage user accounts and profiles</li>
                <li>Improve platform functionality and user experience</li>
                <li>Send important announcements and updates</li>
                <li>Respond to enquiries and support requests</li>
            </ul>
        </div>

        <div class="policy-section">
            <div class="policy-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h4>Data Protection</h4>

            <p>
                We implement appropriate technical and organisational
                measures to protect your personal information against
                unauthorised access, disclosure, alteration, or destruction.
            </p>

            <p>
                While we strive to use commercially acceptable means to
                protect your data, no method of transmission over the
                internet is completely secure.
            </p>
        </div>

        <div class="policy-section">
            <div class="policy-icon">
                <i class="bi bi-cookie"></i>
            </div>

            <h4>Cookies</h4>

            <p>
                Community Connect uses cookies and similar technologies
                to improve website functionality, remember user preferences,
                and analyse platform usage.
            </p>

            <p>
                You may choose to disable cookies through your browser
                settings, though some features may not function properly.
            </p>
        </div>

        <div class="policy-section">
            <div class="policy-icon">
                <i class="bi bi-share"></i>
            </div>

            <h4>Information Sharing</h4>

            <p>
                We do not sell, rent, or trade your personal information.
                Information may only be shared:
            </p>

            <ul>
                <li>When required by law</li>
                <li>To protect the security of the platform</li>
                <li>With authorised service providers assisting platform operations</li>
            </ul>
        </div>

        <div class="policy-section">
            <div class="policy-icon">
                <i class="bi bi-person-check"></i>
            </div>

            <h4>Your Rights</h4>

            <p>
                You have the right to:
            </p>

            <ul>
                <li>Access your personal information</li>
                <li>Request corrections to inaccurate information</li>
                <li>Request deletion of your account where applicable</li>
                <li>Withdraw consent for certain data processing activities</li>
            </ul>
        </div>

        <div class="contact-box">
            <h5>
                <i class="bi bi-envelope me-2"></i>
                Contact Us
            </h5>

            <p>
                If you have questions regarding this Privacy Policy or
                how your information is handled, please contact the
                Community Connect support team.
            </p>
            <a href="contact_us.php">
                <button>
                    Contact Us
                </button>
            </a>
        </div>

    </div>

    <div class="footer-note">
        Last Updated: <?= date('d F Y') ?>
    </div>

</div>

</body>
</html>
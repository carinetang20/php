<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Community Connect</title>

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
    max-width:1200px;
    margin:50px auto;
    padding:20px;
}



/* =========================
   HERO SECTION
========================= */

.hero-card{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;
    text-align:center;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    position:relative;
    overflow:hidden;
}

.hero-card h1{
    font-weight:800;
    font-family:'Pacifico', cursive;
    margin-top:15px;
}

.hero-card p{
    max-width:700px;
    margin:15px auto 0;
    opacity:0.85;
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:8px 18px;
    border-radius:999px;

    font-size:0.85rem;
    font-weight:600;
}

/* =========================
   CONTACT CARD
========================= */

.contact-card{
    border-radius:28px;
    padding:30px;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    height:100%;
    transition:0.3s ease;
}

.contact-card:hover{
    transform:translateY(-4px);
}

/* =========================
   INFO BOX
========================= */

.info-box{
    display:flex;
    align-items:flex-start;
    gap:18px;

    margin-bottom:25px;
}

.info-icon{
    width:55px;
    height:55px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    flex-shrink:0;
}

.info-icon i{
    font-size:1.2rem;
}

.info-box h5{
    margin-bottom:5px;
    font-weight:700;
}

.info-box p{
    margin:0;
    opacity:0.85;
}

/* =========================
   FORM
========================= */

.form-title{
    font-size:1.5rem;
    font-weight:700;
    margin-bottom:8px;
}

.form-subtitle{
    opacity:0.75;
    margin-bottom:25px;
}

.form-control{
    border-radius:16px;
    padding:12px 15px;
    transition:0.3s ease;
}

.form-control:focus{
    box-shadow:0 0 0 4px rgba(34,197,94,0.15);
    border-color:#22c55e;
}

/* =========================
   BUTTON
========================= */

.btn-send{
    border:none;

    padding:14px 28px;
    border-radius:18px;

    font-weight:600;

    transition:0.3s ease;
}

.btn-send:hover{
    transform:translateY(-2px);
}

/* =========================
   QUICK HELP
========================= */

.quick-help{
    margin-top:35px;
    padding:22px;
    border-radius:20px;
}

.quick-help h5{
    font-weight:700;
}

.quick-help ul{
    padding-left:18px;
}

.quick-help li{
    margin-bottom:8px;
}

.quick-help a{
    text-decoration:none;
    transition:0.3s;
}

.quick-help a:hover{
    color:#22c55e;
}

/* =========================
   FOOTER NOTE
========================= */

.footer-note{
    text-align:center;
    margin-top:40px;
    opacity:0.75;
}

/* =========================
   DARK THEME
========================= */

.dark-theme .hero-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .hero-badge{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
    border:1px solid rgba(34,197,94,0.25);
}

.dark-theme .contact-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .info-icon{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
    color:#4ade80;
}

.dark-theme .form-control{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.dark-theme .form-control::placeholder{
    color:#94a3b8;
}

.dark-theme .form-control:focus{
    background:rgba(255,255,255,0.08);
    color:white;
}

.dark-theme .quick-help{
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .quick-help a{
    color:#4ade80;
}

/* =========================
   LIGHT THEME
========================= */

.light-theme .hero-card{
    background:rgba(255,255,255,0.88);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .hero-badge{
    background:rgba(34,197,94,0.12);
    color:#15803d;
    border:1px solid rgba(34,197,94,0.18);
}

.light-theme .contact-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .info-icon{
    background:rgba(34,197,94,0.10);
    border:1px solid rgba(34,197,94,0.18);
    color:#16a34a;
}

.light-theme .form-control{
    background:white;
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.light-theme .quick-help{
    background:rgba(34,197,94,0.05);
    border:1px solid rgba(34,197,94,0.12);
}

.light-theme .quick-help a{
    color:#15803d;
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
            <i class="bi bi-chat-dots"></i>
            Get In Touch
        </span>

        <h1>Contact Us</h1>

        <p>
            We'd love to hear from you. Whether you have a question,
            suggestion, feedback, or need assistance, our team is ready
            to help and support you.
        </p>

    </div>

    <div class="row g-4">

        <!-- Contact Information -->
        <div class="col-lg-5">

            <div class="contact-card">

                <h3 class="mb-4 fw-bold">Contact Information</h3>

                <div class="info-box">
                    <div class="info-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div>
                        <h5>Email</h5>
                        <p>support@communityconnect.com</p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div>
                        <h5>Phone</h5>
                        <p>+60 12-345 6789</p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <h5>Address</h5>
                        <p>
                            Community Connect Headquarters<br>
                            Jalan Community<br>
                            11900 Bayan Lepas, Penang
                        </p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div>
                        <h5>Office Hours</h5>
                        <p>
                            Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 9:00 AM - 1:00 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>

            </div>

        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">

            <div class="contact-card">

                <div class="form-title">
                    Send Us a Message
                </div>

                <div class="form-subtitle">
                    Fill in the form below and we'll get back to you as soon as possible.
                </div>

                <form method="POST">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="mb-2">Full Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="mb-2">Email Address</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2">Phone Number</label>
                        <input type="text" class="form-control" name="phone">
                    </div>

                    <div class="mb-3">
                        <label class="mb-2">Subject</label>
                        <input type="text" class="form-control" name="subject" required>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2">Message</label>
                        <textarea class="form-control" rows="6" name="message" required></textarea>
                    </div>

                    <button type="submit" class="btn-send">
                        <i class="bi bi-send me-2"></i>
                        Send Message
                    </button>

                </form>

                <div class="quick-help">
                    <h5>
                        <i class="bi bi-question-circle me-2"></i>
                        Need Quick Help?
                    </h5>

                    <p class="mb-2">
                        You may find answers in:
                    </p>

                    <ul class="mb-0">
                        <li><a href="faq.php">Frequently Asked Questions</a></li>
                        <li><a href="privacy_policy.php">Privacy Policy</a></li>
                        <li><a href="cookies_policy.php">Cookies Policy</a></li>
                        <li><a href="terms_conditions.php">Terms & Conditions</a></li>
                    </ul>
                </div>

            </div>

        </div>

    </div>

    <div class="footer-note">
        We typically respond within 1–2 business days.
    </div>

</div>

</body>
</html>
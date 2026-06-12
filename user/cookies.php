
<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cookies Policy | Community Connect</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(135deg,#ecfdf5,#f0fdf4);
    font-family: 'Segoe UI', sans-serif;
    color:#0f172a;
}

.policy-container{
    max-width:1100px;
    margin:50px auto;
    padding:20px;
}

/* ==========================
   MAIN CARD
========================== */

.policy-card{
    padding:40px;
    border-radius:30px;
    transition:0.3s ease;
}

.policy-header{
    text-align:center;
    margin-bottom:40px;
}

.policy-icon{
    width:90px;
    height:90px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 20px;
    font-size:2.5rem;
}

.policy-header h1{
    font-size:2.8rem;
    font-weight:800;
    margin-bottom:15px;
}

.policy-header p{
    max-width:650px;
    margin:auto;
    line-height:1.8;
}

/* ==========================
   SECTIONS
========================== */

.section{
    padding:28px;
    border-radius:24px;
    margin-bottom:20px;
    transition:0.3s ease;
}

.section:hover{
    transform:translateY(-5px);
}

.section h3{
    font-weight:700;
    margin-bottom:15px;
}

.section p{
    line-height:1.8;
    margin-bottom:12px;
}

.section ul{
    margin-top:12px;
    padding-left:20px;
}

.section li{
    margin-bottom:8px;
}

/* ==========================
   COOKIE BOXES
========================== */

.cookie-box{
    padding:24px;
    border-radius:20px;
    margin-top:15px;
    margin-bottom:15px;
}

.cookie-box h5{
    font-weight:700;
    margin-bottom:10px;
}

.cookie-box p{
    margin-bottom:0;
}

/* ==========================
   CONTACT BOX
========================== */

.contact-box{
    padding:28px;
    border-radius:24px;
    margin-top:15px;
}

.contact-box p{
    margin-bottom:10px;
}

.contact-box strong{
    font-weight:700;
}

/* ==========================
   FOOTER NOTE
========================== */

.footer-note{
    text-align:center;
    margin-top:30px;
    font-size:0.95rem;
}

/* ==========================
   DARK THEME
========================== */

.dark-theme .policy-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.dark-theme .policy-icon{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
    color:#4ade80;
}

.dark-theme .policy-header h1{
    color:white;
}

.dark-theme .policy-header p{
    color:rgba(255,255,255,0.75);
}

.dark-theme .section{
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(255,255,255,0.06);
}

.dark-theme .section:hover{
    border-color:rgba(34,197,94,0.35);

    box-shadow:
        0 15px 35px rgba(34,197,94,0.15),
        0 0 20px rgba(34,197,94,0.08);
}

.dark-theme .section h3{
    color:#4ade80;
}

.dark-theme .section p,
.dark-theme .section li{
    color:rgba(255,255,255,0.8);
}

.dark-theme .cookie-box{
    background:rgba(34,197,94,0.06);
    border:1px solid rgba(34,197,94,0.18);
}

.dark-theme .cookie-box h5{
    color:#4ade80;
}

.dark-theme .cookie-box p{
    color:rgba(255,255,255,0.8);
}

.dark-theme .contact-box{
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.18);
}

.dark-theme .contact-box p{
    color:rgba(255,255,255,0.8);
}

.dark-theme .footer-note{
    color:rgba(255,255,255,0.7);
}

/* ==========================
   LIGHT THEME
========================== */

.light-theme .policy-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);

    box-shadow:0 20px 40px rgba(15,23,42,0.08);
}

.light-theme .policy-icon{
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.18);
    color:#16a34a;
}

.light-theme .policy-header h1{
    color:#0f172a;
}

.light-theme .policy-header p{
    color:#64748b;
}

.light-theme .section{
    background:rgba(248,250,252,0.9);
    border:1px solid rgba(15,23,42,0.06);
}

.light-theme .section:hover{
    border-color:rgba(34,197,94,0.25);

    box-shadow:
        0 15px 35px rgba(34,197,94,0.12),
        0 0 20px rgba(34,197,94,0.05);
}

.light-theme .section h3{
    color:#16a34a;
}

.light-theme .section p,
.light-theme .section li{
    color:#475569;
}

.light-theme .cookie-box{
    background:rgba(34,197,94,0.05);
    border:1px solid rgba(34,197,94,0.15);
}

.light-theme .cookie-box h5{
    color:#16a34a;
}

.light-theme .cookie-box p{
    color:#475569;
}

.light-theme .contact-box{
    background:rgba(34,197,94,0.06);
    border:1px solid rgba(34,197,94,0.15);
}

.light-theme .contact-box p{
    color:#475569;
}

.light-theme .footer-note{
    color:#64748b;
}

/* ==========================
   RESPONSIVE
========================== */

@media(max-width:768px){

    .policy-card{
        padding:25px;
    }

    .policy-header h1{
        font-size:2rem;
    }

    .policy-icon{
        width:75px;
        height:75px;
        font-size:2rem;
    }

    .section{
        padding:20px;
    }
}
</style>
</head>
<body>
<a href="javascript:history.back()" class="back-btn ms-5 mt-5">
        <i class="bi bi-arrow-left"></i>
    </a>
<div class="policy-container">

   

    <div class="policy-card">

        <div class="policy-header">
            <div class="policy-icon">
                <i class="bi bi-cookie"></i>
            </div>

            <h1>Cookies Policy</h1>

            <p>
                Learn how Community Connect uses cookies to improve
                your browsing experience and provide secure services.
            </p>
        </div>

        <div class="section">
            <h3>What Are Cookies?</h3>

            <p>
                Cookies are small text files stored on your device when
                you visit a website. They help websites remember information
                about your visit, making your next visit easier and more useful.
            </p>
        </div>

        <div class="section">
            <h3>How We Use Cookies</h3>

            <p>
                Community Connect uses cookies to improve website performance,
                enhance security, and provide a better user experience.
            </p>

            <ul>
                <li>Maintain secure login sessions</li>
                <li>Remember user preferences</li>
                <li>Improve website performance</li>
                <li>Analyze visitor activity</li>
                <li>Enhance overall user experience</li>
            </ul>
        </div>

        <div class="section">
            <h3>Types of Cookies We Use</h3>

            <div class="cookie-box">
                <h5>Essential Cookies</h5>
                <p>
                    Required for basic website functionality such as
                    authentication, security, and session management.
                </p>
            </div>

            <div class="cookie-box">
                <h5>Performance Cookies</h5>
                <p>
                    Help us understand how visitors use the website so
                    we can improve functionality and performance.
                </p>
            </div>

            <div class="cookie-box">
                <h5>Preference Cookies</h5>
                <p>
                    Store user preferences such as settings and other
                    personalized options.
                </p>
            </div>
        </div>

        <div class="section">
            <h3>Third-Party Cookies</h3>

            <p>
                Some features may rely on trusted third-party services.
                These services may place cookies on your device according
                to their own privacy and cookie policies.
            </p>
        </div>

        <div class="section">
            <h3>Managing Cookies</h3>

            <p>
                Most browsers allow you to control cookies through browser
                settings. You can choose to block or delete cookies at any time.
            </p>

            <ul>
                <li>View stored cookies</li>
                <li>Delete cookies</li>
                <li>Block cookies</li>
                <li>Receive cookie notifications</li>
            </ul>

            <p>
                Disabling cookies may affect certain website features and
                functionality.
            </p>
        </div>

        <div class="section">
            <h3>Changes to This Policy</h3>

            <p>
                Community Connect may update this Cookies Policy from time
                to time. Any updates will be posted on this page with a revised
                effective date.
            </p>
        </div>

        <div class="section">
            <h3>Contact Us</h3>

            <div class="contact-box">
                <p><strong>Email:</strong> support@communityconnect.com</p>
                <p><strong>Phone:</strong> +60 12-345 6789</p>
                <p><strong>Address:</strong> Kuala Lumpur, Malaysia</p>
            </div>
        </div>

        <div class="footer-note">
            Last Updated: March 2026
        </div>

    </div>
</div>

</body>
</html>


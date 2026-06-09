<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacy Policy | Community Connect</title>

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
    background:rgba(255,255,255,0.85);
    backdrop-filter:blur(18px);
    border:1px solid rgba(15,23,42,.05);
    border-radius:30px;
    padding:50px;
    box-shadow:0 20px 50px rgba(15,23,42,.08);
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
    background:rgba(34,197,94,.18);
    border-radius:50%;
    filter:blur(80px);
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

.policy-card{
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(18px);
    border-radius:30px;
    padding:40px;
    border:1px solid rgba(15,23,42,.05);
    box-shadow:0 15px 40px rgba(15,23,42,.06);
}

.policy-section{
    margin-bottom:35px;
}

.policy-section:last-child{
    margin-bottom:0;
}

.policy-icon{
    width:55px;
    height:55px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(34,197,94,.12);
    color:#16a34a;
    font-size:1.4rem;
    margin-bottom:15px;
}

.policy-section h4{
    font-weight:700;
    margin-bottom:12px;
}

.policy-section p{
    color:#475569;
    line-height:1.8;
    margin-bottom:10px;
}

.policy-section ul{
    padding-left:20px;
    color:#475569;
}

.policy-section li{
    margin-bottom:8px;
}

.contact-box{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    padding:30px;
    border-radius:25px;
    margin-top:30px;
}

.contact-box h5{
    font-weight:700;
    margin-bottom:10px;
}

.contact-box p{
    margin:0;
    opacity:.95;
}

.footer-note{
    text-align:center;
    color:#64748b;
    margin-top:30px;
    font-size:.9rem;
}

@media(max-width:768px){

.hero-card{
    padding:30px;
}

.hero-card h1{
    font-size:2.2rem;
}

.policy-card{
    padding:25px;
}

}
</style>
</head>
<body>

<div class="page-wrapper">

    <a href="user_dashboard.php" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>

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
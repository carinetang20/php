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



.hero-card{
    background:rgba(255,255,255,0.88);
    backdrop-filter:blur(20px);
    border-radius:30px;
    border:1px solid rgba(15,23,42,.05);
    box-shadow:0 20px 50px rgba(15,23,42,.08);
    padding:50px;
    margin-bottom:30px;
    overflow:hidden;
    position:relative;
}

.hero-card::before{
    content:'';
    position:absolute;
    top:-100px;
    right:-100px;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(34,197,94,.2);
    filter:blur(80px);
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 18px;
    border-radius:999px;
    background:rgba(34,197,94,.12);
    color:#15803d;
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
    margin-top:15px;
    max-width:700px;
    line-height:1.8;
}

.contact-card{
    background:rgba(255,255,255,.9);
    backdrop-filter:blur(20px);
    border-radius:30px;
    border:1px solid rgba(15,23,42,.05);
    box-shadow:0 15px 40px rgba(15,23,42,.06);
    padding:40px;
    height:100%;
}

.info-box{
    display:flex;
    gap:18px;
    margin-bottom:30px;
}

.info-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    background:rgba(34,197,94,.12);
    color:#16a34a;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.4rem;
    flex-shrink:0;
}

.info-box h5{
    font-weight:700;
    margin-bottom:6px;
}

.info-box p{
    color:#64748b;
    margin:0;
    line-height:1.7;
}

.form-title{
    font-size:1.8rem;
    font-weight:800;
    margin-bottom:10px;
}

.form-subtitle{
    color:#64748b;
    margin-bottom:30px;
}

.form-control{
    border-radius:14px;
    padding:12px 15px;
    border:1px solid #dbe4ea;
}

.form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 0.15rem rgba(34,197,94,.15);
}

textarea.form-control{
    resize:none;
}

.btn-send{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    border:none;
    border-radius:14px;
    padding:12px 30px;
    font-weight:700;
    transition:.3s;
}

.btn-send:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,.25);
}

.quick-help{
    margin-top:30px;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    border-radius:25px;
    padding:25px;
}

.quick-help h5{
    font-weight:700;
    margin-bottom:10px;
}

.quick-help a{
    color:white;
    text-decoration:none;
}

.quick-help a:hover{
    text-decoration:underline;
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

.contact-card{
    padding:25px;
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

    <!-- Hero Section -->
    <div class="hero-card">

        <span class="hero-badge">
            <i class="bi bi-chat-dots-fill"></i>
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
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div>
                        <h5>Email</h5>
                        <p>support@communityconnect.com</p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div>
                        <h5>Phone</h5>
                        <p>+60 12-345 6789</p>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">
                        <i class="bi bi-geo-alt-fill"></i>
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
                        <i class="bi bi-clock-fill"></i>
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
                        <i class="bi bi-send-fill me-2"></i>
                        Send Message
                    </button>

                </form>

                <div class="quick-help">
                    <h5>
                        <i class="bi bi-question-circle-fill me-2"></i>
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
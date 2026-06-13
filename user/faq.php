<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html>
    <head>
<style>
.page-wrapper{
    max-width:1200px;
    margin:50px auto;
    padding:20px;
}

/* ==========================
   FAQ CARD
========================== */

.faq-card{
    border-radius:30px;
    padding:40px;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.faq-item{
    margin-bottom:18px;
    border-radius:20px;
    overflow:hidden;
    transition:.3s ease;
}

.faq-item:hover{
    transform:translateY(-3px);
}

.accordion-button{
    font-weight:700;
    padding:22px;
    box-shadow:none !important;
}

.accordion-button:focus{
    box-shadow:none !important;
}

.accordion-body{
    padding:22px;
    line-height:1.8;
}

.faq-contact-box{
    margin-top:30px;
    padding:30px;
    border-radius:24px;
}

.faq-contact-box h5{
    font-weight:700;
    margin-bottom:12px;
}

.contact-btn{
    display:inline-flex;
    align-items:center;
    text-decoration:none;

    padding:12px 22px;
    border-radius:16px;

    font-weight:600;

    transition:.3s ease;
}

.contact-btn:hover{
    transform:translateY(-2px);
}

.footer-note{
    text-align:center;
    margin-top:30px;
    opacity:.75;
}

/* ==========================
   DARK THEME
========================== */

.dark-theme .faq-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .faq-item{
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(255,255,255,0.06);
}

.dark-theme .faq-item:hover{
    border-color:rgba(34,197,94,.35);
    box-shadow:
        0 15px 35px rgba(34,197,94,.15),
        0 0 20px rgba(34,197,94,.08);
}

.dark-theme .accordion-button{
    background:transparent;
    color:white;
}

.dark-theme .accordion-button:not(.collapsed){
    background:rgba(34,197,94,.08);
    color:#4ade80;
}

.dark-theme .accordion-body{
    color:rgba(255,255,255,.8);
}

.dark-theme .accordion-button::after{
    filter:brightness(0) invert(1);
}

.dark-theme .faq-contact-box{
    background:rgba(34,197,94,.08);
    border:1px solid rgba(34,197,94,.18);
}

.dark-theme .faq-contact-box h5{
    color:#4ade80;
}

.dark-theme .faq-contact-box p{
    color:rgba(255,255,255,.8);
}

.dark-theme .contact-btn{
    background:linear-gradient(135deg,#4ade80,#2dd4bf);
    color:white;
}

.dark-theme .footer-note{
    color:rgba(255,255,255,.7);
}

/* ==========================
   LIGHT THEME
========================== */

.light-theme .faq-card{
    background:rgba(255,255,255,.92);
    border:1px solid rgba(15,23,42,.08);
    box-shadow:0 20px 40px rgba(15,23,42,.08);
}

.light-theme .faq-item{
    background:rgba(248,250,252,.9);
    border:1px solid rgba(15,23,42,.06);
}

.light-theme .faq-item:hover{
    border-color:rgba(34,197,94,.25);
    box-shadow:
        0 15px 35px rgba(34,197,94,.12),
        0 0 20px rgba(34,197,94,.05);
}

.light-theme .accordion-button{
    background:transparent;
    color:#0f172a;
}

.light-theme .accordion-button:not(.collapsed){
    background:rgba(34,197,94,.08);
    color:#16a34a;
}

.light-theme .accordion-body{
    color:#475569;
}

.light-theme .faq-contact-box{
    background:rgba(34,197,94,.06);
    border:1px solid rgba(34,197,94,.15);
}

.light-theme .faq-contact-box h5{
    color:#16a34a;
}

.light-theme .faq-contact-box p{
    color:#475569;
}

.light-theme .contact-btn{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.light-theme .footer-note{
    color:#64748b;
}

/* ==========================
   MOBILE
========================== */

@media(max-width:768px){

    .faq-card{
        padding:25px;
    }

    .accordion-button{
        padding:18px;
        font-size:.95rem;
    }

    .accordion-body{
        padding:18px;
    }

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
            <i class="bi bi-question-circle"></i>
            Help Centre
        </span>

        <h1>Frequently Asked Questions</h1>

        <p>
            Find answers to common questions about Community Connect,
            volunteering opportunities, service requests, account
            management, and platform usage.
        </p>

    </div>

    <!-- FAQ Card -->
    <div class="faq-card">

        <div class="accordion" id="faqAccordion">

            <div class="faq-item">
                <h2 class="accordion-header">
                    <button class="accordion-button"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">
                        How do I join a community service?
                    </button>
                </h2>

                <div id="faq1"
                    class="accordion-collapse collapse show"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Browse available services from the Services page
                        and click the Join Service button. Your request
                        will be submitted for approval.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2">
                        How can I track my service requests?
                    </button>
                </h2>

                <div id="faq2"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Visit the My Requests page to view all submitted
                        requests and their current approval status.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq3">
                        Can I update my profile information?
                    </button>
                </h2>

                <div id="faq3"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes. Navigate to the Profile page where you can
                        update your personal details and account settings.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq4">
                        What happens after I join a service?
                    </button>
                </h2>

                <div id="faq4"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Your request is reviewed by administrators.
                        Once approved, you can participate in the
                        selected community service.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq5">
                        Are community services free to join?
                    </button>
                </h2>

                <div id="faq5"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Most community services are free. Any special
                        requirements will be clearly stated within
                        the service description.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq6">
                        How do I contact support?
                    </button>
                </h2>

                <div id="faq6"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        You can contact our support team through the
                        Contact Us page for assistance, feedback,
                        or general enquiries.
                    </div>
                </div>
            </div>

        </div>

        <div class="faq-contact-box">

            <h5>
                <i class="bi bi-chat-dots me-2"></i>
                Still Need Help?
            </h5>

            <p>
                If you cannot find the answer you're looking for,
                our support team will be happy to assist you.
            </p>

            <a href="contact_us.php" class="contact-btn">
                <i class="bi bi-envelope me-2"></i>
                Contact Support
            </a>

        </div>

    </div>

    <div class="footer-note">
        Last Updated: <?= date('d F Y') ?>
    </div>

</div>
</body>
</html>
<style>


.footer{
    margin-top:80px;
    padding:60px 0 30px; 
    position:relative;
    overflow:hidden;
    margin-left: 260px;
    width: 100%;
    margin:0;
    padding:0;
    box-sizing:border-box;
    transition: .3s ease;
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
    border-top:1px solid rgba(255,255,255,0.08);
}
.main-content.full + .footer{
    margin-left:0;
    width:100vw;
}
@media (max-width: 768px) {
    .footer {
        margin-left: 0;
        width: 100%;
    }
}


.footer::before{
    content:"";
    position:absolute;

    top:-120px;
    left:-120px;

    width:280px;
    height:280px;

    border-radius:50%;

    background:
    radial-gradient(
        circle,
        rgba(34,197,94,0.25),
        transparent 70%
    );

    filter:blur(70px);
}

.footer::after{
    content:"";
    position:absolute;

    bottom:-120px;
    right:-120px;

    width:300px;
    height:300px;

    border-radius:50%;

    background:
    radial-gradient(
        circle,
        rgba(20,184,166,0.22),
        transparent 70%
    );

    filter:blur(80px);
}

.footer-container{
     width:100%;
    padding:40px 30px;
    box-sizing:border-box;
}
.footer .container{
    max-width:none;
    width:100%;
}


.footer-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(180px,1fr));

    gap:40px;

    margin-bottom:50px;
}

.footer-column h5{
    font-size:1.1rem;
    font-weight:700;
    margin-bottom:18px;
}

.footer-column a{
    display:block;

    margin-bottom:12px;

    text-decoration:none;

    transition:.3s ease;
}

.footer-column a:hover{
    color:#22c55e;
    transform:translateX(4px);
}


.footer-social{
    display:flex;
    align-items:center;
    gap:20px;

    margin:40px 0;
}

.footer-social .line{
    flex:1;
    height:1px;
}

.social-icons{
    display:flex;
    gap:14px;
}

.social-icons a{
    width:50px;
    height:50px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:16px;

    text-decoration:none;

    transition:.35s ease;
}

.social-icons a i{
    font-size:1.2rem;
}

.social-icons a:hover{
    transform:translateY(-5px) scale(1.05);

    background:
    linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    color:white;
}


.footer-logo{
    text-align:center;
    margin-bottom:40px;
}

.footer-logo i{
    font-size:3rem;
    color:#22c55e;
}

.footer-logo h3{
    margin-top:12px;
    font-weight:800;
}
h3{
    font-family:'Pacifico', cursive; 
}

.footer-logo p{
    max-width:600px;
    margin:15px auto 0;
    line-height:1.8;
}


.footer-bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;

    flex-wrap:wrap;

    padding-top:25px;
}

.footer-links{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.footer-links a{
    text-decoration:none;
    transition:.3s;
}

.footer-links a:hover{
    color:#22c55e;
}


.dark-theme .footer{
    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
    0 20px 50px rgba(0,0,0,.35);
}

.dark-theme .footer-column h5,
.dark-theme .footer-logo h3,
.dark-theme .footer-bottom span{
    color:white;
}

.dark-theme .footer-column a,
.dark-theme .footer-links a,
.dark-theme .footer-logo p{
    color:rgba(255,255,255,.75);
}

.dark-theme .footer-social .line{
    background:rgba(255,255,255,.08);
}

.dark-theme .social-icons a{
    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    color:white;
}


.light-theme .footer{
    background:rgba(255,255,255,.75);

    border:1px solid rgba(15,23,42,.06);

    box-shadow:
    0 20px 50px rgba(15,23,42,.08);
}

.light-theme .footer-column h5,
.light-theme .footer-logo h3,
.light-theme .footer-bottom span{
    color:#0f172a;
}

.light-theme .footer-column a,
.light-theme .footer-links a,
.light-theme .footer-logo p{
    color:#475569;
}

.light-theme .footer-social .line{
    background:rgba(15,23,42,.08);
}

.light-theme .social-icons a{
    background:white;

    border:1px solid rgba(15,23,42,.06);

    color:#0f172a;

    box-shadow:
    0 10px 25px rgba(15,23,42,.05);
}


@media(max-width:768px){

    .footer{
        padding:50px 20px 25px;
    }

    .footer-grid{
        grid-template-columns:1fr 1fr;
    }

    .footer-social{
        flex-direction:column;
    }

    .footer-social .line{
        width:100%;
    }

    .footer-bottom{
        flex-direction:column;
        text-align:center;
    }

    .footer-links{
        justify-content:center;
    }
}

@media(max-width:576px){

    .footer-grid{
        grid-template-columns:1fr;
        text-align:center;
    }

    .footer-column a:hover{
        transform:none;
    }
}

</style>

    <footer class="footer">

    <div class="footer-container">

        <div class="footer-grid">

            <div class="footer-column">
                <h5>Services</h5>
                <a href="#">Community Events</a>
                <a href="#">Volunteer Programs</a>
                <a href="#">Workshops</a>
                <a href="#">Donation Drives</a>
                <a href="#">Health Campaigns</a>
            </div>

            <div class="footer-column">
                <h5>Resources</h5>
                <a href="#">Community News</a>
                <a href="#">Support Centre</a>
                <a href="../user/faq.php">FAQs</a>
                <a href="../user/community_guidelines.php">Guidelines</a>
            </div>

            <div class="footer-column">
                <h5>Company</h5>
                <a href="../user/about.php">About Us</a>
                <a href="../user/our_team.php">Our Team</a>
                <a href="../user/contact_us.php">Contact Us</a>
            </div>

        </div>

        <div class="footer-social">
            <div class="line"></div>

            <div class="social-icons">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
            </div>

            <div class="line"></div>
        </div>

        <div class="footer-logo">
            <i class="bi bi-people"></i>
            <h3>Community Connect</h3>
            <p>
                Building stronger communities through services,
                volunteering and local engagement.
            </p>
        </div>

        <div class="footer-bottom">
            <span>© <?php echo date('Y'); ?> Community Connect</span>

            <div class="footer-links">
                <a href="../user/privacy_policy.php">Privacy Policy</a>
                <a href="../user/terms_conditions.php">Terms & Conditions</a>
                <a href="../user/accessibility.php">Accessibility</a>
                <a href="../user/cookies.php">Cookies</a>
            </div>
        </div>

    </div>

</footer>
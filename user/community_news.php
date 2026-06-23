<?php
include "../includes/theme.php";
include "../includes/header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community News | Community Connect</title>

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
    min-height:100vh;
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
    font-family:'Pacifico',cursive;
    font-weight:700;
    margin-top:15px;
}

.hero-card p{
    max-width:700px;
    margin:15px auto 0;
    opacity:.85;
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:8px 18px;
    border-radius:999px;

    font-size:.85rem;
    font-weight:600;
}

/* =========================
   NEWS CARD
========================= */

.news-card{
    border-radius:28px;
    overflow:hidden;

    transition:.3s ease;

    height:100%;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
}

.news-card:hover{
    transform:translateY(-5px);
}

.news-image{
    height:220px;
    overflow:hidden;
}

.news-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.4s ease;
}

.news-card:hover .news-image img{
    transform:scale(1.05);
}

.news-content{
    padding:25px;
}

.news-date{
    font-size:.85rem;
    font-weight:600;
    color:#22c55e;
    margin-bottom:10px;
}

.news-title{
    font-size:1.25rem;
    font-weight:700;
    margin-bottom:12px;
}

.news-desc{
    opacity:.8;
    line-height:1.7;
    margin-bottom:20px;
}

.news-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;

    text-decoration:none;

    padding:12px 20px;
    border-radius:14px;

    font-weight:600;

    transition:.3s ease;
}

.news-btn:hover{
    transform:translateY(-2px);
}

/* =========================
   FEATURED NEWS
========================= */

.featured-news{
    border-radius:30px;
    padding:40px;
    margin-bottom:40px;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
}

.featured-tag{
    display:inline-block;

    padding:6px 14px;
    border-radius:999px;

    font-size:.8rem;
    font-weight:700;

    margin-bottom:15px;
}

.featured-news h2{
    font-weight:800;
    margin-bottom:15px;
}

.featured-news p{
    opacity:.85;
    line-height:1.8;
}

/* =========================
   DARK THEME
========================= */

.dark-theme{
    background:radial-gradient(circle at top left,#0f172a,#020617);
    color:white;
}

.dark-theme .hero-card,
.dark-theme .featured-news{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.dark-theme .hero-badge{
    background:rgba(34,197,94,.15);
    color:#4ade80;
    border:1px solid rgba(34,197,94,.25);
}

.dark-theme .featured-tag{
    background:rgba(34,197,94,.15);
    color:#4ade80;
}

.dark-theme .news-card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.dark-theme .news-btn{
    background:linear-gradient(135deg,#4ade80,#2dd4bf);
    color:white;
}

.dark-theme .footer-note{
    color:rgba(255,255,255,.7);
}

/* =========================
   LIGHT THEME
========================= */

.light-theme{
    background:linear-gradient(135deg,#ecfdf5,#f0fdf4);
    color:#0f172a;
}

.light-theme .hero-card,
.light-theme .featured-news{
    background:rgba(255,255,255,.9);
    border:1px solid rgba(15,23,42,.08);
}

.light-theme .hero-badge{
    background:rgba(34,197,94,.12);
    color:#15803d;
    border:1px solid rgba(34,197,94,.18);
}

.light-theme .featured-tag{
    background:rgba(34,197,94,.12);
    color:#15803d;
}

.light-theme .news-card{
    background:rgba(255,255,255,.92);
    border:1px solid rgba(15,23,42,.08);
}

.light-theme .news-btn{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.light-theme .footer-note{
    color:#64748b;
}

/* =========================
   FOOTER
========================= */

.footer-note{
    text-align:center;
    margin-top:40px;
    opacity:.75;
}

/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .hero-card{
        padding:35px 25px;
    }

    .featured-news{
        padding:25px;
    }

    .hero-card h1{
        font-size:2rem;
    }

}
</style>
</head>

<body class="<?= $theme ?>-theme">

<a href="user_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrapper">

    <!-- Hero -->

    <div class="hero-card">

        <span class="hero-badge">
            <i class="bi bi-newspaper"></i>
            Community Updates
        </span>

        <h1>Community News</h1>

        <p>
            Stay informed with the latest announcements,
            events, volunteer activities, achievements,
            and important updates from Community Connect.
        </p>

    </div>

    <!-- Featured News -->

    <div class="featured-news">

        <span class="featured-tag">
            Featured Story
        </span>

        <h2>Over 500 Volunteers Joined Community Clean-Up Campaign</h2>

        <p>
            Community Connect successfully organised one of
            the largest environmental clean-up campaigns this year.
            More than 500 volunteers participated across multiple
            locations, helping create cleaner and healthier public spaces.
        </p>

    </div>

    <!-- News Grid -->

    <div class="row g-4">

        <div class="col-lg-4">

            <div class="news-card">

                <div class="news-image">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac" alt="">
                </div>

                <div class="news-content">

                    <div class="news-date">
                        12 June 2026
                    </div>

                    <div class="news-title">
                        New Volunteer Programme Launched
                    </div>

                    <div class="news-desc">
                        Join our latest volunteer programme focused
                        on supporting local families and improving
                        community welfare.
                    </div>

                    <a href="new_programme.php" class="news-btn">
                        Read More
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="news-card">

                <div class="news-image">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c" alt="">
                </div>

                <div class="news-content">

                    <div class="news-date">
                        08 June 2026
                    </div>

                    <div class="news-title">
                        Digital Skills Workshop
                    </div>

                    <div class="news-desc">
                        Participants gained practical digital skills
                        through workshops conducted by industry experts.
                    </div>

                    <a href="digital_skills.php" class="news-btn">
                        Read More
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="news-card">

                <div class="news-image">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="">
                </div>

                <div class="news-content">

                    <div class="news-date">
                        02 June 2026
                    </div>

                    <div class="news-title">
                        Community Fundraising Success
                    </div>

                    <div class="news-desc">
                        Thanks to generous contributors, the recent
                        fundraising campaign exceeded its target goal.
                    </div>

                    <a href="fundraising.php" class="news-btn">
                        Read More
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="footer-note">
        Last Updated: <?= date('d F Y') ?>
    </div>

</div>

</body>
</html>
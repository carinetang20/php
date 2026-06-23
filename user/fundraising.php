<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<head>
    <style>
/* ===================================================
   ARTICLE PAGE
=================================================== */

.article-page{
    max-width:860px;
    margin:0 auto;
    padding:30px 20px 70px;
}

/* ===================================================
   BACK BUTTON
=================================================== */

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:24px;
    text-decoration:none;
    font-weight:600;
    transition:0.2s;
}

/* ===================================================
   HERO IMAGE
=================================================== */

.article-hero{
    width:100%;
    height:380px;
    object-fit:cover;
    border-radius:24px;
    margin-bottom:32px;
}

/* ===================================================
   META
=================================================== */

.article-meta{
    display:flex;
    align-items:center;
    gap:16px;
    margin-bottom:14px;
    flex-wrap:wrap;
}

.article-date{
    font-weight:700;
    font-size:0.9rem;
    color:#22c55e;
}

.article-tag{
    font-size:0.78rem;
    font-weight:600;
    padding:4px 12px;
    border-radius:50px;
}

/* ===================================================
   TITLE
=================================================== */

.article-title{
    font-size:2rem;
    font-weight:800;
    line-height:1.25;
    margin-bottom:10px;
}

/* ===================================================
   DIVIDER
=================================================== */

.article-divider{
    height:3px;
    width:60px;
    border-radius:99px;
    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );
    margin:20px 0 28px;
}

/* ===================================================
   BODY
=================================================== */

.article-body{
    font-size:1rem;
    line-height:1.85;
}

.article-body p{
    margin-bottom:20px;
}

.article-body h3{
    font-size:1.2rem;
    font-weight:700;
    margin:32px 0 12px;
}

/* ===================================================
   HIGHLIGHT
=================================================== */

.article-highlight{
    border-left:4px solid #22c55e;
    border-radius:0 16px 16px 0;
    padding:18px 22px;
    margin:28px 0;
    font-style:italic;
    font-size:1.05rem;
    line-height:1.7;
}

/* ===================================================
   INFO GRID
=================================================== */

.article-info-grid{
    display:grid;
    grid-template-columns:
        repeat(auto-fit,minmax(220px,1fr));
    gap:16px;
    margin:28px 0;
}

.info-card{
    border-radius:16px;
    padding:20px;
    text-align:center;
}

.info-card i{
    font-size:1.5rem;
    color:#22c55e;
    margin-bottom:10px;
    display:block;
}

.info-card strong{
    display:block;
    font-size:1.1rem;
    font-weight:700;
    margin-bottom:4px;
}

.info-card span{
    font-size:0.82rem;
}

/* ===================================================
   CTA
=================================================== */

.article-cta{
    border-radius:20px;
    padding:36px;
    text-align:center;
    margin-top:40px;
}

.article-cta h4{
    font-size:1.2rem;
    font-weight:700;
    margin-bottom:10px;
}

.article-cta p{
    opacity:0.7;
    margin-bottom:20px;
    font-size:0.93rem;
}

.cta-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:13px 26px;
    border-radius:14px;
    font-weight:600;
    text-decoration:none;
    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );
    color:white;
    transition:opacity .2s;
}

.cta-btn:hover{
    opacity:.88;
    color:white;
}

/* ===================================================
   SHARE
=================================================== */

.article-share{
    display:flex;
    align-items:center;
    gap:12px;
    margin-top:40px;
    flex-wrap:wrap;
}

.share-label{
    font-size:0.85rem;
    font-weight:600;
    opacity:0.6;
}

.share-btn{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:8px 16px;
    border-radius:10px;
    font-size:0.82rem;
    font-weight:600;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:opacity .2s;
}

.share-btn:hover{
    opacity:.8;
}

.footer-note{
    text-align:center;
    margin-top:50px;
    font-size:0.78rem;
    opacity:0.4;
}

/* ===================================================
   DARK THEME
=================================================== */

.dark-theme .back-btn{
    color:rgba(255,255,255,0.65);
}

.dark-theme .back-btn:hover{
    color:white;
}

.dark-theme .article-title{
    color:white;
}

.dark-theme .article-body{
    color:rgba(255,255,255,0.82);
}

.dark-theme .article-body h3{
    color:white;
}

.dark-theme .article-tag{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.dark-theme .article-highlight{
    background:rgba(34,197,94,0.07);
    color:rgba(255,255,255,0.85);
}

.dark-theme .info-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .info-card strong{
    color:white;
}

.dark-theme .info-card span{
    color:rgba(255,255,255,0.5);
}

.dark-theme .article-cta{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .article-cta h4{
    color:white;
}

.dark-theme .article-cta p{
    color:rgba(255,255,255,0.65);
}

.dark-theme .share-btn{
    background:rgba(255,255,255,0.07);
    color:rgba(255,255,255,0.75);
}

/* ===================================================
   LIGHT THEME
=================================================== */

.light-theme .back-btn{
    color:#475569;
}

.light-theme .back-btn:hover{
    color:#0f172a;
}

.light-theme .article-title{
    color:#0f172a;
}

.light-theme .article-body{
    color:#334155;
}

.light-theme .article-body h3{
    color:#0f172a;
}

.light-theme .article-tag{
    background:rgba(34,197,94,0.12);
    color:#16a34a;
}

.light-theme .article-highlight{
    background:rgba(34,197,94,0.07);
    color:#1e4034;
}

.light-theme .info-card{
    background:#f8fafc;
    border:1px solid rgba(15,23,42,0.07);
}

.light-theme .info-card strong{
    color:#0f172a;
}

.light-theme .info-card span{
    color:#64748b;
}

.light-theme .article-cta{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 4px 20px rgba(15,23,42,0.06);
}

.light-theme .article-cta h4{
    color:#0f172a;
}

.light-theme .article-cta p{
    color:#475569;
}

.light-theme .share-btn{
    background:#f1f5f9;
    color:#475569;
}

/* ===================================================
   MOBILE
=================================================== */

@media (max-width:768px){

    .article-title{
        font-size:1.7rem;
    }

    .article-hero{
        height:260px;
    }

    .article-info-grid{
        grid-template-columns:1fr;
    }

    .article-share{
        flex-direction:column;
        align-items:flex-start;
    }

}
</style>
</head>
<body>
<a href="community_news.php" class="back-btn ms-5 mt-5">
        <i class="bi bi-arrow-left"></i> 
    </a>
<div class="article-page">

   

    <img
        src="../uploads/communitypic.png"
        alt="Community Fundraising Success"
        class="article-hero">

    <div class="article-meta">
        <span class="article-date">02 June 2026</span>

        <span class="article-tag">
            <i class="bi bi-heart-fill me-1"></i>
            Fundraising
        </span>
    </div>

    <h1 class="article-title">
        Community Fundraising Success
    </h1>

    <div class="article-divider"></div>

    <div class="article-body">

        <p>
            Thanks to the incredible generosity of our supporters,
            the recent Community Connect fundraising campaign exceeded
            its original target and achieved remarkable results for
            local initiatives.
        </p>

        <p>
            Over six weeks, residents, volunteers, businesses and
            community leaders joined forces to raise funds that will
            directly support educational programmes, emergency relief
            assistance and community development projects.
        </p>

        <div class="article-highlight">
            "Every donation represented hope, compassion and belief
            in a stronger community. Together, we've proven that
            small contributions can create a huge impact."
            — Community Connect Team
        </div>

        <h3>Campaign Highlights</h3>

        <p>
            The fundraising effort featured charity drives,
            community events, online donation campaigns and
            corporate sponsorship partnerships. Participation
            exceeded expectations and demonstrated the strength
            of community collaboration.
        </p>

        <div class="article-info-grid">

            <div class="info-card">
                <i class="bi bi-cash-stack"></i>
                <strong>RM85,000</strong>
                <span>Total Funds Raised</span>
            </div>

            <div class="info-card">
                <i class="bi bi-people-fill"></i>
                <strong>420+</strong>
                <span>Community Donors</span>
            </div>

            <div class="info-card">
                <i class="bi bi-heart-fill"></i>
                <strong>12</strong>
                <span>Projects Supported</span>
            </div>

        </div>

        <h3>How The Funds Will Be Used</h3>

        <p>
            Funds raised through the campaign will be allocated to
            several important initiatives including educational
            workshops, food assistance programmes, environmental
            activities and emergency aid support for families
            facing unexpected hardship.
        </p>

        <p>
            A portion of the funding will also be invested in
            expanding community outreach programmes, ensuring
            that more individuals can access resources and
            opportunities that improve their quality of life.
        </p>

        <h3>Community Impact</h3>

        <p>
            The campaign has already enabled multiple projects to
            move forward earlier than planned. Local organisations
            have reported increased engagement, while families
            benefiting from assistance programmes have expressed
            appreciation for the support received.
        </p>

        <p>
            Beyond the financial success, the campaign strengthened
            relationships between residents, volunteers and partner
            organisations, creating a foundation for future
            community-driven initiatives.
        </p>

        <h3>Looking Ahead</h3>

        <p>
            Following this success, Community Connect plans to
            launch additional fundraising campaigns focused on
            youth development, digital literacy, environmental
            sustainability and healthcare support programmes.
        </p>

        <p>
            We invite everyone to continue supporting future
            initiatives and remain part of our mission to build
            stronger, more connected communities.
        </p>

    </div>

    <div class="article-cta">

        <h4>
            <i class="bi bi-heart-fill me-2" style="color:#22c55e;"></i>
            Continue Making A Difference
        </h4>

        <p>
            Your support helps us expand programmes and create
            meaningful impact throughout the community.
        </p>

        <a href="donate.php" class="cta-btn">
            <i class="bi bi-cash-coin"></i>
            Donate Now
        </a>

    </div>

    <div class="article-share">

        <span class="share-label">
            Share this article:
        </span>

        <a href="https://facebook.com/" class="share-btn">
            <i class="bi bi-facebook"></i>
            Facebook
        </a>

        <a href="https://twitter.com/" class="share-btn">
            <i class="bi bi-twitter-x"></i>
            X
        </a>

        <a href="#" class="share-btn">
            <i class="bi bi-link-45deg"></i>
            Copy Link
        </a>

    </div>

    <div class="footer-note">
        Published 02 June 2026 &nbsp;·&nbsp; Community Connect Team
    </div>

</div>
</body>
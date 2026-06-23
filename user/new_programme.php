<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Volunteer Programme Launched</title>
<style>

.article-page {
    max-width: 860px;
    margin: 0 auto;
    padding: 30px 20px 70px;
}



/* ── Hero image ── */
.article-hero {
    width: 100%;
    height: 380px;
    object-fit: cover;
    border-radius: 24px;
    margin-bottom: 32px;
}

/* ── Meta ── */
.article-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 14px;
    flex-wrap: wrap;
}

.article-date {
    font-weight: 700;
    font-size: 0.9rem;
    color: #22c55e;
}

.article-tag {
    font-size: 0.78rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 50px;
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
}

/* ── Title ── */
.article-title {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.25;
    margin-bottom: 10px;
}

/* ── Divider ── */
.article-divider {
    height: 3px;
    width: 60px;
    border-radius: 99px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    margin: 20px 0 28px;
}

/* ── Body ── */
.article-body {
    font-size: 1rem;
    line-height: 1.85;
}

.article-body p {
    margin-bottom: 20px;
}

.article-body h3 {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 32px 0 12px;
}

/* ── Highlight box ── */
.article-highlight {
    border-left: 4px solid #22c55e;
    border-radius: 0 16px 16px 0;
    padding: 18px 22px;
    margin: 28px 0;
    font-style: italic;
    font-size: 1.05rem;
    line-height: 1.7;
}

/* ── Info cards ── */
.article-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin: 28px 0;
}

.info-card {
    border-radius: 16px;
    padding: 20px;
    text-align: center;
}

.info-card i {
    font-size: 1.5rem;
    color: #22c55e;
    margin-bottom: 10px;
    display: block;
}

.info-card strong {
    display: block;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 4px;
}

.info-card span {
    font-size: 0.82rem;
    opacity: 0.65;
}

/* ── CTA ── */
.article-cta {
    border-radius: 20px;
    padding: 36px;
    text-align: center;
    margin-top: 40px;
}

.article-cta h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.article-cta p {
    opacity: 0.7;
    margin-bottom: 20px;
    font-size: 0.93rem;
}

.cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 26px;
    border-radius: 14px;
    font-weight: 600;
    text-decoration: none;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: opacity 0.2s;
}

.cta-btn:hover { opacity: 0.88; color: white; }

/* ── Share row ── */
.article-share {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.share-label {
    font-size: 0.85rem;
    font-weight: 600;
    opacity: 0.6;
}

.share-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: opacity 0.2s;
}

.share-btn:hover { opacity: 0.8; }

.footer-note {
    text-align: center;
    margin-top: 50px;
    font-size: 0.78rem;
    opacity: 0.4;
}

/* ════ DARK ════ */
.dark-theme .back-btn               { color: rgba(255,255,255,0.65); }
.dark-theme .back-btn:hover         { color: white; }
.dark-theme .article-title          { color: white; }
.dark-theme .article-body           { color: rgba(255,255,255,0.82); }
.dark-theme .article-body h3        { color: white; }
.dark-theme .article-tag            { background: rgba(34,197,94,0.15); color: #4ade80; }
.dark-theme .article-highlight      { background: rgba(34,197,94,0.07); color: rgba(255,255,255,0.85); }
.dark-theme .info-card              { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); }
.dark-theme .info-card strong       { color: white; }
.dark-theme .info-card span         { color: rgba(255,255,255,0.5); }
.dark-theme .article-cta            { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); }
.dark-theme .article-cta h4         { color: white; }
.dark-theme .article-cta p          { color: rgba(255,255,255,0.65); }
.dark-theme .share-btn              { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.75); }

/* ════ LIGHT ════ */
.light-theme .back-btn              { color: #475569; }
.light-theme .back-btn:hover        { color: #0f172a; }
.light-theme .article-title         { color: #0f172a; }
.light-theme .article-body          { color: #334155; }
.light-theme .article-body h3       { color: #0f172a; }
.light-theme .article-highlight     { background: rgba(34,197,94,0.07); color: #1e4034; }
.light-theme .info-card             { background: #f8fafc; border: 1px solid rgba(15,23,42,0.07); }
.light-theme .info-card strong      { color: #0f172a; }
.light-theme .article-cta           { background: rgba(255,255,255,0.92); border: 1px solid rgba(15,23,42,0.08); box-shadow: 0 4px 20px rgba(15,23,42,0.06); }
.light-theme .article-cta h4        { color: #0f172a; }
.light-theme .share-btn             { background: #f1f5f9; color: #475569; }

</style>
</head>
<body>
<a href="community_news.php" class="back-btn ms-5 mt-5">
        <i class="bi bi-arrow-left"></i> 
    </a>
<div class="article-page">

    

    <img
        src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=860&auto=format&fit=crop"
        alt="Volunteers standing together"
        class="article-hero">

    <div class="article-meta">
        <span class="article-date">12 June 2026</span>
        <span class="article-tag"><i class="bi bi-people-fill me-1"></i>Volunteering</span>
    </div>

    <h1 class="article-title">New Volunteer Programme Launched</h1>
    <div class="article-divider"></div>

    <div class="article-body">

        <p>
            We are thrilled to announce the launch of our newest volunteer programme,
            designed to connect dedicated individuals with local families who need support most.
            This initiative reflects our ongoing commitment to strengthening community bonds
            and uplifting those around us.
        </p>

        <div class="article-highlight">
            "Every volunteer brings us one step closer to a community where no family
            is left behind." — Programme Director
        </div>

        <h3>What the Programme Offers</h3>

        <p>
            The programme is structured to match volunteers with tasks that suit their
            skills and availability — from tutoring children and assisting elderly residents
            to helping families navigate community resources. No prior experience is required;
            all volunteers receive a full orientation before joining any activity.
        </p>

        <div class="article-info-grid">
            <div class="info-card">
                <i class="bi bi-calendar-check"></i>
                <strong>Flexible Hours</strong>
                <span>As little as 2 hrs/week</span>
            </div>
            <div class="info-card">
                <i class="bi bi-geo-alt"></i>
                <strong>Community-Based</strong>
                <span>Roles near you</span>
            </div>
            <div class="info-card">
                <i class="bi bi-award"></i>
                <strong>Certified</strong>
                <span>Certificate on completion</span>
            </div>
        </div>

        <h3>Who Can Join?</h3>

        <p>
            The programme is open to all community members aged 16 and above. Whether you
            are a student looking for meaningful experience, a working professional who
            wants to give back on weekends, or a retiree with skills to share — there is
            a role for you.
        </p>

        <p>
            Registration takes under five minutes. Once approved, our coordinators will
            reach out within 48 hours to discuss placement options that fit your schedule
            and interests.
        </p>

        <h3>Our Impact So Far</h3>

        <p>
            Since piloting this initiative in early 2026, our volunteers have contributed
            over 1,200 hours of service and supported more than 80 local families.
            The response from both volunteers and recipients has been overwhelmingly positive,
            and we are now scaling the programme to reach even more households across the region.
        </p>

    </div>

    <!-- CTA -->
    <div class="article-cta">
        <h4><i class="bi bi-heart-fill me-2" style="color:#22c55e;"></i>Ready to Make a Difference?</h4>
        <p>Join hundreds of volunteers already changing lives in our community.</p>
        <a href="volunteer_register.php" class="cta-btn">
            <i class="bi bi-person-plus"></i>
            Sign Up to Volunteer
        </a>
    </div>

    <!-- Share -->
    <div class="article-share">
        <span class="share-label">Share this article:</span>
        <a href="https://facebook.com/" class="share-btn"><i class="bi bi-facebook"></i> Facebook</a>
        <a href="https://twitter.com/" class="share-btn"><i class="bi bi-twitter-x"></i> X</a>
        <a href="#" class="share-btn"><i class="bi bi-link-45deg"></i> Copy Link</a>
    </div>

    <div class="footer-note">Published 12 June 2026 &nbsp;·&nbsp; Community Team</div>

</div>

</body>
</html>
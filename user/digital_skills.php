<?php
include "../includes/theme.php";
include "../includes/header.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Digital Skills Workshop</title>
<style>

.article-page {
    max-width: 860px;
    margin: 0 auto;
    padding: 30px 20px 70px;
}



.article-hero {
    width: 100%;
    height: 380px;
    object-fit: cover;
    border-radius: 24px;
    margin-bottom: 32px;
}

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
}

.article-title {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.25;
    margin-bottom: 10px;
}

.article-divider {
    height: 3px;
    width: 60px;
    border-radius: 99px;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    margin: 20px 0 28px;
}

.article-body {
    font-size: 1rem;
    line-height: 1.85;
}

.article-body p  { margin-bottom: 20px; }
.article-body h3 { font-size: 1.2rem; font-weight: 700; margin: 32px 0 12px; }

.article-highlight {
    border-left: 4px solid #22c55e;
    border-radius: 0 16px 16px 0;
    padding: 18px 22px;
    margin: 28px 0;
    font-style: italic;
    font-size: 1.05rem;
    line-height: 1.7;
}

/* Skills list */
.skills-list {
    list-style: none;
    padding: 0;
    margin: 0 0 24px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
}

.skills-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 500;
}

.skills-list li i {
    color: #22c55e;
    font-size: 1rem;
    flex-shrink: 0;
}

/* Stats strip */
.stats-strip {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin: 32px 0;
}

.stat-item {
    border-radius: 16px;
    padding: 22px;
    text-align: center;
}

.stat-item .stat-num {
    font-size: 1.9rem;
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    margin-bottom: 6px;
}

.stat-item .stat-label {
    font-size: 0.8rem;
    opacity: 0.6;
}

/* CTA */
.article-cta {
    border-radius: 20px;
    padding: 36px;
    text-align: center;
    margin-top: 40px;
}

.article-cta h4 { font-size: 1.2rem; font-weight: 700; margin-bottom: 10px; }
.article-cta p  { opacity: 0.7; margin-bottom: 20px; font-size: 0.93rem; }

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

.article-share {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.share-label { font-size: 0.85rem; font-weight: 600; opacity: 0.6; }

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
.dark-theme .back-btn            { color: rgba(255,255,255,0.65); }
.dark-theme .back-btn:hover      { color: white; }
.dark-theme .article-title       { color: white; }
.dark-theme .article-body        { color: rgba(255,255,255,0.82); }
.dark-theme .article-body h3     { color: white; }
.dark-theme .article-tag         { background: rgba(34,197,94,0.15); color: #4ade80; }
.dark-theme .article-highlight   { background: rgba(34,197,94,0.07); color: rgba(255,255,255,0.85); }
.dark-theme .skills-list li      { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); color: rgba(255,255,255,0.8); }
.dark-theme .stat-item           { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); }
.dark-theme .stat-item .stat-label { color: rgba(255,255,255,0.5); }
.dark-theme .article-cta         { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); }
.dark-theme .article-cta h4      { color: white; }
.dark-theme .article-cta p       { color: rgba(255,255,255,0.65); }
.dark-theme .share-btn           { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.75); }

/* ════ LIGHT ════ */
.light-theme .back-btn           { color: #475569; }
.light-theme .back-btn:hover     { color: #0f172a; }
.light-theme .article-title      { color: #0f172a; }
.light-theme .article-body       { color: #334155; }
.light-theme .article-body h3    { color: #0f172a; }
.light-theme .article-tag        { background: rgba(34,197,94,0.12); color: #16a34a; }
.light-theme .article-highlight  { background: rgba(34,197,94,0.07); color: #1e4034; }
.light-theme .skills-list li     { background: #f8fafc; border: 1px solid rgba(15,23,42,0.07); color: #334155; }
.light-theme .stat-item          { background: #f8fafc; border: 1px solid rgba(15,23,42,0.07); }
.light-theme .stat-item .stat-label { color: #64748b; }
.light-theme .article-cta        { background: rgba(255,255,255,0.92); border: 1px solid rgba(15,23,42,0.08); box-shadow: 0 4px 20px rgba(15,23,42,0.06); }
.light-theme .article-cta h4     { color: #0f172a; }
.light-theme .share-btn          { background: #f1f5f9; color: #475569; }

</style>
</head>
<body>
 <a href="community_news.php" class="back-btn mt-5 ms-5">
        <i class="bi bi-arrow-left"></i>
    </a>
<div class="article-page">

    

    <img
        src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=860&auto=format&fit=crop"
        alt="Workshop participants collaborating on laptops"
        class="article-hero">

    <div class="article-meta">
        <span class="article-date">08 June 2026</span>
        <span class="article-tag"><i class="bi bi-laptop me-1"></i>Digital Skills</span>
    </div>

    <h1 class="article-title">Digital Skills Workshop</h1>
    <div class="article-divider"></div>

    <div class="article-body">

        <p>
            Our Digital Skills Workshop brought together community members from all
            walks of life for an intensive day of hands-on learning. Led by industry
            experts, participants walked away with practical, job-ready skills
            that they can apply immediately.
        </p>

        <div class="article-highlight">
            "I never thought I'd be confident using spreadsheets, but after today
            I feel like I can actually do this." — Workshop Participant
        </div>

        <h3>What Participants Learned</h3>

        <p>
            The workshop covered a broad range of digital competencies, balancing
            beginner-friendly foundations with more advanced tools for those
            ready to go further.
        </p>

        <ul class="skills-list">
            <li><i class="bi bi-check-circle-fill"></i> Microsoft Office &amp; Google Workspace</li>
            <li><i class="bi bi-check-circle-fill"></i> Spreadsheet data management</li>
            <li><i class="bi bi-check-circle-fill"></i> Online safety &amp; privacy basics</li>
            <li><i class="bi bi-check-circle-fill"></i> Email &amp; professional communication</li>
            <li><i class="bi bi-check-circle-fill"></i> Introduction to AI tools</li>
            <li><i class="bi bi-check-circle-fill"></i> Job-seeking online platforms</li>
        </ul>

        <!-- Stats -->
        <div class="stats-strip">
            <div class="stat-item">
                <div class="stat-num">94</div>
                <div class="stat-label">Participants</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">6</div>
                <div class="stat-label">Industry Experts</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">98%</div>
                <div class="stat-label">Satisfaction Rate</div>
            </div>
        </div>

        <h3>Delivered by Industry Experts</h3>

        <p>
            Each session was facilitated by a practitioner working in the field — not
            a generic trainer, but someone who uses these tools daily in their profession.
            Participants could ask real questions and receive practical, contextualised answers.
        </p>

        <h3>What Comes Next</h3>

        <p>
            Based on the success of this workshop, we will be running two further sessions
            in August and October 2026. Seats are limited to ensure every participant
            receives individual attention. Priority registration is open to those who
            attended today's event, and general registration opens on 1 July 2026.
        </p>

    </div>

    <div class="article-cta">
        <h4><i class="bi bi-mortarboard-fill me-2" style="color:#22c55e;"></i>Register for the Next Session</h4>
        <p>Seats are limited — secure your spot before general registration opens.</p>
        <a href="workshop_register.php" class="cta-btn">
            <i class="bi bi-calendar-plus"></i>
            Reserve My Seat
        </a>
    </div>

    <div class="article-share">
        <span class="share-label">Share this article:</span>
        <a href="https://facebook.com/" class="share-btn"><i class="bi bi-facebook"></i> Facebook</a>
        <a href="https://twitter.com/" class="share-btn"><i class="bi bi-twitter-x"></i> X</a>
        <a href="#" class="share-btn"><i class="bi bi-link-45deg"></i> Copy Link</a>
    </div>

    <div class="footer-note">Published 08 June 2026 &nbsp;·&nbsp; Community Team</div>

</div>

</body>
</html>
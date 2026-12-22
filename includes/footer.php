<?php
if (!function_exists('footerLink')) {
    function footerLink(string $page): string
    {
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');

        if (strpos($scriptDir, '/admin') !== false || strpos($scriptDir, '/auth') !== false) {
            return '../user/' . ltrim($page, '/');
        }

        return ltrim($page, '/');
    }
}
?>

<style>
.site-footer {
    width: 100%;
    margin-top: 3rem;
    margin-bottom: 0 !important;
    border-top: 1px solid transparent;
    box-sizing: border-box;
}

/* Full bleed inside main-content (counters sidebar layout padding) */
.main-content > .site-footer {
    margin-left: -25px;
    margin-right: -25px;
    width: calc(100% + 50px);
}

.dark-theme .site-footer {
    border-top-color: rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.03);
}

.light-theme .site-footer {
    border-top-color: #e2e8f0;
    background: rgba(255, 255, 255, 0.6);
}

.site-footer-inner {
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 2.5rem 2rem 1.5rem;
    box-sizing: border-box;
}

.site-footer-top {
    display: grid;
    grid-template-columns: 1.2fr 2fr;
    gap: 2.5rem;
    margin-bottom: 2rem;
}

.site-footer-brand .brand-name {
    font-family: var(--font-display);
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0 0 0.5rem;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.site-footer-brand p {
    margin: 0;
    max-width: 320px;
    font-size: 0.88rem;
    line-height: 1.6;
}

.dark-theme .site-footer-brand p { color: #ffffff; }
.light-theme .site-footer-brand p { color: #64748b; }

.site-footer-nav {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.site-footer-col h6 {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin: 0 0 0.85rem;
}

.dark-theme .site-footer-col h6 { color: #e2e8f0; }
.light-theme .site-footer-col h6 { color: #0f172a; }

.site-footer-col a {
    display: block;
    font-size: 0.88rem;
    text-decoration: none;
    margin-bottom: 0.55rem;
    transition: color 0.15s ease;
}

.dark-theme .site-footer-col a { color: #ffffff; }
.light-theme .site-footer-col a { color: #64748b; }

.site-footer-col a:hover { color: #22c55e; }

.site-footer-divider {
    height: 1px;
    margin-bottom: 1.25rem;
}

.dark-theme .site-footer-divider { background: rgba(255, 255, 255, 0.08); }
.light-theme .site-footer-divider { background: #e2e8f0; }

.site-footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
}

.site-footer-copy {
    font-size: 0.82rem;
}

.dark-theme .site-footer-copy { color: #ffffff; }
.light-theme .site-footer-copy { color: #94a3b8; }

.site-footer-legal {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.site-footer-legal a {
    font-size: 0.82rem;
    text-decoration: none;
    transition: color 0.15s ease;
}

.dark-theme .site-footer-legal a { color: #ffffff; }
.light-theme .site-footer-legal a { color: #64748b; }

.site-footer-legal a:hover { color: #22c55e; }

.site-footer-social {
    display: flex;
    gap: 8px;
}

.site-footer-social a {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.95rem;
    transition: 0.2s ease;
}

.dark-theme .site-footer-social a {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #cbd5e1;
}

.light-theme .site-footer-social a {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #475569;
}

.site-footer-social a:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    border-color: transparent;
}

@media (max-width: 992px) {
    .site-footer-top {
        grid-template-columns: 1fr;
        gap: 1.75rem;
    }

    .site-footer-nav {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .site-footer-nav {
        grid-template-columns: 1fr;
    }

    .site-footer-bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Loaded last on footer pages — removes empty strip below footer */
html,
body {
    min-height: 0 !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

.main-content {
    min-height: 0 !important;
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}

.site-footer {
    margin-bottom: 0 !important;
}
</style>

<footer class="site-footer">
    <div class="site-footer-inner">

        <div class="site-footer-top">
            <div class="site-footer-brand">
                <p class="brand-name">Community Connect</p>
                <p>Building stronger communities through volunteering, local programmes, and meaningful engagement.</p>
            </div>

            <div class="site-footer-nav">
                <div class="site-footer-col">
                    <h6>Resources</h6>
                    <a href="<?= htmlspecialchars(footerLink('community_news.php')) ?>">Community News</a>
                    <a href="<?= htmlspecialchars(footerLink('support_centre.php')) ?>">Support Centre</a>
                    <a href="<?= htmlspecialchars(footerLink('faq.php')) ?>">FAQs</a>
                    <a href="<?= htmlspecialchars(footerLink('community_guidelines.php')) ?>">Guidelines</a>
                    <a href="<?= htmlspecialchars(footerLink('signbridge.php')) ?>">SignBridge</a>
                </div>

                <div class="site-footer-col">
                    <h6>Company</h6>
                    <a href="<?= htmlspecialchars(footerLink('about.php')) ?>">About Us</a>
                    <a href="<?= htmlspecialchars(footerLink('our_team.php')) ?>">Our Team</a>
                    <a href="<?= htmlspecialchars(footerLink('contact_us.php')) ?>">Contact Us</a>
                    <a href="<?= htmlspecialchars(footerLink('services.php')) ?>">Services</a>
                </div>

                <div class="site-footer-col">
                    <h6>Get Involved</h6>
                    <a href="<?= htmlspecialchars(footerLink('donate.php')) ?>">Donate</a>
                    <a href="<?= htmlspecialchars(footerLink('fundraising.php')) ?>">Fundraising</a>
                    <a href="<?= htmlspecialchars(footerLink('new_programme.php')) ?>">New Programme</a>
                    <a href="<?= htmlspecialchars(footerLink('digital_skills.php')) ?>">Digital Skills</a>
                </div>
            </div>
        </div>

        <div class="site-footer-divider"></div>

        <div class="site-footer-bottom">
            <span class="site-footer-copy">&copy; <?= date('Y') ?> Community Connect. All rights reserved.</span>

            <div class="site-footer-legal">
                <a href="<?= htmlspecialchars(footerLink('privacy_policy.php')) ?>">Privacy</a>
                <a href="<?= htmlspecialchars(footerLink('terms_conditions.php')) ?>">Terms</a>
                <a href="<?= htmlspecialchars(footerLink('accessibility.php')) ?>">Accessibility</a>
                <a href="<?= htmlspecialchars(footerLink('cookies.php')) ?>">Cookies</a>
            </div>

            <div class="site-footer-social">
                <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                <a href="https://twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="bi bi-twitter-x"></i></a>
            </div>
        </div>

    </div>
</footer>

<?php include __DIR__ . '/chatbot_widget.php'; ?>

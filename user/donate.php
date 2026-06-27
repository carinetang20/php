<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$successMessage = '';
$errorMessage = '';

$userStmt = $conn->prepare('SELECT firstName, lastName, email, phone FROM users WHERE id = ? LIMIT 1');
$userStmt->bind_param('i', $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc() ?: [];

$defaultName  = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
$defaultEmail = $user['email'] ?? '';

$amounts = [10, 25, 50, 100, 250, 500];

$purposes = [
    'general'     => ['label' => 'General Community Fund', 'icon' => 'bi-heart'],
    'education'   => ['label' => 'Education Programmes',   'icon' => 'bi-book'],
    'family'      => ['label' => 'Family Assistance',      'icon' => 'bi-house-heart'],
    'environment' => ['label' => 'Environmental Projects', 'icon' => 'bi-tree'],
];

$paymentMethods = [
    'card'    => ['label' => 'Credit / Debit Card', 'icon' => 'bi-credit-card'],
    'bank'    => ['label' => 'Online Banking',      'icon' => 'bi-bank'],
    'ewallet' => ['label' => 'E-Wallet',            'icon' => 'bi-wallet2'],
];

$impactItems = [
    ['amount' => 'RM25',  'icon' => 'bi-book',         'text' => 'Supports educational materials for one student'],
    ['amount' => 'RM50',  'icon' => 'bi-basket',       'text' => 'Provides a week of food assistance for a family'],
    ['amount' => 'RM100', 'icon' => 'bi-tree',         'text' => 'Funds a community environmental activity'],
    ['amount' => 'RM250+','icon' => 'bi-people-fill',  'text' => 'Supports a major community development project'],
];

$stats = [
    ['value' => 'RM12,500+', 'label' => 'Raised this year'],
    ['value' => '340+',      'label' => 'Contributors'],
    ['value' => '8',         'label' => 'Active campaigns'],
];

$quickLinks = [
    ['icon' => 'bi-megaphone',       'label' => 'Fundraising News', 'link' => 'fundraising.php'],
    ['icon' => 'bi-grid',            'label' => 'Our Services',     'link' => 'services.php'],
    ['icon' => 'bi-envelope',        'label' => 'Contact Us',       'link' => 'contact_us.php'],
    ['icon' => 'bi-question-circle', 'label' => 'FAQ',              'link' => 'faq.php'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $amount  = (float) ($_POST['amount'] ?? 0);
    $purpose = trim($_POST['purpose'] ?? '');
    $payment = trim($_POST['payment'] ?? '');

    if ($name === '' || $email === '') {
        $errorMessage = 'Please fill in your name and email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } elseif ($amount < 1) {
        $errorMessage = 'Please select or enter a donation amount of at least RM1.';
    } elseif (!isset($purposes[$purpose])) {
        $errorMessage = 'Please select a valid donation purpose.';
    } elseif (!isset($paymentMethods[$payment])) {
        $errorMessage = 'Please select a payment method.';
    } else {
        $purposeLabel = $purposes[$purpose]['label'];
        $paymentLabel = $paymentMethods[$payment]['label'];
        $amountFormatted = number_format($amount, 2);

        $fullMessage = "Donation Pledge\n";
        $fullMessage .= "Amount: RM{$amountFormatted}\n";
        $fullMessage .= "Purpose: {$purposeLabel}\n";
        $fullMessage .= "Payment Method: {$paymentLabel}\n";
        $fullMessage .= "Name: {$name}\n";
        $fullMessage .= "Email: {$email}\n";
        $fullMessage .= "\nNote: This is a pledge recorded on the platform. Payment processing is handled offline by the admin team.";

        $type = 'Appreciation';
        $rating = 5.0;
        $insert = $conn->prepare('INSERT INTO feedback (user_id, type, message, rating) VALUES (?, ?, ?, ?)');
        $insert->bind_param('issd', $user_id, $type, $fullMessage, $rating);

        if ($insert->execute()) {
            header('Location: donate.php?success=1&amount=' . urlencode($amountFormatted));
            exit();
        }

        $errorMessage = 'Could not process your donation. Please try again.';
    }
}

if (isset($_GET['success'])) {
    $pledgedAmount = isset($_GET['amount']) ? htmlspecialchars($_GET['amount']) : '';
    $successMessage = $pledgedAmount !== ''
        ? "Thank you for your generous pledge of RM{$pledgedAmount}! Our team will contact you with payment instructions shortly."
        : 'Thank you for your donation pledge! Our team will be in touch shortly.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donate | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.donate-page {
    max-width: 960px;
    margin: 0 auto;
    padding: 1.5rem 1.25rem 0;
}

/* Hero */
.donate-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .donate-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .donate-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.donate-hero::before {
    content: "";
    position: absolute;
    top: -70px;
    right: -70px;
    width: 200px;
    height: 200px;
    background: rgba(34, 197, 94, 0.12);
    filter: blur(80px);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
    margin-bottom: 0.85rem;
    position: relative;
}

.donate-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.donate-hero p {
    font-size: 0.92rem;
    line-height: 1.65;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .donate-hero p { color: #94a3b8; }
.light-theme .donate-hero p { color: #64748b; }

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-top: 1.35rem;
    flex-wrap: wrap;
    position: relative;
}

.hero-stat strong {
    display: block;
    font-size: 1.2rem;
    font-weight: 800;
    color: #22c55e;
}

.hero-stat span {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.7;
}

/* Alerts */
.alert-box {
    border-radius: 14px;
    padding: 0.9rem 1.1rem;
    margin-bottom: 1.25rem;
    font-size: 0.88rem;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.alert-box i { flex-shrink: 0; margin-top: 2px; }

.alert-success {
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #16a34a;
}

.alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.22);
    color: #dc2626;
}

/* Layout */
.donate-grid {
    display: grid;
    grid-template-columns: 1.45fr 1fr;
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}

/* Form panel */
.form-panel {
    border-radius: 20px;
    padding: 1.5rem;
}

.dark-theme .form-panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .form-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.section-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #22c55e;
    margin-bottom: 0.85rem;
}

.section-label i { font-size: 1rem; }

/* Amount grid */
.amount-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 1rem;
}

.amount-btn {
    border: 1px solid rgba(34, 197, 94, 0.25);
    background: transparent;
    padding: 14px 8px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s ease;
    color: inherit;
}

.dark-theme .amount-btn { color: #cbd5e1; }
.light-theme .amount-btn { color: #475569; }

.amount-btn:hover,
.amount-btn.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.custom-amount {
    margin-bottom: 1.25rem;
}

.custom-amount label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.dark-theme .custom-amount label { color: #cbd5e1; }
.light-theme .custom-amount label { color: #475569; }

.amount-input-wrap {
    display: flex;
    align-items: stretch;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(34, 197, 94, 0.22);
}

.dark-theme .amount-input-wrap { background: rgba(255, 255, 255, 0.04); }
.light-theme .amount-input-wrap { background: #f8fafc; }

.amount-prefix {
    display: flex;
    align-items: center;
    padding: 0 14px;
    font-weight: 700;
    color: #22c55e;
    font-size: 0.9rem;
    border-right: 1px solid rgba(34, 197, 94, 0.15);
}

.amount-input-wrap input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    padding: 12px 14px;
    font-size: 0.9rem;
    font-family: inherit;
    min-width: 0;
}

.dark-theme .amount-input-wrap input { color: #f1f5f9; }
.light-theme .amount-input-wrap input { color: #0f172a; }

/* Form fields */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.dark-theme .form-group label { color: #cbd5e1; }
.light-theme .form-group label { color: #475569; }

.form-group label .req { color: #ef4444; }

.form-control-custom {
    width: 100%;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 0.9rem;
    font-family: inherit;
    border: 1px solid rgba(34, 197, 94, 0.22);
    transition: 0.2s ease;
    outline: none;
}

.dark-theme .form-control-custom {
    background: rgba(255, 255, 255, 0.04);
    color: #f1f5f9;
    border-color: rgba(255, 255, 255, 0.1);
}

.light-theme .form-control-custom {
    background: #f8fafc;
    color: #0f172a;
}

.form-control-custom:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

/* Purpose pills */
.purpose-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 1.25rem;
}

.purpose-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0.75rem 0.85rem;
    border-radius: 12px;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.22);
    background: transparent;
    color: inherit;
}

.dark-theme .purpose-pill { color: #cbd5e1; }
.light-theme .purpose-pill { color: #475569; }

.purpose-pill i { color: #22c55e; font-size: 1rem; flex-shrink: 0; }

.purpose-pill:hover,
.purpose-pill.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.purpose-pill:hover i,
.purpose-pill.active i { color: white; }

.purpose-pill input { display: none; }

/* Payment options */
.payment-options {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 1.25rem;
}

.payment-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0.85rem 1rem;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.22);
    font-size: 0.88rem;
    font-weight: 600;
}

.dark-theme .payment-card { color: #cbd5e1; background: rgba(255, 255, 255, 0.03); }
.light-theme .payment-card { color: #475569; background: #f8fafc; }

.payment-card i { color: #22c55e; font-size: 1.1rem; }

.payment-card:has(input:checked) {
    border-color: #22c55e;
    background: rgba(34, 197, 94, 0.1);
}

.payment-card input { accent-color: #22c55e; }

.btn-donate {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 22px;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
}

.btn-donate:hover { filter: brightness(1.05); }

.form-note {
    font-size: 0.75rem;
    margin-top: 0.75rem;
    text-align: center;
    opacity: 0.65;
}

/* Impact panel */
.impact-panel {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.impact-card {
    border-radius: 20px;
    padding: 1.5rem;
}

.dark-theme .impact-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .impact-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.impact-card h2 {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.impact-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(148, 163, 184, 0.15);
}

.impact-item:last-child { border-bottom: none; padding-bottom: 0; }

.impact-item > i {
    color: #22c55e;
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.impact-item strong {
    display: block;
    font-size: 0.9rem;
    font-weight: 800;
    color: #22c55e;
    margin-bottom: 2px;
}

.impact-item span {
    font-size: 0.82rem;
    line-height: 1.5;
}

.dark-theme .impact-item span { color: #94a3b8; }
.light-theme .impact-item span { color: #64748b; }

.trust-card {
    border-radius: 16px;
    padding: 1.1rem 1.15rem;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.dark-theme .trust-card {
    background: rgba(34, 197, 94, 0.08);
    border: 1px solid rgba(34, 197, 94, 0.18);
}

.light-theme .trust-card {
    background: rgba(34, 197, 94, 0.06);
    border: 1px solid rgba(34, 197, 94, 0.15);
}

.trust-card i {
    color: #22c55e;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.trust-card p {
    font-size: 0.82rem;
    line-height: 1.6;
    margin: 0;
}

.dark-theme .trust-card p { color: #94a3b8; }
.light-theme .trust-card p { color: #64748b; }

/* Quick links */
.quick-links {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 1.75rem;
}

.quick-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 1rem 0.5rem;
    border-radius: 16px;
    text-decoration: none;
    text-align: center;
    transition: 0.2s ease;
}

.dark-theme .quick-link {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #e2e8f0;
}

.light-theme .quick-link {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #334155;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
}

.quick-link:hover {
    border-color: rgba(34, 197, 94, 0.35);
    color: #22c55e;
    transform: translateY(-2px);
}

.quick-link i { font-size: 1.25rem; color: #22c55e; }
.quick-link span { font-size: 0.78rem; font-weight: 600; }

.updated-note {
    text-align: center;
    font-size: 0.8rem;
    opacity: 0.6;
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .donate-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
    .purpose-grid { grid-template-columns: 1fr; }
    .quick-links { grid-template-columns: repeat(2, 1fr); }
    .donate-hero h1 { font-size: 1.65rem; }
    .hero-stats { gap: 1.25rem; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="donate-page">

    <section class="donate-hero">
        <span class="hero-badge"><i class="bi bi-heart-fill"></i> Community Fundraising</span>
        <h1>Make a Difference Today</h1>
        <p>
            Every contribution helps us support families, education,
            environmental programmes, and community development projects.
        </p>
        <div class="hero-stats">
            <?php foreach ($stats as $stat): ?>
                <div class="hero-stat">
                    <strong><?= htmlspecialchars($stat['value']) ?></strong>
                    <span><?= htmlspecialchars($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($successMessage !== ''): ?>
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= $successMessage ?></span>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>
        <div class="alert-box alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= htmlspecialchars($errorMessage) ?></span>
        </div>
    <?php endif; ?>

    <div class="donate-grid">

        <div class="form-panel">
            <form method="POST" action="donate.php" id="donateForm">

                <div class="section-label">
                    <i class="bi bi-cash-stack"></i> Choose Amount
                </div>

                <div class="amount-grid" id="amountGrid">
                    <?php foreach ($amounts as $i => $amt): ?>
                        <button type="button"
                                class="amount-btn <?= $amt === 50 ? 'active' : '' ?>"
                                data-amount="<?= (int) $amt ?>">
                            RM<?= (int) $amt ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="custom-amount">
                    <label for="customAmount">Or enter a custom amount</label>
                    <div class="amount-input-wrap">
                        <span class="amount-prefix">RM</span>
                        <input type="number"
                               id="customAmount"
                               min="1"
                               step="1"
                               placeholder="Enter amount">
                    </div>
                </div>

                <input type="hidden" name="amount" id="amountField" value="50">

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name <span class="req">*</span></label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($defaultName) ?>"
                               placeholder="Your full name"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($defaultEmail) ?>"
                               placeholder="you@example.com"
                               required>
                    </div>
                </div>

                <div class="section-label">
                    <i class="bi bi-bullseye"></i> Donation Purpose
                </div>

                <div class="purpose-grid">
                    <?php $firstPurpose = array_key_first($purposes); ?>
                    <?php foreach ($purposes as $key => $purpose): ?>
                        <label class="purpose-pill <?= $key === $firstPurpose ? 'active' : '' ?>">
                            <input type="radio"
                                   name="purpose"
                                   value="<?= htmlspecialchars($key) ?>"
                                   <?= $key === $firstPurpose ? 'checked' : '' ?>>
                            <i class="bi <?= htmlspecialchars($purpose['icon']) ?>"></i>
                            <?= htmlspecialchars($purpose['label']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="section-label">
                    <i class="bi bi-credit-card"></i> Payment Method
                </div>

                <div class="payment-options">
                    <?php $firstPayment = array_key_first($paymentMethods); ?>
                    <?php foreach ($paymentMethods as $key => $method): ?>
                        <label class="payment-card">
                            <input type="radio"
                                   name="payment"
                                   value="<?= htmlspecialchars($key) ?>"
                                   <?= $key === $firstPayment ? 'checked' : '' ?>>
                            <i class="bi <?= htmlspecialchars($method['icon']) ?>"></i>
                            <?= htmlspecialchars($method['label']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" name="submit" class="btn-donate">
                    <i class="bi bi-heart-fill"></i> Donate Now
                </button>

                <p class="form-note">
                    100% of your donation goes directly to community programmes.
                    Payment instructions will be sent to your email.
                </p>
            </form>
        </div>

        <div class="impact-panel">
            <div class="impact-card">
                <h2><i class="bi bi-stars me-2" style="color:#22c55e;"></i>Your Impact</h2>
                <?php foreach ($impactItems as $item): ?>
                    <div class="impact-item">
                        <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                        <div>
                            <strong><?= htmlspecialchars($item['amount']) ?></strong>
                            <span><?= htmlspecialchars($item['text']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="trust-card">
                <i class="bi bi-shield-check"></i>
                <p>
                    Community Connect is committed to transparency. Every donation
                    is tracked and allocated to the programme you choose. Read our
                    latest fundraising results on the Fundraising page.
                </p>
            </div>
        </div>

    </div>

    <div class="quick-links">
        <?php foreach ($quickLinks as $link): ?>
            <a href="<?= htmlspecialchars($link['link']) ?>" class="quick-link">
                <i class="bi <?= htmlspecialchars($link['icon']) ?>"></i>
                <span><?= htmlspecialchars($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <p class="updated-note">Thank you for supporting our community.</p>

</div>

<?php include "../includes/footer.php"; ?>

<script>
(function () {
    const amountBtns = document.querySelectorAll('.amount-btn');
    const customInput = document.getElementById('customAmount');
    const amountField = document.getElementById('amountField');

    function setAmount(value) {
        amountField.value = value;
    }

    amountBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            amountBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            customInput.value = '';
            setAmount(btn.dataset.amount);
        });
    });

    customInput.addEventListener('input', function () {
        amountBtns.forEach(function (b) { b.classList.remove('active'); });
        setAmount(customInput.value || 0);
    });

    document.querySelectorAll('.purpose-pill').forEach(function (pill) {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.purpose-pill').forEach(function (p) {
                p.classList.remove('active');
            });
            pill.classList.add('active');
            pill.querySelector('input').checked = true;
        });
    });
})();
</script>

</body>
</html>

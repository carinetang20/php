<?php
/** @var string $status */
/** @var array $config */
/** @var array $counts */
/** @var array $requests */
/** @var string $theme */
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($config['title']) ?> | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/status_requests.css">
<link rel="stylesheet" href="../includes/user_request_cards.css">
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">

<a href="user_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="status-page">

    <section class="status-hero status-hero--<?= htmlspecialchars($status) ?>">
        <span class="hero-badge">
            <i class="bi <?= htmlspecialchars($config['badge_icon']) ?>"></i>
            <?= htmlspecialchars($config['badge']) ?>
        </span>
        <h1><?= htmlspecialchars($config['title']) ?></h1>
        <p><?= htmlspecialchars($config['description']) ?></p>
        <div class="hero-count"><?= count($requests) ?></div>
    </section>

    <?php renderStatusNav($status, $counts); ?>

    <?php if (count($requests) > 0): ?>

        <div class="ur-list">
            <?php renderStatusRequestCards($requests, $config, $status); ?>
        </div>

        <script src="../includes/request_card_toggle.js" defer></script>

    <?php else: ?>

        <div class="empty-card">
            <div class="empty-icon empty-icon--<?= htmlspecialchars($status) ?>">
                <i class="bi <?= htmlspecialchars($config['status_icon']) ?>"></i>
            </div>
            <h4><?= htmlspecialchars($config['empty_title']) ?></h4>
            <p><?= htmlspecialchars($config['empty_text']) ?></p>
            <a href="<?= htmlspecialchars($config['empty_link']) ?>" class="btn-status">
                <i class="bi bi-grid"></i> <?= htmlspecialchars($config['empty_cta']) ?>
            </a>
        </div>

    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>

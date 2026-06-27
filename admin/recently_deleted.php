<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$search = trim($_GET['search'] ?? '');
$filter = trim($_GET['filter'] ?? 'all');

$categoryCounts = ['all' => 0];
$catResult = $conn->query('SELECT category, COUNT(*) AS cnt FROM deleted_services GROUP BY category ORDER BY category');
if ($catResult) {
    while ($catRow = $catResult->fetch_assoc()) {
        $category = $catRow['category'] !== null && $catRow['category'] !== '' ? $catRow['category'] : 'Uncategorised';
        $categoryCounts[$category] = (int) $catRow['cnt'];
        $categoryCounts['all'] += (int) $catRow['cnt'];
    }
}

$allowedFilters = array_merge(['all'], array_keys(array_diff_key($categoryCounts, ['all' => 0])));
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

function recentlyDeletedUrl(string $filter, string $search = ''): string
{
    $params = ['filter' => $filter];
    if ($search !== '') {
        $params['search'] = $search;
    }
    return 'recently_deleted.php?' . http_build_query($params);
}

$sql = 'SELECT * FROM deleted_services WHERE 1=1';
$params = [];
$types = '';

if ($filter !== 'all') {
    if ($filter === 'Uncategorised') {
        $sql .= ' AND (category IS NULL OR category = "")';
    } else {
        $sql .= ' AND category = ?';
        $params[] = $filter;
        $types .= 's';
    }
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $sql .= '
        AND (
            LOWER(service_name) LIKE LOWER(?)
            OR LOWER(category) LIKE LOWER(?)
        )
    ';
    $params = array_merge($params, [$like, $like]);
    $types .= 'ss';
}

$sql .= ' ORDER BY deleted_at DESC';

$stmt = $conn->prepare($sql);
if ($params !== []) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$listCount = $result ? $result->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recently Deleted | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.stat-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    font-size: 0.88rem;
    font-weight: 700;
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.stat-pill.clear {
    background: rgba(148, 163, 184, 0.12);
    color: #94a3b8;
    border-color: rgba(148, 163, 184, 0.25);
}

.filter-nav {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.filter-link {
    padding: 9px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 600;
    transition: 0.2s ease;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.dark-theme .filter-link {
    color: #cbd5e1;
    background: rgba(255, 255, 255, 0.04);
}

.light-theme .filter-link {
    color: #475569;
    background: rgba(255, 255, 255, 0.92);
}

.filter-link.active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
}

.search-form {
    margin-bottom: 22px;
}

.search-box {
    position: relative;
    width: 100%;
}

.search-box input {
    width: 100%;
    padding: 13px 46px 13px 16px;
    border-radius: 14px;
    border: 1px solid rgba(34, 197, 94, 0.2);
    outline: none;
    background: transparent;
    color: inherit;
    font-family: inherit;
    font-size: 0.92rem;
}

.search-box input:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
}

.search-box i {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #22c55e;
}

.deleted-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 16px;
}

.deleted-card {
    padding: 20px 22px;
    border-radius: 18px;
    transition: 0.2s ease;
}

.dark-theme .deleted-card {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.light-theme .deleted-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    color: #0f172a;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.deleted-card:hover {
    border-color: rgba(239, 68, 68, 0.3);
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 10px;
}

.category-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    padding: 4px 10px;
    border-radius: 999px;
    font-weight: 600;
    background: rgba(148, 163, 184, 0.12);
    color: #64748b;
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.record-id {
    font-size: 0.78rem;
    opacity: 0.55;
    font-weight: 600;
}

.service-name {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 14px;
    line-height: 1.35;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.info-row {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
}

.info-row i {
    color: #22c55e;
    width: 16px;
    flex-shrink: 0;
}

.card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid rgba(148, 163, 184, 0.15);
}

.deleted-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.date-text {
    font-size: 0.78rem;
    opacity: 0.65;
}

.empty-box {
    padding: 56px 28px;
    border-radius: 22px;
    text-align: center;
    max-width: 520px;
    margin: 24px auto 0;
}

.dark-theme .empty-box {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .empty-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.empty-icon-wrap {
    width: 88px;
    height: 88px;
    margin: 0 auto 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.empty-box.search .empty-icon-wrap {
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border-color: rgba(249, 115, 22, 0.2);
}

.empty-title {
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0 0 10px;
}

.dark-theme .empty-title { color: #f1f5f9; }
.light-theme .empty-title { color: #0f172a; }

.empty-text {
    margin: 0 auto;
    max-width: 380px;
    font-size: 0.92rem;
    line-height: 1.6;
}

.dark-theme .empty-text { color: #94a3b8; }
.light-theme .empty-text { color: #64748b; }

.empty-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.empty-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.25);
    background: rgba(34, 197, 94, 0.08);
    transition: 0.2s ease;
}

.empty-link:hover {
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
}

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="page-header">
        <div>
            <h1>Recently Deleted</h1>
            <p>
                <?php if ($filter === 'all'): ?>
                    Services removed from the platform are archived here for your reference.
                <?php else: ?>
                    Deleted services in the <?= htmlspecialchars($filter) ?> category.
                <?php endif; ?>
            </p>
        </div>
        <span class="stat-pill <?= $categoryCounts['all'] === 0 ? 'clear' : '' ?>">
            <i class="bi bi-trash"></i>
            <?= (int) $categoryCounts['all'] ?> deleted
        </span>
    </div>

    <?php if (count($allowedFilters) > 1): ?>
        <div class="filter-nav">
            <?php foreach ($allowedFilters as $tabFilter): ?>
                <a href="<?= htmlspecialchars(recentlyDeletedUrl($tabFilter, $search)) ?>"
                   class="filter-link <?= $filter === $tabFilter ? 'active' : '' ?>">
                    <?= htmlspecialchars($tabFilter === 'all' ? 'All Deleted' : $tabFilter) ?>
                    (<?= (int) ($categoryCounts[$tabFilter] ?? 0) ?>)
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="GET" class="search-form">
        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
        <div class="search-box">
            <input type="text"
                   name="search"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by service name or category...">
            <i class="bi bi-search"></i>
        </div>
    </form>

    <?php if ($result && $listCount > 0): ?>
        <div class="deleted-grid">
            <?php while ($row = $result->fetch_assoc()):
                $category = trim($row['category'] ?? '');
                $displayCategory = $category !== '' ? $category : 'Uncategorised';
            ?>
                <article class="deleted-card">
                    <div class="card-top">
                        <span class="category-badge">
                            <i class="bi bi-tag"></i>
                            <?= htmlspecialchars($displayCategory) ?>
                        </span>
                        <span class="record-id">#<?= (int) $row['id'] ?></span>
                    </div>

                    <h2 class="service-name"><?= htmlspecialchars($row['service_name'] ?? 'Untitled service') ?></h2>

                    <div class="info-list">
                        <?php if ($row['price'] !== null && $row['price'] !== ''): ?>
                            <div class="info-row">
                                <i class="bi bi-cash-stack"></i>
                                <span>RM <?= number_format((float) $row['price'], 2) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($row['deleted_at'])): ?>
                            <div class="info-row">
                                <i class="bi bi-clock-history"></i>
                                <span>Deleted <?= date('j M Y, g:i A', strtotime($row['deleted_at'])) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer">
                        <span class="deleted-badge">
                            <i class="bi bi-trash"></i>
                            Deleted
                        </span>
                        <?php if (!empty($row['deleted_at'])): ?>
                            <span class="date-text"><?= date('j M Y', strtotime($row['deleted_at'])) ?></span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

    <?php else: ?>
        <div class="empty-box <?= $search !== '' ? 'search' : 'all' ?>">
            <div class="empty-icon-wrap">
                <i class="bi <?= $search !== '' ? 'bi-search' : 'bi-trash3' ?>"></i>
            </div>

            <?php if ($search !== ''): ?>
                <h3 class="empty-title">No results found</h3>
                <p class="empty-text">
                    Nothing matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;. Try another service name or category.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(recentlyDeletedUrl($filter)) ?>" class="empty-link">
                        <i class="bi bi-x-circle"></i>
                        Clear search
                    </a>
                </div>
            <?php elseif ($filter !== 'all'): ?>
                <h3 class="empty-title">No deleted services here</h3>
                <p class="empty-text">
                    There are no deleted records in this category. Browse all deleted services instead.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(recentlyDeletedUrl('all')) ?>" class="empty-link">
                        <i class="bi bi-trash"></i>
                        View all deleted
                    </a>
                </div>
            <?php else: ?>
                <h3 class="empty-title">No deleted services</h3>
                <p class="empty-text">
                    When you remove a service from manage services, it will be archived and shown here.
                </p>
                <div class="empty-actions">
                    <a href="manage_services.php" class="empty-link">
                        <i class="bi bi-grid"></i>
                        Manage services
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</div>
</body>
</html>

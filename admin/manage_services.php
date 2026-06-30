<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/pagination_helpers.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    require_once '../includes/service_helpers.php';

    if (archiveAndDeleteService($conn, $delete_id)) {
        $_SESSION['success'] = 'Service archived. You can restore it from Recently Deleted.';
    } else {
        $_SESSION['error'] = 'Could not delete service. Please try again.';
    }

    header('Location: manage_services.php');
    exit();
}

$search = trim($_GET['search'] ?? '');
$filter = trim($_GET['filter'] ?? 'all');
$page   = paginationCurrentPage();
$perPage = 12;
$flashMessage = trim($_SESSION['success'] ?? '');
$flashError   = trim($_SESSION['error'] ?? '');
unset($_SESSION['success'], $_SESSION['error']);

$categoryCounts = ['all' => 0];
$catResult = $conn->query('SELECT category, COUNT(*) AS cnt FROM services GROUP BY category ORDER BY category');
if ($catResult) {
    while ($catRow = $catResult->fetch_assoc()) {
        $categoryCounts[$catRow['category']] = (int) $catRow['cnt'];
        $categoryCounts['all'] += (int) $catRow['cnt'];
    }
}

$allowedFilters = array_merge(['all'], array_keys(array_diff_key($categoryCounts, ['all' => 0])));
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

function manageServicesUrl(string $filter, string $search = '', int $page = 1): string
{
    return paginationUrl('manage_services.php', [
        'filter' => $filter,
        'search' => $search,
    ], $page);
}

$whereSql = ' FROM services WHERE 1=1';
$params = [];
$types = '';

if ($filter !== 'all') {
    $whereSql .= ' AND category = ?';
    $params[] = $filter;
    $types .= 's';
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $whereSql .= '
        AND (
            LOWER(title) LIKE LOWER(?)
            OR LOWER(description) LIKE LOWER(?)
            OR LOWER(location) LIKE LOWER(?)
            OR LOWER(category) LIKE LOWER(?)
        )
    ';
    $params = array_merge($params, [$like, $like, $like, $like]);
    $types .= 'ssss';
}

$countStmt = $conn->prepare('SELECT COUNT(*)' . $whereSql);
if ($params !== []) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalFiltered = (int) ($countStmt->get_result()->fetch_row()[0] ?? 0);

$pagination = buildPaginationMeta($totalFiltered, $page, $perPage);
$page = $pagination['page'];

$sql = 'SELECT *' . $whereSql . ' ORDER BY id ASC LIMIT ? OFFSET ?';
$dataTypes = $types . 'ii';
$dataParams = array_merge($params, [$pagination['per_page'], $pagination['offset']]);

$stmt = $conn->prepare($sql);
$stmt->bind_param($dataTypes, ...$dataParams);
$stmt->execute();
$result = $stmt->get_result();
$listCount = $result ? $result->num_rows : 0;

$paginationUrlBuilder = static fn (int $targetPage): string => manageServicesUrl($filter, $search, $targetPage);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Services | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
}

.btn-add:hover {
    filter: brightness(1.05);
    color: white;
    transform: translateY(-1px);
}

.search-form {
    width: 100%;
    margin: 0;
}

.search-form.standalone-search {
    margin-bottom: 0;
}

.results-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.results-summary {
    margin: 0;
    font-size: 0.88rem;
}

.dark-theme .results-summary { color: #94a3b8; }
.light-theme .results-summary { color: #64748b; }

.results-summary strong { color: #22c55e; }

.results-section .empty-box {
    width: 100%;
    max-width: none;
    margin: 0;
}

.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 16px;
    margin-top: 0;
}

.search-box {
    position: relative;
    width: 100%;
    max-width: none;
}

.search-box input {
    width: 100%;
    box-sizing: border-box;
    display: block;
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

.flash-msg {
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 18px;
    font-size: 0.92rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #22c55e;
}

.flash-msg.error {
    background: rgba(239, 68, 68, 0.12);
    border-color: rgba(239, 68, 68, 0.22);
    color: #ef4444;
}

.service-card {
    padding: 20px 22px;
    border-radius: 18px;
    transition: 0.2s ease;
    display: flex;
    flex-direction: column;
}

.dark-theme .service-card {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.light-theme .service-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    color: #0f172a;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.service-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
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
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.service-id {
    font-size: 0.78rem;
    opacity: 0.55;
    font-weight: 600;
}

.service-title {
    font-size: 1.15rem;
    font-weight: 700;
    margin: 0 0 10px;
    line-height: 1.35;
}

.service-description {
    font-size: 0.88rem;
    line-height: 1.6;
    opacity: 0.78;
    margin: 0 0 14px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 16px;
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

.card-actions {
    display: flex;
    gap: 10px;
    margin-top: auto;
    padding-top: 14px;
    border-top: 1px solid rgba(148, 163, 184, 0.15);
}

.btn-action {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 14px;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.btn-edit {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.btn-edit:hover {
    background: rgba(34, 197, 94, 0.18);
    color: #16a34a;
}

.btn-delete {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.btn-delete:hover {
    background: rgba(239, 68, 68, 0.16);
    color: #dc2626;
}

.empty-box {
    padding: 56px 28px;
    border-radius: 22px;
    text-align: center;
    max-width: 520px;
    margin: 0 auto;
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

.empty-clear-search {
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

.empty-clear-search:hover {
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
}

@media (max-width: 768px) {
    .hero-actions { width: 100%; }
    .btn-add { flex: 1; justify-content: center; }
    .card-actions { flex-direction: column; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <section class="news-hero">
        <span class="hero-badge"><i class="bi bi-grid"></i> Service Management</span>
        <h1>Manage Services</h1>
        <p>
            <?php if ($filter === 'all'): ?>
                Create, edit, and manage all community services.
            <?php else: ?>
                Services in the <?= htmlspecialchars($filter) ?> category.
            <?php endif; ?>
        </p>
        <div class="news-stats">
            <div class="news-stat">
                <strong><?= (int) $categoryCounts['all'] ?></strong>
                <span>Total Services</span>
            </div>
            <div class="news-stat">
                <strong><?= max(0, count($allowedFilters) - 1) ?></strong>
                <span>Categories</span>
            </div>
        </div>
        <div class="hero-actions">
            <a href="add_services.php" class="btn-add">
                <i class="bi bi-plus-circle"></i>
                Add Service
            </a>
        </div>
    </section>

    <?php if (count($allowedFilters) > 1): ?>
        <div class="section-label">Browse by category</div>
        <div class="filter-bar">
            <?php foreach ($allowedFilters as $tabFilter): ?>
                <a href="<?= htmlspecialchars(manageServicesUrl($tabFilter, $search)) ?>"
                   class="filter-btn <?= $filter === $tabFilter ? 'active' : '' ?>">
                    <?= htmlspecialchars($tabFilter === 'all' ? 'All Services' : $tabFilter) ?>
                    (<?= (int) ($categoryCounts[$tabFilter] ?? 0) ?>)
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($flashMessage !== ''): ?>
        <div class="flash-msg">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flashMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError !== ''): ?>
        <div class="flash-msg error" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($flashError) ?>
        </div>
    <?php endif; ?>

    <div class="results-section">
    <form method="GET" class="search-form standalone-search">
        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
        <div class="search-box">
            <input type="text"
                   name="search"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by title, location, category, or description...">
            <i class="bi bi-search"></i>
        </div>
    </form>

    <?php if ($listCount > 0): ?>
        <p class="results-summary">
            Showing <strong><?= (int) $pagination['start_item'] ?>–<?= (int) $pagination['end_item'] ?></strong>
            of <strong><?= (int) $pagination['total_items'] ?></strong> service<?= $pagination['total_items'] === 1 ? '' : 's' ?>
        </p>
    <?php endif; ?>

    <?php if ($result && $listCount > 0): ?>
        <div class="cards-grid">
            <?php while ($row = $result->fetch_assoc()):
                $eventDate = !empty($row['event_date']) ? date('j M Y', strtotime($row['event_date'])) : 'Date TBC';
                $startTime = !empty($row['start_time']) ? date('g:i A', strtotime($row['start_time'])) : '';
                $endTime   = !empty($row['end_time']) ? date('g:i A', strtotime($row['end_time'])) : '';
            ?>
                <article class="service-card">
                    <div class="card-top">
                        <span class="category-badge">
                            <i class="bi bi-tag"></i>
                            <?= htmlspecialchars($row['category'] ?? 'General') ?>
                        </span>
                        <span class="service-id">#<?= (int) $row['id'] ?></span>
                    </div>

                    <h2 class="service-title"><?= htmlspecialchars($row['title']) ?></h2>
                    <p class="service-description"><?= htmlspecialchars($row['description']) ?></p>

                    <div class="info-list">
                        <div class="info-row">
                            <i class="bi bi-geo-alt"></i>
                            <span><?= htmlspecialchars($row['location']) ?></span>
                        </div>
                        <div class="info-row">
                            <i class="bi bi-calendar-event"></i>
                            <span><?= htmlspecialchars($eventDate) ?></span>
                        </div>
                        <?php if ($startTime !== '' && $endTime !== ''): ?>
                            <div class="info-row">
                                <i class="bi bi-clock"></i>
                                <span><?= htmlspecialchars($startTime) ?> – <?= htmlspecialchars($endTime) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="info-row">
                            <i class="bi bi-people"></i>
                            <span><?= (int) $row['slots_available'] ?> slots available</span>
                        </div>
                    </div>

                    <div class="card-actions">
                        <a href="edit_services.php?id=<?= (int) $row['id'] ?>" class="btn-action btn-edit">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </a>
                        <a href="manage_services.php?delete=<?= (int) $row['id'] ?>"
                           class="btn-action btn-delete"
                           data-cc-confirm="This service will be archived and removed from active listings."
                           data-cc-confirm-title="Delete service?"
                           data-cc-confirm-variant="danger"
                           data-cc-confirm-btn="Delete">
                            <i class="bi bi-trash"></i>
                            Delete
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php include '../includes/pagination_nav.php'; ?>

    <?php else: ?>
        <div class="empty-box <?= $search !== '' ? 'search' : htmlspecialchars($filter) ?>">
            <div class="empty-icon-wrap">
                <i class="bi <?= $search !== '' ? 'bi-search' : ($filter === 'all' ? 'bi-grid' : 'bi-tag') ?>"></i>
            </div>

            <?php if ($search !== ''): ?>
                <h3 class="empty-title">No results found</h3>
                <p class="empty-text">
                    Nothing matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;. Try another title, location, or category.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(manageServicesUrl($filter)) ?>" class="empty-clear-search">
                        <i class="bi bi-x-circle"></i>
                        Clear search
                    </a>
                </div>
            <?php elseif ($filter !== 'all'): ?>
                <h3 class="empty-title">No <?= htmlspecialchars($filter) ?> services</h3>
                <p class="empty-text">
                    There are no services in this category yet. Add one or browse all services instead.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(manageServicesUrl('all')) ?>" class="empty-clear-search">
                        <i class="bi bi-grid"></i>
                        View all services
                    </a>
                    <a href="add_services.php" class="btn-add">
                        <i class="bi bi-plus-circle"></i>
                        Add Service
                    </a>
                </div>
            <?php else: ?>
                <h3 class="empty-title">No services yet</h3>
                <p class="empty-text">
                    Add your first community service to start accepting volunteer applications from users.
                </p>
                <div class="empty-actions">
                    <a href="add_services.php" class="btn-add">
                        <i class="bi bi-plus-circle"></i>
                        Add Service
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    </div>

</div>
</div>
</body>
</html>

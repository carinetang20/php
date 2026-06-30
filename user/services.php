<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/service_helpers.php";
include "../includes/pagination_helpers.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$page     = paginationCurrentPage();
$perPage  = 9;

$whereSql = ' FROM services WHERE 1=1';
$params   = [];
$types    = '';

if ($search !== '') {
    $whereSql .= ' AND (title LIKE ? OR description LIKE ? OR location LIKE ?)';
    $likeSearch = '%' . $search . '%';
    $params[] = $likeSearch;
    $params[] = $likeSearch;
    $params[] = $likeSearch;
    $types .= 'sss';
}

if ($category !== '') {
    $whereSql .= ' AND category = ?';
    $params[] = $category;
    $types .= 's';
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

$services = [];
while ($row = $result->fetch_assoc()) {
    $slots = serviceSlotInfo($conn, $row);
    $row['approved_count']  = $slots['approved_pax'];
    $row['remaining_slots'] = $slots['remaining_slots'];
    $row['is_full']         = $slots['is_full'];
    $services[] = $row;
}

$resultCount = count($services);
$totalAll    = (int) ($conn->query("SELECT COUNT(*) FROM services")->fetch_row()[0] ?? 0);

if (isset($_GET['joined'])) {
    header('Location: user_requests.php?submitted=1');
    exit();
}

$categories = [];
$catResult = $conn->query("SELECT DISTINCT category FROM services WHERE category IS NOT NULL AND category != '' ORDER BY category");
while ($catRow = $catResult->fetch_assoc()) {
    $categories[] = $catRow['category'];
}

function servicesPageUrl(string $search = '', string $category = '', int $page = 1): string
{
    return paginationUrl('services.php', [
        'search'   => $search,
        'category' => $category,
    ], $page);
}

$paginationUrlBuilder = static fn (int $targetPage): string => servicesPageUrl($search, $category, $targetPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Services | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.services-page {
    max-width: 1380px;
    margin: 0 auto;
    padding: 52px 1.25rem 0;
}

/* Hero */
.services-hero {
    border-radius: 24px;
    padding: 2.25rem 2rem;
    text-align: center;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: hidden;
}

.dark-theme .services-hero {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
}

.light-theme .services-hero {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.services-hero::before {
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

.services-hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.2rem;
    margin-bottom: 0.5rem;
    position: relative;
}

.services-hero p {
    font-size: 0.92rem;
    line-height: 1.6;
    max-width: 520px;
    margin: 0 auto;
    position: relative;
}

.dark-theme .services-hero p { color: #94a3b8; }
.light-theme .services-hero p { color: #64748b; }

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 1.75rem;
    flex-wrap: wrap;
    margin-top: 1.25rem;
    position: relative;
}

.hero-stat strong {
    display: block;
    font-size: 1.35rem;
    font-weight: 800;
    color: #22c55e;
    line-height: 1;
}

.hero-stat span {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.7;
}

/* Search */
.search-panel {
    border-radius: 20px;
    padding: 1.35rem 1.35rem 1.15rem;
    margin-bottom: 1.5rem;
}

.dark-theme .search-panel {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .search-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.search-panel-label {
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

.search-toolbar {
    display: flex;
    align-items: stretch;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(34, 197, 94, 0.22);
    transition: 0.2s ease;
}

.search-toolbar:focus-within {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.dark-theme .search-toolbar {
    background: rgba(255, 255, 255, 0.04);
}

.light-theme .search-toolbar {
    background: #f8fafc;
}

.search-field {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 14px;
    min-width: 0;
    border-right: 1px solid rgba(34, 197, 94, 0.15);
}

.search-field > i {
    color: #22c55e;
    font-size: 1rem;
    flex-shrink: 0;
}

.search-field input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    font-size: 0.92rem;
    padding: 14px 0;
    min-width: 0;
}

.dark-theme .search-field input { color: #f1f5f9; }
.light-theme .search-field input { color: #0f172a; }

.search-field input::placeholder {
    color: #94a3b8;
}

.clear-search {
    color: #94a3b8;
    cursor: pointer;
    flex-shrink: 0;
    display: none;
    font-size: 1rem;
    line-height: 1;
}

.clear-search:hover { color: #ef4444; }

.category-field {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px;
    border-right: 1px solid rgba(34, 197, 94, 0.15);
    min-width: 170px;
}

.category-field i {
    color: #22c55e;
    flex-shrink: 0;
}

.category-select {
    border: none;
    outline: none;
    background: transparent;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    padding: 14px 4px;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
}

.dark-theme .category-select { color: #e2e8f0; }
.light-theme .category-select { color: #334155; }

.search-btn {
    padding: 0 22px;
    border: none;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s ease;
    white-space: nowrap;
}

.search-btn:hover { filter: brightness(1.06); }

.search-hint {
    margin-top: 0.65rem;
    font-size: 0.78rem;
}

.dark-theme .search-hint { color: #64748b; }
.light-theme .search-hint { color: #94a3b8; }

.results-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
    font-size: 0.88rem;
}

.dark-theme .results-bar { color: #94a3b8; }
.light-theme .results-bar { color: #64748b; }

.results-bar strong { color: #22c55e; }

.clear-filters {
    font-size: 0.82rem;
    font-weight: 600;
    color: #22c55e;
    text-decoration: none;
}

.clear-filters:hover { color: #16a34a; }

/* Grid */
.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 2.5rem;
}

.service-card {
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: 0.2s ease;
}

.dark-theme .service-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .service-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}

.service-card:hover {
    transform: translateY(-4px);
    border-color: rgba(34, 197, 94, 0.35);
}

.service-image {
    height: 165px;
    overflow: hidden;
    position: relative;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.35s ease;
}

.service-card:hover .service-image img { transform: scale(1.04); }

.slots-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    background: rgba(34, 197, 94, 0.9);
    color: white;
}

.slots-badge.full {
    background: rgba(239, 68, 68, 0.9);
}

.service-body {
    padding: 1.15rem 1.2rem 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.category-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    margin-bottom: 8px;
    width: fit-content;
}

.service-title {
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.35;
    margin-bottom: 8px;
}

.service-desc {
    font-size: 0.84rem;
    line-height: 1.55;
    margin-bottom: 12px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.dark-theme .service-desc { color: #94a3b8; }
.light-theme .service-desc { color: #64748b; }

.service-meta {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 0.8rem;
    margin-bottom: 14px;
}

.dark-theme .service-meta { color: #94a3b8; }
.light-theme .service-meta { color: #64748b; }

.service-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
}

.service-meta i { color: #22c55e; flex-shrink: 0; }

.btn-join {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 11px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.88rem;
    transition: 0.2s ease;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

.btn-join:hover { color: white; filter: brightness(1.05); }

.btn-join.disabled {
    background: #94a3b8;
    pointer-events: none;
    opacity: 0.7;
}

/* Empty */
.empty-card {
    border-radius: 20px;
    padding: 3rem 1.5rem;
    text-align: center;
    margin-bottom: 2rem;
    grid-column: 1 / -1;
}

.dark-theme .empty-card {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .empty-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
}

.empty-icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 16px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.empty-card h4 {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.empty-card p {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.dark-theme .empty-card p { color: #94a3b8; }
.light-theme .empty-card p { color: #64748b; }

@media (max-width: 992px) {
    .services-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 576px) {
    .services-hero h1 { font-size: 1.75rem; }
    .services-grid { grid-template-columns: 1fr; }
    .search-toolbar { flex-direction: column; overflow: visible; border: none; background: transparent !important; gap: 10px; box-shadow: none !important; }
    .search-toolbar:focus-within { box-shadow: none; }
    .search-field,
    .category-field {
        border: 1px solid rgba(34, 197, 94, 0.22);
        border-radius: 12px;
        border-right: 1px solid rgba(34, 197, 94, 0.22);
    }
    .dark-theme .search-field,
    .dark-theme .category-field { background: rgba(255, 255, 255, 0.04); }
    .light-theme .search-field,
    .light-theme .category-field { background: #f8fafc; }
    .search-btn { border-radius: 12px; padding: 14px; justify-content: center; }
    .category-field { min-width: 0; width: 100%; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include "user_sidebar.php"; ?>
<div class="main-content">
<div class="services-page">

    <section class="services-hero">
        <span class="hero-badge"><i class="bi bi-grid"></i> Community Services</span>
        <h1>Community Services</h1>
        <p>Discover meaningful services, find causes you care about, and apply to volunteer in your community.</p>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?= number_format($totalAll) ?></strong>
                <span>Total Services</span>
            </div>
        </div>
    </section>

    <div class="search-panel">
        <div class="search-panel-label">
            <i class="bi bi-funnel"></i> Find a service
        </div>
        <form method="GET" id="searchForm">
            <div class="search-toolbar">
                <div class="search-field">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="search"
                           id="searchInput"
                           placeholder="Search by name, location, or keyword..."
                           value="<?= htmlspecialchars($search) ?>"
                           autocomplete="off">
                    <i class="bi bi-x-circle clear-search" id="clearSearch" title="Clear search"></i>
                </div>

                <div class="category-field">
                    <i class="bi bi-tag"></i>
                    <select name="category" class="category-select" aria-label="Category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
            <p class="search-hint">Tip: combine keywords with a category to narrow results faster.</p>
        </form>
    </div>

    <?php if ($search !== '' || $category !== '' || $totalFiltered > 0): ?>
        <div class="results-bar">
            <?php if ($totalFiltered > 0): ?>
                <span>
                    Showing <strong><?= (int) $pagination['start_item'] ?>–<?= (int) $pagination['end_item'] ?></strong>
                    of <strong><?= (int) $pagination['total_items'] ?></strong> service<?= $pagination['total_items'] === 1 ? '' : 's' ?>
                </span>
            <?php endif; ?>
            <?php if ($search !== '' || $category !== ''): ?>
                <a href="services.php" class="clear-filters">
                    <i class="bi bi-x-circle me-1"></i>Clear filters
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="services-grid">
        <?php if ($resultCount > 0): ?>
            <?php foreach ($services as $row):
                $imagePath = !empty($row['image']) ? '../' . $row['image'] : '../uploads/default.jpg';
            ?>
                <article class="service-card">
                    <div class="service-image">
                        <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                        <span class="slots-badge <?= $row['is_full'] ? 'full' : '' ?>">
                            <?= $row['is_full'] ? 'Full' : (int) $row['remaining_slots'] . ' slots left' ?>
                        </span>
                    </div>

                    <div class="service-body">
                        <span class="category-badge"><?= htmlspecialchars($row['category']) ?></span>
                        <h2 class="service-title"><?= htmlspecialchars($row['title']) ?></h2>
                        <p class="service-desc"><?= htmlspecialchars($row['description']) ?></p>

                        <div class="service-meta">
                            <span><i class="bi bi-geo-alt"></i><?= htmlspecialchars($row['location']) ?></span>
                            <span><i class="bi bi-calendar-event"></i><?= date('j M Y', strtotime($row['event_date'])) ?></span>
                            <span>
                                <i class="bi bi-clock"></i>
                                <?= date('g:i A', strtotime($row['start_time'])) ?> – <?= date('g:i A', strtotime($row['end_time'])) ?>
                            </span>
                        </div>

                        <?php if ($row['is_full']): ?>
                            <span class="btn-join disabled">
                                <i class="bi bi-x-circle"></i> Fully Booked
                            </span>
                        <?php else: ?>
                            <a href="user_join.php?id=<?= (int) $row['id'] ?>" class="btn-join">
                                <i class="bi bi-check-circle"></i> Join Service
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-card">
                <div class="empty-icon"><i class="bi bi-search"></i></div>
                <h4>No services found</h4>
                <p>
                    <?php if ($search !== '' || $category !== ''): ?>
                        Nothing matched your search. Try different keywords or clear your filters.
                    <?php else: ?>
                        No services are available right now. Check back soon for new programmes.
                    <?php endif; ?>
                </p>
                <?php if ($search !== '' || $category !== ''): ?>
                    <a href="services.php" class="search-btn" style="display:inline-flex;text-decoration:none;">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../includes/pagination_nav.php'; ?>

</div>
<?php include "../includes/footer.php"; ?>
</div>

<script>
(function () {
    const searchInput = document.getElementById('searchInput');
    const clearBtn    = document.getElementById('clearSearch');
    const categorySelect = document.querySelector('.category-select');

    function toggleClear() {
        clearBtn.style.display = searchInput.value.trim() !== '' ? 'block' : 'none';
    }

    toggleClear();
    searchInput.addEventListener('input', toggleClear);

    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        toggleClear();
        searchInput.focus();
    });

    categorySelect.addEventListener('change', function () {
        document.getElementById('searchForm').submit();
    });
})();
</script>

</body>
</html>

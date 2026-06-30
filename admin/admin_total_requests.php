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

$search = trim($_GET['search'] ?? '');
$filter = trim($_GET['filter'] ?? 'all');
$page = paginationCurrentPage();
$perPage = 12;

$allowedFilters = ['all', 'pending', 'approved', 'rejected'];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

function totalRequestsUrl(string $filter, string $search = '', int $page = 1): string
{
    return paginationUrl('admin_total_requests.php', [
        'filter' => $filter,
        'search' => $search,
    ], $page);
}

function requestInitials(array $row): string
{
    $first = strtoupper(substr(trim($row['firstName'] ?? ''), 0, 1));
    $last  = strtoupper(substr(trim($row['lastName'] ?? ''), 0, 1));
    $initials = $first . $last;

    return $initials !== '' ? $initials : '?';
}

$statusCounts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
$countResult = $conn->query("SELECT status, COUNT(*) AS cnt FROM requests GROUP BY status");
if ($countResult) {
    while ($countRow = $countResult->fetch_assoc()) {
        $status = $countRow['status'] ?? 'pending';
        if (isset($statusCounts[$status])) {
            $statusCounts[$status] = (int) $countRow['cnt'];
            $statusCounts['all'] += (int) $countRow['cnt'];
        }
    }
}

$whereSql = '
    FROM requests r
    LEFT JOIN users u ON r.user_id = u.id
    LEFT JOIN services s ON r.service_id = s.id
    WHERE 1=1
';
$params = [];
$types = '';

if ($filter !== 'all') {
    $whereSql .= ' AND r.status = ?';
    $params[] = $filter;
    $types .= 's';
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $whereSql .= '
        AND (
            LOWER(r.firstName) LIKE LOWER(?)
            OR LOWER(r.lastName) LIKE LOWER(?)
            OR LOWER(r.email) LIKE LOWER(?)
            OR LOWER(r.phone) LIKE LOWER(?)
            OR LOWER(s.title) LIKE LOWER(?)
            OR LOWER(r.service_title) LIKE LOWER(?)
            OR LOWER(r.occupation) LIKE LOWER(?)
        )
    ';
    $params = array_merge($params, [$like, $like, $like, $like, $like, $like, $like]);
    $types .= 'sssssss';
}

$countStmt = $conn->prepare('SELECT COUNT(*)' . $whereSql);
if ($params !== []) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalFiltered = (int) ($countStmt->get_result()->fetch_row()[0] ?? 0);

$pagination = buildPaginationMeta($totalFiltered, $page, $perPage);
$page = $pagination['page'];

$sql = '
    SELECT r.*,
           u.firstName AS userFirstName,
           u.lastName AS userLastName,
           s.title AS service_name
' . $whereSql . ' ORDER BY r.id DESC LIMIT ? OFFSET ?';
$dataTypes = $types . 'ii';
$dataParams = array_merge($params, [$pagination['per_page'], $pagination['offset']]);

$stmt = $conn->prepare($sql);
$stmt->bind_param($dataTypes, ...$dataParams);
$stmt->execute();
$result = $stmt->get_result();
$listCount = $result ? $result->num_rows : 0;

$paginationUrlBuilder = static fn (int $targetPage): string => totalRequestsUrl($filter, $search, $targetPage);

$filterLabels = [
    'all'      => 'All Requests',
    'pending'  => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Total Requests | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}


.search-form {
    width: 100%;
    margin-bottom: 2rem;
}

.search-form.standalone-search {
    margin-bottom: 2rem;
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

.request-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 16px;
    margin-top: 0;
}

.request-card {
    padding: 20px 22px;
    border-radius: 18px;
    transition: 0.2s ease;
}

.dark-theme .request-card {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.light-theme .request-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    color: #0f172a;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.request-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
}

.request-top {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 14px;
}

.request-avatar {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    font-weight: 700;
    flex-shrink: 0;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
}

.request-name {
    font-size: 1rem;
    font-weight: 700;
    margin: 0 0 4px;
    line-height: 1.3;
}

.request-id {
    font-size: 0.78rem;
    opacity: 0.55;
    font-weight: 600;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 14px;
}

.info-row {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    word-break: break-word;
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
    flex-wrap: wrap;
    padding-top: 14px;
    border-top: 1px solid rgba(148, 163, 184, 0.15);
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    padding: 4px 10px;
    border-radius: 999px;
    font-weight: 600;
    text-transform: capitalize;
}

.status-badge.pending {
    background: rgba(249, 115, 22, 0.12);
    color: #f97316;
    border: 1px solid rgba(249, 115, 22, 0.2);
}

.status-badge.approved {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.status-badge.rejected {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.date-text {
    font-size: 0.78rem;
    opacity: 0.65;
}

.manage-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    color: #22c55e;
    transition: 0.2s ease;
}

.manage-link:hover {
    color: #16a34a;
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

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar">

<a href="admin_dashboard.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="news-page">

    <section class="news-hero">
        <span class="hero-badge"><i class="bi bi-inbox"></i> Request Overview</span>
        <h1>Total Requests</h1>
        <p>
            <?php if ($filter === 'all'): ?>
                Browse every volunteer application submitted across all community services.
            <?php elseif ($filter === 'pending'): ?>
                Applications waiting for admin review and approval.
            <?php elseif ($filter === 'approved'): ?>
                Applications that have been approved by an administrator.
            <?php else: ?>
                Applications that have been declined by an administrator.
            <?php endif; ?>
        </p>
        <div class="news-stats">
            <div class="news-stat">
                <strong><?= (int) $statusCounts['all'] ?></strong>
                <span>All Requests</span>
            </div>
            <div class="news-stat">
                <strong><?= (int) $statusCounts['pending'] ?></strong>
                <span>Pending</span>
            </div>
            <div class="news-stat">
                <strong><?= (int) $statusCounts['approved'] ?></strong>
                <span>Approved</span>
            </div>
            <div class="news-stat">
                <strong><?= (int) $statusCounts['rejected'] ?></strong>
                <span>Rejected</span>
            </div>
        </div>
    </section>

    <div class="section-label">Filter by status</div>

    <div class="filter-bar">
        <?php foreach ($allowedFilters as $tabFilter): ?>
            <a href="<?= htmlspecialchars(totalRequestsUrl($tabFilter, $search)) ?>"
               class="filter-btn <?= $filter === $tabFilter ? 'active' : '' ?>">
                <?= htmlspecialchars($filterLabels[$tabFilter]) ?>
                (<?= (int) $statusCounts[$tabFilter] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <form method="GET" class="search-form standalone-search">
        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
        <div class="search-box">
            <input type="text"
                   name="search"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by name, email, service, phone, or occupation...">
            <i class="bi bi-search"></i>
        </div>
    </form>

    <?php if ($totalFiltered > 0): ?>
        <div class="request-grid">
            <?php while ($row = $result->fetch_assoc()):
                $fullName = trim(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? ''));
                $displayName = $fullName !== '' ? $fullName : 'Unknown Applicant';
                $serviceTitle = $row['service_name'] ?? $row['service_title'] ?? 'Unknown service';
                $status = $row['status'] ?? 'pending';
            ?>
                <article class="request-card">
                    <div class="request-top">
                        <div class="request-avatar"><?= htmlspecialchars(requestInitials($row)) ?></div>
                        <div>
                            <h2 class="request-name"><?= htmlspecialchars($displayName) ?></h2>
                            <span class="request-id">Request #<?= (int) $row['id'] ?></span>
                        </div>
                    </div>

                    <div class="info-list">
                        <div class="info-row">
                            <i class="bi bi-calendar-event"></i>
                            <span><?= htmlspecialchars($serviceTitle) ?></span>
                        </div>
                        <?php if (!empty($row['email'])): ?>
                            <div class="info-row">
                                <i class="bi bi-envelope"></i>
                                <span><?= htmlspecialchars($row['email']) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($row['phone'])): ?>
                            <div class="info-row">
                                <i class="bi bi-telephone"></i>
                                <span><?= htmlspecialchars($row['phone']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="info-row">
                            <i class="bi bi-people"></i>
                            <span><?= (int) $row['pax'] ?> participant<?= (int) $row['pax'] !== 1 ? 's' : '' ?></span>
                        </div>
                        <?php if (!empty($row['occupation'])): ?>
                            <div class="info-row">
                                <i class="bi bi-briefcase"></i>
                                <span><?= htmlspecialchars($row['occupation']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer">
                        <span class="status-badge <?= htmlspecialchars($status) ?>">
                            <i class="bi bi-<?= $status === 'approved' ? 'check-circle' : ($status === 'rejected' ? 'x-circle' : 'hourglass-split') ?>"></i>
                            <?= htmlspecialchars($status) ?>
                        </span>
                        <?php if (!empty($row['created_at'])): ?>
                            <span class="date-text">
                                <?= date('j M Y', strtotime($row['created_at'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php include '../includes/pagination_nav.php'; ?>

    <?php else: ?>
        <div class="empty-box <?= $search !== '' ? 'search' : htmlspecialchars($filter) ?>">
            <div class="empty-icon-wrap">
                <i class="bi <?= $search !== '' ? 'bi-search' : 'bi-inbox' ?>"></i>
            </div>

            <?php if ($search !== ''): ?>
                <h3 class="empty-title">No results found</h3>
                <p class="empty-text">
                    Nothing matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;. Try another name, email, or service title.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(totalRequestsUrl($filter)) ?>" class="empty-clear-search">
                        <i class="bi bi-x-circle"></i>
                        Clear search
                    </a>
                </div>
            <?php elseif ($filter !== 'all'): ?>
                <h3 class="empty-title">No <?= htmlspecialchars($filter) ?> requests</h3>
                <p class="empty-text">
                    There are no applications with this status right now. Browse all requests or check manage requests to take action.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(totalRequestsUrl('all')) ?>" class="empty-clear-search">
                        <i class="bi bi-list-check"></i>
                        View all requests
                    </a>
                    <a href="manage_requests.php" class="empty-clear-search">
                        <i class="bi bi-clipboard-check"></i>
                        Manage requests
                    </a>
                </div>
            <?php else: ?>
                <h3 class="empty-title">No requests yet</h3>
                <p class="empty-text">
                    Volunteer applications will appear here once users apply to join community services.
                </p>
                <div class="empty-actions">
                    <a href="manage_services.php" class="empty-clear-search">
                        <i class="bi bi-grid"></i>
                        View services
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>

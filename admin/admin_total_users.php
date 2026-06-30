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

$allowedFilters = ['all', 'user', 'admin'];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

function totalUsersUrl(string $filter, string $search = '', int $page = 1): string
{
    return paginationUrl('admin_total_users.php', [
        'filter' => $filter,
        'search' => $search,
    ], $page);
}

function userInitials(array $row): string
{
    $first = strtoupper(substr(trim($row['firstName'] ?? ''), 0, 1));
    $last  = strtoupper(substr(trim($row['lastName'] ?? ''), 0, 1));
    $initials = $first . $last;

    return $initials !== '' ? $initials : '?';
}

$roleCounts = ['all' => 0, 'user' => 0, 'admin' => 0];
$countResult = $conn->query("SELECT role, COUNT(*) AS cnt FROM users GROUP BY role");
if ($countResult) {
    while ($countRow = $countResult->fetch_assoc()) {
        $role = $countRow['role'] ?? 'user';
        $roleCounts[$role] = (int) $countRow['cnt'];
        $roleCounts['all'] += (int) $countRow['cnt'];
    }
}

$sql = 'SELECT id, firstName, lastName, email, phone, role, occupation, gender FROM users WHERE 1=1';
$countSql = 'SELECT COUNT(*) FROM users WHERE 1=1';
$params = [];
$types = '';

if ($filter !== 'all') {
    $sql .= ' AND role = ?';
    $countSql .= ' AND role = ?';
    $params[] = $filter;
    $types .= 's';
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $searchClause = '
        AND (
            LOWER(firstName) LIKE LOWER(?)
            OR LOWER(lastName) LIKE LOWER(?)
            OR LOWER(email) LIKE LOWER(?)
            OR LOWER(phone) LIKE LOWER(?)
            OR LOWER(occupation) LIKE LOWER(?)
        )
    ';
    $sql .= $searchClause;
    $countSql .= $searchClause;
    $params = array_merge($params, [$like, $like, $like, $like, $like]);
    $types .= 'sssss';
}

$countStmt = $conn->prepare($countSql);
if ($params !== []) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalFiltered = (int) ($countStmt->get_result()->fetch_row()[0] ?? 0);

$pagination = buildPaginationMeta($totalFiltered, $page, $perPage);
$page = $pagination['page'];

$sql .= ' ORDER BY id DESC LIMIT ? OFFSET ?';
$dataTypes = $types . 'ii';
$dataParams = array_merge($params, [$pagination['per_page'], $pagination['offset']]);

$stmt = $conn->prepare($sql);
$stmt->bind_param($dataTypes, ...$dataParams);
$stmt->execute();
$result = $stmt->get_result();
$listCount = $result ? $result->num_rows : 0;

$paginationUrlBuilder = static fn (int $targetPage): string => totalUsersUrl($filter, $search, $targetPage);

$filterLabels = [
    'all'   => 'All Users',
    'user'  => 'Members',
    'admin' => 'Admins',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Total Users | Community Connect</title>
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

.user-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 16px;
    margin-top: 0;
}

.user-card {
    padding: 20px 22px;
    border-radius: 18px;
    transition: 0.2s ease;
}

.dark-theme .user-card {
    background: rgba(255, 255, 255, 0.045);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: white;
}

.light-theme .user-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    color: #0f172a;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
}

.user-card:hover {
    border-color: rgba(34, 197, 94, 0.35);
}

.user-top {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 14px;
}

.user-avatar {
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

.user-name {
    font-size: 1rem;
    font-weight: 700;
    margin: 0 0 4px;
    line-height: 1.3;
}

.user-id {
    font-size: 0.78rem;
    opacity: 0.55;
    font-weight: 600;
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
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid rgba(148, 163, 184, 0.15);
}

.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    padding: 4px 10px;
    border-radius: 999px;
    font-weight: 600;
    text-transform: capitalize;
}

.role-badge.user {
    background: rgba(59, 130, 246, 0.12);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.role-badge.admin {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.2);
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
        <span class="hero-badge"><i class="bi bi-people"></i> User Management</span>
        <h1>Total Users</h1>
        <p>
            <?php if ($filter === 'all'): ?>
                View and search all registered members and administrators on the platform.
            <?php elseif ($filter === 'admin'): ?>
                Administrator accounts with full platform access.
            <?php else: ?>
                Community members who have registered as users.
            <?php endif; ?>
        </p>
        <div class="news-stats">
            <div class="news-stat">
                <strong><?= (int) $roleCounts['all'] ?></strong>
                <span>All Users</span>
            </div>
            <div class="news-stat">
                <strong><?= (int) $roleCounts['user'] ?></strong>
                <span>Members</span>
            </div>
            <div class="news-stat">
                <strong><?= (int) $roleCounts['admin'] ?></strong>
                <span>Admins</span>
            </div>
        </div>
    </section>

    <div class="section-label">Browse by role</div>

    <div class="filter-bar">
        <?php foreach ($allowedFilters as $tabFilter): ?>
            <a href="<?= htmlspecialchars(totalUsersUrl($tabFilter, $search)) ?>"
               class="filter-btn <?= $filter === $tabFilter ? 'active' : '' ?>">
                <?= htmlspecialchars($filterLabels[$tabFilter]) ?>
                (<?= (int) $roleCounts[$tabFilter] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <form method="GET" class="search-form standalone-search">
        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
        <div class="search-box">
            <input type="text"
                   name="search"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by name, email, phone, or occupation...">
            <i class="bi bi-search"></i>
        </div>
    </form>

    <?php if ($totalFiltered > 0): ?>
        <div class="user-grid">
            <?php while ($row = $result->fetch_assoc()):
                $fullName = trim(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? ''));
                $displayName = $fullName !== '' ? $fullName : 'Unknown User';
                $role = $row['role'] ?? 'user';
            ?>
                <article class="user-card">
                    <div class="user-top">
                        <div class="user-avatar"><?= htmlspecialchars(userInitials($row)) ?></div>
                        <div>
                            <h2 class="user-name"><?= htmlspecialchars($displayName) ?></h2>
                            <span class="user-id">User #<?= (int) $row['id'] ?></span>
                        </div>
                    </div>

                    <div class="info-list">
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
                        <?php if (!empty($row['occupation'])): ?>
                            <div class="info-row">
                                <i class="bi bi-briefcase"></i>
                                <span><?= htmlspecialchars($row['occupation']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer">
                        <span class="role-badge <?= htmlspecialchars($role) ?>">
                            <i class="bi bi-<?= $role === 'admin' ? 'shield-check' : 'person' ?>"></i>
                            <?= htmlspecialchars($role) ?>
                        </span>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php include '../includes/pagination_nav.php'; ?>

    <?php else: ?>
        <div class="empty-box <?= $search !== '' ? 'search' : htmlspecialchars($filter) ?>">
            <div class="empty-icon-wrap">
                <i class="bi <?= $search !== '' ? 'bi-search' : 'bi-people' ?>"></i>
            </div>

            <?php if ($search !== ''): ?>
                <h3 class="empty-title">No results found</h3>
                <p class="empty-text">
                    Nothing matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;. Try another name, email, or phone number.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(totalUsersUrl($filter)) ?>" class="empty-clear-search">
                        <i class="bi bi-x-circle"></i>
                        Clear search
                    </a>
                </div>
            <?php elseif ($filter !== 'all'): ?>
                <h3 class="empty-title">No <?= htmlspecialchars($filter === 'admin' ? 'admin' : 'member') ?> accounts</h3>
                <p class="empty-text">
                    There are no users with this role yet. Browse all users or wait for new registrations.
                </p>
                <div class="empty-actions">
                    <a href="<?= htmlspecialchars(totalUsersUrl('all')) ?>" class="empty-clear-search">
                        <i class="bi bi-people"></i>
                        View all users
                    </a>
                </div>
            <?php else: ?>
                <h3 class="empty-title">No users yet</h3>
                <p class="empty-text">
                    Registered members and administrators will appear here once they sign up on the platform.
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>

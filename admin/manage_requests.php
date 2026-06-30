<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/header.php";
include "../includes/theme.php";
require_once "../includes/request_notifications.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        header('Location: manage_requests.php?msg=' . urlencode('Invalid request. Please try again.'));
        exit();
    }

    $id = (int) $_POST['request_id'];
    $action = $_POST['action'];

    $reqStmt = $conn->prepare('
        SELECT r.user_id, r.service_id, COALESCE(s.title, r.service_title) AS service_title
        FROM requests r
        LEFT JOIN services s ON s.id = r.service_id
        WHERE r.id = ?
        LIMIT 1
    ');
    $reqStmt->bind_param('i', $id);
    $reqStmt->execute();
    $requestRow = $reqStmt->get_result()->fetch_assoc();

    if ($action === 'approve') {
        $status = 'approved';
        $message = 'Request approved successfully!';
        $stmt = $conn->prepare('
            UPDATE requests r
            INNER JOIN services s ON s.id = r.service_id
            SET r.status = ?, r.approved_at = NOW(), r.rejected_at = NULL, r.service_title = s.title
            WHERE r.id = ?
        ');
    } elseif ($action === 'reject') {
        $status = 'rejected';
        $message = 'Request rejected successfully!';
        $stmt = $conn->prepare('
            UPDATE requests r
            INNER JOIN services s ON s.id = r.service_id
            SET r.status = ?, r.rejected_at = NOW(), r.approved_at = NULL, r.service_title = s.title
            WHERE r.id = ?
        ');
    } else {
        header('Location: manage_requests.php');
        exit();
    }

    $stmt->bind_param('si', $status, $id);
    $stmt->execute();

    if ($requestRow && !empty($requestRow['user_id'])) {
        notifyRequestStatusChange(
            $conn,
            (int) $requestRow['user_id'],
            $id,
            (int) ($requestRow['service_id'] ?? 0),
            (string) ($requestRow['service_title'] ?? 'Community Service'),
            $status
        );
    }

    $redirectStatus = $_POST['filter_status'] ?? 'pending';
    if (!in_array($redirectStatus, ['pending', 'approved', 'rejected'], true)) {
        $redirectStatus = 'pending';
    }

    $redirectSearch = trim($_POST['filter_search'] ?? '');
    $redirectUrl    = 'manage_requests.php?status=' . urlencode($redirectStatus) . '&msg=' . urlencode($message);
    if ($redirectSearch !== '') {
        $redirectUrl .= '&search=' . urlencode($redirectSearch);
    }

    header('Location: ' . $redirectUrl);
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'User';
$theme = getTheme($conn, $user_id);
$csrf_token = csrfToken();

$allowedStatuses = ['pending', 'approved', 'rejected'];
$status = $_GET['status'] ?? 'pending';
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'pending';
}

$search = trim($_GET['search'] ?? '');
$flashMessage = trim($_GET['msg'] ?? '');

if ($search !== '') {
    $like = '%' . $search . '%';

    $stmt = $conn->prepare("
        SELECT r.*, u.firstName, u.lastName, u.email, s.title AS service_title
        FROM requests r
        LEFT JOIN users u ON r.user_id = u.id
        LEFT JOIN services s ON s.id = r.service_id
        WHERE r.status = ?
        AND (
            LOWER(u.firstName) LIKE LOWER(?)
            OR LOWER(u.lastName) LIKE LOWER(?)
            OR LOWER(u.email) LIKE LOWER(?)
            OR LOWER(s.title) LIKE LOWER(?)
        )
        ORDER BY r.id DESC
    ");
    $stmt->bind_param('sssss', $status, $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare("
        SELECT r.*, u.firstName, u.lastName, u.email, s.title AS service_title
        FROM requests r
        LEFT JOIN users u ON r.user_id = u.id
        LEFT JOIN services s ON s.id = r.service_id
        WHERE r.status = ?
        ORDER BY r.id DESC
    ");
    $stmt->bind_param('s', $status);
    $stmt->execute();
    $result = $stmt->get_result();
}

$statusCounts = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
$countResult = $conn->query("SELECT status, COUNT(*) AS cnt FROM requests GROUP BY status");
while ($countRow = $countResult->fetch_assoc()) {
    $statusCounts[$countRow['status']] = (int) $countRow['cnt'];
}

$listCount = $result ? $result->num_rows : 0;

function manageRequestsUrl(string $tabStatus, string $searchTerm = ''): string
{
    $params = ['status' => $tabStatus];
    if ($searchTerm !== '') {
        $params['search'] = $searchTerm;
    }
    return 'manage_requests.php?' . http_build_query($params);
}

$statusLabels = [
    'pending' => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
];

$statusDescriptions = [
    'pending' => 'Review and action pending volunteer applications',
    'approved' => 'Applications you have approved',
    'rejected' => 'Applications you have rejected',
];

$emptyMessages = [
    'pending' => 'There are no volunteer applications waiting for your review right now.',
    'approved' => 'Approved applications will show up here once you accept requests.',
    'rejected' => 'Rejected applications will appear here after you decline requests.',
];

$emptyTitles = [
    'pending' => 'All caught up',
    'approved' => 'No approved requests yet',
    'rejected' => 'No rejected requests yet',
];

$emptyIcons = [
    'pending' => 'bi-clipboard-check',
    'approved' => 'bi-patch-check',
    'rejected' => 'bi-archive',
];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Request Management</title>



<style>


.flash-msg{
    padding:14px 18px;
    border-radius:14px;
    margin-bottom:18px;
    font-size:0.92rem;
    font-weight:600;
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
    color:#22c55e;
}

.search-form{
    width:100%;
    margin-bottom:0;
}

.search-box{
    position:relative;
    width:100%;
    max-width:none;
}

.search-box input{
    width:100%;
    box-sizing:border-box;
    display:block;
    padding:13px 46px 13px 16px;
    border-radius:14px;
    border:1px solid rgba(34,197,94,0.2);
    outline:none;
    background:transparent;
    color:inherit;
    font-family:inherit;
    font-size:0.92rem;
}

.search-box input:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}

.search-box i{
    position:absolute;
    right:16px;
    top:50%;
    transform:translateY(-50%);
    color:#22c55e;
}

.request-list{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.request-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    padding:18px 20px;
    border-radius:18px;
    flex-wrap:wrap;
}

.dark-theme .request-row{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .request-row{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.request-row:hover{
    border-color:rgba(34,197,94,0.35);
}

.request-main{
    flex:1;
    min-width:220px;
}

.request-name{
    font-size:1.05rem;
    font-weight:700;
    margin-bottom:4px;
}

.request-meta{
    font-size:0.88rem;
    opacity:0.75;
    margin-bottom:4px;
}

.request-sub{
    font-size:0.82rem;
    opacity:0.6;
}

.request-tags{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:10px;
}

.tag{
    font-size:0.78rem;
    font-weight:600;
    padding:5px 10px;
    border-radius:999px;
    background:rgba(34,197,94,0.12);
    color:#22c55e;
}

.tag.rejected{
    background:rgba(239,68,68,0.12);
    color:#ef4444;
}

.tag.approved{
    background:rgba(34,197,94,0.12);
    color:#22c55e;
}

.status-pill{
    font-size:0.82rem;
    font-weight:700;
    padding:8px 14px;
    border-radius:999px;
    white-space:nowrap;
}

.status-pill.approved{
    background:rgba(34,197,94,0.12);
    color:#22c55e;
}

.status-pill.rejected{
    background:rgba(239,68,68,0.12);
    color:#ef4444;
}

.request-actions{
    display:flex;
    gap:10px;
    flex-shrink:0;
}

.btn-action{
    padding:10px 16px;
    border-radius:12px;
    font-weight:600;
    font-size:0.88rem;
    border:none;
    cursor:pointer;
    transition:0.2s ease;
    color:white;
    white-space:nowrap;
}

.btn-approve{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}

.btn-reject{
    background:linear-gradient(135deg,#ef4444,#f97316);
}

.btn-action:hover{
    transform:translateY(-2px);
    filter:brightness(1.05);
}

.empty-box{
    padding:56px 28px;
    border-radius:22px;
    text-align:center;
    max-width:520px;
    margin:24px auto 0;
}

.dark-theme .empty-box{
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .empty-box{
    background:#ffffff;
    border:1px solid #e2e8f0;
    box-shadow:0 8px 30px rgba(15,23,42,0.06);
}

.empty-icon-wrap{
    width:88px;
    height:88px;
    margin:0 auto 20px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:2.2rem;
}

.empty-box.pending .empty-icon-wrap{
    background:rgba(34,197,94,0.12);
    color:#22c55e;
    border:1px solid rgba(34,197,94,0.2);
}

.empty-box.approved .empty-icon-wrap{
    background:rgba(59,130,246,0.12);
    color:#3b82f6;
    border:1px solid rgba(59,130,246,0.2);
}

.empty-box.rejected .empty-icon-wrap{
    background:rgba(148,163,184,0.12);
    color:#94a3b8;
    border:1px solid rgba(148,163,184,0.2);
}

.empty-box.search .empty-icon-wrap{
    background:rgba(249,115,22,0.12);
    color:#f97316;
    border:1px solid rgba(249,115,22,0.2);
}

.empty-title{
    font-size:1.35rem;
    font-weight:700;
    margin:0 0 10px;
}

.dark-theme .empty-title{
    color:#f1f5f9;
}

.light-theme .empty-title{
    color:#0f172a;
}

.empty-text{
    margin:0 auto;
    max-width:340px;
    font-size:0.92rem;
    line-height:1.6;
}

.dark-theme .empty-text{
    color:#94a3b8;
}

.light-theme .empty-text{
    color:#64748b;
}

.empty-clear-search{
    display:inline-flex;
    align-items:center;
    gap:6px;
    margin-top:20px;
    padding:10px 16px;
    border-radius:12px;
    font-size:0.88rem;
    font-weight:600;
    text-decoration:none;
    color:#22c55e;
    border:1px solid rgba(34,197,94,0.25);
    background:rgba(34,197,94,0.08);
    transition:0.2s ease;
}

.empty-clear-search:hover{
    background:rgba(34,197,94,0.14);
    color:#16a34a;
}

@media(max-width:768px){
    .request-actions{width:100%;}
    .btn-action{flex:1;}
}

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <section class="news-hero">
        <span class="hero-badge"><i class="bi bi-hourglass-split"></i> Requests Management</span>
        <h1>Manage Requests</h1>
        <p><?= htmlspecialchars($statusDescriptions[$status]) ?></p>
        <div class="news-stats">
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

    <div class="section-label">Review queue</div>

    <div class="filter-bar">
        <?php foreach ($allowedStatuses as $tabStatus): ?>
            <a href="<?= htmlspecialchars(manageRequestsUrl($tabStatus, $search)) ?>"
               class="filter-btn <?= $status === $tabStatus ? 'active' : '' ?>">
                <?= htmlspecialchars($statusLabels[$tabStatus]) ?>
                (<?= (int) $statusCounts[$tabStatus] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($flashMessage !== ''): ?>
        <div class="flash-msg">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flashMessage) ?>
        </div>
    <?php endif; ?>

    <form method="GET" class="search-form standalone-search">
        <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
        <div class="search-box">
            <input type="text"
                   name="search"
                   placeholder="Search by name, email, or service..."
                   value="<?= htmlspecialchars($search) ?>">
            <i class="bi bi-search"></i>
        </div>
    </form>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="request-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="request-row">
                    <div class="request-main">
                        <div class="request-name">
                            <?= htmlspecialchars(trim($row['firstName'] . ' ' . $row['lastName'])) ?>
                        </div>
                        <div class="request-meta">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?= htmlspecialchars($row['service_title'] ?? 'Unknown service') ?>
                            · <?= (int) $row['pax'] ?> participant<?= (int) $row['pax'] !== 1 ? 's' : '' ?>
                            · <?= htmlspecialchars($row['phone']) ?>
                        </div>
                        <div class="request-sub">
                            <?= htmlspecialchars($row['email']) ?>
                            · Applied <?= date('j M Y', strtotime($row['created_at'])) ?>
                        </div>
                        <div class="request-tags">
                            <span class="tag">Request #<?= (int) $row['id'] ?></span>
                            <?php if (!empty($row['occupation'])): ?>
                                <span class="tag"><?= htmlspecialchars($row['occupation']) ?></span>
                            <?php endif; ?>
                            <?php if ($status === 'approved'): ?>
                                <span class="tag approved">Approved</span>
                            <?php elseif ($status === 'rejected'): ?>
                                <span class="tag rejected">Rejected</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($status === 'pending'): ?>
                    <div class="request-actions">
                        <form method="POST"
                              data-cc-confirm="This volunteer will be approved for the selected service."
                              data-cc-confirm-title="Approve request?"
                              data-cc-confirm-variant="success"
                              data-cc-confirm-btn="Approve">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <input type="hidden" name="action" value="approve">
                            <input type="hidden" name="request_id" value="<?= (int) $row['id'] ?>">
                            <input type="hidden" name="filter_status" value="<?= htmlspecialchars($status) ?>">
                            <input type="hidden" name="filter_search" value="<?= htmlspecialchars($search) ?>">
                            <button type="submit" class="btn-action btn-approve">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                        </form>
                        <form method="POST"
                              data-cc-confirm="This volunteer application will be rejected."
                              data-cc-confirm-title="Reject request?"
                              data-cc-confirm-variant="danger"
                              data-cc-confirm-btn="Reject">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="request_id" value="<?= (int) $row['id'] ?>">
                            <input type="hidden" name="filter_status" value="<?= htmlspecialchars($status) ?>">
                            <input type="hidden" name="filter_search" value="<?= htmlspecialchars($search) ?>">
                            <button type="submit" class="btn-action btn-reject">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="request-actions">
                        <span class="status-pill <?= htmlspecialchars($status) ?>">
                            <?= htmlspecialchars($statusLabels[$status]) ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-box <?= $search !== '' ? 'search' : htmlspecialchars($status) ?>">
            <div class="empty-icon-wrap">
                <i class="bi <?= $search !== '' ? 'bi-search' : htmlspecialchars($emptyIcons[$status]) ?>"></i>
            </div>

            <?php if ($search !== ''): ?>
                <h3 class="empty-title">No results found</h3>
                <p class="empty-text">
                    Nothing matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;. Try another name, email, or service.
                </p>
                <a href="<?= htmlspecialchars(manageRequestsUrl($status)) ?>" class="empty-clear-search">
                    <i class="bi bi-x-circle"></i>
                    Clear search
                </a>
            <?php else: ?>
                <h3 class="empty-title"><?= htmlspecialchars($emptyTitles[$status]) ?></h3>
                <p class="empty-text"><?= htmlspecialchars($emptyMessages[$status]) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</div>
</body>
</html>
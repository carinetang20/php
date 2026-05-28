<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../db.php";
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === "approve") {
        $status = "approved";
        $message = "Request approved successfully!"; 
    } elseif ($action === "reject") {
        $status = "rejected";
        $message = "Request rejected successfully!";
        
    } else {
        exit();
    }

    $stmt = $conn->prepare("UPDATE requests SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: manage_requests.php?msg=" . urlencode($message));
    exit();
}
include "admin_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);


$search = "";

if (!empty($_GET['search'])) {

    $search = trim($_GET['search']);
    $like = "%$search%";

    $stmt = $conn->prepare("
    SELECT r.*, u.firstName, u.lastName, u.email
    FROM requests r
    LEFT JOIN users u ON r.user_id = u.id
    WHERE LOWER(r.status) = 'pending'
    AND (LOWER(u.firstName) LIKE ? OR LOWER(u.lastName) LIKE ? OR LOWER(u.email) LIKE ? )
    ORDER BY r.id DESC
");

$stmt->bind_param("sss", $like, $like,$like);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT r.*, u.firstName,u.lastName, u.email
        FROM requests r
        LEFT JOIN users u ON r.user_id = u.id
        WHERE r.status = 'pending'
        ORDER BY r.id DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Request Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">

<style>

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}
.hero-section{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;
    position:relative;
    overflow:hidden;
}

.dark-theme .hero-section{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .hero-section{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.hero-section::before{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:220px;
    height:220px;
    background:rgba(34,197,94,0.25);
    filter:blur(90px);
}

.hero-section::after{
    content:"";
    position:absolute;
    bottom:-100px;
    left:-100px;
    width:240px;
    height:240px;
    background:rgba(20,184,166,0.18);
    filter:blur(90px);
}


.search-box{
    border-radius:20px;
    overflow:hidden;
    backdrop-filter:blur(14px);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.light-theme .search-box{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.search-box input{
    background:transparent !important;
    border:none !important;
    color:inherit !important;
}


.request-card{
    border-radius:28px;
    padding:24px;
    transition:0.35s ease;
    position:relative;
    overflow:hidden;
    position:relative;
    z-index:1;
}

.dark-theme .request-card{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.light-theme .request-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.request-card:hover{
    transform:translateY(-8px) scale(1.02);
    border-color:rgba(34,197,94,0.4);
}

.request-card::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(120deg, transparent, rgba(34,197,94,0.12), transparent);
    opacity:0;
    transition:0.4s;
    pointer-events:none;
    z-index:0;
}

.request-card:hover::after{
    opacity:1;
}


.user-name{
    font-size:1.2rem;
    font-weight:700;
}

.user-email{
    opacity:0.7;
    margin-bottom:10px;
}


.info-box{
    padding:10px 14px;
    border-radius:14px;
    margin-bottom:10px;
    font-size:0.92rem;
}

.dark-theme .info-box{
    background:rgba(255,255,255,0.04);
    border:1px solid rgba(255,255,255,0.06);
    color:#cbd5e1;
}

.light-theme .info-box{
    background:rgba(15,23,42,0.04);
    border:1px solid rgba(15,23,42,0.06);
    color:#0f172a;
}


.btn-action{
    flex:1;
    padding:11px;
    border-radius:16px;
    text-align:center;
    font-weight:600;
    text-decoration:none;
    transition:0.3s ease;
    color:white;
}

.btn-approve{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}

.btn-reject{
    background:linear-gradient(135deg,#ef4444,#f97316);
}

.btn-action:hover{
    transform:translateY(-2px);
    color:white;
}


.empty-box{
    padding:60px;
    border-radius:28px;
    text-align:center;
}

.dark-theme .empty-box{
    background:rgba(255,255,255,0.04);
    border:1px dashed rgba(255,255,255,0.15);
    color:#94a3b8;
}

.light-theme .empty-box{
    background:rgba(255,255,255,0.9);
    border:1px dashed rgba(15,23,42,0.2);
    color:#475569;
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<?php if(isset($_GET['msg'])){ ?>
<script>
alert("<?= htmlspecialchars($_GET['msg']) ?>");
</script>
<?php } ?>

<div class="container py-5">

    <div class="hero-section text-center">
        <h1><i class="bi bi-inboxes me-2"></i> Request Management</h1>
        <p class="mt-3 mb-0">Approve or reject user service applications</p>
    </div>

    <form method="GET" class="mb-5">
        <div class="input-group search-box">
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="search"
                   placeholder="Search users..."
                   value="<?= htmlspecialchars($search) ?>">

            <button class="btn btn-success">
                Search
            </button>
        </div>
    </form>

    <div class="row g-4">

        <?php if($result->num_rows > 0): ?>

            <?php while($row = $result->fetch_assoc()) { ?>

            <div class="col-md-6 col-lg-4">

                <div class="request-card">

                    <div class="user-name">
                        <?= htmlspecialchars($row['firstName'].' '.$row['lastName']) ?>
                    </div>

                    <div class="user-email">
                        <i class="bi bi-envelope me-1"></i>
                        <?= htmlspecialchars($row['email']) ?>
                    </div>

                    <div class="info-box">
                        <i class="bi bi-people-fill me-2"></i>
                        Pax: <?= $row['pax'] ?>
                    </div>

                    <div class="info-box">
                        <i class="bi bi-telephone me-2"></i>
                        <?= htmlspecialchars($row['phone']) ?>
                    </div>

                    <div class="d-flex gap-2 mt-3">

                        <a href="?action=approve&id=<?= $row['id'] ?>"
                           onclick="return confirm('Approve this request?')"
                           class="btn-action btn-approve">
                            <i class="bi bi-check-circle me-1"></i> Approve
                        </a>

                        <a href="?action=reject&id=<?= $row['id'] ?>"                           
                        onclick="return confirm('Reject this request?')"
                           class="btn-action btn-reject">
                            <i class="bi bi-x-circle me-1"></i> Reject
                        </a>

                    </div>

                </div>

            </div>

            <?php } ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-inbox fs-1"></i>
                    <h4 class="mt-3">No Pending Requests</h4>
                    
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html";?>

</body>
</html>
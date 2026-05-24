<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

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

    header("Location: admin_requests.php?msg=" . urlencode($message));
    exit();
}

$search = "";

if (!empty($_GET['search'])) {

    $search = trim($_GET['search']);
    $like = "%$search%";

    $stmt = $conn->prepare("
        SELECT r.*, u.name
        FROM requests r
        JOIN users u ON r.user_id = u.id
        WHERE (u.name LIKE ? OR r.email LIKE ?)
        AND r.status = 'pending'
        ORDER BY r.id DESC
    ");

    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT r.*, u.name
        FROM requests r
        JOIN users u ON r.user_id = u.id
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

<style>

body{

    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.14), transparent 30%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.14), transparent 30%),
        #020617;

    color:white;
    font-family:"Segoe UI", sans-serif;

    opacity:0;
    transform:translateY(15px);

    animation:pageIn .7s ease forwards;
}

@keyframes pageIn{

    to{
        opacity:1;
        transform:translateY(0);
    }
}

.form-control::placeholder{
    color:rgba(255,255,255,0.45);
}

.hero-section{

    border-radius:30px;

    padding:55px;

    margin-bottom:40px;

    background:rgba(255,255,255,0.045);

    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 25px 60px rgba(0,0,0,0.45),
        inset 0 1px 1px rgba(255,255,255,0.05);

    position:relative;
    overflow:hidden;
}

.hero-section::before{

    content:"";

    position:absolute;

    top:-80px;
    right:-80px;

    width:220px;
    height:220px;

    background:rgba(34,197,94,0.28);

    filter:blur(95px);

    opacity:0.8;
}

.hero-section::after{

    content:"";

    position:absolute;

    bottom:-100px;
    left:-100px;

    width:240px;
    height:240px;

    background:rgba(20,184,166,0.20);

    filter:blur(100px);
}

.hero-section h1{

    font-weight:800;

    position:relative;
    z-index:2;
}

.hero-section p{

    position:relative;
    z-index:2;

    color:#cbd5e1;
}

.search-box{

    border-radius:20px;

    overflow:hidden;

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(14px);

    border:1px solid rgba(255,255,255,0.08);

    transition:0.35s ease;

    box-shadow:
        0 10px 30px rgba(0,0,0,0.28);
}

.search-box:hover{

    transform:translateY(-2px);

    border-color:rgba(34,197,94,0.25);

    box-shadow:
        0 18px 40px rgba(0,0,0,0.35),
        0 0 20px rgba(34,197,94,0.10);
}

.search-box input{

    background:transparent;

    border:none;

    color:white;
}

.search-box input:focus{
    box-shadow:none;
    background:transparent;
    color:white;
}

.input-group-text{

    background:transparent !important;

    color:#4ade80 !important;

    border:none;
}

.searchbtn{

    background:linear-gradient(
        135deg,
        #4ade80,
        #2dd4bf
    );

    border:none;

    color:white;

    border-radius:14px;

    transition:0.3s ease;
}

.searchbtn:hover{

    transform:translateY(-2px);

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    box-shadow:
        0 10px 20px rgba(20,184,166,0.30);
}

.request-card{

    background:rgba(255,255,255,0.045);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:24px;

    transition:0.4s ease;

    position:relative;

    overflow:hidden;
}

.request-card:hover{

    transform:
        translateY(-8px)
        scale(1.02);

    border-color:rgba(34,197,94,0.35);

    box-shadow:
        0 30px 70px rgba(0,0,0,0.45),
        0 0 25px rgba(34,197,94,0.10);
}

.request-card::after{

    content:"";

    position:absolute;

    inset:0;

    border-radius:28px;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(34,197,94,0.14),
        rgba(20,184,166,0.12),
        transparent
    );

    opacity:0;

    transition:0.5s;
}

.request-card:hover::after{
    opacity:1;
}

.user-name{

    font-size:1.2rem;

    font-weight:700;

    margin-bottom:6px;
}

.user-email{

    color:#94a3b8;

    margin-bottom:10px;
}

.info-box{

    background:rgba(255,255,255,0.04);

    border:1px solid rgba(255,255,255,0.06);

    padding:10px 14px;

    border-radius:14px;

    margin-bottom:10px;

    color:#cbd5e1;

    font-size:0.92rem;
}

.btn-action{

    flex:1;

    padding:11px;

    border-radius:16px;

    text-align:center;

    font-weight:600;

    text-decoration:none;

    color:white;

    transition:0.3s ease;

    position:relative;

    overflow:hidden;
}

.btn-approve{

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );
}

.btn-reject{

    background:linear-gradient(
        135deg,
        #ef4444,
        #f97316
    );
}

.btn-action:hover{

    transform:translateY(-2px);

    color:white;
}

.empty-box{

    padding:60px;

    border-radius:28px;

    background:rgba(255,255,255,0.045);

    backdrop-filter:blur(14px);

    border:1px dashed rgba(255,255,255,0.15);

    text-align:center;

    color:#94a3b8;
}

</style>
</head>

<body>

<?php if(isset($_GET['msg'])){ ?>

<script>
alert("<?= htmlspecialchars($_GET['msg']) ?>");
</script>

<?php } ?>

<div class="container py-5">

    <div class="hero-section text-center">

        <h1>
            <i class="bi bi-inboxes me-2"></i>
            Request Management
        </h1>

        <p class="mt-3 mb-0 opacity-75">
            Approve or reject user service applications
        </p>

    </div>


    <form method="GET" class="mb-5">

        <div class="input-group search-box shadow-lg">

            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="search"
                   placeholder="Search users..."
                   value="<?= htmlspecialchars($search) ?>">

            <button class="searchbtn px-4">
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

                            <i class="bi bi-check-circle me-1"></i>
                            Approve

                        </a>

                        <a href="?action=reject&id=<?= $row['id'] ?>"
                           onclick="return confirm('Reject this request?')"
                           class="btn-action btn-reject">

                            <i class="bi bi-x-circle me-1"></i>
                            Reject

                        </a>

                    </div>

                </div>

            </div>

            <?php } ?>

        <?php else: ?>

            <div class="col-12">

                <div class="empty-box">

                    <i class="bi bi-inbox fs-1"></i>

                    <h4 class="mt-3">
                        No Pending Requests
                    </h4>

                    <p>
                        Try different keywords or come back later.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
<?php
session_start();

include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = strtolower(trim(getTheme($conn, $user_id)));

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}


if (!empty($search)) {

    $likeSearch = "%$search%";

    $stmt = $conn->prepare("
        SELECT requests.*, users.firstName, users.lastName
        FROM requests
        JOIN users ON requests.user_id = users.id
        WHERE requests.status = 'pending'
        AND (
            users.firstName LIKE ?
            OR users.lastName LIKE ?
            OR requests.service_name LIKE ?
        )
        ORDER BY requests.id DESC
    ");

    $stmt->bind_param(
        "sss",
        $likeSearch,
        $likeSearch,
        $likeSearch
    );

    $stmt->execute();

    $requests = $stmt->get_result();

} else {

    $requests = $conn->query("
        SELECT requests.*, users.firstName, users.lastName
        FROM requests
        JOIN users ON requests.user_id = users.id
        WHERE requests.status = 'pending'
        ORDER BY requests.id DESC
    ");
}


$totalPending = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM requests WHERE status='pending'"
))[0] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pending Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../includes/theme.css">

<style>




.hero-card{
    padding:35px;
    border-radius:28px;

    margin-bottom:30px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(249,115,22,0.15);

    backdrop-filter:blur(18px);

    position:relative;
    overflow:hidden;
}

.hero-card::before{
    content:"";

    position:absolute;
    top:0;
    left:0;

    width:100%;
    height:3px;

    background:linear-gradient(
        90deg,
        transparent,
        #f97316,
        #fb923c,
        transparent
    );
}

.hero-title{
    font-size:2.2rem;
    font-weight:800;
    color:#fb923c;
}

.hero-subtitle{
    color:#94a3b8;
}


.total-card{
    padding:28px;
    border-radius:24px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(249,115,22,0.15);

    backdrop-filter:blur(18px);

    transition:0.35s ease;
}

.total-card:hover{
    transform:translateY(-6px);

    box-shadow:0 0 30px rgba(249,115,22,0.18);

    border-color:#fb923c;
}

.total-icon{
    width:70px;
    height:70px;

    border-radius:20px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:18px;

    font-size:1.8rem;

    background:rgba(249,115,22,0.15);

    color:#fb923c;
}

.total-label{
    font-size:1rem;
    font-weight:600;
}

.total-number{
    font-size:2.5rem;
    font-weight:800;
}


.search-box{
    position:relative;
}

.search-box input{
    width:100%;

    padding:14px 50px 14px 18px;

    border:none;
    outline:none;

    border-radius:18px;

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    color:white;
}

.search-box input:focus{
    border-color:#fb923c;

    box-shadow:0 0 15px rgba(249,115,22,0.2);
}

.search-box i{
    position:absolute;

    right:18px;
    top:50%;

    transform:translateY(-50%);

    color:#fb923c;
}


.request-card{
    padding:24px;
    border-radius:24px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    transition:0.35s ease;

    height:100%;
}

.request-card:hover{
    transform:translateY(-6px);

    border-color:#fb923c;

    box-shadow:0 0 25px rgba(249,115,22,0.16);
}

.request-user{
    font-size:1.2rem;
    font-weight:700;
    margin-bottom:10px;
}

.request-service{
    color:#94a3b8;
    margin-bottom:14px;
}

.request-date{
    color:#fb923c;
    font-size:0.9rem;
}


.pending-badge{
    display:inline-block;

    padding:7px 14px;

    border-radius:50px;

    margin-top:16px;

    font-size:0.8rem;
    font-weight:700;

    background:rgba(249,115,22,0.15);

    color:#fb923c;
}


.action-buttons{
    display:flex;
    gap:10px;

    margin-top:20px;
}

.btn-custom{
    border:none;

    padding:10px 18px;

    border-radius:14px;

    font-weight:600;

    transition:0.3s;
}

.btn-approve{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.btn-approve:hover{
    background:#22c55e;
    color:white;
}

.btn-reject{
    background:rgba(239,68,68,0.15);
    color:#f87171;
}

.btn-reject:hover{
    background:#ef4444;
    color:white;
}


.empty-box{
    text-align:center;

    padding:70px 20px;

    border-radius:24px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);
}

.empty-box i{
    font-size:4rem;
    color:#fb923c;
}


.light-theme{
    color:#0f172a;
}

.light-theme .request-service,
.light-theme .hero-subtitle{
    color:#475569;
}

.light-theme .search-box input{
    color:#0f172a;

    background:rgba(255,255,255,0.85);
}

</style>
</head>

<body class="<?= $theme ?>-theme">
<a href="admin_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>


    <div class="container d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-hourglass-split fs-2 text-warning"></i>

            <h4 class="m-0">
                Pending Requests
            </h4>

        </div>

    </div>


<div class="container py-4">


    <div class="hero-card">

        <h1 class="hero-title">
            Requests Waiting For Approval
        </h1>

        <p class="hero-subtitle mb-0">
            Review all pending community requests submitted by users.
        </p>

    </div>


    <div class="row mb-4">

        <div class="col-md-4">

            <div class="total-card">

                <div class="total-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div class="total-label">
                    Total Pending Requests
                </div>

                <div class="total-number">
                    <?= $totalPending ?>
                </div>

            </div>

        </div>

    </div>


    <form method="GET" class="mb-4">

        <div class="search-box">

            <input type="text"
            name="search"
            placeholder="Search requests..."
            value="<?= htmlspecialchars($search) ?>">

            <i class="bi bi-search"></i>

        </div>

    </form>


    <div class="row g-4">

        <?php if(mysqli_num_rows($requests) > 0): ?>

            <?php while($req = mysqli_fetch_assoc($requests)): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="request-card">

                        <div class="request-user">

                            <i class="bi bi-person-circle text-warning me-2"></i>

                            <?= htmlspecialchars(
                                $req['firstName'] . " " . $req['lastName']
                            ) ?>

                        </div>

                        <div class="request-service">

                            <strong>Service:</strong>

                            <?= htmlspecialchars($req['service_name']) ?>

                        </div>

                        <div class="request-date">

                            <i class="bi bi-calendar-event me-2"></i>

                            <?= date(
                                "F d, Y",
                                strtotime($req['created_at'])
                            ) ?>

                        </div>

                        <span class="pending-badge">
                            Pending Approval
                        </span>

                        <div class="action-buttons">

                            <a href="approve_request.php?id=<?= $req['id'] ?>"
                            class="btn-custom btn-approve text-decoration-none">

                                <i class="bi bi-check-circle-fill me-1"></i>
                                Approve

                            </a>

                            <a href="reject_request.php?id=<?= $req['id'] ?>"
                            class="btn-custom btn-reject text-decoration-none">

                                <i class="bi bi-x-circle-fill me-1"></i>
                                Reject

                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="empty-box">

                    <i class="bi bi-inbox"></i>

                    <h3 class="mt-3">
                        No Pending Requests
                    </h3>

                    <p class="text-secondary">
                        All requests have been reviewed.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>
</body>
</html>
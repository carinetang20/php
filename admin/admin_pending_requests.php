<?php
session_start();

include "../db.php";
include "../includes/theme.php";
include "../includes/header.php";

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

    $stmt->bind_param("sss", $likeSearch, $likeSearch, $likeSearch);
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

<style>
.search-box{
    position:relative;
    width:100%;
    border-radius:20px;
}
.hero-card{
    padding:35px;
    border-radius:28px;
    margin-bottom:25px;
    position:relative;
    overflow:hidden;
    backdrop-filter:blur(18px);
}

.hero-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:3px;
    background:linear-gradient(90deg,transparent,#f97316,#fb923c,transparent);
}

.hero-title{
    font-size:2.2rem;
    font-weight:800;
    color:#fb923c;
    font-family:'Pacifico', cursive;
}

.hero-subtitle{
    color:#94a3b8;
}

.total-card{
    padding:28px;
    border-radius:24px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255, 52, 52, 0.14);
    backdrop-filter:blur(18px);
    transition:0.35s ease;
    outline:none;
}

.total-card:hover{
    transform: translateY(-6px);
    border-color: #fb923c;
    box-shadow: 0 0 0 2px rgba(251,146,60,0.35), 0 0 28px rgba(251,146,60,0.20);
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
}

.total-label{
    font-size:1rem;
    font-weight:600;
}

.total-number{
    font-size:2.5rem;
    font-weight:800;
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
    border-color:#22c55e;

    box-shadow:0 0 15px rgba(34,197,94,0.2);
}

.search-box i{
    position:absolute;

    right:18px;
    top:50%;

    transform:translateY(-50%);

    color:#4ade80;
}
.request-card{
    padding:24px;
    border-radius:24px;
    backdrop-filter:blur(18px);
    transition:0.35s ease;
    height:100%;
}

.request-card:hover{
    transform:translateY(-6px);
}

.request-user{
    font-size:1.2rem;
    font-weight:700;
    margin-bottom:10px;
}

.request-service{
    margin-bottom:14px;
}

.request-date{
    font-size:0.9rem;
}

.pending-badge{
    display:inline-block;
    margin-top:14px;
    padding:7px 14px;
    border-radius:50px;
    font-size:0.8rem;
    font-weight:700;
}

.empty-box{
    text-align:center;
    padding:70px 20px;
    border-radius:24px;
}

.dark-theme .hero-card,
.dark-theme .total-card,
.dark-theme .request-card,
.dark-theme .empty-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:white;
}

.dark-theme .total-number,
.dark-theme .hero-title,
.dark-theme .request-user{
    color:white;
}

.dark-theme .total-icon{
    background:rgba(249,115,22,0.15);
    color:#fb923c;
}

.light-theme .hero-card,
.light-theme .total-card,
.light-theme .request-card,
.light-theme .empty-box{
    background:rgba(255,255,255,0.95);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.light-theme .hero-subtitle,
.light-theme .request-service{
    color:#475569;
}

.light-theme .total-number,
.light-theme .hero-title,
.light-theme .request-user{
    color:#0f172a;
}

.light-theme .request-date{
    color:#f97316;
}

.light-theme .total-icon{
    background:rgba(249,115,22,0.12);
    color:#f97316;
}

.light-theme .search-box input{
    background:rgba(255,255,255,0.95);
    border:1px solid rgba(15,23,42,0.12);
    color:#0f172a;
}

.light-theme .search-box input::placeholder{
    color:#64748b;
}

</style>
</head>

<body class="<?= $theme ?>-theme">

<a href="admin_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="container py-4">
    <div class="hero-card">
        <div class="row align-items-center">

            <div class="col-md-8">
                <h1 class="hero-title">Requests Waiting For Approval</h1>
                <p class="hero-subtitle mb-0">
                    Review all pending community requests submitted by users.
                </p>
            </div>

            <div class="col-md-4 d-flex justify-content-md-end mt-4 mt-md-0">

                <div class="total-card text-center">
                    <div class="total-icon mx-auto">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="total-label">Total Pending Requests</div>
                    <div class="total-number"><?= $totalPending ?></div>
                </div>

            </div>

        </div>
    </div>
</div>

<div class="container">
    
        <form method="GET">
            <div class="search-box">
                <input type="text"
                       name="search"
                       placeholder="Search rejected requests..."
                       value="<?= htmlspecialchars($search) ?>">
                <i class="bi bi-search"></i>
            </div>
        </form>
</div>

<div class="container pb-5">
    <div class="row g-4">

        <?php if(mysqli_num_rows($requests) > 0): ?>

            <?php while($req = mysqli_fetch_assoc($requests)): ?>

                <div class="col-md-6 col-lg-4">
                    <div class="request-card">

                        <div class="request-user">
                            <i class="bi bi-person-circle me-2 text-warning"></i>
                            <?= htmlspecialchars($req['firstName'].' '.$req['lastName']) ?>
                        </div>

                        <div class="request-service">
                            <strong>Service:</strong>
                            <?= htmlspecialchars($req['service_name']) ?>
                        </div>

                        <div class="request-date">
                            <i class="bi bi-calendar-event me-2"></i>
                            <?= date("F d, Y", strtotime($req['created_at'])) ?>
                        </div>

                        <div class="pending-badge">
                            Pending Approval
                        </div>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-inbox"></i>
                    <h3 class="mt-3">No Pending Requests</h3>
                    <p class="text-secondary">All requests have been reviewed.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php include "../includes/footer.html"; ?>
</body>
</html>
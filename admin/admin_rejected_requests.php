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
        SELECT r.*, u.firstName, u.lastName, s.title AS service_title
        FROM requests r
        LEFT JOIN users u ON r.user_id = u.id
        LEFT JOIN services s ON r.service_id = s.id
        WHERE r.status='rejected'
        AND (
            u.firstName LIKE ?
            OR u.lastName LIKE ?
            OR s.title LIKE ?
        )
        ORDER BY r.id DESC
    ");

    $stmt->bind_param("sss", $likeSearch, $likeSearch, $likeSearch);
    $stmt->execute();
    $requests = $stmt->get_result();

} else {

    $requests = mysqli_query($conn, "
        SELECT r.*, u.firstName, u.lastName, s.title AS service_title
        FROM requests r
        LEFT JOIN users u ON r.user_id = u.id
        LEFT JOIN services s ON r.service_id = s.id
        WHERE r.status='rejected'
        ORDER BY r.id DESC
    ");
}

$totalRejected = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM requests WHERE status='rejected'"
))[0] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rejected Requests</title>

<style>
    

.hero-card{
    padding:35px;
    border-radius:28px;
    margin-bottom:25px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(239,68,68,0.14);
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
    background:linear-gradient(90deg, transparent, #ef4444, #f87171, transparent);
}

.hero-title{
    font-size:2.2rem;
    font-weight:800;
    color:#f87171;
    font-family:'Pacifico', cursive;
}

.hero-subtitle{
    color:#94a3b8;
}

.total-card{
    padding:28px;
    border-radius:24px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(239,68,68,0.14);
    backdrop-filter:blur(18px);
    transition:0.35s ease;
}

.total-card:hover{
    transform:translateY(-6px);
    box-shadow:0 0 28px rgba(239,68,68,0.18);
    border-color:#ef4444;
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
    background:rgba(239,68,68,0.15);
    color:#f87171;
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
    width:100%;
    border-radius:20px;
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
}.request-card{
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
    border-color:#ef4444;
    box-shadow:0 0 25px rgba(239,68,68,0.16);
}

.request-name{
    font-size:1.2rem;
    font-weight:700;
    margin-bottom:10px;
}

.request-service{
    color:#94a3b8;
    margin-bottom:15px;
}

.request-info{
    margin-bottom:8px;
    font-size:0.95rem;
}

.rejected-badge{
    display:inline-block;
    margin-top:12px;
    padding:8px 16px;
    border-radius:50px;
    background:rgba(239,68,68,0.15);
    color:#f87171;
    font-size:0.85rem;
    font-weight:700;
}

.empty-box{
    text-align:center;
    padding:60px 20px;
    border-radius:24px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.empty-box i{
    font-size:4rem;
    color:#f87171;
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

<div class="container py-4">

    <div class="hero-card">
        <div class="row align-items-center">

            <div class="col-md-8">
                <h1 class="hero-title">Rejected Requests</h1>
                <p class="hero-subtitle mb-0">
                    Monitor all rejected service requests.
                </p>
            </div>

            <div class="col-md-4 d-flex justify-content-md-end mt-4 mt-md-0">

                <div class="total-card text-center">
                    <div class="total-icon mx-auto">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div class="total-label">Total Rejected Requests</div>
                    <div class="total-number"><?= $totalRejected ?></div>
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

            <?php while($row = mysqli_fetch_assoc($requests)): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="request-card">

                        <div class="request-name">
                            <?= htmlspecialchars($row['firstName'].' '.$row['lastName']) ?>
                        </div>

                        <div class="request-service">
                            <i class="bi bi-kanban-fill me-2"></i>
                            <?= htmlspecialchars($row['service_title'] ?? 'No service') ?>
                        </div>

                        <div class="request-info">
                            <strong>Email:</strong>
                            <?= htmlspecialchars($row['email']) ?>
                        </div>

                        <div class="request-info">
                            <strong>Phone:</strong>
                            <?= htmlspecialchars($row['phone']) ?>
                        </div>

                        <div class="rejected-badge">
                            <i class="bi bi-x-circle-fill me-1"></i>
                            Rejected
                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-folder-x"></i>
                    <h3 class="mt-3">No Rejected Requests Found</h3>
                    <p class="text-secondary">No matching rejected requests available.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php include "../includes/footer.html"; ?>
</body>
</html>
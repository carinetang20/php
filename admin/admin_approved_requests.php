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
        SELECT *
        FROM requests
        WHERE status='approved'
        AND (
            firstName LIKE ?
            OR lastName LIKE ?
            OR service_title LIKE ?
        )
        ORDER BY id DESC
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

    $requests = mysqli_query($conn, "
        SELECT *
        FROM requests
        WHERE status='approved'
        ORDER BY id DESC
    ");
}


$totalApproved = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM requests WHERE status='approved'"
))[0] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Approved Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
href="../includes/theme.css">

<style>

.hero-card{
    padding:35px;
    border-radius:28px;

    margin-bottom:30px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.14);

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
        #22c55e,
        #14b8a6,
        transparent
    );
}

.hero-title{
    font-size:2.2rem;
    font-weight:800;
    color:#4ade80;
}

.hero-subtitle{
    color:#94a3b8;
}


.total-card{
    padding:28px;
    border-radius:24px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.14);

    backdrop-filter:blur(18px);

    transition:0.35s ease;
}

.total-card:hover{
    transform:translateY(-6px);

    box-shadow:0 0 28px rgba(34,197,94,0.18);

    border-color:#22c55e;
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

    background:rgba(34,197,94,0.15);

    color:#4ade80;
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

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    transition:0.35s ease;

    height:100%;
}

.request-card:hover{
    transform:translateY(-6px);

    border-color:#22c55e;

    box-shadow:0 0 25px rgba(34,197,94,0.16);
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

.approved-badge{
    display:inline-block;

    margin-top:12px;

    padding:8px 16px;

    border-radius:50px;

    background:rgba(34,197,94,0.15);

    color:#4ade80;

    font-size:0.85rem;
    font-weight:700;
}


.btn-custom{
    border:none;

    padding:10px 18px;

    border-radius:14px;

    font-weight:600;

    transition:0.3s;
}

.btn-view{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.btn-view:hover{
    background:#22c55e;
    color:white;
}

.btn-delete{
    background:rgba(239,68,68,0.15);
    color:#f87171;
}

.btn-delete:hover{
    background:#ef4444;
    color:white;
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


.empty-box{
    text-align:center;

    padding:60px 20px;

    border-radius:24px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);
}

.empty-box i{
    font-size:4rem;
    color:#4ade80;
}

</style>
</head>

<body class="<?= $theme ?>-theme">
<a href="admin_dashboard.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>

    <div class="container d-flex
    justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-check-circle-fill
            fs-2 text-success"></i>

            <h4 class="m-0">
                Approved Requests
            </h4>

        </div>

    </div>


<div class="container py-4">


    <div class="hero-card">

        <h1 class="hero-title">
            Approved Community Requests
        </h1>

        <p class="hero-subtitle mb-0">
            Monitor all approved service requests.
        </p>

    </div>


    <div class="row mb-4">

        <div class="col-md-4">

            <div class="total-card">

                <div class="total-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="total-label">
                    Total Approved Requests
                </div>

                <div class="total-number">
                    <?= $totalApproved ?>
                </div>

            </div>

        </div>

    </div>


    <form method="GET" class="mb-4">

        <div class="search-box">

            <input type="text"
            name="search"
            placeholder="Search approved requests..."
            value="<?= htmlspecialchars($search) ?>">

            <i class="bi bi-search"></i>

        </div>

    </form>


    <div class="row g-4">

        <?php if(mysqli_num_rows($requests) > 0): ?>

            <?php while($req = mysqli_fetch_assoc($requests)): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="request-card">

                        <div class="request-name">

                            <?= htmlspecialchars(
                                $req['firstName'] . " " .
                                $req['lastName']
                            ) ?>

                        </div>

                        <div class="request-service">

                            <i class="bi bi-kanban-fill me-2"></i>

                            <?= htmlspecialchars(
                                $req['service_title']
                            ) ?>

                        </div>

                        <div class="request-info">

                            <strong>Email:</strong>

                            <?= htmlspecialchars($req['email']) ?>

                        </div>

                        <div class="request-info">

                            <strong>Phone:</strong>

                            <?= htmlspecialchars($req['phone']) ?>

                        </div>

                        <div class="approved-badge">

                            <i class="bi bi-check-circle-fill me-1"></i>

                            Approved

                        </div>

                        <div class="mt-4 d-flex gap-2">

                            <a href="view_request.php?id=<?= $req['id'] ?>"
                            class="btn-custom btn-view
                            text-decoration-none">

                                <i class="bi bi-eye-fill me-1"></i>
                                View

                            </a>

                            <a href="delete_request.php?id=<?= $req['id'] ?>"
                            class="btn-custom btn-delete
                            text-decoration-none"

                            onclick="return confirm(
                            'Delete this request?')">

                                <i class="bi bi-trash-fill me-1"></i>
                                Delete

                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="empty-box">

                    <i class="bi bi-folder-x"></i>

                    <h3 class="mt-3">
                        No Approved Requests Found
                    </h3>

                    <p class="text-secondary">
                        No matching approved requests available.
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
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
        SELECT * FROM services
        WHERE title LIKE ?
        OR description LIKE ?
        ORDER BY event_date DESC
    ");

    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();

    $services = $stmt->get_result();

} else {

    $services = $conn->query("
        SELECT * FROM services
        ORDER BY event_date DESC
    ");
}

$totalServices = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM services"))[0] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Total Services</title>

<style>

.hero-card{
    padding:35px;
    border-radius:28px;
    margin-bottom:30px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.15);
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
    font-family:'Pacifico', cursive;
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
    box-shadow:0 0 30px rgba(34,197,94,0.18);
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

.service-card{
    padding:24px;
    border-radius:24px;
    transition:0.35s ease;
    height:100%;
}

.dark-theme .service-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(18px);
}

.light-theme .service-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    backdrop-filter:blur(18px);
    box-shadow:0 8px 25px rgba(15,23,42,0.05);
}

.service-card:hover{
    transform:translateY(-6px);
    border-color:#22c55e;
    box-shadow:0 0 25px rgba(34,197,94,0.16);
}

.service-title{
    font-size:1.2rem;
    font-weight:700;
    margin-bottom:10px;
}

.service-description{
    color:#94a3b8;
    margin-bottom:18px;
}

/* NEW: full text handling */
.full-text{
    max-height:220px;
    overflow:auto;
    padding-right:6px;
    line-height:1.5;
}

.full-text::-webkit-scrollbar{
    width:6px;
}

.full-text::-webkit-scrollbar-thumb{
    background:rgba(34,197,94,0.4);
    border-radius:10px;
}

.service-date{
    font-size:0.9rem;
    color:#4ade80;
}

.dark-theme{
    color:white;
}

.light-theme{
    color:#0f172a;
}

.light-theme .service-description,
.light-theme .hero-subtitle{
    color:#475569;
}

.light-theme .search-box input{
    color:#0f172a;
    background:rgba(255,255,255,0.8);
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



<div class="container py-4">

    <div class="hero-card">

        <div class="row align-items-center">

            <div class="col-md-8">
                <h1 class="hero-title">
                    Community Services
                </h1>

                <p class="hero-subtitle mb-0">
                    Monitor and review all community services.
                </p>
            </div>

            <div class="col-md-4 d-flex justify-content-md-end mt-4 mt-md-0">

                <div class="total-card text-center">

                    <div class="total-icon mx-auto">
                        <i class="bi bi-kanban-fill"></i>
                    </div>

                    <div class="total-label">
                        Total Services
                    </div>

                    <div class="total-number">
                        <?= $totalServices ?>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<form method="GET" class="container py-4">


    <div class="search-box">

        <input type="text"
        name="search"
        placeholder="Search services..."
        value="<?= htmlspecialchars($search) ?>">

        <i class="bi bi-search"></i>

    </div>

</form>
<div class="container py-4">
<div class="row g-4 justify-content-center py-4">
    <?php if(mysqli_num_rows($services) > 0): ?>

        <?php while($service = mysqli_fetch_assoc($services)): ?>

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-title">
                        <?= htmlspecialchars($service['title']) ?>
                    </div>

                    <div class="service-description full-text">
                        <?= nl2br(htmlspecialchars($service['description'])) ?>
                    </div>

                    <div class="service-date">
                        <i class="bi bi-calendar-event me-2"></i>
                        <?= date("F d, Y", strtotime($service['event_date'])) ?>
                    </div>

                </div>

            </div>
        

        <?php endwhile; ?>

    <?php else: ?>

        <div class="col-12">
            <div class="empty-box">
                <i class="bi bi-folder-x"></i>
                <h3 class="mt-3">No Services Found</h3>
                <p class="text-secondary">Try searching with another keyword.</p>
            </div>
        </div>

    <?php endif; ?>

</div>
    </div>
<?php include "../includes/footer.html"; ?>

</body>
</html>
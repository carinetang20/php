<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../admin/config.php";
include "../db.php";
include "../includes/header.php";
include "sidebar.php";


$user_id = $_SESSION['user_id'];

$search = "";
$likeSearch = "%";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ? OR description LIKE ?");
    $stmt->bind_param("ss", $likeSearch,$likeSearch);
    $stmt->execute();

    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM services ORDER BY event_date ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../includes/sidebar.css">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Services</title>

<style>
body{
    background: radial-gradient(circle at top, #1e293b, #0f172a 70%, #020617);
    color:white;

    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;
}
.form-control::placeholder {
    color: rgba(255, 255, 255, 0.4);
}
@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}


.hero-section{
    border-radius: 28px;
    padding: 50px;
    margin-bottom: 40px;

    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.12);
    box-shadow: 0 25px 60px rgba(0,0,0,0.45);

    position: relative;
    overflow:hidden;
}

.hero-section::before{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:200px;
    height:200px;
    background:#3b82f6;
    filter: blur(90px);
    opacity:0.35;
}

.hero-section h1{
    font-weight:800;
}


.search-box{
    border-radius:18px;
    overflow:hidden;

    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(14px);

    border:1px solid rgba(255,255,255,0.12);

    transition:0.3s;
}

.search-box:hover{
    transform: translateY(-2px);
    box-shadow:0 15px 35px rgba(0,0,0,0.35);
}

.search-box input{
    background:transparent;
    border:none;
    color:white;
}

.search-box input:focus{
    box-shadow:none;
}


.service-card{
    position: relative;
    height:100%;

    padding:25px;
    border-radius:24px;

    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);

    border:1px solid rgba(255,255,255,0.12);

    box-shadow: 0 20px 40px rgba(0,0,0,0.35);

    transition:0.4s ease;

    opacity:0;
    transform: translateY(25px);
    animation: fadeUp 0.7s ease forwards;
}

@keyframes fadeUp{
    to{
        opacity:1;
        transform: translateY(0);
    }
}

.service-card:hover{
    transform: translateY(-10px) scale(1.02);
    box-shadow:0 30px 70px rgba(0,0,0,0.55);
    border:1px solid rgba(59,130,246,0.5);
}
.service-card::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius:24px;
    background: linear-gradient(120deg, transparent, rgba(59,130,246,0.2), transparent);
    opacity:0;
    transition:0.5s;
    pointer-events: none;
}

.service-card:hover::after{
    opacity:1;
}

.service-icon{
    width:58px;
    height:58px;
    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    background: rgba(59,130,246,0.15);
    border:1px solid rgba(59,130,246,0.3);

    margin-bottom:15px;
}

.service-icon i{
    font-size:1.5rem;
    color:#60a5fa;
}


.service-title{
    font-size:1.2rem;
    font-weight:700;
}

.service-description{
    color:#cbd5e1;
    font-size:0.95rem;
    min-height:70px;
}

.event-date{
    color:#94a3b8;
    font-size:0.9rem;
}


.btn-clickable{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:100%;

    padding:10px 12px;
    border-radius:14px;

    font-weight:600;

    transition:0.25s ease;
    text-decoration:none;
}

.btn-clickable:hover{
    transform: translateY(-2px);
    filter: brightness(1.1);
}


.empty-box{
    padding:60px;
    border-radius:24px;

    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(14px);

    border:1px dashed rgba(255,255,255,0.2);

    text-align:center;
    color:#94a3b8;
}

</style>
</head>

<body>

<div class="container py-5">
    <div class="hero-section text-center">
        <h1>
            <i class="bi bi-stars me-2"></i>
            Community Services
        </h1>
        <p class="mt-3 mb-0 opacity-75">
            Discover and join meaningful community programs
        </p>
    </div>


    <form method="GET" class="mb-5">
        <div class="input-group search-box shadow-lg">

            <span class="input-group-text bg-transparent border-0 text-white">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="search"
                   placeholder="Search services..."
                   value="<?= $search ?>">

            <button class="btn btn-primary px-4">
                Search
            </button>
        </div>
    </form>

    <h4 class="mb-4 fw-bold">Available Services</h4>

    <div class="row g-4">

        <?php if($result->num_rows > 0): ?>

            <?php $i=0; foreach($result as $row): $i++; ?>

            <div class="col-md-6 col-lg-4">

                <div class="service-card" style="animation-delay:<?= $i * 0.05 ?>s">

                    <div class="service-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <div class="service-title mb-2">
                        <?= $row['title'] ?>
                    </div>

                    <div class="service-description mb-3">
                        <?= $row['description'] ?>
                    </div>
                    <div class="service-location mb-3">
                        <i class="bi bi-geo-alt"></i>
                        <?= $row['location'] ?>
                    </div>

                    <div class="event-date mb-3">
                        <i class="bi bi-clock me-1"></i>
                        <?= $row['event_date'] ?>
                    </div>

                   
                    <a href="join.php?id=<?= $row['id'] ?>"
                       class="btn btn-success btn-clickable">
                        <i class="bi bi-check-circle me-1"></i>
                        Join Service
                    </a>

                </div>

            </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-inbox fs-1"></i>
                    <h4 class="mt-3">No Services Found</h4>
                    <p>Try different keywords or come back later.</p>
                </div>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>
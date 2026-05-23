<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../admin/config.php";
include "../db.php";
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

    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.14), transparent 30%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.14), transparent 30%),
        #020617;

    color:white;

    opacity:0;
    transform: translateY(15px);

    animation: pageIn 0.7s ease forwards;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.45);
}

@keyframes pageIn{

    to{
        opacity:1;
        transform: translateY(0);
    }
}



.hero-section{

    border-radius: 30px;

    padding: 55px;

    margin-bottom: 40px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);

    border: 1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 25px 60px rgba(0,0,0,0.45),
        inset 0 1px 1px rgba(255,255,255,0.05);

    position: relative;
    overflow:hidden;
}


.hero-section::before{

    content:"";

    position:absolute;

    top:-80px;
    right:-80px;

    width:220px;
    height:220px;

    background: rgba(34,197,94,0.28);

    filter: blur(95px);

    opacity:0.8;
}

.hero-section::after{

    content:"";

    position:absolute;

    bottom:-100px;
    left:-100px;

    width:240px;
    height:240px;

    background: rgba(20,184,166,0.20);

    filter: blur(100px);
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

    background: rgba(255,255,255,0.05);

    backdrop-filter: blur(14px);

    border:1px solid rgba(255,255,255,0.08);

    transition:0.35s ease;

    box-shadow:
        0 10px 30px rgba(0,0,0,0.28);
}

.search-box:hover{

    transform: translateY(-2px);

    border-color: rgba(34,197,94,0.25);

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
}

.input-group-text{

    background:transparent !important;

    color:#4ade80 !important;
}


.service-card{

    position: relative;

    height:100%;

    padding:28px;

    border-radius:28px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 18px 40px rgba(0,0,0,0.35);

    transition:0.45s ease;

    opacity:0;

    transform: translateY(25px);

    animation: fadeUp 0.7s ease forwards;

    overflow:hidden;
}

@keyframes fadeUp{

    to{
        opacity:1;
        transform: translateY(0);
    }
}

.service-card:hover{

    transform:
        translateY(-10px)
        scale(1.02);

    border:1px solid rgba(34,197,94,0.35);

    box-shadow:
        0 30px 70px rgba(0,0,0,0.55),
        0 0 25px rgba(34,197,94,0.10);
}


.service-card::after{

    content:"";

    position:absolute;

    inset:0;

    border-radius:28px;

    background: linear-gradient(
        120deg,
        transparent,
        rgba(34,197,94,0.16),
        rgba(20,184,166,0.14),
        transparent
    );

    opacity:0;

    transition:0.5s;

    pointer-events:none;
}

.service-card:hover::after{
    opacity:1;
}


.service-icon{

    width:60px;
    height:60px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    background: rgba(34,197,94,0.12);

    border:1px solid rgba(34,197,94,0.25);

    margin-bottom:18px;

    box-shadow:
        0 0 20px rgba(34,197,94,0.08);
}

.service-icon i{

    font-size:1.5rem;

    color:#4ade80;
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

.service-location{

    color:#d1fae5;

    font-size:0.92rem;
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

    padding:11px 14px;

    border-radius:16px;

    font-weight:600;

    text-decoration:none;

    color:white;

    border:none;

    background:linear-gradient(
        135deg,
        #4ade80,
        #2dd4bf
    );

    transition:0.3s ease;

    position:relative;

    overflow:hidden;
}

.btn-clickable:hover{

    transform: translateY(-2px);

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    box-shadow:
        0 12px 25px rgba(20,184,166,0.30);
}

.btn-clickable::before{

    content:"";

    position:absolute;

    top:0;
    left:-100%;

    width:100%;
    height:100%;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.30),
        transparent
    );

    transition:0.6s;
}

.btn-clickable:hover::before{
    left:100%;
}


.empty-box{

    padding:60px;

    border-radius:28px;

    background: rgba(255,255,255,0.045);

    backdrop-filter: blur(14px);

    border:1px dashed rgba(255,255,255,0.15);

    text-align:center;

    color:#94a3b8;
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

    transform: translateY(-2px);

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6
    );

    box-shadow:
        0 10px 20px rgba(20,184,166,0.30);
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

            <button class="searchbtn px-4">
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
                       class="btn-clickable">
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
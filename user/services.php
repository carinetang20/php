<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";
$user_id = $_SESSION['user_id'];

$search = "";
$likeSearch = "%";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("
        SELECT * FROM services 
        WHERE title LIKE ? OR description LIKE ?
    ");
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM services ORDER BY event_date ASC");
}
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Services</title>



<style>



.hero-section{
    border-radius:30px;
    padding:55px;
    margin-bottom:40px;
    text-align:center;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    position:relative;
    overflow:hidden;
}

.hero-section h1{
    font-weight:800;
    font-family:'Pacifico', cursive; 
}

.hero-section p{
    opacity:0.75;
}


.bi-search{
    color:#4ade80;

}
.search-box{
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
}

.search-box input{
    background:transparent;
    border:none;
    color:inherit;
}

.search-box input:focus{
    box-shadow:none;
}

.searchbtn{
    border:none;
    border-radius:12px;
    padding:10px 18px;
    color:white;
    transition:0.3s;
}

.service-card{
    padding:28px;
    border-radius:28px;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    transition:0.35s ease;

    height:100%;
    position:relative;
    overflow:hidden;
}

.service-card:hover{
    transform:translateY(-10px) scale(1.02);

    border:1px solid rgba(34,197,94,0.6);

    box-shadow:
        0 0 0 1px rgba(34,197,94,0.15),
        0 20px 40px rgba(34,197,94,0.18),
        0 0 35px rgba(34,197,94,0.25);
}

.service-card::before{
    content:"";
    position:absolute;
    inset:-2px;
    background:radial-gradient(
        circle at top left,
        rgba(34,197,94,0.18),
        transparent 60%
    );
    opacity:0;
    transition:0.35s ease;
    z-index:0;
}

.service-card:hover::before{
    opacity:1;
}


.service-card > *{
    position:relative;
    z-index:1;
}

.service-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:18px;
}

.service-title{
    font-size:1.2rem;
    font-weight:700;
}

.service-description,
.service-location,
.service-date{
    font-size:0.95rem;
    opacity:0.85;
}


.btn-clickable{
    display:flex;
    justify-content:center;
    align-items:center;

    width:100%;
    padding:12px;
    border-radius:16px;

    text-decoration:none;
    font-weight:600;

    transition:0.3s;
}

.btn-clickable:hover{
    transform:translateY(-2px);
}


.empty-box{
    padding:60px;
    border-radius:28px;
    text-align:center;
    opacity:0.7;
}


.dark-theme .hero-section{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .service-card{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
}

.dark-theme .service-icon{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
}

.dark-theme .btn-clickable{
    background:linear-gradient(135deg,#4ade80,#2dd4bf);
    color:white;
}


.light-theme .hero-section{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .search-box{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .service-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
}

.light-theme .service-icon{
    background:rgba(34,197,94,0.10);
    border:1px solid rgba(34,197,94,0.2);
}

.light-theme .btn-clickable{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

</style>
</head>

<body class="dark-theme">

<div class="container py-5">

    <div class="hero-section">
        <h1>
            <i class="bi bi-stars me-2"></i>
            Community Services
        </h1>
        <p>Discover and join meaningful community programs</p>
    </div>

    <form method="GET" class="mb-5">
        <div class="input-group search-box">

            <span class="input-group-text bg-transparent border-0">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="search"
                   placeholder="Search services..."
                   value="<?= $search ?>">

            <button class="searchbtn">
                Search
            </button>
        </div>
    </form>

    <h4 class="mb-4 fw-bold">Available Services</h4>

    <div class="row g-4">

        <?php if($result->num_rows > 0): ?>

            <?php $i=0; foreach($result as $row): $i++; ?>
            <?php
$stmt = $conn->prepare("
    SELECT COUNT(*) AS approved_count
    FROM requests
    WHERE service_id = ?
    AND status = 'Approved'
");
$stmt->bind_param("i", $row['id']);
$stmt->execute();
$approved = $stmt->get_result()->fetch_assoc();

$remainingSlots = $row['slots_available'] - $approved['approved_count'];
?>
            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <div class="service-title mb-2">
                        <?= htmlspecialchars($row['title']) ?>
                    </div>

                    <div class="service-description mb-3">
                        <?= htmlspecialchars($row['description']) ?>
                    </div>

                    <div class="service-location mb-3">
                        <i class="bi bi-geo-alt"></i>
                        <?= htmlspecialchars($row['location']) ?>
                    </div>
                    

                    <div class="service-date mb-3">
                        <i class="bi bi-calendar-event me-1"></i>
                        <?= $row['event_date'] ?>
                    </div>
                    <div class="service-time mb-3">
                        <i class="bi bi-clock"></i>
                        <?= date("g:i A", strtotime($row['start_time'])) ?>
 to
<?= date("g:i A", strtotime($row['end_time'])) ?>
                    </div>
                    <div class="event-date mb-3">
                        <i class="bi bi-people me-1"></i>
                        <?= $remainingSlots ?> Slots available
                    </div>

                    <a href="user_join.php?id=<?= $row['id'] ?>"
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
                    <p>Try different keywords.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>